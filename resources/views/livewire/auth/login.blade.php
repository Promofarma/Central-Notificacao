<main class="relative flex flex-col text-gray-950 bg-gray-50 isolate min-h-svh">
    <div
        class="absolute inset-0 -z-10 bg-[linear-gradient(to_right,rgb(0_0_0/0.05)_1px,transparent_1px),linear-gradient(to_bottom,rgb(0_0_0/0.05)_1px,transparent_1px)] bg-[size:2rem_2rem] bg-center [mask-image:radial-gradient(ellipse_at_center,black_35%,transparent_75%)]"
        aria-hidden="true"
    ></div>

    <header class="flex items-center justify-between gap-4 px-6 py-4">
        <div class="flex items-center min-w-0 gap-2">
            <span class="flex items-center justify-center rounded-md size-8 shrink-0 bg-primary-600">
                <img
                    src="{{ asset('logo.webp') }}"
                    class="object-contain w-full h-full"
                    alt="Logo Promofarma"
                    width="32"
                    height="32"
                    draggable="false"
                />
            </span>
            <span class="text-sm font-semibold truncate">{{ config('app.name') }}</span>
        </div>
        <p class="text-xs text-right text-gray-500 shrink-0">
            Problemas para entrar? <span class="font-medium text-gray-950">Fale com a TI</span>
        </p>
    </header>

    <div class="flex items-center justify-center flex-1 px-4 py-8">
        <div class="grid w-full max-w-md p-1 border rounded-[calc(var(--radius)+0.25rem)] border-gray-950/10 bg-gray-100/80 lg:max-w-4xl lg:grid-cols-2">
            <section class="flex flex-col justify-center p-6 space-y-6 border rounded-md border-gray-950/10 bg-white shadow-sm sm:p-10 lg:min-h-[30rem]">
                <div class="space-y-2 text-center">
                    <h1 class="text-2xl font-medium tracking-tight text-balance">Boas-vindas ao {{ config('app.name') }}</h1>
                    <p class="text-sm text-gray-500">Insira seus dados para continuar.</p>
                </div>
                <form
                    id="login-form"
                    wire:submit="handleFormSubmit"
                    novalidate
                >
                    {{ $this->form }}
                </form>
                <x-ui.button
                    type="submit"
                    form="login-form"
                    size="lg"
                    full-size
                    class="!text-sm !tracking-normal"
                    wire-target="handleFormSubmit"
                >
                    Acessar minha conta
                </x-ui.button>
            </section>

            <section class="flex-col justify-center hidden gap-8 px-8 py-10 lg:flex">
                <div class="space-y-2 text-center">
                    <h2 class="font-medium">Do aviso à loja em um só lugar</h2>
                    <p class="text-sm text-gray-500 text-balance">Escreva, escolha as lojas e acompanhe quem já leu.</p>
                </div>

                {{-- Ilustração da caixa de entrada; dados fictícios. --}}
                <div
                    class="flex overflow-hidden text-xs border select-none h-72 rounded-md border-gray-950/10 bg-white [mask-image:linear-gradient(to_bottom,black_75%,transparent)]"
                    aria-hidden="true"
                >
                    <div class="flex flex-col items-center gap-3 p-3 border-r border-gray-950/10 [&>svg]:size-4 text-gray-400">
                        <x-heroicon-s-inbox class="text-primary-600" />
                        <x-heroicon-s-archive-box />
                        <x-heroicon-s-inbox-stack />
                        <x-heroicon-s-funnel />
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 px-3 py-2.5 font-medium border-b border-gray-950/10">
                            Caixa de Entrada
                            <span class="ml-auto font-mono text-gray-500">4</span>
                        </div>
                        @foreach ([
                            ['Troca de preços', 'Confira as etiquetas antes da abertura.', '08:00', true],
                            ['Inventário mensal', 'A contagem começa na segunda-feira.', '07:45', true],
                            ['Escala de feriado', 'Confirme a equipe até sexta-feira.', '07:30', false],
                            ['Campanha de vacinação', 'Materiais disponíveis em anexo.', '07:00', false],
                        ] as [$subject, $excerpt, $time, $isNew])
                            <div @class(['px-3 py-3 space-y-1 border-b border-gray-950/5', 'bg-gray-50' => $loop->first])>
                                <div class="flex items-center gap-2">
                                    <span @class(['rounded-full size-1.5 shrink-0', 'bg-green-500' => $isNew, 'bg-gray-300' => !$isNew])></span>
                                    <span class="font-medium truncate">{{ $subject }}</span>
                                    <span class="ml-auto font-mono text-gray-500">{{ $time }}</span>
                                </div>
                                <p class="pl-3.5 text-gray-500 truncate">{{ $excerpt }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>

    <footer class="px-4 py-6 text-xs text-center text-gray-500">
        Acesso restrito a colaboradores da Promofarma.
    </footer>
</main>
