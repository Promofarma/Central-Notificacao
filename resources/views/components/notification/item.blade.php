@use('\App\Enums\NotificationSendType')

<div {!! $attributes->merge([
    'class' => 'bg-white rounded-md ring-1 ring-gray-200 shadow-sm relative flex flex-col justify-between',
]) !!}>
    <div class="p-4 space-y-4">
        <div class="flex items-center gap-3">
            <div
                class="items-center justify-center hidden p-1 rounded-full sm:inline-flex bg-gradient-to-b from-gray-400/20 to-white shrink-0 size-14">
                <div
                    class="inline-flex items-center justify-center bg-white rounded-full drop-shadow-sm shrink-0 ring-1 ring-gray-200 size-10">
                    <x-dynamic-component
                        component="icon"
                        :name="$notification->send_type->icon()"
                        class="size-5 text-gray-700 shrink-0"
                    />
                </div>
            </div>
            <div class="flex-1 min-w-0 space-y-1.5">
                <div class="flex flex-wrap items-center gap-1.5 pr-8 [@media(pointer:coarse)]:pr-12 sm:justify-between">
                    <x-ui.badge
                        color="gray"
                        size="sm"
                    >
                        {{ $notification->category->name }}
                    </x-ui.badge>
                    <x-ui.badge
                        size="sm"
                        :color="$notification->send_type->color()"
                    >
                        {{ $notification->send_type->label() }}
                    </x-ui.badge>
                </div>
                <x-ui.heading
                    level="2"
                    size="lg"
                    class="line-clamp-1"
                    title="{{ $notification->title }}"
                >
                    {{ $notification->title }}
                </x-ui.heading>
            </div>
        </div>

        <div class="flex flex-wrap justify-between gap-3 text-gray-700">
            <div class="flex gap-4">
                <span class="flex items-center gap-1.5 text-xs">
                    <x-heroicon-s-calendar class="size-4 text-gray-500 shrink-0" />
                    {{ $notification->formatted_created_at }}
                </span>
                <span class="flex items-center gap-1.5 text-xs">
                    <x-heroicon-s-user class="size-4 text-gray-500 shrink-0" />
                    {{ $notification->user->name }}
                </span>
            </div>

            <div class="flex gap-4">
                <span class="flex items-center gap-1.5 text-xs">
                    <x-heroicon-s-users class="size-4 text-gray-500 shrink-0" />
                    {{ $notification->recipients_count }}
                </span>
                <span class="flex items-center gap-1.5 text-xs">
                    <x-heroicon-s-paper-clip class="size-4 text-gray-500 shrink-0" />
                    {{ $notification->attachments_count }}
                </span>
            </div>
        </div>
    </div>

    <div class="p-4 space-y-3 border-t border-gray-100 rounded-b-md bg-gray-50">
        <div class="flex items-center gap-3">
            <div
                class="relative flex-1 h-2 overflow-hidden bg-gray-200 rounded-full"
                role="progressbar"
                aria-label="Destinatários que leram"
                aria-valuemin="0"
                aria-valuemax="100"
                aria-valuenow="{{ (int) $getPercentageRead() }}"
            >
                <span
                    style="width: {{ $getPercentageRead() }};"
                    class="absolute h-full bg-green-500"
                ></span>
            </div>
            <x-ui.text
                size="xs"
                class="text-right text-gray-600 min-w-9 tabular-nums"
            >
                {{ $getPercentageRead() }}
            </x-ui.text>
        </div>

        <div class="flex items-center gap-1.5">
            <x-heroicon-s-information-circle class="size-4 text-gray-500 shrink-0" />
            <x-ui.text size="xs">
                @if ($notification->send_type === NotificationSendType::SENT)
                    Enviada em {{ $notification->formatted_created_at }}
                @elseif($notification->send_type === NotificationSendType::RECURRING)
                    Recorrente de {{ $notification->schedule->start_date->format('d/m/y') }} até
                    {{ $notification->schedule->end_date->format('d/m/y') }}
                @else
                    Agendada para {{ $notification->scheduled_date->format('d/m/y') }}
                    {{ $notification->scheduled_time ? 'às ' . $notification->scheduled_time->format('H:i') : '' }}
                @endif
            </x-ui.text>
        </div>
    </div>

    <div class="absolute top-4 right-4">
        <x-ui.dropdown>
            @can('update', $notification)
                <div class="p-2 space-y-2">
                    <x-ui.button
                        @click.prevent="isOpen = false; $wire.dispatchTo('notification.modal.show', 'open-modal', { notification: '{{ $notification->uuid }}' })"
                        size="sm"
                        icon="eye"
                        color="gray"
                        full-size
                        class="!justify-start !ring-0 text-slate-600 hover:text-slate-950 hover:!bg-gray-100"
                        role="menuitem"
                    >
                        Visualizar
                    </x-ui.button>

                    <x-ui.button
                        @click.prevent="isOpen = false; $wire.dispatchTo('notification.drawer.edit', 'open-drawer', { id: '{{ $notification->uuid }}' })"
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

            @can('delete', $notification)
                <div class="p-2">
                    <livewire:notification.delete
                        :notification="$notification"
                        wire:key="{{ $notification->uuid }}"
                    />
                </div>
            @endcan
        </x-ui.dropdown>
    </div>
</div>
