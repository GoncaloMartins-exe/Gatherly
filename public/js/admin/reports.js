let currentTypeFilter = 'all';
let currentStatusFilter = 'all';
let currentReasonFilter = 'all';
let currentSortDirection = 'asc';

document.addEventListener('DOMContentLoaded', function () {
    
    // --- Lógica de Tabs ---
    const activeTabId = localStorage.getItem('activeAdminTab');
    if (activeTabId) {
        const triggerEl = document.querySelector('#' + activeTabId);
        if (triggerEl) {
            const tabInstance = new bootstrap.Tab(triggerEl);
            tabInstance.show();
        }
    }

    // Forçar a Tab "Reports" se houver filtros na URL
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('reports_page') || urlParams.has('report_filter_type')) {
        const reportsTabButton = document.getElementById('reports-tab');
        const reportsTabContent = document.getElementById('reportsTab');
        const usersTabButton = document.getElementById('users-tab');
        const usersTabContent = document.getElementById('usersTab');

        if (reportsTabButton && reportsTabContent && usersTabButton && usersTabContent) {
             usersTabButton.classList.remove('active');
             usersTabContent.classList.remove('show', 'active');
             usersTabButton.setAttribute('aria-selected', 'false');

             reportsTabButton.classList.add('active');
             reportsTabContent.classList.add('show', 'active');
             reportsTabButton.setAttribute('aria-selected', 'true');
        }
    }
    
    const tabButtons = document.querySelectorAll('button[data-bs-toggle="tab"]');
    tabButtons.forEach(btn => {
        btn.addEventListener('shown.bs.tab', function (event) {
            localStorage.setItem('activeAdminTab', event.target.id);
        });
    });

    // --- Indicador de Ordenação ---
    const indicator = document.getElementById('reportDateSortIndicator');
    if (indicator) {
        indicator.innerHTML = currentSortDirection === 'asc' 
            ? '<i class="bi bi-caret-down-fill small-icon"></i>'
            : '<i class="bi bi-caret-up-fill small-icon"></i>';
    }
    
    sortReportsByDate(true); 

    // --- Lógica do Modal ---
    const statusSelect = document.getElementById('modalReportStatusSelect');
    const updateBtn = document.getElementById('updateReportStatusBtn');
    const modalEl = document.getElementById('reportModal');
    const blockUserBtn = document.getElementById('btnBlockUser');
    
    const statusTranslations = {
        'pending': 'Pendente',
        'action_taken': 'Ação Tomada',
        'rejected': 'Rejeitado'
    };

    const reasonTranslations = {
        'spam': 'Spam',
        'fraud': 'Fraude',
        'inappropriate': 'Inapropriado',
        'misleading': 'Enganoso',
        'other': 'Outro'
    };

    function updateBlockButtonUI(isBlocked) {
        if (!blockUserBtn) return;
        
        blockUserBtn.dataset.isBlocked = isBlocked;

        if (isBlocked) {
            blockUserBtn.classList.remove('btn-outline-danger');
            blockUserBtn.classList.add('btn-success');
            blockUserBtn.innerHTML = '<i class="bi bi-person-check-fill"></i> <span class="ms-1">Desbloquear</span>';
            blockUserBtn.title = "Desbloquear este utilizador";
        } else {
            blockUserBtn.classList.remove('btn-success');
            blockUserBtn.classList.add('btn-outline-danger');
            blockUserBtn.innerHTML = '<i class="bi bi-person-slash-fill"></i> <span class="ms-1">Bloquear</span>';
            blockUserBtn.title = "Bloquear este utilizador";
        }
    }

    if (modalEl) {
        const bsModal = new bootstrap.Modal(modalEl);

        document.querySelectorAll('.verReportBtn').forEach(btn => {
            btn.addEventListener('click', function () {
                const reportId = this.dataset.id;

                document.getElementById('modalReportId').textContent = reportId;

                const modalEvent = document.getElementById('modalReportEvent');
                modalEvent.textContent = this.dataset.event;
                modalEvent.href = this.dataset.eventlink || "#";
                modalEvent.classList.toggle('text-muted', !this.dataset.eventlink);

                document.getElementById('modalReportReporter').textContent = this.dataset.reporter;

                const reason = this.dataset.reason.toLowerCase();
                const modalReason = document.getElementById('modalReportReason');
                
                modalReason.textContent = reasonTranslations[reason] || (reason.charAt(0).toUpperCase() + reason.slice(1));
                
                modalReason.className = "badge " + ({
                    fraud: "bg-warning text-dark",
                    spam: "bg-info text-dark",
                    inappropriate: "bg-danger text-white",
                    misleading: "bg-secondary text-white",
                    other: "bg-primary text-white"
                }[reason] || "bg-light text-dark");

                document.getElementById('modalReportDetails').textContent = this.dataset.details || '—';

                statusSelect.value = this.dataset.status.toLowerCase();
                updateBtn.dataset.reportId = reportId;

                document.getElementById('modalReportDate').textContent = this.dataset.date || '—';

                const commentId = this.getAttribute('data-comment-id');
                const commentContent = this.getAttribute('data-comment-content'); 

                const commentAuthorId = this.getAttribute('data-comment-author-id');
                const commentAuthorName = this.getAttribute('data-comment-author-name');
                const isBlocked = this.getAttribute('data-comment-author-blocked') === '1';
                
                const commentSection = document.getElementById('modalCommentSection');
                const commentContentDiv = document.getElementById('modalCommentContent');
                const deleteForm = document.getElementById('modalDeleteCommentForm');

                const authorNameSpan = document.getElementById('modalCommentAuthorName');
                const authorIdSpan = document.getElementById('modalCommentAuthorId');

                if (commentId) {
                    if(commentSection) commentSection.classList.remove('d-none');
                    if(commentContentDiv) commentContentDiv.textContent = commentContent;
                    
                    if(authorNameSpan) authorNameSpan.textContent = commentAuthorName || 'Desconhecido';
                    if(authorIdSpan) authorIdSpan.textContent = commentAuthorId || '-';
                    
                    if(blockUserBtn) {
                        blockUserBtn.dataset.userId = commentAuthorId;
                        blockUserBtn.disabled = false;
                        updateBlockButtonUI(isBlocked);
                    }
                    
                    if(deleteForm) {
                        deleteForm.classList.remove('d-none');
                        deleteForm.action = '/admin/comments/' + commentId; 
                    }
                } else {
                    if(commentSection) commentSection.classList.add('d-none');
                    if(commentContentDiv) commentContentDiv.textContent = '';
                    if(deleteForm) deleteForm.classList.add('d-none');
                }

                bsModal.show();
            });
        });

        // Lógica de Atualizar Status (AJAX)
        updateBtn.addEventListener('click', function () {
            const reportId = this.dataset.reportId;
            const newStatus = statusSelect.value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(`/admin/reports/${reportId}/status`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: newStatus })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const row = document.querySelector(`.verReportBtn[data-id="${reportId}"]`).closest('tr');
                    
                    const displayStatus = statusTranslations[newStatus] || newStatus;
                    
                    const typeColumnIsVisible = row.querySelector('.report-type-col') && row.querySelector('.report-type-col').style.display !== 'none';
                    const statusColumnIndex = typeColumnIsVisible ? 5 : 4;

                    if(row.children[statusColumnIndex]) {
                        row.children[statusColumnIndex].textContent = displayStatus;
                    }
                    
                    row.setAttribute('data-status', newStatus); 

                    const btn = row.querySelector('.verReportBtn');
                    btn.dataset.status = newStatus;

                    applyFilters(); 

                    bsModal.hide();
                } else {
                    alert(data.message || 'Erro ao atualizar status.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Erro na requisição. Verifica o console para detalhes.');
            });
        });

        if (blockUserBtn) {
            blockUserBtn.addEventListener('click', function(e) {
                e.preventDefault();

                const userId = this.dataset.userId;
                const currentlyBlocked = this.dataset.isBlocked === 'true'; 
                const actionText = currentlyBlocked ? "desbloquear" : "bloquear";

                if (!userId) { alert('Erro: ID não encontrado.'); return; }

                if (!confirm(`Tem a certeza que deseja ${actionText} este utilizador?`)) {
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                fetch(`/admin/users/${userId}/block`, { 
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(res => {
                    if (!res.ok) throw new Error(`Erro HTTP: ${res.status}`);
                    return res.json();
                })
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        
                        updateBlockButtonUI(!currentlyBlocked);
                        
                        document.querySelectorAll(`.verReportBtn[data-comment-author-id="${userId}"]`).forEach(btn => {
                            btn.setAttribute('data-comment-author-blocked', currentlyBlocked ? '0' : '1');
                        });

                        const userListBtn = document.querySelector(`.user-list-block-btn[data-user-id="${userId}"]`);
                        
                        if (userListBtn) {
                            const isNowBlocked = !currentlyBlocked;

                            if (isNowBlocked) {
                                userListBtn.classList.remove('btn-warning');
                                userListBtn.classList.add('btn-success');
                                userListBtn.textContent = 'Desbloquear';
                            } else {
                                userListBtn.classList.remove('btn-success');
                                userListBtn.classList.add('btn-warning');
                                userListBtn.textContent = 'Bloquear';
                            }
                        }

                    } else {
                        alert(data.message || 'Erro ao alterar estado do utilizador.');
                    }
                })
                .catch(err => {
                    console.error('Erro no Fetch:', err);
                    alert('Erro na requisição.');
                });
            });
        }
    }
});

