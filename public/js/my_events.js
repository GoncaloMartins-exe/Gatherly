// 1. Lógica para gerir pedidos (AJAX)
document.addEventListener('submit', function(e) {
    const form = e.target.closest('.manage-request-form');
    if (!form) return;

    e.preventDefault();

    const url = form.action;
    const methodInput = form.querySelector('input[name="_method"]');
    const method = methodInput ? methodInput.value : 'POST';
    const token = form.querySelector('input[name="_token"]').value;
    
    const listItem = form.closest('li.list-group-item'); 
    const cardHub = form.closest('.pending-hub-card');   
    
    if(!cardHub) return;

    const countSpan = cardHub.querySelector('.pending-count-display');

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ _method: method })
    })
    .then(response => {
        if (response.ok) return response.json();
        throw new Error('Erro na requisição');
    })
    .then(data => {
        if (listItem) {
            listItem.style.transition = 'all 0.3s ease';
            listItem.style.opacity = '0';
            setTimeout(() => listItem.remove(), 300);
        }

        if (countSpan) {
            let currentCount = parseInt(countSpan.innerText);
            if (currentCount > 0) {
                currentCount--;
                countSpan.innerText = currentCount;
            }
            if (currentCount <= 0) {
                cardHub.style.transition = 'opacity 0.5s ease';
                cardHub.style.opacity = '0';
                setTimeout(() => { cardHub.style.display = 'none'; }, 500);
            }
        }
    })
    .catch(error => {
        console.error(error);
        alert('Ocorreu um erro. A página será recarregada.');
        window.location.reload();
    });
});

// 2. Lógica de Navegação e Tabs 
document.addEventListener('DOMContentLoaded', function() {
    
    // A. Tentar identificar qual a aba a abrir
    let tabToOpen = null;
    const urlParams = new URLSearchParams(window.location.search);
    const paramTab = urlParams.get('tab');

    // 1º Prioridade: Parâmetro URL
    if (paramTab) {
        // Se vier só "tickets" convertemos para o ID correto "pills-tickets"
        tabToOpen = paramTab === 'tickets' ? 'pills-tickets' : paramTab;
    } 
    // 2º Prioridade: Detetar mensagem de sucesso de compra 
    else {
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            const text = successAlert.textContent.toLowerCase();
            if (text.includes('pagamento') || text.includes('bilhete')) {
                tabToOpen = 'pills-tickets';
            }
        }
    }

    // B. Executar a abertura da aba
    if (tabToOpen) {
        const tabButton = document.querySelector(`#${tabToOpen}-tab`);
        
        if (tabButton) {
            const tabInstance = new bootstrap.Tab(tabButton);
            tabInstance.show();

            // Rola suavemente até à aba para o utilizador ver
            tabButton.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    // C. Destaque de Evento Específico 
    const targetEventId = urlParams.get('target');
    if (targetEventId) {
        setTimeout(() => {
            const pendingCard = document.getElementById(`pending-requests-card-${targetEventId}`);  
            if (pendingCard) {
                pendingCard.style.display = 'block'; 
                pendingCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                pendingCard.classList.add('border', 'border-3', 'border-primary'); // Destaque visual
                setTimeout(() => {
                    pendingCard.classList.remove('border-3', 'border-primary');
                }, 2000);
            }
        }, 500);
    }
});