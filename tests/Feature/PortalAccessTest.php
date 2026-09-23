<?php

namespace Tests\Feature;

use App\Mail\WelcomeToPortal;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PortalAccessTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /*
    |--------------------------------------------------------------------------
    | One-step create (dashboard "New Client")
    |--------------------------------------------------------------------------
    */

    public function test_the_dashboard_links_straight_into_the_new_client_form(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('clients.index', ['new' => 1]));

        $this->get(route('clients.index', ['new' => 1]))->assertOk();
    }

    public function test_a_client_can_be_created_with_a_password_in_one_step(): void
    {
        Mail::fake();

        $this->post(route('clients.store'), [
            'name' => 'Acme Corp',
            'email' => 'acme@example.com',
            'portal_password' => 'super-secret-1',
        ])->assertRedirect();

        $client = Client::firstOrFail();

        $this->assertTrue($client->hasPortalAccount());
        $this->assertSame(Client::PORTAL_ACTIVE, $client->portalStatus());
        $this->assertTrue(Hash::check('super-secret-1', $client->password));

        // A password is handed over by the agency, never emailed.
        Mail::assertNothingSent();
    }

    public function test_a_client_can_be_created_with_an_emailed_invitation(): void
    {
        Mail::fake();

        $this->post(route('clients.store'), [
            'name' => 'Beta Ltd',
            'email' => 'beta@example.com',
            'send_invite' => '1',
        ])->assertRedirect();

        $client = Client::firstOrFail();

        $this->assertSame(Client::PORTAL_INVITED, $client->portalStatus());
        $this->assertNull($client->password);
        $this->assertNotNull($client->invitation_token);

        Mail::assertSent(WelcomeToPortal::class, fn ($mail) => $mail->hasTo('beta@example.com'));
    }

    public function test_a_password_suppresses_the_invitation_email(): void
    {
        Mail::fake();

        $this->post(route('clients.store'), [
            'name' => 'Gamma',
            'email' => 'gamma@example.com',
            'portal_password' => 'super-secret-1',
            'send_invite' => '1',
        ])->assertRedirect();

        $client = Client::firstOrFail();

        $this->assertTrue($client->hasPortalAccount());
        $this->assertNull($client->invitation_token, 'Setting a password should clear any invite.');
        Mail::assertNothingSent();
    }

    public function test_a_client_can_still_be_created_without_portal_access(): void
    {
        Mail::fake();

        $this->post(route('clients.store'), ['name' => 'No Portal'])->assertRedirect();

        $client = Client::firstOrFail();

        $this->assertSame(Client::PORTAL_NONE, $client->portalStatus());
        Mail::assertNothingSent();
    }

    public function test_a_short_creation_password_is_rejected(): void
    {
        $this->post(route('clients.store'), [
            'name' => 'Acme',
            'portal_password' => 'short',
        ])->assertSessionHasErrors('portal_password');

        $this->assertSame(0, Client::count());
    }

    /*
    |--------------------------------------------------------------------------
    | Portal access panel on the client page
    |--------------------------------------------------------------------------
    */

    public function test_the_client_page_shows_the_access_state_and_links(): void
    {
        $client = Client::create(['name' => 'Acme Corp', 'email' => 'acme@example.com']);

        $this->get(route('clients.show', $client))
            ->assertOk()
            ->assertSee('Portal access')
            ->assertSee('No portal access')
            ->assertSee(route('portal.login'));

        $client->ensureInvitationToken();

        $this->get(route('clients.show', $client))
            ->assertOk()
            ->assertSee('Invite pending')
            ->assertSee(route('portal.password.setup', $client->invitation_token));

        $client->grantPortalAccess('super-secret-1');

        $this->get(route('clients.show', $client))
            ->assertOk()
            ->assertSee('Active')
            ->assertDontSee('Invite link');
    }

    public function test_the_agency_can_set_a_password_for_a_client(): void
    {
        Mail::fake();

        $client = Client::create(['name' => 'Acme Corp', 'email' => 'acme@example.com']);

        $this->post(route('clients.portal-password', $client), [
            'password' => 'shared-by-hand-9',
            'password_confirmation' => 'shared-by-hand-9',
        ])->assertRedirect();

        $client->refresh();

        $this->assertTrue(Hash::check('shared-by-hand-9', $client->password));
        $this->assertNotNull($client->email_verified_at);
        Mail::assertNothingSent();
    }

    public function test_setting_a_password_requires_confirmation(): void
    {
        $client = Client::create(['name' => 'Acme Corp']);

        $this->post(route('clients.portal-password', $client), [
            'password' => 'shared-by-hand-9',
            'password_confirmation' => 'something-else',
        ])->assertSessionHasErrors('password');

        $this->assertNull($client->fresh()->password);
    }

    public function test_a_password_reset_consumes_an_outstanding_invite(): void
    {
        $client = Client::create(['name' => 'Acme Corp']);
        $client->ensureInvitationToken();

        $token = $client->invitation_token;

        $this->post(route('clients.portal-password', $client), [
            'password' => 'shared-by-hand-9',
            'password_confirmation' => 'shared-by-hand-9',
        ])->assertRedirect();

        $this->assertNull($client->fresh()->invitation_token);

        // The old setup link is dead.
        $this->post(route('portal.password.set'), [
            'token' => $token,
            'password' => 'hijack-attempt-1',
            'password_confirmation' => 'hijack-attempt-1',
        ])->assertSessionHasErrors('token');
    }

    public function test_a_shareable_link_can_be_created_without_emailing_anyone(): void
    {
        Mail::fake();

        $client = Client::create(['name' => 'Walk In', 'email' => null]);

        $this->post(route('clients.portal-link', $client))->assertRedirect();

        $client->refresh();

        $this->assertSame(Client::PORTAL_INVITED, $client->portalStatus());
        $this->assertNotNull($client->invitation_token);
        Mail::assertNothingSent();

        $this->get(route('clients.show', $client))
            ->assertOk()
            ->assertSee(route('portal.password.setup', $client->invitation_token));
    }

    public function test_the_shared_link_lets_the_client_activate_their_account(): void
    {
        $client = Client::create(['name' => 'Walk In', 'email' => null]);

        $this->post(route('clients.portal-link', $client));

        $client->refresh();

        $this->post(route('portal.password.set'), [
            'token' => $client->invitation_token,
            'password' => 'chosen-by-client-1',
            'password_confirmation' => 'chosen-by-client-1',
        ])->assertRedirect(route('portal.dashboard'));

        $this->assertAuthenticatedAs($client->fresh(), 'client');
        $this->assertTrue($client->fresh()->hasPortalAccount());
    }

    public function test_emailing_an_invitation_needs_an_address(): void
    {
        Mail::fake();

        $client = Client::create(['name' => 'No Email']);

        $this->post(route('clients.invite', $client))
            ->assertRedirect()
            ->assertSessionHas('toast.variant', 'error');

        Mail::assertNothingSent();
        $this->assertNull($client->fresh()->invitation_token);
    }

    public function test_an_active_client_is_not_sent_another_invitation(): void
    {
        Mail::fake();

        $client = Client::create(['name' => 'Acme Corp', 'email' => 'acme@example.com']);
        $client->grantPortalAccess('super-secret-1');

        $this->post(route('clients.invite', $client))
            ->assertRedirect()
            ->assertSessionHas('toast.variant', 'error');

        Mail::assertNothingSent();
    }

    public function test_access_can_be_revoked_and_granted_again(): void
    {
        $client = Client::create(['name' => 'Acme Corp', 'email' => 'acme@example.com']);
        $client->grantPortalAccess('super-secret-1');

        $this->post(route('clients.portal-revoke', $client))->assertRedirect();

        $client->refresh();
        $this->assertSame(Client::PORTAL_NONE, $client->portalStatus());
        $this->assertNull($client->password);

        // Signing in stops working...
        $this->post(route('portal.login.store'), [
            'email' => 'acme@example.com',
            'password' => 'super-secret-1',
        ])->assertSessionHasErrors('email');

        // ...and the agency can hand access back.
        $this->post(route('clients.portal-password', $client), [
            'password' => 'a-brand-new-1',
            'password_confirmation' => 'a-brand-new-1',
        ])->assertRedirect();

        $this->assertTrue($client->fresh()->hasPortalAccount());
    }

    public function test_access_actions_are_scoped_to_the_owner(): void
    {
        $other = User::factory()->create();
        $foreign = Client::create(['user_id' => $other->id, 'name' => 'Not Mine']);

        $this->post(route('clients.portal-password', $foreign), [
            'password' => 'should-not-work-1',
            'password_confirmation' => 'should-not-work-1',
        ])->assertNotFound();

        $this->assertNull($foreign->fresh()->password);
    }
}
