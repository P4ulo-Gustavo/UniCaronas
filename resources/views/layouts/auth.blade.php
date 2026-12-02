<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f8faf8">
    <title>@yield('title', 'UniCaronas — Autenticação Institucional')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#f8faf8] text-[#121d17] antialiased selection:bg-[#d7ef8f] selection:text-[#153f2e]">
    <div class="min-h-dvh lg:grid lg:grid-cols-12">
        {{-- Painel Institucional Lateral (Desktop — seguindo a estética verde escura do UniCaronas) --}}
        <aside class="hidden lg:sticky lg:top-0 lg:col-span-5 lg:flex lg:h-dvh lg:flex-col lg:justify-between lg:bg-[#153f2e] lg:p-10 lg:text-white">
            <div>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-3.5">
                    <span class="flex h-12 w-12 items-center justify-center rounded-[15px] bg-[#d7ef8f] text-[#153f2e] shadow-xs">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01M16.5 14.5h.01M6 12h12" />
                        </svg>
                    </span>
                    <div>
                        <span class="block text-[20px] font-extrabold tracking-tight text-white">UniCaronas</span>
                        <span class="block text-[11px] font-semibold tracking-[0.08em] uppercase text-white/65">Mobilidade Acadêmica</span>
                    </div>
                </a>

                <div class="mt-12">
                    <p class="text-[11px] font-semibold tracking-[0.09em] uppercase text-[#d7ef8f]">
                        EXCLUSIVIDADE ACADÊMICA · RN01
                    </p>
                    <h2 class="mt-2 text-[32px] leading-[1.18] font-bold tracking-[-0.02em] text-white">
                        Caronas seguras entre universitários da sua instituição.
                    </h2>
                    <p class="mt-4 text-[14.5px] leading-relaxed text-white/75">
                        Conecte-se com colegas que fazem o mesmo trajeto todos os dias, compartilhe os custos de combustível de forma justa e acompanhe suas rotas em tempo real.
                    </p>
                </div>

                <div class="mt-10 space-y-3">
                    <div class="flex items-start gap-3.5 rounded-[18px] bg-[#285442] p-4">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#d7ef8f] text-[13px] font-bold text-[#153f2e]">✓</span>
                        <div>
                            <p class="text-[14px] font-bold text-white">Validação via E-mail Institucional</p>
                            <p class="mt-0.5 text-[12.5px] text-white/70">Apenas alunos com vínculo ativo nas instituições conveniadas acessam o sistema.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 rounded-[18px] bg-[#285442] p-4">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#d7ef8f] text-[13px] font-bold text-[#153f2e]">⇄</span>
                        <div>
                            <p class="text-[14px] font-bold text-white">Passageiro ou Condutor</p>
                            <p class="mt-0.5 text-[12.5px] text-white/70">Alterne sua atuação a qualquer momento com a mesma conta acadêmica (RF11).</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between border-t border-white/12 pt-5 text-[12px] text-white/65">
                <span>Sistema de Caronas Universitário</span>
                <span class="font-semibold text-[#d7ef8f]">Acesso restrito a alunos ativos</span>
            </div>
        </aside>

        {{-- Área Principal do Formulário (Mobile-First idêntico ao restante do app) --}}
        <main class="lg:col-span-7 lg:flex lg:items-start lg:justify-center lg:py-10">
            <div class="mx-auto w-full max-w-[460px] px-5 pt-6 pb-12 sm:max-w-[520px] lg:max-w-[600px] lg:px-8">
                @yield('content')
            </div>
        </main>
    </div>

    @stack('modals')

    {{-- Container de Feedbacks / Toasts --}}
    <div id="uni-toast-container" class="pointer-events-none fixed top-4 right-4 left-4 z-[80] mx-auto flex max-w-[420px] flex-col gap-2 sm:left-auto"></div>
</body>
</html>

