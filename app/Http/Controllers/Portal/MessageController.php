<?php

namespace App\Http\Controllers\Portal;

use App\Support\MessageBroadcaster;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Conversation;
use App\Support\MessageNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        return $this->inbox();
    }

    public function show(Conversation $conversation): View
    {
        Gate::forUser($this->client())->authorize('view', $conversation);

        return $this->inbox($conversation);
    }

    public function store(Request $request): JsonResponse
    {
        $client = $this->client();

        $data = $request->validate([
            'conversation_id' => ['required', 'integer', 'exists:conversations,id'],
            'body' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:'.config('stax.messages.attachment_max_kb', 10240), 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,csv,txt,zip'],
        ]);

        if (blank($data['body'] ?? null) && ! $request->hasFile('attachment')) {
            return response()->json(['message' => 'Write a message or attach a file.'], 422);
        }

        $conversation = Conversation::findOrFail($data['conversation_id']);
        Gate::forUser($client)->authorize('reply', $conversation);

        $message = $conversation->messages()->create([
            'sender_type' => Client::class,
            'sender_id' => $client->id,
            'body' => $data['body'] ?? '',
            'attachment_path' => $request->hasFile('attachment')
                ? $request->file('attachment')->store('message-attachments', 'public')
                : null,
        ]);

        $conversation->forceFill(['last_message_at' => $message->created_at])->save();
        $message->setRelation('sender', $client);

        MessageBroadcaster::dispatch($message);
        MessageNotifier::schedule($conversation, $client);

        return response()->json(['message' => $message->toThreadArray()]);
    }

    public function markRead(Conversation $conversation): JsonResponse
    {
        Gate::forUser($this->client())->authorize('view', $conversation);

        $conversation->markReadFor(null, $this->client());

        return response()->json(['read' => true]);
    }

    public function unreadCount(): JsonResponse
    {
        return response()->json(['count' => Conversation::unreadTotalFor(null, $this->client())]);
    }

    protected function inbox(?Conversation $active = null): View
    {
        $client = $this->client();

        $conversations = Conversation::query()
            ->forViewer(null, $client)
            ->get();

        if ($active) {
            $active->load([
                'messages.sender',
                'conversationable',
                'agencyParticipants.user',
                'clientParticipants.client',
                'participants',
            ]);

            $active->markReadFor(null, $client);
        }

        return view('portal.messages.index', [
            'client' => $client,
            'conversations' => $conversations,
            'activeConversation' => $active,
        ]);
    }

    private function client(): Client
    {
        return Auth::guard('client')->user();
    }
}
