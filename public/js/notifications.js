document.addEventListener('DOMContentLoaded', function () {
    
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

    // --- FUNÇÃO DE ATUALIZAÇÃO BADGES  ---
    function updateBadges(tabBadgeId) {
        // 1. Atualizar o Badge da Aba 
        const tabBadge = document.getElementById(tabBadgeId);
        if (tabBadge && !tabBadge.classList.contains('d-none')) {
            let count = parseInt(tabBadge.innerText) - 1;
            if (count <= 0) {
                tabBadge.classList.add('d-none');
                tabBadge.innerText = '0';
            } else {
                tabBadge.innerText = count;
            }
        }

        // 2. Atualizar o Badge da Navbar 
        const navbarBadge = document.getElementById('navbar-badge');
        if (navbarBadge) {
            let navCount = parseInt(navbarBadge.innerText) - 1;
            if (navCount <= 0) {
                navbarBadge.remove();
            } else {
                navbarBadge.innerText = navCount;
            }
        }
    }

    // --- LÓGICA INDIVIDUAL ---
    document.body.addEventListener('click', function(e) {
        const btn = e.target.closest('.mark-read-single');
        if (btn) {
            e.preventDefault(); e.stopPropagation();
            const notificationId = btn.getAttribute('data-id');
            const notificationRow = document.getElementById(`notification-${notificationId}`);

            btn.style.opacity = '0.5'; 
            btn.style.pointerEvents = 'none';

            sendMarkReadRequest(`/notifications/${notificationId}/read`)
                .then(response => {
                    if (response.ok) return response.json();
                    throw new Error('Erro na rede.');
                })
                .then(data => {
                    if (data.success) {
                        if (notificationRow) {
                            notificationRow.classList.remove('unread');
                            notificationRow.classList.add('read');
                        }
                        
                        // Determinar qual aba atualizar
                        if (btn.closest('#attendee-list')) {
                            updateBadges('attendee-badge');
                        } else if (btn.closest('#owner-list')) {
                            updateBadges('owner-badge');   
                        }

                        btn.remove(); 
                    }
                })
                .catch(error => {
                    console.error(error);
                    btn.style.opacity = '1';
                    btn.style.pointerEvents = 'auto';
                });
        }
    });

    // --- LÓGICA MARCAR TODAS ---
    const markAllBtn = document.getElementById('mark-all-btn');
    if (markAllBtn) {
        markAllBtn.addEventListener('click', function () {
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> A processar...';
            this.disabled = true;

            sendMarkReadRequest('/notifications/read-all')
                .then(response => { if (response.ok) return response.json(); throw new Error('Erro'); })
                .then(data => {
                    if (data.success) {
                        document.querySelectorAll('.notification-item.unread').forEach(i => i.classList.remove('unread'));
                        document.querySelectorAll('.mark-read-single').forEach(b => b.remove());

                        // Esconder os badges
                        const attendeeBadge = document.getElementById('attendee-badge');
                        const ownerBadge = document.getElementById('owner-badge');
                        const navbarBadge = document.getElementById('navbar-badge');

                        if (attendeeBadge) attendeeBadge.classList.add('d-none');
                        if (ownerBadge) ownerBadge.classList.add('d-none');
                        if (navbarBadge) navbarBadge.remove(); 

                        this.innerHTML = '<i class="bi bi-check2-all"></i> Feito!';
                        setTimeout(() => this.remove(), 1000);
                    }
                })
                .catch(error => {
                    console.error(error);
                    this.innerHTML = originalText;
                    this.disabled = false;
                });
        });
    }
});