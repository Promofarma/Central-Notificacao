@props([
    'href' => '#',
    'icon' => null,
    'resource' => null,
])

@php
    $isActive = request()->is($resource, "{$resource}/*");
@endphp

<a
    href="{{ $href }}"
    title="{{ trim($slot) }}"
    @if ($isActive) aria-current="page" @endif
    @class([
        'flex items-center text-sm px-3 py-2 md:gap-3 justify-center tracking-wide md:justify-start rounded-md transition-colors duration-150 [&>svg]:size-5 [&>svg]:shrink-0',
        'bg-white text-gray-950 shadow shadow-gray-300/10 ring-1 ring-gray-950/10' => $isActive,
        'text-gray-500 hover:bg-white hover:shadow-sm hover:shadow-gray-300/10 hover:ring-1 hover:ring-gray-950/10 hover:text-gray-950' => !$isActive,
    ])
>
    @if ($icon)
        <x-dynamic-component
            component="icon"
            :name="$icon"
        />
    @endif
    <span class="sr-only md:not-sr-only">{{ $slot }}</span>
</a>
