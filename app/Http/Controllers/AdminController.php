<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Report;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Dashboard do Admin
     */
    public function index(Request $request)
    {
        // 1. Autorização
        Gate::authorize('admin.view');

        // 2. Determinar a Tab Ativa (para o Blade e JS saberem onde ficar)
        $activeTab = $request->input('active_tab', 'users');

        // 3. Pesquisa de Users
        $query = $request->input('query');
        $usersQuery = User::query();

        if ($query) {
            $usersQuery->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$query])
                ->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$query]);
        } else {
            $usersQuery->orderBy('id', 'asc');
        }

        // Paginação de Users: Mantém os parâmetros da URL (como query e active_tab)
        $users = $usersQuery->paginate(10, ['*'], 'users_page')->withQueryString();


        // 4. Reports com Filtro de Servidor (CORREÇÃO DAS PÁGINAS VAZIAS)
        $reportFilter = $request->input('report_filter_type', 'all');
        $reportsQuery = Report::with(['event', 'reporter', 'comment.user']);

        if ($reportFilter === 'comment') {
            $reportsQuery->whereNotNull('comment_id'); // Apenas reports de comentários
        } elseif ($reportFilter === 'event') {
            $reportsQuery->whereNull('comment_id');    // Apenas reports de eventos
        }

        $reports = $reportsQuery->orderByDesc('created_at')
            ->paginate(10, ['*'], 'reports_page')
            ->withQueryString(); // Mantém o report_filter_type e active_tab nos links


        // 5. Categorias (Também paginadas para manter consistência)
        $categories = Category::withCount('events')
            ->orderBy('name', 'asc')
            ->paginate(10, ['*'], 'categories_page')
            ->withQueryString();


        // 6. Retorno da View
        return view('pages.admin.users', [
            'users' => $users,
            'query' => $query,
            'reports' => $reports,
            'categories' => $categories,
            'activeTab' => $activeTab, // Variável crucial enviada para o Blade
            'reportFilter' => $reportFilter
        ]);
    }
    /**
     * Alternar bloqueio (Ban/Unban).
     */
    public function toggleBlock(User $user)
    {
        Gate::authorize('admin.update', $user);

        $user->is_blocked = !$user->is_blocked;
        $user->save();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_blocked' => $user->is_blocked,
                'message' => $user->is_blocked ? 'Utilizador bloqueado com sucesso.' : 'Utilizador desbloqueado com sucesso.'
            ]);
        }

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

    /**
     * Mostra o formulário de criação de utilizador.
     */
    public function create()
    {
        Gate::authorize('admin.create');
        return view('pages.admin.users_create');
    }

    /**
     * Guarda o novo utilizador na BD.
     */
    public function store(Request $request)
    {
        Gate::authorize('admin.create');

        // 1. Validar
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'is_admin' => 'nullable|boolean',
        ]);

        // 2. Criar Utilizador
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_blocked' => false,
        ]);

        // 3. Atribuir Role
        $roleId = $request->has('is_admin') ? 2 : 1;

        $user->roles()->attach($roleId);

        return redirect()->route('admin.users')
            ->with('success', 'Utilizador criado com sucesso.');
    }

    public function updateReportStatus(Request $request, Report $report)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:pending,action_taken,rejected',
            ]);

            $report->status = $validated['status'];
            $report->save();

            return response()->json(['success' => true, 'status' => $report->status]);
        } catch (\Exception $e) {
            \Log::error('Erro ao atualizar status do report ID ' . $report->id . ': ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor. Veja logs.'
            ], 500);
        }
    }

    public function edit(User $user)
    {
        Gate::authorize('admin.update', $user);
        return view('pages.profile_edit', compact('user'))->with('isAdmin', true);
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('admin.update', $user);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Atualizar dados básicos
        $user->name = $validated['name'];
        $user->bio = $validated['bio'];

        // Upload de Imagem
        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture && \Storage::disk('public')->exists($user->profile_picture)) {
                \Storage::disk('public')->delete($user->profile_picture);
            }
            $path = $request->file('profile_picture')->store('profile', 'public');
            $user->profile_picture = $path;
        }

        $user->save();

        return redirect()->route('admin.users')->with('success', 'Perfil do utilizador atualizado com sucesso.');
    }

    // --- MÉTODOS DE CATEGORIAS ---

    public function storeCategory(Request $request)
    {
        Gate::authorize('admin.view');

        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:category,name',
        ]);

        Category::create($validated);

        return redirect()->back()->with('success', 'Categoria criada com sucesso.');
    }

    public function destroyCategory(Category $category)
    {
        Gate::authorize('admin.view');

        if ($category->events()->exists()) {
            return back()->with('error', 'Não é possível apagar esta categoria porque existem eventos associados a ela.');
        }

        $category->delete();

        return redirect()->back()->with('success', 'Categoria eliminada.');
    }
}