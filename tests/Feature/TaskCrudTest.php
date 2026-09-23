<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);

        $client = Client::create(['name' => 'Acme']);
        $this->project = Project::create([
            'client_id' => $client->id,
            'name' => 'Project A',
            'status' => 'active',
        ]);
    }

    public function test_index_displays_tasks(): void
    {
        Task::create(['project_id' => $this->project->id, 'title' => 'Design mockup', 'status' => 'open', 'priority' => 'high']);

        $response = $this->get(route('tasks.index'));

        $response->assertOk();
        $response->assertSee('Design mockup');
    }

    public function test_index_filters_by_status(): void
    {
        Task::create(['project_id' => $this->project->id, 'title' => 'Open task', 'status' => 'open', 'priority' => 'low']);
        Task::create(['project_id' => $this->project->id, 'title' => 'Done task', 'status' => 'done', 'priority' => 'low']);

        $response = $this->get(route('tasks.index', ['status' => 'open']));

        $response->assertOk();
        $response->assertSee('Open task');
        $response->assertDontSee('Done task');
    }

    public function test_index_filters_by_project(): void
    {
        $client = Client::create(['name' => 'Beta']);
        $project2 = Project::create(['client_id' => $client->id, 'name' => 'Project B', 'status' => 'active']);

        Task::create(['project_id' => $this->project->id, 'title' => 'Task A', 'status' => 'open', 'priority' => 'low']);
        Task::create(['project_id' => $project2->id, 'title' => 'Task B', 'status' => 'open', 'priority' => 'low']);

        $response = $this->get(route('tasks.index', ['project_id' => $this->project->id]));

        $response->assertOk();
        $response->assertSee('Task A');
        $response->assertDontSee('Task B');
    }

    public function test_store_creates_task(): void
    {
        $response = $this->post(route('tasks.store'), [
            'project_id' => $this->project->id,
            'title' => 'New Task',
            'description' => 'Task details',
            'status' => 'open',
            'priority' => 'high',
            'due_on' => '2026-10-01',
        ]);

        $task = Task::where('title', 'New Task')->first();

        $this->assertNotNull($task);
        $this->assertSame($this->project->id, $task->project_id);
        $this->assertSame($this->user->id, $task->user_id);
        $this->assertSame('high', $task->priority);
        $response->assertRedirect(route('tasks.index', ['project_id' => $this->project->id]));
    }

    public function test_store_validates_required_fields(): void
    {
        $this->post(route('tasks.store'), [])
            ->assertSessionHasErrors(['project_id', 'title', 'status', 'priority']);
    }

    public function test_store_validates_status_enum(): void
    {
        $this->post(route('tasks.store'), [
            'project_id' => $this->project->id,
            'title' => 'Bad Status',
            'status' => 'invalid',
            'priority' => 'low',
        ])->assertSessionHasErrors('status');
    }

    public function test_show_displays_task(): void
    {
        $task = Task::create([
            'project_id' => $this->project->id,
            'title' => 'View me',
            'status' => 'open',
            'priority' => 'medium',
        ]);

        $response = $this->get(route('tasks.show', $task));

        $response->assertOk();
        $response->assertSee('View me');
    }

    public function test_update_modifies_task(): void
    {
        $task = Task::create([
            'project_id' => $this->project->id,
            'title' => 'Old Title',
            'status' => 'open',
            'priority' => 'low',
        ]);

        $this->put(route('tasks.update', $task), [
            'project_id' => $this->project->id,
            'title' => 'New Title',
            'status' => 'in_progress',
            'priority' => 'high',
        ]);

        $fresh = $task->fresh();
        $this->assertSame('New Title', $fresh->title);
        $this->assertSame('in_progress', $fresh->status);
        $this->assertSame('high', $fresh->priority);
    }

    public function test_destroy_soft_deletes_task(): void
    {
        $task = Task::create([
            'project_id' => $this->project->id,
            'title' => 'Delete me',
            'status' => 'open',
            'priority' => 'low',
        ]);

        $this->delete(route('tasks.destroy', $task))->assertRedirect();

        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
        $this->assertNull(Task::find($task->id));
    }

    public function test_calendar_redirect_from_store(): void
    {
        $response = $this->post(route('tasks.store'), [
            'from' => 'calendar',
            'view' => 'month',
            'focused' => '2026-10-05',
            'project_id' => $this->project->id,
            'title' => 'Cal Task',
            'status' => 'open',
            'priority' => 'medium',
            'due_on' => '2026-10-05',
        ]);

        $response->assertRedirect(route('calendar.index', ['view' => 'month', 'date' => '2026-10-05']));
    }
}
