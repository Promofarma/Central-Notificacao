<x-ui.modal>
    @if (filled($notification))
        <div class="flex flex-col h-full divide-y md:flex-row md:divide-y-0 md:divide-x divide-gray-950/10">
            <div class="flex flex-col flex-1 min-w-0 min-h-0">
                <div class="flex items-center justify-between p-4 border-b gap-x-4 shrink-0 h-14 border-gray-950/10">
                    <x-ui.heading
                        size="lg"
                        level="3"
                        x-bind:id="$id('dialog-title')"
                        class="truncate"
                        title="{{ $notification->title }}"
                    >{{ $notification->title }}</x-ui.heading>
                    <x-ui.button
                        icon="x-mark"
                        size="sm"
                        color="gray"
                        class="shrink-0 md:!hidden"
                        aria-label="Fechar"
                        @click="isOpen = false"
                    />
                </div>
                <div class="flex-1 h-px p-4 overflow-y-auto">
                    <div class="prose break-words prose-gray max-w-none">
                        {!! $notification->content !!}
                    </div>
                </div>
            </div>

            <div
                x-data="{ tab: 'recipients' }"
                x-init="$watch('isOpen', () => tab = 'recipients')"
                class="flex flex-col w-full rounded-b-md h-1/2 md:h-auto md:rounded-bl-none md:rounded-r-md md:w-80 shrink-0 bg-gray-50"
            >
                <div class="relative flex items-center p-4 border-b gap-x-4 h-14 border-gray-950/10 shrink-0">
                    <div
                        class="flex flex-1 gap-2"
                        role="tablist"
                    >
                        @foreach (array_filter([
                            ['recipients', 'eye', 'Destinatários'],
                            ['attachments', 'paper-clip', 'Anexos'],
                            $notification->schedule ? ['schedules', 'calendar-days', 'Agendamentos'] : null,
                        ]) as [$key, $icon, $label])
                            <button
                                type="button"
                                role="tab"
                                title="{{ $label }}"
                                aria-label="{{ $label }}"
                                class="inline-flex items-center justify-center w-8 h-8 text-gray-600 transition-colors duration-150 rounded-full hover:bg-white hover:ring-gray-300 ring-1 ring-gray-200 shrink-0 hover:text-gray-950 [@media(pointer:coarse)]:size-11"
                                x-bind:class="tab === '{{ $key }}' && 'shadow-sm bg-white !ring-gray-300 !text-primary-600'"
                                x-bind:aria-selected="tab === '{{ $key }}'"
                                @click="tab = '{{ $key }}'"
                            >
                                <x-dynamic-component
                                    component="icon"
                                    :name="'heroicon-s-' . $icon"
                                    class="size-4 shrink-0"
                                />
                            </button>
                        @endforeach
                    </div>
                    <x-ui.button
                        icon="x-mark"
                        size="sm"
                        color="gray"
                        class="shrink-0 !hidden md:!flex"
                        aria-label="Fechar"
                        @click="isOpen = false"
                    />
                </div>

                <div class="flex-1 h-px p-4 overflow-y-auto">
                    <div x-show="tab === 'recipients'">
                        <x-notification.modal.tab-recipients :notification="$notification" />
                    </div>

                    <div
                        x-show="tab === 'attachments'"
                        x-cloak
                    >
                        <x-notification.modal.tab-attachments :attachments="$notification->attachments" />
                    </div>

                    @if ($notification->schedule)
                        <div
                            x-show="tab === 'schedules'"
                            x-cloak
                        >
                            <livewire:notification.schedule.index
                                :schedule="$notification->schedule"
                                wire:key="schedule-{{ $notification->uuid }}"
                            />
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</x-ui.modal>
