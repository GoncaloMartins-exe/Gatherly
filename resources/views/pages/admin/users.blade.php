@extends('layouts.app')

@section('title', 'Administração - Gatherly')

@section('content')
    <div class="container py-5">
        
        {{-- Cabeçalho --}}
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h2 class="fw-bold text-dark mb-0">
                    <i class="bi bi-shield-lock text-primary me-2"></i>Painel de Administração
                </h2>
                <p class="text-muted small mb-0 mt-1">Gestão global da plataforma Gatherly</p>
            </div>
        </div>

        {{-- Alertas (Container Fixo) --}}
        <div class="row mb-3">
            <div class="col-12">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>
        </div>

        {{-- Card Principal --}}
        <div class="card border-0 shadow-sm overflow-hidden" style="min-height: 600px;">
            <div class="card-header bg-white border-bottom p-0">
                <ul class="nav nav-tabs nav-justified" id="adminTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-3 fw-semibold rounded-0 {{ $activeTab === 'users' ? 'active' : '' }}" 
                            id="users-tab" data-bs-toggle="tab" data-bs-target="#usersTab" 
                            type="button" role="tab" aria-selected="{{ $activeTab === 'users' ? 'true' : 'false' }}">
                            <i class="bi bi-people me-2"></i>Utilizadores
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-3 fw-semibold rounded-0 {{ $activeTab === 'reports' ? 'active' : '' }}" 
                            id="reports-tab" data-bs-toggle="tab" data-bs-target="#reportsTab" 
                            type="button" role="tab" aria-selected="{{ $activeTab === 'reports' ? 'true' : 'false' }}">
                            <i class="bi bi-flag me-2"></i>Reports
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-3 fw-semibold rounded-0 {{ $activeTab === 'categories' ? 'active' : '' }}" 
                            id="categories-tab" data-bs-toggle="tab" data-bs-target="#categoriesTab" 
                            type="button" role="tab" aria-selected="{{ $activeTab === 'categories' ? 'true' : 'false' }}">
                            <i class="bi bi-tags me-2"></i>Categorias
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4 bg-light bg-opacity-10">
                <div class="tab-content" id="adminTabsContent">

                    {{-- ================= TAB 1: UTILIZADORES ================= --}}
                    <div class="tab-pane fade {{ $activeTab === 'users' ? 'show active' : '' }}" id="usersTab" role="tabpanel">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
                            <a href="{{ route('admin.users.create', ['active_tab' => 'users']) }}" class="btn btn-primary px-4">
                                <i class="bi bi-person-plus me-2"></i>Novo Utilizador
                            </a>
                            
                            <form action="{{ route('admin.users') }}" method="GET" class="d-flex w-100 w-md-auto shadow-sm rounded">
                                <input type="hidden" name="active_tab" value="users">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                    <input class="form-control border-start-0 ps-0" type="search" name="query" 
                                        placeholder="Nome ou email..." value="{{ request('query') }}">
                                    <button class="btn btn-dark" type="submit">Pesquisar</button>
                                </div>
                            </form>
                        </div>

                        <div class="card shadow-none border">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-secondary text-uppercase small fw-bold">
                                        <tr>
                                            <th class="ps-4 py-3">User</th>
                                            <th>Email</th>
                                            <th>Registo</th>
                                            <th>Estado</th>
                                            <th class="text-end pe-4">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        @forelse($users as $user)
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ $user->getProfileImage() }}" class="rounded-circle me-3 border" width="40" height="40" style="object-fit: cover;">
                                                        <div>
                                                            <a href="{{ url('/users/' . $user->id) }}" target="_blank" class="fw-bold text-dark text-decoration-none">{{ $user->name }}</a>
                                                            @if($user->roles->contains('name', 'admin'))
                                                                <span class="badge bg-primary-subtle text-primary ms-2" style="font-size: 0.65em;">ADMIN</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-muted">{{ $user->email }}</td>
                                                <td class="text-muted small">{{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}</td>
                                                <td>
                                                    @if($user->is_blocked)
                                                        <span class="badge bg-danger-subtle text-danger"><i class="bi bi-lock-fill me-1"></i>Bloqueado</span>
                                                    @else
                                                        <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Ativo</span>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-4">
                                                    @if(Auth::id() !== $user->id)
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown">Opções</button>
                                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                                <li><a class="dropdown-item" href="{{ route('admin.users.edit', ['user' => $user->id, 'active_tab' => 'users']) }}"><i class="bi bi-pencil me-2 text-muted"></i>Editar</a></li>
                                                                <li>
                                                                    <form action="{{ route('admin.users.block', ['user' => $user->id, 'active_tab' => 'users']) }}" method="POST">
                                                                        @csrf @method('PATCH')
                                                                        <button type="submit" class="dropdown-item">
                                                                            @if($user->is_blocked) <i class="bi bi-unlock me-2 text-success"></i>Desbloquear @else <i class="bi bi-lock me-2 text-warning"></i>Bloquear @endif
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <form action="{{ route('admin.users.delete', ['user' => $user->id, 'active_tab' => 'users']) }}" method="POST" onsubmit="return confirm('Eliminar permanentemente?');">
                                                                        @csrf @method('DELETE')
                                                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Eliminar</button>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center py-5 text-muted">Nenhum utilizador encontrado.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="mt-4 d-flex justify-content-center">
                            {{-- MANTÉM A TAB USERS ATIVA NA PAGINAÇÃO --}}
                            {{ $users->appends(array_merge(request()->except('users_page'), ['active_tab' => 'users']))->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                    {{-- ================= TAB 2: REPORTS ================= --}}
                    <div class="tab-pane fade {{ $activeTab === 'reports' ? 'show active' : '' }}" id="reportsTab" role="tabpanel">
                        
                        @php $currentReportType = request()->get('report_filter_type', 'all'); @endphp

                        <div class="card mb-3 border-0 shadow-sm">
                            <div class="card-body py-3 d-flex align-items-center justify-content-between">
                                <span class="fw-bold text-muted small text-uppercase">Filtrar Origem:</span>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm px-3 {{ $currentReportType === 'all' ? 'btn-dark' : 'btn-outline-secondary' }}" onclick="filterReports('all', this)">Todos</button>
                                    <button type="button" class="btn btn-sm px-3 {{ $currentReportType === 'event' ? 'btn-dark' : 'btn-outline-secondary' }}" onclick="filterReports('event', this)">Eventos</button>
                                    <button type="button" class="btn btn-sm px-3 {{ $currentReportType === 'comment' ? 'btn-dark' : 'btn-outline-secondary' }}" onclick="filterReports('comment', this)">Comentários</button>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-none border">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="reportsTable">
                                    <thead class="bg-light text-secondary text-uppercase small fw-bold">
                                        <tr>
                                            <th class="ps-4 py-3">Tipo</th>
                                            <th>Conteúdo</th>
                                            <th>Reportado Por</th>
                                            
                                            {{-- Filtros Client-Side (Status e Motivo) --}}
                                            <th>
                                                <div class="dropdown">
                                                    <a href="#" class="text-secondary text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">MOTIVO</a>
                                                    <ul class="dropdown-menu shadow border-0">
                                                        <li><a class="dropdown-item active" href="#" onclick="filterByReason('all', this); return false;">Todos</a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item" href="#" onclick="filterByReason('spam', this); return false;">Spam</a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="filterByReason('fraud', this); return false;">Fraude</a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="filterByReason('inappropriate', this); return false;">Inapropriado</a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="filterByReason('misleading', this); return false;">Enganoso</a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="filterByReason('other', this); return false;">Outro</a></li>
                                                    </ul>
                                                </div>
                                            </th>
                                            <th>
                                                <div class="dropdown">
                                                    <a href="#" class="text-secondary text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">STATUS</a>
                                                    <ul class="dropdown-menu shadow border-0">
                                                        <li><a class="dropdown-item active" href="#" onclick="filterByStatus('all', this); return false;">Todos</a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item" href="#" onclick="filterByStatus('pending', this); return false;">Pendente</a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="filterByStatus('action_taken', this); return false;">Resolvido</a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="filterByStatus('rejected', this); return false;">Rejeitado</a></li>
                                                    </ul>
                                                </div>
                                            </th>

                                            <th class="cursor-pointer" onclick="toggleDateSort(this)">DATA <span id="reportDateSortIndicator" class="ms-1"></span></th>
                                            <th class="text-end pe-4">Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        @forelse($reports as $report)
                                            @php $isComment = (bool)$report->comment_id; @endphp
                                            {{-- NOTA: Removemos o style="display:none" daqui. O controller já mandou os dados certos. --}}
                                            <tr class="report-row" 
                                                data-type="{{ $isComment ? 'comment' : 'event' }}" 
                                                data-status="{{ $report->status }}"
                                                data-reason="{{ $report->reason }}"
                                                data-timestamp="{{ $report->created_at->timestamp }}">
                                                
                                                <td class="ps-4">
                                                    @if($isComment)
                                                        <span class="badge bg-info-subtle text-info border border-info-subtle"><i class="bi bi-chat-left-text me-1"></i>Comentário</span>
                                                    @else
                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><i class="bi bi-calendar-event me-1"></i>Evento</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if($report->event)
                                                        <div class="fw-bold text-dark text-truncate" style="max-width: 200px;" title="{{ $report->event->title }}">{{ $report->event->title }}</div>
                                                        @if($isComment) <div class="small text-muted fst-italic">↳ Comentário...</div> @endif
                                                    @else
                                                        <span class="text-danger small fst-italic"><i class="bi bi-trash me-1"></i>Removido</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ $report->reporter->getProfileImage() }}" class="rounded-circle me-2" width="24" height="24">
                                                        <span class="small text-muted">{{ $report->reporter->name }}</span>
                                                    </div>
                                                </td>

                                                <td><span class="badge rounded-pill border fw-normal text-uppercase bg-light text-dark">{{ $report->reason }}</span></td>

                                                <td class="status-cell">
                                                    @if($report->status == 'pending') <span class="badge bg-warning text-dark">Pendente</span>
                                                    @elseif($report->status == 'action_taken') <span class="badge bg-success">Resolvido</span>
                                                    @else <span class="badge bg-secondary">Rejeitado</span> @endif
                                                </td>

                                                <td class="text-muted small">{{ $report->created_at->format('d/m H:i') }}</td>

                                                <td class="text-end pe-4">
                                                    <button class="btn btn-sm btn-dark shadow-sm verReportBtn"
                                                        data-id="{{ $report->id }}"
                                                        data-event="{{ $report->event->title ?? 'N/A' }}"
                                                        data-eventlink="{{ $report->event ? route('events.show', $report->event->id) : '' }}"
                                                        data-reporter="{{ $report->reporter->name }}"
                                                        data-reason="{{ $report->reason }}" 
                                                        data-status="{{ $report->status }}"
                                                        data-date="{{ $report->created_at->format('d/m/Y H:i') }}"
                                                        data-details="{{ $report->details }}"
                                                        data-comment-id="{{ $report->comment_id }}"
                                                        data-comment-content="{{ $report->comment ? $report->comment->content : ($report->comment_id ? 'Conteúdo não disponível.' : '') }}"
                                                        data-comment-author-id="{{ $report->comment ? $report->comment->user_id : '' }}"
                                                        data-comment-author-name="{{ $report->comment ? $report->comment->user->name : '' }}"
                                                        data-comment-author-blocked="{{ ($report->comment && $report->comment->user && $report->comment->user->is_blocked) ? '1' : '0' }}"
                                                        data-bs-toggle="modal" data-bs-target="#reportModal">
                                                        Analisar
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="7" class="text-center py-5 text-muted">Sem reports para mostrar.</td></tr>
                                        @endforelse
                                        <tr id="noReportsFilteredMsg" style="display: none;"><td colspan="7" class="text-center py-5 text-muted">Filtro sem resultados.</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="mt-4 d-flex justify-content-center">
                            {{-- MANTÉM FILTROS E TAB REPORTS NA PAGINAÇÃO --}}
                            {{ $reports->appends(array_merge(request()->except('reports_page'), ['active_tab' => 'reports']))->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                    {{-- ================= TAB 3: CATEGORIAS ================= --}}
                    <div class="tab-pane fade {{ $activeTab === 'categories' ? 'show active' : '' }}" id="categoriesTab" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="mb-0 text-muted">Lista de Categorias</h5>
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                                <i class="bi bi-plus-lg me-2"></i>Nova Categoria
                            </button>
                        </div>

                        <div class="card shadow-none border">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-secondary text-uppercase small fw-bold">
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Nome</th>
                                        <th>Uso</th>
                                        <th class="text-end pe-4">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($categories as $category)
                                        <tr>
                                            <td class="ps-4 text-muted">#{{ $category->id }}</td>
                                            <td class="fw-bold text-primary">{{ $category->name }}</td>
                                            <td><span class="badge bg-light text-dark border">{{ $category->events()->count() }} eventos</span></td>
                                            <td class="text-end pe-4">
                                                <form action="{{ route('admin.categories.delete', ['category' => $category->id, 'active_tab' => 'categories']) }}" method="POST" class="d-inline"
                                                    onsubmit="return confirm('Tem a certeza?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center py-4 text-muted">Nenhuma categoria encontrada.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $categories->appends(array_merge(request()->except('categories_page'), ['active_tab' => 'categories']))->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                </div> {{-- Fim Tab Content --}}
            </div> {{-- Fim Card Body --}}
        </div>
    </div>

    {{-- MODAL REPORT --}}
    <div class="modal fade" id="reportModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold">Detalhes do Report #<span id="modalReportId"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-7 border-end">
                            <dl class="row mb-0">
                                <dt class="col-sm-4 text-muted">Evento</dt>
                                <dd class="col-sm-8"><a id="modalReportEvent" href="#" target="_blank" class="fw-bold text-decoration-none"></a></dd>
                                <dt class="col-sm-4 text-muted">Autor</dt>
                                <dd class="col-sm-8" id="modalReportReporter"></dd>
                                <dt class="col-sm-4 text-muted">Motivo</dt>
                                <dd class="col-sm-8"><span id="modalReportReason" class="badge bg-light text-dark border"></span></dd>
                                <dt class="col-sm-4 text-muted">Data</dt>
                                <dd class="col-sm-8" id="modalReportDate"></dd>
                            </dl>
                            <div class="mt-3 p-3 bg-light rounded border">
                                <p id="modalReportDetails" class="mb-0 text-dark fst-italic small"></p>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Estado:</label>
                            <div class="input-group mb-4">
                                <select id="modalReportStatusSelect" class="form-select form-select-sm">
                                    <option value="pending">Pendente</option>
                                    <option value="action_taken">Resolvido</option>
                                    <option value="rejected">Rejeitado</option>
                                </select>
                                <button id="updateReportStatusBtn" class="btn btn-sm btn-primary">Salvar</button>
                            </div>
                            <div id="modalCommentSection" class="d-none">
                                <div class="card border-danger mb-3">
                                    <div class="card-header bg-danger text-white small py-1">Comentário Reportado</div>
                                    <div class="card-body bg-light p-2">
                                        <p class="mb-1 small fst-italic" id="modalCommentContent"></p>
                                        <div class="d-flex justify-content-between border-top pt-1 mt-1">
                                            <small class="text-muted" id="modalCommentAuthorName"></small>
                                            <small class="text-muted">ID: <span id="modalCommentAuthorId"></span></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-grid gap-2">
                                    <button id="btnBlockUser" class="btn btn-sm btn-outline-warning text-start"><i class="bi bi-person-slash me-2"></i>Bloquear Autor</button>
                                    <form id="modalDeleteCommentForm" method="POST" action="">
                                        @csrf @method('DELETE')
                                        {{-- IMPORTANTE: Passamos a tab reports para o redirect --}}
                                        <input type="hidden" name="active_tab" value="reports">
                                        <button type="button" class="btn btn-sm btn-outline-danger w-100 text-start" onclick="if(confirm('Apagar comentário?')) this.form.submit();">
                                            <i class="bi bi-trash me-2"></i>Apagar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL CATEGORIA --}}
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Nova Categoria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.categories.store', ['active_tab' => 'categories']) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label class="form-label">Nome</label>
                        <input type="text" class="form-control" name="name" required placeholder="Ex: Tecnologia">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Criar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>const activeTabFromServer = "{{ $activeTab }}";</script>
    <script src="{{ asset('js/admin/reports.js') }}"></script>
@endsection