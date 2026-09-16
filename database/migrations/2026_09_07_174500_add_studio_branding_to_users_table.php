<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('logo')->nullable()->after('avatar');
            $table->string('brand_name')->nullable()->after('logo');
            $table->string('brand_address')->nullable()->after('brand_name');
            $table->string('brand_phone')->nullable()->after('brand_address');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['logo', 'brand_name', 'brand_address', 'brand_phone']);
        });
    }
};
