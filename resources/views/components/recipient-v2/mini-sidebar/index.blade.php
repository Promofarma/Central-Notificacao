@props(['recipient', 'tabs'])
<div class="flex flex-col w-20 overflow-y-auto bg-white shrink-0">
    <div class="flex items-center justify-center border-b h-14 shrink-0 border-gray-950/10">
        <a
            href="{{ route('recipient', ['recipient' => $recipient]) }}"
            class="flex items-center justify-center w-10 h-10 rounded-full bg-primary-600"
        >
            <img
                src="{{ asset('logo.webp') }}"
                alt="Logo Promofarma"
                class="object-contain w-full h-full max-w-10 max-h-10"
                width="40"
                height="40"
                draggable="false"
            >
        </a>
    </div>
    <nav
        class="flex flex-col items-center flex-1 my-4 space-y-4"
        aria-label="Caixas"
    >
        @foreach ($tabs as $tab)
            <x-recipient-v2.mini-sidebar.nav-item
                :text="$tab['title']"
                :icon="$tab['icon']"
                x-on:click="$wire.tab === '{{ $tab['key'] }}' ? false : $wire.set('tab', '{{ $tab['key'] }}');"
                x-bind:data-active="$wire.tab === '{{ $tab['key'] }}'"
                x-bind:aria-pressed="$wire.tab === '{{ $tab['key'] }}'"
                wire:target="tab"
                wire:loading.attr="disabled"
            />
        @endforeach

        <x-recipient-v2.mini-sidebar.nav-item
            text="Filtros"
            icon="heroicon-s-funnel"
            :count="$this->countFilteredData"
            @click="$wire.dispatchTo('recipient.drawer.filter', 'open-drawer')"
        />
    </nav>

    <!-- Achivements Not implemented -->
    {{-- <button
        class="inline-flex items-center justify-center w-10 h-10 mx-auto mb-2 text-gray-500 transition duration-150 bg-gray-200 rounded-full cursor-pointer active:scale-110 hover:scale-105 hover:bg-primary-400/20 hover:text-primary-700 shrink-0"
        @click="$wire.dispatchTo('recipient.modal.achievement', 'open-modal', { recipient: 1 })"
    >
        <x-heroicon-m-trophy class="size-5 shrink-0" />
    </button> --}}
    <!-- Achivements Not implemented -->
</div>
