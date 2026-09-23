<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Messaging
    |--------------------------------------------------------------------------
    */

    'messages' => [

        // How long a message may sit unread before the other participant is
        // emailed about it. One email per unread batch, per conversation.
        'notify_after_minutes' => env('MESSAGE_NOTIFY_AFTER_MINUTES', 10),

        // Largest attachment (kilobytes) accepted on a message.
        'attachment_max_kb' => env('MESSAGE_ATTACHMENT_MAX_KB', 10240),

    ],

    /*
    |--------------------------------------------------------------------------
    | Invoicing
    |--------------------------------------------------------------------------
    */

    'invoices' => [

        // Minimum gap between overdue reminder emails for the same invoice.
        'reminder_interval_days' => env('INVOICE_REMINDER_INTERVAL_DAYS', 3),

    ],

    /*
    |--------------------------------------------------------------------------
    | Payments
    |--------------------------------------------------------------------------
    */

    'payments' => [

        // When Stripe keys are absent the portal can still walk through the
        // pay flow and book a clearly-labelled sandbox payment. Keep this off
        // in production so no invoice is ever marked paid without money.
        'sandbox' => env('PAYMENTS_SANDBOX', false),

    ],

];
