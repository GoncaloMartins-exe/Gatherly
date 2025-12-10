document.addEventListener('DOMContentLoaded', function () {
    
    // 1. Configuração do Pusher
    const userIdMeta = document.querySelector('meta[name="user-id"]');
    if (!userIdMeta) return;

    const userId = userIdMeta.content;
    console.log('🔌 Listener ativo para User:', userId);

    // 2. Estilos das Animações (Mantive as que gostaste)
    const style = document.createElement('style');
    style.innerHTML = `
        @keyframes slideInRight {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes fadeOutUp {
            from { transform: translateY(0); opacity: 1; }
            to { transform: translateY(-20px); opacity: 0; }
        }
        .toast-enter { animation: slideInRight 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
        .toast-exit { animation: fadeOutUp 0.5s forwards; }
    `;
    document.head.appendChild(style);

    // 3. Ouvinte do Evento
    window.Echo.private(`App.Models.User.${userId}`)
        .listen('.notification.received', (e) => {
            console.log('🔔 Nova notificação:', e);
            updateBadgeCount();
            showNativeNotification(e.message);
        });
});

function updateBadgeCount() {
    const badge = document.getElementById('notification-badge-count');
    const badgeContainer = document.getElementById('notification-badge-container');

    if (badge) {
        let count = parseInt(badge.innerText);
        if (isNaN(count)) count = 0;
        badge.innerText = count + 1;
        
        if(badgeContainer) badgeContainer.style.display = 'inline-block';
        
        // Efeito visual no badge
        badge.classList.add('bg-danger');
    }
}

function showNativeNotification(message) {
    // 1. Criar contentor fixo se não existir
    let container = document.getElementById('gatherly-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'gatherly-toast-container';
        container.className = "toast-container position-fixed top-0 end-0 p-3";
        container.style.marginTop = "70px"; // Afasta da Navbar para não ficar em cima
        container.style.zIndex = "1060"; // Acima de tudo
        document.body.appendChild(container);
    }

    // 2. Criar o Toast com HTML
    const toast = document.createElement('div');
    
    toast.className = "toast show toast-enter border-0 shadow-lg rounded-4 overflow-hidden bg-white";
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    toast.style.minWidth = "320px";
    toast.style.cursor = "pointer";

    // Estrutura intern
    toast.innerHTML = `
        <div class="d-flex p-3 align-items-start">
            
            <div class="flex-shrink-0">
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" 
                     style="width: 40px; height: 40px;">
                    <i class="bi bi-bell-fill text-primary fs-5"></i>
                </div>
            </div>

            <div class="flex-grow-1 ms-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <strong class="text-dark">Nova Notificação</strong>
                    <small class="text-muted">Agora mesmo</small>
                </div>
                <p class="mb-0 text-secondary small" style="line-height: 1.4;">
                    ${message}
                </p>
            </div>

            <button type="button" class="btn-close ms-2" aria-label="Close"></button>
        </div>
        
        <div class="progress" style="height: 3px;">
            <div class="progress-bar bg-primary" role="progressbar" style="width: 100%; transition: width 10s linear;"></div>
        </div>
    `;

    // 3. Eventos
    
    // Clique no corpo
    toast.addEventListener('click', (e) => {
        if (!e.target.classList.contains('btn-close')) {
            window.location.href = '/notifications';
        }
    });

    const closeBtn = toast.querySelector('.btn-close');
    closeBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        removeToast(toast);
    });

    // 4. Adicionar à página
    container.appendChild(toast);

    // 5. Iniciar barra de progresso
    requestAnimationFrame(() => {
        const bar = toast.querySelector('.progress-bar');
        if(bar) bar.style.width = '0%';
    });

    // 6. Remover automático após 10 segundos
    setTimeout(() => {
        removeToast(toast);
    }, 10000);
}

function removeToast(toast) {
    toast.classList.remove('toast-enter');
    toast.classList.add('toast-exit');
    
    toast.addEventListener('animationend', () => {
        toast.remove();
    });
}