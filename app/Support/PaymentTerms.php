<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class PaymentTerms
{
    public const DAYS = [
        'on_receipt' => 0,
        'net_7' => 7,
        'net_15' => 15,
        'net_30' => 30,
        'net_60' => 60,
    ];

    public static function options(): array
    {
        return self::DAYS;
    }

    public static function keys(): array
    {
        return array_keys(self::DAYS);
    }

    public static function rule(): string
    {
        return 'in:'.implode(',', self::keys());
    }

    public static function daysFor(?string $term): ?int
    {
        if ($term === null || $term === '') {
            return null;
        }

        return self::DAYS[$term] ?? null;
    }

    public static function dueDate(?string $term, Carbon|string $issueDate): ?string
    {
        $days = self::daysFor($term);

        if ($days === null) {
            return null;
        }

        return Carbon::parse($issueDate)->addDays($days)->toDateString();
    }
}
