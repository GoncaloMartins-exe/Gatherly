// Variáveis globais para este script
let map, marker, autocomplete;

// Função principal chamada pelo Callback da API do Google
window.initFormMap = function() {
    const mapElement = document.getElementById("map");
    
    // Se não houver elemento mapa nesta página, sai (evita erros)
    if (!mapElement) return;

    // 1. Tentar obter valores existentes (ex: Edição ou Old Input)
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    
    // Coordenadas padrão (Porto/FEUP)
    let initialLat = 41.1496; 
    let initialLng = -8.6110; 

    // Se os inputs tiverem valores válidos, usa-os
    if (latInput && latInput.value && lngInput && lngInput.value) {
        const parsedLat = parseFloat(latInput.value);
        const parsedLng = parseFloat(lngInput.value);
        
        if (!isNaN(parsedLat) && !isNaN(parsedLng)) {
            initialLat = parsedLat;
            initialLng = parsedLng;
        }
    }

    const initialPos = { lat: initialLat, lng: initialLng };

    // 2. Iniciar Mapa
    map = new google.maps.Map(mapElement, {
        center: initialPos,
        zoom: 13,
        mapTypeControl: false,
        streetViewControl: false,
        mapId: "FORM_MAP_ID" // Opcional, mas boa prática
    });

    // 3. Colocar Marcador (Draggable para permitir arrastar)
    marker = new google.maps.Marker({
        position: initialPos,
        map: map,
        draggable: true, 
        animation: google.maps.Animation.DROP,
        title: "Arrasta-me!"
    });

    // 4. Configurar Autocomplete (Barra de Pesquisa)
    const input = document.getElementById("location");
    if (input) {
        autocomplete = new google.maps.places.Autocomplete(input);
        autocomplete.bindTo("bounds", map);

        autocomplete.addListener("place_changed", () => {
            const place = autocomplete.getPlace();

            if (!place.geometry || !place.geometry.location) {
                window.alert("Localização não encontrada: '" + place.name + "'");
                return;
            }

            if (place.geometry.viewport) {
                map.fitBounds(place.geometry.viewport);
            } else {
                map.setCenter(place.geometry.location);
                map.setZoom(17);
            }
            
            marker.setPosition(place.geometry.location);
            updateHiddenInputs(place.geometry.location);
        });
    }

    // Listeners: Atualizar inputs quando o marcador é arrastado ou mapa clicado
    marker.addListener("dragend", () => {
        updateHiddenInputs(marker.getPosition());
    });

    map.addListener("click", (e) => {
        marker.setPosition(e.latLng);
        updateHiddenInputs(e.latLng);
    });
    
    // Inicializar os inputs hidden com a posição atual
    updateHiddenInputs({ lat: () => initialLat, lng: () => initialLng });
};

// Função auxiliar para preencher os inputs hidden
function updateHiddenInputs(location) {
    // location pode ser um objeto Google LatLng (função) ou um objeto simples (propriedade)
    const lat = typeof location.lat === 'function' ? location.lat() : location.lat;
    const lng = typeof location.lng === 'function' ? location.lng() : location.lng;

    const latInput = document.getElementById("latitude");
    const lngInput = document.getElementById("longitude");

    if (latInput) latInput.value = lat;
    if (lngInput) lngInput.value = lng;
}