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

    public function deleteAccountPage()
    {
        return view('auth.delete');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $email = trim($request->email);
        $password = trim($request->password);

        if ($email !== $user->email) {
            return back()->withErrors(['email' => 'O email introduzido não corresponde ao da conta.']);
        }

        if (!Hash::check($password, $user->password_hash)) {
            return back()->withErrors(['password' => 'Password incorreta.']);
        }

        Auth::logout();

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
        // 1. Tenta encontrar o utilizador pelo ID
        $user = User::findOrFail($id);

        // 2. Verifica se o utilizador autenticado é o dono do perfil
        if (Auth::check() && Auth::id() == $user->id) {
            return redirect()->route('profile.show');
        }

        // 3. Retorna a View pública
        return view('pages.profile', [
            'user' => $user
        ]);
    }
}