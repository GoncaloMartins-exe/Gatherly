function previewCoverImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('image-preview');
        if (output) {
            output.src = reader.result;
        }
    };
    
    // Verifica se existe ficheiro antes de tentar ler
    if(event.target.files && event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    
    // Tenta encontrar os elementos pelo ID
    const avatarInput = document.getElementById('profile_picture');
    const avatarPreview = document.getElementById('avatar-preview'); 

    // Só corre o código se ambos existirem na página
    if (avatarInput && avatarPreview) {
        
        avatarInput.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();

                // Quando a leitura do ficheiro terminar, atualiza o src da imagem
                reader.onload = function (e) {
                    avatarPreview.src = e.target.result;
                };

                // Lê o ficheiro como URL de dados
                reader.readAsDataURL(file);
            }
        });
    }
});