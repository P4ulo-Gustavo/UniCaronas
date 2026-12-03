{{-- Janela Sobreposta: Cadastrar Veículo (fiel ao img-006.png, pág. 15) --}}
<div id="modal-cadastrar-veiculo" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-cadastrar-veiculo" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p class="uni-eyebrow">PERFIL DE CONDUTOR</p>
                <h2 id="titulo-modal-cadastrar-veiculo" class="mt-0.5 text-[22px] font-bold tracking-[-0.015em] text-[#121d17]">
                    Cadastrar veículo
                </h2>
            </div>

            <button type="button"
                    data-close-modal
                    data-return-modal="meus-veiculos"
                    aria-label="Fechar janela"
                    class="flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-full bg-[#eff3f0] text-[#4a5750] transition hover:bg-[#e3e9e5]">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M5.5 5.5l9 9m0-9l-9 9" />
                </svg>
            </button>
        </div>

        {{-- Aviso Âmbar: Validação Obrigatória --}}
        <div class="mt-5 flex items-start gap-3 rounded-[16px] bg-[#fff4e6] px-4 py-3.5">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#8c5820]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3.5v5.2c0 4.6-2.9 8.2-7 9.8-4.1-1.6-7-5.2-7-9.8V6.5L12 3z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.2l2 2 4-4.2" />
            </svg>
            <div>
                <p class="text-[13px] font-bold text-[#6e4212]">Validação obrigatória</p>
                <p class="mt-0.5 text-[11.5px] leading-relaxed text-[#8a6236]">
                    Os documentos serão analisados antes do veículo ser liberado para novas rotas.
                </p>
            </div>
        </div>

        @if(($usuario['id_motorista'] ?? null) === null)
            <div class="mt-4 rounded-[16px] border border-[#f2d9b6] bg-[#fff4e6] px-4 py-3 text-[12.5px] font-medium text-[#6e4212]">
                Para cadastrar um veículo, primeiro informe sua CNH em <strong>Meu perfil → Atualizar dados da conta</strong>.
            </div>
        @endif

        <form id="form-cadastrar-veiculo" method="POST" action="{{ route('veiculos.criar') }}" class="mt-4">
            @csrf

            {{-- Campos Fabricante, Modelo, Cor, Ano e Placa --}}
            <div class="divide-y divide-[#eef2ef] rounded-[18px] border border-[#dce3df] bg-white">
                <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                    <div class="px-4 py-3.5">
                        <label for="veiculo-fabricante" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">FABRICANTE</label>
                        <input id="veiculo-fabricante"
                               name="fabricante"
                               type="text"
                               required
                               maxlength="50"
                               value="{{ old('fabricante', '') }}"
                               placeholder="Ex: Chevrolet"
                               class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>

                    <div class="px-4 py-3.5">
                        <label for="veiculo-modelo" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">MODELO</label>
                        <input id="veiculo-modelo"
                               name="modelo"
                               type="text"
                               required
                               maxlength="50"
                               value="{{ old('modelo', '') }}"
                               placeholder="Ex: Onix"
                               class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 px-4 py-3.5">
                    <div class="min-w-0 flex-1">
                        <label for="veiculo-cor" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">COR</label>
                        <input id="veiculo-cor"
                               name="cor"
                               type="text"
                               required
                               maxlength="30"
                               value="{{ old('cor', '') }}"
                               placeholder="Ex: Prata"
                               class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                    <div class="flex items-center justify-between gap-2 px-4 py-3.5">
                        <div class="min-w-0 flex-1">
                            <label for="veiculo-ano" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">ANO</label>
                            <input id="veiculo-ano"
                                   name="ano"
                                   type="number"
                                   min="1995"
                                   max="2027"
                                   required
                                   value="{{ old('ano', date('Y')) }}"
                                   class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 px-4 py-3.5">
                        <div class="min-w-0 flex-1">
                            <label for="veiculo-placa" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">PLACA</label>
                            <input id="veiculo-placa"
                                   name="placa"
                                   type="text"
                                   maxlength="8"
                                   required
                                   value="{{ old('placa', '') }}"
                                   placeholder="Ex: DEF-4G56"
                                   class="mt-0.5 w-full text-[14px] font-semibold uppercase text-[#121d17] focus:outline-none" />
                        </div>
                    </div>
                </div>
            </div>

            {{-- Upload de CRLV --}}
            <div class="mt-5">
                <p class="text-[10.5px] font-semibold tracking-[0.08em] uppercase text-[#7a867f]">
                    DOCUMENTOS DO VEÍCULO
                </p>

                <label for="input-crlv-arquivo"
                       class="mt-2.5 flex cursor-pointer items-center gap-3.5 rounded-[16px] border-[1.5px] border-dashed border-[#9cb7a6] bg-white px-4 py-3.5 transition hover:bg-[#f6faf7]">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[11px] bg-[#eaf4e8] text-[#1f5c42]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                        </svg>
                    </span>

                    <span class="min-w-0 flex-1">
                        <span id="crlv-label-titulo" class="block truncate text-[13.5px] font-bold text-[#121d17]">
                            Adicionar CRLV
                        </span>
                        <span id="crlv-label-sub" class="mt-0.5 block truncate text-[11.5px] text-[#7a867f]">
                            PDF, JPG ou PNG · máximo 10 MB
                        </span>
                    </span>

                    <svg class="h-4 w-4 shrink-0 text-[#8b9690]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 4.5L13 10l-5.5 5.5" />
                    </svg>
                    <input id="input-crlv-arquivo" type="file" accept=".pdf,.jpg,.jpeg,.png" class="sr-only" />
                </label>
            </div>

            <button type="submit"
                    @disabled(($usuario['id_motorista'] ?? null) === null)
                    class="mt-6 flex h-[52px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#194b35] disabled:cursor-not-allowed disabled:opacity-50">
                Cadastrar veículo
            </button>
        </form>
    </div>
</div>

