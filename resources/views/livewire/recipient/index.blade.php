<div class="relative flex h-svh">
    {{-- Abaixo de lg cabe um painel por vez: categorias, lista ou a notificação aberta. --}}
    <aside @class([
        'w-full border-r divide-x divide-gray-950/10 border-gray-950/10 lg:shrink-0 lg:w-[36rem] xl:w-[42rem]',
        'flex' => blank($notification),
        'hidden lg:flex' => filled($notification),
    ])>
        <x-recipient-v2.mini-sidebar
            :recipient="$recipient"
            :tabs="$tabs"
        />

        <x-recipient-v2.categories
            :categories="$this->categories"
            :class="$category ? 'hidden md:flex' : 'flex'"
        />

        @if (filled($tab = $this->currentTab))
            <x-recipient-v2.inbox
                :title="$tab['title']"
                :icon="$tab['icon']"
                :notifications="$this->notificationRecipients"
                :class="$category ? 'flex' : 'hidden md:flex'"
            />
        @endif
    </aside>

    <div @class([
        'relative flex-1 min-w-0',
        'flex' => filled($notification),
        'hidden lg:flex' => blank($notification),
    ])>
        @if (filled($notification) && Str::isUuid($notification))
            <livewire:recipient.show
                :id="$recipient"
                :uuid="$notification"
                wire:key="selected-notification-{{ $notification }}"
            />
        @else
            <main class="flex flex-col items-center justify-center flex-1">
                <x-ui.empty-state>
                    <x-slot:icon>
                        <x-heroicon-s-inbox />
                    </x-slot:icon>
                    <x-slot:title>
                        Nenhuma notificação selecionada
                    </x-slot:title>
                    <x-slot:description>
                        Selecione uma notificação para visualizar.
                    </x-slot:description>
                </x-ui.empty-state>
            </main>
        @endif

        <x-recipient-v2.tab.loading-overlay target="notification">
            Abrindo notificação, por favor, aguarde...
        </x-recipient-v2.tab.loading-overlay>
    </div>

    <livewire:recipient.modal.achievement />

    <livewire:recipient.drawer.filter />
</div>
