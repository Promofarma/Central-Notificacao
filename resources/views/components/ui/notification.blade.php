<x-filament-notifications::notification
    :notification="$notification"
    class="relative w-full max-w-sm p-4 overflow-hidden bg-white rounded-md shadow-sm pointer-events-auto ring-1 ring-gray-200"
    x-transition:enter="transition ease-smooth-out duration-fast"
    x-transition:enter-start="opacity-0 translate-x-4 motion-reduce:translate-x-0"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-smooth-out duration-quick"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 translate-x-4 motion-reduce:translate-x-0"
>
    <div @class(['flex gap-3', 'items-center' => blank($getBody())])>
        @if (filled($icon = $getIcon()))
            <div class="inline-flex items-center justify-center bg-gray-100 rounded-full shrink-0 size-8">
                <x-dynamic-component
                    name="icon"
                    :component="$icon"
                    class="text-gray-600 size-4 shrink-0"
                />
            </div>
        @endif
        <div class="flex-1 min-w-0 pr-6 space-y-1">
            <x-ui.heading level="4">{{ $getTitle() }}</x-ui.heading>
            @if (filled($getBody()))
                <x-ui.text
                    size="xs"
                    variant="subtle"
                >{{ $getBody() }}</x-ui.text>
            @endif
        </div>
    </div>
    <button
        aria-label="Fechar notificação"
        class="absolute inline-flex items-center justify-center p-1 text-sm text-gray-500 transition-colors duration-150 rounded-full hover:text-gray-900 hover:bg-gray-100 right-2 top-2"
        x-on:click="close"
    >
        <x-heroicon-s-x-mark class="size-4 shrink-0" />
    </button>
</x-filament-notifications::notification>
