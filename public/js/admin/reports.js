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

let currentTypeFilter = 'all';
let currentStatusFilter = 'all';
let currentReasonFilter = 'all';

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