<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Conversation;
use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommandPaletteController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));

        $empty = ['clients' => [], 'projects' => [], 'invoices' => [], 'conversations' => []];

        if ($q === '') {
            return response()->json($empty);
        }

        $like = "%{$q}%";

        $clients = Client::query()
            ->where(function ($query) use ($like) {
                $query->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like);
            })
            ->orderBy('name')
            ->limit(6)
            ->get()
            ->map(fn (Client $client) => [
                'type' => 'Client',
                'label' => $client->name,
                'sub' => $client->email,
                'url' => route('clients.show', $client),
            ]);

        $projects = Project::query()
            ->with('client')
            ->where('name', 'like', $like)
            ->orderBy('name')
            ->limit(6)
            ->get()
            ->map(fn (Project $project) => [
                'type' => 'Project',
                'label' => $project->name,
                'sub' => $project->client->name,
                'url' => route('projects.show', $project),
            ]);

        $invoices = Invoice::query()
            ->with('client')
            ->where('number', 'like', $like)
            ->orderByDesc('issue_date')
            ->limit(6)
            ->get()
            ->map(fn (Invoice $invoice) => [
                'type' => 'Invoice',
                'label' => $invoice->number,
                'sub' => $invoice->client->name,
                'url' => route('invoices.show', $invoice),
            ]);

        $conversations = Conversation::query()
            ->forViewer(auth()->user())
            ->where(function ($query) use ($like) {
                $query->where('subject', 'like', $like)
                    ->orWhereHas('clientParticipants.client', fn ($q) => $q->where('name', 'like', $like))
                    ->orWhereHas('conversationable', fn ($q) => $q->where('name', 'like', $like));
            })
            ->limit(6)
            ->get()
            ->map(fn (Conversation $conversation) => [
                'type' => 'Conversation',
                'label' => $conversation->displayName(),
                'sub' => $conversation->resolveClient()?->name ?? 'Conversation',
                'url' => route('messages.show', $conversation),
            ]);

        return response()->json([
            'clients' => $clients,
            'projects' => $projects,
            'invoices' => $invoices,
            'conversations' => $conversations,
        ]);
    }
}
