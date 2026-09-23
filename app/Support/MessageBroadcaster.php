<?php

namespace App\Support;

use App\Events\MessageReceived;
use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Throwable;

class MessageBroadcaster
{
    /**
     * Broadcast a message, degrading to the polling fallback instead of
     * failing the send when the WebSocket server is unreachable.
     *
     * Both events use ShouldBroadcastNow, so a connection refusal would
     * otherwise bubble up as a 500 right after the message was saved.
     */
    public static function dispatch(Message $message): void
    {
        try {
            MessageSent::dispatch($message);
            MessageReceived::dispatch($message, ...self::recipientChannels($message));
        } catch (Throwable $e) {
            Log::warning('Broadcast skipped — Reverb unreachable: '.$e->getMessage(), [
                'message_id' => $message->id,
            ]);
        }
    }

    /**
     * Personal channels for everyone except the sender, so each recipient's
     * UI can react anywhere in the app without reloading.
     *
     * @return array{array<int, string>, bool}
     */
    private static function recipientChannels(Message $message): array
    {
        $senderIsAgency = $message->sender instanceof User;

        $channels = $message->conversation->participants()
            ->where(function ($query) use ($message, $senderIsAgency) {
                $query->where(function ($q) use ($message, $senderIsAgency) {
                    // Agency-side participants, excluding the sending user.
                    $q->whereNotNull('user_id')->where('user_id', '!=', $senderIsAgency ? $message->sender_id : 0);
                })->orWhere(function ($q) use ($message, $senderIsAgency) {
                    // Client-side participants, excluding the sending client.
                    $q->whereNotNull('client_id')->where('client_id', '!=', $senderIsAgency ? 0 : $message->sender_id);
                });
            })
            ->get(['user_id', 'client_id'])
            ->flatMap(fn ($participant) => array_filter([
                $participant->user_id ? "app.user.{$participant->user_id}" : null,
                $participant->client_id ? "app.client.{$participant->client_id}" : null,
            ]))
            ->unique()
            ->values()
            ->all();

        return [$channels, $senderIsAgency];
    }
}
