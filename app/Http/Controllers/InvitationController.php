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

        // Verifica se o convite pertence ao utilizador autenticado
        if ($invite->receiver_id !== $user->id) {
            abort(403, 'Não tens permissão para aceitar este convite.');
        }

        // Adiciona o utilizador ao evento (status confirmado)
        $invite->event->attendees()->syncWithoutDetaching([
            $user->id => ['status' => 'confirmed', 'joined_at' => now()]
        ]);

        // Atualiza status do convite
        $invite->status = 'accepted';
        $invite->save();

        return back()->with('success', 'Convite aceite com sucesso!');
    }

    /**
     * Recusa um convite: apenas remove o convite.
     */
    public function decline(Invitation $invite): RedirectResponse
    {
        $user = Auth::user();

        if ($invite->receiver_id !== $user->id) {
            abort(403, 'Não tens permissão para recusar este convite.');
        }

        $invite->status = 'declined';
        $invite->save();

        return back()->with('success', 'Convite recusado.');
    }
}

