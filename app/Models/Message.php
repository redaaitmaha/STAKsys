<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class Message extends Model
{
    use HasUuid;

    protected $fillable = [
        'uuid',
        'conversation_id',
        'sender_type',
        'sender_id',
        'body',
        'attachment_path',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Polymorphic sender — a User (agency) or a Client (portal).
     */
    public function sender(): MorphTo
    {
        return $this->morphTo();
    }

    /*
    |--------------------------------------------------------------------------
    | Presentation helpers
    |--------------------------------------------------------------------------
    */

    /**
     * True when the given viewer sent this message.
     */
    public function isSentBy(?User $user = null, ?Client $client = null): bool
    {
        if ($user && $this->sender_type === User::class && (int) $this->sender_id === $user->id) {
            return true;
        }

        return (bool) ($client && $this->sender_type === Client::class && (int) $this->sender_id === $client->id);
    }

    /**
     * True when the message came from the agency (staff) side.
     */
    public function isFromAgency(): bool
    {
        return $this->sender_type === User::class;
    }

    public function senderName(): string
    {
        return $this->sender?->name ?? ($this->isFromAgency() ? 'Agency' : 'Client');
    }

    /**
     * Initials used by the avatar fallback in the thread UI.
     */
    public function senderInitials(): string
    {
        return Str::of($this->senderName())->explode(' ')->take(2)->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))->implode('');
    }

    public function hasAttachment(): bool
    {
        return filled($this->attachment_path);
    }

    /**
     * Public URL for the uploaded attachment, if any.
     */
    public function attachmentUrl(): ?string
    {
        return $this->hasAttachment() ? asset('storage/'.$this->attachment_path) : null;
    }

    public function attachmentName(): ?string
    {
        return $this->hasAttachment() ? basename($this->attachment_path) : null;
    }

    /**
     * Payload shared by the HTTP response and the broadcast event so the
     * frontend renders a message identically whichever way it arrives.
     */
    public function toThreadArray(): array
    {
        return [
            'id' => $this->id,
            'conversation_id' => $this->conversation_id,
            'body' => $this->body,
            'sender_type' => $this->sender_type,
            'sender_id' => $this->sender_id,
            'sender_name' => $this->senderName(),
            'sender_initials' => $this->senderInitials(),
            'is_agency' => $this->isFromAgency(),
            'attachment_url' => $this->attachmentUrl(),
            'attachment_name' => $this->attachmentName(),
            'created_at' => $this->created_at?->toIso8601String(),
            'created_at_display' => $this->created_at?->format('M j, g:i A'),
            'created_at_time' => $this->created_at?->format('g:i A'),
        ];
    }
}
