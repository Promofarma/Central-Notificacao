@props([
    'images' => collect([]),
])
@if ($images->isNotEmpty())
    <div
        x-data="{
            imagePath: null,
        
            slides: @js($images),
        
            currentSlideIndex: 1,
        
            previous() {
                if (this.currentSlideIndex > 1) {
                    this.currentSlideIndex = this.currentSlideIndex - 1
                } else {
                    this.currentSlideIndex = this.slides.length
                }
            },
        
            next() {
                if (this.currentSlideIndex < this.slides.length) {
                    this.currentSlideIndex = this.currentSlideIndex + 1
                } else {
                    this.currentSlideIndex = 1
                }
            },
        }"
        class="relative w-full overflow-hidden"
    >
        <button
            type="button"
            class="absolute z-20 flex items-center justify-center p-2 text-gray-600 transition-colors duration-150 -translate-y-1/2 rounded-full left-5 top-1/2 bg-gray-950/5 hover:bg-gray-950/10"
            aria-label="Voltar para imagem anterior"
            x-on:click="previous()"
            x-show="slides.length > 1"
        >
            <x-heroicon-s-chevron-left class="size-5 shrink-0" />
        </button>

        <button
            type="button"
            class="absolute z-20 flex items-center justify-center p-2 text-gray-600 transition-colors duration-150 -translate-y-1/2 rounded-full right-5 top-1/2 bg-gray-950/5 hover:bg-gray-950/10"
            aria-label="Ir para próxima imagem"
            x-on:click="next()"
            x-show="slides.length > 1"
        >
            <x-heroicon-s-chevron-right class="size-5 shrink-0" />
        </button>
        <div class="relative bg-white border border-gray-950/10 shadow-sm rounded-md min-h-[50svh] w-full">
            <template x-for="(slide, index) in slides">
                <div
                    x-show="currentSlideIndex == index + 1"
                    class="absolute inset-0"
                    x-transition.opacity.duration.250ms
                >
                    <img
                        class="absolute inset-0 object-contain w-full h-full cursor-zoom-in"
                        x-bind:src="slide.imgSrc"
                        x-bind:alt="slide.imgAlt"
                        @click="imagePath = slide.imgSrc"
                    />
                </div>
            </template>
        </div>
        <div
            class="absolute bottom-3 md:bottom-5 left-1/2 z-20 flex -translate-x-1/2 bg-white/80 ring-1 ring-gray-950/10 rounded-md px-1"
            role="group"
            aria-label="Imagens"
        >
            <template x-for="(slide, index) in slides">
                <button
                    type="button"
                    class="flex items-center justify-center size-6"
                    x-on:click="currentSlideIndex = index + 1"
                    x-bind:aria-label="'Imagem ' + (index + 1)"
                    x-bind:aria-current="currentSlideIndex === index + 1"
                >
                    <span
                        class="transition-colors rounded-full duration-150 size-2"
                        x-bind:class="currentSlideIndex === index + 1 ? 'bg-primary-600' : 'bg-gray-400'"
                    ></span>
                </button>
            </template>
        </div>
        <x-notification.attachment.image-preview with-controls />
    </div>
@endif
