@props([
    'target' => 'tab',
])
{{-- O CSS do Livewire não oculta "delay.flex" antes do JS; daí o display inline. --}}
<div
    {!! $attributes->merge([
        'class' =>
            'absolute inset-0 z-50 flex-col items-center justify-center px-4 overflow-hidden text-center gap-y-2 bg-gray-50/80',
    ]) !!}
    wire:loading.delay.flex
    style="display: none"
    wire:target="{{ $target }}"
    role="status"
>
    <x-ui.spinner />
    <x-ui.text
        size="xs"
        variant="subtle"
    >
        {{ $slot }}
    </x-ui.text>
</div>
