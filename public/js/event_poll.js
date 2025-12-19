document.addEventListener('DOMContentLoaded', function () {
    let needsRefresh = false;

    // --- 1. Lógica das Votações e Comentários ---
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
                comentarBtn.classList.replace('btn-secondary', 'btn-primary');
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

    // --- 2. Iniciar Listener do Badge do Chat ---
    initChatBadge();

    // --- 3. Lógica de Votos ---
    const voteButtons = document.querySelectorAll('.js-vote-btn');
    voteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const commentId = this.dataset.id;
            const type = this.dataset.type;
            handleVote(commentId, type);
        });
    });

    // --- 4. Lógica do Modal de Participantes ---
    const attendeesModal = document.getElementById('attendeesModal');
    if (attendeesModal) {
        attendeesModal.addEventListener('hidden.bs.modal', function () {
            if (needsRefresh) {
                console.log('Alterações detetadas. A atualizar página...');
                window.location.reload();
            }
        });
    }
});

// --- FUNÇÕES GLOBAIS E AUXILIARES ---

/**
 * Lógica para atualizar o Badge do Chat em Tempo Real
 */
function initChatBadge() {
    // 1. Verificar se temos o Echo e o badge na página
    const badge = document.getElementById('chat-badge-counter');
    if (!badge || typeof Echo === 'undefined') return;

    // 2. Obter ID do User e do Evento
    const userIdMeta = document.querySelector('meta[name="user-id"]');
    if (!userIdMeta) return;
    const currentUserId = parseInt(userIdMeta.content);

    const urlParts = window.location.pathname.split('/');
    const eventIndex = urlParts.indexOf('events');
    let eventId = null;
    if (eventIndex !== -1 && urlParts[eventIndex + 1]) {
        eventId = urlParts[eventIndex + 1];
    }

    if (!eventId) return;

    console.log(`🔌 Ouvindo chat do evento ${eventId} para atualizar badge.`);

    // 3. Ouvir o canal
    Echo.private(`chat.${eventId}`)
        .listen('.message.sent', (e) => {
            if (e.message.user_id !== currentUserId) {
                let count = parseInt(badge.innerText);
                if (isNaN(count)) count = 0;
                
                count++;
                
                badge.innerText = count > 99 ? '99+' : count;
                badge.classList.remove('d-none');
                
                badge.classList.add('animate__animated', 'animate__pulse');
                badge.addEventListener('animationend', () => {
                    badge.classList.remove('animate__animated', 'animate__pulse');
                });
            }
        });
}

// Funções de Edição de Comentário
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

// Função de Kick de Participante
window.handleKick = async function(event, attendeeId) {
    event.preventDefault(); 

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
            needsRefresh = true; // Marcar para refresh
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
            alert('Erro ao remover participante.');
        }
    } catch (error) {
        console.error('Erro:', error);
        alert('Ocorreu um erro de conexão.');
    }
    
    return false;
};

// Preparar Report
window.prepareCommentReport = function(commentId) {
    if (typeof commentReportRoute === 'undefined') {
        console.error('Rota commentReportRoute não definida.');
        return;
    }
    var url = commentReportRoute.replace(':id', commentId);
    var form = document.getElementById('reportCommentForm');
    if (form) form.action = url;
}

// 1. Função chamada pela API do Google Maps 
window.initEventMap = function() {
    const mapElement = document.getElementById("event-map");

    // Validações de segurança
    if (!mapElement) return;
    if (!window.eventLocationData || window.eventLocationData.lat === null) return;

    const eventLocation = { 
        lat: parseFloat(window.eventLocationData.lat), 
        lng: parseFloat(window.eventLocationData.lng) 
    };

    const map = new google.maps.Map(mapElement, {
        zoom: 15,
        center: eventLocation,
        mapId: "EVENT_MAP_ID", // Resolve warnings de AdvancedMarker
        mapTypeControl: false,
        streetViewControl: true
    });

    // Tenta usar o novo AdvancedMarkerElement, fallback para Marker antigo
    try {
        new google.maps.marker.AdvancedMarkerElement({
            position: eventLocation,
            map: map,
            title: window.eventLocationData.title
        });
    } catch (e) {
        new google.maps.Marker({
            position: eventLocation,
            map: map,
            title: window.eventLocationData.title,
            animation: google.maps.Animation.DROP
        });
    }
};

// 2. Preparar Report de Comentário
window.prepareCommentReport = function(commentId) {
    if (!window.commentReportRoute) {
        console.error('Rota commentReportRoute não definida.');
        return;
    }
    var url = window.commentReportRoute.replace(':id', commentId);
    var form = document.getElementById('reportCommentForm');
    if (form) form.action = url;
};

// 3. Funções de Edição
window.editComment = function(commentId) {
    const content = document.getElementById('comment-content-' + commentId);
    const form = document.getElementById('edit-form-' + commentId);
    if(content && form) {
        content.classList.add('d-none');
        form.classList.remove('d-none');
    }
};

window.cancelEdit = function(commentId) {
    const content = document.getElementById('comment-content-' + commentId);
    const form = document.getElementById('edit-form-' + commentId);
    if(content && form) {
        form.classList.add('d-none');
        content.classList.remove('d-none');
    }
};

// 4. Lógica de Voto
async function handleVote(commentId, type) {
    try {
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        if (!csrfMeta) return;
        
        const response = await fetch(`/comments/${commentId}/vote`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfMeta.content,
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

function updateVoteInterface(commentId, data, clickedType) {
    const countUp = document.querySelector(`.count-up-${commentId}`);
    const countDown = document.querySelector(`.count-down-${commentId}`);
    
    if(countUp) countUp.innerText = data.upvotes > 0 ? data.upvotes : '';
    if(countDown) countDown.innerText = data.downvotes > 0 ? data.downvotes : '';

    const btnUp = document.querySelector(`.vote-btn-up-${commentId}`);
    const iconUp = btnUp ? btnUp.querySelector('i') : null;
    
    const btnDown = document.querySelector(`.vote-btn-down-${commentId}`);
    const iconDown = btnDown ? btnDown.querySelector('i') : null;

    if (!btnUp || !btnDown) return;

    // Reset classes
    btnUp.classList.remove('text-primary', 'text-muted');
    btnDown.classList.remove('text-danger', 'text-muted');
    if(iconUp) iconUp.classList.remove('bi-hand-thumbs-up-fill', 'bi-hand-thumbs-up');
    if(iconDown) iconDown.classList.remove('bi-hand-thumbs-down-fill', 'bi-hand-thumbs-down');
    
    let isUp = false;
    let isDown = false;

    if (data.action === 'created' || data.action === 'changed') {
        if (clickedType === 'up') isUp = true;
        if (clickedType === 'down') isDown = true;
    } 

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