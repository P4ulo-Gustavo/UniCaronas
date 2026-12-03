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
    const searchForm = document.getElementById('form-busca-caronas');
    const searchGenderInput = document.getElementById('input-rotina-genero');
    const filterSubmitBtn = document.getElementById('btn-aplicar-filtros');
    const toggleAllRidesBtn = document.getElementById('btn-ver-todas-rotas');
    const emptyRidesState = document.getElementById('rotas-empty-state');
    const buscaAtivaServidor = searchForm?.dataset.buscaAtiva === '1';

    let filterState = {
        minRating: 4.0,
        gender: searchGenderInput?.value || 'Sem preferência',
        showAll: buscaAtivaServidor,
    };

    function renderRideList() {
        if (!rideCards.length) {
            if (emptyRidesState) {
                emptyRidesState.classList.remove('hidden');
            }
            return;
        }

        let visibleCount = 0;

        rideCards.forEach((card) => {
            const isInitialHighlight = card.dataset.destaque === '1';
            const shouldShow = filterState.showAll || isInitialHighlight;

            card.classList.toggle('hidden', !shouldShow);
            if (shouldShow) {
                visibleCount++;
            }
        });

        if (emptyRidesState) {
            emptyRidesState.classList.toggle('hidden', visibleCount > 0);
        }

        if (toggleAllRidesBtn) {
            toggleAllRidesBtn.textContent = filterState.showAll
                ? `Mostrando ${visibleCount}`
                : 'Ver todas';
        }
    }

    document.querySelectorAll('[data-filter-rating]').forEach((chip) => {
        chip.addEventListener('click', () => {
            document.querySelectorAll('[data-filter-rating]').forEach((c) => c.classList.remove('is-selected'));
            chip.classList.add('is-selected');
            filterState.minRating = parseFloat(chip.dataset.filterRating || '0');
        });
    });

    document.querySelectorAll('[data-filter-gender]').forEach((chip) => {
        chip.addEventListener('click', () => {
            document.querySelectorAll('[data-filter-gender]').forEach((c) => c.classList.remove('is-selected'));
            chip.classList.add('is-selected');
            filterState.gender = chip.dataset.filterGender || 'Sem preferência';
            if (searchGenderInput) {
                searchGenderInput.value = filterState.gender;
            }
        });
    });

    if (filterSubmitBtn) {
        filterSubmitBtn.addEventListener('click', () => {
            if (searchGenderInput) {
                searchGenderInput.value = filterState.gender;
            }
            closeAllModals();
            if (searchForm) {
                searchForm.submit();
            }
        });
    }

    if (toggleAllRidesBtn) {
        toggleAllRidesBtn.addEventListener('click', () => {
            filterState.showAll = !filterState.showAll;
            renderRideList();
        });
    }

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
                        <div class="flex w-full items-center justify-center rounded-xl bg-[#edf5e7] px-3.5 py-2.5 text-[13px] font-semibold text-[#1f5c42]">
                            <span>✓ Vaga fixa confirmada para o semestre</span>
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
    const valorTotalInput = document.getElementById('criar-rota-valor');
    const rateioTextoEl = document.getElementById('criar-rota-rateio-valor');

    function atualizarRateioCriarRota() {
        if (!vagasFixasSelect || !rateioTextoEl) {
            return;
        }
        const vagas = parseInt(vagasFixasSelect.value, 10) || 2;
        const custoTotalEstimado = parseFloat(valorTotalInput?.value || '26') || 0;
        const porPessoa = (custoTotalEstimado / (vagas + 1)).toFixed(2).replace('.', ',');
        rateioTextoEl.textContent = `R$ ${porPessoa} por pessoa`;
    }

    if (vagasFixasSelect && rateioTextoEl) {
        vagasFixasSelect.addEventListener('change', atualizarRateioCriarRota);
        if (valorTotalInput) {
            valorTotalInput.addEventListener('input', atualizarRateioCriarRota);
        }
        atualizarRateioCriarRota();
    }

    const formCriarRota = document.getElementById('form-criar-rota');
    if (formCriarRota) {
        formCriarRota.addEventListener('submit', (event) => {
            const selectedDays = Array.from(document.querySelectorAll('[data-routine-day].is-selected'));
            if (!selectedDays.length) {
                event.preventDefault();
                showToast('Selecione ao menos um dia', 'Defina os dias da semana da sua rotina.', 'warning');
            }
        });
    }

    // Modal Editar Contrato Coletivo
    const formEditarRota = document.getElementById('form-editar-rota');
    const editarVagasSelect = document.getElementById('editar-rota-vagas');
    const editarValorInput = document.getElementById('editar-rota-valor');
    const editarRateioEl = document.getElementById('editar-rota-rateio-valor');

    function atualizarRateioEditarRota() {
        if (!editarVagasSelect || !editarRateioEl) {
            return;
        }
        const vagas = parseInt(editarVagasSelect.value, 10) || 1;
        const valorTotal = parseFloat(editarValorInput?.value || '0') || 0;
        const porPessoa = (valorTotal / (vagas + 1)).toFixed(2).replace('.', ',');
        editarRateioEl.textContent = `R$ ${porPessoa} por pessoa`;
    }

    if (editarVagasSelect) {
        editarVagasSelect.addEventListener('change', atualizarRateioEditarRota);
    }
    if (editarValorInput) {
        editarValorInput.addEventListener('input', atualizarRateioEditarRota);
    }

    document.querySelectorAll('[data-edit-contrato]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!formEditarRota) {
                return;
            }
            formEditarRota.action = btn.dataset.action || '';
            const subtitulo = document.getElementById('editar-rota-subtitulo');
            if (subtitulo) {
                subtitulo.textContent = `CONTRATO COLETIVO #${btn.dataset.contratoId || ''}`;
            }

            const origemEl = document.getElementById('editar-rota-origem');
            const destinoEl = document.getElementById('editar-rota-destino');
            const dataEl = document.getElementById('editar-rota-data');
            const kmEl = document.getElementById('editar-rota-km');

            if (origemEl) {
                origemEl.value = btn.dataset.origem || '';
            }
            if (destinoEl) {
                destinoEl.value = btn.dataset.destino || '';
            }
            if (editarVagasSelect) {
                editarVagasSelect.value = btn.dataset.vagas || '2';
            }
            if (editarValorInput) {
                editarValorInput.value = btn.dataset.valor || '26.00';
            }
            if (dataEl) {
                dataEl.value = btn.dataset.data || '';
            }
            if (kmEl) {
                kmEl.value = btn.dataset.km || '0';
            }

            atualizarRateioEditarRota();
            openModal('editar-rota');
        });
    });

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
