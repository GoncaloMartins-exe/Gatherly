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
                .then(response => {
                    if (response.ok) {
                        return response.json();
                    }
                    throw new Error('Erro na resposta do servidor');
                })
                .then(data => {
                    const listItem = form.closest('li.list-group-item');
                    
                    // 2. Efeito visual de desaparecimento
                    listItem.style.transition = "all 0.5s ease";
                    listItem.style.opacity = "0";
                    listItem.style.transform = "translateX(20px)";
                    
                    // 3. Remove do HTML após a animação
                    setTimeout(() => {
                        listItem.remove();
                        
                        const listGroup = form.closest('.list-group');
                        if (!listGroup || listGroup.children.length === 0) {
                            const card = form.closest('.card.border-warning');
                            if (card) card.remove();
                        }
                    }, 500);
                })
                .catch(error => {
                    console.error('Erro:', error);
                    alert('Ocorreu um erro. Verifica a consola (F12).');
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    btn.innerHTML = originalContent;
                });
            });
        });
    });
