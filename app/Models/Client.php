<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Client extends Authenticatable
{
    use BelongsToUser, HasSlug, Notifiable;

    public const PORTAL_NONE = 'none';

    public const PORTAL_INVITED = 'invited';

    public const PORTAL_ACTIVE = 'active';

    protected $fillable = ['user_id', 'name', 'slug', 'email', 'phone', 'company', 'address', 'city', 'state', 'zip', 'tax_id', 'notes', 'password', 'email_verified_at'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function tasks(): HasManyThrough
    {
        return $this->hasManyThrough(Task::class, Project::class);
    }

    /**
     * Conversations this client takes part in.
     */
    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants', 'client_id', 'conversation_id')
            ->withPivot(['role', 'read_at'])
            ->withTimestamps();
    }

    /**
     * Messages sent by this client.
     */
    public function messages(): MorphMany
    {
        return $this->morphMany(Message::class, 'sender');
    }

    /**
     * Staff user that owns this client.
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Portal access
    |--------------------------------------------------------------------------
    |
    | Portal access has three states so the agency can see exactly where a
    | client stands: no access, invited (a link is waiting to be used), or
    | active (a password exists and they can sign in).
    |
    */

    public function portalStatus(): string
    {
        if (filled($this->password)) {
            return self::PORTAL_ACTIVE;
        }

        return filled($this->invitation_token) ? self::PORTAL_INVITED : self::PORTAL_NONE;
    }

    public function hasPortalAccount(): bool
    {
        return $this->portalStatus() === self::PORTAL_ACTIVE;
    }

    public function portalStatusLabel(): string
    {
        return match ($this->portalStatus()) {
            self::PORTAL_ACTIVE => 'Active',
            self::PORTAL_INVITED => 'Invite pending',
            default => 'No portal access',
        };
    }

    public function portalStatusColor(): string
    {
        return match ($this->portalStatus()) {
            self::PORTAL_ACTIVE => 'success',
            self::PORTAL_INVITED => 'warning',
            default => 'secondary',
        };
    }

    public function portalLoginUrl(): string
    {
        return route('portal.login');
    }

    /**
     * The one-time setup link, or null when no invite is outstanding.
     */
    public function portalSetupUrl(): ?string
    {
        return filled($this->invitation_token)
            ? route('portal.password.setup', $this->invitation_token)
            : null;
    }

    /**
     * Give the client access with a password the agency hands over directly.
     * The hashed cast takes care of hashing.
     */
    public function grantPortalAccess(string $password): void
    {
        $this->forceFill([
            'password' => $password,
            'email_verified_at' => now(),
            'invitation_token' => null,
        ])->save();
    }

    /**
     * Mint an invitation token if there isn't one, so the link can be shared
     * by hand (WhatsApp, SMS) without sending any email.
     */
    public function ensureInvitationToken(): string
    {
        if (blank($this->invitation_token)) {
            $this->forceFill(['invitation_token' => Str::random(64)])->save();
        }

        return $this->invitation_token;
    }

    /**
     * Remove portal access entirely and cancel any outstanding invite.
     */
    public function revokePortalAccess(): void
    {
        $this->forceFill([
            'password' => null,
            'email_verified_at' => null,
            'invitation_token' => null,
        ])->save();
    }

    /**
     * Absolute URL to the client's logo/initial avatar for the portal header.
     */
    public function avatarUrl(): string
    {
        if ($this->logo ?? false) {
            return asset('storage/logos/'.$this->logo);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=e85416&color=fff&size=120';
    }

    /**
     * Convenience alias kept for portal views.
     */
    public function agency(): ?User
    {
        return $this->staff;
    }
}
