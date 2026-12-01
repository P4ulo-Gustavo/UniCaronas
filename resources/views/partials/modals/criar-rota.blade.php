{{-- Janela Sobreposta: Criar Rota Fixa (fiel ao img-004.png, pág. 13) --}}
<div id="modal-criar-rota" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-criar-rota" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p class="uni-eyebrow">SEMESTRE 2025.1</p>
                <h2 id="titulo-modal-criar-rota" class="mt-0.5 text-[22px] font-bold tracking-[-0.015em] text-[#121d17]">
                    Criar rota fixa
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

        {{-- Origem e Destino Agrupados --}}
        <div class="mt-5 divide-y divide-[#eef2ef] rounded-[18px] border border-[#dce3df] bg-white">
            <div class="flex items-center gap-3 px-4 py-3.5">
                <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
                <div class="min-w-0 flex-1">
                    <label for="criar-rota-origem" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">ORIGEM</label>
                    <input id="criar-rota-origem"
                           type="text"
                           value="Residencial Alameda"
                           class="mt-0.5 w-full truncate text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                </div>
                <svg class="h-4 w-4 shrink-0 text-[#8b9690]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 4.5L13 10l-5.5 5.5" />
                </svg>
            </div>

            <div class="flex items-center gap-3 px-4 py-3.5">
                <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
                <div class="min-w-0 flex-1">
                    <label for="criar-rota-destino" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">DESTINO</label>
                    <input id="criar-rota-destino"
                           type="text"
                           value="Campus Central · UniCentro"
                           class="mt-0.5 w-full truncate text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                </div>
                <svg class="h-4 w-4 shrink-0 text-[#8b9690]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 4.5L13 10l-5.5 5.5" />
                </svg>
            </div>
        </div>

        {{-- Dias da Rotina (S T Q Q S) --}}
        <div class="mt-5">
            <p class="text-[13px] font-semibold text-[#1e2b24]">Dias da rotina</p>
            <div class="mt-2.5 grid grid-cols-5 gap-2">
                <button type="button" data-routine-day="seg" class="uni-day-btn is-selected">S</button>
                <button type="button" data-routine-day="ter" class="uni-day-btn is-selected">T</button>
                <button type="button" data-routine-day="qua" class="uni-day-btn is-selected">Q</button>
                <button type="button" data-routine-day="qui" class="uni-day-btn is-selected">Q</button>
                <button type="button" data-routine-day="sex" class="uni-day-btn is-selected">S</button>
            </div>
        </div>

        {{-- Partida e Vagas Fixas (RN06 máx. 4 vagas) --}}
        <div class="mt-4 grid grid-cols-2 gap-2.5">
            <div class="flex items-center gap-3 rounded-[16px] border border-[#dce3df] bg-white px-3.5 py-3">
                <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <circle cx="12" cy="12" r="8.5" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5v5l3 1.8" />
                </svg>
                <div class="min-w-0 flex-1">
                    <label for="criar-rota-partida" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">PARTIDA</label>
                    <input id="criar-rota-partida"
                           type="text"
                           value="07:30"
                           class="mt-0.5 w-full text-[14.5px] font-bold text-[#121d17] focus:outline-none" />
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-[16px] border border-[#dce3df] bg-white px-3.5 py-3">
                <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <circle cx="9" cy="8.5" r="3" />
                    <path stroke-linecap="round" d="M3.5 18.5c1-2.6 3-4 5.5-4s4.5 1.4 5.5 4" />
                    <circle cx="16.5" cy="9.5" r="2.3" />
                    <path stroke-linecap="round" d="M15.5 14.8c1.9.3 3.4 1.5 4.2 3.5" />
                </svg>
                <div class="min-w-0 flex-1">
                    <label for="criar-rota-vagas" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">VAGAS FIXAS</label>
                    <select id="criar-rota-vagas" class="mt-0.5 w-full bg-transparent text-[14.5px] font-bold text-[#121d17] focus:outline-none">
                        <option value="1">1 de 4</option>
                        <option value="2" selected>2 de 4</option>
                        <option value="3">3 de 4</option>
                        <option value="4">4 de 4</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Rateio por Trajeto (RN02) --}}
        <div class="mt-4 flex items-center justify-between gap-3 rounded-[16px] bg-[#eef5e7] px-4 py-3.5">
            <div>
                <p class="text-[9.5px] font-bold tracking-[0.07em] uppercase text-[#5c7863]">RATEIO POR TRAJETO</p>
                <p id="criar-rota-rateio-valor" class="mt-0.5 text-[15px] font-bold text-[#1f5c42]">
                    R$ 6,50 por pessoa
                </p>
                <p class="mt-0.5 text-[11.5px] text-[#6a8270]">
                    Cobrança apenas nos dias em que a carona ocorrer
                </p>
            </div>

            <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5l3.5 3.5 7.5-8" />
            </svg>
        </div>

        <button id="btn-publicar-rota"
                type="button"
                class="mt-6 flex h-[52px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#194b35]">
            Publicar para o semestre
        </button>
    </div>
</div>

