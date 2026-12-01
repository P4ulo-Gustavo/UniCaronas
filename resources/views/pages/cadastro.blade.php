@extends('layouts.app')

@section('title', 'UniCaronas — Cadastro Institucional')

@section('content')
    <header class="flex items-center justify-between gap-4">
        <div>
            <p class="uni-eyebrow">ACESSO ACADÊMICO EXCLUSIVO · RF01</p>
            <h1 class="mt-0.5 text-[25px] leading-tight font-bold tracking-[-0.02em] text-[#121d17]">
                Cadastro Institucional
            </h1>
        </div>
        <a href="{{ route('perfil') }}" class="rounded-full bg-[#edf2ef] px-3.5 py-2 text-[12.5px] font-bold text-[#153f2e]">
            Voltar
        </a>
    </header>

    <form id="form-cadastro-institucional" class="mt-5 lg:grid lg:grid-cols-12 lg:items-start lg:gap-8">
        <div class="space-y-4 lg:col-span-6">
            {{-- Alerta RN01 --}}
            <div class="rounded-[18px] bg-[#edf5e7] p-4">
                <p class="text-[13px] font-bold text-[#1f5c42]">Exclusividade Acadêmica (RN01)</p>
                <p class="mt-0.5 text-[12px] leading-relaxed text-[#4b6953]">
                    Somente estudantes e servidores com vínculo ativo em instituição conveniada e e-mail institucional válido podem utilizar o UniCaronas.
                </p>
            </div>

            {{-- Dados Pessoais e Vínculo (Tabela Usuario & Curso) --}}
            <div class="uni-card divide-y divide-[#eef2ef] overflow-hidden">
                <div class="p-4">
                    <label for="cadastro-nome" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">NOME COMPLETO</label>
                    <input id="cadastro-nome" name="nome" type="text" required value="{{ $usuario['nome'] }}"
                           class="mt-1 w-full text-[14.5px] font-semibold text-[#121d17] focus:outline-none" />
                </div>

                <div class="p-4">
                    <label for="cadastro-email-institucional" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">E-MAIL INSTITUCIONAL</label>
                    <input id="cadastro-email-institucional" name="email_institucional" type="email" required value="{{ $usuario['email_institucional'] }}"
                           placeholder="nome.sobrenome@aluno.ifes.edu.br"
                           class="mt-1 w-full text-[14.5px] font-semibold text-[#121d17] focus:outline-none" />
                    <p id="email-institucional-feedback" class="mt-1.5 text-[11.5px] font-semibold text-[#1f5c42]">
                        ✓ Domínio acadêmico institucional reconhecido (RN01 validada).
                    </p>
                </div>

                <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                    <div class="p-4">
                        <label for="cadastro-matricula" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">MATRÍCULA</label>
                        <input id="cadastro-matricula" name="matricula" type="text" required value="{{ $usuario['matricula'] }}"
                               class="mt-1 w-full text-[14.5px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                    <div class="p-4">
                        <label for="cadastro-telefone" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">TELEFONE</label>
                        <input id="cadastro-telefone" name="telefone" type="tel" required value="{{ $usuario['telefone'] }}"
                               class="mt-1 w-full text-[14.5px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                    <div class="p-4">
                        <label for="cadastro-idade" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">IDADE</label>
                        <input id="cadastro-idade" name="idade" type="number" min="16" max="99" required value="{{ $usuario['idade'] }}"
                               class="mt-1 w-full text-[14.5px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                    <div class="p-4">
                        <label for="cadastro-sexo" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">SEXO</label>
                        <select id="cadastro-sexo" name="sexo" class="mt-1 w-full bg-transparent text-[14.5px] font-semibold text-[#121d17] focus:outline-none">
                            <option value="M" selected>Masculino</option>
                            <option value="F">Feminino</option>
                            <option value="O">Outro</option>
                        </select>
                    </div>
                </div>

                <div class="p-4">
                    <label for="cadastro-instituicao" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">INSTITUIÇÃO DE ENSINO</label>
                    <select id="cadastro-instituicao" name="id_instituicao" class="mt-1 w-full bg-transparent text-[14.5px] font-semibold text-[#121d17] focus:outline-none">
                        @foreach($instituicoes as $inst)
                            <option value="{{ $inst['id_instituicao'] }}">{{ $inst['nome'] }} ({{ $inst['dominio'] }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="p-4">
                    <label for="cadastro-curso" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">CURSO VINCULADO</label>
                    <select id="cadastro-curso" name="id_curso" class="mt-1 w-full bg-transparent text-[14.5px] font-semibold text-[#121d17] focus:outline-none">
                        <option>Sistemas de Informação</option>
                        <option selected>Design</option>
                        <option>Engenharia Mecânica</option>
                        <option>Engenharia Civil</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Endereço Composto para Sincronização de Percursos + Habilitação Condutor --}}
        <div class="mt-4 space-y-4 lg:col-span-6 lg:mt-0">
            <div class="uni-card divide-y divide-[#eef2ef] overflow-hidden">
                <div class="bg-[#f4f7f5] px-4 py-2.5">
                    <p class="text-[10.5px] font-bold tracking-wider uppercase text-[#5c6b63]">Endereço para Match de Rotas</p>
                </div>

                <div class="grid grid-cols-3 divide-x divide-[#eef2ef]">
                    <div class="col-span-2 p-4">
                        <label for="end-cep" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">CEP</label>
                        <input id="end-cep" name="cep" type="text" value="{{ $usuario['endereco']['cep'] }}"
                               class="mt-1 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                    <div class="p-4">
                        <label for="end-uf" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">UF</label>
                        <input id="end-uf" name="uf" type="text" maxlength="2" value="{{ $usuario['endereco']['uf'] }}"
                               class="mt-1 w-full text-[14px] font-semibold uppercase text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                    <div class="p-4">
                        <label for="end-municipio" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">MUNICÍPIO</label>
                        <input id="end-municipio" name="municipio" type="text" value="{{ $usuario['endereco']['municipio'] }}"
                               class="mt-1 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                    <div class="p-4">
                        <label for="end-bairro" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">BAIRRO</label>
                        <input id="end-bairro" name="bairro" type="text" value="{{ $usuario['endereco']['bairro'] }}"
                               class="mt-1 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-3 divide-x divide-[#eef2ef]">
                    <div class="col-span-2 p-4">
                        <label for="end-rua" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">RUA / COMPLEMENTO</label>
                        <input id="end-rua" name="rua" type="text" value="{{ $usuario['endereco']['rua'] }}"
                               class="mt-1 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                    <div class="p-4">
                        <label for="end-num" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">Nº</label>
                        <input id="end-num" name="num_residencia" type="text" value="{{ $usuario['endereco']['num_residencia'] }}"
                               class="mt-1 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>
            </div>

            {{-- Atuação como Condutor (CNH - RF02 / RF11) --}}
            <div class="uni-card p-4">
                <label class="flex items-center justify-between gap-3">
                    <span>
                        <span class="block text-[14px] font-bold text-[#121d17]">Habilitar atuação como Condutor</span>
                        <span class="block text-[12px] text-[#7a867f]">Permite alternar entre Passageiro e Condutor (RF11)</span>
                    </span>
                    <input id="cadastro-quero-conduzir" type="checkbox" checked class="h-5 w-5 accent-[#225e43]" />
                </label>

                <div id="cadastro-campos-condutor" class="mt-3.5 border-t border-[#eef2ef] pt-3.5">
                    <label for="cadastro-cnh" class="block text-[10px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">NÚMERO DA CNH (11 DÍGITOS)</label>
                    <input id="cadastro-cnh" name="num_cnh" type="text" maxlength="11" value="{{ $usuario['num_cnh'] }}"
                           class="mt-1 w-full rounded-xl border border-[#dce3df] bg-[#f8faf8] px-3.5 py-2.5 text-[14px] font-semibold text-[#121d17] focus:border-[#225e43] focus:bg-white focus:outline-none" />
                </div>
            </div>

            <button type="submit"
                    class="flex h-[52px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[15px] font-bold text-white shadow-xs transition hover:bg-[#194b35]">
                Salvar dados institucionais
            </button>
        </div>
    </form>
@endsection

