<?php

namespace Tests\Feature;

use App\Events\MessageSent;
use App\Jobs\NotifyUnreadMessage;
use App\Mail\NewMessageNotification;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\Project;
use App\Models\User;
use App\Support\ConversationStarter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MessagingTest extends TestCase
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

    public function test_index_requires_authentication(): void
    {
        auth()->logout();

        $this->get(route('messages.index'))->assertRedirect(route('login'));
    }

    public function test_reminder_retry_skips_the_same_message_but_not_a_later_one(): void
    {
        Mail::fake();
        $this->freezeTime();
        $thread = ConversationStarter::forClient($this->user, $this->client);
        $recipient = $thread->clientParticipants()->sole();
        $message = $this->user->messages()->create(['conversation_id' => $thread->id, 'body' => 'Proof ready']);

        $job = new NotifyUnreadMessage($recipient->id, $message->id);
        $job->handle();
        $job->handle();
        Mail::assertSent(NewMessageNotification::class, 1);

        $this->travel(15)->minutes();
        $later = $this->user->messages()->create(['conversation_id' => $thread->id, 'body' => 'Updated proof']);
        (new NotifyUnreadMessage($recipient->id, $later->id))->handle();
        Mail::assertSent(NewMessageNotification::class, 2);
    }

    public function test_the_inbox_falls_back_to_an_empty_state(): void
    {
        $this->get(route('messages.index'))
            ->assertOk()
            ->assertSee('No conversations yet')
            ->assertSee('Pick a conversation');
    }

    public function test_starting_a_conversation_creates_both_participants(): void
    {
        $response = $this->post(route('messages.start'), [
            'client_id' => $this->client->id,
            'subject' => 'Website kickoff',
        ]);

        $conversation = Conversation::firstOrFail();

        $response->assertRedirect(route('messages.show', $conversation));

        $this->assertSame(Client::class, $conversation->conversationable_type);
        $this->assertSame($this->client->id, $conversation->conversationable_id);

        $this->assertDatabaseHas('conversation_participants', [
            'conversation_id' => $conversation->id,
            'user_id' => $this->user->id,
            'role' => 'agency',
        ]);

        $this->assertDatabaseHas('conversation_participants', [
            'conversation_id' => $conversation->id,
            'client_id' => $this->client->id,
            'role' => 'client',
        ]);
    }

    public function test_starting_the_same_thread_twice_reuses_the_conversation(): void
    {
        $this->post(route('messages.start'), ['client_id' => $this->client->id, 'subject' => 'Kickoff']);
        $this->post(route('messages.start'), ['client_id' => $this->client->id, 'subject' => 'Kickoff']);

        $this->assertSame(1, Conversation::count());
    }

    public function test_it_cannot_start_a_conversation_for_another_tenants_client(): void
    {
        $other = User::factory()->create();
        $foreign = Client::create(['user_id' => $other->id, 'name' => 'Not Mine']);

        $this->post(route('messages.start'), ['client_id' => $foreign->id])->assertNotFound();

        $this->assertSame(0, Conversation::count());
    }

    public function test_sending_a_message_stores_it_and_broadcasts(): void
    {
        Event::fake([MessageSent::class]);

        $this->post(route('messages.start'), ['client_id' => $this->client->id]);
        $conversation = Conversation::firstOrFail();

        $response = $this->postJson(route('messages.store'), [
            'conversation_id' => $conversation->id,
            'body' => 'Hello from the agency',
        ]);

        $response->assertOk()
            ->assertJsonPath('message.body', 'Hello from the agency')
            ->assertJsonPath('message.is_agency', true)
            ->assertJsonPath('message.sender_id', $this->user->id);

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_type' => User::class,
            'sender_id' => $this->user->id,
            'body' => 'Hello from the agency',
        ]);

        $this->assertNotNull($conversation->fresh()->last_message_at);

        Event::assertDispatched(MessageSent::class);
    }

    public function test_an_empty_message_is_rejected(): void
    {
        $this->post(route('messages.start'), ['client_id' => $this->client->id]);
        $conversation = Conversation::firstOrFail();

        $this->postJson(route('messages.store'), [
            'conversation_id' => $conversation->id,
            'body' => '',
        ])->assertStatus(422);

        $this->assertSame(0, $conversation->messages()->count());
    }

    public function test_a_non_participant_cannot_read_a_thread(): void
    {
        $this->post(route('messages.start'), ['client_id' => $this->client->id]);
        $conversation = Conversation::firstOrFail();

        $intruder = User::factory()->create();

        $this->actingAs($intruder)
            ->get(route('messages.show', $conversation))
            ->assertForbidden();
    }

    public function test_unread_count_tracks_client_messages_until_read(): void
    {
        $this->post(route('messages.start'), ['client_id' => $this->client->id]);
        $conversation = Conversation::firstOrFail();

        $conversation->messages()->create([
            'sender_type' => Client::class,
            'sender_id' => $this->client->id,
            'body' => 'First',
        ]);
        $conversation->messages()->create([
            'sender_type' => Client::class,
            'sender_id' => $this->client->id,
            'body' => 'Second',
        ]);

        $this->getJson(route('messages.unread-count'))->assertJsonPath('count', 2);

        $this->post(route('messages.read', $conversation))->assertOk();

        $this->getJson(route('messages.unread-count'))->assertJsonPath('count', 0);
    }

    public function test_the_conversation_list_does_not_run_a_query_per_row(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $client = Client::create(['name' => "Client {$i}", 'email' => "c{$i}@example.com"]);
            $conversation = Conversation::create([
                'subject' => "Thread {$i}",
                'conversationable_type' => Client::class,
                'conversationable_id' => $client->id,
                'last_message_at' => now(),
            ]);
            $conversation->participants()->create(['user_id' => $this->user->id, 'role' => 'agency']);
            $conversation->participants()->create(['client_id' => $client->id, 'role' => 'client']);
            $conversation->messages()->create([
                'sender_type' => Client::class,
                'sender_id' => $client->id,
                'body' => "Message {$i}",
            ]);
        }

        $small = $this->measureInboxQueries();

        // Six more threads must not add a single query.
        for ($i = 6; $i < 12; $i++) {
            $client = Client::create(['name' => "Client {$i}", 'email' => "c{$i}@example.com"]);
            $conversation = Conversation::create([
                'subject' => "Thread {$i}",
                'conversationable_type' => Client::class,
                'conversationable_id' => $client->id,
                'last_message_at' => now(),
            ]);
            $conversation->participants()->create(['user_id' => $this->user->id, 'role' => 'agency']);
            $conversation->participants()->create(['client_id' => $client->id, 'role' => 'client']);
            $conversation->messages()->create([
                'sender_type' => Client::class,
                'sender_id' => $client->id,
                'body' => "Message {$i}",
            ]);
        }

        $large = $this->measureInboxQueries();

        $this->assertSame(
            $small,
            $large,
            "Inbox is degrading into N+1: {$small} queries for 6 threads vs {$large} for 12.",
        );
    }

    public function test_project_threads_do_not_add_a_query_per_row(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $client = Client::create(['name' => "Project Client {$i}", 'email' => "p{$i}@example.com"]);
            $project = Project::create([
                'client_id' => $client->id,
                'name' => "Project {$i}",
                'status' => 'active',
            ]);

            $conversation = Conversation::create([
                'conversationable_type' => Project::class,
                'conversationable_id' => $project->id,
                'last_message_at' => now(),
            ]);
            $conversation->participants()->create(['user_id' => $this->user->id, 'role' => 'agency']);
            $conversation->participants()->create(['client_id' => $client->id, 'role' => 'client']);
            $conversation->messages()->create([
                'sender_type' => Client::class,
                'sender_id' => $client->id,
                'body' => "Project message {$i}",
            ]);
        }

        $small = $this->measureInboxQueries();

        for ($i = 6; $i < 12; $i++) {
            $client = Client::create(['name' => "Project Client {$i}", 'email' => "p{$i}@example.com"]);
            $project = Project::create(['client_id' => $client->id, 'name' => "Project {$i}", 'status' => 'active']);

            $conversation = Conversation::create([
                'conversationable_type' => Project::class,
                'conversationable_id' => $project->id,
                'last_message_at' => now(),
            ]);
            $conversation->participants()->create(['user_id' => $this->user->id, 'role' => 'agency']);
            $conversation->participants()->create(['client_id' => $client->id, 'role' => 'client']);
            $conversation->messages()->create([
                'sender_type' => Client::class,
                'sender_id' => $client->id,
                'body' => "Project message {$i}",
            ]);
        }

        $large = $this->measureInboxQueries();

        $this->assertSame($small, $large, "Project threads are degrading into N+1 ({$small} vs {$large}).");
    }

    /**
     * Render the inbox and report how many queries it ran.
     */
    private function measureInboxQueries(): int
    {
        $queries = 0;

        DB::listen(function () use (&$queries) {
            $queries++;
        });

        $this->get(route('messages.index'))->assertOk();

        return $queries;
    }
}
