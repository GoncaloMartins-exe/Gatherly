 document.addEventListener('submit', function(e) {
        
        // 1. Verificar se o evento vem de um formulário com a classe certa
        const form = e.target.closest('.manage-request-form');
        if (!form) return;

        e.preventDefault(); // Impede o refresh

        const url = form.action;
        const methodInput = form.querySelector('input[name="_method"]');
        const method = methodInput ? methodInput.value : 'POST';
        const token = form.querySelector('input[name="_token"]').value;
        
        // 2. Identificar elementos RELATIVOS a este form
        const listItem = form.closest('li.list-group-item'); 
        
        // Procura o cartão pai
        const cardHub = form.closest('.pending-hub-card');   
        
        // Se não encontrar o cartão pai, não faz nada
        if(!cardHub) return;

        // Procura o contador APENAS dentro deste cartão específico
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
            if (response.ok) {
                return response.json();
            }
            throw new Error('Erro na requisição');
        })
        .then(data => {
            // Remover a linha visualmente
            if (listItem) {
                listItem.style.transition = 'all 0.3s ease';
                listItem.style.opacity = '0';
                setTimeout(() => listItem.remove(), 300);
            }

            // Atualizar o contador DESTE cartão específico
            if (countSpan) {
                let currentCount = parseInt(countSpan.innerText);
                
                if (currentCount > 0) {
                    currentCount--;
                    countSpan.innerText = currentCount;
                }

                // Se chegou a 0, esconder cartão específico
                if (currentCount <= 0) {
                    cardHub.style.transition = 'opacity 0.5s ease';
                    cardHub.style.opacity = '0';
                    setTimeout(() => {
                        cardHub.style.display = 'none';
                    }, 500);
                }
            }
        })
        .catch(error => {
            console.error(error);
            alert('Ocorreu um erro. A página será recarregada.');
            window.location.reload();
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
    // 1. Ler os parâmetros do URL
    const urlParams = new URLSearchParams(window.location.search);
    const targetTab = urlParams.get('tab');
    const targetEventId = urlParams.get('target');

    // 2. Se houver instrução para abrir uma aba específica
    if (targetTab) {
        // Encontra o botão da aba correta 
        const tabButton = document.querySelector(`#${targetTab}-tab`);
        
        if (tabButton) {
            const tabInstance = new bootstrap.Tab(tabButton);
            tabInstance.show();

            // 3. Se houver um evento específico para destacar 
            if (targetEventId) {
                setTimeout(() => {
                    // Tenta encontrar o cartão de pedidos pendentes
                    const pendingCard = document.getElementById(`pending-requests-card-${targetEventId}`);  
                    if (pendingCard) {
                        // Garante que está visível
                        pendingCard.style.display = 'block'; 
                        // Scroll até ao elemento
                        pendingCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        // Efeito de destaque
                        setTimeout(() => {
                            pendingCard.classList.remove('border-3');
                        }, 2000);
                    }
                }, 300);
            }
        }
    }
});