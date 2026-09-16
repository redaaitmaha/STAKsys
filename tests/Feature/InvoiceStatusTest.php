<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceStatusTest extends TestCase
{
    use RefreshDatabase;

    private Client $client;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);

        $this->client = Client::create([
            'name' => 'Acme Corp',
            'email' => 'acme@example.com',
        ]);
    }

    private function makeInvoice(array $attributes = []): Invoice
    {
        $seq = (Invoice::max('id') ?? 0) + 1;
        return Invoice::create(array_merge([
            'client_id' => $this->client->id,
            'number' => 'INV-' . str_pad((string) $seq, 5, '0', STR_PAD_LEFT),
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subMonth(),
            'due_date' => today()->addWeek(),
            'amount' => 100.00,
        ], $attributes));
    }

    private function pay(Invoice $invoice, float $amount): Payment
    {
        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $amount,
            'paid_on' => today(),
            'method' => 'bank transfer',
        ]);

        $invoice->syncStatus();

        return $payment;
    }

    public function test_partial_payment_marks_invoice_partial_and_full_payment_marks_paid(): void
    {
        $invoice = $this->makeInvoice(['amount' => 100.00]);

        $this->pay($invoice, 40.00);

        $this->assertSame(Invoice::STATUS_PARTIAL, $invoice->fresh()->status);
        $this->assertSame('partial', $invoice->fresh()->displayStatus());

        $this->pay($invoice, 60.00);

        $this->assertSame(Invoice::STATUS_PAID, $invoice->fresh()->status);
    }

    public function test_overdue_is_derived_from_due_date_and_not_stored(): void
    {
        $invoice = $this->makeInvoice(['due_date' => today()->subDay()]);

        $this->assertSame(Invoice::STATUS_SENT, $invoice->fresh()->status);
        $this->assertTrue($invoice->fresh()->isOverdue());
        $this->assertSame('overdue', $invoice->fresh()->displayStatus());
    }

    public function test_overdue_scope_returns_only_unsettled_past_due_invoices(): void
    {
        $overdue = $this->makeInvoice(['due_date' => today()->subDay()]);
        $paidPastDue = $this->makeInvoice(['due_date' => today()->subDay(), 'status' => Invoice::STATUS_PAID]);
        $future = $this->makeInvoice(['due_date' => today()->addWeek()]);
        $noDueDate = $this->makeInvoice(['due_date' => null]);

        $overdueIds = Invoice::overdue()->pluck('id');

        $this->assertTrue($overdueIds->contains($overdue->id));
        $this->assertFalse($overdueIds->contains($paidPastDue->id));
        $this->assertFalse($overdueIds->contains($future->id));
        $this->assertFalse($overdueIds->contains($noDueDate->id));
    }

    public function test_manual_write_off_blocks_automatic_status_changes(): void
    {
        $invoice = $this->makeInvoice(['amount' => 100.00]);
        $invoice->update(['status' => Invoice::STATUS_WRITTEN_OFF]);

        $this->pay($invoice, 100.00);

        $this->assertSame(Invoice::STATUS_WRITTEN_OFF, $invoice->fresh()->status);
        $this->assertFalse($invoice->fresh()->isOverdue());
    }

    public function test_manual_dispute_blocks_automatic_status_changes(): void
    {
        $invoice = $this->makeInvoice(['amount' => 100.00, 'due_date' => today()->subDay()]);
        $invoice->update(['status' => Invoice::STATUS_DISPUTED]);

        $this->pay($invoice, 100.00);

        $this->assertSame(Invoice::STATUS_DISPUTED, $invoice->fresh()->status);
        $this->assertFalse($invoice->fresh()->isOverdue());
    }

    public function test_revert_to_sent_reenables_automatic_status_logic(): void
    {
        $invoice = $this->makeInvoice(['amount' => 100.00]);
        $invoice->update(['status' => Invoice::STATUS_WRITTEN_OFF]);

        $invoice->update(['status' => Invoice::STATUS_SENT]);
        $invoice->syncStatus();

        $this->assertSame(Invoice::STATUS_SENT, $invoice->fresh()->status);

        $this->pay($invoice, 40.00);

        $this->assertSame(Invoice::STATUS_PARTIAL, $invoice->fresh()->status);
    }

    public function test_deleting_payment_recomputes_status(): void
    {
        $invoice = $this->makeInvoice(['amount' => 100.00]);
        $payment = $this->pay($invoice, 100.00);

        $this->assertSame(Invoice::STATUS_PAID, $invoice->fresh()->status);

        $payment->delete();
        $invoice->syncStatus();

        $this->assertSame(Invoice::STATUS_SENT, $invoice->fresh()->status);
    }

    public function test_controller_can_mark_invoice_written_off_and_disputed(): void
    {
        $user = $this->user;
        $invoice = $this->makeInvoice();

        $this->actingAs($user)
            ->post(route('invoices.write-off', $invoice))
            ->assertRedirect(route('invoices.show', $invoice));

        $this->assertSame(Invoice::STATUS_WRITTEN_OFF, $invoice->fresh()->status);

        $this->actingAs($user)
            ->post(route('invoices.dispute', $invoice))
            ->assertRedirect(route('invoices.show', $invoice));

        $this->assertSame(Invoice::STATUS_DISPUTED, $invoice->fresh()->status);

        $this->actingAs($user)
            ->post(route('invoices.revert-to-sent', $invoice))
            ->assertRedirect(route('invoices.show', $invoice));

        $this->assertSame(Invoice::STATUS_SENT, $invoice->fresh()->status);
    }

    public function test_due_soon_scope_returns_invoices_due_within_5_days(): void
    {
        $today = today();
        $dueToday = $this->makeInvoice(['due_date' => $today]);
        $dueTomorrow = $this->makeInvoice(['due_date' => $today->copy()->addDay()]);
        $dueInFourDays = $this->makeInvoice(['due_date' => $today->copy()->addDays(4)]);
        $dueInFiveDays = $this->makeInvoice(['due_date' => $today->copy()->addDays(5)]);
        $dueInSixDays = $this->makeInvoice(['due_date' => $today->copy()->addDays(6)]);
        $alreadyPaid = $this->makeInvoice(['due_date' => $today->copy()->addDay(), 'status' => Invoice::STATUS_PAID]);

        $dueSoonIds = Invoice::dueSoon()->pluck('id')->toArray();

        $this->assertContains($dueToday->id, $dueSoonIds);
        $this->assertContains($dueTomorrow->id, $dueSoonIds);
        $this->assertContains($dueInFourDays->id, $dueSoonIds);
        $this->assertContains($dueInFiveDays->id, $dueSoonIds);
        $this->assertNotContains($dueInSixDays->id, $dueSoonIds);
        $this->assertNotContains($alreadyPaid->id, $dueSoonIds);
    }
}
