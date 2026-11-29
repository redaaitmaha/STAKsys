@php
    $viewerIsAgency ??= true;
    $routePrefix ??= 'messages';
    $peerName ??= null;

    $messages = $conversation->messages
        ->sortBy('id')
        ->map(fn ($message) => $message->toThreadArray())
        ->values()
        ->all();

    // The other side's most recent read stamp drives the "Seen" receipt.
    $peerReadAt = $conversation->participants
        ->filter(fn ($participant) => $viewerIsAgency ? $participant->client_id !== null : $participant->user_id !== null)
        ->max('read_at');

    $peerName = $peerName
        ?? ($viewerIsAgency
            ? ($conversation->resolveClient()?->name ?? 'Client')
            : ($conversation->agencyParticipants->first()?->user?->name ?? 'Your agency'));

    $config = [
        'conversationId' => $conversation->id,
        'viewerId' => $viewer->id,
        'viewerIsAgency' => $viewerIsAgency,
        'viewerName' => $viewer->name,
        'peerName' => $peerName,
        'peerReadAt' => $peerReadAt?->toIso8601String(),
        'sendUrl' => route($routePrefix.'.store'),
        'readUrl' => route($routePrefix.'.read', $conversation),
        'messages' => $messages,
    ];
@endphp

<div class="messages-pane"
     x-data="conversationThread(@js($config))"
     x-init="init()">
    <div class="messages-pane-header">
        <div class="min-w-0">
            <h6 class="mb-0 fw-semibold text-truncate">{{ $conversation->displayName() }}</h6>
            <p class="text-muted mb-0 fs-12 text-truncate">
                <i class="icofont-user me-1"></i>{{ $peerName }}
                @if ($conversation->conversationable instanceof \App\Models\Project)
                    &middot; {{ $conversation->conversationable->name }}
                @endif
            </p>
        </div>
        @unless ($viewerIsAgency)
            <a href="{{ route('portal.dashboard') }}" class="btn btn-light btn-sm">
                <i class="icofont-arrow-left me-1"></i> Back
            </a>
        @endunless
    </div>

    <div class="messages-thread" x-ref="thread" @scroll.passive="/* keeps manual scroll position */">
        <template x-for="(msg, index) in messages" :key="msg.id">
            <div class="msg-row" :class="msg.is_agency ? 'is-agency' : 'is-client'">
                <div class="msg-author" x-text="msg.is_agency ? msg.sender_name : (msg.sender_name === viewerName ? 'You' : msg.sender_name)"></div>

                <div class="msg-bubble">
                    <span x-text="msg.body"></span>

                    <template x-if="msg.attachment_url">
                        <a class="msg-attachment" :href="msg.attachment_url" target="_blank" rel="noopener">
                            <i class="icofont-paperclip"></i>
                            <span x-text="msg.attachment_name || 'Attachment'"></span>
                        </a>
                    </template>
                </div>

                <div class="msg-meta">
                    <span x-text="msg.created_at_display"></span>
                    <template x-if="isLastMine(index) && isSeen(msg)">
                        <span class="msg-seen"><i class="icofont-check-circled"></i> Seen</span>
                    </template>
                    <template x-if="isLastMine(index) && ! isSeen(msg)">
                        <span>Sent</span>
                    </template>
                </div>
            </div>
        </template>

        <template x-if="typingName">
            <div class="msg-typing">
                <span class="msg-typing-dots"><span></span><span></span><span></span></span>
                <span x-text="typingName + ' is typing…'"></span>
            </div>
        </template>
    </div>

    <form class="msg-composer" @submit.prevent="send()">
        <div class="d-flex align-items-end gap-2">
            <button type="button"
                    class="btn btn-light border-0 flex-shrink-0"
                    title="Attach a file"
                    @click="$refs.file.click()">
                <i class="icofont-paperclip fs-18"></i>
            </button>
            <input type="file"
                   x-ref="file"
                   class="d-none"
                   @change="pickAttachment($event)">

            <div class="flex-grow-1 min-w-0">
                <template x-if="attachment">
                    <div class="msg-attachment-chip mb-1">
                        <i class="icofont-file-document"></i>
                        <span x-text="attachment.name"></span>
                        <button type="button" class="btn-close btn-close-sm" style="font-size:8px" @click="clearAttachment()"></button>
                    </div>
                </template>

                <textarea class="form-control"
                          rows="1"
                          x-model="body"
                          placeholder="Write a message…"
                          @input="notifyTyping()"
                          @keydown.enter.exact.prevent="send()"></textarea>

                <template x-if="error">
                    <p class="msg-composer-error mb-0 mt-1" x-text="error"></p>
                </template>
            </div>

            <button type="submit" class="btn btn-primary flex-shrink-0" :disabled="sending" aria-label="Send message">
                <i class="icofont-paper-plane"></i>
                <span class="ms-1" x-text="sending ? 'Sending…' : 'Send'"></span>
            </button>
        </div>
    </form>
</div>
