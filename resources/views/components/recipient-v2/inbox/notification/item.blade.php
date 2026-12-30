@use('App\Enums\NotificationSendType')
@props(['recipient', 'notification'])
<a
    href="javascript:void(0)"
    {{ $attributes->merge(['class' => 'flex gap-4 p-4 hover:bg-white transition-colors duration-150 border-b border-l-2 border-b-gray-950/10 last:border-b-0 focus-visible:-outline-offset-2 data-[loading]:pointer-events-none']) }}
    x-bind:class="$wire.notification === '{{ $notification->uuid }}' ? 'bg-white border-l-primary-600' : 'border-l-transparent'"
    x-bind:aria-current="$wire.notification === '{{ $notification->uuid }}'"
    @click.prevent="$wire.notification === '{{ $notification->uuid }}' ? false :  $wire.set('notification', '{{ $notification->uuid }}')"
    title="{{ $notification->title }}"
>
    <div class="relative flex-none">
        <x-ui.avatar
            size="sm"
            :initials="$notification->user->initials()"
        />
    </div>
    <div class="min-w-0 grow">
        <div class="flex items-center justify-between gap-2 mb-1">
            <x-ui.text
                size="sm"
                class="text-sm font-medium line-clamp-1"
            >
                {{ $notification->user->name }}
            </x-ui.text>
            <div class="flex items-center flex-none gap-1.5">
                @if (!$recipient->isViewed() && !$recipient->isRead())
                    <span
                        class="bg-green-500 rounded-full size-2"
                        title="Nova"
                    ></span>
                @endif
                <x-ui.text
                    size="xs"
                    variant="subtle"
                    class="tabular-nums"
                >
                    {{ filled($notification->scheduled_date) ? $notification->scheduled_datetime->format('d/m/Y H:i') : $notification->created_at->format('d/m/Y H:i') }}
                </x-ui.text>
            </div>
        </div>
        <div class="whitespace-normal">
            <x-ui.heading
                level="3"
                class="mb-1 line-clamp-1"
            >
                {{ $notification->title }}
            </x-ui.heading>

            <x-ui.text
                size="xs"
                class="line-clamp-2"
            >
                {{ $notification->getRawContent() }}
            </x-ui.text>
        </div>
        <div class="flex mt-1.5 h-4 items-center gap-x-1.5 justify-end [&>svg]:shrink-0">
            @if ($recipient->isArchived())
                <x-heroicon-m-archive-box
                    class="size-4 text-gray-400 shrink-0"
                    title="Arquivada"
                />
            @endif

            @if ($notification->attachments_count)
                <x-heroicon-m-paper-clip
                    class="size-4 text-gray-400 shrink-0"
                    title="{{ $notification->attachments_count }} {{ Str::plural('Anexo', $notification->attachments_count) }}"
                />
            @endif

            @if ($recipient->isViewed() && !$recipient->isRead())
                <x-heroicon-o-check-circle
                    class="size-4 text-gray-400 shrink-0"
                    title="Vista mas não lida"
                />
            @endif

            @if (!$recipient->isViewed() && $recipient->isRead())
                <x-heroicon-o-check-circle
                    class="size-4 text-amber-600 shrink-0"
                    title="Não vista mas lida"
                />
            @endif

            @if ($recipient->isViewed() && $recipient->isRead())
                <x-heroicon-m-check-circle
                    class="size-4 text-green-600 shrink-0"
                    title="Vista e lida"
                />
            @endif
        </div>
    </div>
</a>
