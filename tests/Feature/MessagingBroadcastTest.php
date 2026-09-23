<?php

namespace Tests\Feature;

use App\Events\MessageReceived;
use App\Events\MessageSent;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\User;
use App\Support\ConversationStarter;
use App\Support\MessageBroadcaster;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class MessagingBroadcastTest extends TestCase
{
    use RefreshDatabase;

    private User $agency;

    private Client $client;

    private Conversation $conversation;

    protected function setUp(): void
    {
        parent::setUp();

        // Channel callbacks are registered against whichever broadcaster is
        // active when routes/channels.php loads. Point the default at reverb
        // (the driver that actually signs auth responses) and register the
        // real channel definitions against it.
        config()->set('broadcasting.default', 'reverb');
        require base_path('routes/channels.php');

        $this->agency = User::factory()->create();
        $this->client = Client::create([
            'user_id' => $this->agency->id,
            'name' => 'Acme Corp',
            'email' => 'acme@example.com',
        ]);

        $this->conversation = Conversation::create([
            'subject' => 'Kickoff',
            'conversationable_type' => Client::class,
            'conversationable_id' => $this->client->id,
            'last_message_at' => now(),
        ]);

        $this->conversation->participants()->create(['user_id' => $this->agency->id, 'role' => 'agency']);
        $this->conversation->participants()->create(['client_id' => $this->client->id, 'role' => 'client']);
    }

    public function test_a_participating_agency_user_is_authorised(): void
    {
        $this->actingAs($this->agency)
            ->post('/broadcasting/auth', $this->channelPayload())
            ->assertOk()
            ->assertJsonStructure(['auth']);
    }

    public function test_a_participating_client_is_authorised_on_the_client_guard(): void
    {
        $this->actingAs($this->client, 'client')
            ->post('/broadcasting/auth', $this->channelPayload())
            ->assertOk()
            ->assertJsonStructure(['auth']);
    }

    public function test_an_outsider_is_refused(): void
    {
        $intruder = User::factory()->create();

        $this->actingAs($intruder)
            ->post('/broadcasting/auth', $this->channelPayload())
            ->assertForbidden();
    }

    public function test_an_unauthenticated_request_is_refused(): void
    {
        $this->post('/broadcasting/auth', $this->channelPayload())
            ->assertForbidden();
    }

    public function test_the_broadcast_payload_matches_what_the_frontend_listens_for(): void
    {
        $message = $this->conversation->messages()->create([
            'sender_type' => User::class,
            'sender_id' => $this->agency->id,
            'body' => 'Ping',
        ]);

        $event = new MessageSent($message);

        $this->assertSame('message.sent', $event->broadcastAs());

        $channels = $event->broadcastOn();
        $this->assertSame(
            'private-conversation.'.$this->conversation->id,
            (string) $channels[0]->name,
        );

        $payload = $event->broadcastWith();
        $this->assertSame($this->conversation->id, $payload['conversation_id']);
        $this->assertSame('Ping', $payload['message']['body']);
        $this->assertTrue($payload['message']['is_agency']);
        $this->assertSame($this->agency->name, $payload['message']['sender_name']);
        $this->assertNotNull($payload['message']['created_at']);
    }

    public function test_participants_are_recorded_once_per_viewer(): void
    {
        // firstOrCreate must not stack duplicate rows for the same viewer.
        ConversationStarter::addParticipant($this->conversation, $this->agency);
        ConversationStarter::addParticipant($this->conversation, $this->agency);

        $this->assertSame(1, ConversationParticipant::where('conversation_id', $this->conversation->id)
            ->where('user_id', $this->agency->id)
            ->count());
    }

    public function test_a_user_is_authorised_only_on_their_own_personal_channel(): void
    {
        $this->actingAs($this->agency)
            ->post('/broadcasting/auth', [
                'channel_name' => 'app.user.'.$this->agency->id,
                'socket_id' => '123456.789012',
            ])
            ->assertOk()
            ->assertJsonStructure(['auth']);

        $this->actingAs($this->agency)
            ->post('/broadcasting/auth', [
                'channel_name' => 'app.user.999999',
                'socket_id' => '123456.789012',
            ])
            ->assertForbidden();
    }

    public function test_a_client_is_authorised_only_on_their_own_personal_channel(): void
    {
        $this->actingAs($this->client, 'client')
            ->post('/broadcasting/auth', [
                'channel_name' => 'app.client.'.$this->client->id,
                'socket_id' => '123456.789012',
            ])
            ->assertOk()
            ->assertJsonStructure(['auth']);

        $this->actingAs($this->client, 'client')
            ->post('/broadcasting/auth', [
                'channel_name' => 'app.client.999999',
                'socket_id' => '123456.789012',
            ])
            ->assertForbidden();
    }

    public function test_each_recipient_gets_a_personal_channel_and_the_sender_does_not(): void
    {
        Event::fake();

        $message = $this->conversation->messages()->create([
            'sender_type' => User::class,
            'sender_id' => $this->agency->id,
            'body' => 'Hello',
        ]);
        $message->setRelation('sender', $this->agency);

        MessageBroadcaster::dispatch($message);

        Event::assertDispatched(MessageReceived::class, function (MessageReceived $event) {
            $names = array_map(fn ($channel) => (string) $channel->name, $event->broadcastOn());

            // Client participant is notified on their personal channel...
            $this->assertContains('private-app.client.'.$this->client->id, $names);
            // ...and the sending user is never notified about their own message.
            $this->assertNotContains('private-app.user.'.$this->agency->id, $names);

            $payload = $event->broadcastWith();
            $this->assertSame($this->conversation->id, $payload['conversation_id']);
            $this->assertSame('Hello', $payload['body']);
            $this->assertTrue($payload['is_agency']);

            // Wire name must match Echo's .listen('.message.received') binding.
            $this->assertSame('message.received', $event->broadcastAs());

            return true;
        });
    }

    public function test_every_agency_participant_is_notified_when_a_client_sends(): void
    {
        Event::fake();

        $secondStaff = User::factory()->create();
        ConversationStarter::addParticipant($this->conversation, $secondStaff);

        $message = $this->conversation->messages()->create([
            'sender_type' => Client::class,
            'sender_id' => $this->client->id,
            'body' => 'Question',
        ]);
        $message->setRelation('sender', $this->client);

        MessageBroadcaster::dispatch($message);

        Event::assertDispatched(MessageReceived::class, function (MessageReceived $event) use ($secondStaff) {
            $names = array_map(fn ($channel) => (string) $channel->name, $event->broadcastOn());

            $this->assertContains('private-app.user.'.$this->agency->id, $names);
            $this->assertContains('private-app.user.'.$secondStaff->id, $names);
            $this->assertNotContains('private-app.client.'.$this->client->id, $names);
            $this->assertFalse($event->broadcastWith()['is_agency']);

            return true;
        });
    }

    private function channelPayload(): array
    {
        return [
            'channel_name' => 'private-conversation.'.$this->conversation->id,
            'socket_id' => '123456.789012',
        ];
    }
}
