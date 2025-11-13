<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Mostra a página de perfil do utilizador
     */
    public function show(Request $request): View
    {
    
        $user = $request->user(); 
        // $user = Auth::user();

        // Devolver a View
        return view('pages.profile', [
            'user' => $user
        ]);
    }
}