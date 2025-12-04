document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('main-search-input') || document.getElementById('search-input'); 
    const suggestionsBox = document.getElementById('main-search-suggestions') || document.getElementById('search-results');
    
    let timeout = null;

    if (!input || !suggestionsBox) return;

    // --- 1. LISTENER DE INPUT ---
    input.addEventListener('input', function () {
        clearTimeout(timeout);
        const query = input.value.trim();

        if (query.length < 2) {
            suggestionsBox.style.display = 'none';
            return;
        }

        // Debounce de 300ms (espera o utilizador parar de escrever)
        timeout = setTimeout(() => {
            fetchSuggestions(query);
        }, 300);
    });

    // --- 2. FECHAR AO CLICAR FORA ---
    document.addEventListener('click', function(e) {
        if (!input.contains(e.target) && !suggestionsBox.contains(e.target)) {
            suggestionsBox.style.display = 'none';
        }
    });

    // --- 3. PEDIDO À API ---
    function fetchSuggestions(query) {
        fetch(`/api/search?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(events => {
                renderSuggestions(events);
            })
            .catch(error => console.error('Erro na pesquisa:', error));
    }

    // --- 4. RENDERIZAR RESULTADOS ---
    function renderSuggestions(events) {
        suggestionsBox.innerHTML = '';

        if (events.length === 0) {
            suggestionsBox.innerHTML = `
                <div class="list-group-item text-muted small p-2">
                    Nenhum evento encontrado.
                </div>`;
            suggestionsBox.style.display = 'block';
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

    // --- 5. FILTROS DA PÁGINA DE PESQUISA ---
    window.togglePriceInputs = function() {
        const rangeContainer = document.getElementById('price-range-inputs');
        const pricePaid = document.getElementById('pricePaid');
        
        if (rangeContainer && pricePaid) {
             rangeContainer.style.display = pricePaid.checked ? 'block' : 'none';
        }
    };
});