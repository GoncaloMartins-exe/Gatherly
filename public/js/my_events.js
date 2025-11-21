document.addEventListener('DOMContentLoaded', function() {
        console.log('Script de gestão de eventos carregado!'); 

        const forms = document.querySelectorAll('.manage-request-form');

        if (forms.length === 0) {
            console.log('Nenhum formulário de gestão encontrado.');
        }

        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Submissão intercetada!');

                const btn = form.querySelector('button');
                const originalContent = btn.innerHTML;
                btn.disabled = true;
                // Feedback visual simples 
                btn.style.opacity = '0.5';

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams(new FormData(form))
                })
                .then(async response => {
                    const data = await response.json();
                    
                    if (!response.ok) {
                        throw new Error(data.message || 'Erro desconhecido');
                    }
                    return data;
                })
                .then(data => {
                    const listItem = form.closest('li.list-group-item');
                    listItem.style.transition = "opacity 0.5s ease, height 0.5s ease";
                    listItem.style.opacity = 0;
                    
                    setTimeout(() => {
                        listItem.remove();
                        const listGroup = form.closest('.list-group');
                        if (listGroup.children.length === 0) {
                            const card = form.closest('.card.border-warning');
                            card.remove();
                        } else {
                            const cardHeader = form.closest('.card').querySelector('.card-header span');
                            if(cardHeader) cardHeader.textContent = `🔔 ${listGroup.children.length} Pedido(s) de Entrada`;
                        }
                    }, 500);
                })
                .catch(error => {
                    console.error('Erro:', error);
                    alert(error.message); 
                    
                    // Restaurar botão
                    btn.disabled = false;
                    btn.innerHTML = originalContent;
                });
            });
        });
    });
