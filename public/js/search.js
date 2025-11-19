document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('search-input');
    const resultsContainer = document.getElementById('search-results');
    
    let timeout = null;

    searchInput.addEventListener('input', function () {
        clearTimeout(timeout);
        const query = searchInput.value.trim();

        // Se estiver vazio, esconde os resultados
        if (query.length < 2) {
            resultsContainer.style.display = 'none';
            resultsContainer.innerHTML = '';
            return;
        }

        // Espera 300ms antes de enviar o pedido
        timeout = setTimeout(() => {
            fetchSearchResults(query);
        }, 300);
    });

    // Fecha os resultados ao clicar fora
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !resultsContainer.contains(e.target)) {
            resultsContainer.style.display = 'none';
        }
    });

    function fetchSearchResults(query) {
        // Faz o pedido à nossa rota API
        fetch(`/api/search?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(events => {
                renderResults(events);
            })
            .catch(error => console.error('Erro na pesquisa:', error));
    }

    function renderResults(events) {
        resultsContainer.innerHTML = '';

        if (events.length === 0) {
            resultsContainer.innerHTML = `
                <div class="list-group-item list-group-item-action text-muted small">
                    Nenhum evento encontrado.
                </div>`;
            resultsContainer.style.display = 'block';
            return;
        }

        // Cria a lista simples
        events.forEach(event => {
            const link = document.createElement('a');
            link.href = `/events/${event.id}`;
            link.className = 'list-group-item list-group-item-action'; 
            
            link.innerHTML = `
                <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1 fw-bold text-primary">${event.title}</h6>
                    <small class="text-muted">${new Date(event.start_date).toLocaleDateString()}</small>
                </div>
                <p class="mb-1 small text-secondary">
                    <i class="bi bi-geo-alt-fill"></i> ${event.location}
                </p>
            `;

            resultsContainer.appendChild(link);
        });

        resultsContainer.style.display = 'block';
    }
});