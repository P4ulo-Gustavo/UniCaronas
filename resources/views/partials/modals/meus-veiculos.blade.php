{{-- Janela Sobreposta: Meus Veículos (fiel ao img-005.png, pág. 14) --}}
<div id="modal-meus-veiculos" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-meus-veiculos" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p class="uni-eyebrow">PERFIL DE CONDUTOR</p>
                <h2 id="titulo-modal-meus-veiculos" class="mt-0.5 text-[22px] font-bold tracking-[-0.015em] text-[#121d17]">
                    Meus veículos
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

        {{-- Contador de Veículos Cadastrados --}}
        <div class="mt-5 flex items-center gap-3.5 rounded-[16px] bg-[#f0f4f1] p-3.5">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[11px] bg-white text-[#225e43] shadow-2xs">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.95">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01M16.5 14.5h.01M6 12h12" />
                </svg>
            </span>
            <div>
                <p id="contador-meus-veiculos" class="text-[13.5px] font-bold text-[#121d17]">
                    {{ count($veiculos) }} de 3 veículos cadastrados
                </p>
                <p class="mt-0.5 text-[11.5px] text-[#7a867f]">
                    Você pode vincular até três veículos ao seu perfil.
                </p>
            </div>
        </div>

        {{-- Lista de Veículos Salvos --}}
        <div id="lista-meus-veiculos" class="mt-3.5 space-y-3">
            @forelse($veiculos as $veiculo)
                <div data-vehicle-item="1" class="rounded-[20px] border border-[#dce3df] bg-white p-3.5">
                    <div class="flex gap-3.5">
                        {{-- Miniatura e Placa --}}
                        <div class="flex w-[108px] shrink-0 flex-col items-center justify-center rounded-[14px] bg-[#e3eae6] px-2 py-4">
                            <svg class="h-8 w-8 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01M16.5 14.5h.01M6 12h12" />
                            </svg>
                            <span class="mt-2.5 rounded-[7px] border border-[#cad4ce] bg-white px-2 py-0.5 text-[10.5px] font-bold tracking-wider text-[#121d17]">
                                {{ $veiculo['placa'] }}
                            </span>
                        </div>

                        {{-- Dados e Ações --}}
                        <div class="min-w-0 flex-1 py-0.5">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if($veiculo['validado'])
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#e3f1e5] px-2 py-0.5 text-[9.5px] font-bold tracking-wide text-[#1f5c42]">
                                        <span>✓</span>
                                        <span>VALIDADO</span>
                                    </span>
                                @endif

                                @if($veiculo['principal'])
                                    <span class="inline-flex items-center rounded-full bg-[#eef3e1] px-2 py-0.5 text-[9.5px] font-bold tracking-wide text-[#466138]">
                                        PRINCIPAL
                                    </span>
                                @endif
                            </div>

                            <h3 class="mt-2 text-[16px] font-bold text-[#121d17]">{{ $veiculo['modelo'] }}</h3>
                            <p class="text-[12px] text-[#7a867f]">
                                {{ $veiculo['cor'] }} · {{ $veiculo['ano'] }} · {{ $veiculo['lugares'] }}
                            </p>

                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="button"
                                        onclick="window.uniToast('Documentação em dia', 'CRLV 2026 e CNH validados e regulares (RF02).')"
                                        class="rounded-[10px] border border-[#dce3df] bg-white px-2.5 py-1.5 text-[11.5px] font-semibold text-[#1e2b24] transition hover:bg-[#f4f7f5]">
                                    Documentos
                                </button>
                                <form method="POST"
                                      action="{{ route('veiculos.excluir', $veiculo['id_carro']) }}"
                                      onsubmit="return confirm('Deseja excluir o veículo {{ $veiculo['placa'] }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-[10px] border border-[#f4c2af] bg-[#fff2ed] px-2.5 py-1.5 text-[11.5px] font-semibold text-[#b84221] transition hover:bg-[#ffe8df]">
                                        Excluir veículo
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-[20px] border border-[#dce3df] bg-white p-4 text-center">
                    <p class="text-[13px] text-[#7a867f]">Nenhum veículo cadastrado para este usuário.</p>
                </div>
            @endforelse
        </div>

        {{-- Status de Regularidade do Condutor --}}
        @if(($usuario['id_motorista'] ?? null) !== null && count($veiculos) > 0)
            <div class="mt-3.5 flex items-center gap-3 rounded-[16px] bg-[#edf5e7] px-4 py-3.5">
                <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5l3.5 3.5 7.5-8" />
                </svg>
                <div>
                    <p class="text-[13.5px] font-bold text-[#1f5c42]">Pronto para oferecer caronas</p>
                    <p class="mt-0.5 text-[11.5px] text-[#5e7865]">CNH e documentos do veículo estão válidos.</p>
                </div>
            </div>
        @else
            <div class="mt-3.5 flex items-center gap-3 rounded-[16px] bg-[#fff4e6] px-4 py-3.5">
                <div>
                    <p class="text-[13.5px] font-bold text-[#6e4212]">Cadastro de motorista incompleto</p>
                    <p class="mt-0.5 text-[11.5px] text-[#8a6236]">Cadastre sua CNH no perfil e adicione ao menos um veículo.</p>
                </div>
            </div>
        @endif

        {{-- Botão Tracejado: Adicionar Outro Veículo --}}
        <button type="button"
                data-open-modal="cadastrar-veiculo"
                class="mt-4 flex h-[50px] w-full items-center justify-center gap-2 rounded-[16px] border-[1.5px] border-dashed border-[#8eb09b] bg-transparent text-[13.5px] font-bold text-[#1f5c42] transition hover:bg-[#f2f7f3]">
            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
            </svg>
            <span>Adicionar outro veículo</span>
        </button>
    </div>
</div>

