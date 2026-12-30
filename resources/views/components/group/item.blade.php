@props(['group' => null])

<div
    {!! $attributes->merge([
        'class' =>
            'bg-white rounded-md p-4 ring-1 ring-gray-200 shadow-sm relative flex flex-col items-center text-center gap-y-4',
    ]) !!}
>
    <div
        class="inline-flex items-center justify-center p-1 rounded-full bg-gradient-to-b from-gray-400/20 to-white size-16">
        <div
            class="inline-flex items-center justify-center bg-white rounded-full drop-shadow-sm shrink-0 ring-1 ring-gray-200 size-11">
            <x-heroicon-s-user-group class="size-5 text-gray-600 shrink-0" />
        </div>
    </div>
    <div class="space-y-1.5">
        <x-ui.heading
            level="2"
            class="text-base font-semibold text-gray-800"
        >
            {{ $group->name }}
        </x-ui.heading>
        <x-ui.text
            size="sm"
            class="text-gray-600"
        >
            {{ $group->recipients_count }} {{ Str::plural('membro', $group->recipients_count) }}
        </x-ui.text>
    </div>

    @if ($group->recipients->isNotEmpty())
        <div class="flex mt-1 -space-x-2">
            @foreach ($group->recipients->take(3) as $recipient)
                <img
                    src="{{ $recipient->avatarUrl() }}"
                    alt="{{ $recipient->name }}"
                    title="{{ $recipient->name }}"
                    width="36"
                    height="36"
                    class="relative rounded-full w-9 h-9 ring-2 ring-white hover:z-10"
                />
            @endforeach
            @if (($reaming = $group->recipients_count - 3) >= 1)
                <div
                    class="inline-flex items-center justify-center text-sm font-medium text-gray-500 bg-gray-100 rounded-full ring-2 ring-white w-9 h-9">
                    <span> +{{ $reaming }}</span>
                </div>
            @endif
        </div>
    @endif
    <div class="absolute top-4 right-4">
        <x-ui.dropdown>
            @can('update group')
                <div class="p-2">
                    <x-ui.button
                        @click.prevent="isOpen = false; $wire.dispatchTo('group.drawer.edit', 'open-drawer', { id: '{{ $group->id }}' })"
                        size="sm"
                        icon="pencil"
                        color="gray"
                        full-size
                        class="!justify-start !ring-0 text-slate-600 hover:text-slate-950 hover:!bg-gray-100"
                        role="menuitem"
                    >
                        Editar
                    </x-ui.button>
                </div>
            @endcan
            @can('delete group')
                <div class="p-2">
                    <livewire:group.delete
                        :group="$group"
                        wire:key="{{ $group->id }}"
                    />
                </div>
            @endcan
        </x-ui.dropdown>
    </div>

    <div class="absolute top-4 left-4">
        <x-ui.badge
            size="sm"
            :icon="$group->status->icon()"
            :color="$group->status->color()"
        >
            {{ $group->status->label() }}
        </x-ui.badge>
    </div>
</div>
