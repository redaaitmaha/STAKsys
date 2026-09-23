<?php

namespace App\Http\Controllers;

use App\Support\StaxNotifications;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    /**
     * Mark all actionable notifications as read for the current user in the database.
     */
    public function markAllRead(): JsonResponse
    {
        StaxNotifications::markAllRead();

        return response()->json(['read' => true]);
    }
}
