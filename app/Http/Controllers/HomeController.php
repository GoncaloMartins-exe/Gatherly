<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event; // <-- IMPORTANTE: Importar o Model de Evento
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Mostra a página principal
     *
     * Vai buscar os eventos públicos e envia-os para a view.
     */
    public function index(): View
    {
        // 1. A Lógica da Base de Dados
        $events = Event::where('visibility', 'public') // Apenas eventos públicos
                     ->whereIn('status', ['scheduled', 'ongoing']) // Só os que ainda não acabaram
                     ->orderBy('start_date', 'asc') // Ordenar pelos mais próximos
                     ->get(); // Ir buscar os resultados

        // 2. Devolver a View, passando a variável 'events'
        return view('pages.home', [
            'events' => $events
        ]);
    }
}