<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function showLogin(): View
    {
        return view('portal.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::guard('client')->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('portal.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('client')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal.login');
    }

    /**
     * Landing page for the link in the welcome email.
     */
    public function showPasswordSetup(string $token): View
    {
        $client = Client::where('invitation_token', $token)->first();

        return view('portal.auth.password-setup', [
            'token' => $token,
            'invitationInvalid' => ! $client,
            'email' => $client?->email,
        ]);
    }

    public function setPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $client = Client::where('invitation_token', $data['token'])->first();

        if (! $client) {
            return back()->withErrors(['token' => 'This invitation link is no longer valid.']);
        }

        $client->forceFill([
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
            'invitation_token' => null,
        ])->save();

        Auth::guard('client')->login($client);

        return redirect()->route('portal.dashboard')->with('toast', [
            'message' => 'Welcome! Your portal account is ready.',
            'variant' => 'success',
        ]);
    }
}
