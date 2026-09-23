<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use BelongsToUser, HasSlug;

    protected $fillable = [
        'user_id', 'client_id', 'name', 'slug', 'description', 'status', 'budget', 'starts_on', 'ends_on',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Projects belonging to a portal client. Drops the staff-owner global
     * scope because client_id already pins the row.
     */
    public function scopeForClient($query, Client $client)
    {
        return $query->withoutGlobalScope('owner')->where('client_id', $client->id);
    }
}
