<div class="flex flex-col h-svh">
    <x-header />
    <div class="flex flex-1 overflow-hidden">
        <x-ui.sidebar />
        <main class="flex-1 p-4 overflow-y-auto sm:p-6 [scrollbar-gutter:stable]">
            {{ $slot }}
        </main>
    </div>
</div>
