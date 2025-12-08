document.addEventListener('DOMContentLoaded', function () {
    let needsRefresh = false;

    // --- Lógica das Votações e Comentários --
    const addOptionBtn = document.querySelector('.add-option-btn');
    if (addOptionBtn) {
        addOptionBtn.addEventListener('click', function() {
            const container = document.getElementById('options-container');
            const div = document.createElement('div');
            div.classList.add('input-group', 'mb-2');
            div.innerHTML = `
                <input class="form-control" type="text" name="options[]" required>
                <button type="button" class="btn btn-danger remove-option">X</button>
            `;
            container.appendChild(div);
        });
    }

    document.addEventListener('click', function(e) {
        if(e.target.classList.contains('remove-option')) {
            const container = document.getElementById('options-container');
            if(container.querySelectorAll('.input-group').length > 2){
                e.target.parentElement.remove();
            } else {
                alert('A votação precisa ter pelo menos 2 opções.');
            }
        }
    });

    const pollForm = document.getElementById('pollForm');
    if (pollForm) {
        pollForm.addEventListener('submit', function(e){
            const inputs = document.querySelectorAll('#options-container input');
            const filled = Array.from(inputs).filter(input => input.value.trim() !== '');
            if(filled.length < 2){
                e.preventDefault();
                alert('Por favor, insira pelo menos 2 opções não vazias.');
            }
        });
    }

    const textarea = document.getElementById('commentBox');
    const btns = document.getElementById('commentButtons');
    const comentarBtn = document.getElementById('comentarBtn');
    const cancelarBtn = document.getElementById('cancelarBtn');

    if (textarea && btns && comentarBtn && cancelarBtn) {
        btns.style.display = 'none';
        comentarBtn.disabled = true;
        
        function updateButtons() {
            const hasText = textarea.value.trim().length > 0;
            if (hasText) {
                btns.style.display = 'flex';
                comentarBtn.disabled = false;
                comentarBtn.classList.replace('btn-secondary', 'btn-primary'); // Exemplo visual
            } else {
                comentarBtn.disabled = true;
                if (document.activeElement !== textarea) {
                    btns.style.display = 'none';
                }
            }
        }

        textarea.addEventListener('focus', () => btns.style.display = 'flex');
        textarea.addEventListener('input', updateButtons);
        textarea.addEventListener('blur', () => {
            if (textarea.value.trim() === '') btns.style.display = 'none';
        });
        cancelarBtn.addEventListener('click', () => {
            textarea.value = '';
            textarea.blur();
            btns.style.display = 'none';
        });
    }

    window.editComment = function(commentId) {
        const content = document.getElementById('comment-content-' + commentId);
        const form = document.getElementById('edit-form-' + commentId);
        if(content && form) {
            content.classList.add('d-none');
            form.classList.remove('d-none');
        }
    }

    window.cancelEdit = function(commentId) {
        const content = document.getElementById('comment-content-' + commentId);
        const form = document.getElementById('edit-form-' + commentId);
        if(content && form) {
            form.classList.add('d-none');
            content.classList.remove('d-none');
        }
    }

    // --- LÓGICA DO MODAL DE PARTICIPANTES ---
    const attendeesModal = document.getElementById('attendeesModal');
    
    if (attendeesModal) {
        attendeesModal.addEventListener('hidden.bs.modal', function () {
            if (needsRefresh) {
                console.log('Alterações detetadas. A atualizar página...');
                window.location.reload();
            }
        });
    }

    // --- FUNÇÃO DE KICK  ---
    window.handleKick = async function(event, attendeeId) {
        event.preventDefault(); // Impede o envio normal do form

        if (!confirm('Tem a certeza que quer remover este participante?')) {
            return false;
        }

        const form = event.target;
        const url = form.action;
        const tokenInput = form.querySelector('input[name="_token"]');
        const token = tokenInput ? tokenInput.value : document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
            const response = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                // 1. Marcar que precisamos de refresh ao fechar
                needsRefresh = true;

                // 2. Animação visual de remoção
                const row = document.getElementById(`attendee-row-${attendeeId}`);
                if (row) {
                    row.style.transition = "all 0.3s ease";
                    row.style.opacity = "0";
                    row.style.transform = "translateX(20px)";
                    
                    setTimeout(() => {
                        row.remove();
                        
                        const listContainer = document.querySelector('#attendeesModal .d-flex.flex-column');
                        if (listContainer && listContainer.children.length === 0) {
                            listContainer.innerHTML = '<p class="text-center text-muted">Sem participantes.</p>';
                        }
                    }, 300);
                }
            } else {
                alert('Erro ao remover participante. Tente novamente.');
            }
        } catch (error) {
            console.error('Erro:', error);
            alert('Ocorreu um erro de conexão.');
        }
        
        return false;
    };
});

