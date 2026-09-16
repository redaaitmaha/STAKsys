<?php

namespace App\Support;

use App\Models\Invoice;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class StaxNotifications
{
    /**
     * Build the notification list for the topbar bell: actionable invoice
     * alerts first, then the rotating Stax tips (same set as the dashboard).
     */
    public static function all(): Collection
    {
        $notifications = collect();

        $overdueCount = Invoice::overdue()->count();

        if ($overdueCount > 0) {
            $notifications->push((object) [
                'key' => 'overdue:'.$overdueCount,
                'type' => 'overdue',
                'icon' => 'icofont-exclamation-circle',
                'color' => '#ef4d56',
                'label' => 'Overdue',
                'message' => "{$overdueCount} invoice".($overdueCount !== 1 ? 's' : '').' overdue — payment reminder needed.',
                'url' => route('invoices.index', ['status' => 'overdue']),
                'when' => null,
            ]);
        }

        $dueSoonCount = Invoice::dueSoon()->count();

        if ($dueSoonCount > 0) {
            $notifications->push((object) [
                'key' => 'due_soon:'.$dueSoonCount,
                'type' => 'due_soon',
                'icon' => 'icofont-clock-time',
                'color' => '#ff9f43',
                'label' => 'Due soon',
                'message' => "{$dueSoonCount} invoice".($dueSoonCount !== 1 ? 's' : '').' due within 5 days.',
                'url' => route('invoices.index', ['status' => 'due_soon']),
                'when' => null,
            ]);
        }

        foreach (StaxTips::TIPS as $index => $tip) {
            $notifications->push((object) [
                'key' => 'tip:'.$index,
                'type' => 'tip',
                'icon' => 'icofont-light-bulb',
                'color' => '#22c55e',
                'label' => 'Stax tip',
                'message' => $tip,
                'url' => null,
                'when' => null,
            ]);
        }

        return $notifications->map(fn ($n) => self::withReadState($n));
    }

    /**
     * Notifications whose content changed since they were last read.
     */
    public static function unread(): Collection
    {
        return self::all()->reject(fn ($n) => $n->read);
    }

    /**
     * Remember the current state of every notification as read, keyed by
     * content signature so changed counts resurface as unread.
     */
    public static function markAllRead(): void
    {
        $keys = self::all()->map(fn ($n) => $n->key)->all();

        Session::put('stax_notifications_read', $keys);
    }

    /**
     * True when the given key is remembered in the read list.
     */
    private static function isRead(string $key): bool
    {
        return in_array($key, Session::get('stax_notifications_read', []), true);
    }

    /**
     * Attach the read state. Stax tips are informational and never count
     * as unread; actionable alerts are unread until their key is
     * remembered as read (a changed count resurfaces as unread).
     */
    private static function withReadState(object $notification): object
    {
        $notification->read = $notification->type === 'tip'
            ? true
            : self::isRead($notification->key);

        return $notification;
    }
}
