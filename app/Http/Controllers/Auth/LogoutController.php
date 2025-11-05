<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Log the user out of the application.
     * ... (os teus comentários estão ótimos)
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Mudar de 'route('login')' para o caminho '/login'
        // (Ainda não definimos o *nome* da rota)
        return redirect('/login') // <-- MUDANÇA
            ->withSuccess('You have logged out successfully!');
    }
}