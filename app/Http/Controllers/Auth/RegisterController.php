<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\View\View;

use App\Models\User; // O nosso Model

class RegisterController extends Controller
{
    /**
     * Show the user registration form.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Handle a new user registration request.
     * ... (os teus comentários estão ótimos)
     */
    public function register(Request $request)
    {
        // 1. Validar (A tua validação está ótima)
        $request->validate([
            'name' => 'required|string|max:100', // <-- MUDANÇA (opcional): Alinhei com o teu SQL (varchar 100)
            'email' => 'required|email|max:150|unique:users', // <-- MUDANÇA (opcional): Alinhei com o teu SQL (varchar 150)
            'password' => 'required|min:8|confirmed'
        ]);

        // 2. Criar o novo user
        //    Duas mudanças aqui:
        //    - Guardar o user na variável $user
        //    - Usar a nossa coluna 'password_hash'
        $user = User::create([ // <-- MUDANÇA 1
            'name' => $request->name,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password) // <-- MUDANÇA 2: (de 'password' para 'password_hash')
        ]);

        // 3. Fazer login do user recém-criado
        //    Auth::attempt() falharia. Usamos Auth::login().
        Auth::login($user); // <-- MUDANÇA 3

        // 4. Regenerate session
        $request->session()->regenerate();

        // 5. Redirect para a home do Gatherly, não para 'cards'
        return redirect('/') // <-- MUDANÇA 4
            ->withSuccess('You have successfully registered & logged in!');
    }
}