<?php

namespace App\Console\Commands;

use App\Mail\InvoiceOverdueReminder;
use App\Models\Invoice;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendOverdueInvoiceReminders extends Command
{
    protected $signature = 'invoices:remind-overdue {--dry-run : List the invoices that would be emailed}';

    protected $description = 'Email a reminder for every overdue invoice that has not been chased recently';

    public function handle(): int
    {
        $interval = max(1, (int) config('stax.invoices.reminder_interval_days', 3));

        $invoices = Invoice::withoutGlobalScope('owner')
            ->awaitingReminder()
            ->with('client.staff')
            ->get();

        if ($invoices->isEmpty()) {
            $this->info('No overdue invoices are due for a reminder.');

            return self::SUCCESS;
        }

        $sent = 0;
        $skipped = 0;

        foreach ($invoices as $invoice) {
            $email = $invoice->client?->email;

            if (blank($email)) {
                $skipped++;

                continue;
            }

            $daysOverdue = $invoice->due_date
                ? (int) $invoice->due_date->diffInDays(today())
                : 0;

            if ($this->option('dry-run')) {
                $this->line("Would remind {$invoice->number} → {$email} ({$daysOverdue}d overdue)");

                continue;
            }

            Mail::to($email)->send(new InvoiceOverdueReminder($invoice, $daysOverdue));

            $invoice->forceFill(['last_reminded_at' => now()])->save();
            $sent++;
            $skipped += 0;
        }

        if (! $this->option('dry-run')) {
            $this->info("Sent {$sent} overdue reminder(s); {$skipped} skipped for a missing address. Interval: {$interval} day(s).");
        }

        return self::SUCCESS;
    }
}
