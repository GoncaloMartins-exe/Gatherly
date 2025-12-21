<?php

namespace App\Http\Controllers\Auth;;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use Illuminate\Support\Facades\DB;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            
            // 1. Tentar encontrar pelo google_id
            $user = User::where('google_id', $googleUser->id)->first();

            if (!$user) {
                // 2. Se não existir, verificar se o e-mail já está registado
                $user = User::where('email', $googleUser->email)->first();

                if ($user) {
                    // Se o e-mail já existe, apenas "linkamos" a conta do Google
                    $user->update(['google_id' => $googleUser->id]);
                } else {
                    // 3. Criar novo utilizador
                    $user = DB::transaction(function () use ($googleUser) {
                        $newUser = User::create([
                            'name'            => $googleUser->name,
                            'email'           => $googleUser->email,
                            'google_id'       => $googleUser->id,
                            'profile_picture' => $googleUser->avatar,
                            'password'        => null, 
                        ]);

                        $newUser->roles()->attach(1); 

                        return $newUser;
                    });
                }
            }

            // Verificar se o user foi bloqueado por um admin
            if ($user->is_blocked) {
                return redirect()->route('login')->withErrors([
                    'email' => 'A tua conta está bloqueada. Contacta o administrador.'
                ]);
            }

            Auth::login($user);

            // Redireciona para onde o user queria ir ou para a home
            return redirect()->intended('/');

        } catch (Exception $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Erro na autenticação com o Google. Tenta novamente.'
            ]);
        }
    }
}