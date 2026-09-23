<?php

use App\Models\Client;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Only participants of a conversation may subscribe to its private channel.
| Both the staff guard (web) and the portal guard (client) are accepted so
| the same thread works for the agency and the client.
|
*/

Broadcast::channel('conversation.{conversationId}', function (User|Client|null $viewer, string $conversationId) {
    if (! $viewer) {
        return false;
    }

    $conversation = Conversation::find($conversationId);

    if (! $conversation) {
        return false;
    }

    return $conversation->hasParticipant(
        $viewer instanceof User ? $viewer : null,
        $viewer instanceof Client ? $viewer : null,
    );
}, ['guards' => ['web', 'client']]);

/*
|--------------------------------------------------------------------------
| Personal channels (badges / toasts / dashboard tile)
|--------------------------------------------------------------------------
|
| Anywhere-in-the-app push. A signed-in staff user may listen to their own
| app.user.{id}; a signed-in portal client to their own app.client.{id}.
|
*/

Broadcast::channel('app.user.{userId}', function (User $user, string $userId) {
    return (int) $userId === $user->id;
}, ['guards' => ['web']]);

Broadcast::channel('app.client.{clientId}', function (Client $client, string $clientId) {
    return (int) $clientId === $client->id;
}, ['guards' => ['client']]);

/*
|--------------------------------------------------------------------------
| Presence / typing
|--------------------------------------------------------------------------
|
| Typing indicators ride along on the same private channel via whispers, so
| they need no separate authorization entry.
|
*/
