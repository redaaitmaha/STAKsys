<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DashboardCalendarWidgetTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }

    private function makeProject(): Project
    {
        $client = Client::create(['name' => 'Widget Co', 'email' => 'widget@test.com']);

        return Project::create([
            'client_id' => $client->id,
            'name' => 'Widget project',
            'status' => 'active',
            'starts_on' => today(),
        ]);
    }

    public function test_dashboard_shows_week_widget_in_place_of_recent_tables(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('This Week');
        $response->assertSee('View full calendar');
        $response->assertSee(route('calendar.index', ['view' => 'week']));
        // Recent tables are gone
        $response->assertDontSee('Recent invoices');
        $response->assertDontSee('Recent projects');
        // Overdue invoices table stays (not redundant: week strip covers current week only)
        $response->assertSee('Overdue invoices');
    }

    public function test_widget_lists_current_week_items_as_chips(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        $wednesday = Carbon::today()->startOfWeek(Carbon::MONDAY)->addDays(2);

        Task::create([
            'project_id' => $project->id,
            'title' => 'Widget task',
            'status' => 'open',
            'priority' => 'medium',
            'due_on' => $wednesday,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Widget task');
        $response->assertSee('cal-chip');
    }

    public function test_widget_caps_chips_per_day_with_more_link(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        $friday = Carbon::today()->startOfWeek(Carbon::MONDAY)->addDays(4);

        for ($i = 1; $i <= 6; $i++) {
            Task::create([
                'project_id' => $project->id,
                'title' => "Task number {$i}",
                'status' => 'open',
                'priority' => 'low',
                'due_on' => $friday,
            ]);
        }

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        // First 4 visible
        $response->assertSee('Task number 1');
        $response->assertSee('Task number 4');
        // The 5th and 6th are collapsed behind the "+2 more" link
        $response->assertDontSee('Task number 5');
        $response->assertSee('+2 more');
    }

    public function test_widget_marks_overdue_items_with_flag_and_badge(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        // Overdue: due Monday this week (or earlier), open status
        $monday = Carbon::today()->startOfWeek(Carbon::MONDAY);

        Task::create([
            'project_id' => $project->id,
            'title' => 'Past due task',
            'status' => 'open',
            'priority' => 'high',
            'due_on' => $monday->copy()->subDay(), // Sunday last week — overdue
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('1 overdue');
    }

    public function test_widget_highlights_today_column(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('cal-today');
    }

    public function test_widget_shows_invoice_and_project_deadline_chips(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        // Invoice due mid-week
        $client = Client::create(['name' => 'Widget Client', 'email' => 'wc@test.com']);
        Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subDays(3),
            'due_date' => Carbon::today()->startOfWeek(Carbon::MONDAY)->addDays(3),
            'amount' => 250.00,
        ]);

        // Project deadline Friday
        $project->update(['ends_on' => Carbon::today()->startOfWeek(Carbon::MONDAY)->addDays(4)]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('INV-00001');
        $response->assertSee('Widget project');
    }
}
