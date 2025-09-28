const filesContainer = document.getElementById('filesContainer');
// const searchInput = document.getElementById('searchInput');

async function listFiles() {
    try {
        const response = await axios.get('http://localhost:8000/api/steganography/files/list/');
        let files = response.data;
        console.log(files)
        renderFiles(files);

    } catch (error) {
        console.error('Erro ao listar arquivos:', error);
        filesContainer.innerHTML = '<p>Erro ao carregar arquivos.</p>';
    }
}

function renderFiles(files) {
    filesContainer.innerHTML = '';

    if (!files.length) {
        filesContainer.innerHTML = '<p>Nenhum arquivo encontrado.</p>';
        return;
    }

    files.forEach(file => {
        const card = document.createElement('article');
        card.classList.add('group', 'flex', 'rounded-xl', 'flex-col', 'overflow-hidden', 'border', 'border-outline', 'bg-white', 'shadow');
        card.dataset.id = file.id;

        card.innerHTML = `
            <div class="h-44 md:h-64 overflow-hidden">
                <img src="http://localhost:8000${file.image_file}" class="object-cover transition duration-700 ease-out group-hover:scale-105" alt="${file.original_image_name
}" />
            </div>
            <div class="flex flex-col gap-4 p-4">
                <div class="flex flex-col">
                    <h3 class="text-lg lg:text-xl text-[#123456] bg-white p-2 font-bold">${file.original_image_name
}</h3>
                </div>
                <button type="button" class="unlock-btn flex items-center bg-[#123456] text-white justify-center gap-2 px-4 py-2 text-sm font-medium rounded-xl hover:opacity-75">
                    <i class="fa-solid fa-unlock-keyhole text-2xl"></i>
                    Desbloquear Conteúdo
                </button>
                <button type="button" class="edit-btn flex items-center bg-[#123456] text-white justify-center gap-2 px-4 py-2 text-sm font-medium rounded-xl hover:opacity-75">
                    <i class="fa-solid fa-unlock-keyhole text-2xl"></i>
                    Editar
                </button>
            </div>
        `;

        filesContainer.appendChild(card);

        const unlockButton = card.querySelector('.unlock-btn');
        unlockButton.addEventListener('click', async () => {
            const key = prompt("Digite a chave para desbloquear o conteúdo:");
            if (!key) return;

            const formData = new FormData();
            formData.append('secret_key', key);
            // formData.append('file_id', file.id);

            try {
                const response = await axios.post(`http://localhost:8000/api/steganography/files/${file.id}/text/`, formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });
                console.log(response.data.text);
                alert("Conteúdo desbloqueado: " + response.data.text);
            } catch (error) {
                console.error(error);
                alert("Chave incorreta ou erro na requisição.");
            }
        });

        const editButton = card.querySelector('.edit-btn');
        editButton.addEventListener('click', async () => {
            const secretKey = prompt("Digite a chave secreta:");
            if (!secretKey) return;

            const newText = prompt("Digite o novo texto:");
            if (!newText) return;

            const formData = new FormData();
            formData.append('secret_key', secretKey);
            formData.append('new_text', newText);

            try {
                const response = await axios.put(
                    `http://localhost:8000/api/steganography/files/${file.id}/`,
                    formData,
                    { headers: { 'Content-Type': 'multipart/form-data' } }
                );
                alert("Texto atualizado com sucesso!");
                console.log(response.data);
            } catch (error) {
                console.error(error);
                alert("Erro: chave incorreta ou falha na requisição.");
            }
        });
    });
}

window.addEventListener('DOMContentLoaded', listFiles);
