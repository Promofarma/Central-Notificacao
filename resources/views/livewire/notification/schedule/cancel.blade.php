<x-ui.button
    size="sm"
    icon="x-mark"
    aria-label="Cancelar agendamento"
    wire:confirm="Você realmente deseja cancelar o agendamento?"
    wire:click="cancel"
    wire-target="cancel"
/>
