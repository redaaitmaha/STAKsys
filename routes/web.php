<?php

use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CommandPaletteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceCreatorController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\StaxInsightController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
| Legacy numeric-ID URLs are registered first so they win the match against
| the new slug/UUID routes (see routes/legacy.php).
*/
require __DIR__.'/legacy.php';

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/search', [CommandPaletteController::class, 'search'])->name('search');
    Route::post('/stax-insight/dismiss', [StaxInsightController::class, 'dismiss'])->name('stax-insight.dismiss');
    Route::post('/notifications/read', [NotificationController::class, 'markAllRead'])->name('notifications.read');
    Route::get('/export/clients', [ExportController::class, 'clients'])->name('export.clients');
    Route::get('/export/projects', [ExportController::class, 'projects'])->name('export.projects');
    Route::get('/export/tasks', [ExportController::class, 'tasks'])->name('export.tasks');
    Route::get('/export/invoices', [ExportController::class, 'invoices'])->name('export.invoices');
    Route::get('/export/payments', [ExportController::class, 'payments'])->name('export.payments');
    Route::get('/invoices/{invoice}/pdf', [ExportController::class, 'invoicePdf'])->name('invoices.pdf');
    Route::resource('clients', ClientController::class)->except(['create']);
    Route::prefix('clients/{client}')->name('clients.')->group(function () {
        Route::post('/invite', [ClientController::class, 'invite'])->name('invite');
        Route::post('/portal-link', [ClientController::class, 'createLink'])->name('portal-link');
        Route::post('/portal-password', [ClientController::class, 'setPassword'])->name('portal-password');
        Route::post('/portal-revoke', [ClientController::class, 'revokeAccess'])->name('portal-revoke');
    });
    Route::resource('projects', ProjectController::class)->except(['create']);
    Route::resource('tasks', TaskController::class)->except(['create']);
    Route::post('/tasks/{task}/restore', [TaskController::class, 'restore'])
        ->withTrashed()
        ->name('tasks.restore');
    Route::get('/invoices/create-flow', [InvoiceCreatorController::class, 'index'])->name('invoices.creator');
    Route::post('/invoices/create-flow', [InvoiceCreatorController::class, 'store'])->name('invoices.creator.store');
    Route::resource('invoices', InvoiceController::class)->except(['create']);
    Route::post('/invoices/{invoice}/write-off', [InvoiceController::class, 'markWrittenOff'])->name('invoices.write-off');
    Route::post('/invoices/{invoice}/dispute', [InvoiceController::class, 'markDisputed'])->name('invoices.dispute');
    Route::post('/invoices/{invoice}/revert-to-sent', [InvoiceController::class, 'revertToSent'])->name('invoices.revert-to-sent');
    Route::resource('payments', PaymentController::class)->except(['create']);
    Route::post('/payments/{payment}/restore', [PaymentController::class, 'restore'])
        ->withTrashed()
        ->name('payments.restore');
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/unread-count', [MessageController::class, 'unreadCount'])->name('messages.unread-count');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::post('/messages/start', [MessageController::class, 'start'])->name('messages.start');
    Route::get('/messages/{conversation}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}/read', [MessageController::class, 'markRead'])->name('messages.read');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/portal.php';
