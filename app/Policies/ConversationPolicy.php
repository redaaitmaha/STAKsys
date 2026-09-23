<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Conversation;
use App\Models\User;

class ConversationPolicy
{
    /**
     * Agency staff see every conversation tied to a client they own, plus
     * any thread they already participate in.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * A conversation is visible to its participants only: agency users and
     * the client themself.
     */
    public function view(User|Client $viewer, Conversation $conversation): bool
    {
        if ($viewer instanceof Client) {
            return $conversation->hasParticipant(null, $viewer);
        }

        return $conversation->hasParticipant($viewer)
            || $conversation->resolveClient()?->user_id === $viewer->id;
    }

    /**
     * Agency users may open a thread with any client they own; clients may
     * reply within threads they already belong to.
     */
    public function create(User|Client $viewer, ?Client $client = null): bool
    {
        if (! $client instanceof Client) {
            return false;
        }

        return $viewer instanceof User
            ? $client->user_id === $viewer->id
            : $client->id === $viewer->id;
    }

    /**
     * Sending into an existing thread is participant-only.
     */
    public function reply(User|Client $viewer, Conversation $conversation): bool
    {
        return $this->view($viewer, $conversation);
    }

    public function delete(User|Client $viewer, Conversation $conversation): bool
    {
        return $this->view($viewer, $conversation);
    }
}
