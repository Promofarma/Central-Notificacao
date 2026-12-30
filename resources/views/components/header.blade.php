@php
    $user = Auth::user();
@endphp
<header
    class="flex items-center justify-between gap-3 px-4 bg-white border-b border-gray-200 shadow-sm h-14 shadow-gray-300/10"
    aria-label="Main Header"
>
    <div class="flex items-center gap-3 md:ps-3 shrink-0">
        <div
            class="flex items-center justify-center w-8 h-8 rounded-full bg-primary-600"
            aria-hidden="true"
        >
            <img
                src="{{ asset('logo.webp') }}"
                alt="Logo Promofarma"
                class="object-contain w-full h-full max-w-8 max-h-8"
                width="32"
                height="32"
                draggable="false"
            >

        </div>
        <span class="hidden text-base font-semibold text-gray-900 md:block">
            {{ config('app.name') }}
        </span>
    </div>
    <div class="flex items-center min-w-0 gap-3">
        <span class="text-sm font-medium text-gray-600 truncate">
            Olá, <span class="font-semibold text-gray-900">{{ $user->name }}</span>
        </span>
        <x-ui.avatar
            size="sm"
            :initials="$user->initials()"
        />
    </div>
</header>
