<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversation_participants', function (Blueprint $table) {
            $table->timestamp('notified_at')->nullable()->after('read_at')
                ->comment('when the unread-message email was sent, used to debounce nudges');

            // One participant row per viewer per conversation. MySQL treats
            // NULLs as distinct, so agency rows and client rows never collide.
            $table->unique(['conversation_id', 'user_id']);
            $table->unique(['conversation_id', 'client_id']);
            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::table('conversation_participants', function (Blueprint $table) {
            $table->dropUnique(['conversation_id', 'user_id']);
            $table->dropUnique(['conversation_id', 'client_id']);
            $table->dropIndex(['user_id', 'read_at']);
            $table->dropColumn('notified_at');
        });
    }
};
