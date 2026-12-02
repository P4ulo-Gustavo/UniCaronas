{{-- Janela Sobreposta: Notificações Push (RF09) --}}
<div id="modal-notificacoes" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-notificacoes" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p class="uni-eyebrow">ALERTAS EM TEMPO REAL · RF09</p>
                <h2 id="titulo-modal-notificacoes" class="mt-0.5 text-[22px] font-bold tracking-[-0.015em] text-[#121d17]">
                    Notificações
                </h2>
            </div>

            <button type="button"
                    data-close-modal
                    aria-label="Fechar notificações"
                    class="flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-full bg-[#eff3f0] text-[#4a5750] transition hover:bg-[#e3e9e5]">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M5.5 5.5l9 9m0-9l-9 9" />
                </svg>
            </button>
        </div>

        <div class="mt-5 space-y-2.5">
            @forelse($notificacoes as $notif)
                <div class="rounded-[16px] border {{ $notif['nao_lida'] ? 'border-[#cfe3d4] bg-[#f3f9f4]' : 'border-[#e4eae6] bg-white' }} p-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[13.5px] font-bold text-[#121d17]">{{ $notif['titulo'] }}</p>
                        <span class="shrink-0 text-[11px] font-medium text-[#7a867f]">{{ $notif['tempo'] }}</span>
                    </div>
                    <p class="mt-1 text-[12px] leading-relaxed text-[#5a6860]">{{ $notif['descricao'] }}</p>
                </div>
            @empty
                <div class="rounded-[16px] border border-[#e4eae6] bg-white p-4 text-center text-[13px] text-[#7a867f]">
                    Nenhuma notificação pendente no momento.
                </div>
            @endforelse
        </div>

        <button type="button"
                data-close-modal
                class="mt-5 flex h-[48px] w-full items-center justify-center rounded-[15px] bg-[#edf2ef] text-[14px] font-bold text-[#153f2e] transition hover:bg-[#dfe8e2]">
            Fechar alertas
        </button>
    </div>
</div>

