<div
    x-data="{ isOpen: false }"
    class="relative"
    @keydown.escape="isOpen = false"
>
    <x-ui.button
        icon="ellipsis-vertical"
        size="sm"
        color="gray"
        @click.prevent="isOpen = !isOpen"
        class="!ring-0 hover:bg-gray-100"
        x-bind:class="{ '!bg-gray-100': isOpen }"
        x-ref="trigger"
        aria-label="Ações disponíveis"
        aria-haspopup="true"
        x-bind:aria-expanded="isOpen"
    />

    <div
        x-show="isOpen"
        x-cloak
        x-transition:enter="transition ease-smooth-out duration-fast"
        x-transition:enter-start="opacity-0 scale-[0.97] motion-reduce:scale-100"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-smooth-out duration-quick"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-[0.99] motion-reduce:scale-100"
        x-anchor.bottom-end.offset.4="$refs.trigger"
        class="absolute z-10 origin-top-right bg-white divide-y divide-gray-100 rounded-md shadow-sm w-44 ring-1 ring-gray-200"
        role="menu"
        @click.away="isOpen = false"
    >
        <div class="p-2">
            <span class="flex items-center gap-1.5">
                <x-heroicon-s-bolt class="size-4 text-gray-500 shrink-0" />
                <x-ui.text size="xs">Ações disponíveis</x-ui.text>
            </span>
        </div>
        {{ $slot }}
    </div>
</div>
