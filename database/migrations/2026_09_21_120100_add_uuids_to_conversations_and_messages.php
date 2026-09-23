<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Unguessable route keys for private conversations and messages.
 *
 * Conversations are reachable by URL in both the agency inbox and the client
 * portal, so a sequential ID would let anyone walk the whole company's
 * message history. The UUID is generated per row at creation time.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['conversations', 'messages'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->uuid('uuid')->nullable()->unique()->after('id');
            });
        }

        $this->backfill('conversations');
        $this->backfill('messages');
    }

    public function down(): void
    {
        foreach (['conversations', 'messages'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropUnique(['uuid']);
                $table->dropColumn('uuid');
            });
        }
    }

    private function backfill(string $table): void
    {
        DB::table($table)->whereNull('uuid')->orderBy('id')->pluck('id')->each(function ($id) use ($table) {
            DB::table($table)->where('id', $id)->update(['uuid' => (string) Str::uuid()]);
        });
    }
};
