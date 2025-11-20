<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    /**
     * Dashboard do Admin
     */
    public function index(Request $request)
    {
        // 1. Autorização
        Gate::authorize('admin.view');

        // 2. Pesquisa 
        $query = $request->input('query');
        
        $users = User::query();

        if ($query) {
            $users->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$query])
                  ->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$query]);
        } else {
            $users->orderBy('id', 'asc');
        }

        $users = $users->paginate(10);

        return view('pages.admin.users', compact('users', 'query'));
    }

    /**
     * Alternar bloqueio (Ban/Unban).
     */
    public function toggleBlock(User $user)
    {
        Gate::authorize('admin.update', $user);

        $user->is_blocked = !$user->is_blocked;
        $user->save();

        return back()->with('success', 'Estado do utilizador alterado.');
    }

    /**
     * Eliminar utilizador.
     */
    public function destroy(User $user)
    {
        Gate::authorize('admin.delete', $user);

        $user->delete();

        return back()->with('success', 'Utilizador eliminado.');
    }
}