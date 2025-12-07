<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use App\Services\NotificationService;

class InvitationController extends Controller
{
    public function accept(Invitation $invite): RedirectResponse
    {
        $user = Auth::user();
        
        // 1. Validações de Segurança
        if (!$user) {
            return redirect()->route('login')->with('error', 'Precisas de estar autenticado.');
        }

        if ($invite->receiver_id !== $user->id) {
            abort(403, 'Não tens permissão para aceitar este convite.');
        }

        // 2. Verificar se o convite ainda é válido
        if ($invite->status !== 'pending' && $invite->status !== 'sent') {
            return back()->with('error', 'Este convite já foi respondido anteriormente.');
        }

        $event = $invite->event;

        // 3. Validação de Capacidade
        $currentConfirmed = $event->attendees()
            ->wherePivotIn('status', ['confirmed', 'awaiting_payment'])
            ->count();

        if ($event->capacity !== null && $currentConfirmed >= $event->capacity) {
            return back()->with('error', 'O evento atingiu a capacidade máxima. Não podes aceitar o convite.');
        }

        // --- LÓGICA DE VERIFICAÇÃO DE BILHETE ---
        $hasValidTicket = $event->hasValidTicket($user->id);

        // --- PREPARAÇÃO DA LÓGICA ---

        $newStatus = 'confirmed';
        $redirectPayment = false;
        
        // Configuração da Notificação para o Owner
        $notifType = 'participant_added';
        $suffix = $hasValidTicket ? " (Detetado bilhete válido)" : "";
        $notifMessage = "O utilizador {$user->name} aceitou o convite e juntou-se ao evento '{$event->title}'{$suffix}.";

        // REGRA A: Evento Restrito
        if ($event->requires_approval) {
            $newStatus = 'pending';
            $notifType = 'event_approval_request'; 
            $notifMessage = "O utilizador {$user->name} aceitou o convite para '{$event->title}' e aguarda a tua aprovação." . ($hasValidTicket ? " (Já possui bilhete)" : "");
        } 
        // REGRA B: Evento Pago E SEM BILHETE
        elseif ($event->price > 0 && !$hasValidTicket) {
            $newStatus = 'awaiting_payment';
            $redirectPayment = true;
            $notifMessage = "O utilizador {$user->name} aceitou o convite para '{$event->title}' e foi para o pagamento.";
        }

        try {
            // 1. Adicionar/Atualizar utilizador no Evento
            $event->attendees()->syncWithoutDetaching([
                $user->id => [
                    'status' => $newStatus,
                    'joined_at' => now()
                ]
            ]);

            // 2. Atualizar o estado do Convite
            $invite->status = 'accepted';
            $invite->save();

            // 3. Notificar o Owner
            if ($event->creator_id !== $user->id) {
                NotificationService::send(
                    userId: $event->creator_id,
                    type: $notifType,
                    message: $notifMessage,
                    relatedEntityId: $event->id,
                    priority: 'high'
                );
            }

        } catch (\Exception $e) {
            Log::error("Erro ao aceitar convite {$invite->id}: " . $e->getMessage());
            return back()->with('error', 'Ocorreu um erro técnico ao processar o convite.');
        }

        // --- REDIRECIONAMENTOS ---

        if ($redirectPayment) {
            return redirect()->route('events.checkout', ['id' => $event->id])
                ->with('success', 'Convite aceite! A ser redirecionado para o pagamento...');
        }

        if ($event->requires_approval) {
            return back()->with('success', 'Convite aceite! A tua entrada aguarda agora validação do organizador.');
        }

        return back()->with('success', 'Convite aceite e presença confirmada!');
    }

    public function decline(Invitation $invite): RedirectResponse
    {
        $user = Auth::user();
        
        if ($invite->receiver_id !== $user->id) {
            abort(403);
        }

        $invite->status = 'rejected';
        $invite->save();

        return back()->with('success', 'Convite recusado.');
    }
}