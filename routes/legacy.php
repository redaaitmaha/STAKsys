<?php

use App\Models\Client;
use App\Models\Conversation;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Legacy URLs
|--------------------------------------------------------------------------
|
| Route keys moved from primary keys to slugs, UUIDs and invoice numbers.
| Every URL that was handed out before the change still has to resolve —
| invoice, reminder and notification emails already sitting in inboxes link
| to /portal/invoices/12, and staff have bookmarks of their own.
|
| Two rules keep this safe:
|
|  1. These routes are registered BEFORE the new ones (web.php pulls this
|     file in first). Laravel matches routes in registration order, so a
|     numeric segment has to be caught here — the new, unconstrained route
|     would otherwise match it first and 404 on the missing slug.
|  2. Every lookup goes through the model's normal tenant scoping, so a
|     legacy URL cannot be used to probe another account's records: an
|     unknown ID 404s exactly like it would have before.
|
*/

/**
 * Redirect to the current URL for a record, keeping any query string that
 * was already on the old link.
 */
$to = function (string $route, $model): RedirectResponse {
    $url = route($route, $model);
    $query = request()->getQueryString();

    return redirect()->to($query ? $url.'?'.$query : $url, 301);
};

Route::middleware('auth')->group(function () use ($to) {
    Route::get('/clients/{id}', fn (int $id) => $to('clients.show', Client::findOrFail($id)))
        ->whereNumber('id')->name('legacy.clients.show');

    Route::get('/clients/{id}/edit', fn (int $id) => $to('clients.edit', Client::findOrFail($id)))
        ->whereNumber('id')->name('legacy.clients.edit');

    Route::get('/projects/{id}', fn (int $id) => $to('projects.show', Project::findOrFail($id)))
        ->whereNumber('id')->name('legacy.projects.show');

    Route::get('/projects/{id}/edit', fn (int $id) => $to('projects.edit', Project::findOrFail($id)))
        ->whereNumber('id')->name('legacy.projects.edit');

    Route::get('/invoices/{id}', fn (int $id) => $to('invoices.show', Invoice::findOrFail($id)))
        ->whereNumber('id')->name('legacy.invoices.show');

    Route::get('/invoices/{id}/edit', fn (int $id) => $to('invoices.edit', Invoice::findOrFail($id)))
        ->whereNumber('id')->name('legacy.invoices.edit');

    Route::get('/invoices/{id}/pdf', fn (int $id) => $to('invoices.pdf', Invoice::findOrFail($id)))
        ->whereNumber('id')->name('legacy.invoices.pdf');

    Route::get('/payments/{id}', fn (int $id) => $to('payments.show', Payment::findOrFail($id)))
        ->whereNumber('id')->name('legacy.payments.show');

    Route::get('/payments/{id}/edit', fn (int $id) => $to('payments.edit', Payment::findOrFail($id)))
        ->whereNumber('id')->name('legacy.payments.edit');

    Route::get('/messages/{id}', function (int $id) use ($to) {
        $conversation = Conversation::findOrFail($id);

        Gate::forUser(auth()->user())->authorize('view', $conversation);

        return $to('messages.show', $conversation);
    })->whereNumber('id')->name('legacy.messages.show');
});

Route::middleware('auth:client')->prefix('portal')->group(function () use ($to) {
    // The portal dashboard lost its /dashboard suffix.
    Route::get('/dashboard', fn () => redirect()->route('portal.dashboard', [], 301))
        ->name('legacy.portal.dashboard');

    Route::get('/invoices/{id}', function (int $id) use ($to) {
        $invoice = Invoice::forClient(auth('client')->user())->whereKey($id)->firstOrFail();

        return $to('portal.invoices.show', $invoice);
    })->whereNumber('id')->name('legacy.portal.invoices.show');

    Route::get('/invoices/{id}/paid', function (int $id) use ($to) {
        $invoice = Invoice::forClient(auth('client')->user())->whereKey($id)->firstOrFail();

        return $to('portal.invoices.paid', $invoice);
    })->whereNumber('id')->name('legacy.portal.invoices.paid');

    Route::get('/messages/{id}', function (int $id) use ($to) {
        $conversation = Conversation::findOrFail($id);

        Gate::forUser(auth('client')->user())->authorize('view', $conversation);

        return $to('portal.messages.show', $conversation);
    })->whereNumber('id')->name('legacy.portal.messages.show');
});
