{{-- Janela Sobreposta: Editar Contrato Coletivo --}}
<div id="modal-editar-rota" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-editar-rota" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p id="editar-rota-subtitulo" class="uni-eyebrow">ATUALIZAR CONTRATO COLETIVO</p>
                <h2 id="titulo-modal-editar-rota" class="mt-0.5 text-[22px] font-bold tracking-[-0.015em] text-[#121d17]">
                    Editar rota fixa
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

        <form id="form-editar-rota" method="POST" action="">
            @csrf
            @method('PUT')

            <div class="mt-5 divide-y divide-[#eef2ef] rounded-[18px] border border-[#dce3df] bg-white">
                <div class="flex items-center gap-3 px-4 py-3.5">
                    <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z" />
                        <circle cx="12" cy="10" r="2.5" />
                    </svg>
                    <div class="min-w-0 flex-1">
                        <label for="editar-rota-origem" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">ORIGEM</label>
                        <input id="editar-rota-origem"
                               name="origem"
                               type="text"
                               required
                               maxlength="150"
                               class="mt-0.5 w-full truncate text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="flex items-center gap-3 px-4 py-3.5">
                    <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z" />
                        <circle cx="12" cy="10" r="2.5" />
                    </svg>
                    <div class="min-w-0 flex-1">
                        <label for="editar-rota-destino" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">DESTINO</label>
                        <input id="editar-rota-destino"
                               name="destino"
                               type="text"
                               required
                               maxlength="150"
                               class="mt-0.5 w-full truncate text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5">
                <div class="flex items-center gap-3 rounded-[16px] border border-[#dce3df] bg-white px-3.5 py-3">
                    <div class="min-w-0 flex-1">
                        <label for="editar-rota-data" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">DATA DA CARONA</label>
                        <input id="editar-rota-data"
                               name="data"
                               type="date"
                               class="mt-0.5 w-full text-[13.5px] font-bold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-[16px] border border-[#dce3df] bg-white px-3.5 py-3">
                    <div class="min-w-0 flex-1">
                        <label for="editar-rota-vagas" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">VAGAS FIXAS</label>
                        <select id="editar-rota-vagas"
                                name="vagas_disponiveis"
                                required
                                class="mt-0.5 w-full bg-transparent text-[14.5px] font-bold text-[#121d17] focus:outline-none">
                            <option value="1">1 de 4</option>
                            <option value="2">2 de 4</option>
                            <option value="3">3 de 4</option>
                            <option value="4">4 de 4</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-3 grid grid-cols-2 gap-2.5">
                <div class="flex items-center gap-3 rounded-[16px] border border-[#dce3df] bg-white px-3.5 py-3">
                    <div class="min-w-0 flex-1">
                        <label for="editar-rota-valor" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">VALOR TOTAL (R$)</label>
                        <input id="editar-rota-valor"
                               name="valor_total_estimado"
                               type="number"
                               step="0.01"
                               min="0.01"
                               required
                               class="mt-0.5 w-full text-[14.5px] font-bold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-[16px] border border-[#dce3df] bg-white px-3.5 py-3">
                    <div class="min-w-0 flex-1">
                        <label for="editar-rota-km" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">DISTÂNCIA (KM)</label>
                        <input id="editar-rota-km"
                               name="total_percorrido"
                               type="number"
                               step="0.1"
                               min="0"
                               class="mt-0.5 w-full text-[14.5px] font-bold text-[#121d17] focus:outline-none" />
                    </div>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between gap-3 rounded-[16px] bg-[#eef5e7] px-4 py-3.5">
                <div>
                    <p class="text-[9.5px] font-bold tracking-[0.07em] uppercase text-[#5c7863]">RATEIO ESTIMADO</p>
                    <p id="editar-rota-rateio-valor" class="mt-0.5 text-[15px] font-bold text-[#1f5c42]">
                        R$ 0,00 por pessoa
                    </p>
                </div>
            </div>

            <button type="submit"
                    class="mt-6 flex h-[52px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#194b35]">
                Salvar alterações do contrato
            </button>
        </form>
    </div>
</div>

