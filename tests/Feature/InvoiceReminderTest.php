<?php

namespace Tests\Feature;

use App\Mail\InvoiceOverdueReminder;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InvoiceReminderTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);

        $this->client = Client::create(['name' => 'Acme Corp', 'email' => 'acme@example.com']);
    }

    public function test_it_reminds_about_an_overdue_invoice(): void
    {
        Mail::fake();

        $invoice = $this->overdueInvoice();

        $this->artisan('invoices:remind-overdue')->assertSuccessful();

        Mail::assertSent(InvoiceOverdueReminder::class, fn ($mail) => $mail->hasTo('acme@example.com')
            && $mail->invoice->id === $invoice->id);

        $this->assertNotNull($invoice->fresh()->last_reminded_at);
    }

    public function test_it_does_not_remind_twice_inside_the_interval(): void
    {
        Mail::fake();

        $this->overdueInvoice();

        $this->artisan('invoices:remind-overdue')->assertSuccessful();
        $this->artisan('invoices:remind-overdue')->assertSuccessful();

        Mail::assertSent(InvoiceOverdueReminder::class, 1);
    }

    public function test_it_reminds_again_once_the_interval_has_passed(): void
    {
        Mail::fake();

        $invoice = $this->overdueInvoice();
        $invoice->forceFill(['last_reminded_at' => now()->subDays(5)])->save();

        $this->artisan('invoices:remind-overdue')->assertSuccessful();

        Mail::assertSent(InvoiceOverdueReminder::class, 1);
    }

    public function test_it_ignores_settled_invoices(): void
    {
        Mail::fake();

        $this->overdueInvoice(['status' => Invoice::STATUS_PAID]);

        $this->artisan('invoices:remind-overdue')->assertSuccessful();

        Mail::assertNothingSent();
    }

    public function test_it_skips_clients_without_an_email(): void
    {
        Mail::fake();

        $this->client->update(['email' => null]);
        $this->overdueInvoice();

        $this->artisan('invoices:remind-overdue')->assertSuccessful();

        Mail::assertNothingSent();
    }

    private function overdueInvoice(array $overrides = []): Invoice
    {
        return Invoice::create(array_merge([
            'client_id' => $this->client->id,
            'number' => 'INV-'.fake()->unique()->numerify('#####'),
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subMonth(),
            'due_date' => today()->subWeek(),
            'amount' => 750.00,
        ], $overrides));
    }
}
