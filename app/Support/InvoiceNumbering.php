<?php

namespace App\Support;

use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class InvoiceNumbering
{
    /**
     * Read the next number without locking. Safe for display only —
     * never persist the value returned here.
     */
    public static function peek(?int $userId = null): string
    {
        $userId ??= auth()->id();

        return self::format(self::lastSequence($userId, false));
    }

    /**
     * Reserve the next number inside a transaction with a row lock, so
     * two concurrent creations cannot read the same last suffix. The
     * (user_id, number) unique index is the final backstop.
     */
    public static function reserve(?int $userId = null): string
    {
        $userId ??= auth()->id();

        return DB::transaction(function () use ($userId) {
            return self::format(self::lastSequence($userId, true));
        });
    }

    private static function lastSequence(?int $userId, bool $lock): int
    {
        $query = Invoice::withoutGlobalScope('owner')
            ->where('user_id', $userId)
            ->orderByDesc('id');

        if ($lock) {
            $query->lockForUpdate();
        }

        $last = $query->value('number');

        return $last ? (int) substr($last, -5) + 1 : 1;
    }

    private static function format(int $seq): string
    {
        return 'INV-'.str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
    }
}
