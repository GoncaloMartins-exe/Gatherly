<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Mostra a página principal
     */
    public function index(): View
    {
        // 1. A Lógica da Base de Dados
        $events = Event::where('visibility', 'public') 
                     ->whereIn('status', ['scheduled', 'ongoing']) 
                     ->orderBy('start_date', 'asc')
                     ->take(3)
                     ->get(); 

        // 2. Retorna a View
        return view('pages.home', [
            'events' => $events
        ]);
    }
}