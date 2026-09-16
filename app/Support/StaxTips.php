<?php

namespace App\Support;

class StaxTips
{
    /**
     * The canonical Stax productivity tips, shared by the dashboard
     * insight banner and the notifications panel.
     */
    public const TIPS = [
        'Break big work into small tasks — future you will thank you.',
        'Send invoices the day work is delivered. Faster billing, faster payment.',
        'A quick follow-up on a sent invoice often unlocks payment within days.',
        'Review your open tasks each morning and pick the three that matter.',
        'Keep client notes up to date — context is gold when projects resume.',
        'Set due dates on invoices. Invoices with a due date get paid sooner.',
    ];

    public static function random(): string
    {
        return self::TIPS[array_rand(self::TIPS)];
    }

    public static function indexOf(string $tip): int|false
    {
        return array_search($tip, self::TIPS, true);
    }
}
