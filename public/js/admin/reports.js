let currentTypeFilter = 'all';
let currentStatusFilter = 'all';
let currentReasonFilter = 'all';
let currentSortDirection = 'asc';

document.addEventListener('DOMContentLoaded', function () {
    
    const activeTabId = localStorage.getItem('activeAdminTab');
    if (activeTabId) {
        const triggerEl = document.querySelector('#' + activeTabId);
        if (triggerEl) {
            const tabInstance = new bootstrap.Tab(triggerEl);
            tabInstance.show();
        }
    }

    const tabButtons = document.querySelectorAll('button[data-bs-toggle="tab"]');
    tabButtons.forEach(btn => {
        btn.addEventListener('shown.bs.tab', function (event) {
            localStorage.setItem('activeAdminTab', event.target.id);
        });
    });

    const indicator = document.getElementById('reportDateSortIndicator');
    if (indicator) {
        indicator.innerHTML = currentSortDirection === 'asc' 
            ? '<i class="bi bi-caret-down-fill small-icon"></i>'
            : '<i class="bi bi-caret-up-fill small-icon"></i>';
    }
    
    sortReportsByDate(true); 

    const statusSelect = document.getElementById('modalReportStatusSelect');
    const updateBtn = document.getElementById('updateReportStatusBtn');
    const modalEl = document.getElementById('reportModal');
    
    const statusTranslations = {
        'pending': 'Pendente',
        'action_taken': 'Ação Tomada',
        'rejected': 'Rejeitado'
    };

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
                modalReason.textContent = reason.charAt(0).toUpperCase() + reason.slice(1);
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

                bsModal.show();
            });
        });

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

                    row.children[4].textContent = displayStatus;
                    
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
    }
});

function applyFilters() {
    const rows = document.querySelectorAll('.report-row');

    rows.forEach(row => {
        const rowType = row.getAttribute('data-type');
        const rowStatus = row.getAttribute('data-status');
        const rowReason = row.getAttribute('data-reason');

        const typeMatch = (currentTypeFilter === 'all') || (rowType === currentTypeFilter);
        const statusMatch = (currentStatusFilter === 'all') || (rowStatus === currentStatusFilter);
        const reasonMatch = (currentReasonFilter === 'all') || (rowReason === currentReasonFilter);

        if (typeMatch && statusMatch && reasonMatch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

window.filterReports = function(type, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('btn-outline-primary');
    });
    btn.classList.remove('btn-outline-primary');
    btn.classList.add('btn-primary');

    currentTypeFilter = type;
    applyFilters();
};

window.filterByStatus = function(status, item) {    
    currentStatusFilter = status;
    
    const button = item.closest('.dropdown').querySelector('.dropdown-toggle');
    const displayStatus = (status === 'all') ? 'Status' : item.innerText.trim();
    button.innerHTML = displayStatus + ' <i class="bi ms-1"></i>';

    applyFilters();
};

window.filterByReason = function(reason, item) {
    currentReasonFilter = reason;
    
    const button = item.closest('.dropdown').querySelector('.dropdown-toggle');
    const displayReason = (reason === 'all') ? 'Motivo' : item.innerText.trim();
    button.innerHTML = displayReason + ' <i class="bi ms-1"></i>';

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
        const dateA = a.dataset.timestamp 
            ? parseInt(a.dataset.timestamp) 
            : new Date(a.children[5].textContent.split('/').reverse().join('/')).getTime();
        
        const dateB = b.dataset.timestamp 
            ? parseInt(b.dataset.timestamp) 
            : new Date(b.children[5].textContent.split('/').reverse().join('/')).getTime();

        const idA = parseInt(a.querySelector('.verReportBtn').dataset.id || a.children[0].textContent.trim());
        const idB = parseInt(b.querySelector('.verReportBtn').dataset.id || b.children[0].textContent.trim());
        
        let comparison = 0;

        if (dateA > dateB) {
            comparison = 1;
        } else if (dateA < dateB) {
            comparison = -1;
        }
        
        if (comparison === 0) {
            if (idA > idB) {
                comparison = 1;
            } else if (idA < idB) {
                comparison = -1;
            }
        }
        
        return currentSortDirection === 'asc' ? comparison : comparison * -1;
    });

    rows.forEach(row => tableBody.appendChild(row));
    
    applyFilters();
}