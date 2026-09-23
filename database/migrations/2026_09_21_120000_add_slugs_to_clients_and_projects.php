<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Readable route keys for clients and projects.
 *
 * The column is nullable at the database level so the migration can run on a
 * live table: rows are backfilled in the same migration, and the model mints
 * a slug on every new record. Unique is enforced globally because a slug is
 * part of a public URL and two accounts must never fight over one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        $this->backfill('clients', 'client');
        $this->backfill('projects', 'project');
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }

    /**
     * Existing rows keep their old links working through the legacy
     * redirects, so they only need *a* slug — not a pretty one.
     */
    private function backfill(string $table, string $fallback): void
    {
        $taken = [];

        DB::table($table)->orderBy('id')->get(['id', 'name'])->each(function ($row) use ($table, $fallback, &$taken) {
            $base = Str::slug((string) $row->name) ?: $fallback.'-'.$row->id;
            $slug = $base;

            while (isset($taken[$slug])) {
                $slug = $base.'-'.Str::lower(Str::random(4));
            }

            $taken[$slug] = true;

            DB::table($table)->where('id', $row->id)->update(['slug' => $slug]);
        });
    }
};
