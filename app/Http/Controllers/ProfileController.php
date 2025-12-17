<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Mostra a página de perfil do utilizador
     */
    public function show(Request $request): View
    {
        return view('pages.profile', ['user' => $request->user()]);
    }

    public function edit(Request $request): View
    {
        $user = $request->user();
        Gate::authorize('update', $user);

        return view('pages.profile_edit', ['user' => $user]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        Gate::authorize('update', $user);

        // 1. Validar Inputs
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'bio' => 'nullable|string|max:255',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        // 2. Chamar lógica do Model
        $user->updateProfile(
            ['name' => $validated['name'], 'bio' => $validated['bio']], 
            $request->file('profile_picture')
        );

        return redirect()->route('profile.show')
            ->with('success', 'Perfil atualizado com sucesso!');
    }

    public function deleteAccountPage()
    {
        return view('auth.delete');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Validação de Segurança
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (trim($request->email) !== $user->email) {
            return back()->withErrors(['email' => 'O email introduzido não corresponde ao da conta.']);
        }

        if (!Hash::check(trim($request->password), $user->password)) {
            return back()->withErrors(['password' => 'Password incorreta.']);
        }

        // Logout e Limpeza de Sessão
        Auth::logout();
        
        // Apagar Utilizador
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'A tua conta foi eliminada com sucesso.');
    }

    /**
     * Mostra o perfil de QUALQUER utilizador
     */
    public function showPublic($id): View|RedirectResponse 
    {
        $user = User::findOrFail($id);

        if (Auth::check() && Auth::id() == $user->id) {
            return redirect()->route('profile.show');
        }

        return view('pages.profile', ['user' => $user]);
    }
}