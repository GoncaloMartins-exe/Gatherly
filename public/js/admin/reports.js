let currentStatusFilter = 'all';
let currentReasonFilter = 'all';
let currentSortDirection = 'desc';

document.addEventListener('DOMContentLoaded', function () {
    
    // --- 1. GESTÃO DE TABS (PRIORIDADE AO SERVIDOR) ---
    let tabToActivate = activeTabFromServer; 
    
    // Só verifica localStorage se o servidor disse 'users' (default) e não há queries
    // Isto impede que o localStorage sobreponha uma ação explicita do backend
    const urlParams = new URLSearchParams(window.location.search);
    const hasParams = urlParams.has('active_tab') || urlParams.has('reports_page') || urlParams.has('users_page') || urlParams.has('categories_page');
    
    if (!hasParams) {
        const storedTab = localStorage.getItem('activeAdminTab');
        if (storedTab) tabToActivate = storedTab.replace('-tab', '');
    }

    const triggerEl = document.querySelector(`#${tabToActivate}-tab`);
    if (triggerEl) {
        const tabInstance = new bootstrap.Tab(triggerEl);
        tabInstance.show();
    }

    // Listener para guardar no localStorage (apenas para conforto visual sem reload)
    document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(btn => {
        btn.addEventListener('shown.bs.tab', (e) => localStorage.setItem('activeAdminTab', e.target.id));
    });

    // --- 2. RESTO DA INICIALIZAÇÃO ---
    updateSortIndicator();
    sortReportsByDate(false);
    setupModalListeners();
});

// --- FILTROS ---

// SERVER-SIDE: Filtro por TIPO (Recarrega a página)
window.filterReports = function(type, button) {
    button.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    const url = new URL(window.location.href);
    
    if (type !== 'all') url.searchParams.set('report_filter_type', type);
    else url.searchParams.delete('report_filter_type');
    
    url.searchParams.delete('reports_page'); // Reset paginação
    url.searchParams.set('active_tab', 'reports'); // FORÇA A TAB REPORTS
    
    window.location.href = url.toString();
};

// CLIENT-SIDE: Filtro por STATUS e MOTIVO
window.filterByStatus = function(status, item) {    
    currentStatusFilter = status;
    updateDropdownLabel(item, 'STATUS');
    applyClientFilters();
};

window.filterByReason = function(reason, item) {
    currentReasonFilter = reason;
    updateDropdownLabel(item, 'MOTIVO');
    applyClientFilters();
};

function updateDropdownLabel(item, defaultText) {
    const btn = item.closest('.dropdown').querySelector('.dropdown-toggle');
    const text = item.innerText.trim();
    btn.innerText = (text === 'Todos') ? defaultText : text;
}

