<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommandPaletteTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_search_requires_auth(): void
    {
        $this->get(route('search'))
            ->assertRedirect(route('login'));
    }

    public function test_search_returns_grouped_results(): void
    {
        $this->actingAs($this->user);

        $client = Client::create(['name' => 'Acme Corp', 'email' => 'acme@example.com']);
        $project = Project::create(['client_id' => $client->id, 'name' => 'Website Redesign', 'status' => 'active']);
        $invoice = Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00001',
            'status' => 'sent',
            'issue_date' => today(),
            'due_date' => today()->addWeek(),
            'amount' => 100.00,
        ]);

        $this->actingAs($this->user)
            ->getJson(route('search', ['q' => 'acme']))
            ->assertOk()
            ->assertJsonStructure([
                'clients' => [['type', 'label', 'sub', 'url']],
                'projects' => [],
                'invoices' => [],
            ])
            ->assertJsonPath('clients.0.label', 'Acme Corp')
            ->assertJsonPath('clients.0.type', 'Client');
    }

    public function test_search_empty_query_returns_empty_groups(): void
    {
        $this->actingAs($this->user)
            ->getJson(route('search'))
            ->assertOk()
            ->assertExactJson(['clients' => [], 'projects' => [], 'invoices' => []]);
    }

    public function test_search_matches_each_record_type(): void
    {
        $this->actingAs($this->user);

        $client = Client::create(['name' => 'Acme Corp', 'email' => 'acme@example.com']);
        $project = Project::create(['client_id' => $client->id, 'name' => 'Website Redesign', 'status' => 'active']);
        $invoice = Invoice::create([
            'client_id' => $client->id,
            'number' => 'INV-00042',
            'status' => 'sent',
            'issue_date' => today(),
            'due_date' => today()->addWeek(),
            'amount' => 100.00,
        ]);

        $this->actingAs($this->user)->getJson(route('search', ['q' => 'redesign']))
            ->assertJsonPath('projects.0.label', 'Website Redesign');

        $this->actingAs($this->user)->getJson(route('search', ['q' => 'INV-00042']))
            ->assertJsonPath('invoices.0.label', 'INV-00042');

        $this->actingAs($this->user)->getJson(route('search', ['q' => 'acme@example.com']))
            ->assertJsonPath('clients.0.label', 'Acme Corp');
    }

    public function test_search_returns_no_results_for_missing_term(): void
    {
        $this->actingAs($this->user);

        Client::create(['name' => 'Acme Corp', 'email' => 'acme@example.com']);

        $this->getJson(route('search', ['q' => 'zzzzz']))
            ->assertOk()
            ->assertJsonPath('clients', [])
            ->assertJsonPath('projects', [])
            ->assertJsonPath('invoices', []);
    }
}
