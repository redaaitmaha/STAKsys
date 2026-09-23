/**
 * Real-time conversation thread.
 *
 * Shared by the agency inbox (/messages) and the client portal
 * (/portal/messages) so bubbles, typing indicators, read receipts and the
 * composer behave identically on both sides.
 *
 * Config (all supplied by the Blade view):
 *   conversationId, viewerId, viewerIsAgency, viewerName, peerName,
 *   peerReadAt, messages[], sendUrl, readUrl
 */
export default function conversationThread(config = {}) {
    return {
        conversationId: config.conversationId,
        messages: config.messages ?? [],
        viewerId: config.viewerId,
        viewerIsAgency: !!config.viewerIsAgency,
        viewerName: config.viewerName ?? 'You',
        peerName: config.peerName ?? 'Client',
        sendUrl: config.sendUrl,
        readUrl: config.readUrl,
        peerReadAt: config.peerReadAt ? new Date(config.peerReadAt) : null,
        typingName: null,
        sending: false,
        body: '',
        attachment: null,
        error: null,
        channelName: `conversation.${config.conversationId}`,
        typingTimer: null,
        lastWhisperAt: 0,
        _channel: null,

        init() {
            this.scrollToBottom();

            if (window.Echo) {
                this.subscribe();
            }
        },

        destroy() {
            this.stopTypingTimer();

            if (this._channel && window.Echo) {
                window.Echo.leave(this.channelName);
            }
        },

        subscribe() {
            this._channel = window.Echo.private(this.channelName);

            this._channel.listen('.message.sent', (payload) => {
                this.receive(payload.message);
            });

            // Lightweight presence: whisper events never touch the server.
            this._channel.listenForWhisper('typing', (payload) => {
                if (payload.id === this.viewerId) {
                    return;
                }

                this.typingName = payload.name;
                this.stopTypingTimer();
                this.typingTimer = window.setTimeout(() => {
                    this.typingName = null;
                }, 3000);
            });

            this._channel.listenForWhisper('read', (payload) => {
                if (payload.viewer === this.viewerId || !payload.read_at) {
                    return;
                }

                this.peerReadAt = new Date(payload.read_at);
            });
        },

        async receive(message) {
            if (!message || this.messages.some((m) => m.id === message.id)) {
                return;
            }

            const incoming = !this.isMine(message);
            const wasNearBottom = this.isNearBottom();

            this.messages.push(message);
            await this.$nextTick();

            if (!incoming || wasNearBottom) {
                this.scrollToBottom();
            }

            // Reading the thread while it is on screen keeps the badge honest.
            if (incoming && !document.hidden && wasNearBottom) {
                this.markRead();
            }

            if (incoming) {
                window.dispatchEvent(new CustomEvent('stak:message-received', {
                    detail: {
                        conversationId: this.conversationId,
                        name: message.sender_name,
                        body: message.body,
                    },
                }));
            }
        },

        isMine(message) {
            return !!message.is_agency === this.viewerIsAgency && message.sender_id === this.viewerId;
        },

        /**
         * True when the peer has read at least this message.
         */
        isSeen(message) {
            return !!(this.peerReadAt && this.isMine(message) && new Date(message.created_at) <= this.peerReadAt);
        },

        isLastMine(index) {
            return index === this.messages.length - 1 && this.isMine(this.messages[index]);
        },

        notifyTyping() {
            if (!this._channel) {
                return;
            }

            const now = Date.now();

            if (now - this.lastWhisperAt < 1500) {
                return;
            }

            this.lastWhisperAt = now;
            this._channel.whisper('typing', { id: this.viewerId, name: this.viewerName });
        },

        stopTypingTimer() {
            if (this.typingTimer) {
                window.clearTimeout(this.typingTimer);
                this.typingTimer = null;
            }
        },

        async markRead() {
            if (!this.readUrl) {
                return;
            }

            try {
                await fetch(this.readUrl, { method: 'POST', headers: this.headers() });
                this._channel?.whisper('read', { viewer: this.viewerId, read_at: new Date().toISOString() });
            } catch (e) {
                // Non-fatal: the unread badge catches up on the next poll.
            }
        },

        async send() {
            const text = this.body.trim();

            if ((!text && !this.attachment) || this.sending) {
                return;
            }

            this.sending = true;
            this.error = null;

            const form = new FormData();
            form.append('conversation_id', this.conversationId);
            if (text) {
                form.append('body', text);
            }
            if (this.attachment) {
                form.append('attachment', this.attachment);
            }

            try {
                const response = await fetch(this.sendUrl, {
                    method: 'POST',
                    headers: this.headers(),
                    body: form,
                });

                if (!response.ok) {
                    const payload = await response.json().catch(() => ({}));
                    throw new Error(payload.message || 'Message could not be sent.');
                }

                const data = await response.json();
                await this.receive(data.message);

                this.body = '';
                this.clearAttachment();
            } catch (e) {
                this.error = e.message;
            } finally {
                this.sending = false;
            }
        },

        headers() {
            return {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            };
        },

        pickAttachment(event) {
            this.attachment = event.target.files?.[0] ?? null;
        },

        clearAttachment() {
            this.attachment = null;

            if (this.$refs.file) {
                this.$refs.file.value = '';
            }
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const el = this.$refs.thread;

                if (el) {
                    el.scrollTop = el.scrollHeight;
                }
            });
        },

        isNearBottom() {
            const el = this.$refs.thread;

            if (!el) {
                return true;
            }

            return el.scrollHeight - el.scrollTop - el.clientHeight < 120;
        },
    };
}
