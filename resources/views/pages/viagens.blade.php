@extends('layouts.app')

@section('title', 'UniCaronas — Minhas viagens')

@section('content')
    {{-- Cabeçalho Superior (fiel à tela Minhas viagens - img-003.png) --}}
    <header class="flex items-start justify-between gap-4">
        <div>
            <p class="uni-eyebrow">SEU HISTÓRICO</p>
            <h1 class="mt-0.5 text-[26px] leading-tight font-bold tracking-[-0.02em] text-[#121d17]">
                Minhas viagens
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

    {{-- Abas de Filtro: Agendadas (2), Realizadas, Canceladas (RF08) --}}
    <div class="mt-5 flex items-center gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Categorias de viagens">
        <button type="button"
                data-trip-tab="agendadas"
                class="inline-flex shrink-0 items-center gap-2 rounded-[12px] bg-[#e5f0e7] px-3.5 py-2 text-[13.5px] font-bold text-[#153f2e] transition">
            <span>Agendadas</span>
            <span class="flex h-[19px] min-w-[19px] items-center justify-center rounded-full bg-[#1f5c42] px-1.5 text-[11px] font-bold text-white">
                {{ ($viagemEmAndamento ? 1 : 0) + count($rotinasSemanais) }}
            </span>
        </button>

        <button type="button"
                data-trip-tab="realizadas"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-[12px] px-3.5 py-2 text-[13.5px] font-medium text-[#6e7b74] transition hover:bg-[#eef2ef]">
            <span>Realizadas</span>
        </button>

        <button type="button"
                data-trip-tab="canceladas"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-[12px] px-3.5 py-2 text-[13.5px] font-medium text-[#6e7b74] transition hover:bg-[#eef2ef]">
            <span>Canceladas</span>
        </button>
    </div>

    {{-- ===================================================================== --}}
    {{-- PAINEL 1: AGENDADAS + EM ANDAMENTO (img-003.png)                      --}}
    {{-- ===================================================================== --}}
    <div data-trip-panel="agendadas" class="mt-4 lg:grid lg:grid-cols-12 lg:items-start lg:gap-8">
        {{-- Card Principal: Viagem EM ANDAMENTO --}}
        @if($viagemEmAndamento)
            <section class="uni-card overflow-hidden lg:col-span-7" aria-label="Viagem em andamento">
                <div class="flex items-center justify-between px-[18px] pt-4 pb-3">
                    <span class="inline-flex items-center rounded-full bg-[#dbf0e0] px-3 py-1 text-[10.5px] font-bold tracking-[0.05em] uppercase text-[#19613d]">
                        {{ $viagemEmAndamento['status'] }}
                    </span>
                    <span class="text-[12.5px] font-medium text-[#6e7b74]">
                        {{ $viagemEmAndamento['estimativa'] }}
                    </span>
                </div>

                {{-- Mapa Vetorial Fiel ao Protótipo img-003.png --}}
                <div class="relative h-[138px] w-full overflow-hidden bg-[#e9eee8]">
                    <svg class="h-full w-full" viewBox="0 0 400 138" preserveAspectRatio="none" aria-hidden="true">
                        <polygon points="0,115 388,5 400,32 0,138" fill="#ffffff" stroke="#dce3dc" stroke-width="1" />
                        <path d="M 146,142 Q 196,95 215,32" fill="none" stroke="#225e43" stroke-width="3.2" stroke-linecap="round" />
                    </svg>

                    <span class="absolute top-[69%] left-[24%] h-[16px] w-[16px] -translate-x-1/2 -translate-y-1/2 rounded-full border-[3px] border-white bg-[#ff7849] shadow-sm"></span>

                    <span class="absolute top-[37%] left-[68%] flex h-[34px] w-[34px] -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border-[2.5px] border-white bg-[#1f5c42] text-white shadow-md">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01M16.5 14.5h.01M6 12h12" />
                        </svg>
                    </span>
                </div>

                {{-- Dados do Motorista e Atalho de Chat --}}
                <div class="p-[18px]">
                    <div class="flex items-center gap-3.5">
                        <div class="flex h-[44px] w-[44px] shrink-0 items-center justify-center rounded-[14px] text-[14.5px] font-semibold"
                             style="background-color: {{ $viagemEmAndamento['avatar_bg'] }}; color: {{ $viagemEmAndamento['avatar_cor'] }};">
                            {{ $viagemEmAndamento['iniciais'] }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <h2 class="truncate text-[15px] font-bold text-[#121d17]">
                                {{ $viagemEmAndamento['motorista'] }}
                            </h2>
                            <p class="mt-0.5 truncate text-[12.5px] text-[#7a867f]">
                                {{ $viagemEmAndamento['veiculo_resumo'] }}
                            </p>
                        </div>

                        <a href="{{ route('chat', ['conversa' => $viagemEmAndamento['id_chat']]) }}"
                           aria-label="Abrir chat com motorista"
                           class="flex h-[40px] w-[40px] shrink-0 items-center justify-center rounded-[12px] bg-[#eaf4e8] text-[#1f5c42] transition hover:bg-[#dcecd9]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 12c0 4.142-3.582 7.5-8 7.5-1.31 0-2.546-.296-3.636-.82L4 20l1.15-3.62C4.422 15.11 4 13.606 4 12c0-4.142 3.582-7.5 8-7.5s8 3.358 8 7.5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.75 12h.01M12 12h.01M15.25 12h.01" />
                            </svg>
                        </a>
                    </div>

                    <div class="my-4 border-t border-[#eef2ef]"></div>

                    <div class="flex items-center justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <svg class="h-5 w-5 shrink-0 text-[#e05a33]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                            <div class="min-w-0">
                                <p class="text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">DESTINO</p>
                                <p class="truncate text-[14px] font-semibold text-[#121d17]">{{ $viagemEmAndamento['destino'] }}</p>
                            </div>
                        </div>

                        <span class="shrink-0 text-[14px] font-bold text-[#121d17]">
                            {{ $viagemEmAndamento['horario_chegada'] }}
                        </span>
                    </div>

                    <button type="button"
                            data-open-modal="botao-seguranca"
                            class="mt-4 flex h-[46px] w-full items-center justify-center gap-2 rounded-[14px] border border-[#f4c2af] bg-[#fff2ed] text-[13.5px] font-semibold text-[#b84221] transition hover:bg-[#ffe8df]">
                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.95">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3.5v5.2c0 4.6-2.9 8.2-7 9.8-4.1-1.6-7-5.2-7-9.8V6.5L12 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.2l2 2 4-4.2" />
                        </svg>
                        <span>Botão de Segurança</span>
                    </button>
                </div>
            </section>
        @else
            <section class="uni-card p-6 text-center lg:col-span-7">
                <p class="text-[15px] font-bold text-[#121d17]">Nenhuma viagem agendada no momento</p>
                <p class="mt-1 text-[13px] text-[#7a867f]">Busque uma rota compatível na tela inicial para agendar sua carona.</p>
                <a href="{{ route('home') }}" class="mt-4 inline-flex rounded-xl bg-[#225e43] px-4 py-2.5 text-[13px] font-bold text-white">
                    Buscar caronas
                </a>
            </section>
        @endif

        {{-- Seção "Minha rotina semanal" --}}
        <section class="mt-6 lg:col-span-5 lg:mt-0" aria-label="Minha rotina semanal">
            <h2 class="text-[16.5px] font-bold text-[#121d17]">Minha rotina semanal</h2>

            <div class="mt-3 space-y-3">
                @forelse($rotinasSemanais as $rotina)
                    <button type="button"
                            onclick="window.uniToast('Contrato semestral ativo', '{{ $rotina['trajeto'] }} ({{ $rotina['valor_pessoa'] }} / pessoa · Política RN03: cancele até 30 min antes)')"
                            class="uni-card flex w-full items-center gap-3.5 px-[18px] py-4 text-left transition hover:border-[#b8d0c1]">
                        <div class="shrink-0 border-r border-[#e6ece8] pr-3.5 text-center">
                            <p class="text-[15.5px] font-bold text-[#121d17]">{{ $rotina['horario'] }}</p>
                            <p class="mt-0.5 text-[9.5px] font-semibold tracking-wider uppercase text-[#8b9690]">{{ $rotina['dias'] }}</p>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[14px] font-semibold text-[#121d17]">{{ $rotina['trajeto'] }}</p>
                            <p class="mt-0.5 truncate text-[12px] text-[#7a867f]">{{ $rotina['detalhe'] }}</p>
                        </div>

                        <svg class="h-4.5 w-4.5 shrink-0 text-[#4a5750]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 4.5L13 10l-5.5 5.5" />
                        </svg>
                    </button>
                @empty
                    <div class="uni-card p-5 text-center">
                        <p class="text-[13.5px] font-semibold text-[#6e7b74]">Nenhuma rotina semanal ativa registrada.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- ===================================================================== --}}
    {{-- PAINEL 2: VIAGENS REALIZADAS + AVALIAÇÃO (RF07 & RF08)                --}}
    {{-- ===================================================================== --}}
    <div data-trip-panel="realizadas" class="mt-4 hidden space-y-3.5">
        @foreach($viagensRealizadas as $viagem)
            <article class="uni-card p-[18px]">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11.5px] font-semibold text-[#6e7b74]">{{ $viagem['data'] }} · {{ $viagem['horario_embarque'] }}</span>
                    <span class="rounded-full bg-[#edf5e7] px-2.5 py-0.5 text-[10.5px] font-bold text-[#1f5c42]">REALIZADA</span>
                </div>

                <div class="mt-3 flex items-center gap-3.5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[14px] text-[14px] font-semibold"
                         style="background-color: {{ $viagem['avatar_bg'] }}; color: {{ $viagem['avatar_cor'] }};">
                        {{ $viagem['iniciais'] }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="truncate text-[15px] font-bold text-[#121d17]">{{ $viagem['motorista'] }}</h3>
                        <p class="truncate text-[12.5px] text-[#7a867f]">{{ $viagem['trajeto'] }}</p>
                    </div>
                    <span class="text-[15px] font-bold text-[#153f2e]">{{ $viagem['valor_pago'] }}</span>
                </div>

                <p class="mt-3 text-[12px] text-[#6e7b74]">
                    Parceiros de viagem: <span class="font-medium text-[#1e2b24]">{{ implode(', ', $viagem['participantes']) }}</span>
                </p>

                <div class="mt-3.5 border-t border-[#eef2ef] pt-3.5">
                    @if(!$viagem['avaliada'])
                        <button type="button"
                                data-open-rating
                                data-driver-name="{{ $viagem['motorista'] }}"
                                class="flex h-[42px] w-full items-center justify-center gap-2 rounded-[13px] bg-[#225e43] text-[13px] font-bold text-white transition hover:bg-[#194b35]">
                            <span>★ Avaliar condutor e passageiros (1 a 5 estrelas)</span>
                        </button>
                    @else
                        <div class="flex items-center justify-between text-[12.5px] text-[#6e7b74]">
                            <span>Sua avaliação registrada</span>
                            <span class="font-bold text-[#f59e0b]">★★★★★ ({{ $viagem['nota_dada'] }},0)</span>
                        </div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    {{-- ===================================================================== --}}
    {{-- PAINEL 3: VIAGENS CANCELADAS + POLÍTICA RN03/RN05                     --}}
    {{-- ===================================================================== --}}
    <div data-trip-panel="canceladas" class="mt-4 hidden space-y-3.5">
        <div class="rounded-[18px] bg-[#fff4e6] p-4">
            <p class="text-[13px] font-bold text-[#6e4212]">Política de Cancelamento (RN03 e RN05)</p>
            <p class="mt-1 text-[12px] leading-relaxed text-[#8a6236]">
                Cancelamentos com menos de 30 minutos de antecedência geram sinalização negativa automática. Caso necessário, envie justificativa documental para análise administrativa.
            </p>
        </div>

        @foreach($viagensCanceladas as $cancelada)
            <article class="uni-card p-[18px]">
                <div class="flex items-center justify-between">
                    <span class="text-[12px] font-semibold text-[#6e7b74]">{{ $cancelada['data'] }} · {{ $cancelada['horario_embarque'] }}</span>
                    <span class="rounded-full bg-[#f4f7f5] px-2.5 py-0.5 text-[10.5px] font-bold text-[#6e7b74]">CANCELADA</span>
                </div>
                <h3 class="mt-2.5 text-[15px] font-bold text-[#121d17]">{{ $cancelada['trajeto'] }}</h3>
                <p class="mt-0.5 text-[12.5px] text-[#6e7b74]">Condutor: {{ $cancelada['motorista'] }}</p>
                <p class="mt-2.5 rounded-xl bg-[#f4f7f5] p-3 text-[12px] text-[#4a5750]">{{ $cancelada['motivo'] }}</p>
                <button type="button"
                        onclick="window.uniToast('Canal de recurso aberto (RN05)', 'Você pode anexar atestado ou comprovante caso tenha sinalização pendente.')"
                        class="mt-3 text-[12.5px] font-bold text-[#1f5c42] hover:underline">
                    Enviar documento de justificativa (RN05) →
                </button>
            </article>
        @endforeach
    </div>
@endsection

@push('modals')
    @include('partials.modals.botao-seguranca', ['viagemEmAndamento' => $viagemEmAndamento])
    @include('partials.modals.avaliacao')
@endpush

