{{-- Janela Sobreposta: Editar Dados da Conta --}}
<div id="modal-editar-perfil" class="uni-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="titulo-modal-editar-perfil" aria-hidden="true">
    <div class="uni-sheet">
        <div class="mx-auto h-1 w-10 rounded-full bg-[#d5ddd8]"></div>

        <div class="mt-4 flex items-start justify-between gap-3">
            <div>
                <p class="uni-eyebrow">MINHA CONTA</p>
                <h2 id="titulo-modal-editar-perfil" class="mt-0.5 text-[22px] font-bold tracking-[-0.015em] text-[#121d17]">
                    Atualizar dados da conta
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

        <form id="form-editar-perfil" method="POST" action="{{ route('perfil.atualizar') }}" class="mt-4 space-y-3.5">
            @csrf
            @method('PUT')

            <div class="divide-y divide-[#eef2ef] rounded-[18px] border border-[#dce3df] bg-white">
                <div class="px-4 py-3">
                    <label for="perfil-nome" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">NOME COMPLETO</label>
                    <input id="perfil-nome"
                           name="nome"
                           type="text"
                           required
                           maxlength="100"
                           value="{{ old('nome', $usuario['nome']) }}"
                           class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                </div>

                <div class="grid grid-cols-3 divide-x divide-[#eef2ef]">
                    <div class="px-4 py-3">
                        <label for="perfil-idade" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">IDADE</label>
                        <input id="perfil-idade"
                               name="idade"
                               type="number"
                               min="16"
                               max="99"
                               required
                               value="{{ old('idade', $usuario['idade']) }}"
                               class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>

                    <div class="px-4 py-3">
                        <label for="perfil-sexo" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">SEXO</label>
                        <select id="perfil-sexo" name="sexo" class="mt-0.5 w-full bg-transparent text-[14px] font-semibold text-[#121d17] focus:outline-none">
                            <option value="" @selected(old('sexo', $usuario['sexo']) === '')>Não informar</option>
                            <option value="M" @selected(old('sexo', $usuario['sexo']) === 'M')>Masculino</option>
                            <option value="F" @selected(old('sexo', $usuario['sexo']) === 'F')>Feminino</option>
                        </select>
                    </div>

                    <div class="px-4 py-3">
                        <label for="perfil-uf" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">UF</label>
                        <input id="perfil-uf"
                               name="uf"
                               type="text"
                               maxlength="2"
                               required
                               value="{{ old('uf', $usuario['endereco']['uf']) }}"
                               class="mt-0.5 w-full text-[14px] font-semibold uppercase text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                    <div class="px-4 py-3">
                        <label for="perfil-telefone" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">TELEFONE</label>
                        <input id="perfil-telefone"
                               name="telefone"
                               type="text"
                               required
                               maxlength="20"
                               value="{{ old('telefone', $usuario['telefone']) }}"
                               class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>

                    <div class="px-4 py-3">
                        <label for="perfil-cep" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">CEP</label>
                        <input id="perfil-cep"
                               name="cep"
                               type="text"
                               required
                               maxlength="9"
                               value="{{ old('cep', $usuario['endereco']['cep']) }}"
                               class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                    <div class="px-4 py-3">
                        <label for="perfil-municipio" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">MUNICÍPIO</label>
                        <input id="perfil-municipio"
                               name="municipio"
                               type="text"
                               required
                               maxlength="100"
                               value="{{ old('municipio', $usuario['endereco']['municipio']) }}"
                               class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>

                    <div class="px-4 py-3">
                        <label for="perfil-bairro" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">BAIRRO</label>
                        <input id="perfil-bairro"
                               name="bairro"
                               type="text"
                               maxlength="100"
                               value="{{ old('bairro', $usuario['endereco']['bairro']) }}"
                               class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-3 divide-x divide-[#eef2ef]">
                    <div class="col-span-2 px-4 py-3">
                        <label for="perfil-rua" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">RUA / ENDEREÇO</label>
                        <input id="perfil-rua"
                               name="rua"
                               type="text"
                               maxlength="150"
                               value="{{ old('rua', $usuario['endereco']['rua']) }}"
                               class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>

                    <div class="px-4 py-3">
                        <label for="perfil-num" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">NÚMERO</label>
                        <input id="perfil-num"
                               name="num_residencia"
                               type="text"
                               maxlength="10"
                               value="{{ old('num_residencia', $usuario['endereco']['num_residencia']) }}"
                               class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>

                <div class="px-4 py-3">
                    <label for="perfil-cnh" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">CNH (OPCIONAL · HABILITA PERFIL MOTORISTA)</label>
                    <input id="perfil-cnh"
                           name="num_cnh"
                           type="text"
                           maxlength="11"
                           value="{{ old('num_cnh', $usuario['id_motorista'] !== null ? $usuario['num_cnh'] : '') }}"
                           placeholder="Informe 11 dígitos para atuar como motorista"
                           class="mt-0.5 w-full text-[14px] font-semibold text-[#121d17] focus:outline-none" />
                </div>

                <div class="grid grid-cols-2 divide-x divide-[#eef2ef]">
                    <div class="px-4 py-3">
                        <label for="perfil-nova-senha" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">NOVA SENHA (OPCIONAL)</label>
                        <input id="perfil-nova-senha"
                               name="nova_senha"
                               type="password"
                               minlength="8"
                               placeholder="Mínimo 8 caracteres"
                               class="mt-0.5 w-full text-[13.5px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>

                    <div class="px-4 py-3">
                        <label for="perfil-nova-senha-confirm" class="block text-[9.5px] font-semibold tracking-[0.07em] uppercase text-[#8b9690]">CONFIRMAR NOVA SENHA</label>
                        <input id="perfil-nova-senha-confirm"
                               name="nova_senha_confirmation"
                               type="password"
                               minlength="8"
                               placeholder="Repita a nova senha"
                               class="mt-0.5 w-full text-[13.5px] font-semibold text-[#121d17] focus:outline-none" />
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="flex h-[50px] w-full items-center justify-center rounded-[16px] bg-[#225e43] text-[14.5px] font-bold text-white shadow-xs transition hover:bg-[#194b35]">
                Salvar alterações da conta
            </button>
        </form>
    </div>
</div>

