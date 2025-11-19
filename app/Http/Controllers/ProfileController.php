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
        $user = $request->user();
        Gate::authorize('update', $user);

        // 1. Validar
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'bio' => 'nullable|string|max:255',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        // 2. Dados base
        $dataToUpdate = [
            'name' => $validated['name'],
            'bio' => $validated['bio'],
        ];

        // 3. UPLOAD
        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            
            $dataToUpdate['profile_picture'] = $path;
        }

        // 4. Atualizar na BD
        $user->update($dataToUpdate);

        return redirect()->route('profile.show')
                         ->with('success', 'Perfil atualizado com sucesso!');
    }

}