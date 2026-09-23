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

class CalendarTest extends TestCase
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
        $client = Client::create(['name' => 'Cal Co', 'email' => 'cal@test.com']);

        return Project::create([
            'client_id' => $client->id,
            'name' => 'Website rebuild',
            'status' => 'active',
            'starts_on' => today(),
            'ends_on' => today()->addDays(10),
        ]);
    }

    public function test_calendar_page_loads_with_month_view_by_default(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($user)->get(route('calendar.index'));

        $response->assertOk();
        $response->assertSee('Calendar');
        $response->assertSee('cal-month');
        $response->assertDontSee('cal-grid-week');
    }

    public function test_month_view_shows_dots_for_items_on_their_due_dates(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        $task = Task::create([
            'project_id' => $project->id,
            'title' => 'Design homepage',
            'status' => 'open',
            'priority' => 'high',
            // Due today so the item always falls inside the displayed month.
            'due_on' => today(),
        ]);

        $response = $this->actingAs($user)->get(route('calendar.index'));

        $response->assertOk();
        // The task data must reach the day panel payload
        $response->assertSee('Design homepage');
        $response->assertSee(route('tasks.show', $task));
    }

    public function test_week_view_shows_full_chips_instead_of_dots(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        Task::create([
            'project_id' => $project->id,
            'title' => 'Polish hero section',
            'status' => 'open',
            'priority' => 'medium',
            // A mid-week day that is always inside the displayed week.
            'due_on' => Carbon::today()->startOfWeek(Carbon::MONDAY)->addDays(2),
        ]);

        $response = $this->actingAs($user)->get(route('calendar.index', ['view' => 'week']));

        $response->assertOk();
        $response->assertSee('cal-grid-week');
        $response->assertSee('Polish hero section');
        $response->assertDontSee('cal-month');
    }

    public function test_invoices_and_projects_appear_on_their_due_dates(): void
    {
        $user = $this->makeUser();
        $this->makeProject();
        $client = Client::create(['name' => 'Invoice Client', 'email' => 'inv@test.com']);

        $invoice = Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => Invoice::STATUS_SENT,
            'issue_date' => today()->subDays(3),
            // Due today so the item always falls inside the displayed month.
            'due_date' => today(),
            'amount' => 500.00,
        ]);

        $response = $this->actingAs($user)->get(route('calendar.index'));

        $response->assertOk();
        $response->assertSee('INV-00001');
        $response->assertSee(route('invoices.show', $invoice));
        $response->assertSee('Website rebuild'); // project deadline from makeProject
    }

    public function test_overdue_items_get_overdue_marker_and_header_badge(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        Task::create([
            'project_id' => $project->id,
            'title' => 'Late task',
            'status' => 'open',
            'priority' => 'medium',
            'due_on' => today()->subDays(5),
        ]);

        // Overdue month: navigate to last month where the task is visible
        $response = $this->actingAs($user)->get(route('calendar.index', [
            'date' => today()->subMonth()->format('Y-m-d'),
        ]));

        $response->assertOk();
        $response->assertSee('cal-dot-overdue');
        $response->assertSee('1 overdue');
    }

    public function test_done_tasks_are_not_marked_overdue(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        Task::create([
            'project_id' => $project->id,
            'title' => 'Finished late task',
            'status' => 'done',
            'priority' => 'medium',
            'due_on' => today()->subDays(5),
        ]);

        $response = $this->actingAs($user)->get(route('calendar.index'));

        $response->assertOk();
        // No red header badge; the legend shows "Overdue" but the payload
        // must not contain a single overdue item.
        $response->assertDontSee('1 overdue');
        $this->assertFalse(str_contains($response->getContent(), '"overdue":true'), 'Done task must not be flagged overdue in the payload.');
    }

    public function test_type_filter_only_shows_requested_type(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        Task::create([
            'project_id' => $project->id,
            'title' => 'Task to filter away',
            'status' => 'open',
            'priority' => 'low',
            'due_on' => today()->addDays(1),
        ]);

        $response = $this->actingAs($user)->get(route('calendar.index', ['type' => 'invoice']));

        $response->assertOk();
        $response->assertDontSee('Task to filter away');
        $response->assertSee('Website rebuild'); // project deadline remains
    }

    public function test_overdue_only_filter_hides_non_overdue_items(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        Task::create([
            'project_id' => $project->id,
            'title' => 'Future task',
            'status' => 'open',
            'priority' => 'low',
            'due_on' => today()->addDays(15),
        ]);

        $overdueOn = today()->subDays(15);

        Task::create([
            'project_id' => $project->id,
            'title' => 'Ancient task',
            'status' => 'open',
            'priority' => 'high',
            'due_on' => $overdueOn,
        ]);

        // Show the month that actually contains the overdue task. Anchoring on
        // the task's own due date keeps this stable wherever "today" falls in
        // the month — today()->subMonth() can land in a month the task is not in.
        $response = $this->actingAs($user)->get(route('calendar.index', [
            'status' => 'overdue',
            'date' => $overdueOn->format('Y-m-d'),
        ]));

        $response->assertOk();
        $response->assertSee('Ancient task');
        $response->assertDontSee('Future task');
    }

    public function test_search_matches_titles_and_client_names(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        Task::create([
            'project_id' => $project->id,
            'title' => 'Kickoff meeting notes',
            'status' => 'open',
            'priority' => 'low',
            'due_on' => today()->addDays(2),
        ]);

        Task::create([
            'project_id' => $project->id,
            'title' => 'Other unrelated task',
            'status' => 'open',
            'priority' => 'low',
            'due_on' => today()->addDays(2),
        ]);

        $byTitle = $this->actingAs($user)->get(route('calendar.index', ['search' => 'Kickoff']));
        $byTitle->assertOk();
        $byTitle->assertSee('Kickoff meeting notes');
        $byTitle->assertDontSee('Other unrelated task');

        // Subtitle search matches the client name
        $byClient = $this->actingAs($user)->get(route('calendar.index', ['search' => 'Cal Co']));
        $byClient->assertOk();
        $byClient->assertSee('Kickoff meeting notes');
    }

    public function test_quick_create_task_from_calendar_stays_on_calendar(): void
    {
        $user = $this->makeUser();
        $project = $this->makeProject();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'from' => 'calendar',
            'view' => 'month',
            'focused' => today()->addDays(3)->format('Y-m-d'),
            'project_id' => $project->id,
            'title' => 'Calendar-created task',
            'description' => '',
            'status' => 'open',
            'priority' => 'medium',
            'due_on' => today()->addDays(3)->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('calendar.index', ['view' => 'month', 'date' => today()->addDays(3)->format('Y-m-d')]));
        $this->assertDatabaseHas('tasks', ['title' => 'Calendar-created task']);
    }

    public function test_calendar_requires_authentication(): void
    {
        $this->get(route('calendar.index'))->assertRedirect(route('login'));
    }
}
