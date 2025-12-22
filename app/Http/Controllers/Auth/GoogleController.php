<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use Illuminate\Support\Facades\DB;

class GoogleController extends Controller
{
    /**
     * Redireciona o utilizador para a página de autenticação do Google.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Trata a resposta do Google após a autenticação.
     */
    public function callbackGoogle()
    {
        try {
            // Usamos stateless() para evitar erros de mismatch de sessão em APIs ou ambientes Docker
            $googleUser = Socialite::driver('google')->stateless()->user();
            
            // 1. Procurar utilizador por google_id ou email
            $user = User::where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email)
                        ->first();

            if (!$user) {
                // 2. Se não existir, criar novo utilizador dentro de uma transação
                $user = DB::transaction(function () use ($googleUser) {
                    $newUser = User::create([
                        'name'            => $googleUser->name,
                        'email'           => $googleUser->email,
                        'google_id'       => $googleUser->id,
                        'profile_picture' => $googleUser->avatar, // URL externa fornecida pelo Google
                        'password'        => null, 
                    ]);

                    // Atribui o role de utilizador autenticado (assumindo ID 1)
                    $newUser->roles()->attach(1); 

                    return $newUser;
                });
            } else {
                // 3. Se já existir, garantir que o google_id e a foto estão atualizados
                // Se o utilizador já tiver uma foto local, talvez não queiras substituir pela do Google
                // Aqui usamos o avatar do Google apenas se ele ainda não tiver um ou se o google_id for novo
                $user->update([
                    'google_id'       => $googleUser->id,
                    'profile_picture' => $user->profile_picture ?? $googleUser->avatar,
                ]);
            }

            // 4. Verificação de Segurança: Utilizador bloqueado
            if ($user->is_blocked) {
                return redirect()->route('login')->withErrors([
                    'email' => 'A tua conta está bloqueada. Contacta o administrador.'
                ]);
            }

            // 5. Autenticar e redirecionar
            Auth::login($user);

            return redirect()->intended('/');

        } catch (Exception $e) {
            // Em ambiente de desenvolvimento, podes logar o erro: \Log::error($e->getMessage());
            return redirect()->route('login')->withErrors([
                'email' => 'Erro na autenticação com o Google. Tenta novamente.'
            ]);
        }
    }
}