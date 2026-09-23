<?php

namespace App\Support;

use App\Jobs\NotifyUnreadMessage;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\User;

class MessageNotifier
{
    /**
     * Queue an email nudge for whoever has not read a message after a delay.
     *
     * The job re-checks state when it wakes, so replying or reading the
     * thread cancels the email silently and a participant is only ever
     * emailed once per unread batch (debounced per conversation).
     */
    public static function schedule(Conversation $conversation, User|Client $sender): void
    {
        $minutes = max(1, (int) config('stax.messages.notify_after_minutes', 10));
        $latest = $conversation->messages()->latest('id')->first();

        if (! $latest) {
            return;
        }

        $conversation->participants()
            ->whereKeyNot(self::participantId($conversation, $sender))
            ->get()
            ->each(function ($participant) use ($latest, $minutes) {
                NotifyUnreadMessage::dispatch($participant->id, $latest->id)
                    ->delay(now()->addMinutes($minutes));
            });
    }

    private static function participantId(Conversation $conversation, User|Client $sender): ?int
    {
        return $conversation->participantFor(
            $sender instanceof User ? $sender : null,
            $sender instanceof Client ? $sender : null,
        )?->id;
    }
}
