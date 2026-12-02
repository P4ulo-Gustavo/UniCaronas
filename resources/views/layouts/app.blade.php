<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f8faf8">
    <title>@yield('title', 'UniCaronas — Sistema de Caronas Universitário')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8faf8] text-[#121d17] antialiased selection:bg-[#d7ef8f] selection:text-[#153f2e]">
    <div class="min-h-dvh lg:flex">
        {{-- Sidebar Responsiva para Desktop (oculta no Mobile para manter fidelidade 1:1 ao protótipo) --}}
        <aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 lg:flex lg:w-[272px] lg:flex-col lg:border-r lg:border-[#e4eae6] lg:bg-white lg:px-5 lg:py-7">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-2">
                <span class="flex h-11 w-11 items-center justify-center rounded-[14px] bg-[#153f2e] text-[#d7ef8f] shadow-xs">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01M16.5 14.5h.01M6 12h12" />
                    </svg>
                </span>
                <div>
                    <span class="block text-[18px] font-extrabold tracking-tight text-[#153f2e]">UniCaronas</span>
                    <span class="block text-[11px] font-semibold tracking-wider uppercase text-[#6e7b74]">Mobilidade Acadêmica</span>
                </div>
            </a>

            <nav class="mt-8 flex flex-1 flex-col gap-1.5" aria-label="Navegação principal desktop">
                <a href="{{ route('home') }}"
                   class="flex items-center gap-3.5 rounded-2xl px-4 py-3 text-[14px] transition {{ ($activeTab ?? '') === 'inicio' ? 'bg-[#e8f2e7] font-bold text-[#153f2e]' : 'font-medium text-[#6e7b74] hover:bg-[#f2f6f3] hover:text-[#121d17]' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                    <span>Início</span>
                </a>

                <a href="{{ route('viagens') }}"
                   class="flex items-center justify-between rounded-2xl px-4 py-3 text-[14px] transition {{ ($activeTab ?? '') === 'viagens' ? 'bg-[#e8f2e7] font-bold text-[#153f2e]' : 'font-medium text-[#6e7b74] hover:bg-[#f2f6f3] hover:text-[#121d17]' }}">
                    <span class="flex items-center gap-3.5">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3.5" y="4.5" width="17" height="16" rx="2.5" />
                            <path stroke-linecap="round" d="M8 3v3m8-3v3M3.5 9.5h17" />
                        </svg>
                        <span>Viagens</span>
                    </span>
                    <span class="rounded-full bg-[#1f5c42] px-2 py-0.5 text-[11px] font-bold text-white">2</span>
                </a>

                <a href="{{ route('chat') }}"
                   class="flex items-center justify-between rounded-2xl px-4 py-3 text-[14px] transition {{ ($activeTab ?? '') === 'chat' ? 'bg-[#e8f2e7] font-bold text-[#153f2e]' : 'font-medium text-[#6e7b74] hover:bg-[#f2f6f3] hover:text-[#121d17]' }}">
                    <span class="flex items-center gap-3.5">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12c0 4.142-3.582 7.5-8 7.5-1.31 0-2.546-.296-3.636-.82L4 20l1.15-3.62C4.422 15.11 4 13.606 4 12c0-4.142 3.582-7.5 8-7.5s8 3.358 8 7.5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12h.01M12 12h.01M15.5 12h.01" />
                        </svg>
                        <span>Chat</span>
                    </span>
                    <span class="h-2.5 w-2.5 rounded-full bg-[#ff6b3d]"></span>
                </a>

                <a href="{{ route('perfil') }}"
                   class="flex items-center gap-3.5 rounded-2xl px-4 py-3 text-[14px] transition {{ ($activeTab ?? '') === 'perfil' ? 'bg-[#e8f2e7] font-bold text-[#153f2e]' : 'font-medium text-[#6e7b74] hover:bg-[#f2f6f3] hover:text-[#121d17]' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="4" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20c1.4-3.6 4.3-5.5 7.5-5.5s6.1 1.9 7.5 5.5" />
                    </svg>
                    <span>Perfil</span>
                </a>

                <div class="mt-5 border-t border-[#eef2ef] pt-5">
                    <p class="px-4 text-[10.5px] font-bold tracking-wider uppercase text-[#8b9690]">Atalhos do Condutor</p>
                    <button type="button" data-open-modal="meus-veiculos"
                            class="mt-2 flex w-full items-center gap-3 rounded-2xl px-4 py-2.5 text-left text-[13.5px] font-medium text-[#4a5750] transition hover:bg-[#f2f6f3] hover:text-[#153f2e]">
                        <svg class="h-4.5 w-4.5 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2" />
                        </svg>
                        <span>Meus veículos</span>
                    </button>
                    <a href="{{ route('consultas') }}"
                       class="mt-1 flex w-full items-center gap-3 rounded-2xl px-4 py-2.5 text-left text-[13.5px] font-medium text-[#4a5750] transition hover:bg-[#f2f6f3] hover:text-[#153f2e]">
                        <svg class="h-4.5 w-4.5 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                        </svg>
                        <span>Consultas SQL</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit"
                                class="flex w-full items-center gap-3 rounded-2xl px-4 py-2.5 text-left text-[13.5px] font-medium text-[#b84221] transition hover:bg-[#fff2ed]">
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                            </svg>
                            <span>Sair da conta</span>
                        </button>
                    </form>
                </div>
            </nav>

            @if(isset($usuario))
                <div class="mt-auto rounded-2xl border border-[#e4eae6] bg-[#f8faf8] p-3.5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#ead8cc] text-[13px] font-bold text-[#7c4d34]">
                            {{ $usuario['iniciais'] }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[13.5px] font-bold text-[#121d17]">{{ $usuario['nome'] }}</p>
                            <p class="truncate text-[11.5px] text-[#6e7b74]">{{ $usuario['instituicao'] }}</p>
                        </div>
                    </div>
                    <div class="mt-2.5 flex items-center gap-1.5 rounded-lg bg-[#e3f1e5] px-2.5 py-1 text-[11px] font-semibold text-[#1f5c42]">
                        <span>✓</span>
                        <span>Vínculo institucional ativo</span>
                    </div>
                </div>
            @endif
        </aside>

        {{-- Área Principal Responsiva --}}
        <div class="flex-1 lg:pl-[272px]">
            <main class="mx-auto w-full max-w-[460px] px-5 pt-5 pb-28 sm:max-w-[540px] lg:max-w-[1040px] lg:px-10 lg:pt-8 lg:pb-12">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Barra de Navegação Inferior (Mobile — exatamente como nos protótipos do PDF) --}}
    <nav class="uni-bottom-nav lg:hidden" aria-label="Navegação inferior mobile">
        <div class="mx-auto grid max-w-[460px] grid-cols-4 px-2 pt-2.5 pb-2.5">
            <a href="{{ route('home') }}"
               class="flex flex-col items-center justify-center gap-1 py-0.5 {{ ($activeTab ?? '') === 'inicio' ? 'text-[#153f2e]' : 'text-[#8b9690]' }}">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ ($activeTab ?? '') === 'inicio' ? '2.25' : '1.75' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 10.5L12 3.5l8.5 7V20a1 1 0 01-1 1h-5v-5.5h-5V21h-5a1 1 0 01-1-1v-9.5z" />
                </svg>
                <span class="text-[11px] {{ ($activeTab ?? '') === 'inicio' ? 'font-bold text-[#153f2e]' : 'font-medium text-[#8b9690]' }}">Início</span>
            </a>

            <a href="{{ route('viagens') }}"
               class="flex flex-col items-center justify-center gap-1 py-0.5 {{ ($activeTab ?? '') === 'viagens' ? 'text-[#153f2e]' : 'text-[#8b9690]' }}">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ ($activeTab ?? '') === 'viagens' ? '2.25' : '1.75' }}">
                    <rect x="4" y="5" width="16" height="15" rx="2.5" />
                    <path stroke-linecap="round" d="M8.5 3.5v3m7-3v3M4 9.5h16" />
                </svg>
                <span class="text-[11px] {{ ($activeTab ?? '') === 'viagens' ? 'font-bold text-[#153f2e]' : 'font-medium text-[#8b9690]' }}">Viagens</span>
            </a>

            <a href="{{ route('chat') }}"
               class="relative flex flex-col items-center justify-center gap-1 py-0.5 {{ ($activeTab ?? '') === 'chat' ? 'text-[#153f2e]' : 'text-[#8b9690]' }}">
                <span class="relative inline-flex">
                    <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ ($activeTab ?? '') === 'chat' ? '2.25' : '1.75' }}">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 12c0 4.142-3.582 7.5-8 7.5-1.31 0-2.546-.296-3.636-.82L4 20l1.15-3.62C4.422 15.11 4 13.606 4 12c0-4.142 3.582-7.5 8-7.5s8 3.358 8 7.5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.75 12h.01M12 12h.01M15.25 12h.01" />
                    </svg>
                    <span class="absolute -top-0.5 -right-2.5 h-1.5 w-1.5 rounded-full bg-[#ff6b3d]"></span>
                </span>
                <span class="text-[11px] {{ ($activeTab ?? '') === 'chat' ? 'font-bold text-[#153f2e]' : 'font-medium text-[#8b9690]' }}">Chat</span>
            </a>

            <a href="{{ route('perfil') }}"
               class="flex flex-col items-center justify-center gap-1 py-0.5 {{ ($activeTab ?? '') === 'perfil' ? 'text-[#153f2e]' : 'text-[#8b9690]' }}">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ ($activeTab ?? '') === 'perfil' ? '2.25' : '1.75' }}">
                    <circle cx="12" cy="8" r="3.75" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 20c1.4-3.4 4.1-5 7-5s5.6 1.6 7 5" />
                </svg>
                <span class="text-[11px] {{ ($activeTab ?? '') === 'perfil' ? 'font-bold text-[#153f2e]' : 'font-medium text-[#8b9690]' }}">Perfil</span>
            </a>
        </div>
    </nav>

    {{-- Modais / Janelas Sobrepostas Globais --}}
    @include('partials.modals.meus-veiculos', ['veiculos' => $veiculos ?? []])
    @include('partials.modals.cadastrar-veiculo')
    @include('partials.modals.notificacoes', ['notificacoes' => $notificacoes ?? []])
    @stack('modals')

    {{-- Container de Feedbacks / Toasts --}}
    <div id="uni-toast-container" class="pointer-events-none fixed top-4 right-4 left-4 z-[80] mx-auto flex max-w-[420px] flex-col gap-2 sm:left-auto"></div>
</body>
</html>

