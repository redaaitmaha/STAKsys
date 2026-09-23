<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired for every *other* participant when a message lands, on their personal
 * channel. The thread itself listens on conversation.{id} (MessageSent) for
 * the bubbles; this event powers the anywhere-in-the-app feedback — bell and
 * sidebar badges, the toast popup, and the dashboard attention tile — with no
 * page reload.
 */
class MessageReceived implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @param  array<int, string>  $channels  Personal channel names, e.g. "app.user.7"
     */
    public function __construct(
        public Message $message,
        public array $channels,
        public bool $senderIsAgency,
    ) {}

    public function broadcastOn(): array
    {
        return array_map(fn (string $channel) => new PrivateChannel($channel), $this->channels);
    }

    public function broadcastAs(): string
    {
        // No leading dot: the wire name must be 'message.received' to match
        // Echo's .listen('.message.received'), which strips the dot.
        return 'message.received';
    }

    public function broadcastWith(): array
    {
        return [
            'conversation_id' => $this->message->conversation_id,
            'message_id' => $this->message->id,
            'sender_name' => $this->message->sender?->name ?? 'Someone',
            'body' => (string) $this->message->body,
            'attachment_name' => $this->message->attachment_name,
            'is_agency' => $this->senderIsAgency,
        ];
    }
}
