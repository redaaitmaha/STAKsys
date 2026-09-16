<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->string('description');
            $table->decimal('quantity', 12, 2)->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('tax_rate', 5, 2)->default(0)->after('amount');
            $table->boolean('tax_exempt')->default(false)->after('tax_rate');
            $table->string('currency', 3)->nullable()->after('tax_exempt');
            $table->string('payment_terms')->nullable()->after('currency');
            $table->timestamp('sent_at')->nullable()->after('payment_terms');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('tax_id')->nullable()->after('currency');
            $table->string('bank_details')->nullable()->after('tax_id');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->string('tax_id')->nullable()->after('company');
        });

        // Backfill: existing single-amount invoices become one line item each.
        // Currency is left null so it resolves to the account currency at runtime.
        DB::table('invoices')->orderBy('id')->get()->each(function ($invoice) {
            if ((float) $invoice->amount > 0) {
                DB::table('invoice_items')->insert([
                    'invoice_id' => $invoice->id,
                    'description' => $invoice->description ?? "Invoice {$invoice->number}",
                    'quantity' => 1,
                    'unit_price' => $invoice->amount,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['tax_rate', 'tax_exempt', 'currency', 'payment_terms', 'sent_at']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['tax_id', 'bank_details']);
        });
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['tax_id']);
        });
    }
};
