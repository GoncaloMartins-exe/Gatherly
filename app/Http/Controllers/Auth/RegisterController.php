<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\User; 

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // 1. Validar 
        $request->validate([
            'name' => 'required|string|max:100', 
            'email' => 'required|email|max:150|unique:users', 
            'password' => 'required|min:8|confirmed',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        $profilePicturePath = null;

        if ($request->hasFile('profile_picture')) {
            $profilePicturePath = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        // 2. Criar o novo user
        $user = User::create([ 
            'name' => $request->name,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
            'profile_picture' => $profilePicturePath, 
        ]);

        // 3. Fazer login do user 
        Auth::login($user); 

        $request->session()->regenerate();

        // 5. Redirect para a home
        return redirect('/') 
            ->withSuccess('You have successfully registered & logged in!');
    }
}