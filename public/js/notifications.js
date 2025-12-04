document.addEventListener('DOMContentLoaded', function () {
    
    // Helper para obter o CSRF Token
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

    function sendMarkReadRequest(url) {
        return fetch(url, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });
    }

    // Função auxiliar para atualizar o badge
    function decrementBadge(badgeId) {
        const badge = document.getElementById(badgeId);
        if (badge && !badge.classList.contains('d-none')) {
            let currentCount = parseInt(badge.innerText);
            let newCount = currentCount - 1;

            if (newCount <= 0) {
                // Se chegar a zero, escondemos o badge
                badge.classList.add('d-none');
                badge.innerText = '0';
            } else {
                // Caso contrário, apenas atualizamos o número
                badge.innerText = newCount;
            }
        }
    }

    // ---------------------------------------------------------
    // 1. Lógica para Botões Individuais (Event Delegation)
    // ---------------------------------------------------------
    document.body.addEventListener('click', function(e) {
        const btn = e.target.closest('.mark-read-single');

        if (btn) {
            e.preventDefault(); 
            e.stopPropagation(); 

            const notificationId = btn.getAttribute('data-id');
            const notificationRow = document.getElementById(`notification-${notificationId}`);

            // Pequeno feedback visual no botão enquanto carrega
            btn.style.opacity = '0.5';
            btn.style.pointerEvents = 'none';

            sendMarkReadRequest(`/notifications/${notificationId}/read`)
                .then(response => {
                    if (response.ok) return response.json();
                    throw new Error('Erro na rede.');
                })
                .then(data => {
                    if (data.success) {
                        // 1. Atualizar visual da linha
                        if (notificationRow) {
                            notificationRow.classList.remove('unread');
                            notificationRow.classList.add('read'); // Opcional, se tiveres estilos para lidas
                        }
                        
                        // 2. Descobrir qual badge atualizar
                        // Verificamos se o botão está dentro da lista de Participante ou Owner
                        if (btn.closest('#attendee-list')) {
                            decrementBadge('attendee-badge');
                        } else if (btn.closest('#owner-list')) {
                            decrementBadge('owner-badge');
                        }

                        // 3. Remover o botão de ação
                        btn.remove(); 
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    btn.style.opacity = '1';
                    btn.style.pointerEvents = 'auto';
                });
        }
    });

    // ---------------------------------------------------------
    // 2. Lógica para Marcar Todas
    // ---------------------------------------------------------
    const markAllBtn = document.getElementById('mark-all-btn');

    if (markAllBtn) {
        markAllBtn.addEventListener('click', function () {
            
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> A processar...';
            this.disabled = true;

            sendMarkReadRequest('/notifications/read-all')
                .then(response => {
                    if (response.ok) return response.json();
                    throw new Error('Erro ao marcar todas.');
                })
                .then(data => {
                    if (data.success) {
                        // 1. Remover estilo 'unread' de todas as notificações
                        document.querySelectorAll('.notification-item.unread').forEach(item => {
                            item.classList.remove('unread');
                        });

                        // 2. Remover todos os botões individuais
                        document.querySelectorAll('.mark-read-single').forEach(btn => btn.remove());

                        // 3. Esconder ambos os badges imediatamente
                        const attendeeBadge = document.getElementById('attendee-badge');
                        const ownerBadge = document.getElementById('owner-badge');
                        
                        if (attendeeBadge) attendeeBadge.classList.add('d-none');
                        if (ownerBadge) ownerBadge.classList.add('d-none');

                        // 4. Feedback final no botão principal e remover
                        this.innerHTML = '<i class="bi bi-check2-all"></i> Feito!';
                        setTimeout(() => this.remove(), 1000);
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    this.innerHTML = originalText;
                    this.disabled = false;
                });
        });
    }
});