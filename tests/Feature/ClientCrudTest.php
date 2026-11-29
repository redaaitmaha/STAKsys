<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_index_displays_clients(): void
    {
        Client::create(['name' => 'Acme Corp', 'email' => 'acme@test.com']);
        Client::create(['name' => 'Beta Inc', 'email' => 'beta@test.com']);

        $response = $this->get(route('clients.index'));

        $response->assertOk();
        $response->assertSee('Acme Corp');
        $response->assertSee('Beta Inc');
    }

    public function test_index_searches_by_name(): void
    {
        Client::create(['name' => 'Acme Corp', 'email' => 'acme@test.com']);
        Client::create(['name' => 'Beta Inc', 'email' => 'beta@test.com']);

        $response = $this->get(route('clients.index', ['search' => 'Acme']));

        $response->assertOk();
        $response->assertSee('Acme Corp');
        $response->assertDontSee('Beta Inc');
    }

    public function test_create_entry_point_is_the_index_modal(): void
    {
        // The duplicate full-page /clients/create route is retired: clients are
        // created from the modal on the index, which this query string opens.
        $this->get(route('clients.index', ['new' => 1]))->assertOk();
        $this->get('/clients/create')->assertNotFound();
    }

    public function test_store_creates_client(): void
    {
        $response = $this->post(route('clients.store'), [
            'name' => 'New Client',
            'email' => 'new@client.com',
            'phone' => '+1234567890',
            'company' => 'New Co',
            'address' => '123 Main St',
            'city' => 'Casablanca',
            'state' => 'CS',
            'zip' => '20000',
            'tax_id' => 'ICE-123',
            'notes' => 'VIP client',
        ]);

        $client = Client::where('name', 'New Client')->first();

        $this->assertNotNull($client);
        $this->assertSame('new@client.com', $client->email);
        $this->assertSame('+1234567890', $client->phone);
        $this->assertSame('New Co', $client->company);
        $this->assertSame($this->user->id, $client->user_id);
        $response->assertRedirect(route('clients.show', $client));
    }

    public function test_store_requires_name(): void
    {
        $this->post(route('clients.store'), ['email' => 'test@test.com'])
            ->assertSessionHasErrors('name');
    }

    public function test_show_displays_client_details(): void
    {
        $client = Client::create(['name' => 'Acme Corp', 'email' => 'acme@test.com']);

        $response = $this->get(route('clients.show', $client));

        $response->assertOk();
        $response->assertSee('Acme Corp');
    }

    public function test_edit_page_renders(): void
    {
        $client = Client::create(['name' => 'Acme Corp']);

        $this->get(route('clients.edit', $client))->assertOk();
    }

    public function test_update_modifies_client(): void
    {
        $client = Client::create(['name' => 'Old Name', 'email' => 'old@test.com']);

        $response = $this->put(route('clients.update', $client), [
            'name' => 'New Name',
            'email' => 'new@test.com',
        ]);

        $this->assertSame('New Name', $client->fresh()->name);
        $this->assertSame('new@test.com', $client->fresh()->email);
        $response->assertRedirect(route('clients.show', $client));
    }

    public function test_destroy_deletes_client(): void
    {
        $client = Client::create(['name' => 'Delete Me']);

        $this->delete(route('clients.destroy', $client))
            ->assertRedirect(route('clients.index'));

        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }

    public function test_unauthenticated_user_cannot_access_clients(): void
    {
        auth()->logout();

        $this->get(route('clients.index'))->assertRedirect(route('login'));
    }
}