function applyFilters() {
    const rows = document.querySelectorAll('.report-row');

    rows.forEach(row => {
        const rowType = row.getAttribute('data-type');
        const rowStatus = row.getAttribute('data-status');
        const rowReason = row.getAttribute('data-reason');

        const activeTypeFilter = new URLSearchParams(window.location.search).get('report_filter_type') || 'all';

        const typeMatch = (activeTypeFilter === 'all') || (rowType === activeTypeFilter);
        const statusMatch = (currentStatusFilter === 'all') || (rowStatus === currentStatusFilter);
        const reasonMatch = (currentReasonFilter === 'all') || (rowReason === currentReasonFilter);

        if (typeMatch && statusMatch && reasonMatch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

window.filterReports = function(type, button) {
    document.querySelectorAll('#reportsTab .filter-btn').forEach(btn => {
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-outline-primary');
    });
    button.classList.remove('btn-outline-primary');
    button.classList.add('btn-primary');
    
    const typeColumns = document.querySelectorAll('.report-type-col');
    const showTypeColumn = type === 'all';
    
    typeColumns.forEach(col => {
        col.style.display = showTypeColumn ? 'table-cell' : 'none';
    });

    const url = new URL(window.location.href);
    
    if (type !== 'all') {
        url.searchParams.set('report_filter_type', type);
    } else {
        url.searchParams.delete('report_filter_type');
    }
    
    url.searchParams.delete('reports_page');

    window.location.href = url.toString();
};

window.filterByStatus = function(status, item) {    
    currentStatusFilter = status;
    
    const button = item.closest('.dropdown').querySelector('.dropdown-toggle');
    const displayStatus = (status === 'all') ? 'Status' : item.innerText.trim();
    button.childNodes[0].textContent = displayStatus + ' ';
    applyFilters();
};

window.filterByReason = function(reason, item) {
    currentReasonFilter = reason;
    
    const button = item.closest('.dropdown').querySelector('.dropdown-toggle');
    const displayReason = (reason === 'all') ? 'Motivo' : item.innerText.trim();
    button.childNodes[0].textContent = displayReason + ' ';
    applyFilters();
};

window.toggleDateSort = function(element) {
    currentSortDirection = currentSortDirection === 'desc' ? 'asc' : 'desc';

    const indicator = document.getElementById('reportDateSortIndicator');
    if (currentSortDirection === 'desc') {
        indicator.innerHTML = '<i class="bi bi-caret-up-fill small-icon"></i>'; 
    } else {
        indicator.innerHTML = '<i class="bi bi-caret-down-fill small-icon"></i>';
    }

    sortReportsByDate();
};

function sortReportsByDate(initialSort = false) {
    const tableBody = document.querySelector('#reportsTab .table tbody');
    if (!tableBody) return;

    const rows = Array.from(tableBody.querySelectorAll('.report-row'));

    rows.sort((a, b) => {
        const dateA = a.dataset.timestamp ? parseInt(a.dataset.timestamp) : 0;
        const dateB = b.dataset.timestamp ? parseInt(b.dataset.timestamp) : 0;

        const idA = parseInt(a.querySelector('.verReportBtn').dataset.id || 0);
        const idB = parseInt(b.querySelector('.verReportBtn').dataset.id || 0);
        
        let comparison = 0;

        if (dateA > dateB) { comparison = 1; } 
        else if (dateA < dateB) { comparison = -1; }
        
        if (comparison === 0) {
            if (idA > idB) { comparison = 1; } 
            else if (idA < idB) { comparison = -1; }
        }
        
        return currentSortDirection === 'asc' ? comparison : comparison * -1;
    });

    rows.forEach(row => tableBody.appendChild(row));
    
    applyFilters();
}