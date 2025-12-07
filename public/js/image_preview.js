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