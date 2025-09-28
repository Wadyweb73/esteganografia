<div x-data="{ modalIsOpen: false }">

    <nav class="h-full text-sm fixed bottom-0 left-0 bg-[#123456] w-[20%] flex flex-col gap-4 p-2">
        <div class=" text-white border border-white rounded-t-lg">
            <h1 class="font-bold p-4">ESTEG. APP</h1>
        </div>

        <ul class="flex flex-col gap-4 pr-2 text-white relative h-full overflow-y-scroll overflow-x-hidden
            [&::-webkit-scrollbar]:w-2
            [&::-webkit-scrollbar-track]:rounded-full
            [&::-webkit-scrollbar-track]:bg-gray-100
            [&::-webkit-scrollbar-thumb]:rounded-full
            [&::-webkit-scrollbar-thumb]:bg-gray-100
            dark:[&::-webkit-scrollbar-track]:bg-[#cdcdcd]
            dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500
        ">
            <li class="">
                <a class="flex justify-baseline items-baseline gap-2" href="./home.php">
                    <i class="fa-solid fa-house"></i>
                    <span>Home</span>
                </a>
            </li>

            <li class="cursor-pointer">
                <a x-on:click="modalIsOpen = true"  class="flex justify-baseline items-baseline gap-2 border border-b-1 border-t-0 border-l-0 border-r-0 pb-2 mb-2" >
                    <i class="fa-solid fa-folder-plus"></i>
                    <span>Novo Projecto</span>
                </a>

                <ul class="flex flex-col gap-2 border border-l-1 border-amber-300 border-t-0 border-r-0 border-b-0 px-2">
                    <li class="flex justify-between items-center">
                        <a href="./list-project-images.php">
                            <i class="fa-solid fa-folder"></i>
                            <span>Tasks</span>
                        </a>

                        <i class="fa-solid fa-ellipsis"></i>
                    </li>

                    <li class="flex justify-between items-center">
                        <a href="./list-project-images.php">
                            <i class="fa-solid fa-folder"></i>
                            <span>Agendas</span>
                        </a>

                        <i class="fa-solid fa-ellipsis"></i>
                    </li>

                    <li class="flex justify-between items-center">
                        <a href="./list-project-images.php">
                            <i class="fa-solid fa-folder"></i>
                            <span>My passwords</span>
                        </a>

                        <i class="fa-solid fa-ellipsis"></i>
                    </li>
                </ul>
            </li>

            <li class="">
                <a class="flex justify-baseline items-baseline gap-2 border border-b-1 border-t-0 border-l-0 border-r-0 pb-2 mb-2" href="./add-image-form.php">
                    <i class="fa-solid fa-images"></i>
                    <span>Imagens</span>
                </a>

                <ul class="flex flex-col gap-2 border border-l-1 border-amber-300 border-t-0 border-r-0 border-b-0 px-2">
                    <li class="flex justify-between items-center">
                        <div>
                            <i class="fa-solid fa-image"></i>
                            <span>Escola Linda</span>
                        </div>

                        <i class="fa-solid fa-ellipsis"></i>
                    </li>
                    <li class="flex justify-between items-center">
                        <div>
                            <i class="fa-solid fa-image"></i>
                            <span>Escola Linda</span>
                        </div>

                        <i class="fa-solid fa-ellipsis"></i>
                    </li>
                    <li class="flex justify-between items-center">
                        <div>
                            <i class="fa-solid fa-image"></i>
                            <span>Escola Linda</span>
                        </div>

                        <i class="fa-solid fa-ellipsis"></i>
                    </li>
                </ul>
            </li>

            <li class="p-2 rounded-b-lg bg-red-500 sticky top-[100%] mr-2 w-full">
                <a class="flex justify-center items-baseline gap-2" href="">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Sair</span>
                </a>
            </li>
        </ul>
    </nav>

    <div x-cloak x-show="modalIsOpen" x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen" x-on:keydown.esc.window="modalIsOpen = false" x-on:click.self="modalIsOpen = false" class="fixed inset-0 z-30 flex items-end justify-center bg-black/20 p-4 pb-8 backdrop-blur-md sm:items-center lg:p-8" role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
        <!-- Modal Dialog -->
        <div x-show="modalIsOpen" x-transition:enter="transition ease-out duration-200 delay-100 motion-reduce:transition-opacity" x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100" class="flex max-w-lg flex-col gap-4 overflow-hidden rounded-radius border border-outline bg-[#123456] rounded-lg text-on-surface dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark w-[500px]">
            <!-- Dialog Header -->
            <div class="flex items-center justify-between border-b border-outline bg-surface-alt/60 p-4 dark:border-outline-dark dark:bg-surface-dark/20">
                <h3 id="defaultModalTitle" class="text-amber-500 font-semibold tracking-wide text-on-surface-strong dark:text-on-surface-dark-strong">Adicionar Novo Projecto</h3>
                <button x-on:click="modalIsOpen = false" aria-label="close modal">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor" fill="none" stroke-width="1.4" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Dialog Body -->
            <div class="p-4 flex flex-col">
                <label class="text-white" for="">Nome do Projecto</label>
                <input type="text" class="bg-white border border-[#123456] rounded-sm px-4 py-1">
            </div>

            <!-- Dialog Footer -->
            <div class="flex flex-col-reverse justify-between gap-2 border-t border-outline bg-surface-alt/60 p-4 dark:border-outline-dark dark:bg-surface-dark/20 sm:flex-row sm:items-center md:justify-end">
                <button x-on:click="modalIsOpen = false" type="button" class="whitespace-nowrap rounded-radius bg-[#F6D34D] border border-primary dark:border-primary-dark px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark rounded-lg">Adicionar</button>
            </div>
        </div>
    </div>
</div>
