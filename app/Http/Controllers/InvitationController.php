<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invitation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class InvitationController extends Controller
{
    /**
     * Aceita um convite: adiciona o user ao evento e atualiza status.
     */
    public function accept(Invitation $invite): RedirectResponse
    {
        $user = Auth::user();

        // 1. Verifica permissão
        if ($invite->receiver_id !== $user->id) {
            abort(403, 'Não tens permissão para aceitar este convite.');
        }

        // 2. VERIFICAÇÃO DE CAPACIDADE
        $event = $invite->event;
        
        $currentConfirmed = $event->attendees()
                                  ->wherePivot('status', 'confirmed')
                                  ->count();

        if ($currentConfirmed >= $event->capacity) {
            return back()->with('error', 'Não foi possível aceitar: O evento já atingiu a capacidade máxima!');
        }

        // 3. Adiciona o utilizador ao evento 
        $event->attendees()->syncWithoutDetaching([
            $user->id => ['status' => 'confirmed', 'joined_at' => now()]
        ]);

        // 4. Atualiza status do convite
        $invite->status = 'accepted';
        $invite->save();

        return back()->with('success', 'Convite aceite com sucesso! Estás inscrito.');
    }

    /**
     * Recusa um convite.
     */
    public function decline(Invitation $invite): RedirectResponse
    {
        $user = Auth::user();

        if ($invite->receiver_id !== $user->id) {
            abort(403, 'Não tens permissão para recusar este convite.');
        }

        $invite->status = 'rejected'; 
        $invite->save();

        return back()->with('success', 'Convite recusado.');
    }
}