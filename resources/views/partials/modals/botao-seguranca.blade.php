{{-- Janela Sobreposta: Botão de Segurança (RF10) --}}
<div id="modal-botao-seguranca" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-seguranca" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold tracking-[0.08em] uppercase text-[#b84221]">PROTEÇÃO EM TEMPO REAL · RF10</p>
                <h2 id="titulo-modal-seguranca" class="mt-0.5 text-[22px] font-bold tracking-[-0.015em] text-[#121d17]">
                    Botão de Segurança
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

        <div class="mt-4 rounded-[16px] border border-[#f4c2af] bg-[#fff2ed] p-4">
            <p class="text-[13px] font-bold text-[#8f2e14]">Compartilhamento imediato de rota</p>
            <p class="mt-1 text-[12px] leading-relaxed text-[#a34429]">
                Ao acionar, sua localização GPS ao vivo, os dados do veículo ({{ $viagemEmAndamento['veiculo_resumo'] ?? 'Honda City · ABC-1D23' }}) e o horário previsto serão enviados imediatamente.
            </p>
        </div>

        <div class="mt-4 space-y-2.5">
            <label class="flex items-center justify-between rounded-[15px] border border-[#dce3df] bg-white px-4 py-3">
                <div>
                    <p class="text-[13.5px] font-bold text-[#121d17]">Segurança do Campus UniCentro / IFES</p>
                    <p class="text-[11.5px] text-[#7a867f]">Central 24h · Monitoramento da portaria</p>
                </div>
                <input type="checkbox" checked class="h-5 w-5 accent-[#b84221]" />
            </label>

            <label class="flex items-center justify-between rounded-[15px] border border-[#dce3df] bg-white px-4 py-3">
                <div>
                    <p class="text-[13.5px] font-bold text-[#121d17]">Contatos de Confiança (2)</p>
                    <p class="text-[11.5px] text-[#7a867f]">Helena Alves (Mãe) · Paulo Gustavo</p>
                </div>
                <input type="checkbox" checked class="h-5 w-5 accent-[#b84221]" />
            </label>
        </div>

        <button id="btn-confirmar-emergencia"
                type="button"
                class="mt-6 flex h-[52px] w-full items-center justify-center gap-2 rounded-[16px] bg-[#b84221] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#993519]">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3.5v5.2c0 4.6-2.9 8.2-7 9.8-4.1-1.6-7-5.2-7-9.8V6.5L12 3z" />
            </svg>
            <span>Compartilhar localização agora</span>
        </button>
    </div>
</div>

