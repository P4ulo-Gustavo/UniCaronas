{{-- Janela Sobreposta: Detalhes do Condutor e Solicitação de Carona (RF05) --}}
<div id="modal-detalhes-carona" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-detalhes" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p class="uni-eyebrow">MATCH DE ROTA COMPATÍVEL · RF05</p>
                <h2 id="titulo-modal-detalhes" class="mt-0.5 text-[21px] font-bold tracking-[-0.015em] text-[#121d17]">
                    Solicitar vaga
                </h2>
            </div>

            <button type="button"
                    data-close-modal
                    aria-label="Fechar detalhes"
                    class="flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-full bg-[#eff3f0] text-[#4a5750] transition hover:bg-[#e3e9e5]">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M5.5 5.5l9 9m0-9l-9 9" />
                </svg>
            </button>
        </div>

        {{-- Perfil do Condutor --}}
        <div class="mt-5 flex items-center gap-3.5 rounded-[18px] bg-[#f4f7f5] p-3.5">
            <div id="detalhe-avatar"
                 class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[14px] bg-[#d8e8f2] text-[15px] font-bold text-[#24506e]">
                <span id="detalhe-iniciais">CM</span>
            </div>
            <div class="min-w-0 flex-1">
                <h3 id="detalhe-motorista" class="truncate text-[15.5px] font-bold text-[#121d17]">Carlos Mendes</h3>
                <p id="detalhe-curso" class="truncate text-[12px] text-[#6e7b74]">Engenharia Civil · UFES</p>
            </div>
            <div class="shrink-0 text-right">
                <span class="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-1 text-[12px] font-bold text-[#121d17] shadow-2xs">
                    <span class="text-[#f59e0b]">★</span>
                    <span id="detalhe-avaliacao">4,9</span>
                </span>
            </div>
        </div>

        {{-- Trajeto e Veículo --}}
        <div class="mt-4 divide-y divide-[#eef2ef] rounded-[18px] border border-[#dce3df] bg-white">
            <div class="p-3.5">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-semibold tracking-wider uppercase text-[#8b9690]">TRAJETO E PARTIDA</span>
                    <span id="detalhe-horario" class="rounded-md bg-[#edf5e9] px-2 py-0.5 text-[12px] font-bold text-[#1f5c42]">07:40</span>
                </div>
                <p class="mt-1.5 text-[13.5px] font-semibold text-[#121d17]">
                    <span id="detalhe-origem">Jardim das Flores</span>
                    <span class="mx-1 text-[#225e43]">→</span>
                    <span id="detalhe-destino">UniCentro · Portão 2</span>
                </p>
            </div>

            <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                <div class="p-3.5">
                    <p class="text-[10px] font-semibold tracking-wider uppercase text-[#8b9690]">VEÍCULO VALIDADO</p>
                    <p id="detalhe-veiculo" class="mt-0.5 text-[12.5px] font-semibold text-[#121d17]">Honda City · Branco · ABC-1D23</p>
                </div>
                <div class="p-3.5">
                    <p class="text-[10px] font-semibold tracking-wider uppercase text-[#8b9690]">DISPONIBILIDADE</p>
                    <p id="detalhe-vagas" class="mt-0.5 text-[12.5px] font-semibold text-[#1f5c42]">2 vagas disponíveis</p>
                </div>
            </div>
        </div>

        {{-- Escolha de Frequência (Semestral ou Momentânea - RF05) --}}
        <div class="mt-4">
            <p class="text-[12.5px] font-semibold text-[#1e2b24]">Frequência do acordo</p>
            <div class="mt-2 grid grid-cols-2 gap-2">
                <button type="button" data-agreement-type="Semestral" class="uni-filter-chip is-selected">
                    Rota fixa semestral
                </button>
                <button type="button" data-agreement-type="Momentâneo" class="uni-filter-chip">
                    Carona momentânea
                </button>
            </div>
        </div>

        {{-- Rateio justo sem fins lucrativos (RN02) --}}
        <div class="mt-4 flex items-center justify-between rounded-[16px] bg-[#eef5e7] px-4 py-3">
            <div>
                <p class="text-[9.5px] font-bold tracking-wider uppercase text-[#5c7863]">DIVISÃO DE COMBUSTÍVEL (RN02)</p>
                <p class="text-[11.5px] text-[#5e7865]">Sem fins lucrativos · Calculado por KM</p>
            </div>
            <p id="detalhe-preco" class="text-[17px] font-bold text-[#153f2e]">R$ 6,50</p>
        </div>

        <button id="btn-confirmar-solicitacao"
                type="button"
                class="mt-5 flex h-[52px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#194b35]">
            Enviar solicitação de carona
        </button>
    </div>
</div>

