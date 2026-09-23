<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Conversation extends Model
{
    use HasUuid;

    protected $fillable = [
        'uuid',
        'subject',
        'conversationable_type',
        'conversationable_id',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Polymorphic subject — a Client or a Project.
     */
    public function conversationable(): MorphTo
    {
        return $this->morphTo();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    public function agencyParticipants(): HasMany
    {
        return $this->participants()->whereNotNull('user_id');
    }

    public function clientParticipants(): HasMany
    {
        return $this->participants()->whereNotNull('client_id');
    }

    /**
     * The most recent message, eager-loadable without extra queries.
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /*
    |--------------------------------------------------------------------------
    | Viewer helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Resolve the client this conversation belongs to, from the polymorphic
     * subject when possible and otherwise from the client participant.
     */
    public function resolveClient(): ?Client
    {
        $subject = $this->conversationable;

        if ($subject instanceof Client) {
            return $subject;
        }

        if ($subject instanceof Project) {
            return $subject->client;
        }

        return $this->clientParticipants->first()?->client;
    }

    /**
     * A human label for the conversation — subject when set, otherwise the
     * client or project it is attached to.
     */
    public function displayName(): string
    {
        if (filled($this->subject)) {
            return $this->subject;
        }

        return $this->resolveClient()?->name
            ?? $this->conversationable?->name
            ?? 'Conversation';
    }

    /**
     * The participant row belonging to the given viewer, if any.
     */
    public function participantFor(?User $user = null, ?Client $client = null): ?ConversationParticipant
    {
        if (! $user && ! $client) {
            return null;
        }

        $participants = $this->relationLoaded('participants')
            ? $this->participants
            : $this->participants()->get();

        return $participants->first(fn (ConversationParticipant $participant) => ($user && $participant->user_id === $user->id)
            || ($client && $participant->client_id === $client->id));
    }

    public function hasParticipant(?User $user = null, ?Client $client = null): bool
    {
        if (! $user && ! $client) {
            return false;
        }

        return $this->participants()
            ->when($user, fn (Builder $query) => $query->where('user_id', $user->id))
            ->when($client && ! $user, fn (Builder $query) => $query->where('client_id', $client->id))
            ->exists();
    }

    /**
     * Unread message count for the current viewer — messages posted after
     * the viewer last read the thread that were not sent by the viewer.
     */
    public function unreadCount(): int
    {
        return $this->unreadCountFor(auth()->user(), auth('client')->user());
    }

    public function unreadCountFor(?User $user = null, ?Client $client = null): int
    {
        $participant = $this->participantFor($user, $client);

        if (! $participant) {
            return 0;
        }

        $viewerMorph = $user ? User::class : Client::class;

        return $this->messages()
            ->when($participant->read_at, fn (Builder $query, $readAt) => $query->where('created_at', '>', $readAt))
            ->where('sender_type', '!=', $viewerMorph)
            ->count();
    }

    /**
     * Stamp the viewer's participant row as read.
     */
    public function markReadFor(?User $user = null, ?Client $client = null): void
    {
        if (! $user && ! $client) {
            return;
        }

        $this->participants()
            ->when($user, fn (Builder $query) => $query->where('user_id', $user->id))
            ->when($client && ! $user, fn (Builder $query) => $query->where('client_id', $client->id))
            ->update(['read_at' => now()]);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Conversations the viewer participates in, ordered by most recent
     * activity, with an `unread_count` aggregate computed inside the same
     * query. Keeps the inbox free of N+1 queries.
     */
    public function scopeForViewer(Builder $query, ?User $user = null, ?Client $client = null): Builder
    {
        if (! $user && ! $client) {
            return $query->whereRaw('1 = 0');
        }

        $viewerMorph = $user ? User::class : Client::class;

        return $query
            ->join('conversation_participants as viewer', function ($join) use ($user, $client) {
                $join->on('viewer.conversation_id', '=', 'conversations.id');

                $user
                    ? $join->where('viewer.user_id', '=', $user->id)
                    : $join->where('viewer.client_id', '=', $client->id);
            })
            ->select('conversations.*', 'viewer.read_at as viewer_read_at')
            ->addSelect(['unread_count' => Message::query()
                ->selectRaw('count(*)')
                ->whereColumn('messages.conversation_id', 'conversations.id')
                // A thread nobody has opened yet is all unread.
                ->where(function ($sub) {
                    $sub->whereNull('viewer.read_at')
                        ->orWhereColumn('messages.created_at', '>', 'viewer.read_at');
                })
                ->where('messages.sender_type', '!=', $viewerMorph),
            ])
            ->with([
                'latestMessage.sender',
                // Project threads need their client, and the portal list needs
                // the agency's brand for each client — preload the whole chain
                // so listing threads never degrades into N+1.
                'conversationable' => function (MorphTo $morphTo) {
                    $morphTo->morphWith([Project::class => ['client']]);
                },
                'clientParticipants.client.staff',
            ])
            ->orderByDesc('conversations.last_message_at')
            ->orderByDesc('conversations.id');
    }

    /**
     * Total unread messages across every conversation the viewer is in.
     */
    public static function unreadTotalFor(?User $user = null, ?Client $client = null): int
    {
        if (! $user && ! $client) {
            return 0;
        }

        return (int) static::query()->forViewer($user, $client)->get()->sum('unread_count');
    }
}
