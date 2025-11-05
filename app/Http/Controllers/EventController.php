<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event; // <-- IMPORTANTE: Importar o nosso Model
use Illuminate\View\View; // Importar para o type-hint (boa prática)
use Illuminate\Http\RedirectResponse; // <-- IMPORTAR
use Illuminate\Support\Facades\Auth; // <-- IMPORTAR
use Illuminate\Support\Facades\Gate; // <-- IMPORTAR (para a Policy)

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

    /**
     * Mostra o formulário para criar um novo evento.
     * (Secção 5 do guião)
     */
    public function create(): View
    {
        // 1. Verificar se o utilizador PODE criar
        //    (Secção 7: Usar a Policy)
        //    Isto vai chamar o método 'create' na EventPolicy.
        //    Se a policy devolver 'false', o Laravel pára com erro 403 Forbidden.
        Gate::authorize('create', Event::class);

        // 2. Apenas mostrar a view (que vamos criar)
        return view('pages.event_create');
    }

    /**
     * Guarda um novo evento na base de dados.
     * (Secção 5 do guião)
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Verificar se o utilizador PODE criar
        Gate::authorize('create', Event::class);

        // 2. Validar os dados do formulário
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:100',
            'visibility' => 'required|in:public,private', // 'in' verifica se o valor é um dos ENUMs
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        // 3. Criar o evento na BD
        //    Usamos 'Auth::id()' para ir buscar o ID do utilizador logado
        $event = Event::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'location' => $validated['location'],
            'visibility' => $validated['visibility'],
            'capacity' => $validated['capacity'],
            'price' => $validated['price'],
            'creator_id' => Auth::id(), // Associar o evento ao utilizador logado
            'status' => 'scheduled', // Definir um status default
        ]);

        // 4. Redirecionar para a página do evento recém-criado
        //    Usamos a rota 'events.show' que já tínhamos feito
        return redirect()->route('events.show', ['id' => $event->id])
                         ->with('success', 'Evento criado com sucesso!'); // (Mensagem flash opcional)
    }
}