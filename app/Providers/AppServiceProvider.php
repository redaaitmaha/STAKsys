<?php

namespace App\Providers;

use App\Support\StaxNotifications;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $notifications = StaxNotifications::all();
            } else {
                $notifications = collect();
            }

            $view->with('staxNotifications', $notifications)
                ->with('staxUnreadCount', $notifications->reject(fn ($n) => $n->read ?? true)->count());
        });
    }
}
