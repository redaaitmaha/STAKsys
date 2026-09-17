<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = ['clients', 'projects', 'tasks', 'invoices', 'payments'];

    public function up(): void
    {
        $ownerId = DB::table('users')->orderBy('id')->value('id');

        foreach (self::TABLES as $table) {
            if (! Schema::hasColumn($table, 'user_id')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->foreignId('user_id')->nullable()->after('id');
                });
            }
        }

        if ($ownerId !== null) {
            foreach (self::TABLES as $table) {
                DB::table($table)->whereNull('user_id')->update(['user_id' => $ownerId]);
            }
        }

        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $t) use ($table) {
                $t->index('user_id', $table.'_user_id_index');
            });
        }

        if (Schema::hasColumn('invoices', 'number')) {
            Schema::table('invoices', function (Blueprint $t) {
                $t->dropUnique(['number']);
                $t->unique(['user_id', 'number'], 'invoices_user_id_number_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('invoices', 'number')) {
            Schema::table('invoices', function (Blueprint $t) {
                $t->dropUnique('invoices_user_id_number_unique');
                $t->unique('number');
            });
        }

        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $t) use ($table) {
                $t->dropIndex($table.'_user_id_index');
            });
        }

        foreach (self::TABLES as $table) {
            if (Schema::hasColumn($table, 'user_id')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropColumn('user_id');
                });
            }
        }
    }
};
