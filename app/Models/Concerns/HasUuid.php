<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Unguessable route keys for records where a sequential ID would leak
 * information — payments, conversations, messages.
 *
 * ID stays the primary key (foreign keys, joins and broadcasts are keyed on
 * it); the UUID is what leaves the server in a URL.
 */
trait HasUuid
{
    public static function bootHasUuid(): void
    {
        static::creating(function (Model $model) {
            if (blank($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
