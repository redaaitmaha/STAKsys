<?php

namespace App\Http\Controllers;

use App\Support\MessageBroadcaster;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Client;
use App\Models\Conversation;
use App\Models\Project;
use App\Support\ConversationStarter;
use App\Support\MessageNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MessageController extends Controller
{
    /**
     * The inbox. Without an active conversation the right pane shows the
     * empty state; `show()` renders the same shell with a thread selected.
     */
    public function index(): View
    {
        return $this->inbox();
    }

    public function show(Conversation $conversation): View
    {
        Gate::forUser(auth()->user())->authorize('view', $conversation);

        return $this->inbox($conversation);
    }

    /**
     * Open a thread for a client or project, creating it on first use, then
     * land the user in the thread. Backs the "Message" buttons.
     */
    public function start(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required_without:project_id', 'nullable', 'integer'],
            'project_id' => ['required_without:client_id', 'nullable', 'integer'],
            'subject' => ['nullable', 'string', 'max:180'],
        ]);

        $user = auth()->user();

        if ($request->filled('project_id')) {
            $project = Project::findOrFail($data['project_id']);
            Gate::forUser($user)->authorize('create', [Conversation::class, $project->client]);

            $conversation = ConversationStarter::forProject($user, $project, $data['subject'] ?? null);
        } else {
            $client = Client::findOrFail($data['client_id']);
            Gate::forUser($user)->authorize('create', [Conversation::class, $client]);

            $conversation = ConversationStarter::forClient($user, $client, $data['subject'] ?? null);
        }

        return redirect()->route('messages.show', $conversation);
    }

    /**
     * Send a message — into an existing thread, or into a brand new one when
     * a client is supplied.
     */
    public function store(StoreMessageRequest $request): JsonResponse
    {
        $user = auth()->user();
        $conversation = $request->conversation();

        $message = $conversation->messages()->create([
            'sender_type' => $user::class,
            'sender_id' => $user->id,
            'body' => $request->input('body', ''),
            'attachment_path' => $request->hasFile('attachment')
                ? $request->file('attachment')->store('message-attachments', 'public')
                : null,
        ]);

        $conversation->forceFill(['last_message_at' => $message->created_at])->save();

        $message->setRelation('sender', $user);

        MessageBroadcaster::dispatch($message);
        MessageNotifier::schedule($conversation, $user);

        return response()->json(['message' => $message->toThreadArray()]);
    }

    /**
     * Mark the thread as read for the current user.
     */
    public function markRead(Conversation $conversation): JsonResponse
    {
        Gate::forUser(auth()->user())->authorize('view', $conversation);

        $conversation->markReadFor(auth()->user());

        return response()->json(['read' => true]);
    }

    /**
     * Unread total for the sidebar badge and topbar bell.
     */
    public function unreadCount(): JsonResponse
    {
        return response()->json(['count' => Conversation::unreadTotalFor(auth()->user())]);
    }

    /**
     * Build the two-pane inbox with an optional active thread.
     */
    protected function inbox(?Conversation $active = null): View
    {
        $user = auth()->user();

        $conversations = Conversation::query()
            ->forViewer($user)
            ->get();

        if ($active) {
            $active->load([
                'messages.sender',
                'conversationable',
                'clientParticipants.client',
                'agencyParticipants.user',
                'participants',
            ]);

            $active->markReadFor($user);
        }

        return view('messages.index', [
            'conversations' => $conversations,
            'activeConversation' => $active,
            'clients' => Client::query()->orderBy('name')->get(['id', 'name', 'company']),
        ]);
    }
}
