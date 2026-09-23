<?php

namespace App\Jobs;

use App\Mail\NewMessageNotification;
use App\Models\ConversationParticipant;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class NotifyUnreadMessage implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $participantId,
        public int $messageId,
    ) {}

    public function handle(): void
    {
        $participant = ConversationParticipant::with('conversation.messages')->find($this->participantId);

        if (! $participant) {
            return;
        }

        $message = $participant->conversation->messages->firstWhere('id', $this->messageId);

        if (! $message) {
            return;
        }

        // Already read — the nudge is pointless.
        if ($participant->read_at && $participant->read_at->gte($message->created_at)) {
            return;
        }

        // Already emailed about this batch — debounce per conversation.
        if ($participant->notified_at && $participant->notified_at->gte($message->created_at)) {
            return;
        }

        $recipient = $participant->user ?? $participant->client;

        if (! $recipient || blank($recipient->email)) {
            return;
        }

        Mail::to($recipient->email)->send(new NewMessageNotification($participant, $message));

        $participant->forceFill(['notified_at' => now()])->save();
    }
}
