document.addEventListener('DOMContentLoaded', function () {
    
    // 1. Lógica para Adicionar Opção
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

    // 2. Lógica para Remover Opção 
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

    // 3. Validação do Formulário antes de enviar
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

    // 4. Lógica do comentário (textarea + botões)
    const textarea = document.getElementById('commentBox');
    const btns = document.getElementById('commentButtons');
    const comentarBtn = document.getElementById('comentarBtn');
    const cancelarBtn = document.getElementById('cancelarBtn');

    if (textarea && btns && comentarBtn && cancelarBtn) {
        btns.style.display = 'none';
        comentarBtn.disabled = true;
        comentarBtn.style.background = '#ccc';
        
        function updateButtons() {
            const hasText = textarea.value.trim().length > 0;
            if (hasText) {
                btns.style.display = 'flex';
                comentarBtn.disabled = false;
                comentarBtn.style.background = '#007bff';
                comentarBtn.style.cursor = 'pointer';
            } else {
                comentarBtn.disabled = true;
                comentarBtn.style.background = '#ccc';
                comentarBtn.style.cursor = 'not-allowed';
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
            comentarBtn.disabled = true;
            comentarBtn.style.background = '#ccc';
            comentarBtn.style.cursor = 'not-allowed';
        });
    }

    // 5. Edição de comentários inline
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

    // Recarregar página ao fechar o pop-up de participantes

    const attendeesModal = document.getElementById('attendeesModal');
    
    if (attendeesModal) {
        attendeesModal.addEventListener('hidden.bs.modal', function () {
            // Recarrega a página para atualizar a lista de participantes no card principal
            window.location.reload();
        });
    }
});

// 7. Lógica de remover participante (Kick)
async function handleKick(event, attendeeId) {
    // 1. Prevenir envio normal
    event.preventDefault();

    // 2. Confirmação
    if (!confirm('Tem a certeza que quer remover este participante?')) {
        return;
    }

    const form = event.target;
    const url = form.action;
    const token = form.querySelector('input[name="_token"]').value;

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
            const data = await response.json();
            
            // Remover a linha da tabela
            const row = document.getElementById(`attendee-row-${attendeeId}`);
            if (row) {
                row.style.transition = "opacity 0.5s ease";
                row.style.opacity = 0;
                setTimeout(() => row.remove(), 500);
            }

            // Atualizar badges de contagem
            const badges = document.querySelectorAll('.badge.bg-secondary');
            badges.forEach(badge => {
                if (data.new_count !== undefined) badge.textContent = data.new_count;
            });
        } else {
            throw new Error('Erro ao remover');
        }
    } catch (error) {
        console.error(error);
        alert('Ocorreu um erro ao remover o participante.');
    }
}