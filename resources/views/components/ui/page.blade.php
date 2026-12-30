@props([
    'title' => 'title',
    'headerButtons' => [],
])
<section class="flex flex-col">
    <header class="flex flex-col gap-3 px-1 mb-8 sm:flex-row sm:items-center sm:justify-between">
        <x-ui.heading size="xl">{{ $title }}</x-ui.heading>
        @isset($headerButtons)
            <div class="flex items-center gap-3">
                @foreach ($headerButtons as $button)
                    {!! $button !!}
                @endforeach
            </div>
        @endisset
    </header>
    {{ $slot }}
</section>
