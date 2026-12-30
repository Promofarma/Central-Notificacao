<x-ui.button
    size="sm"
    icon="trash"
    color="gray"
    full-size
    class="!justify-start !ring-0 text-slate-600 hover:text-primary-700 hover:!bg-primary-100"
    role="menuitem"
    wire:confirm="Deseja realmente deletar esta notificação? Esta ação não pode ser desfeita."
    wire:click="delete"
    wire-target="delete"
>
    Deletar
</x-ui.button>
