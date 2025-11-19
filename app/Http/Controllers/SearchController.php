<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');

        if (!$query || strlen($query) < 2) {
            return response()->json([]);
        }

        // USAR O FULL-TEXT SEARCH DO POSTGRES
        $events = Event::where('visibility', 'public') // Apenas públicos
            ->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$query])
            ->select('id', 'title', 'location', 'start_date')
            ->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$query]) // Ordenar por relevância
            ->limit(5) // Mostrar top 5 resultados
            ->get();

        return response()->json($events);
    }
}