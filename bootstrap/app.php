<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Stripe posts its webhooks without a session, so there is no CSRF
        // token to echo back — the signature check authenticates the call.
        $middleware->validateCsrfTokens(except: [
            'stripe/webhook',
        ]);

        // Portal guests belong at the portal login, not the staff one.
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('portal', 'portal/*', 'client', 'client/*')
            ? route('portal.login')
            : route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
