@props([
    'recipient' => null,
])
<div
    @class([
        'relative inline-flex items-center ring-1 select-none text-sm font-bold shadow-sm shadow-slate-300/10 ring-slate-200 justify-center bg-white rounded-md size-9',
        'opacity-50' => !$recipient->isRead(),
    ])
    {!! $recipient->isRead()
        ? 'x-data x-tooltip="\'Lida em ' . $recipient->readed_at . ' - IP: ' . $recipient->ip_address . '\'"'
        : '' !!}
>
    P{{ $recipient->recipient->id }}

    <span class="absolute -bottom-1 -right-1 size-4">
        <div @class([
            'size-full inline-flex items-center text-white justify-center rounded-full',
            'bg-green-500' => $recipient->isRead(),
            'bg-red-500' => !$recipient->isRead(),
        ])>
            <x-dynamic-component
                component="icon"
                :name="$recipient->isRead() ? 'heroicon-o-check' : 'heroicon-o-x-mark'"
                class="stroke-current size-3 shrink-0"
            />
        </div>
    </span>
</div>
