<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('address')->nullable()->after('company');
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');
            $table->string('zip')->nullable()->after('state');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('discount', 12, 2)->default(0)->after('amount');
            $table->string('payment_method')->nullable()->after('payment_terms'); // e.g. bank, crypto
            $table->text('payment_details')->nullable()->after('payment_method'); // wallet/account + network/instructions
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['address', 'city', 'state', 'zip']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['discount', 'payment_method', 'payment_details']);
        });
    }
};
