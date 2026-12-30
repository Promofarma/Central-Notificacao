<x-ui.page
    :$title
    :$headerButtons
>

    <div @class([
        'grid grid-cols-1 gap-4 lg:grid-cols-2 xl:grid-cols-3' => $this->userGroups->isNotEmpty(),
    ])>
        @forelse ($this->userGroups as $group)
            <x-group.item
                :group="$group"
                wire:key="{{ $group->id }}"
            />
        @empty
            <div>
                <x-ui.empty-state>
                    <x-slot:icon>
                        <x-heroicon-s-exclamation-triangle />
                    </x-slot:icon>
                    <x-slot:title>
                        Nenhum grupo encontrado
                    </x-slot:title>
                    <x-slot:description>
                        Você ainda não criou nenhum grupo. Grupos ajudam a organizar os destinatários das suas
                        notificações de forma mais eficiente.
                    </x-slot:description>
                </x-ui.empty-state>
            </div>
        @endforelse
    </div>

    @if ($this->userGroups->isNotEmpty())
        <livewire:group.drawer.edit />
    @endif
</x-ui.page>
