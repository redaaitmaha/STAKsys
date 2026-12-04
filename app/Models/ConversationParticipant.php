<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConversationParticipant extends Model
{
    public const ROLE_AGENCY = 'agency';

    public const ROLE_CLIENT = 'client';

    protected $fillable = [
        'conversation_id',
        'user_id',
        'client_id',
        'role',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'notified_at' => 'datetime',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function isAgency(): bool
    {
        return $this->role === self::ROLE_AGENCY;
    }

    /**
     * Display name of whoever this participant row represents.
     */
    public function displayName(): string
    {
        return $this->user?->name ?? $this->client?->name ?? 'Unknown';
    }
}
