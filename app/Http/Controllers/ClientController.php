<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $clients = Client::query()
            ->withCount(['projects', 'invoices'])
            ->when($request->search, fn ($q, $search) => $q->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(15);

        return view('clients.index', ['clients' => $clients]);
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'zip' => ['nullable', 'string', 'max:20'],
            'tax_id' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'portal_password' => ['nullable', 'string', Password::min(8)],
            'send_invite' => ['nullable', 'boolean'],
        ]);

        $client = Client::create(Arr::except($data, ['portal_password', 'send_invite']));

        // A password the agency sets wins over an emailed invite: there is no
        // point sending a link that would let the client replace it.
        if (filled($data['portal_password'] ?? null)) {
            $client->grantPortalAccess($data['portal_password']);

            return redirect()->route('clients.show', $client)->with('toast', [
                'message' => "{$client->name} can sign in — share the password with them directly, it is never emailed.",
                'variant' => 'success',
                'duration' => 7000,
            ]);
        }

        if ($request->boolean('send_invite') && filled($client->email)) {
            auth()->user()->inviteClient($client);

            return redirect()->route('clients.show', $client)->with('toast', [
                'message' => "Client \"{$client->name}\" created. Portal invitation sent to {$client->email}.",
                'variant' => 'success',
            ]);
        }

        return redirect()->route('clients.show', $client)
            ->with('toast', ['message' => "Client \"{$client->name}\" created.", 'variant' => 'success']);
    }

    public function show(Client $client): View
    {
        $client->load(['projects', 'invoices.payments']);

        return view('clients.show', ['client' => $client]);
    }

    public function edit(Client $client): View
    {
        return view('clients.edit', ['client' => $client]);
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'zip' => ['nullable', 'string', 'max:20'],
            'tax_id' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $client->update($data);

        return redirect()->route('clients.show', $client)->with('toast', ['message' => "Client \"{$client->name}\" updated.", 'variant' => 'success']);
    }

    /**
     * Email the client a portal invitation with a set-password link.
     */
    public function invite(Client $client): RedirectResponse
    {
        if (blank($client->email)) {
            return back()->with('toast', [
                'message' => 'Add an email address before emailing an invitation — or copy the shareable link instead.',
                'variant' => 'error',
            ]);
        }

        if ($client->hasPortalAccount()) {
            return back()->with('toast', [
                'message' => "{$client->name} already has an active portal password. Change it instead of sending an invite.",
                'variant' => 'error',
            ]);
        }

        auth()->user()->inviteClient($client);

        return back()->with('toast', [
            'message' => "Portal invitation sent to {$client->email}.",
            'variant' => 'success',
        ]);
    }

    /**
     * Mint a shareable invite link without emailing anything, so the agency
     * can hand it over however the client actually reads messages.
     */
    public function createLink(Client $client): RedirectResponse
    {
        if ($client->hasPortalAccount()) {
            return back()->with('toast', [
                'message' => "{$client->name} already has a portal password — change it instead.",
                'variant' => 'error',
            ]);
        }

        $client->ensureInvitationToken();

        return back()->with('toast', [
            'message' => 'Invite link ready — copy it from the Portal access panel.',
            'variant' => 'success',
        ]);
    }

    /**
     * Set (or reset) the client's portal password directly. Nothing is
     * emailed: the agency is responsible for passing it on.
     */
    public function setPassword(Request $request, Client $client): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $client->grantPortalAccess($data['password']);

        return back()->with('toast', [
            'message' => "Portal password set for {$client->name}. Share it with them directly — it is never emailed.",
            'variant' => 'success',
            'duration' => 7000,
        ]);
    }

    /**
     * Remove portal access and cancel any outstanding invitation.
     */
    public function revokeAccess(Client $client): RedirectResponse
    {
        $client->revokePortalAccess();

        return back()->with('toast', [
            'message' => "Portal access removed for {$client->name}.",
            'variant' => 'success',
        ]);
    }

    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();

        return redirect()->route('clients.index')->with('toast', ['message' => "Client \"{$client->name}\" and all related records deleted.", 'variant' => 'success']);
    }
}
