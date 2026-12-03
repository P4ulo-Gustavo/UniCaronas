{{-- Janela Sobreposta: Busca por Filtros (fiel ao img-001.png, pág. 10) --}}
<div id="modal-filtros" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-filtros" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p class="uni-eyebrow">PERSONALIZE A BUSCA</p>
                <h2 id="titulo-modal-filtros" class="mt-0.5 text-[22px] font-bold tracking-[-0.015em] text-[#121d17]">
                    Filtros
                </h2>
            </div>

            <button type="button"
                    data-close-modal
                    aria-label="Fechar filtros"
                    class="flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-full bg-[#eff3f0] text-[#4a5750] transition hover:bg-[#e3e9e5]">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M5.5 5.5l9 9m0-9l-9 9" />
                </svg>
            </button>
        </div>

        {{-- Horário de partida --}}
        <div class="mt-6">
            <p class="text-[13px] font-semibold text-[#1e2b24]">Horário de partida</p>
            <div class="mt-2.5 flex items-center gap-3">
                <div class="flex-1">
                    <input id="filtro-hora-inicio"
                           type="text"
                           inputmode="numeric"
                           value="06:00"
                           aria-label="Horário inicial"
                           class="h-[48px] w-full rounded-[14px] border border-[#dce3df] bg-white text-center text-[14.5px] font-medium text-[#121d17] focus:border-[#225e43] focus:outline-none" />
                </div>

                <span class="shrink-0 text-[12.5px] text-[#8b9690]">até</span>

                <div class="flex-1">
                    <input id="filtro-hora-fim"
                           type="text"
                           inputmode="numeric"
                           value="09:00"
                           aria-label="Horário final"
                           class="h-[48px] w-full rounded-[14px] border border-[#dce3df] bg-white text-center text-[14.5px] font-medium text-[#121d17] focus:border-[#225e43] focus:outline-none" />
                </div>
            </div>
        </div>

        {{-- Avaliação mínima --}}
        <div class="mt-5">
            <p class="text-[13px] font-semibold text-[#1e2b24]">Avaliação mínima</p>
            <div class="mt-2.5 flex flex-wrap gap-2">
                <button type="button" data-filter-rating="0" class="uni-filter-chip">
                    <svg class="h-3.5 w-3.5 fill-[#f59e0b] text-[#f59e0b]" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.18 3.63a1 1 0 00.95.69h3.817c.969 0 1.371 1.24.588 1.81l-3.088 2.244a1 1 0 00-.364 1.118l1.18 3.63c.3.921-.755 1.688-1.54 1.118l-3.088-2.244a1 1 0 00-1.176 0l-3.088 2.244c-.784.57-1.838-.197-1.539-1.118l1.18-3.63a1 1 0 00-.364-1.118L2.52 9.057c-.783-.57-.38-1.81.588-1.81h3.817a1 1 0 00.95-.69l1.18-3.63z" />
                    </svg>
                    <span>Qualquer</span>
                </button>

                <button type="button" data-filter-rating="3" class="uni-filter-chip">
                    <svg class="h-3.5 w-3.5 fill-[#f59e0b] text-[#f59e0b]" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.18 3.63a1 1 0 00.95.69h3.817c.969 0 1.371 1.24.588 1.81l-3.088 2.244a1 1 0 00-.364 1.118l1.18 3.63c.3.921-.755 1.688-1.54 1.118l-3.088-2.244a1 1 0 00-1.176 0l-3.088 2.244c-.784.57-1.838-.197-1.539-1.118l1.18-3.63a1 1 0 00-.364-1.118L2.52 9.057c-.783-.57-.38-1.81.588-1.81h3.817a1 1 0 00.95-.69l1.18-3.63z" />
                    </svg>
                    <span>3+</span>
                </button>

                <button type="button" data-filter-rating="4" class="uni-filter-chip is-selected">
                    <svg class="h-3.5 w-3.5 fill-[#f59e0b] text-[#f59e0b]" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.18 3.63a1 1 0 00.95.69h3.817c.969 0 1.371 1.24.588 1.81l-3.088 2.244a1 1 0 00-.364 1.118l1.18 3.63c.3.921-.755 1.688-1.54 1.118l-3.088-2.244a1 1 0 00-1.176 0l-3.088 2.244c-.784.57-1.838-.197-1.539-1.118l1.18-3.63a1 1 0 00-.364-1.118L2.52 9.057c-.783-.57-.38-1.81.588-1.81h3.817a1 1 0 00.95-.69l1.18-3.63z" />
                    </svg>
                    <span>4+</span>
                </button>

                <button type="button" data-filter-rating="4.5" class="uni-filter-chip">
                    <svg class="h-3.5 w-3.5 fill-[#f59e0b] text-[#f59e0b]" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.18 3.63a1 1 0 00.95.69h3.817c.969 0 1.371 1.24.588 1.81l-3.088 2.244a1 1 0 00-.364 1.118l1.18 3.63c.3.921-.755 1.688-1.54 1.118l-3.088-2.244a1 1 0 00-1.176 0l-3.088 2.244c-.784.57-1.838-.197-1.539-1.118l1.18-3.63a1 1 0 00-.364-1.118L2.52 9.057c-.783-.57-.38-1.81.588-1.81h3.817a1 1 0 00.95-.69l1.18-3.63z" />
                    </svg>
                    <span>4,5+</span>
                </button>
            </div>
        </div>

        {{-- Gênero do condutor --}}
        @php($generoAtual = $filtrosBusca['genero'] ?? 'Sem preferência')
        <div class="mt-5">
            <p class="text-[13px] font-semibold text-[#1e2b24]">Gênero do condutor</p>
            <div class="mt-2.5 flex flex-wrap gap-2">
                <button type="button" data-filter-gender="Sem preferência" class="uni-filter-chip {{ $generoAtual === 'Sem preferência' ? 'is-selected' : '' }}">
                    Sem preferência
                </button>
                <button type="button" data-filter-gender="Feminino" class="uni-filter-chip {{ $generoAtual === 'Feminino' ? 'is-selected' : '' }}">
                    Feminino
                </button>
                <button type="button" data-filter-gender="Masculino" class="uni-filter-chip {{ $generoAtual === 'Masculino' ? 'is-selected' : '' }}">
                    Masculino
                </button>
            </div>
        </div>

        <button id="btn-aplicar-filtros"
                type="button"
                class="mt-7 flex h-[52px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#194b35]">
            Aplicar filtros
        </button>
    </div>
</div>

