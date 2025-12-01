document.addEventListener('DOMContentLoaded', function () {
    const statusSelect = document.getElementById('modalReportStatusSelect');
    const updateBtn = document.getElementById('updateReportStatusBtn');
    const modalEl = document.getElementById('reportModal');

    // Verifica se o modal existe para evitar erros noutras páginas
    if (!modalEl) return;

    // 1. Usar getOrCreateInstance para controlar o modal JÁ EXISTENTE
    const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);

    // 2. Abrir Modal e Preencher Dados
    document.querySelectorAll('.verReportBtn').forEach(btn => {
        btn.addEventListener('click', function () {
            const reportId = this.dataset.id;

            // Preencher Campos de Texto
            document.getElementById('modalReportId').textContent = reportId;
            document.getElementById('modalReportReporter').textContent = this.dataset.reporter;
            document.getElementById('modalReportDetails').textContent = this.dataset.details || '—';
            document.getElementById('modalReportDate').textContent = this.dataset.date || '—';

            // Link do Evento
            const modalEvent = document.getElementById('modalReportEvent');
            modalEvent.textContent = this.dataset.event;
            if (this.dataset.eventlink) {
                modalEvent.href = this.dataset.eventlink;
                modalEvent.classList.remove('text-muted', 'text-decoration-none');
                modalEvent.classList.add('text-primary', 'text-decoration-underline');
            } else {
                modalEvent.removeAttribute('href');
                modalEvent.classList.add('text-muted', 'text-decoration-none');
                modalEvent.classList.remove('text-primary', 'text-decoration-underline');
            }

            // Badge do Motivo (Cores)
            const reason = this.dataset.reason.toLowerCase();
            const modalReason = document.getElementById('modalReportReason');
            modalReason.textContent = reason.charAt(0).toUpperCase() + reason.slice(1);
            
            const colors = {
                fraud: "bg-warning text-dark",
                spam: "bg-info text-dark",
                inappropriate: "bg-danger text-white",
                misleading: "bg-secondary text-white",
                other: "bg-primary text-white"
            };
            modalReason.className = "badge " + (colors[reason] || "bg-light text-dark");

            // Configurar Status Atual
            statusSelect.value = this.dataset.status.toLowerCase();
            updateBtn.dataset.reportId = reportId;

            bsModal.show();
        });
    });

    // 3. Atualizar Status via AJAX
    updateBtn.addEventListener('click', function () {
        const reportId = this.dataset.reportId;
        const newStatus = statusSelect.value;
        const originalText = updateBtn.innerText;

        // Feedback visual de carregamento
        updateBtn.disabled = true;
        
        fetch(`/admin/reports/${reportId}/status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status: newStatus })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Atualizar a linha da tabela sem recarregar
                const row = document.querySelector(`.verReportBtn[data-id="${reportId}"]`).closest('tr');
                
                const displayStatus = newStatus === 'action_taken' 
                    ? 'Action Taken' 
                    : newStatus.charAt(0).toUpperCase() + newStatus.slice(1);

                // Atualiza a coluna do status (índice 4)
                if(row.children[4]) row.children[4].textContent = displayStatus;

                // Atualiza o dataset do botão para a próxima vez que abrir
                const btn = row.querySelector('.verReportBtn');
                btn.dataset.status = newStatus;

                // 4. Fechar Modal e Limpar Fundo
                bsModal.hide();
                
                // Segurança extra: remover fundo se ficar preso
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) {
                    backdrop.remove();
                }
                document.body.classList.remove('modal-open');
                document.body.style = '';

            } else {
                alert(data.message || 'Erro ao atualizar status.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Erro na requisição.');
        })
        .finally(() => {
            updateBtn.disabled = false;
            updateBtn.innerText = originalText;
        });
    });
});