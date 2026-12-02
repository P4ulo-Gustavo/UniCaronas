@extends('layouts.auth')

@section('title', 'UniCaronas — Cadastro Institucional')

@section('content')
    {{-- Cabeçalho Mobile/Auth --}}
    <header class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[14px] bg-[#153f2e] text-[#d7ef8f] shadow-2xs lg:hidden">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14v-5l-2-5H7L5 12v5zm0 0v2m14-2v2M7.5 14.5h.01M16.5 14.5h.01M6 12h12" />
                </svg>
            </span>
            <div>
                <p class="uni-eyebrow">ACESSO ACADÊMICO EXCLUSIVO · RF01</p>
                <h1 class="mt-0.5 text-[25px] leading-tight font-bold tracking-[-0.02em] text-[#121d17]">
                    Criar conta
                </h1>
            </div>
        </div>

        <a href="{{ route('login') }}"
           class="shrink-0 rounded-full border border-[#e4eae6] bg-white px-3.5 py-2 text-[12px] font-bold text-[#153f2e] shadow-2xs transition hover:bg-[#f2f6f3]">
            Entrar
        </a>
    </header>

    {{-- Toggle Entrar / Criar conta --}}
    <div class="mt-5">
        <div class="uni-role-toggle" role="tablist" aria-label="Alternar entre login e cadastro">
            <a href="{{ route('login') }}"
               role="tab"
               aria-selected="false"
               class="uni-role-btn flex items-center justify-center">
                Entrar
            </a>
            <a href="{{ route('cadastro') }}"
               role="tab"
               aria-selected="true"
               class="uni-role-btn is-active flex items-center justify-center">
                Criar conta
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="mt-4 rounded-[16px] border border-[#f4c2af] bg-[#fff2ed] px-4 py-3 text-[13px] font-semibold text-[#b84221]">
            <ul class="space-y-1">
                @foreach($errors->all() as $erro)
                    <li>• {{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="form-cadastro-institucional" method="POST" action="{{ route('cadastro.salvar') }}" class="mt-5 space-y-4" novalidate>
        @csrf
        {{-- Alerta Exclusividade Acadêmica (RN01) --}}
        <div class="flex items-start gap-3 rounded-[18px] bg-[#edf5e7] p-4">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#225e43] text-[12px] font-bold text-white">✓</span>
            <div>
                <p class="text-[13px] font-bold text-[#1f5c42]">Exclusividade Acadêmica (RN01)</p>
                <p class="mt-0.5 text-[12px] leading-relaxed text-[#4b6953]">
                    Preencha seus dados acadêmicos e de endereço para validar o vínculo com sua instituição e sincronizar rotas compatíveis.
                </p>
            </div>
        </div>

        {{-- 1. Dados Pessoais e Credenciais de Acesso (Tabela usuario) --}}
        <section class="uni-card divide-y divide-[#eef2ef] overflow-hidden" aria-label="Dados pessoais e senha">
            <div class="bg-[#f4f7f5] px-4 py-2.5">
                <p class="text-[10.5px] font-bold tracking-wider uppercase text-[#5c6b63]">1. Identificação e Credenciais</p>
            </div>

            <div class="p-4">
                <label for="cadastro-nome" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">NOME COMPLETO</label>
                <input id="cadastro-nome"
                       name="nome"
                       type="text"
                       required
                       placeholder="Ex.: Ana Souza"
                       class="mt-1 w-full text-[14.5px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
            </div>

            <div class="p-4">
                <label for="cadastro-email-institucional" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">E-MAIL INSTITUCIONAL</label>
                <input id="cadastro-email-institucional"
                       name="email_institucional"
                       type="email"
                       required
                       placeholder="nome.sobrenome@aluno.ifes.edu.br"
                       class="mt-1 w-full text-[14.5px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                <p id="email-institucional-feedback" class="mt-1.5 text-[11.5px] text-[#6e7b74]">
                    Utilize seu e-mail acadêmico (.edu.br ou domínio institucional).
                </p>
            </div>

            <div class="grid grid-cols-1 divide-y divide-[#eef2ef] sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                <div class="p-4">
                    <label for="cadastro-senha" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">SENHA</label>
                    <div class="mt-1 flex items-center gap-2">
                        <input id="cadastro-senha"
                               name="senha"
                               type="password"
                               minlength="8"
                               required
                               placeholder="Mín. 8 caracteres"
                               class="w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                        <button type="button"
                                data-toggle-password="cadastro-senha"
                                class="shrink-0 text-[11px] font-bold text-[#225e43] hover:underline">
                            Mostrar
                        </button>
                    </div>
                </div>

                <div class="p-4">
                    <label for="cadastro-confirmar-senha" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">CONFIRMAR SENHA</label>
                    <div class="mt-1 flex items-center gap-2">
                        <input id="cadastro-confirmar-senha"
                               name="senha_confirmation"
                               type="password"
                               minlength="8"
                               required
                               placeholder="Repita a senha"
                               class="w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                        <button type="button"
                                data-toggle-password="cadastro-confirmar-senha"
                                class="shrink-0 text-[11px] font-bold text-[#225e43] hover:underline">
                            Mostrar
                        </button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                <div class="p-4">
                    <label for="cadastro-telefone" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">TELEFONE</label>
                    <input id="cadastro-telefone"
                           name="telefone"
                           type="tel"
                           required
                           placeholder="(27) 99999-0000"
                           class="mt-1 w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                </div>

                <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                    <div class="p-4">
                        <label for="cadastro-idade" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">IDADE</label>
                        <input id="cadastro-idade"
                               name="idade"
                               type="number"
                               min="16"
                               max="99"
                               required
                               placeholder="20"
                               class="mt-1 w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                    </div>
                    <div class="p-4">
                        <label for="cadastro-sexo" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">SEXO</label>
                        <select id="cadastro-sexo" name="sexo" class="mt-1 w-full bg-transparent text-[14px] font-semibold text-[#121d17] focus:outline-none">
                            <option value="F">F</option>
                            <option value="M" selected>M</option>
                            <option value="O">O</option>
                        </select>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Vínculo Institucional (Tabelas instituicao e curso) --}}
        <section class="uni-card divide-y divide-[#eef2ef] overflow-hidden" aria-label="Vínculo institucional">
            <div class="bg-[#f4f7f5] px-4 py-2.5">
                <p class="text-[10.5px] font-bold tracking-wider uppercase text-[#5c6b63]">2. Vínculo com Instituição e Curso</p>
            </div>

            <div class="p-4">
                <label for="cadastro-instituicao" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">INSTITUIÇÃO DE ENSINO</label>
                <select id="cadastro-instituicao" name="id_instituicao" class="mt-1 w-full bg-transparent text-[14.5px] font-semibold text-[#121d17] focus:outline-none">
                    @foreach($instituicoes as $inst)
                        <option value="{{ $inst['id_instituicao'] }}" data-dominio="{{ $inst['dominio'] }}">
                            {{ $inst['nome'] }} ({{ $inst['dominio'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 divide-y divide-[#eef2ef] sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                <div class="p-4">
                    <label for="cadastro-curso" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">CURSO VINCULADO</label>
                    <select id="cadastro-curso" name="id_curso" class="mt-1 w-full bg-transparent text-[14px] font-semibold text-[#121d17] focus:outline-none">
                        @foreach($instituicoes as $inst)
                            @foreach($inst['cursos'] as $curso)
                                <option value="{{ $curso['id_curso'] }}" data-instituicao="{{ $inst['id_instituicao'] }}">
                                    {{ $curso['nome_curso'] }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                </div>

                <div class="p-4">
                    <label for="cadastro-matricula" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">MATRÍCULA</label>
                    <input id="cadastro-matricula"
                           name="matricula"
                           type="text"
                           required
                           placeholder="202410105"
                           class="mt-1 w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                </div>
            </div>
        </section>

        {{-- 3. Endereço Composto (Colunas pais, uf, municipio, bairro, rua, num_residencia, cep) --}}
        <section class="uni-card divide-y divide-[#eef2ef] overflow-hidden" aria-label="Endereço para sincronização de percursos">
            <div class="bg-[#f4f7f5] px-4 py-2.5">
                <p class="text-[10.5px] font-bold tracking-wider uppercase text-[#5c6b63]">3. Endereço para Match de Rotas</p>
            </div>

            <div class="grid grid-cols-3 divide-x divide-[#eef2ef]">
                <div class="col-span-2 p-4">
                    <label for="end-cep" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">CEP (8 DÍGITOS)</label>
                    <input id="end-cep"
                           name="cep"
                           type="text"
                           maxlength="9"
                           required
                           placeholder="29165010"
                           class="mt-1 w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                </div>
                <div class="p-4">
                    <label for="end-uf" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">UF</label>
                    <input id="end-uf"
                           name="uf"
                           type="text"
                           maxlength="2"
                           required
                           value="ES"
                           class="mt-1 w-full text-[14px] font-semibold uppercase text-[#121d17] focus:outline-none" />
                </div>
            </div>

            <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                <div class="p-4">
                    <label for="end-municipio" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">MUNICÍPIO</label>
                    <input id="end-municipio"
                           name="municipio"
                           type="text"
                           required
                           placeholder="Serra"
                           class="mt-1 w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                </div>
                <div class="p-4">
                    <label for="end-bairro" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">BAIRRO</label>
                    <input id="end-bairro"
                           name="bairro"
                           type="text"
                           placeholder="Laranjeiras"
                           class="mt-1 w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                </div>
            </div>

            <div class="grid grid-cols-3 divide-x divide-[#eef2ef]">
                <div class="col-span-2 p-4">
                    <label for="end-rua" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">RUA / COMPLEMENTO</label>
                    <input id="end-rua"
                           name="rua"
                           type="text"
                           placeholder="Rua das Acácias"
                           class="mt-1 w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                </div>
                <div class="p-4">
                    <label for="end-num" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">Nº</label>
                    <input id="end-num"
                           name="num_residencia"
                           type="text"
                           placeholder="45"
                           class="mt-1 w-full text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:outline-none" />
                </div>
            </div>
        </section>

        {{-- 4. Especialização de Perfil (Tabelas passageiro, motorista e veiculo) --}}
        <section class="uni-card p-4" aria-label="Perfil de atuação">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-[10.5px] font-bold tracking-wider uppercase text-[#8b9690]">4. Perfil de Atuação (RF11)</p>
                    <p class="mt-0.5 text-[14px] font-bold text-[#121d17]">Também quero atuar como Condutor</p>
                    <p class="text-[12px] text-[#7a867f]">Todos os usuários iniciam como Passageiro; ative para ofertar caronas.</p>
                </div>
                <input id="cadastro-quero-conduzir" name="eh_motorista" type="checkbox" class="h-5 w-5 shrink-0 accent-[#225e43]" />
            </div>

            <div id="cadastro-campos-condutor" class="mt-4 hidden space-y-3 border-t border-[#eef2ef] pt-4">
                <div class="rounded-[14px] bg-[#fff4e6] px-3.5 py-2.5 text-[11.5px] leading-relaxed text-[#8a6236]">
                    <strong class="text-[#6e4212]">Validação de Condutor (RF02):</strong> informe sua CNH e os dados do veículo para liberar ofertas de rota.
                </div>

                <div>
                    <label for="cadastro-cnh" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">NÚMERO DA CNH (11 DÍGITOS)</label>
                    <input id="cadastro-cnh"
                           name="num_cnh"
                           type="text"
                           maxlength="11"
                           placeholder="04512398760"
                           class="mt-1 w-full rounded-xl border border-[#dce3df] bg-[#f8faf8] px-3.5 py-2.5 text-[14px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:border-[#225e43] focus:bg-white focus:outline-none" />
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="cadastro-veiculo-fabricante" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">FABRICANTE</label>
                        <input id="cadastro-veiculo-fabricante"
                               name="fabricante"
                               type="text"
                               placeholder="Honda"
                               class="mt-1 w-full rounded-xl border border-[#dce3df] bg-[#f8faf8] px-3 py-2 text-[13.5px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:border-[#225e43] focus:bg-white focus:outline-none" />
                    </div>
                    <div>
                        <label for="cadastro-veiculo-modelo" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">MODELO</label>
                        <input id="cadastro-veiculo-modelo"
                               name="modelo"
                               type="text"
                               placeholder="City"
                               class="mt-1 w-full rounded-xl border border-[#dce3df] bg-[#f8faf8] px-3 py-2 text-[13.5px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:border-[#225e43] focus:bg-white focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2.5">
                    <div>
                        <label for="cadastro-veiculo-cor" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">COR</label>
                        <input id="cadastro-veiculo-cor"
                               name="cor"
                               type="text"
                               placeholder="Branco"
                               class="mt-1 w-full rounded-xl border border-[#dce3df] bg-[#f8faf8] px-3 py-2 text-[13.5px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:border-[#225e43] focus:bg-white focus:outline-none" />
                    </div>
                    <div>
                        <label for="cadastro-veiculo-placa" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">PLACA</label>
                        <input id="cadastro-veiculo-placa"
                               name="placa"
                               type="text"
                               maxlength="8"
                               placeholder="ABC-1D23"
                               class="mt-1 w-full rounded-xl border border-[#dce3df] bg-[#f8faf8] px-3 py-2 text-[13.5px] font-semibold uppercase text-[#121d17] placeholder-[#a2ada7] focus:border-[#225e43] focus:bg-white focus:outline-none" />
                    </div>
                    <div>
                        <label for="cadastro-veiculo-ano" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">ANO</label>
                        <input id="cadastro-veiculo-ano"
                               name="ano"
                               type="number"
                               min="1995"
                               max="2027"
                               placeholder="2022"
                               class="mt-1 w-full rounded-xl border border-[#dce3df] bg-[#f8faf8] px-3 py-2 text-[13.5px] font-semibold text-[#121d17] placeholder-[#a2ada7] focus:border-[#225e43] focus:bg-white focus:outline-none" />
                    </div>
                </div>
            </div>
        </section>

        <button type="submit"
                class="flex h-[52px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#194b35] active:scale-[0.99]">
            Criar conta institucional
        </button>

        <p class="text-center text-[13px] text-[#6e7b74]">
            Já possui vínculo validado?
            <a href="{{ route('login') }}" class="font-bold text-[#1f5c42] hover:underline">Entrar agora</a>
        </p>
    </form>
@endsection
