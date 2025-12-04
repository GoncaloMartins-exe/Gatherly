<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Carregar notificações com detalhes
        $allNotifications = $user->notifications()
            ->with(['details.event', 'details.comment', 'details.poll', 'details.invitation'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Separar notificações
        [$ownerNotifications, $attendeeNotifications] = $allNotifications->partition(function ($notification) use ($user) {

            // Se não houver detalhes, ignora
            if (!$notification->details)
                return false;

            if ($notification->details->type === 'invitation') {
                return false;
            }

            $event = $notification->details->event;

            if ($event && $event->creator_id === $user->id) {
                return true;
            }

            return false;
        });

        return view('pages.notifications.index', compact('ownerNotifications', 'attendeeNotifications'));
    }

    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);

        if ($notification->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $notification->is_read = true;
        $notification->save();

        return response()->json(['success' => true, 'id' => $id]);
    }

    public function markAllAsRead()
    {
        $user = Auth::user();

        $user->notifications()
            ->where('is_read', false) 
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}