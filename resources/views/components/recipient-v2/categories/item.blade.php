@props(['category'])
<button
    type="button"
    title="{{ $category->name }}"
    {!! $attributes->merge([
        'class' =>
            'flex items-center gap-x-1.5 p-2 rounded-md cursor-pointer transition-colors duration-150 text-gray-500 [@media(pointer:coarse)]:min-h-11 hover:bg-primary-400/20 hover:text-primary-700 data-[loading]:pointer-events-none data-[loading]:opacity-75',
    ]) !!}
>
    <x-heroicon-m-folder class="size-5 shrink-0" />
    <span class="flex-1 min-w-0 text-sm font-medium text-left truncate">
        {{ $category->name }}
    </span>
    <span class="text-xs font-medium shrink-0 tabular-nums">
        {{ $category->notifications_count > 99 ? '99+' : $category->notifications_count ?? '' }}
    </span>
</button>
