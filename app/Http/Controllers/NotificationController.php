<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NotificationController extends Controller
{

    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Obter o parâmetro de ordenação
        $sort = $request->query('sort', 'date');

        // 2. Buscar TODAS as notificações da BD 
        $allNotifications = $user->notifications()
            ->with(['details.event', 'details.comment', 'details.poll', 'details.invitation'])
            ->orderBy('created_at', 'desc')
            ->get();

        // 3. Aplicar Ordenação Personalizada em Memória (PHP)
        if ($sort === 'priority') {
            $allNotifications = $allNotifications->sort(function ($a, $b) {
                $prioA = match ($a->priority) { 'high' => 1, 'medium' => 2, 'low' => 3, default => 4 };
                $prioB = match ($b->priority) { 'high' => 1, 'medium' => 2, 'low' => 3, default => 4 };

                if ($prioA === $prioB) {
                    return $b->created_at <=> $a->created_at;
                }
                return $prioA <=> $prioB;
            });
        }

        // 4. Separar notificações 
        [$ownerNotifications, $attendeeNotifications] = $allNotifications->partition(function ($notification) use ($user) {

            if (!$notification->details) return false;

            if ($notification->details->type === 'invitation') {
                return false;
            }

            $event = $notification->details->event;

            if ($event && $event->creator_id === $user->id) {
                return true;
            }

            return false;
        });

        return view('pages.notifications.index', compact('ownerNotifications', 'attendeeNotifications', 'sort'));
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