<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
        $this->client = Client::create(['name' => 'Acme Corp']);
    }

    public function test_index_displays_projects(): void
    {
        Project::create(['client_id' => $this->client->id, 'name' => 'Website', 'status' => 'active']);

        $response = $this->get(route('projects.index'));

        $response->assertOk();
        $response->assertSee('Website');
    }

    public function test_index_filters_by_status(): void
    {
        Project::create(['client_id' => $this->client->id, 'name' => 'Active P', 'status' => 'active']);
        Project::create(['client_id' => $this->client->id, 'name' => 'Paused P', 'status' => 'paused']);

        $response = $this->get(route('projects.index', ['status' => 'active']));

        $response->assertOk();
        $response->assertSee('Active P');
        $response->assertDontSee('Paused P');
    }

    public function test_store_creates_project(): void
    {
        $response = $this->post(route('projects.store'), [
            'client_id' => $this->client->id,
            'name' => 'New Project',
            'description' => 'A test project',
            'status' => 'active',
            'budget' => 5000,
            'starts_on' => '2026-09-01',
            'ends_on' => '2026-12-31',
        ]);

        $project = Project::where('name', 'New Project')->first();

        $this->assertNotNull($project);
        $this->assertSame($this->client->id, $project->client_id);
        $this->assertSame($this->user->id, $project->user_id);
        $this->assertEquals(5000.00, (float) $project->budget);
        $response->assertRedirect(route('projects.show', $project));
    }

    public function test_store_requires_client_id_and_name(): void
    {
        $this->post(route('projects.store'), ['status' => 'active'])
            ->assertSessionHasErrors(['client_id', 'name']);
    }

    public function test_store_rejects_foreign_client(): void
    {
        $otherUser = User::factory()->create();
        $this->actingAs($otherUser);
        $foreignClient = Client::create(['name' => 'Foreign']);
        $this->actingAs($this->user);

        $this->post(route('projects.store'), [
            'client_id' => $foreignClient->id,
            'name' => 'Hack',
            'status' => 'active',
        ])->assertSessionHasErrors('client_id');
    }

    public function test_update_modifies_project(): void
    {
        $project = Project::create([
            'client_id' => $this->client->id,
            'name' => 'Old Name',
            'status' => 'active',
        ]);

        $this->put(route('projects.update', $project), [
            'client_id' => $this->client->id,
            'name' => 'New Name',
            'status' => 'completed',
        ]);

        $this->assertSame('New Name', $project->fresh()->name);
        $this->assertSame('completed', $project->fresh()->status);
    }

    public function test_destroy_deletes_project(): void
    {
        $project = Project::create([
            'client_id' => $this->client->id,
            'name' => 'Delete Me',
            'status' => 'active',
        ]);

        $this->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_ends_on_must_be_after_starts_on(): void
    {
        $this->post(route('projects.store'), [
            'client_id' => $this->client->id,
            'name' => 'Bad Dates',
            'status' => 'active',
            'starts_on' => '2026-12-31',
            'ends_on' => '2026-01-01',
        ])->assertSessionHasErrors('ends_on');
    }
}
