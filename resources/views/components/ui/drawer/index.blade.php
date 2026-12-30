@props([
    'icon' => null,
])
<div
    x-data="{
        isOpen: $wire.entangle('isOpen'),
    }"
    class="relative z-50 w-auto h-auto"
>
    <template x-teleport="body">
        <div
            x-show="isOpen"
            class="relative z-[99]"
            @keydown.window.escape="isOpen = false"
        >
            <div
                x-show="isOpen"
                @click="isOpen = false"
                x-transition:enter="transition-opacity ease-smooth-out duration-slow"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-smooth-out duration-fast"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-gray-950/50"
                aria-hidden="true"
            ></div>
            <div class="fixed inset-y-0 right-0 flex max-w-full p-4 pl-10 pointer-events-none">
                <div
                    x-show="isOpen"
                    x-trap="isOpen"
                    x-transition:enter="transition ease-smooth-out duration-slow"
                    x-transition:enter-start="translate-x-full motion-reduce:translate-x-0 motion-reduce:opacity-0"
                    x-transition:enter-end="translate-x-0 opacity-100"
                    x-transition:leave="transition ease-smooth-out duration-fast"
                    x-transition:leave-start="translate-x-0 opacity-100"
                    x-transition:leave-end="translate-x-full motion-reduce:translate-x-0 motion-reduce:opacity-0"
                    class="w-screen max-w-md pointer-events-auto"
                    role="dialog"
                    x-id="['dialog-title']"
                    x-bind:aria-labelledby="$id('dialog-title')"
                    aria-modal="true"
                >
                    <div class="flex flex-col h-full gap-4 bg-white rounded-md shadow-sm ring-1 ring-gray-950/10">
                        <x-ui.drawer.header :icon="$icon">
                            @isset($title)
                                <x-slot name="title">
                                    {{ $title }}
                                </x-slot>
                            @endisset
                        </x-ui.drawer.header>
                        <x-ui.drawer.body>
                            {{ $slot }}
                        </x-ui.drawer.body>
                        @isset($footer)
                            <x-ui.drawer.footer>
                                {{ $footer }}
                            </x-ui.drawer.footer>
                        @endisset
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
