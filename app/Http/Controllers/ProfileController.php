<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($request->hasFile('avatar')) {
            $filename = $user->id.'-avatar-'.time().'.'.$request->file('avatar')->getClientOriginalExtension();
            $request->file('avatar')->storeAs('avatars', $filename, 'public');

            if ($user->avatar) {
                Storage::disk('public')->delete('avatars/'.$user->avatar);
            }

            $user->avatar = $filename;
        }

        if ($request->hasFile('logo')) {
            $filename = $user->id.'-logo-'.time().'.'.$request->file('logo')->getClientOriginalExtension();
            $request->file('logo')->storeAs('logos', $filename, 'public');

            if ($user->logo) {
                Storage::disk('public')->delete('logos/'.$user->logo);
            }

            $user->logo = $filename;
        }

        $user->fill($request->safe()->only(['name', 'email', 'brand_name', 'brand_address', 'brand_phone', 'currency', 'tax_id', 'bank_details']));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('toast', ['message' => 'Profile updated.', 'variant' => 'success']);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
