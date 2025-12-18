@extends('layouts.app')

@section('title', 'Administração - Gatherly')

@section('content')
    <div class="container">
        {{-- 1. ALERTAS --}}
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Tabs --}}
        <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#usersTab" type="button"
                    role="tab" aria-controls="usersTab" aria-selected="true">
                    Gestão de Utilizadores
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reportsTab" type="button"
                    role="tab" aria-controls="reportsTab" aria-selected="false">
                    Gestão de Reports
                </button>
            </li>
            {{-- Categorias --}}
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categoriesTab" type="button"
                    role="tab" aria-controls="categoriesTab" aria-selected="false">
                    Gestão de Categorias
                </button>
            </li>
        </ul>

        {{-- Tab content --}}
        <div class="tab-content" id="adminTabsContent">

            {{-- Users Tab --}}
            <div class="tab-pane fade show active" id="usersTab" role="tabpanel" aria-labelledby="users-tab">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                        <i class="bi bi-person-plus"></i> Criar Utilizador
                    </a>
                    {{-- Barra de Pesquisa --}}
                    <form action="{{ route('admin.users') }}" method="GET" class="d-flex">
                        <input class="form-control me-2" type="search" name="query" placeholder="Pesquisar utilizador..."
                            value="{{ $query }}">
                        <button class="btn btn-outline-primary" type="submit">Pesquisar</button>
                    </form>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Utilizador</th>
                                    <th>Email</th>
                                    <th>Data Registo</th>
                                    <th class="text-end">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $user->getProfileImage() }}" class="rounded-circle me-2" width="32"
                                                    height="32">
                                                <a href="{{ url('/users/' . $user->id) }}" target="_blank" rel="noopener noreferrer" class="text-primary text-decoration-underline">
                                                    {{ $user->name }}
                                                </a>
                                                @if($user->roles->contains('name', 'admin'))
                                                    <span class="badge bg-warning text-dark ms-2">Admin</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}</td>
                                        <td class="text-end">
                                            @if(Auth::id() !== $user->id)
                                                {{-- Botão Editar --}}
                                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                                    class="btn btn-sm btn-outline-primary me-1" title="Editar Perfil">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                {{-- Bloquear/Desbloquear --}}
                                                <form action="{{ route('admin.users.block', $user->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit"
                                                        class="btn btn-sm {{ $user->is_blocked ? 'btn-success' : 'btn-warning' }} me-1 user-list-block-btn"
                                                        data-user-id="{{ $user->id }}">
                                                        {{ $user->is_blocked ? 'Desbloquear' : 'Bloquear' }}
                                                    </button>
                                                </form>

                                                {{-- Apagar --}}
                                                <form action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Tem a certeza?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    <nav>
                        {{ $users->appends([
        'reports_page' => request()->get('reports_page', 1),
        'report_filter_type' => request()->get('report_filter_type')
    ])->links('pagination::bootstrap-5', ['class' => 'pagination pagination-sm']) }}
                    </nav>
                </div>
            </div>

            {{-- Reports Tab --}}
            <div class="tab-pane fade" id="reportsTab" role="tabpanel" aria-labelledby="reports-tab">

                @php
                    $currentReportType = request()->get('report_filter_type', 'all');
                @endphp

                {{-- Filtros de Reports (Botões) --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="btn-group" role="group" aria-label="Filtro de Reports">
                        <button type="button"
                            class="btn {{ $currentReportType === 'all' ? 'btn-primary' : 'btn-outline-primary' }} filter-btn"
                            onclick="filterReports('all', this)">
                            <i class="bi bi-grid-fill me-1"></i> Todos
                        </button>
                        <button type="button"
                            class="btn {{ $currentReportType === 'event' ? 'btn-primary' : 'btn-outline-primary' }} filter-btn"
                            onclick="filterReports('event', this)">
                            <i class="bi bi-calendar-event me-1"></i> Eventos
                        </button>
                        <button type="button"
                            class="btn {{ $currentReportType === 'comment' ? 'btn-primary' : 'btn-outline-primary' }} filter-btn"
                            onclick="filterReports('comment', this)">
                            <i class="bi bi-chat-dots me-1"></i> Comentários
                        </button>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th class="report-type-col"
                                        style="display: {{ $currentReportType === 'all' ? 'table-cell' : 'none' }};">Tipo
                                    </th>
                                    <th>Evento</th>
                                    <th>Reportado Por</th>
                                    <th>
                                        <div class="dropdown">
                                            <button
                                                class="btn btn-link text-dark text-decoration-none dropdown-toggle p-0 fw-bold border-0"
                                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Motivo <i class="bi ms-1"></i>
                                            </button>
                                            <ul class="dropdown-menu shadow">
                                                <li><a class="dropdown-item" href="#"
                                                        onclick="filterByReason('all', this)">Todos</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" href="#" onclick="filterByReason('spam', this)">Spam</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="filterByReason('fraud', this)">Fraude</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="filterByReason('inappropriate', this)">Inapropriado</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="filterByReason('misleading', this)">Enganoso</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="filterByReason('other', this)">Outro</a></li>
                                            </ul>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="dropdown">
                                            <button
                                                class="btn btn-link text-dark text-decoration-none dropdown-toggle p-0 fw-bold border-0"
                                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Status <i class="bi ms-1"></i>
                                            </button>
                                            <ul class="dropdown-menu shadow">
                                                <li><a class="dropdown-item" href="#"
                                                        onclick="filterByStatus('all', this)">Todos</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" href="#" onclick="filterByStatus('pending', this)">Pendente</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="filterByStatus('action_taken', this)">Ação Tomada</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="filterByStatus('rejected', this)">Rejeitado</a></li>
                                            </ul>
                                        </div>
                                    </th>
                                    <th class="cursor-pointer">
                                        <a href="#" class="btn btn-link text-dark text-decoration-none p-0 fw-bold border-0"
                                            onclick="toggleDateSort(this); return false;">
                                            Data <span id="reportDateSortIndicator" class="ms-1"></span>
                                        </a>
                                    </th>
                                    <th class="text-end">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    function reasonColor($reason) {
                                        return match ($reason) {
                                            'inappropriate' => 'bg-danger text-white',
                                            'fraud' => 'bg-warning text-dark',
                                            'spam' => 'bg-info text-dark',
                                            'misleading' => 'bg-secondary text-white',
                                            'other' => "bg-primary text-white",
                                            default => 'bg-light text-dark',
                                        };
                                    }
                                    function translateReason($reason) {
                                        return match ($reason) {
                                            'inappropriate' => 'Inapropriado',
                                            'fraud' => 'Fraude',
                                            'spam' => 'Spam',
                                            'misleading' => 'Enganoso',
                                            'other' => 'Outro',
                                            default => ucfirst($reason),
                                        };
                                    }
                                    function translateStatus($status) {
                                        return match ($status) {
                                            'pending' => 'Pendente',
                                            'action_taken' => 'Ação Tomada',
                                            'rejected' => 'Rejeitado',
                                            default => $status,
                                        };
                                    }
                                @endphp

                                @forelse($reports as $report)
                                    @php
                                        $reportType = $report->comment_id ? 'comment' : 'event';
                                    @endphp
                                    <tr class="report-row" data-type="{{ $reportType }}" data-status="{{ $report->status }}"
                                        data-reason="{{ $report->reason }}"
                                        data-timestamp="{{ $report->created_at->timestamp }}"
                                        style="display: {{ $currentReportType === 'all' || $currentReportType === $reportType ? '' : 'none' }}">

                                        <td>{{ $report->id }}</td>

                                        <td class="report-type-col"
                                            style="display: {{ $currentReportType === 'all' ? 'table-cell' : 'none' }};">
                                            @if($reportType === 'comment')
                                                <span class="badge text-white" style="background-color: #8b012fff;">
                                                    <i class="bi bi-chat-dots"></i>
                                                </span>
                                            @else
                                                <span class="badge text-white" style="background-color: #236938ff;">
                                                    <i class="bi bi-calendar-event"></i>
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($report->event)
                                                <a href="{{ route('events.show', $report->event->id) }}" target="_blank"
                                                    class="text-primary text-decoration-underline">
                                                    {{ $report->event->title }}
                                                </a>
                                            @else
                                                <span class="text-muted">Evento removido</span>
                                            @endif
                                        </td>
                                        <td>{{ $report->reporter->name }}</td>
                                        <td>
                                            <span class="badge {{ reasonColor($report->reason) }}">
                                                {{ translateReason($report->reason) }}
                                            </span>
                                        </td>

                                        <td>{{ translateStatus($report->status) }}</td>

                                        <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary me-1 verReportBtn"
                                                data-id="{{ $report->id }}"
                                                data-event="{{ $report->event->title ?? 'Evento removido' }}"
                                                data-eventlink="{{ $report->event ? route('events.show', $report->event->id) : '' }}"
                                                data-reporter="{{ $report->reporter->name }}"
                                                data-reason="{{ $report->reason }}" data-status="{{ $report->status }}"
                                                data-date="{{ $report->created_at->format('d/m/Y H:i') }}"
                                                data-details="{{ $report->details }}"
                                                data-comment-id="{{ $report->comment_id }}"
                                                data-comment-content="{{ $report->comment ? $report->comment->content : 'Conteúdo não encontrado ou eliminado.' }}"
                                                data-comment-author-id="{{ $report->comment ? $report->comment->user_id : '' }}"
                                                data-comment-author-name="{{ $report->comment ? $report->comment->user->name : '' }}"
                                                data-comment-author-blocked="{{ ($report->comment && $report->comment->user && $report->comment->user->is_blocked) ? '1' : '0' }}"
                                                data-bs-toggle="modal" data-bs-target="#reportModal">
                                                Ver
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">Nenhum report disponível por enquanto.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    <nav>
                        {{ $reports->appends([
        'users_page' => request()->get('users_page', 1),
        'report_filter_type' => $currentReportType,
    ])->links('pagination::bootstrap-5', ['class' => 'pagination pagination-sm']) }}
                    </nav>
                </div>
            </div>

            {{-- Categories Tab (NOVO) --}}
            <div class="tab-pane fade" id="categoriesTab" role="tabpanel" aria-labelledby="categories-tab">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Gestão de Categorias</h4>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="bi bi-plus-lg"></i> Adicionar Categoria
                    </button>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Nº Eventos Associados</th>
                                    <th class="text-end">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                    <tr>
                                        <td>{{ $category->id }}</td>
                                        <td class="fw-bold">{{ $category->name }}</td>
                                        <td>{{ $category->events()->count() }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.categories.delete', $category->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Tem a certeza? Se houver eventos nesta categoria, ela não poderá ser apagada.');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Nenhuma categoria encontrada.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Report Modal --}}
    <div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header">
                    <h5 class="modal-title">Detalhes do Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p><strong>ID:</strong> <span id="modalReportId"></span></p>
                    <p><strong>Evento:</strong> <a id="modalReportEvent" href="#" target="_blank"
                            class="text-primary text-decoration-underline"></a></p>
                    <p><strong>Reportado por:</strong> <span id="modalReportReporter"></span></p>
                    <p><strong>Motivo:</strong> <span id="modalReportReason" class="badge"></span></p>
                    <p><strong>Detalhes:</strong> <span id="modalReportDetails" class="text-break"></span></p>

                    <div id="modalCommentSection" class="d-none mt-3 mb-3">
                        <div class="p-3 bg-light border rounded">
                            <h6 class="mb-2 fw-bold text-dark"><i class="bi bi-chat-quote me-1"></i> Conteúdo do Comentário:
                            </h6>
                            <p class="mb-3 fst-italic text-break text-dark" id="modalCommentContent"></p>

                            <hr class="border-secondary opacity-25 my-2">

                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div class="lh-1">
                                    <span class="small text-uppercase text-secondary fw-bold"
                                        style="font-size: 0.75rem;">Autor do Comentário</span><br>
                                    <span class="fw-bold text-dark" id="modalCommentAuthorName"></span>
                                    <span class="text-muted small ms-1">(ID: <span id="modalCommentAuthorId"></span>)</span>
                                </div>

                                <button id="btnBlockUser" type="button"
                                    class="btn btn-sm btn-outline-danger d-flex align-items-center" disabled>
                                    <i class="bi bi-person-slash-fill"></i>
                                    <span class="ms-1">Bloquear</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <strong>Status:</strong>
                        <div class="d-flex gap-2 mt-1">
                            <select id="modalReportStatusSelect" class="form-select form-select-sm w-auto">
                                <option value="pending">Pendente</option>
                                <option value="action_taken">Ação Tomada</option>
                                <option value="rejected">Rejeitado</option>
                            </select>
                            <button id="updateReportStatusBtn" class="btn btn-sm btn-primary">Confirmar</button>
                        </div>
                    </div>

                    <p><strong>Data:</strong> <span id="modalReportDate"></span></p>
                </div>

                <div class="modal-footer d-flex justify-content-between">
                    {{-- BOTÃO DE ELIMINAR COMENTÁRIO --}}
                    <form id="modalDeleteCommentForm" method="POST" action="" class="d-none">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger text-white"
                            onclick="return confirm('Tem a certeza que deseja eliminar este comentário permanentemente?')">
                            <i class="bi bi-trash"></i> Eliminar Comentário
                        </button>
                    </form>

                    <button type="button" class="btn btn-secondary ms-auto" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Category POP-UP --}}
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Adicionar Nova Categoria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="categoryName" class="form-label">Nome da Categoria</label>
                            <input type="text" class="form-control" id="categoryName" name="name" required
                                placeholder="Ex: Conferência, Workshop...">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Criar Categoria</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/admin/reports.js') }}"></script>

@endsection