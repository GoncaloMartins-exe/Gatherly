<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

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

    public function edit(Request $request): View
    {
        // 1. Buscar o utilizador autenticado
        $user = $request->user();

        // 2. Verificar se o utilizador PODE editar este perfil
        Gate::authorize('update', $user); 

        // 3. Devolver a View de edição
        return view('pages.profile_edit', [
            'user' => $user
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        // 1. Ir buscar o utilizador autenticado
        $user = $request->user();

        // 2. Verificar se o utilizador pode editar
        Gate::authorize('update', $user);

        // 3. Validar dados do formulário
        $validated = $request->validate([
            'name' => 'required|string|max:100', 
            'bio' => 'nullable|string|max:255', 
            'profile_picture' => 'nullable|image|max:255',
        ]);

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $dataToUpdate['profile_picture'] = $path;
        }

        // 4. Atualizar o model User com os dados validos
        $user->update([
            'name' => $validated['name'],
            'bio' => $validated['bio'],
            'profile_picture' => $validated['profile_picture'],
        ]);

        // 5. Volta para a página de perfil
        return redirect()->route('profile.show')
                         ->with('success', 'Perfil atualizado com sucesso!');
    }

}