function prepareCommentReport(commentId) {
    if (typeof commentReportRoute === 'undefined') {
        console.error('A rota commentReportRoute não está definida.');
        return;
    }

    var url = commentReportRoute.replace(':id', commentId);
    
    var form = document.getElementById('reportCommentForm');
    
    if (form) {
        form.action = url;
    } else {
        console.error('Formulário reportCommentForm não encontrado!');
    }
}

/**
 * Lógica do Google Maps 
 */

function initEventMap() {
    // 1. Verificar se os dados existem e se o elemento mapa existe
    const mapElement = document.getElementById("event-map");
    if (!mapElement || typeof window.eventLocationData === 'undefined') {
        return;
    }

    // 2. Desenhar o mapa
    const eventLocation = { 
        lat: window.eventLocationData.lat, 
        lng: window.eventLocationData.lng 
    };

    const map = new google.maps.Map(mapElement, {
        zoom: 15,
        center: eventLocation,
        mapTypeControl: false,
        streetViewControl: true
    });

    new google.maps.Marker({
        position: eventLocation,
        map: map,
        title: window.eventLocationData.title,
        animation: google.maps.Animation.DROP
    });
}

// 3. O Verificador Inteligente
const checkGoogleMapsInterval = setInterval(() => {
    if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
        clearInterval(checkGoogleMapsInterval); 
        initEventMap(); 
    }
}, 100);

document.addEventListener('DOMContentLoaded', function () {
    
    // Selecionar todos os botões de voto
    const voteButtons = document.querySelectorAll('.js-vote-btn');

    voteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const commentId = this.dataset.id;
            const type = this.dataset.type;

            handleVote(commentId, type);
        });
    });

    // Função de lógica de voto 
    async function handleVote(commentId, type) {
        try {
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            if (!csrfMeta) {
                console.error('CSRF token not found');
                return;
            }
            const csrfToken = csrfMeta.content;
            
            const response = await fetch(`/comments/${commentId}/vote`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ type: type })
            });

            if (response.status === 401) {
                if(confirm('Tens de fazer login para votar. Queres ir para o login?')) {
                    window.location.href = '/login';
                }
                return;
            }
            
            const data = await response.json();
            
            if (data.error) {
                alert(data.error); 
                return;
            }

            if (data.success) {
                updateVoteInterface(commentId, data, type);
            }

        } catch (error) {
            console.error('Erro ao votar:', error);
        }
    }

    // Função auxiliar para atualizar a UI
    function updateVoteInterface(commentId, data, clickedType) {
        const countUp = document.querySelector(`.count-up-${commentId}`);
        const countDown = document.querySelector(`.count-down-${commentId}`);
        
        // Atualizar números
        if(countUp) countUp.innerText = data.upvotes > 0 ? data.upvotes : '';
        if(countDown) countDown.innerText = data.downvotes > 0 ? data.downvotes : '';

        // Selecionar botões e ícones
        const btnUp = document.querySelector(`.vote-btn-up-${commentId}`);
        const iconUp = btnUp ? btnUp.querySelector('i') : null;
        
        const btnDown = document.querySelector(`.vote-btn-down-${commentId}`);
        const iconDown = btnDown ? btnDown.querySelector('i') : null;

        if (!btnUp || !btnDown) return;

        // Limpar classes antigas
        btnUp.classList.remove('text-primary', 'text-muted');
        btnDown.classList.remove('text-danger', 'text-muted');
        
        if(iconUp) iconUp.classList.remove('bi-hand-thumbs-up-fill', 'bi-hand-thumbs-up');
        if(iconDown) iconDown.classList.remove('bi-hand-thumbs-down-fill', 'bi-hand-thumbs-down');
        
        let isUp = false;
        let isDown = false;

        // Determinar o estado final visualmente
        if (data.action === 'created' || data.action === 'changed') {
            if (clickedType === 'up') isUp = true;
            if (clickedType === 'down') isDown = true;
        } 

        // Aplicar classes finais
        if (isUp) {
            btnUp.classList.add('text-primary');
            if(iconUp) iconUp.classList.add('bi-hand-thumbs-up-fill');
            
            btnDown.classList.add('text-muted');
            if(iconDown) iconDown.classList.add('bi-hand-thumbs-down');
        } else if (isDown) {
            btnDown.classList.add('text-danger');
            if(iconDown) iconDown.classList.add('bi-hand-thumbs-down-fill');

            btnUp.classList.add('text-muted');
            if(iconUp) iconUp.classList.add('bi-hand-thumbs-up');
        } else {
            btnUp.classList.add('text-muted');
            if(iconUp) iconUp.classList.add('bi-hand-thumbs-up');
            
            btnDown.classList.add('text-muted');
            if(iconDown) iconDown.classList.add('bi-hand-thumbs-down');
        }
    }
});