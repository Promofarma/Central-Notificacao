@props([
    'attachments' => [],
])
<div class="space-y-4">
    @forelse ($attachments as $attachment)
        <x-notification.attachment.item
            direction="column"
            :attachment="$attachment"
        />
    @empty
        <x-ui.empty-state>
            <x-slot:icon>
                <x-heroicon-s-paper-clip />
            </x-slot:icon>
            <x-slot:title>
                Nenhum anexo
            </x-slot:title>
        </x-ui.empty-state>
    @endforelse
</div>
