<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }

    private function makeOverdueInvoice(int $daysOverdue = 10): Invoice
    {
        $client = Client::create(['name' => 'Overdue Co', 'email' => 'overdue@test.com']);

        return Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-'.str_pad((string) Invoice::count() + 1, 5, '0', STR_PAD_LEFT),
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subDays($daysOverdue + 10),
            'due_date' => today()->subDays($daysOverdue),
            'amount' => 500.00,
        ]);
    }

    private function makeDueSoonInvoice(): Invoice
    {
        $client = Client::create(['name' => 'Soon Co', 'email' => 'soon@test.com']);

        return Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-'.str_pad((string) Invoice::count() + 1, 5, '0', STR_PAD_LEFT),
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subDays(3),
            'due_date' => today()->addDays(3),
            'amount' => 300.00,
        ]);
    }

    public function test_bell_shows_unread_count_matching_unread_alerts(): void
    {
        $user = $this->makeUser();
        $this->makeOverdueInvoice();
        $this->makeDueSoonInvoice();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('data-notif-count="2"', false);
        $response->assertSee('2 new');
    }

    public function test_no_badge_when_no_actionable_alerts(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertDontSee('data-notif-count');
        $response->assertDontSee('is-unread');
        $response->assertSee('All caught up');
    }

    public function test_mark_all_read_stores_state_and_clears_badge(): void
    {
        $user = $this->makeUser();
        $this->makeOverdueInvoice();

        $first = $this->actingAs($user)->get(route('dashboard'));
        $first->assertSee('data-notif-count="1"', false);

        $mark = $this->actingAs($user)->postJson(route('notifications.read'));
        $mark->assertOk()->assertJson(['read' => true]);

        $second = $this->actingAs($user)->get(route('dashboard'));
        $second->assertOk();
        $second->assertDontSee('data-notif-count');
        $second->assertDontSee('is-unread');
        $second->assertSee('Mark all as read', false);
    }

    public function test_changed_alert_count_resurfaces_as_unread(): void
    {
        $user = $this->makeUser();
        $this->makeOverdueInvoice();

        $this->actingAs($user)->postJson(route('notifications.read'));

        // a second overdue invoice changes the signature overdue:1 -> overdue:2
        $this->makeOverdueInvoice();

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('data-notif-count="1"', false);
        $response->assertSee('2 invoices overdue');
    }

    public function test_notifications_dropdown_lists_alerts_and_tips(): void
    {
        $user = $this->makeUser();
        $this->makeOverdueInvoice();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Notifications');
        $response->assertSee('1 invoice overdue — payment reminder needed.');
        $response->assertSee(route('invoices.index', ['status' => 'overdue']));
        $response->assertSee('Stax tip');
    }

    public function test_read_route_requires_authentication(): void
    {
        $this->postJson(route('notifications.read'))->assertUnauthorized();
    }
}
