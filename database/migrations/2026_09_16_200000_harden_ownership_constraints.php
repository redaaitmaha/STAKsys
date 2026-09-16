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
        $driver = Schema::getConnection()->getDriverName();

        $ownerId = DB::table('users')->orderBy('id')->value('id');

        if ($ownerId !== null) {
            foreach (self::TABLES as $table) {
                DB::table($table)->whereNull('user_id')->update(['user_id' => $ownerId]);
            }
        }

        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->unsignedBigInteger('user_id')->nullable(false)->change();
            });
        }

        if ($driver !== 'sqlite') {
            foreach (self::TABLES as $table) {
                Schema::table($table, function (Blueprint $t) {
                    $t->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver !== 'sqlite') {
            foreach (self::TABLES as $table) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropForeign(['user_id']);
                });
            }
        }

        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->unsignedBigInteger('user_id')->nullable()->change();
            });
        }
    }
};
