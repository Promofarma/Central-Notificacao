@props([
    'title' => 'Inbox',
    'icon' => null,
    'notifications' => [],
])
<div {!! $attributes->merge(['class' => 'relative bg-gray-50/25 flex-col flex-1 min-w-0']) !!}>
    <div class="flex items-center px-4 gap-x-1.5 border-b shrink-0 h-14 border-gray-950/10">
        <button
            type="button"
            class="inline-flex items-center justify-center -ml-3 text-gray-600 transition-colors duration-150 rounded-full size-11 shrink-0 hover:text-gray-950 md:hidden"
            aria-label="Voltar para categorias"
            x-on:click="$wire.set('category', null)"
        >
            <x-heroicon-s-arrow-left class="size-5 shrink-0" />
        </button>
        @if ($icon)
            <x-dynamic-component
                name="icon"
                :component="$icon"
                class="size-5 text-gray-500 shrink-0"
            />
        @endif
        <x-ui.heading level="4">
            {{ $title }}
        </x-ui.heading>
    </div>
    <div
        class="flex-1 h-px overflow-y-auto"
        wire:key="inbox-{{ $this->tab }}-{{ $this->category }}"
    >
        @forelse ($notifications as $recipient)
            <x-recipient-v2.inbox.notification.item
                :recipient="$recipient"
                :notification="$recipient->notification"
                wire:loading.attr="data-loading"
                wire:target="notification"
                wire:key="notification-recipient-{{ $recipient->id }}"
            />
        @empty
            <div class="pt-4">
                <x-ui.empty-state>
                    <x-slot:icon>
                        <x-heroicon-s-inbox />
                    </x-slot:icon>
                    <x-slot:title>
                        {{ $this->category ? 'Nenhuma notificação nesta categoria' : 'Escolha uma categoria para ver as notificações' }}
                    </x-slot:title>
                </x-ui.empty-state>
            </div>
        @endforelse
    </div>

    <x-recipient-v2.tab.loading-overlay
        class="top-14"
        target="tab, category"
    >
        Carregando notificações, por favor, aguarde...
    </x-recipient-v2.tab.loading-overlay>
</div>