function applyClientFilters() {
    const rows = document.querySelectorAll('.report-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const sMatch = (currentStatusFilter === 'all') || (row.dataset.status === currentStatusFilter);
        const rMatch = (currentReasonFilter === 'all') || (row.dataset.reason === currentReasonFilter);
        
        if (sMatch && rMatch) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const noMsg = document.getElementById('noReportsFilteredMsg');
    if (noMsg) noMsg.style.display = (visibleCount === 0 && rows.length > 0) ? '' : 'none';
}

// --- ORDENAÇÃO ---

window.toggleDateSort = function() {
    currentSortDirection = currentSortDirection === 'desc' ? 'asc' : 'desc';
    updateSortIndicator();
    sortReportsByDate(true);
};

function updateSortIndicator() {
    const el = document.getElementById('reportDateSortIndicator');
    if(el) el.innerHTML = currentSortDirection === 'asc' ? '<i class="bi bi-arrow-up"></i>' : '<i class="bi bi-arrow-down"></i>';
}

function sortReportsByDate(doSort) {
    const tbody = document.querySelector('#reportsTable tbody');
    if (!tbody) return;

    const rows = Array.from(tbody.querySelectorAll('.report-row'));
    if (rows.length === 0) return;

    rows.sort((a, b) => {
        const tA = parseInt(a.dataset.timestamp || 0);
        const tB = parseInt(b.dataset.timestamp || 0);
        return currentSortDirection === 'asc' ? tA - tB : tB - tA;
    });

    rows.forEach(row => tbody.insertBefore(row, tbody.firstChild));
}

// --- MODAL ---

function setupModalListeners() {
    const modalEl = document.getElementById('reportModal');
    if (!modalEl) return;

    const bsModal = new bootstrap.Modal(modalEl);
    const statusSelect = document.getElementById('modalReportStatusSelect');
    const updateBtn = document.getElementById('updateReportStatusBtn');
    const blockUserBtn = document.getElementById('btnBlockUser');

    // Botões "Analisar"
    document.querySelectorAll('.verReportBtn').forEach(btn => {
        btn.addEventListener('click', function () {
            const d = this.dataset;

            document.getElementById('modalReportId').textContent = d.id;
            const link = document.getElementById('modalReportEvent');
            link.textContent = d.event;
            link.href = d.eventlink || '#';
            
            document.getElementById('modalReportReporter').textContent = d.reporter;
            document.getElementById('modalReportDate').textContent = d.date;
            document.getElementById('modalReportReason').textContent = d.reason.toUpperCase();
            document.getElementById('modalReportDetails').textContent = d.details || 'Sem detalhes.';

            statusSelect.value = d.status;
            updateBtn.dataset.reportId = d.id;

            const section = document.getElementById('modalCommentSection');
            if (d.commentId) {
                section.classList.remove('d-none');
                document.getElementById('modalCommentContent').textContent = d.commentContent;
                document.getElementById('modalCommentAuthorName').textContent = d.commentAuthorName;
                document.getElementById('modalCommentAuthorId').textContent = d.commentAuthorId;
                
                document.getElementById('modalDeleteCommentForm').action = `/admin/comments/${d.commentId}`;
                configureBlockButton(blockUserBtn, d.commentAuthorBlocked === '1', d.commentAuthorId);
            } else {
                section.classList.add('d-none');
            }

            bsModal.show();
        });
    });

    // Salvar Status
    updateBtn.addEventListener('click', function() {
        const id = this.dataset.reportId;
        const status = statusSelect.value;
        const btn = this;
        
        btn.disabled = true;
        btn.innerHTML = '...';

        fetch(`/admin/reports/${id}/status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status: status })
        })
        .then(r => r.json())
        .then(data => {
            if(data.success) {
                const rowBtn = document.querySelector(`.verReportBtn[data-id="${id}"]`);
                if(rowBtn) {
                    rowBtn.dataset.status = status;
                    rowBtn.closest('tr').dataset.status = status;
                    const badge = rowBtn.closest('tr').querySelector('.status-cell span');
                    badge.className = `badge ${getStatusClass(status)}`;
                    badge.textContent = getStatusText(status);
                    applyClientFilters();
                }
                bsModal.hide();
            } else {
                alert('Erro ao atualizar.');
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = 'Guardar';
        });
    });

    // Bloquear User
    if(blockUserBtn) {
        blockUserBtn.addEventListener('click', function() {
            const id = this.dataset.userId;
            const isBlocked = this.dataset.isBlocked === 'true';
            if(!confirm(isBlocked ? 'Desbloquear utilizador?' : 'Bloquear utilizador?')) return;

            fetch(`/admin/users/${id}/block`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    configureBlockButton(this, !isBlocked, id);
                    document.querySelectorAll(`.verReportBtn[data-comment-author-id="${id}"]`).forEach(btn => {
                        btn.dataset.commentAuthorBlocked = (!isBlocked) ? '1' : '0';
                    });
                    alert(data.message);
                }
            });
        });
    }
}

function configureBlockButton(btn, isBlocked, userId) {
    btn.dataset.userId = userId;
    btn.dataset.isBlocked = isBlocked;
    if (isBlocked) {
        btn.className = 'btn btn-sm btn-success text-start';
        btn.innerHTML = '<i class="bi bi-unlock me-2"></i>Desbloquear Autor';
    } else {
        btn.className = 'btn btn-sm btn-outline-warning text-start';
        btn.innerHTML = '<i class="bi bi-person-slash me-2"></i>Bloquear Autor';
    }
}

function getStatusClass(s) {
    if(s === 'pending') return 'bg-warning text-dark';
    if(s === 'action_taken') return 'bg-success';
    return 'bg-secondary';
}
function getStatusText(s) {
    if(s === 'pending') return 'Pendente';
    if(s === 'action_taken') return 'Resolvido';
    return 'Rejeitado';
}