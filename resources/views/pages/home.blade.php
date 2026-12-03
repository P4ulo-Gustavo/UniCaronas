@extends('layouts.app')

@section('title', 'UniCaronas — Início')

@section('content')
    {{-- Cabeçalho Superior (fiel à Tela Inicial - Passageiro do PDF) --}}
    <header id="header-home-passageiro" class="flex items-start justify-between gap-4">
        <div>
            <p class="uni-eyebrow">QUINTA, 12 DE JUNHO</p>
            <h1 class="mt-0.5 text-[26px] leading-tight font-bold tracking-[-0.02em] text-[#121d17]">
                Olá, {{ $usuario['primeiro_nome'] }}!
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

    {{-- Toggle de Alternância de Papel: Passageiro / Condutor (RF11) --}}
    <div class="mt-5 lg:max-w-[420px]">
        <div class="uni-role-toggle" role="tablist" aria-label="Alternar modo de atuação">
            <button type="button"
                    role="tab"
                    data-role-switch="passageiro"
                    aria-selected="{{ $modoInicial === 'passageiro' ? 'true' : 'false' }}"
                    class="uni-role-btn {{ $modoInicial === 'passageiro' ? 'is-active' : '' }}">
                Passageiro
            </button>
            <button type="button"
                    role="tab"
                    data-role-switch="condutor"
                    aria-selected="{{ $modoInicial === 'condutor' ? 'true' : 'false' }}"
                    class="uni-role-btn {{ $modoInicial === 'condutor' ? 'is-active' : '' }}">
                Condutor
            </button>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- VISÃO 1: TELA INICIAL - PASSAGEIRO (img-000.png)                      --}}
    {{-- ===================================================================== --}}
    <div id="view-passageiro" class="mt-5 {{ $modoInicial === 'condutor' ? 'hidden' : '' }}">
        <div class="lg:grid lg:grid-cols-12 lg:items-start lg:gap-8">
            {{-- Card Verde Escuro: "Qual é sua rotina?" --}}
            <section class="uni-hero-passenger p-5 text-white lg:sticky lg:top-8 lg:col-span-5" aria-label="Pesquisa de rotina">
                <form id="form-busca-caronas"
                      method="GET"
                      action="{{ route('home') }}"
                      data-busca-ativa="{{ $filtrosBusca['ativo'] ? '1' : '0' }}">
                    <input id="input-rotina-genero"
                           type="hidden"
                           name="genero"
                           value="{{ $filtrosBusca['genero'] }}" />

                    <div class="flex items-center gap-3.5">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[12px] bg-[#285844] text-[#d7ef8f]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="6.5" cy="6.5" r="2" />
                                <circle cx="17.5" cy="17.5" r="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 6.5h4.5a3 3 0 010 6h-2a3 3 0 000 6h4.5" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10.5px] font-semibold tracking-[0.085em] uppercase text-white/65">
                                ENCONTRE SUA ROTA FIXA
                            </p>
                            <h2 class="mt-0.5 text-[19px] leading-snug font-bold text-white">
                                Qual é sua rotina?
                            </h2>
                        </div>
                    </div>

                    {{-- Origem e Destino com Linha Tracejada --}}
                    <div class="mt-5 flex items-stretch gap-3.5 pl-1">
                        <div class="flex flex-col items-center py-1.5">
                            <span class="flex h-[13px] w-[13px] shrink-0 items-center justify-center rounded-full bg-[#d7ef8f]">
                                <span class="h-[5px] w-[5px] rounded-full bg-[#153f2e]"></span>
                            </span>
                            <span class="my-1.5 w-px flex-1 border-l-[1.5px] border-dashed border-white/25"></span>
                            <span class="h-[11px] w-[11px] shrink-0 rounded-full bg-[#ff8a5c]"></span>
                        </div>

                        <div class="min-w-0 flex-1 space-y-4">
                            <div>
                                <label for="input-rotina-origem" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-white/55">
                                    SAINDO DE
                                </label>
                                <input id="input-rotina-origem"
                                       name="origem"
                                       type="text"
                                       value="{{ $filtrosBusca['origem'] }}"
                                       placeholder="{{ $rotinaBusca['origem'] }}"
                                       class="mt-0.5 w-full truncate bg-transparent text-[15px] font-semibold text-white placeholder-white/60 focus:outline-none" />
                            </div>

                            <div>
                                <label for="input-rotina-destino" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-white/55">
                                    INDO PARA
                                </label>
                                <input id="input-rotina-destino"
                                       name="destino"
                                       type="text"
                                       value="{{ $filtrosBusca['destino'] }}"
                                       placeholder="{{ $rotinaBusca['destino'] }}"
                                       class="mt-0.5 w-full truncate bg-transparent text-[15px] font-semibold text-white placeholder-white/60 focus:outline-none" />
                            </div>
                        </div>
                    </div>

                    <div class="my-4 border-t border-white/10"></div>

                    {{-- Barra de Ações do Card (Dias/Horário, Filtros e Busca) --}}
                    <div class="flex items-center gap-2.5">
                        <button type="button"
                                data-open-modal="filtros"
                                class="flex min-w-0 flex-1 items-center gap-2.5 rounded-[14px] bg-[#285442] px-3.5 py-2.5 text-left transition hover:bg-[#2f614d]">
                            <svg class="h-[18px] w-[18px] shrink-0 text-white/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85">
                                <rect x="3.5" y="5" width="17" height="15.5" rx="2.5" />
                                <path stroke-linecap="round" d="M8 3.5v3m8-3v3M3.5 9.5h17" />
                            </svg>
                            <div class="min-w-0">
                                <span class="block text-[9px] font-semibold tracking-[0.07em] uppercase text-white/60">DIAS E HORÁRIO</span>
                                <span class="block truncate text-[13px] font-semibold text-white">{{ $rotinaBusca['dias_horario'] }}</span>
                            </div>
                        </button>

                        <button type="button"
                                data-open-modal="filtros"
                                class="relative flex h-[46px] shrink-0 items-center gap-2 rounded-[14px] bg-[#285442] px-3.5 text-[13px] font-medium text-white transition hover:bg-[#2f614d]">
                            <svg class="h-4 w-4 text-white/85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" d="M4 7h10M18 7h2M4 12h4m4 0h8M4 17h12m4 0h0" />
                                <circle cx="16" cy="7" r="2" />
                                <circle cx="10" cy="12" r="2" />
                                <circle cx="18" cy="17" r="2" />
                            </svg>
                            <span>Filtros</span>
                            <span id="filtros-active-indicator" class="{{ $filtrosBusca['genero'] !== 'Sem preferência' ? '' : 'hidden' }} h-2 w-2 rounded-full bg-[#d7ef8f]"></span>
                        </button>

                        <button id="btn-hero-buscar"
                                type="submit"
                                aria-label="Buscar caronas compatíveis"
                                class="flex h-[46px] w-[46px] shrink-0 items-center justify-center rounded-full bg-[#d7ef8f] text-[#153f2e] shadow-xs transition hover:brightness-95 active:scale-95">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <circle cx="11" cy="11" r="6.5" />
                                <path stroke-linecap="round" d="M16 16l4.2 4.2" />
                            </svg>
                        </button>
                    </div>
                </form>
            </section>

            {{-- Lista "Rotas para o semestre" --}}
            <section class="mt-7 lg:col-span-7 lg:mt-0" aria-label="Rotas compatíveis para o semestre">
                <div class="flex items-end justify-between gap-3">
                    <div>
                        <h2 class="text-[18px] leading-snug font-bold tracking-[-0.01em] text-[#121d17]">
                            Rotas para o semestre
                        </h2>
                        <p class="mt-0.5 text-[13px] text-[#7a867f]">
                            @if($filtrosBusca['ativo'])
                                {{ count($caronas) }} {{ count($caronas) === 1 ? 'rota encontrada' : 'rotas encontradas' }} para sua busca
                            @else
                                Rotinas compatíveis com a sua
                            @endif
                        </p>
                    </div>

                    @if($filtrosBusca['ativo'])
                        <a href="{{ route('home') }}"
                           class="pb-0.5 text-[13px] font-bold text-[#1f5c42] transition hover:underline">
                            Limpar busca
                        </a>
                    @else
                        <button id="btn-ver-todas-rotas"
                                type="button"
                                class="pb-0.5 text-[13px] font-bold text-[#1f5c42] transition hover:underline">
                            Ver todas
                        </button>
                    @endif
                </div>

                <div class="mt-4 space-y-3.5">
                    @foreach($caronas as $carona)
                        <article data-ride-card
                                 data-id="{{ $carona['id_carona'] }}"
                                 data-motorista="{{ $carona['motorista'] }}"
                                 data-iniciais="{{ $carona['iniciais'] }}"
                                 data-avatar-bg="{{ $carona['avatar_bg'] }}"
                                 data-avatar-cor="{{ $carona['avatar_cor'] }}"
                                 data-avaliacao="{{ $carona['avaliacao'] }}"
                                 data-avaliacao-texto="{{ $carona['avaliacao_formatada'] }}"
                                 data-genero="{{ $carona['genero'] }}"
                                 data-curso="{{ $carona['curso'] }}"
                                 data-horario="{{ $carona['horario'] }}"
                                 data-origem="{{ $carona['origem'] }}"
                                 data-destino="{{ $carona['destino'] }}"
                                 data-veiculo="{{ $carona['veiculo'] }}"
                                 data-vagas="{{ $carona['vagas'] }}"
                                 data-preco="{{ $carona['preco'] }}"
                                 data-destaque="{{ $carona['destaque_inicial'] ? '1' : '0' }}"
                                 class="uni-card p-[18px] transition hover:border-[#b8d0c1] hover:shadow-sm {{ $carona['destaque_inicial'] ? '' : 'hidden' }}"
                                 role="button"
                                 tabindex="0">
                            {{-- Topo do Card: Avatar + Nome/Avaliação + Horário --}}
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-[46px] w-[46px] shrink-0 items-center justify-center rounded-[14px] text-[15px] font-semibold"
                                     style="background-color: {{ $carona['avatar_bg'] }}; color: {{ $carona['avatar_cor'] }};">
                                    {{ $carona['iniciais'] }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h3 class="truncate text-[15.5px] font-bold text-[#121d17]">
                                        {{ $carona['motorista'] }}
                                    </h3>
                                    <div class="mt-0.5 flex items-center gap-1 text-[12.5px] text-[#7a867f]">
                                        <svg class="h-3.5 w-3.5 fill-[#f59e0b] text-[#f59e0b]" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.18 3.63a1 1 0 00.95.69h3.817c.969 0 1.371 1.24.588 1.81l-3.088 2.244a1 1 0 00-.364 1.118l1.18 3.63c.3.921-.755 1.688-1.54 1.118l-3.088-2.244a1 1 0 00-1.176 0l-3.088 2.244c-.784.57-1.838-.197-1.539-1.118l1.18-3.63a1 1 0 00-.364-1.118L2.52 9.057c-.783-.57-.38-1.81.588-1.81h3.817a1 1 0 00.95-.69l1.18-3.63z" />
                                        </svg>
                                        <span>{{ $carona['avaliacao_formatada'] }} · {{ $carona['verificado'] ? 'Verificado' : 'Acadêmico' }}</span>
                                    </div>
                                </div>

                                <span class="shrink-0 rounded-[10px] bg-[#edf5e9] px-3 py-1.5 text-[13.5px] font-bold text-[#1f5c42]">
                                    {{ $carona['horario'] }}
                                </span>
                            </div>

                            {{-- Tag da Rota Fixa --}}
                            <div class="mt-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-[8px] bg-[#f0f4e6] px-2.5 py-1 text-[11.5px] font-semibold text-[#335c45]">
                                    <svg class="h-3.5 w-3.5 text-[#335c45]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3.5" y="5" width="17" height="15" rx="2" />
                                        <path stroke-linecap="round" d="M8 3.5v3m8-3v3M3.5 9.5h17" />
                                    </svg>
                                    {{ $carona['tag_rotina'] }}
                                </span>
                            </div>

                            {{-- Pontos de Embarque e Desembarque --}}
                            <div class="mt-3.5 flex items-stretch gap-3 pl-1">
                                <div class="flex flex-col items-center py-1">
                                    <span class="h-[9px] w-[9px] rounded-full border-2 border-[#2b694e] bg-white"></span>
                                    <span class="my-1 w-px flex-1 border-l-[1.5px] border-dashed border-[#cbd5cf]"></span>
                                    <span class="h-[8.5px] w-[8.5px] rounded-full bg-[#ff8a5c]"></span>
                                </div>
                                <div class="min-w-0 flex-1 space-y-2.5">
                                    <p class="truncate text-[13.5px] font-medium text-[#1e2b24]">{{ $carona['origem'] }}</p>
                                    <p class="truncate text-[13.5px] font-medium text-[#1e2b24]">{{ $carona['destino'] }}</p>
                                </div>
                            </div>

                            <div class="my-3.5 border-t border-[#eef2ef]"></div>

                            {{-- Rodapé: Vagas e Valor de Rateio --}}
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-1.5 text-[13px] font-medium text-[#6e7b74]">
                                    <svg class="h-4 w-4 text-[#6e7b74]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85">
                                        <circle cx="9" cy="8.5" r="3" />
                                        <path stroke-linecap="round" d="M3.5 18.5c1-2.6 3-4 5.5-4s4.5 1.4 5.5 4" />
                                        <circle cx="16.5" cy="9.5" r="2.3" />
                                        <path stroke-linecap="round" d="M15.5 14.8c1.9.3 3.4 1.5 4.2 3.5" />
                                    </svg>
                                    <span>{{ $carona['vagas'] }} {{ $carona['vagas'] === 1 ? 'vaga' : 'vagas' }}</span>
                                </div>

                                <div class="text-right">
                                    <span class="text-[16px] font-bold text-[#153f2e]">R$ {{ $carona['preco'] }}</span>
                                    <span class="text-[12px] text-[#8b9690]">/ pessoa</span>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    <div id="rotas-empty-state" class="uni-card {{ count($caronas) > 0 ? 'hidden' : '' }} p-6 text-center">
                        <p class="text-[15px] font-bold text-[#121d17]">Nenhuma rota encontrada com esses filtros</p>
                        <p class="mt-1 text-[13px] text-[#7a867f]">Tente ajustar a origem, o destino ou o gênero do condutor.</p>
                        <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
                            @if($filtrosBusca['ativo'])
                                <a href="{{ route('home') }}" class="rounded-xl bg-[#225e43] px-4 py-2 text-[13px] font-bold text-white">
                                    Limpar busca
                                </a>
                            @endif
                            <button type="button" data-open-modal="filtros" class="rounded-xl bg-[#e8f2e7] px-4 py-2 text-[13px] font-bold text-[#153f2e]">
                                Editar filtros
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- VISÃO 2: PERFIL DE CONDUTOR (img-002.png)                             --}}
    {{-- ===================================================================== --}}
    <div id="view-condutor" class="mt-5 {{ $modoInicial === 'condutor' ? '' : 'hidden' }}">
        <div class="lg:grid lg:grid-cols-12 lg:items-start lg:gap-8">
            <div class="space-y-3.5 lg:col-span-5">
                {{-- Card Verde Principal: Rota Fixa do Semestre --}}
                @if($rotaCondutor)
                    <section class="uni-hero-driver p-[22px] text-white" aria-label="Rota fixa cadastrada pelo condutor">
                        <div class="flex h-12 w-12 items-center justify-center rounded-[15px] bg-[#d8ef93] text-[#153f2e]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01M16.5 14.5h.01M6 12h12" />
                            </svg>
                        </div>

                        <p class="mt-5 text-[10.5px] font-semibold tracking-[0.085em] uppercase text-white/65">
                            {{ $rotaCondutor['semestre'] }}
                        </p>
                        <h2 class="mt-1 text-[23px] leading-tight font-bold text-white">
                            {{ $rotaCondutor['titulo'] }}
                        </h2>
                        <p id="condutor-origem-destino" class="mt-1.5 text-[13.5px] text-white/80">
                            {{ $rotaCondutor['origem_curta'] }}
                            <span class="mx-1.5 text-[#d8ef93]">→</span>
                            {{ $rotaCondutor['destino_curto'] }}
                        </p>

                        <div class="my-4 border-t border-white/12"></div>

                        {{-- Métricas: Recorrência | Vagas Fixas | Saída --}}
                        <div class="grid grid-cols-3">
                            <div class="border-r border-white/12 pr-3">
                                <p class="text-[16px] font-bold text-white">{{ $rotaCondutor['recorrencia'] }}</p>
                                <p class="mt-0.5 text-[11px] text-white/60">Recorrência</p>
                            </div>
                            <div class="border-r border-white/12 px-3">
                                <p id="condutor-vagas-fixas" class="text-[16px] font-bold text-white">
                                    {{ $rotaCondutor['vagas_ocupadas'] }} / {{ $rotaCondutor['vagas_totais'] }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-white/60">Vagas fixas</p>
                            </div>
                            <div class="pl-3">
                                <p id="condutor-horario-saida" class="text-[16px] font-bold text-white">{{ $rotaCondutor['horario_saida'] }}</p>
                                <p class="mt-0.5 text-[11px] text-white/60">Saída</p>
                            </div>
                        </div>

                        <button type="button"
                                data-edit-contrato
                                data-contrato-id="{{ $rotaCondutor['id_contrato'] }}"
                                data-action="{{ route('caronas.atualizar', $rotaCondutor['id_contrato']) }}"
                                data-origem="{{ $rotaCondutor['origem_curta'] }}"
                                data-destino="{{ $rotaCondutor['destino_curto'] }}"
                                data-vagas="{{ $rotaCondutor['vagas_disponiveis'] }}"
                                data-valor="{{ $rotaCondutor['valor_total_estimado'] }}"
                                data-data="{{ $rotaCondutor['data_carona'] }}"
                                data-km="{{ $rotaCondutor['total_percorrido'] }}"
                                class="mt-5 flex h-[46px] w-full items-center justify-center gap-1.5 rounded-[15px] bg-white text-[14px] font-bold text-[#153f2e] shadow-2xs transition hover:bg-[#f4f8f5]">
                            <span>Editar rota principal</span>
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 4.5L13 10l-5.5 5.5" />
                            </svg>
                        </button>
                    </section>
                @else
                    <section class="uni-hero-driver p-[22px] text-white" aria-label="Sem rota fixa cadastrada">
                        <p class="text-[10.5px] font-semibold tracking-[0.085em] uppercase text-white/65">PERFIL DE CONDUTOR</p>
                        <h2 class="mt-1 text-[21px] leading-tight font-bold text-white">Nenhuma rota fixa publicada</h2>
                        <p class="mt-2 text-[13px] text-white/80">Cadastre sua primeira rota para disponibilizar vagas aos colegas da sua instituição.</p>
                        <button type="button"
                                data-open-modal="criar-rota"
                                class="mt-5 flex h-[46px] w-full items-center justify-center gap-1.5 rounded-[15px] bg-white text-[14px] font-bold text-[#153f2e] shadow-2xs transition hover:bg-[#f4f8f5]">
                            <span>Criar rota do semestre</span>
                        </button>
                    </section>
                @endif

                {{-- Atalho "Criar nova rota fixa" --}}
                <button type="button"
                        data-open-modal="criar-rota"
                        class="uni-card flex w-full items-center gap-3.5 p-4 text-left transition hover:border-[#b8d0c1]">
                    <span class="flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-[12px] bg-[#eaf4e8] text-[#225e43]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-[14.5px] font-bold text-[#121d17]">Criar nova rota fixa</span>
                        <span class="mt-0.5 block truncate text-[12.5px] text-[#7a867f]">Defina origem, destino, vagas e valor</span>
                    </span>
                    <svg class="h-4.5 w-4.5 shrink-0 text-[#8b9690]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 4.5L13 10l-5.5 5.5" />
                    </svg>
                </button>

                {{-- Lista de Contratos Coletivos do Condutor (Editar / Excluir) --}}
                @if(count($contratosCondutor) > 0)
                    <section class="uni-card p-4" aria-label="Meus contratos coletivos">
                        <div class="flex items-center justify-between">
                            <h3 class="text-[14.5px] font-bold text-[#121d17]">Meus contratos coletivos</h3>
                            <span class="rounded-full bg-[#edf5e7] px-2.5 py-0.5 text-[11px] font-bold text-[#1f5c42]">
                                {{ count($contratosCondutor) }}
                            </span>
                        </div>

                        <div class="mt-3 space-y-2.5">
                            @foreach($contratosCondutor as $contrato)
                                <div class="rounded-[14px] border border-[#e4eae6] bg-[#f8faf8] p-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0 flex-1">
                                            <p class="text-[10.5px] font-bold tracking-wider uppercase text-[#6e7b74]">
                                                Contrato #{{ $contrato['id_contrato'] }} · {{ $contrato['vagas_disponiveis'] }} {{ $contrato['vagas_disponiveis'] === 1 ? 'vaga' : 'vagas' }}
                                            </p>
                                            <p class="mt-0.5 truncate text-[13px] font-bold text-[#121d17]">
                                                {{ $contrato['origem_curta'] }} → {{ $contrato['destino_curto'] }}
                                            </p>
                                            <p class="mt-0.5 text-[11.5px] text-[#6e7b74]">
                                                Total: R$ {{ $contrato['valor_total_formatado'] }} · Data: {{ $contrato['data_carona'] }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-2.5 flex items-center gap-2">
                                        <button type="button"
                                                data-edit-contrato
                                                data-contrato-id="{{ $contrato['id_contrato'] }}"
                                                data-action="{{ route('caronas.atualizar', $contrato['id_contrato']) }}"
                                                data-origem="{{ $contrato['origem_curta'] }}"
                                                data-destino="{{ $contrato['destino_curto'] }}"
                                                data-vagas="{{ $contrato['vagas_disponiveis'] }}"
                                                data-valor="{{ $contrato['valor_total_estimado'] }}"
                                                data-data="{{ $contrato['data_carona'] }}"
                                                data-km="{{ $contrato['total_percorrido'] }}"
                                                class="rounded-[10px] border border-[#dce3df] bg-white px-3 py-1.5 text-[12px] font-semibold text-[#153f2e] transition hover:bg-[#edf5e7]">
                                            Editar
                                        </button>
                                        <form method="POST"
                                              action="{{ route('caronas.excluir', $contrato['id_contrato']) }}"
                                              onsubmit="return confirm('Deseja excluir o contrato coletivo #{{ $contrato['id_contrato'] }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-[10px] border border-[#f4c2af] bg-[#fff2ed] px-3 py-1.5 text-[12px] font-semibold text-[#b84221] transition hover:bg-[#ffe8df]">
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            {{-- Seção "Solicitações" --}}
            <section class="mt-7 lg:col-span-7 lg:mt-0" aria-label="Solicitações de carona pendentes">
                <h2 class="text-[18px] font-bold text-[#121d17]">Solicitações</h2>
                <p id="condutor-solicitacoes-contador" class="mt-0.5 text-[13px] text-[#7a867f]">
                    {{ count($solicitacoes) }} {{ count($solicitacoes) === 1 ? 'pessoa aguardando resposta' : 'pessoas aguardando resposta' }}
                </p>

                <div class="mt-4 space-y-3.5">
                    @forelse($solicitacoes as $solicitacao)
                        <article data-request-card
                                 data-student-name="{{ $solicitacao['nome'] }}"
                                 class="uni-card p-[18px]">
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-[44px] w-[44px] shrink-0 items-center justify-center rounded-[14px] text-[14.5px] font-semibold"
                                     style="background-color: {{ $solicitacao['avatar_bg'] }}; color: {{ $solicitacao['avatar_cor'] }};">
                                    {{ $solicitacao['iniciais'] }}
                                </div>
                                <div>
                                    <h3 class="text-[15.5px] font-bold text-[#121d17]">{{ $solicitacao['nome'] }}</h3>
                                    <div class="mt-0.5 flex items-center gap-1 text-[12.5px] text-[#7a867f]">
                                        <svg class="h-3.5 w-3.5 fill-[#f59e0b] text-[#f59e0b]" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.18 3.63a1 1 0 00.95.69h3.817c.969 0 1.371 1.24.588 1.81l-3.088 2.244a1 1 0 00-.364 1.118l1.18 3.63c.3.921-.755 1.688-1.54 1.118l-3.088-2.244a1 1 0 00-1.176 0l-3.088 2.244c-.784.57-1.838-.197-1.539-1.118l1.18-3.63a1 1 0 00-.364-1.118L2.52 9.057c-.783-.57-.38-1.81.588-1.81h3.817a1 1 0 00.95-.69l1.18-3.63z" />
                                        </svg>
                                        <span>{{ $solicitacao['avaliacao'] }} · {{ $solicitacao['curso'] }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3.5 rounded-[12px] bg-[#f4f7f5] px-3.5 py-3 text-[13px] leading-relaxed text-[#4a5750]">
                                {{ $solicitacao['texto_antes'] }}<strong class="font-bold text-[#1e2b24]">{{ $solicitacao['texto_destaque'] }}</strong>{{ $solicitacao['texto_depois'] }}
                            </div>

                            <div data-request-buttons class="mt-3.5 grid grid-cols-12 gap-2.5">
                                <button type="button"
                                        data-request-action="decline"
                                        class="col-span-5 h-[44px] rounded-[13px] border border-[#dce3df] bg-white text-[13.5px] font-bold text-[#1e2b24] transition hover:bg-[#f6f8f7]">
                                    Recusar
                                </button>
                                <button type="button"
                                        data-request-action="accept"
                                        class="col-span-7 flex h-[44px] items-center justify-center gap-1.5 rounded-[13px] bg-[#205d42] text-[13.5px] font-bold text-white transition hover:bg-[#194b35]">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5l3.5 3.5 7.5-8" />
                                    </svg>
                                    <span>Aceitar</span>
                                </button>
                            </div>
                        </article>
                    @empty
                        <div class="uni-card p-5 text-center">
                            <p class="text-[14px] font-bold text-[#121d17]">Nenhuma solicitação pendente</p>
                            <p class="mt-1 text-[12.5px] text-[#7a867f]">Quando passageiros solicitarem vaga nas suas rotas, eles aparecerão aqui.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection

@push('modals')
    @include('partials.modals.filtros')
    @include('partials.modals.criar-rota')
    @include('partials.modals.editar-rota')
    @include('partials.modals.detalhes-carona')
@endpush

