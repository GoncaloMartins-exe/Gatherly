<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event; 
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    /**
     * Mostra a página de detalhes de um evento específico.
     *
     * @param  int  $id 
     * @return View
     */
    public function show($id): View
    {
        // 1. Procurar o evento pelo ID.
        $event = Event::findOrFail($id);

        // 2. (A implementar futuramente - Secção 7: Policies)

        // 3. Devolver a View com os dados do evento.
        return view('pages.event', compact('event'));
    }

    /**
     * Mostra o formulário para criar um novo evento.
     */
    public function create(): View
    {
        // 1. Verificar se o utilizador PODE criar
        Gate::authorize('create', Event::class);

        // 2. Apenas mostrar a view (que vamos criar)
        return view('pages.event_create');
    }

    /**
     * Guarda um novo evento na base de dados.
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
        return redirect()->route('events.show', ['id' => $event->id])
                         ->with('success', 'Evento criado com sucesso!');
    }
}