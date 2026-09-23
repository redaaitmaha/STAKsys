<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Invoice $invoice;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);

        $client = Client::create(['name' => 'Acme']);
        $this->invoice = Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subMonth(),
            'due_date' => today()->addWeek(),
            'amount' => 1000.00,
        ]);
    }

    public function test_index_displays_payments(): void
    {
        Payment::create([
            'invoice_id' => $this->invoice->id,
            'amount' => 500.00,
            'paid_on' => today(),
            'method' => 'bank transfer',
        ]);

        $response = $this->get(route('payments.index'));

        $response->assertOk();
        $response->assertSee('INV-00001');
    }

    public function test_index_filters_by_invoice(): void
    {
        $client = Client::create(['name' => 'Beta']);
        $invoice2 = Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00002',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today(),
            'amount' => 200.00,
        ]);

        Payment::create(['invoice_id' => $this->invoice->id, 'amount' => 100.00, 'paid_on' => today()]);
        Payment::create(['invoice_id' => $invoice2->id, 'amount' => 50.00, 'paid_on' => today()]);

        $response = $this->get(route('payments.index', ['invoice_id' => $this->invoice->id]));

        $response->assertOk();
        $response->assertSee('INV-00001');
    }

    public function test_store_creates_payment_and_syncs_invoice_status(): void
    {
        $response = $this->post(route('payments.store'), [
            'invoice_id' => $this->invoice->id,
            'amount' => 400.00,
            'paid_on' => '2026-09-15',
            'method' => 'cash',
            'notes' => 'Partial payment',
        ]);

        $payment = Payment::where('invoice_id', $this->invoice->id)->first();

        $this->assertNotNull($payment);
        $this->assertEquals(400.00, (float) $payment->amount);
        $this->assertSame($this->user->id, $payment->user_id);
        $this->assertSame(Invoice::STATUS_PARTIAL, $this->invoice->fresh()->status);
        $response->assertRedirect(route('payments.show', $payment));
    }

    public function test_store_full_payment_marks_invoice_paid(): void
    {
        $this->post(route('payments.store'), [
            'invoice_id' => $this->invoice->id,
            'amount' => 1000.00,
            'paid_on' => today()->toDateString(),
        ]);

        $this->assertSame(Invoice::STATUS_PAID, $this->invoice->fresh()->status);
    }

    public function test_store_requires_amount_and_invoice(): void
    {
        $this->post(route('payments.store'), ['paid_on' => today()->toDateString()])
            ->assertSessionHasErrors(['invoice_id', 'amount']);
    }

    public function test_store_rejects_foreign_invoice(): void
    {
        $otherUser = User::factory()->create();
        $this->actingAs($otherUser);
        $foreignClient = Client::create(['name' => 'Foreign']);
        $foreignInvoice = Invoice::create([
            'client_id' => $foreignClient->id,
            'number' => 'INV-F0001',
            'status' => 'sent',
            'issue_date' => today(),
            'amount' => 100.00,
        ]);
        $this->actingAs($this->user);

        $this->post(route('payments.store'), [
            'invoice_id' => $foreignInvoice->id,
            'amount' => 50.00,
            'paid_on' => today()->toDateString(),
        ])->assertSessionHasErrors('invoice_id');
    }

    public function test_update_modifies_payment_and_resyncs_status(): void
    {
        $payment = Payment::create([
            'invoice_id' => $this->invoice->id,
            'amount' => 400.00,
            'paid_on' => today(),
        ]);
        $this->invoice->syncStatus();
        $this->assertSame(Invoice::STATUS_PARTIAL, $this->invoice->fresh()->status);

        $this->put(route('payments.update', $payment), [
            'invoice_id' => $this->invoice->id,
            'amount' => 1000.00,
            'paid_on' => today()->toDateString(),
        ]);

        $this->assertEquals(1000.00, (float) $payment->fresh()->amount);
        $this->assertSame(Invoice::STATUS_PAID, $this->invoice->fresh()->status);
    }

    public function test_destroy_soft_deletes_and_resyncs_invoice(): void
    {
        $payment = Payment::create([
            'invoice_id' => $this->invoice->id,
            'amount' => 500.00,
            'paid_on' => today(),
        ]);
        $this->invoice->syncStatus();
        $this->assertSame(Invoice::STATUS_PARTIAL, $this->invoice->fresh()->status);

        $this->delete(route('payments.destroy', $payment))->assertRedirect(route('payments.index'));

        $this->assertSoftDeleted('payments', ['id' => $payment->id]);
        $this->assertSame(Invoice::STATUS_SENT, $this->invoice->fresh()->status);
    }

    public function test_restore_recalculates_invoice_status(): void
    {
        $payment = Payment::create([
            'invoice_id' => $this->invoice->id,
            'amount' => 500.00,
            'paid_on' => today(),
        ]);
        $this->invoice->syncStatus();

        $payment->delete();
        $this->invoice->syncStatus();
        $this->assertSame(Invoice::STATUS_SENT, $this->invoice->fresh()->status);

        $this->post(route('payments.restore', $payment))
            ->assertRedirect(route('payments.index'));

        $this->assertSame(Invoice::STATUS_PARTIAL, $this->invoice->fresh()->status);
    }
}
