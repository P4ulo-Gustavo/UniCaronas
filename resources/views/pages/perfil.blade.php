@extends('layouts.app')

@section('title', 'UniCaronas — Meu perfil')

@section('content')
    {{-- Cabeçalho Superior (reconstruído 1:1 do fundo das telas img-005.png e img-006.png) --}}
    <header class="flex items-start justify-between gap-4">
        <div>
            <p class="uni-eyebrow">CONTA E SEGURANÇA</p>
            <h1 class="mt-0.5 text-[26px] leading-tight font-bold tracking-[-0.02em] text-[#121d17]">
                Meu perfil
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

    <div class="mt-5 lg:grid lg:grid-cols-12 lg:items-start lg:gap-8">
        <div class="space-y-4 lg:col-span-5">
            {{-- Card de Identificação do Estudante (fiel ao topo de img-005.png) --}}
            <section class="uni-card p-5" aria-label="Identificação do estudante">
                <div class="flex items-center gap-3.5">
                    <div class="flex h-[56px] w-[56px] shrink-0 items-center justify-center rounded-[16px] bg-[#ead8cc] text-[17px] font-bold text-[#7c4d34]">
                        {{ $usuario['iniciais'] }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <h2 class="truncate text-[17px] font-bold text-[#121d17]">{{ $usuario['nome'] }}</h2>
                        <p class="mt-0.5 truncate text-[12.5px] text-[#7a867f]">{{ $usuario['curso'] }}</p>
                        <span class="mt-2 inline-flex items-center gap-1 rounded-full bg-[#e3f1e5] px-2.5 py-0.5 text-[11px] font-semibold text-[#1f5c42]">
                            <span>✓</span>
                            <span>Vínculo institucional ativo</span>
                        </span>
                    </div>

                    <span class="shrink-0 rounded-[11px] bg-[#edf2ef] px-3 py-1.5 text-[12px] font-bold text-[#153f2e]">
                        Ativo
                    </span>
                </div>
            </section>

            {{-- Card Verde Escuro de Métricas: Avaliação | Caronas | Sinalizações (fiel ao img-005.png) --}}
            <section class="uni-hero-passenger p-5 text-white" aria-label="Indicadores de conduta e reputação">
                <div class="grid grid-cols-3 text-center">
                    <div class="border-r border-white/12 pr-2">
                        <div class="flex items-center justify-center gap-1">
                            <svg class="h-4 w-4 fill-[#f59e0b] text-[#f59e0b]" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.18 3.63a1 1 0 00.95.69h3.817c.969 0 1.371 1.24.588 1.81l-3.088 2.244a1 1 0 00-.364 1.118l1.18 3.63c.3.921-.755 1.688-1.54 1.118l-3.088-2.244a1 1 0 00-1.176 0l-3.088 2.244c-.784.57-1.838-.197-1.539-1.118l1.18-3.63a1 1 0 00-.364-1.118L2.52 9.057c-.783-.57-.38-1.81.588-1.81h3.817a1 1 0 00.95-.69l1.18-3.63z" />
                            </svg>
                            <span class="text-[20px] font-bold text-white">{{ $usuario['avaliacao'] }}</span>
                        </div>
                        <p class="mt-1 text-[11px] text-white/65">Avaliação</p>
                    </div>

                    <div class="border-r border-white/12 px-2">
                        <p class="text-[20px] font-bold text-white">{{ $usuario['total_caronas'] }}</p>
                        <p class="mt-1 text-[11px] text-white/65">Caronas</p>
                    </div>

                    <div class="pl-2">
                        <p class="text-[20px] font-bold text-[#d7ef8f]">{{ $usuario['sinalizacoes'] }}</p>
                        <p class="mt-1 text-[11px] text-white/65">Sinalizações</p>
                    </div>
                </div>
            </section>
        </div>

        {{-- Opções de Gestão de Condutor, Veículos e Dados Institucionais --}}
        <div class="mt-6 space-y-3.5 lg:col-span-7 lg:mt-0">
            <h2 class="text-[16.5px] font-bold text-[#121d17]">Perfil de condutor e documentos</h2>

            {{-- Abrir Janela Sobreposta "Meus veículos" (img-005.png) --}}
            <button type="button"
                    data-open-modal="meus-veiculos"
                    class="uni-card flex w-full items-center gap-3.5 p-4 text-left transition hover:border-[#b8d0c1]">
                <span class="flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-[12px] bg-[#eaf4e8] text-[#225e43]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01M16.5 14.5h.01M6 12h12" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-[14.5px] font-bold text-[#121d17]">Meus veículos</span>
                    <span class="mt-0.5 block truncate text-[12.5px] text-[#7a867f]">
                        @if(count($veiculos) > 0)
                            {{ $veiculos[0]['modelo'] }} · {{ $veiculos[0]['placa'] }} ({{ count($veiculos) }} cadastrado{{ count($veiculos) > 1 ? 's' : '' }})
                        @else
                            Nenhum veículo cadastrado no banco
                        @endif
                    </span>
                </span>
                <svg class="h-4.5 w-4.5 shrink-0 text-[#8b9690]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 4.5L13 10l-5.5 5.5" />
                </svg>
            </button>

            {{-- Abrir Janela Sobreposta "Cadastrar veículo" (img-006.png) --}}
            <button type="button"
                    data-open-modal="cadastrar-veiculo"
                    class="uni-card flex w-full items-center gap-3.5 p-4 text-left transition hover:border-[#b8d0c1]">
                <span class="flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-[12px] bg-[#f0f4f1] text-[#225e43]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                        <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                    </svg>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block text-[14.5px] font-bold text-[#121d17]">Cadastrar veículo</span>
                    <span class="mt-0.5 block truncate text-[12.5px] text-[#7a867f]">Adicione modelo, placa e CRLV para validação</span>
                </span>
                <svg class="h-4.5 w-4.5 shrink-0 text-[#8b9690]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 4.5L13 10l-5.5 5.5" />
                </svg>
            </button>

            {{-- Dados Acadêmicos e Endereço de Sincronização (Entidade Usuário) --}}
            <div class="uni-card p-4">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-bold tracking-wider uppercase text-[#8b9690]">Dados Institucionais (RF01 / RN01)</p>
                    <span class="rounded-full bg-[#edf5e7] px-2.5 py-0.5 text-[10.5px] font-bold text-[#1f5c42]">CNH {{ $usuario['num_cnh'] }}</span>
                </div>

                <dl class="mt-3 space-y-2.5 text-[13px]">
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#7a867f]">Instituição</dt>
                        <dd class="font-semibold text-[#121d17]">{{ $usuario['instituicao'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#7a867f]">E-mail institucional</dt>
                        <dd class="truncate font-semibold text-[#121d17]">{{ $usuario['email_institucional'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#7a867f]">Matrícula</dt>
                        <dd class="font-semibold text-[#121d17]">{{ $usuario['matricula'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#7a867f]">Endereço base</dt>
                        <dd class="text-right font-semibold text-[#121d17]">
                            {{ $usuario['endereco']['rua'] }}, {{ $usuario['endereco']['bairro'] }} · {{ $usuario['endereco']['municipio'] }}/{{ $usuario['endereco']['uf'] }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-4 grid grid-cols-1 gap-2.5 border-t border-[#eef2ef] pt-3.5 sm:grid-cols-2">
                    <button type="button"
                            data-open-modal="editar-perfil"
                            class="flex h-[42px] w-full items-center justify-center rounded-[13px] bg-[#225e43] text-[13px] font-bold text-white transition hover:bg-[#194b35] sm:col-span-2">
                        Atualizar dados da conta
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="flex h-[42px] w-full items-center justify-center rounded-[13px] border border-[#dce3df] bg-white text-[13px] font-bold text-[#1e2b24] transition hover:bg-[#f4f7f5]">
                            Sair da conta
                        </button>
                    </form>
                    <form method="POST"
                          action="{{ route('perfil.excluir') }}"
                          onsubmit="return confirm('Tem certeza que deseja excluir sua conta permanentemente? Todos os seus dados serão removidos.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="flex h-[42px] w-full items-center justify-center rounded-[13px] border border-[#f4c2af] bg-[#fff2ed] text-[13px] font-bold text-[#b84221] transition hover:bg-[#ffe8df]">
                            Excluir minha conta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('partials.modals.editar-perfil')
@endpush

