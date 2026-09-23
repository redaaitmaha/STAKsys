<?php

namespace App\Providers;

use App\Models\Conversation;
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
                $unreadMessages = Conversation::unreadTotalFor(auth()->user());
            } else {
                $notifications = collect();
                $unreadMessages = 0;
            }

            $view->with('staxNotifications', $notifications)
                ->with('staxUnreadCount', $notifications->reject(fn ($n) => $n->read ?? true)->count())
                ->with('unreadMessages', $unreadMessages);
        });

        // The portal badge counts only the signed-in client's conversations.
        View::composer('portal.layouts.app', function ($view) {
            $view->with('portalUnread', Conversation::unreadTotalFor(null, auth('client')->user()));
        });
    }
}
