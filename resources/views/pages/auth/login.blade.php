@extends('layouts.auth')

@section('title', 'UniCaronas — Entrar')

@section('content')
    {{-- Cabeçalho Mobile/Auth (mesma linguagem visual das páginas principais) --}}
    <header class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[14px] bg-[#153f2e] text-[#d7ef8f] shadow-2xs lg:hidden">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01M16.5 14.5h.01M6 12h12" />
                </svg>
            </span>
            <div>
                <p class="uni-eyebrow">ACESSO ACADÊMICO · RF01</p>
                <h1 class="mt-0.5 text-[26px] leading-tight font-bold tracking-[-0.02em] text-[#121d17]">
                    Bem-vindo de volta
                </h1>
            </div>
        </div>

        <span class="shrink-0 rounded-full bg-[#e3f1e5] px-3 py-1.5 text-[11px] font-bold text-[#1f5c42]">
            Acesso protegido
        </span>
    </header>

    {{-- Seletor de Modo de Autenticação: Entrar | Criar conta (mesmo estilo do toggle Passageiro/Condutor) --}}
    <div class="mt-5">
        <div class="uni-role-toggle" role="tablist" aria-label="Alternar entre login e cadastro">
            <a href="{{ route('login') }}"
               role="tab"
               aria-selected="true"
               class="uni-role-btn is-active flex items-center justify-center">
                Entrar
            </a>
            <a href="{{ route('cadastro') }}"
               role="tab"
               aria-selected="false"
               class="uni-role-btn flex items-center justify-center">
                Criar conta
            </a>
        </div>
    </div>

    {{-- Card Destaque Verde Escuro (idêntico ao estilo de card principal do app) --}}
    <section class="uni-hero-driver mt-5 p-5 text-white" aria-label="Segurança institucional">
        <div class="flex items-center gap-3.5">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[13px] bg-[#d8ef93] text-[#153f2e]">
                <svg class="h-5.5 w-5.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3.5v5.2c0 4.6-2.9 8.2-7 9.8-4.1-1.6-7-5.2-7-9.8V6.5L12 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.2l2 2 4-4.2" />
                </svg>
            </div>
            <div>
                <p class="text-[10.5px] font-semibold tracking-[0.085em] uppercase text-white/65">
                    COMUNIDADE VERIFICADA · RN01
                </p>
                <h2 class="mt-0.5 text-[18px] leading-snug font-bold text-white">
                    Acesse sua conta universitária
                </h2>
            </div>
        </div>

        <p class="mt-3 text-[13px] leading-relaxed text-white/80">
            Entre com o e-mail institucional cadastrado para consultar suas caronas agendadas, abrir o chat ou ofertar novas vagas no semestre.
        </p>
    </section>

    {{-- Alertas de Sessão / Erros de Autenticação --}}
    @if(session('status'))
        <div class="mt-4 rounded-[16px] border border-[#cfe3d4] bg-[#edf5e7] px-4 py-3 text-[13px] font-semibold text-[#1f5c42]">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mt-4 rounded-[16px] border border-[#f4c2af] bg-[#fff2ed] px-4 py-3 text-[13px] font-semibold text-[#b84221]">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Formulário de Login (atributos da tabela usuario: email_institucional e senha) --}}
    <form id="form-login-institucional" method="POST" action="{{ route('login.autenticar') }}" class="mt-5 space-y-4" novalidate>
        @csrf
        <div class="uni-card divide-y divide-[#eef2ef] overflow-hidden">
            <div class="p-4">
                <label for="login-email" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">
                    E-MAIL INSTITUCIONAL
                </label>
                <div class="mt-1.5 flex items-center gap-2.5">
                    <svg class="h-4.5 w-4.5 shrink-0 text-[#6e7b74]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <rect x="3" y="5" width="18" height="14" rx="2.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7l8 6 8-6" />
                    </svg>
                    <input id="login-email"
                           name="email_institucional"
                           type="email"
                           required
                           value="{{ old('email_institucional') }}"
                           autocomplete="email"
                           placeholder="marcos.alves@aluno.ifes.edu.br"
                           class="w-full bg-transparent text-[14.5px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                </div>
                <p id="login-email-feedback" class="mt-1.5 text-[11.5px] text-[#7a867f]">
                    Informe seu e-mail acadêmico (.edu.br ou .br institucional).
                </p>
            </div>

            <div class="p-4">
                <label for="login-senha" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">
                    SENHA DE ACESSO
                </label>
                <div class="mt-1.5 flex items-center gap-2.5">
                    <svg class="h-4.5 w-4.5 shrink-0 text-[#6e7b74]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <rect x="5" y="11" width="14" height="9.5" rx="2.5" />
                        <path stroke-linecap="round" d="M8 11V7.5a4 4 0 018 0V11" />
                    </svg>
                    <input id="login-senha"
                           name="senha"
                           type="password"
                           required
                           autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full bg-transparent text-[14.5px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                    <button type="button"
                            data-toggle-password="login-senha"
                            aria-label="Mostrar ou ocultar senha"
                            class="shrink-0 rounded-lg px-2 py-1 text-[11.5px] font-bold text-[#225e43] transition hover:bg-[#edf5e9]">
                        Mostrar
                    </button>
                </div>
            </div>
        </div>

        {{-- Manter conectado & Esqueci minha senha --}}
        <div class="flex items-center justify-between px-1">
            <label class="flex cursor-pointer items-center gap-2 text-[13px] font-medium text-[#4a5750]">
                <input type="checkbox" name="lembrar" checked class="h-4 w-4 rounded accent-[#225e43]" />
                <span>Manter conectado</span>
            </label>

            <button type="button"
                    data-open-modal="recuperar-senha"
                    class="text-[13px] font-bold text-[#1f5c42] hover:underline">
                Esqueci minha senha
            </button>
        </div>

        <button type="submit"
                class="flex h-[52px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#194b35] active:scale-[0.99]">
            Entrar no UniCaronas
        </button>

        <div class="uni-card p-4">
            <p class="text-[11px] font-bold tracking-wider uppercase text-[#8b9690]">Ainda não possui conta?</p>
            <p class="mt-1 text-[12.5px] text-[#6e7b74]">
                Cadastre-se com seu e-mail institucional para encontrar ou ofertar caronas na sua universidade.
            </p>
            <a href="{{ route('cadastro') }}"
               class="mt-3 flex h-[42px] w-full items-center justify-center rounded-[13px] border border-[#dce3df] bg-white text-[13px] font-bold text-[#153f2e] transition hover:bg-[#f4f7f5]">
                Criar conta institucional
            </a>
        </div>
    </form>
@endsection

@push('modals')
    {{-- Modal / Bottom Sheet: Recuperação de Senha --}}
    <div id="modal-recuperar-senha" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-recuperar-senha" aria-hidden="true">
        <div class="uni-sheet">
            <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

            <div class="mt-4 flex items-start justify-between gap-3">
                <div>
                    <p class="uni-eyebrow">RECUPERAÇÃO DE ACESSO</p>
                    <h2 id="titulo-recuperar-senha" class="mt-0.5 text-[21px] font-bold tracking-[-0.015em] text-[#121d17]">
                        Redefinir senha
                    </h2>
                </div>

                <button type="button"
                        data-close-modal
                        aria-label="Fechar janela"
                        class="flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-full bg-[#eff3f0] text-[#4a5750] transition hover:bg-[#e3e9e5]">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M5.5 5.5l9 9m0-9l-9 9" />
                    </svg>
                </button>
            </div>

            <p class="mt-3 text-[13px] leading-relaxed text-[#6e7b74]">
                Informe o e-mail institucional vinculado à sua matrícula para receber as instruções de redefinição de senha.
            </p>

            <form id="form-recuperar-senha" class="mt-4 space-y-4">
                <div class="rounded-[16px] border border-[#dce3df] bg-white p-3.5">
                    <label for="recuperar-email" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">
                        E-MAIL INSTITUCIONAL
                    </label>
                    <input id="recuperar-email"
                           type="email"
                           required
                           placeholder="seu.nome@aluno.ifes.edu.br"
                           class="mt-1 w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                </div>

                <button type="submit"
                        class="flex h-[50px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[14.5px] font-bold text-white shadow-xs transition hover:bg-[#194b35]">
                    Enviar link de redefinição
                </button>
            </form>
        </div>
    </div>
@endpush

