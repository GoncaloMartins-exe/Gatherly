<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event; // <-- IMPORTANTE: Importar o nosso Model
use Illuminate\View\View; // Importar para o type-hint (boa prática)

class EventController extends Controller
{
    /**
     * Mostra a página de detalhes de um evento específico.
     * (Secção 5 do guião)
     *
     * @param  int  $id O ID do evento
     * @return View
     */
    public function show($id): View
    {
        // 1. Procurar o evento pelo ID.
        //    'findOrFail' é uma função do Eloquent que:
        //    - Encontra o evento (ex: Event::find(1))
        //    - Se não encontrar, pára tudo e mostra uma página 404 Not Found.
        $event = Event::findOrFail($id);

        // 2. (A implementar futuramente - Secção 7: Policies)
        //    Aqui, vamos verificar se o utilizador atual PODE ver este evento.
        //    Ex: Se o evento for privado, só o dono e convidados podem ver.
        //    Por agora, vamos assumir que todos podem ver.

        // 3. Devolver a View com os dados do evento.
        //    Vamos criar esta view 'pages.event' a seguir.
        //    'compact('event')' é um atalho para ['event' => $event]
        return view('pages.event', compact('event'));
    }
}