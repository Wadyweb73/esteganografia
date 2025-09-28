document.getElementById('hideInfoForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const title = document.getElementById('text').value;
    const secret = document.getElementById('secret-key').value;
    const imageFile = document.getElementById('image').files[0];


    if (!imageFile) {
        alert("Por favor selecione uma imagem!");
        return;
    }

    const formData = new FormData();
    formData.append('text', title);        
    formData.append('secret_key', secret); 
    formData.append('image', imageFile);

    try {
        const response = await axios.post(
            'http://localhost:8000/api/steganography/files/',
            formData,
            { headers: { 'Content-Type': 'multipart/form-data' } }
        );

        console.log('Resposta do backend:', response.data);
        alert('Imagem enviada com sucesso!');

    } catch (error) {
        console.error('Erro ao enviar imagem:', error);
        alert('Erro ao enviar imagem. Veja o console.');
    }
});
