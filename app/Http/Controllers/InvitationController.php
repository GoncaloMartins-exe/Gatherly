<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invitation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use App\Services\NotificationService;

class InvitationController extends Controller
{
    public function accept(Invitation $invite): RedirectResponse
    {
        // 1. Validar User
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Precisas de estar autenticado.');
        }

        // 2. Validar Permissão 
        if ($invite->receiver_id !== $user->id) {
            Log::warning("Tentativa de acesso não autorizado ao convite {$invite->id} pelo user {$user->id}");
            abort(403, 'Não tens permissão para aceitar este convite.');
        }

        // 3. Validar Estado do Convite
        if ($invite->status !== 'pending' && $invite->status !== 'sent') {
            return back()->with('error', 'Este convite já foi respondido anteriormente.');
        }

        $event = $invite->event;

        // 4. Validar Capacidade
        $currentConfirmed = $event->attendees()
            ->wherePivotIn('status', ['confirmed', 'awaiting_payment'])
            ->count();

        if ($event->capacity !== null && $currentConfirmed >= $event->capacity) {
            return back()->with('error', 'O evento atingiu a capacidade máxima.');
        }

        // 5. LÓGICA DE NEGÓCIO 
        $newStatus = 'confirmed'; 
        $message = 'Convite aceite e presença confirmada!';
        $shouldNotifyOwner = false;

        if ($event->requires_approval) {
            // REGRA 3: Restrito  -> Pending
            $newStatus = 'pending';
            $message = 'Convite aceite! A tua entrada aguarda agora a aprovação do organizador.';
            $shouldNotifyOwner = true;

        } elseif ($event->price > 0) {
            // REGRA 2: Pago e Irrestrito 
            $newStatus = 'awaiting_payment';
            $message = 'Convite aceite! A ser redirecionado para o pagamento...';
            $shouldNotifyOwner = false; 
        }

        // 6. Persistência
        try {
            $event->attendees()->syncWithoutDetaching([
                $user->id => [
                    'status' => $newStatus,
                    'joined_at' => now()
                ]
            ]);
            
            $invite->status = 'accepted';
            $invite->save();

        } catch (\Exception $e) {
            Log::error("Erro ao aceitar convite {$invite->id}: " . $e->getMessage());
            return back()->with('error', 'Ocorreu um erro técnico. Tenta novamente.');
        }

        // 7. Notificações
        if ($shouldNotifyOwner) {
            try {
                NotificationService::send(
                    userId: $event->creator_id,
                    type: 'event_approval_request',
                    message: "O utilizador {$user->name} aceitou o convite para '{$event->title}' e aguarda aprovação.",
                    relatedEntityId: $event->id,
                    priority: 'high'
                );
            } catch (\Exception $e) {
            }
        }

        // 8. Redirecionamento para Pagamento
        if ($newStatus === 'awaiting_payment') {
            return redirect()->route('events.checkout', ['id' => $event->id])
                             ->with('success', $message);
        }

        return back()->with('success', $message);
    }

    public function decline(Invitation $invite): RedirectResponse
    {
        $user = Auth::user();
        if ($invite->receiver_id !== $user->id) abort(403);

        $invite->status = 'rejected';
        $invite->save();

        return back()->with('success', 'Convite recusado.');
    }
}