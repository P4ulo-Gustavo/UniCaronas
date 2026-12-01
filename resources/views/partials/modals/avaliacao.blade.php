{{-- Janela Sobreposta: Avaliação entre Passageiro e Motorista (RF07 & RN04) --}}
<div id="modal-avaliacao" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-avaliacao" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p class="uni-eyebrow">CICLO DE VIAGEM CONCLUÍDO · RF07</p>
                <h2 id="titulo-modal-avaliacao" class="mt-0.5 text-[22px] font-bold tracking-[-0.015em] text-[#121d17]">
                    Avaliar viagem
                </h2>
            </div>

            <button type="button"
                    data-close-modal
                    aria-label="Fechar avaliação"
                    class="flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-full bg-[#eff3f0] text-[#4a5750] transition hover:bg-[#e3e9e5]">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M5.5 5.5l9 9m0-9l-9 9" />
                </svg>
            </button>
        </div>

        <p class="mt-3 text-[13.5px] text-[#6e7b74]">
            Como foi sua experiência na carona com <strong id="avaliacao-nome-alvo" class="font-bold text-[#121d17]">Carlos Mendes</strong> e demais participantes?
        </p>

        {{-- Seletor de 1 a 5 Estrelas --}}
        <div class="mt-5 flex items-center justify-center gap-3 rounded-[18px] bg-[#f8faf8] py-4">
            @for($s = 1; $s <= 5; $s++)
                <button type="button"
                        data-rating-star="{{ $s }}"
                        aria-label="{{ $s }} estrelas"
                        class="text-[#f59e0b] transition hover:scale-110">
                    <svg class="h-9 w-9 fill-current" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.18 3.63a1 1 0 00.95.69h3.817c.969 0 1.371 1.24.588 1.81l-3.088 2.244a1 1 0 00-.364 1.118l1.18 3.63c.3.921-.755 1.688-1.54 1.118l-3.088-2.244a1 1 0 00-1.176 0l-3.088 2.244c-.784.57-1.838-.197-1.539-1.118l1.18-3.63a1 1 0 00-.364-1.118L2.52 9.057c-.783-.57-.38-1.81.588-1.81h3.817a1 1 0 00.95-.69l1.18-3.63z" />
                    </svg>
                </button>
            @endfor
        </div>

        <div id="rn04-warning-box" class="mt-3 hidden rounded-[14px] bg-[#fff4e6] px-3.5 py-2.5 text-[11.5px] leading-relaxed text-[#8a6236]">
            <strong>Atenção (RN04):</strong> usuários que atingirem avaliações inferiores a 3 estrelas em suas 5 últimas caronas passam por análise administrativa.
        </div>

        <div class="mt-4">
            <label for="avaliacao-comentario" class="block text-[12.5px] font-semibold text-[#1e2b24]">
                Comentário opcional
            </label>
            <textarea id="avaliacao-comentario"
                      rows="3"
                      placeholder="Pontualidade, respeito no trajeto, conforto..."
                      class="mt-1.5 w-full rounded-[15px] border border-[#dce3df] bg-white p-3.5 text-[13.5px] text-[#121d17] placeholder-[#8b9690] focus:border-[#225e43] focus:outline-none"></textarea>
        </div>

        <button id="btn-enviar-avaliacao"
                type="button"
                class="mt-5 flex h-[52px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#194b35]">
            Confirmar avaliação
        </button>
    </div>
</div>

