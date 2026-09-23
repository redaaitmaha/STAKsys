<?php

namespace App\Support;

use App\Models\Client;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Project;
use App\Models\User;

class ConversationStarter
{
    /**
     * Open (or reuse) the agency ↔ client thread attached to a client.
     */
    public static function forClient(User $agency, Client $client, ?string $subject = null): Conversation
    {
        return static::open($agency, Client::class, $client->id, $subject, $client);
    }

    /**
     * Open (or reuse) the thread attached to a project, tied to its client.
     */
    public static function forProject(User $agency, Project $project, ?string $subject = null): Conversation
    {
        return static::open($agency, Project::class, $project->id, $subject, $project->client);
    }

    protected static function open(User $agency, string $type, int $id, ?string $subject, ?Client $client): Conversation
    {
        $conversation = Conversation::query()
            ->where('conversationable_type', $type)
            ->where('conversationable_id', $id)
            ->when(filled($subject), fn ($query) => $query->where('subject', $subject))
            ->whereHas('agencyParticipants', fn ($query) => $query->where('user_id', $agency->id))
            ->first();

        if (! $conversation) {
            $conversation = Conversation::create([
                'subject' => $subject,
                'conversationable_type' => $type,
                'conversationable_id' => $id,
                'last_message_at' => now(),
            ]);
        }

        static::addParticipant($conversation, $agency);

        if ($client) {
            static::addParticipant($conversation, $client);
        }

        return $conversation;
    }

    /**
     * Make sure the viewer has a participant row (and therefore channel and
     * read-state tracking) on the conversation.
     */
    public static function addParticipant(Conversation $conversation, User|Client $viewer): ConversationParticipant
    {
        $isAgency = $viewer instanceof User;

        return $conversation->participants()->firstOrCreate(
            $isAgency ? ['user_id' => $viewer->id] : ['client_id' => $viewer->id],
            ['role' => $isAgency ? ConversationParticipant::ROLE_AGENCY : ConversationParticipant::ROLE_CLIENT],
        );
    }
}
