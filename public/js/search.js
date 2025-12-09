document.addEventListener('DOMContentLoaded', function () {
    // =========================================================
    // 1. LÓGICA DA BARRA DE PESQUISA 
    // =========================================================
    const input = document.getElementById('main-search-input') || document.getElementById('search-input');
    const suggestionsBox = document.getElementById('main-search-suggestions') || document.getElementById('search-results');

    let timeout = null;

    if (input && suggestionsBox) {
        // --- A. Listener de Input com Debounce ---
        input.addEventListener('input', function () {
            clearTimeout(timeout);
            const query = input.value.trim();

            if (query.length < 2) {
                suggestionsBox.style.display = 'none';
                return;
            }

            // Debounce de 300ms
            timeout = setTimeout(() => {
                fetchSuggestions(query);
            }, 300);
        });

        // --- B. Fechar ao clicar fora ---
        document.addEventListener('click', function (e) {
            if (!input.contains(e.target) && !suggestionsBox.contains(e.target)) {
                suggestionsBox.style.display = 'none';
            }
        });
    }

    // --- C. Pedido à API ---
    function fetchSuggestions(query) {
        fetch(`/api/search?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(events => {
                renderSuggestions(events);
            })
            .catch(error => console.error('Erro na pesquisa:', error));
    }

    // --- D. Renderizar Resultados ---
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

    // =========================================================
    // 2. FILTROS DA PÁGINA DE PESQUISA 
    // =========================================================

    function handlePriceToggle() {
        const pricePaidCheckbox = document.getElementById('pricePaid');
        const rangeContainer = document.getElementById('price-range-inputs');

        if (pricePaidCheckbox && rangeContainer) {
            if (pricePaidCheckbox.checked) {
                rangeContainer.style.display = 'block';
            } else {
                rangeContainer.style.display = 'none';
            }
        }
    }

    window.togglePriceInputs = handlePriceToggle;

    const pricePaidInput = document.getElementById('pricePaid');
    const priceFreeInput = document.getElementById('priceFree');

    if (pricePaidInput) {
        pricePaidInput.addEventListener('change', handlePriceToggle);
    }

    if (priceFreeInput) {
        priceFreeInput.addEventListener('change', handlePriceToggle);
    }

    handlePriceToggle();
});

// =========================================================
// 3. ORDENAÇÃO 
// =========================================================
function updateSort(sortValue) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sortValue);
    url.searchParams.set('page', 1); // Reset paginação
    window.location.href = url.toString();
}

// Tornar explícito no window caso uses módulos
window.updateSort = updateSort;