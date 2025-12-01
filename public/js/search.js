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

document.addEventListener('DOMContentLoaded', function () {
    
    // --- 1. PESQUISA AJAX (AUTOCOMPLETE) ---
    const input = document.getElementById('main-search-input');
    const suggestionsBox = document.getElementById('main-search-suggestions');
    let timeout = null;

    // Só corre se o input de pesquisa existir na página
    if (input && suggestionsBox) {
        
        // Escutar o input
        input.addEventListener('input', function () {
            clearTimeout(timeout);
            const query = input.value.trim();

            if (query.length < 2) {
                suggestionsBox.style.display = 'none';
                return;
            }

            // Debounce de 300ms para não sobrecarregar o servidor
            timeout = setTimeout(() => {
                fetchSuggestions(query);
            }, 300);
        });

        // Fechar ao clicar fora
        document.addEventListener('click', function(e) {
            if (!input.contains(e.target) && !suggestionsBox.contains(e.target)) {
                suggestionsBox.style.display = 'none';
            }
        });

        function fetchSuggestions(query) {
            fetch(`/api/search?query=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(events => {
                    renderSuggestions(events);
                })
                .catch(error => console.error('Erro:', error));
        }

        function renderSuggestions(events) {
            suggestionsBox.innerHTML = '';

            if (events.length === 0) {
                suggestionsBox.style.display = 'none';
                return;
            }

            events.forEach(event => {
                const a = document.createElement('a');
                a.href = `/events/${event.id}`;
                a.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center px-3 py-2';
                
                const date = new Date(event.start_date).toLocaleDateString('pt-PT');

                a.innerHTML = `
                    <div>
                        <div class="fw-bold text-dark">${event.title}</div>
                        <small class="text-muted"><i class="bi bi-geo-alt"></i> ${event.location}</small>
                    </div>
                    <span class="badge bg-light text-dark border">${date}</span>
                `;
                suggestionsBox.appendChild(a);
            });

            suggestionsBox.style.display = 'block';
        }
    }

    // --- 2. FILTROS AVANÇADOS (PREÇO E DATA) ---
    window.togglePriceInputs = function() {
        const pricePaid = document.getElementById('pricePaid');
        const rangeContainer = document.getElementById('price-range-inputs');
        
        if (pricePaid && pricePaid.checked) {
            rangeContainer.style.display = 'block';
            document.getElementById('filtersForm').submit();
        } else if (rangeContainer) {
            rangeContainer.style.display = 'none';
        }
    };
});