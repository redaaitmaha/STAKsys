<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\StaxNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
     * Mark all current actionable notifications as read in the database,
     * keyed by content signature so changed counts resurface as unread.
     * Also prunes stale read entries that no longer correspond to any
     * current notification so the table doesn't grow indefinitely.
     */
    public static function markAllRead(): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        $keys = self::all()->map(fn ($n) => $n->key)->all();

        DB::transaction(function () use ($user, $keys) {
            foreach ($keys as $key) {
                StaxNotification::updateOrCreate(
                    ['user_id' => $user->id, 'key' => $key],
                    ['read_at' => now()],
                );
            }

            StaxNotification::where('user_id', $user->id)
                ->whereNotIn('key', $keys)
                ->delete();
        });
    }

    /**
     * True when the given key is remembered as read for the current user.
     */
    private static function isRead(string $key): bool
    {
        $user = Auth::user();

        if (! $user) {
            return true;
        }

        return StaxNotification::where('user_id', $user->id)
            ->where('key', $key)
            ->whereNotNull('read_at')
            ->exists();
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
