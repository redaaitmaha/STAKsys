<?php

use App\Http\Controllers\Portal\DashboardController;
use App\Http\Controllers\Portal\InvoiceController;
use App\Http\Controllers\Portal\MessageController;
use App\Http\Controllers\Portal\SessionController;
use App\Http\Controllers\Portal\StripeWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Client Portal
|--------------------------------------------------------------------------
|
| A separate guard (`client`) and a simplified shell so customers only ever
| see their own invoices, projects and conversations.
|
*/

/*
| The portal was briefly mounted at /client while it was being built, so
| bookmarks and links handed out back then still point here. Send them on
| to the real URL instead of showing a 404.
*/
Route::get('client/{path?}', function (?string $path = null) {
    $path = trim((string) $path, '/');

    $target = match ($path) {
        '', 'login' => 'portal/login',
        // /portal/dashboard lost its suffix; go straight to the root.
        'dashboard' => 'portal',
        default => 'portal/'.$path,
    };

    $query = request()->getQueryString();

    return redirect()->to($target.($query ? '?'.$query : ''), 301);
})->where('path', '.*')->name('portal.legacy');

Route::prefix('portal')->name('portal.')->group(function () {
    Route::middleware('guest:client')->group(function () {
        Route::get('/login', [SessionController::class, 'showLogin'])->name('login');
        Route::post('/login', [SessionController::class, 'login'])->name('login.store');
        Route::get('/password-setup/{token}', [SessionController::class, 'showPasswordSetup'])->name('password.setup');
        Route::post('/password-setup', [SessionController::class, 'setPassword'])->name('password.set');
    });

    Route::middleware('auth:client')->group(function () {
        // The portal home is the root: /portal. /portal/dashboard redirects
        // here from routes/legacy.php.
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/logout', [SessionController::class, 'logout'])->name('logout');

        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::post('/invoices/{invoice}/pay', [InvoiceController::class, 'pay'])->name('invoices.pay');
        Route::get('/invoices/{invoice}/paid', [InvoiceController::class, 'paid'])->name('invoices.paid');

        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/unread-count', [MessageController::class, 'unreadCount'])->name('messages.unread-count');
        Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
        Route::get('/messages/{conversation}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages/{conversation}/read', [MessageController::class, 'markRead'])->name('messages.read');
    });
});

/*
| Stripe calls this endpoint without a session or CSRF token; the payload is
| verified against the signing secret instead.
*/
Route::post('stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');
