document.addEventListener('DOMContentLoaded', () => {
    const toastContainer = document.getElementById('uni-toast-container');

    function showToast(title, subtitle = '', variant = 'success') {
        if (!toastContainer) {
            return;
        }

        const toast = document.createElement('div');
        const accentClass = variant === 'danger'
            ? 'border-[#f4c2af] bg-[#fff2ed] text-[#8f2e14]'
            : variant === 'warning'
                ? 'border-[#f2d9b6] bg-[#fff4e6] text-[#6e4212]'
                : 'border-[#cfe3d4] bg-[#153f2e] text-white';

        toast.className = `pointer-events-auto flex items-start gap-3 rounded-2xl border px-4 py-3.5 shadow-lg transition-all duration-300 translate-y-2 opacity-0 ${accentClass}`;
        toast.innerHTML = `
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full ${variant === 'success' ? 'bg-[#d7ef8f] text-[#153f2e]' : 'bg-white/80 text-current'}">
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5l3.5 3.5 7.5-8" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-[13.5px] font-bold leading-snug">${title}</p>
                ${subtitle ? `<p class="mt-0.5 text-[12px] opacity-85 leading-snug">${subtitle}</p>` : ''}
            </div>
        `;

        toastContainer.appendChild(toast);
        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-2', 'opacity-0');
        });

        setTimeout(() => {
            toast.classList.add('translate-y-2', 'opacity-0');
            setTimeout(() => toast.remove(), 260);
        }, 3600);
    }

    window.uniToast = showToast;

    // Sistema de Modais / Bottom Sheets sobrepostos
    function openModal(modalId) {
        document.querySelectorAll('.uni-modal-backdrop.is-open').forEach((openEl) => {
            if (openEl.id !== `modal-${modalId}`) {
                openEl.classList.remove('is-open');
                openEl.setAttribute('aria-hidden', 'true');
            }
        });

        const target = document.getElementById(`modal-${modalId}`);
        if (!target) {
            return;
        }

        target.classList.add('is-open');
        target.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeAllModals() {
        document.querySelectorAll('.uni-modal-backdrop.is-open').forEach((openEl) => {
            openEl.classList.remove('is-open');
            openEl.setAttribute('aria-hidden', 'true');
        });
        document.body.style.overflow = '';
    }

    window.openUniModal = openModal;
    window.closeUniModals = closeAllModals;

    document.addEventListener('click', (event) => {
        const openTrigger = event.target.closest('[data-open-modal]');
        if (openTrigger) {
            event.preventDefault();
            openModal(openTrigger.dataset.openModal);
            return;
        }

        const closeTrigger = event.target.closest('[data-close-modal]');
        if (closeTrigger) {
            event.preventDefault();
            const returnTo = closeTrigger.dataset.returnModal;
            closeAllModals();
            if (returnTo) {
                setTimeout(() => openModal(returnTo), 120);
            }
            return;
        }

        if (event.target.classList.contains('uni-modal-backdrop')) {
            closeAllModals();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAllModals();
        }
    });

    // Alternância de Papel: Passageiro / Condutor (RF11)
    const roleButtons = document.querySelectorAll('[data-role-switch]');
    const viewPassageiro = document.getElementById('view-passageiro');
    const viewCondutor = document.getElementById('view-condutor');
    const headerPassageiro = document.getElementById('header-home-passageiro');

    function setRoleMode(mode) {
        if (!viewPassageiro || !viewCondutor) {
            return;
        }

        roleButtons.forEach((btn) => {
            const active = btn.dataset.roleSwitch === mode;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        if (mode === 'condutor') {
            viewPassageiro.classList.add('hidden');
            viewCondutor.classList.remove('hidden');
            if (headerPassageiro) {
                headerPassageiro.classList.add('lg:flex');
            }
        } else {
            viewCondutor.classList.add('hidden');
            viewPassageiro.classList.remove('hidden');
        }

        const url = new URL(window.location.href);
        if (mode === 'condutor') {
            url.searchParams.set('modo', 'condutor');
        } else {
            url.searchParams.delete('modo');
        }
        window.history.replaceState({}, '', url);
    }

    roleButtons.forEach((btn) => {
        btn.addEventListener('click', () => setRoleMode(btn.dataset.roleSwitch));
    });

    // Busca por Filtros Avançados (RF04 - img-001.png)
    const rideCards = Array.from(document.querySelectorAll('[data-ride-card]'));
    const filterTimeStart = document.getElementById('filtro-hora-inicio');
    const filterTimeEnd = document.getElementById('filtro-hora-fim');
    const filterSubmitBtn = document.getElementById('btn-aplicar-filtros');
    const toggleAllRidesBtn = document.getElementById('btn-ver-todas-rotas');
    const emptyRidesState = document.getElementById('rotas-empty-state');
    const activeFiltersDot = document.getElementById('filtros-active-indicator');
    const searchOriginInput = document.getElementById('input-rotina-origem');
    const searchDestInput = document.getElementById('input-rotina-destino');
    const heroSearchBtn = document.getElementById('btn-hero-buscar');

    let filterState = {
        minRating: 4.0,
        gender: 'Sem preferência',
        showAll: false,
        appliedOnce: false,
    };

    function timeToMinutes(hhmm) {
        if (!hhmm || !hhmm.includes(':')) {
            return 0;
        }
        const [h, m] = hhmm.split(':').map(Number);
        return (h * 60) + m;
    }

    function computeMatchingRides() {
        if (!rideCards.length) {
            return [];
        }

        const startMins = timeToMinutes(filterTimeStart ? filterTimeStart.value : '06:00');
        const endMins = timeToMinutes(filterTimeEnd ? filterTimeEnd.value : '09:00');

        return rideCards.filter((card) => {
            const rideMins = timeToMinutes(card.dataset.horario || '07:30');
            const rating = parseFloat(card.dataset.avaliacao || '5');
            const gender = card.dataset.genero || '';

            const timeOk = rideMins >= startMins && rideMins <= endMins;
            const ratingOk = rating >= filterState.minRating;
            const genderOk = filterState.gender === 'Sem preferência' || gender === filterState.gender;

            return timeOk && ratingOk && genderOk;
        });
    }

    function updateFilterButtonLabel() {
        if (!filterSubmitBtn || !rideCards.length) {
            return;
        }
        const matches = computeMatchingRides();
        const count = matches.length;
        filterSubmitBtn.textContent = count === 1 ? 'Mostrar 1 carona' : `Mostrar ${count} caronas`;
    }

    function renderRideList() {
        if (!rideCards.length) {
            return;
        }

        const matchingSet = new Set(computeMatchingRides());
        let visibleCount = 0;

        rideCards.forEach((card) => {
            const isMatch = matchingSet.has(card);
            const isInitialHighlight = card.dataset.destaque === '1';
            const shouldShow = filterState.appliedOnce || filterState.showAll
                ? isMatch
                : (isMatch && isInitialHighlight);

            card.classList.toggle('hidden', !shouldShow);
            if (shouldShow) {
                visibleCount++;
            }
        });

        if (emptyRidesState) {
            emptyRidesState.classList.toggle('hidden', visibleCount > 0);
        }

        if (toggleAllRidesBtn) {
            toggleAllRidesBtn.textContent = (filterState.showAll || filterState.appliedOnce)
                ? `Mostrando ${visibleCount}`
                : 'Ver todas';
        }
    }

    document.querySelectorAll('[data-filter-rating]').forEach((chip) => {
        chip.addEventListener('click', () => {
            document.querySelectorAll('[data-filter-rating]').forEach((c) => c.classList.remove('is-selected'));
            chip.classList.add('is-selected');
            filterState.minRating = parseFloat(chip.dataset.filterRating || '0');
            updateFilterButtonLabel();
        });
    });

    document.querySelectorAll('[data-filter-gender]').forEach((chip) => {
        chip.addEventListener('click', () => {
            document.querySelectorAll('[data-filter-gender]').forEach((c) => c.classList.remove('is-selected'));
            chip.classList.add('is-selected');
            filterState.gender = chip.dataset.filterGender || 'Sem preferência';
            updateFilterButtonLabel();
        });
    });

    [filterTimeStart, filterTimeEnd].forEach((input) => {
        if (input) {
            input.addEventListener('input', updateFilterButtonLabel);
            input.addEventListener('change', updateFilterButtonLabel);
        }
    });

    if (filterSubmitBtn) {
        filterSubmitBtn.addEventListener('click', () => {
            filterState.appliedOnce = true;
            filterState.showAll = true;
            renderRideList();
            closeAllModals();
            if (activeFiltersDot) {
                activeFiltersDot.classList.remove('hidden');
            }
            const matches = computeMatchingRides();
            showToast(
                `${matches.length} ${matches.length === 1 ? 'carona compatível encontrada' : 'caronas compatíveis encontradas'}`,
                `Horário ${filterTimeStart?.value || '06:00'}–${filterTimeEnd?.value || '09:00'} · ${filterState.gender}`
            );
        });
    }

    if (toggleAllRidesBtn) {
        toggleAllRidesBtn.addEventListener('click', () => {
            filterState.showAll = !filterState.showAll;
            if (!filterState.showAll) {
                filterState.appliedOnce = false;
            }
            renderRideList();
        });
    }

    if (heroSearchBtn) {
        heroSearchBtn.addEventListener('click', () => {
            filterState.showAll = true;
            filterState.appliedOnce = true;
            renderRideList();
            const orig = searchOriginInput ? searchOriginInput.value : 'Residencial Alameda';
            const dest = searchDestInput ? searchDestInput.value : 'UniCentro';
            showToast('Match de rotina atualizado!', `${orig} → ${dest}`);
        });
    }

    updateFilterButtonLabel();
    renderRideList();

    // Detalhes da Carona & Solicitação de Vaga (RF05)
    rideCards.forEach((card) => {
        card.addEventListener('click', () => {
            const modal = document.getElementById('modal-detalhes-carona');
            if (!modal) {
                return;
            }

            document.getElementById('detalhe-iniciais').textContent = card.dataset.iniciais || 'CM';
            const avatarEl = document.getElementById('detalhe-avatar');
            avatarEl.style.backgroundColor = card.dataset.avatarBg || '#d8e8f2';
            avatarEl.style.color = card.dataset.avatarCor || '#24506e';

            document.getElementById('detalhe-motorista').textContent = card.dataset.motorista || '';
            document.getElementById('detalhe-avaliacao').textContent = card.dataset.avaliacaoTexto || '4,9';
            document.getElementById('detalhe-curso').textContent = card.dataset.curso || '';
            document.getElementById('detalhe-horario').textContent = card.dataset.horario || '';
            document.getElementById('detalhe-origem').textContent = card.dataset.origem || '';
            document.getElementById('detalhe-destino').textContent = card.dataset.destino || '';
            document.getElementById('detalhe-veiculo').textContent = card.dataset.veiculo || '';
            document.getElementById('detalhe-vagas').textContent = `${card.dataset.vagas} vagas disponíveis (máx. 4 · RN06)`;
            document.getElementById('detalhe-preco').textContent = `R$ ${card.dataset.preco}`;

            openModal('detalhes-carona');
        });
    });

    document.querySelectorAll('[data-agreement-type]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-agreement-type]').forEach((b) => b.classList.remove('is-selected'));
            btn.classList.add('is-selected');
        });
    });

    const btnConfirmarSolicitacao = document.getElementById('btn-confirmar-solicitacao');
    if (btnConfirmarSolicitacao) {
        btnConfirmarSolicitacao.addEventListener('click', () => {
            const motorista = document.getElementById('detalhe-motorista')?.textContent || 'Condutor';
            const acordo = document.querySelector('[data-agreement-type].is-selected')?.dataset.agreementType || 'Semestral';
            closeAllModals();
            showToast(
                'Solicitação enviada com sucesso!',
                `${motorista} receberá sua proposta de vínculo ${acordo.toLowerCase()}.`
            );
        });
    }

    // Aceitar / Recusar Solicitações no Modo Condutor (img-002.png - RF05 & RN06)
    const pendingCounterEl = document.getElementById('condutor-solicitacoes-contador');
    const driverSeatsEl = document.getElementById('condutor-vagas-fixas');
    let occupiedSeats = 2;
    const totalSeats = 4;

    function refreshPendingCount() {
        if (!pendingCounterEl) {
            return;
        }
        const remaining = document.querySelectorAll('[data-request-card]:not(.is-resolved)').length;
        pendingCounterEl.textContent = remaining === 0
            ? 'Nenhuma solicitação pendente no momento'
            : remaining === 1
                ? '1 pessoa aguardando resposta'
                : `${remaining} pessoas aguardando resposta`;
    }

    document.querySelectorAll('[data-request-action]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const card = btn.closest('[data-request-card]');
            if (!card || card.classList.contains('is-resolved')) {
                return;
            }

            const action = btn.dataset.requestAction;
            const studentName = card.dataset.studentName || 'Estudante';

            if (action === 'accept' && occupiedSeats >= totalSeats) {
                showToast('Limite de vagas atingido (RN06)', 'O veículo já possui 4 vagas fixas preenchidas.', 'warning');
                return;
            }

            card.classList.add('is-resolved');
            const actionsRow = card.querySelector('[data-request-buttons]');

            if (action === 'accept') {
                occupiedSeats = Math.min(totalSeats, occupiedSeats + 1);
                if (driverSeatsEl) {
                    driverSeatsEl.textContent = `${occupiedSeats} / ${totalSeats}`;
                }
                if (actionsRow) {
                    actionsRow.innerHTML = `
                        <div class="flex w-full items-center justify-between rounded-xl bg-[#edf5e7] px-3.5 py-2.5 text-[13px] font-semibold text-[#1f5c42]">
                            <span>✓ Vaga fixa confirmada para o semestre</span>
                            <a href="/chat" class="underline font-bold">Abrir chat</a>
                        </div>
                    `;
                }
                showToast(`Solicitação de ${studentName} aceita!`, `Ocupação atualizada para ${occupiedSeats}/${totalSeats} vagas fixas.`);
            } else {
                if (actionsRow) {
                    actionsRow.innerHTML = `
                        <div class="w-full rounded-xl bg-[#f4f7f5] px-3.5 py-2.5 text-center text-[13px] font-medium text-[#6e7b74]">
                            Solicitação recusada
                        </div>
                    `;
                }
                showToast(`Solicitação de ${studentName} recusada`, 'O estudante foi notificado automaticamente.');
            }

            refreshPendingCount();
        });
    });

    // Modal Criar Rota Fixa (img-004.png - RF03, RN02, RN06)
    document.querySelectorAll('[data-routine-day]').forEach((dayBtn) => {
        dayBtn.addEventListener('click', () => {
            dayBtn.classList.toggle('is-selected');
        });
    });

    const vagasFixasSelect = document.getElementById('criar-rota-vagas');
    const rateioTextoEl = document.getElementById('criar-rota-rateio-valor');
    if (vagasFixasSelect && rateioTextoEl) {
        vagasFixasSelect.addEventListener('change', () => {
            const vagas = parseInt(vagasFixasSelect.value, 10) || 2;
            const custoTotalEstimado = 26.0;
            const porPessoa = (custoTotalEstimado / (vagas + 2)).toFixed(2).replace('.', ',');
            rateioTextoEl.textContent = `R$ ${vagas === 2 ? '6,50' : porPessoa} por pessoa`;
        });
    }

    const btnPublicarRota = document.getElementById('btn-publicar-rota');
    if (btnPublicarRota) {
        btnPublicarRota.addEventListener('click', () => {
            const selectedDays = Array.from(document.querySelectorAll('[data-routine-day].is-selected'));
            if (!selectedDays.length) {
                showToast('Selecione ao menos um dia', 'Defina os dias da semana da sua rotina.', 'warning');
                return;
            }

            const origem = document.getElementById('criar-rota-origem')?.value || 'Residencial Alameda';
            const destino = document.getElementById('criar-rota-destino')?.value || 'UniCentro';
            const horario = document.getElementById('criar-rota-partida')?.value || '07:30';

            const driverOriginDest = document.getElementById('condutor-origem-destino');
            const driverSaida = document.getElementById('condutor-horario-saida');
            if (driverOriginDest) {
                driverOriginDest.innerHTML = `${origem} <span class="mx-1.5 text-[#d7ef8f]">→</span> ${destino}`;
            }
            if (driverSaida) {
                driverSaida.textContent = horario;
            }

            closeAllModals();
            showToast('Rota fixa publicada para o semestre!', `${origem} → ${destino} às ${horario}`);
        });
    }

    // Modal Cadastrar Veículo & Meus Veículos (img-005.png & img-006.png - RF02)
    const crlvInput = document.getElementById('input-crlv-arquivo');
    const crlvLabelTitle = document.getElementById('crlv-label-titulo');
    const crlvLabelSub = document.getElementById('crlv-label-sub');

    if (crlvInput) {
        crlvInput.addEventListener('change', () => {
            const file = crlvInput.files?.[0];
            if (file && crlvLabelTitle && crlvLabelSub) {
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                crlvLabelTitle.textContent = file.name;
                crlvLabelSub.textContent = `Arquivo anexado (${sizeMb} MB) · Pronto para envio`;
            }
        });
    }

    const formCadastrarVeiculo = document.getElementById('form-cadastrar-veiculo');
    if (formCadastrarVeiculo) {
        formCadastrarVeiculo.addEventListener('submit', (event) => {
            event.preventDefault();
            const modelo = document.getElementById('veiculo-modelo')?.value.trim() || 'Chevrolet Onix';
            const cor = document.getElementById('veiculo-cor')?.value.trim() || 'Prata';
            const ano = document.getElementById('veiculo-ano')?.value.trim() || '2022';
            const placa = (document.getElementById('veiculo-placa')?.value.trim() || 'DEF-4G56').toUpperCase();

            const listContainer = document.getElementById('lista-meus-veiculos');
            const countLabel = document.getElementById('contador-meus-veiculos');

            if (listContainer) {
                const currentCount = listContainer.querySelectorAll('[data-vehicle-item]').length;
                if (currentCount >= 3) {
                    showToast('Limite de 3 veículos atingido', 'Remova um veículo antes de cadastrar outro.', 'warning');
                    return;
                }

                const newCard = document.createElement('div');
                newCard.dataset.vehicleItem = '1';
                newCard.className = 'rounded-[20px] border border-[#dce3df] bg-white p-3.5';
                newCard.innerHTML = `
                    <div class="flex gap-3.5">
                        <div class="flex w-[108px] shrink-0 flex-col items-center justify-center rounded-[14px] bg-[#e3eae6] px-2 py-4">
                            <svg class="h-8 w-8 text-[#225e43]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01M16.5 14.5h.01M6 12h12" />
                            </svg>
                            <span class="mt-2.5 rounded-[7px] border border-[#cad4ce] bg-white px-2 py-0.5 text-[10.5px] font-bold tracking-wider text-[#121d17]">${placa}</span>
                        </div>
                        <div class="min-w-0 flex-1 py-0.5">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex items-center gap-1 rounded-full bg-[#fff4e6] px-2.5 py-0.5 text-[9.5px] font-bold tracking-wide text-[#8a5216]">EM ANÁLISE</span>
                            </div>
                            <h4 class="mt-2 text-[16px] font-bold text-[#121d17]">${modelo}</h4>
                            <p class="text-[12px] text-[#7a867f]">${cor} · ${ano} · 5 lugares</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="rounded-[10px] border border-[#dce3df] px-2.5 py-1 text-[11.5px] font-semibold text-[#6e7b74]">CRLV enviado</span>
                            </div>
                        </div>
                    </div>
                `;
                listContainer.appendChild(newCard);

                if (countLabel) {
                    countLabel.textContent = `${currentCount + 1} de 3 veículos cadastrados`;
                }
            }

            closeAllModals();
            setTimeout(() => openModal('meus-veiculos'), 140);
            showToast('Veículo enviado para validação!', `${modelo} (${placa}) está em análise documental.`);
        });
    }

    // Abas em Minhas Viagens (Agendadas, Realizadas, Canceladas - img-003.png & RF08)
    const tripTabBtns = document.querySelectorAll('[data-trip-tab]');
    const tripPanels = document.querySelectorAll('[data-trip-panel]');

    tripTabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tripTab;
            tripTabBtns.forEach((b) => {
                const isActive = b.dataset.tripTab === target;
                b.classList.toggle('bg-[#e5f0e7]', isActive);
                b.classList.toggle('text-[#153f2e]', isActive);
                b.classList.toggle('font-bold', isActive);
                b.classList.toggle('text-[#6e7b74]', !isActive);
                b.classList.toggle('font-medium', !isActive);
            });

            tripPanels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.tripPanel !== target);
            });
        });
    });

    // Botão de Segurança (RF10)
    const btnAcionarSeguranca = document.getElementById('btn-confirmar-emergencia');
    if (btnAcionarSeguranca) {
        btnAcionarSeguranca.addEventListener('click', () => {
            closeAllModals();
            showToast(
                'Localização compartilhada em tempo real!',
                'Segurança do Campus e seus contatos de confiança receberam seu trajeto ao vivo.',
                'danger'
            );
        });
    }

    // Avaliação de 1 a 5 estrelas (RF07 & RN04)
    let selectedStars = 5;
    const starBtns = document.querySelectorAll('[data-rating-star]');
    const ratingWarningBox = document.getElementById('rn04-warning-box');

    function updateStarUI(stars) {
        selectedStars = stars;
        starBtns.forEach((btn) => {
            const val = parseInt(btn.dataset.ratingStar, 10);
            btn.classList.toggle('text-[#f59e0b]', val <= stars);
            btn.classList.toggle('text-[#d5ddd8]', val > stars);
        });
        if (ratingWarningBox) {
            ratingWarningBox.classList.toggle('hidden', stars >= 3);
        }
    }

    starBtns.forEach((btn) => {
        btn.addEventListener('click', () => updateStarUI(parseInt(btn.dataset.ratingStar, 10)));
    });

    document.querySelectorAll('[data-open-rating]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const driverName = btn.dataset.driverName || 'Carlos Mendes';
            const targetName = document.getElementById('avaliacao-nome-alvo');
            if (targetName) {
                targetName.textContent = driverName;
            }
            updateStarUI(5);
            openModal('avaliacao');
        });
    });

    const btnEnviarAvaliacao = document.getElementById('btn-enviar-avaliacao');
    if (btnEnviarAvaliacao) {
        btnEnviarAvaliacao.addEventListener('click', () => {
            closeAllModals();
            showToast(`Avaliação de ${selectedStars} estrelas registrada!`, 'Obrigado por fortalecer a comunidade acadêmica UniCaronas.');
        });
    }

    // Chat Interno em Tempo Real (RF06)
    const chatThreads = document.querySelectorAll('[data-chat-select]');
    const chatPanels = document.querySelectorAll('[data-chat-window]');
    const chatMobileList = document.getElementById('chat-list-column');
    const chatMobileDetail = document.getElementById('chat-detail-column');
    const chatBackBtn = document.getElementById('btn-chat-voltar-mobile');

    chatThreads.forEach((threadBtn) => {
        threadBtn.addEventListener('click', () => {
            const chatId = threadBtn.dataset.chatSelect;

            chatThreads.forEach((b) => {
                const active = b.dataset.chatSelect === chatId;
                b.classList.toggle('bg-[#edf5e9]', active);
                b.classList.toggle('border-[#b8d4c2]', active);
            });

            chatPanels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.chatWindow !== chatId);
            });

            const badge = threadBtn.querySelector('[data-unread-badge]');
            if (badge) {
                badge.classList.add('hidden');
            }

            if (window.innerWidth < 1024 && chatMobileList && chatMobileDetail) {
                chatMobileList.classList.add('hidden');
                chatMobileDetail.classList.remove('hidden');
                chatMobileDetail.classList.add('flex');
            }
        });
    });

    if (chatBackBtn && chatMobileList && chatMobileDetail) {
        chatBackBtn.addEventListener('click', () => {
            chatMobileDetail.classList.add('hidden');
            chatMobileDetail.classList.remove('flex');
            chatMobileList.classList.remove('hidden');
        });
    }

    document.querySelectorAll('[data-chat-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const input = form.querySelector('input[name="mensagem"]');
            const text = input?.value.trim();
            if (!text) {
                return;
            }

            const messagesBox = form.closest('[data-chat-window]')?.querySelector('[data-chat-messages]');
            if (messagesBox) {
                const now = new Date();
                const hhmm = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
                const msgEl = document.createElement('div');
                msgEl.className = 'flex justify-end';
                msgEl.innerHTML = `
                    <div class="max-w-[82%] rounded-2xl rounded-br-md bg-[#153f2e] px-4 py-2.5 text-white shadow-xs">
                        <p class="text-[13.5px] leading-relaxed">${text.replace(/</g, '&lt;')}</p>
                        <div class="mt-1 flex items-center justify-end gap-1 text-[10.5px] text-white/65">
                            <span>${hhmm}</span>
                            <span>· Enviada</span>
                        </div>
                    </div>
                `;
                messagesBox.appendChild(msgEl);
                messagesBox.scrollTop = messagesBox.scrollHeight;
            }

            input.value = '';
        });
    });

    document.querySelectorAll('[data-send-location]').forEach((locBtn) => {
        locBtn.addEventListener('click', () => {
            const windowEl = locBtn.closest('[data-chat-window]');
            const messagesBox = windowEl?.querySelector('[data-chat-messages]');
            if (!messagesBox) {
                return;
            }

            const now = new Date();
            const hhmm = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
            const msgEl = document.createElement('div');
            msgEl.className = 'flex justify-end';
            msgEl.innerHTML = `
                <div class="max-w-[82%] rounded-2xl rounded-br-md border border-[#cfe3d4] bg-[#eef5e7] px-4 py-2.5 text-[#153f2e]">
                    <div class="flex items-center gap-2 text-[12px] font-bold">
                        <span class="inline-block h-2.5 w-2.5 rounded-full bg-[#ff6b3d]"></span>
                        Localização em tempo real enviada
                    </div>
                    <p class="mt-0.5 text-[12.5px] text-[#355946]">Portão 2 · Ponto de Embarque Acadêmico</p>
                    <div class="mt-1 text-right text-[10.5px] text-[#5e7865]">${hhmm} · Entregue</div>
                </div>
            `;
            messagesBox.appendChild(msgEl);
            messagesBox.scrollTop = messagesBox.scrollHeight;
            showToast('Localização enviada no chat!');
        });
    });

    // Alternar visibilidade de senha (Login e Cadastro)
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.dataset.togglePassword;
            const input = document.getElementById(targetId);
            if (!input) {
                return;
            }
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'Ocultar' : 'Mostrar';
        });
    });

    function isInstitutionalEmail(email) {
        return /^[a-zA-Z0-9._%+-]+@([a-zA-Z0-9-]+\.)*(edu\.br|ufes\.br|uvv\.br|ucl\.br)$/i.test(email.trim());
    }

    // Login Institucional (RF01 & RN01 — interface pronta para integração SQL)
    const formLogin = document.getElementById('form-login-institucional');
    const loginEmailInput = document.getElementById('login-email');
    const loginSenhaInput = document.getElementById('login-senha');
    const loginEmailFeedback = document.getElementById('login-email-feedback');
    const formRecuperarSenha = document.getElementById('form-recuperar-senha');

    if (loginEmailInput && loginEmailFeedback) {
        loginEmailInput.addEventListener('input', () => {
            const val = loginEmailInput.value;
            if (!val) {
                loginEmailFeedback.textContent = 'Informe seu e-mail acadêmico (.edu.br ou .br institucional).';
                loginEmailFeedback.className = 'mt-1.5 text-[11.5px] text-[#7a867f]';
                return;
            }
            if (isInstitutionalEmail(val)) {
                loginEmailFeedback.textContent = '✓ Domínio acadêmico institucional reconhecido (RN01).';
                loginEmailFeedback.className = 'mt-1.5 text-[11.5px] font-semibold text-[#1f5c42]';
            } else {
                loginEmailFeedback.textContent = 'Use um e-mail acadêmico institucional válido (RF01).';
                loginEmailFeedback.className = 'mt-1.5 text-[11.5px] font-semibold text-[#b84221]';
            }
        });
    }

    if (formLogin) {
        formLogin.addEventListener('submit', (event) => {
            const emailVal = loginEmailInput?.value || '';
            const senhaVal = loginSenhaInput?.value || '';

            if (!isInstitutionalEmail(emailVal)) {
                event.preventDefault();
                showToast('E-mail institucional inválido (RF01)', 'Informe um e-mail acadêmico válido para acessar.', 'danger');
                loginEmailInput?.focus();
                return;
            }
            if (!senhaVal || senhaVal.length < 6) {
                event.preventDefault();
                showToast('Informe sua senha', 'Digite a senha cadastrada na sua conta.', 'warning');
                loginSenhaInput?.focus();
            }
        });
    }

    if (formRecuperarSenha) {
        formRecuperarSenha.addEventListener('submit', (event) => {
            event.preventDefault();
            const recEmail = document.getElementById('recuperar-email')?.value || '';
            if (!isInstitutionalEmail(recEmail)) {
                showToast('E-mail não institucional', 'Informe um endereço acadêmico válido.', 'danger');
                return;
            }
            closeAllModals();
            showToast('Solicitação registrada!', `Se ${recEmail} estiver ativo, o link será enviado.`);
        });
    }

    // Validação de Cadastro Institucional (RF01 & RN01 — pronto para INSERT SQL)
    const formCadastro = document.getElementById('form-cadastro-institucional');
    const emailInstInput = document.getElementById('cadastro-email-institucional');
    const emailInstFeedback = document.getElementById('email-institucional-feedback');
    const instSelect = document.getElementById('cadastro-instituicao');
    const cursoSelect = document.getElementById('cadastro-curso');
    const toggleCondutorFields = document.getElementById('cadastro-quero-conduzir');
    const condutorExtraBox = document.getElementById('cadastro-campos-condutor');

    function syncCoursesByInstitution() {
        if (!instSelect || !cursoSelect) {
            return;
        }
        const selectedInst = instSelect.value;
        let firstVisibleValue = null;

        Array.from(cursoSelect.options).forEach((opt) => {
            const matches = opt.dataset.instituicao === selectedInst;
            opt.hidden = !matches;
            opt.disabled = !matches;
            if (matches && firstVisibleValue === null) {
                firstVisibleValue = opt.value;
            }
        });

        const currentOpt = cursoSelect.selectedOptions[0];
        if (!currentOpt || currentOpt.hidden) {
            if (firstVisibleValue !== null) {
                cursoSelect.value = firstVisibleValue;
            }
        }
    }

    if (instSelect && cursoSelect) {
        syncCoursesByInstitution();
        instSelect.addEventListener('change', syncCoursesByInstitution);
    }

    if (toggleCondutorFields && condutorExtraBox) {
        toggleCondutorFields.addEventListener('change', () => {
            condutorExtraBox.classList.toggle('hidden', !toggleCondutorFields.checked);
        });
    }

    if (emailInstInput && emailInstFeedback) {
        emailInstInput.addEventListener('input', () => {
            const val = emailInstInput.value;
            if (!val) {
                emailInstFeedback.textContent = 'Utilize seu e-mail acadêmico (.edu.br ou domínio institucional).';
                emailInstFeedback.className = 'mt-1.5 text-[11.5px] text-[#6e7b74]';
                return;
            }
            if (isInstitutionalEmail(val)) {
                emailInstFeedback.textContent = '✓ Domínio acadêmico institucional reconhecido (RN01 validada).';
                emailInstFeedback.className = 'mt-1.5 text-[11.5px] font-semibold text-[#1f5c42]';
            } else {
                emailInstFeedback.textContent = 'Apenas e-mails institucionais são permitidos no UniCaronas (RF01).';
                emailInstFeedback.className = 'mt-1.5 text-[11.5px] font-semibold text-[#b84221]';
            }
        });
    }

    if (formCadastro) {
        formCadastro.addEventListener('submit', (event) => {
            const nomeVal = document.getElementById('cadastro-nome')?.value.trim() || '';
            const emailVal = emailInstInput?.value || '';
            const senhaVal = document.getElementById('cadastro-senha')?.value || '';
            const confirmarVal = document.getElementById('cadastro-confirmar-senha')?.value || '';
            const cnhVal = document.getElementById('cadastro-cnh')?.value.trim() || '';

            if (!nomeVal) {
                event.preventDefault();
                showToast('Informe seu nome completo', 'O campo nome é obrigatório na tabela usuario.', 'warning');
                return;
            }
            if (!isInstitutionalEmail(emailVal)) {
                event.preventDefault();
                showToast('E-mail não institucional recusado (RF01)', 'Informe um endereço acadêmico válido.', 'danger');
                emailInstInput?.focus();
                return;
            }
            if (senhaVal.length < 8) {
                event.preventDefault();
                showToast('Senha muito curta', 'Use pelo menos 8 caracteres para sua senha.', 'warning');
                document.getElementById('cadastro-senha')?.focus();
                return;
            }
            if (senhaVal !== confirmarVal) {
                event.preventDefault();
                showToast('As senhas não conferem', 'Digite a mesma senha nos dois campos.', 'danger');
                document.getElementById('cadastro-confirmar-senha')?.focus();
                return;
            }
            if (toggleCondutorFields?.checked && cnhVal.length < 11) {
                event.preventDefault();
                showToast('CNH incompleta (RF02)', 'Informe os 11 dígitos da CNH para atuar como condutor.', 'warning');
                document.getElementById('cadastro-cnh')?.focus();
            }
        });
    }
});
