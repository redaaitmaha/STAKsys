<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Readable, non-sequential route keys for records whose name is not
 * sensitive (clients, projects).
 *
 * The slug is minted once, on creation, and then left alone: renaming a
 * client must never silently invalidate a URL that has already been
 * bookmarked or emailed.
 */
trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(function (Model $model) {
            if (blank($model->slug)) {
                $model->slug = $model->uniqueSlugFrom((string) ($model->name ?? ''));
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Slug derived from the given source, with a short suffix appended when
     * another record already claims it.
     */
    public function uniqueSlugFrom(string $source): string
    {
        $base = Str::slug($source) ?: $this->getTable();

        // A slug of pure digits would be indistinguishable from a legacy
        // numeric ID in a URL, so name it after the table instead.
        if (is_numeric($base)) {
            $base = $this->getTable().'-'.$base;
        }

        $slug = $base;

        while ($this->slugTaken($slug)) {
            $slug = $base.'-'.Str::lower(Str::random(4));
        }

        return $slug;
    }

    /**
     * Uniqueness is checked globally because the database index is global —
     * a client slug owned by another account still collides.
     */
    private function slugTaken(string $slug): bool
    {
        return static::withoutGlobalScopes()
            ->where('slug', $slug)
            ->when($this->exists, fn ($query) => $query->whereKeyNot($this->getKey()))
            ->exists();
    }
}
