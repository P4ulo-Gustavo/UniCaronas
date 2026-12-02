@extends('layouts.app')

@section('title', 'UniCaronas — Chat')

@section('content')
    <header class="flex items-start justify-between gap-4">
        <div>
            <p class="uni-eyebrow">COMUNICAÇÃO DIRETA</p>
            <h1 class="mt-0.5 text-[26px] leading-tight font-bold tracking-[-0.02em] text-[#121d17]">
                Chat da carona
            </h1>
        </div>

        <button type="button"
                data-open-modal="notificacoes"
                aria-label="Abrir notificações"
                class="relative flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-full border border-[#e4eae6] bg-white text-[#1e2b24] shadow-2xs transition hover:bg-[#f2f6f3]">
            <svg class="h-[20px] w-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
            </svg>
            <span class="absolute top-2.5 right-2.5 h-[6px] w-[6px] rounded-full bg-[#ff6b3d]"></span>
        </button>
    </header>

    <div class="mt-5 lg:grid lg:grid-cols-12 lg:gap-6">
        {{-- Coluna de Conversas (Individuais e Grupos da Rota - Entidade Chat) --}}
        <section id="chat-list-column" class="space-y-2.5 lg:col-span-5" aria-label="Lista de conversas">
            @forelse($conversas as $conversa)
                @php
                    $ultimaMsg = collect($conversa['mensagens'])->last();
                    $selecionada = $conversa['id_chat'] === $chatAtivoId;
                @endphp
                <button type="button"
                        data-chat-select="{{ $conversa['id_chat'] }}"
                        class="uni-card flex w-full items-center gap-3.5 p-4 text-left transition hover:border-[#b8d0c1] {{ $selecionada ? 'border-[#b8d4c2] bg-[#edf5e9]' : '' }}">
                    <div class="relative flex h-[46px] w-[46px] shrink-0 items-center justify-center rounded-[14px] text-[14.5px] font-bold"
                         style="background-color: {{ $conversa['avatar_bg'] }}; color: {{ $conversa['avatar_cor'] }};">
                        {{ $conversa['iniciais'] }}
                        @if($conversa['online'])
                            <span class="absolute -right-0.5 -bottom-0.5 h-3 w-3 rounded-full border-2 border-white bg-[#225e43]"></span>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex min-w-0 items-center gap-1.5">
                                <h2 class="truncate text-[15px] font-bold text-[#121d17]">{{ $conversa['nome'] }}</h2>
                                @if($conversa['tipo'] === 'Grupo')
                                    <span class="rounded-md bg-[#f0f4e6] px-1.5 py-0.5 text-[9.5px] font-bold uppercase text-[#335c45]">Grupo</span>
                                @endif
                            </div>
                            <span class="shrink-0 text-[11.5px] font-medium text-[#8b9690]">{{ $conversa['horario_ultima'] }}</span>
                        </div>

                        <div class="mt-1 flex items-center justify-between gap-2">
                            <p class="truncate text-[12.5px] text-[#6e7b74]">
                                {{ $ultimaMsg['conteudo'] ?? $conversa['subtitulo'] }}
                            </p>
                            @if($conversa['nao_lidas'] > 0)
                                <span data-unread-badge class="flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-[#ff6b3d] px-1.5 text-[10.5px] font-bold text-white">
                                    {{ $conversa['nao_lidas'] }}
                                </span>
                            @endif
                        </div>
                    </div>
                </button>
            @empty
                <div class="uni-card p-6 text-center">
                    <p class="text-[14.5px] font-bold text-[#121d17]">Nenhuma conversa vinculada</p>
                    <p class="mt-1 text-[12.5px] text-[#7a867f]">Os contatos aparecem aqui automaticamente quando houver contratos de carona no banco de dados.</p>
                </div>
            @endforelse
        </section>

        {{-- Janela de Mensagens Ativa (Entidade Mensagem: Texto e Localização) --}}
        <section id="chat-detail-column" class="hidden flex-col lg:col-span-7 lg:flex" aria-label="Mensagens da conversa">
            <div class="mb-2 lg:hidden">
                <button id="btn-chat-voltar-mobile" type="button" class="inline-flex items-center gap-1.5 text-[13px] font-bold text-[#1f5c42]">
                    <span>← Voltar para conversas</span>
                </button>
            </div>

            @foreach($conversas as $conversa)
                <div data-chat-window="{{ $conversa['id_chat'] }}"
                     class="uni-card flex h-[540px] flex-col overflow-hidden {{ $conversa['id_chat'] === $chatAtivoId ? '' : 'hidden' }}">
                    {{-- Topo da Conversa --}}
                    <div class="flex items-center justify-between border-b border-[#eef2ef] px-4 py-3.5">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[12px] text-[13.5px] font-bold"
                                 style="background-color: {{ $conversa['avatar_bg'] }}; color: {{ $conversa['avatar_cor'] }};">
                                {{ $conversa['iniciais'] }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="truncate text-[14.5px] font-bold text-[#121d17]">{{ $conversa['nome'] }}</h3>
                                <p class="truncate text-[11.5px] text-[#7a867f]">{{ $conversa['subtitulo'] }}</p>
                            </div>
                        </div>

                        <a href="{{ route('viagens') }}" class="rounded-[10px] bg-[#edf5e9] px-3 py-1.5 text-[11.5px] font-bold text-[#1f5c42]">
                            Ver trajeto
                        </a>
                    </div>

                    {{-- Lista de Mensagens --}}
                    <div data-chat-messages class="flex-1 space-y-3 overflow-y-auto bg-[#f8faf8] p-4">
                        <div class="text-center">
                            <span class="rounded-full bg-[#e8edea] px-3 py-1 text-[10.5px] font-semibold text-[#6e7b74]">
                                Chat seguro entre universitários verificados (RF06)
                            </span>
                        </div>

                        @foreach($conversa['mensagens'] as $msg)
                            @if($msg['propria'])
                                <div class="flex justify-end">
                                    @if($msg['tipo_conteudo'] === 'Localização')
                                        <div class="max-w-[82%] rounded-2xl rounded-br-md border border-[#cfe3d4] bg-[#eef5e7] px-4 py-2.5 text-[#153f2e]">
                                            <div class="flex items-center gap-2 text-[12px] font-bold">
                                                <span class="inline-block h-2.5 w-2.5 rounded-full bg-[#ff8a5c]"></span>
                                                <span>Ponto de embarque compartilhado</span>
                                            </div>
                                            <p class="mt-0.5 text-[12.5px] text-[#355946]">{{ $msg['conteudo'] }}</p>
                                            <div class="mt-1 text-right text-[10.5px] text-[#5e7865]">
                                                {{ $msg['horario'] }} · {{ $msg['status_leitura'] }}
                                            </div>
                                        </div>
                                    @else
                                        <div class="max-w-[82%] rounded-2xl rounded-br-md bg-[#153f2e] px-4 py-2.5 text-white shadow-2xs">
                                            <p class="text-[13.5px] leading-relaxed">{{ $msg['conteudo'] }}</p>
                                            <div class="mt-1 text-right text-[10.5px] text-white/65">
                                                {{ $msg['horario'] }} · {{ $msg['status_leitura'] }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="flex justify-start">
                                    <div class="max-w-[82%] rounded-2xl rounded-bl-md border border-[#e4eae6] bg-white px-4 py-2.5 text-[#121d17] shadow-2xs">
                                        @if($conversa['tipo'] === 'Grupo')
                                            <p class="mb-0.5 text-[11px] font-bold text-[#225e43]">{{ $msg['autor'] }}</p>
                                        @endif
                                        <p class="text-[13.5px] leading-relaxed">{{ $msg['conteudo'] }}</p>
                                        <div class="mt-1 text-right text-[10.5px] text-[#8b9690]">
                                            {{ $msg['horario'] }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    {{-- Barra de Envio --}}
                    <form data-chat-form class="flex items-center gap-2 border-t border-[#eef2ef] bg-white p-3">
                        <button type="button"
                                data-send-location
                                title="Compartilhar localização de embarque"
                                class="flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-[12px] bg-[#f0f4f1] text-[#225e43] transition hover:bg-[#e3ece6]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                        </button>

                        <input type="text"
                               name="mensagem"
                               autocomplete="off"
                               placeholder="Combinar detalhes do embarque..."
                               class="h-[42px] min-w-0 flex-1 rounded-[13px] border border-[#dce3df] bg-[#f8faf8] px-3.5 text-[13.5px] text-[#121d17] placeholder-[#8b9690] focus:border-[#225e43] focus:bg-white focus:outline-none" />

                        <button type="submit"
                                aria-label="Enviar mensagem"
                                class="flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-[13px] bg-[#225e43] text-white transition hover:bg-[#194b35]">
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 12l16-8-4.5 16-3.5-6-8-2z" />
                            </svg>
                        </button>
                    </form>
                </div>
            @endforeach
        </section>
    </div>
@endsection

