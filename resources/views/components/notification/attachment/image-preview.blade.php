@props([
    'withControls' => false,
])
<div
    x-show="imagePath"
    class="fixed inset-0 z-[99] flex items-center justify-center bg-gray-950/70 select-none"
    x-cloak
    x-transition:enter="transition-opacity ease-smooth-out duration-fast"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    role="dialog"
    aria-modal="true"
    aria-label="Visualização do anexo"
    @click.self="imagePath = null"
>
    @if ($withControls)
        <button
            type="button"
            class="absolute z-20 flex items-center justify-center p-2 text-white transition-colors duration-150 -translate-y-1/2 rounded-full left-5 top-1/2 bg-white/50 hover:bg-white/60 backdrop-blur-sm"
            aria-label="Voltar para imagem anterior"
            @click.prevent="previous()"
            @keydown.left.window="imagePath && previous()"
            x-show="slides.length > 1"
        >
            <x-heroicon-s-chevron-left class="size-5 shrink-0" />
        </button>

        <button
            type="button"
            class="absolute z-20 flex items-center justify-center p-2 text-white transition-colors duration-150 -translate-y-1/2 rounded-full right-5 top-1/2 bg-white/50 hover:bg-white/60 backdrop-blur-sm"
            aria-label="Ir para próxima imagem"
            @click.prevent="next()"
            @keydown.right.window="imagePath && next()"
            x-show="slides.length > 1"
        >
            <x-heroicon-s-chevron-right class="size-5 shrink-0" />
        </button>
    @endif
    <div
        class="relative flex flex-col items-center justify-center"
    >
        <img
            x-bind:src="{{ $withControls ? 'slides[currentSlideIndex - 1].imgSrc' : 'imagePath' }}"
            alt="Imagem do Anexo"
            class="block object-contain object-center max-w-[min(600px,calc(100vw-2rem))] max-h-[min(600px,80svh)] w-full h-full select-none cursor-zoom-out"
            draggable="false"
            width="600"
            height="600"
            @click="imagePath = null"
            @keydown.escape.window.capture="if (imagePath) { imagePath = null; $event.stopImmediatePropagation() }"
        />

        <div class="absolute bottom-2 px-3 py-2 flex items-center gap-x-1.5 rounded-full whitespace-nowrap bg-black/60">
            <x-heroicon-m-exclamation-circle class="size-4 text-white shrink-0" />
            <x-ui.text
                size="xs"
                class="!text-white"
            >Clique na imagem ou pressione "ESC" para fechar</x-ui.text>
        </div>
    </div>

</div>
