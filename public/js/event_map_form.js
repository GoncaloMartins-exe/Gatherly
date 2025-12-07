let map, marker, autocomplete;

function initFormMap() {
    const mapElement = document.getElementById("map");
    
    // Se não houver elemento mapa nesta página, sai (evita erros em páginas sem mapa)
    if (!mapElement) return;

    // 1. Tentar obter valores existentes
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    
    // Coordenadas padrão (Porto)
    let initialLat = 41.1496; 
    let initialLng = -8.6110; 

    // Se os inputs tiverem valores válidos (ex: Edição ou Old Input após erro), usa-os
    if (latInput && latInput.value && lngInput && lngInput.value) {
        // Converter para float para garantir que o mapa aceita
        const parsedLat = parseFloat(latInput.value);
        const parsedLng = parseFloat(lngInput.value);
        
        // Só usa se forem números válidos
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
        streetViewControl: false
    });

    // 3. Colocar Marcador
    marker = new google.maps.Marker({
        position: initialPos,
        map: map,
        draggable: true, 
        animation: google.maps.Animation.DROP
    });

    // 4. Configurar Autocomplete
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

    // Listeners do Marcador e Mapa
    marker.addListener("dragend", () => {
        updateHiddenInputs(marker.getPosition());
    });

    map.addListener("click", (e) => {
        marker.setPosition(e.latLng);
        updateHiddenInputs(e.latLng);
    });
    
    // Forçar atualização dos inputs logo no início (caso seja edição)
    // Isto garante que se o user não mexer no mapa, os valores vão na mesma
    if (latInput.value && lngInput.value) {
        // Já estão preenchidos, não fazemos nada
    } else {
        // Se estiverem vazios, preenche com o default (Porto) ou deixa vazio?
        // Deixar vazio é melhor para validação 'required', mas preencher evita erros.
        // Vamos preencher com a posição inicial do pin
        updateHiddenInputs({ lat: () => initialLat, lng: () => initialLng });
    }
}

function updateHiddenInputs(location) {
    // location pode ser um objeto Google LatLng ou um objeto simples nosso
    const lat = typeof location.lat === 'function' ? location.lat() : location.lat;
    const lng = typeof location.lng === 'function' ? location.lng() : location.lng;

    document.getElementById("latitude").value = lat;
    document.getElementById("longitude").value = lng;
}

function updateHiddenInputs(location) {
    const lat = typeof location.lat === 'function' ? location.lat() : location.lat;
    const lng = typeof location.lng === 'function' ? location.lng() : location.lng;

    document.getElementById("latitude").value = lat;
    document.getElementById("longitude").value = lng;
}

window.initFormMap = initFormMap;