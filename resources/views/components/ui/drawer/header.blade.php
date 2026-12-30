@props([
    'title' => 'Title',
    'icon' => null,
])
<div class="flex items-center justify-between p-4">
    <div class="flex items-center min-w-0 gap-4">
        @if ($icon)
            <x-dynamic-component
                name="icon"
                :component="$icon"
                class="size-5 text-gray-600 shrink-0"
            />
        @endif
        <x-ui.heading
            level="2"
            size="lg"
            x-bind:id="$id('dialog-title')"
        >{{ $title }}</x-ui.heading>
    </div>
    <button
        type="button"
        aria-label="Fechar"
        @click.prevent="isOpen = false"
        class="inline-flex items-center justify-center p-2 text-gray-600 transition-colors duration-150 rounded-full cursor-pointer hover:text-gray-950 hover:bg-gray-100 shrink-0 [@media(pointer:coarse)]:size-11"
    >
        <x-heroicon-s-x-mark class="size-4 shrink-0" />
    </button>
</div>
