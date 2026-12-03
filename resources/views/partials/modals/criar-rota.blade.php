{{-- Janela Sobreposta: Criar Rota Fixa (fiel ao img-004.png, pág. 13) --}}
<div id="modal-criar-rota" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-criar-rota" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p class="uni-eyebrow">CONTRATO COLETIVO</p>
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

        @if(($usuario['id_motorista'] ?? null) === null)
            <div class="mt-4 rounded-[16px] border border-[#f2d9b6] bg-[#fff4e6] px-4 py-3 text-[12.5px] font-medium text-[#6e4212]">
                Seu usuário está cadastrado apenas como passageiro. Para publicar uma carona, é necessário ter perfil de motorista com CNH cadastrada.
            </div>
        @endif

        <form id="form-criar-rota" method="POST" action="{{ route('caronas.criar') }}">
            @csrf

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
                               name="origem"
                               type="text"
                               required
                               maxlength="150"
                               value="{{ old('origem', $rotinaBusca['origem'] ?? '') }}"
                               placeholder="Ex: Laranjeiras, Serra"
                               class="mt-0.5 w-full truncate text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="flex items-center gap-3 px-4 py-3.5">
                    <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z" />
                        <circle cx="12" cy="10" r="2.5" />
                    </svg>
                    <div class="min-w-0 flex-1">
                        <label for="criar-rota-destino" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">DESTINO</label>
                        <input id="criar-rota-destino"
                               name="destino"
                               type="text"
                               required
                               maxlength="150"
                               value="{{ old('destino', $rotinaBusca['destino'] ?? '') }}"
                               placeholder="Ex: IFES - Campus Serra"
                               class="mt-0.5 w-full truncate text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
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

            {{-- Data da Carona e Vagas Fixas (RN06 máx. 4 vagas) --}}
            <div class="mt-4 grid grid-cols-2 gap-2.5">
                <div class="flex items-center gap-3 rounded-[16px] border border-[#dce3df] bg-white px-3.5 py-3">
                    <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <rect x="3.5" y="5" width="17" height="15.5" rx="2.5" />
                        <path stroke-linecap="round" d="M8 3.5v3m8-3v3M3.5 9.5h17" />
                    </svg>
                    <div class="min-w-0 flex-1">
                        <label for="criar-rota-data" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">DATA INICIAL</label>
                        <input id="criar-rota-data"
                               name="data"
                               type="date"
                               required
                               value="{{ old('data', date('Y-m-d')) }}"
                               class="mt-0.5 w-full text-[13.5px] font-bold text-[#121d17] focus:outline-none" />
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
                        <select id="criar-rota-vagas"
                                name="vagas_disponiveis"
                                required
                                class="mt-0.5 w-full bg-transparent text-[14.5px] font-bold text-[#121d17] focus:outline-none">
                            @foreach([1, 2, 3, 4] as $vagaOpcao)
                                <option value="{{ $vagaOpcao }}" @selected((int) old('vagas_disponiveis', 2) === $vagaOpcao)>{{ $vagaOpcao }} de 4</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Valor Total Estimado e Distância (km) --}}
            <div class="mt-3 grid grid-cols-2 gap-2.5">
                <div class="flex items-center gap-3 rounded-[16px] border border-[#dce3df] bg-white px-3.5 py-3">
                    <div class="min-w-0 flex-1">
                        <label for="criar-rota-valor" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">VALOR TOTAL (R$)</label>
                        <input id="criar-rota-valor"
                               name="valor_total_estimado"
                               type="number"
                               step="0.01"
                               min="0.01"
                               required
                               value="{{ old('valor_total_estimado', '26.00') }}"
                               class="mt-0.5 w-full text-[14.5px] font-bold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-[16px] border border-[#dce3df] bg-white px-3.5 py-3">
                    <div class="min-w-0 flex-1">
                        <label for="criar-rota-km" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">DISTÂNCIA (KM)</label>
                        <input id="criar-rota-km"
                               name="total_percorrido"
                               type="number"
                               step="0.1"
                               min="0"
                               value="{{ old('total_percorrido', '12.0') }}"
                               class="mt-0.5 w-full text-[14.5px] font-bold text-[#121d17] focus:outline-none" />
                    </div>
                </div>
            </div>

            {{-- Rateio por Trajeto (RN02) --}}
            <div class="mt-4 flex items-center justify-between gap-3 rounded-[16px] bg-[#eef5e7] px-4 py-3.5">
                <div>
                    <p class="text-[9.5px] font-bold tracking-[0.07em] uppercase text-[#5c7863]">RATEIO POR TRAJETO</p>
                    <p id="criar-rota-rateio-valor" class="mt-0.5 text-[15px] font-bold text-[#1f5c42]">
                        R$ 8,67 por pessoa
                    </p>
                    <p class="mt-0.5 text-[11.5px] text-[#6a8270]">
                        Valor total dividido entre motorista e passageiros
                    </p>
                </div>

                <svg class="h-5 w-5 shrink-0 text-[#225e43]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5l3.5 3.5 7.5-8" />
                </svg>
            </div>

            <button id="btn-publicar-rota"
                    type="submit"
                    @disabled(($usuario['id_motorista'] ?? null) === null)
                    class="mt-6 flex h-[52px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#194b35] disabled:cursor-not-allowed disabled:opacity-50">
                Publicar para o semestre
            </button>
        </form>
    </div>
</div>

