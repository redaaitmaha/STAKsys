<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * "overdue" is now a derived state, not a stored column value.
     * Convert any previously stored "overdue" rows back to "sent"
     * so the derived logic computes it from due_date + status.
     */
    public function up(): void
    {
        DB::table('invoices')
            ->where('status', 'overdue')
            ->update(['status' => 'sent']);
    }

    public function down(): void
    {
        // No reversible transformation.
    }
};
