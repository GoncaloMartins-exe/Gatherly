<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form.
     * ...
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            // Mudar o redirect de 'cards.index' para a home
            return redirect('/'); // <-- MUDANÇA 1
        } else {
            return view('auth.login');
        }
    }

    /**
     * Process an authentication attempt.
     * (O nome 'authenticate' está ótimo, vamos usá-lo nas rotas)
     */
    public function authenticate(Request $request): RedirectResponse
    {
        // 1. Validar (O teu código está perfeito)
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Tentar autenticar (O teu código está perfeito)
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            
            $request->session()->regenerate();

            // 3. Mudar o redirect de 'cards.index' para a home
            return redirect()->intended('/'); // <-- MUDANÇA 2
        }

        // 4. Falha (O teu código está perfeito)
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
}