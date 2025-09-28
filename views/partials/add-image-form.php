<form id="hideInfoForm" enctype="multipart/form-data">
    <div class="w-full flex flex-row gap-2">
        <div class="border w-1/2 border-r-gray-500">
            <img src="../assets/imgs/camera.png" alt="">
        </div>
        
        <div class="flex flex-col justify-center w-full pr-2 gap-2">
            <label class="font-bold text-[#123456]" for="image-title">Título da imagem</label>
            <input class="border border-[#123456] bg-white p-2 rounded-lg" type="text" id="text" required>

            <label class="font-bold text-[#123456]" for="secret-key">Chave secreta</label>
            <input class="border border-[#123456] bg-white p-2 rounded-lg" type="text" id="secret-key" required>
            
            <div class="flex flex-row items-center gap-2 p-2 bg-[#CD2A00] rounded-lg justify-center text-white">
                <input type="file" id="image" class="hidden">
                <i class="fa-solid fa-arrow-up-from-bracket"></i>
                <label for="image">Carregar imagem</label>
            </div>
            <button class="p-2 bg-[#123456] text-white rounded-lg uppercase font-bold">Registar Imagem</button>
        </div>
    </div>
</form>

