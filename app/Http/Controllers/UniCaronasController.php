<?php

namespace App\Http\Controllers;

use App\Models\Motorista;
use App\Models\Users;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class UniCaronasController extends Controller
{
    /**
     * Renderiza a Tela Inicial (Modo Passageiro e Modo Condutor) com dados reais do banco.
     */
    public function index(Request $request): View
    {
        $modoInicial = $request->query('modo', 'passageiro') === 'condutor' ? 'condutor' : 'passageiro';
        $usuario = $this->dadosUsuarioLogado();

        $origemPadrao = $usuario['endereco']['rua'] !== ''
            ? $usuario['endereco']['rua']
            : ($usuario['endereco']['bairro'] !== '' ? $usuario['endereco']['bairro'] : $usuario['endereco']['municipio']);

        $origemBusca = trim((string) $request->query('origem', ''));
        $destinoBusca = trim((string) $request->query('destino', ''));
        $generoParam = trim((string) $request->query('genero', 'Sem preferência'));

        $sexoSql = '';
        $generoLabel = 'Sem preferência';

        if ($generoParam === 'Feminino' || $generoParam === 'F') {
            $sexoSql = 'F';
            $generoLabel = 'Feminino';
        } elseif ($generoParam === 'Masculino' || $generoParam === 'M') {
            $sexoSql = 'M';
            $generoLabel = 'Masculino';
        }

        $buscaAtiva = $origemBusca !== '' || $destinoBusca !== '' || $sexoSql !== '';
        $contratosCondutor = $this->listarContratosDoCondutor($usuario['id_motorista']);

        return view('pages.home', [
            'activeTab' => 'inicio',
            'modoInicial' => $modoInicial,
            'usuario' => $usuario,
            'rotinaBusca' => [
                'origem' => $origemPadrao,
                'destino' => $usuario['instituicao'],
                'dias_horario' => 'Seg–Sex · 07:30',
            ],
            'filtrosBusca' => [
                'origem' => $origemBusca,
                'destino' => $destinoBusca,
                'genero' => $generoLabel,
                'ativo' => $buscaAtiva,
            ],
            'rotaCondutor' => $contratosCondutor[0] ?? null,
            'contratosCondutor' => $contratosCondutor,
            'caronas' => $this->listarCaronasCompativeis($origemBusca, $destinoBusca, $sexoSql, $buscaAtiva),
            'solicitacoes' => [],
            'veiculos' => $this->listarVeiculosCondutor($usuario['id_motorista']),
            'notificacoes' => $this->listarNotificacoes($usuario['id_usuario']),
        ]);
    }

    /**
     * Salva um novo contrato coletivo e carona no banco de dados (Motorista::disponibilizarCarona).
     */
    public function criarCarona(Request $request): RedirectResponse
    {
        $usuario = $this->dadosUsuarioLogado();

        if ($usuario['id_motorista'] === null) {
            return redirect()
                ->route('home', ['modo' => 'condutor'])
                ->with('erro', 'Apenas usuários cadastrados como motorista (com CNH) podem publicar caronas.');
        }

        $dados = $request->validate([
            'origem' => ['required', 'string', 'max:150'],
            'destino' => ['required', 'string', 'max:150'],
            'vagas_disponiveis' => ['required', 'integer', 'min:1', 'max:4'],
            'valor_total_estimado' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
            'data' => ['required', 'date'],
            'total_percorrido' => ['nullable', 'numeric', 'min:0', 'max:9999.99'],
        ]);

        $resultado = (new Motorista)->disponibilizarCarona((int) $usuario['id_motorista'], [
            'origem' => trim($dados['origem']),
            'destino' => trim($dados['destino']),
            'vagas_disponiveis' => (int) $dados['vagas_disponiveis'],
            'valor_total_estimado' => (float) $dados['valor_total_estimado'],
            'data' => $dados['data'],
            'realizado' => false,
            'total_percorrido' => (float) ($dados['total_percorrido'] ?? 0),
        ]);

        return redirect()
            ->route('home', ['modo' => 'condutor'])
            ->with(
                'sucesso',
                'Carona publicada com sucesso! Contrato coletivo #'.$resultado['id_contrato'].' salvo no banco de dados.'
            );
    }

    /**
     * Atualiza um contrato coletivo pertencente ao motorista autenticado via SQL puro.
     */
    public function atualizarContratoColetivo(Request $request, int $idContrato): RedirectResponse
    {
        $usuario = $this->dadosUsuarioLogado();

        if ($usuario['id_motorista'] === null) {
            return redirect()
                ->route('home', ['modo' => 'condutor'])
                ->with('erro', 'Apenas motoristas podem atualizar contratos coletivos.');
        }

        $dados = $request->validate([
            'origem' => ['required', 'string', 'max:150'],
            'destino' => ['required', 'string', 'max:150'],
            'vagas_disponiveis' => ['required', 'integer', 'min:1', 'max:4'],
            'valor_total_estimado' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
            'data' => ['nullable', 'date'],
            'total_percorrido' => ['nullable', 'numeric', 'min:0', 'max:9999.99'],
        ]);

        $atualizado = (new Motorista)->atualizarContratoColetivo((int) $usuario['id_motorista'], $idContrato, [
            'origem' => trim($dados['origem']),
            'destino' => trim($dados['destino']),
            'vagas_disponiveis' => (int) $dados['vagas_disponiveis'],
            'valor_total_estimado' => (float) $dados['valor_total_estimado'],
            'data' => $dados['data'] ?? null,
            'total_percorrido' => (float) ($dados['total_percorrido'] ?? 0),
        ]);

        if (! $atualizado) {
            return redirect()
                ->route('home', ['modo' => 'condutor'])
                ->with('erro', 'Contrato coletivo não encontrado ou não pertence ao seu perfil.');
        }

        return redirect()
            ->route('home', ['modo' => 'condutor'])
            ->with('sucesso', 'Contrato coletivo #'.$idContrato.' atualizado com sucesso!');
    }

    /**
     * Exclui um contrato coletivo pertencente ao motorista autenticado via SQL puro.
     */
    public function excluirContratoColetivo(int $idContrato): RedirectResponse
    {
        $usuario = $this->dadosUsuarioLogado();

        if ($usuario['id_motorista'] === null) {
            return redirect()
                ->route('home', ['modo' => 'condutor'])
                ->with('erro', 'Apenas motoristas podem excluir contratos coletivos.');
        }

        $excluidos = (new Motorista)->excluirContratoColetivo((int) $usuario['id_motorista'], $idContrato);

        if ($excluidos === 0) {
            return redirect()
                ->route('home', ['modo' => 'condutor'])
                ->with('erro', 'Contrato coletivo não encontrado ou não pertence ao seu perfil.');
        }

        return redirect()
            ->route('home', ['modo' => 'condutor'])
            ->with('sucesso', 'Contrato coletivo #'.$idContrato.' excluído com sucesso!');
    }

    /**
     * Renderiza a tela Minhas Viagens (Agendadas, Realizadas e Canceladas) com dados reais do banco.
     */
    public function viagens(): View
    {
        $usuario = $this->dadosUsuarioLogado();
        $idUsuario = $usuario['id_usuario'];
        $idMotorista = $usuario['id_motorista'];

        $users = new Users;
        $historico = $users->historicoViagensPassageiro($idUsuario);

        $viagemEmAndamento = null;
        $viagensRealizadas = [];

        foreach ($historico as $item) {
            if (! $item['realizado'] && $viagemEmAndamento === null) {
                $viagemEmAndamento = [
                    'id_carona' => (int) $item['id_carona'],
                    'status' => 'AGENDADA',
                    'estimativa' => 'Data: '.$item['data'],
                    'iniciais' => $this->gerarIniciais($item['motorista']),
                    'avatar_bg' => '#d8e8f2',
                    'avatar_cor' => '#24506e',
                    'motorista' => $item['motorista'],
                    'veiculo_resumo' => $item['origem'].' → '.$item['destino'],
                    'destino' => $item['destino'],
                    'horario_chegada' => $item['data'],
                    'valor_pago' => 'R$ '.number_format((float) $item['valor'], 2, ',', '.'),
                ];
            } elseif ($item['realizado']) {
                $viagensRealizadas[] = [
                    'id_carona' => (int) $item['id_carona'],
                    'data' => $item['data'],
                    'horario_embarque' => number_format((float) $item['total_percorrido'], 1, ',', '.').' km',
                    'trajeto' => $item['origem'].' → '.$item['destino'],
                    'motorista' => $item['motorista'],
                    'iniciais' => $this->gerarIniciais($item['motorista']),
                    'avatar_bg' => '#d8e8f2',
                    'avatar_cor' => '#24506e',
                    'participantes' => [$usuario['nome']],
                    'valor_pago' => 'R$ '.number_format((float) $item['valor'], 2, ',', '.'),
                    'avaliada' => false,
                    'nota_dada' => null,
                ];
            }
        }

        if ($viagemEmAndamento === null && $idMotorista !== null) {
            $caronasMotorista = (new Motorista)->lerCaronasDadas($idMotorista);
            foreach ($caronasMotorista as $item) {
                if (! $item['realizado']) {
                    $viagemEmAndamento = [
                        'id_carona' => (int) $item['id_carona'],
                        'status' => 'COMO CONDUTOR',
                        'estimativa' => 'Data: '.$item['data'],
                        'iniciais' => $usuario['iniciais'],
                        'avatar_bg' => '#dbeddf',
                        'avatar_cor' => '#1f5c42',
                        'motorista' => $usuario['nome'],
                        'veiculo_resumo' => $item['origem'].' → '.$item['destino'],
                        'destino' => $item['destino'],
                        'horario_chegada' => $item['data'],
                        'valor_pago' => 'R$ '.number_format((float) $item['valor_total_estimado'], 2, ',', '.'),
                    ];
                    break;
                }
            }
        }

        $rotinasSemanais = [];
        $rotasVistas = [];
        foreach ($historico as $item) {
            $chave = $item['origem'].'|'.$item['destino'].'|'.$item['motorista'];
            if (isset($rotasVistas[$chave])) {
                continue;
            }
            $rotasVistas[$chave] = true;

            $rotinasSemanais[] = [
                'id_contrato' => (int) $item['id_carona'],
                'horario' => 'Ativo',
                'dias' => 'ROTA FIXA',
                'trajeto' => $item['origem'].' → '.$item['destino'],
                'detalhe' => 'com '.$item['motorista'],
                'valor_pessoa' => 'R$ '.number_format((float) $item['valor'], 2, ',', '.'),
            ];
        }

        return view('pages.viagens', [
            'activeTab' => 'viagens',
            'usuario' => $usuario,
            'viagemEmAndamento' => $viagemEmAndamento,
            'rotinasSemanais' => $rotinasSemanais,
            'viagensRealizadas' => $viagensRealizadas,
            'viagensCanceladas' => [],
            'veiculos' => $this->listarVeiculosCondutor($idMotorista),
            'notificacoes' => $this->listarNotificacoes($idUsuario),
        ]);
    }

    /**
     * Renderiza a tela Meu Perfil com os dados reais do banco.
     */
    public function perfil(): View
    {
        $usuario = $this->dadosUsuarioLogado();

        return view('pages.perfil', [
            'activeTab' => 'perfil',
            'usuario' => $usuario,
            'veiculos' => $this->listarVeiculosCondutor($usuario['id_motorista']),
            'notificacoes' => $this->listarNotificacoes($usuario['id_usuario']),
        ]);
    }

    /**
     * Atualiza os dados cadastrais da conta do usuário autenticado via SQL puro.
     */
    public function atualizarPerfil(Request $request): RedirectResponse
    {
        $usuario = $this->dadosUsuarioLogado();

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'idade' => ['required', 'integer', 'min:16', 'max:99'],
            'telefone' => ['required', 'string', 'max:20'],
            'sexo' => ['nullable', 'in:M,F'],
            'uf' => ['required', 'string', 'size:2'],
            'municipio' => ['required', 'string', 'max:100'],
            'bairro' => ['nullable', 'string', 'max:100'],
            'rua' => ['nullable', 'string', 'max:150'],
            'num_residencia' => ['nullable', 'string', 'max:10'],
            'cep' => ['required', 'string', 'max:9'],
            'nova_senha' => ['nullable', 'string', 'min:8', 'confirmed'],
            'num_cnh' => ['nullable', 'string', 'max:11'],
        ], [
            'nova_senha.confirmed' => 'As novas senhas informadas não conferem.',
            'nova_senha.min' => 'A nova senha deve ter pelo menos 8 caracteres.',
        ]);

        try {
            $users = new Users;
            $users->atualizarConta($usuario['id_usuario'], $dados);
            $atualizado = $users->lerPropriosDados($usuario['id_usuario']);
        } catch (Throwable) {
            return redirect()
                ->route('perfil')
                ->withInput($request->except('nova_senha', 'nova_senha_confirmation'))
                ->with('erro', 'Não foi possível atualizar a conta. Verifique se a CNH informada já está em uso.');
        }

        if ($atualizado !== null) {
            $sessaoAtual = session('usuario_logado', []);
            $sessaoAtual['nome'] = $atualizado['nome'];
            $sessaoAtual['id_motorista'] = $atualizado['id_motorista'] ?? null;
            $request->session()->put('usuario_logado', $sessaoAtual);
        }

        return redirect()
            ->route('perfil')
            ->with('sucesso', 'Dados da conta atualizados com sucesso!');
    }

    /**
     * Exclui permanentemente a conta do usuário autenticado via SQL puro.
     */
    public function excluirPerfil(Request $request): RedirectResponse
    {
        $usuario = $this->dadosUsuarioLogado();

        (new Users)->excluirConta($usuario['id_usuario']);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Sua conta foi excluída permanentemente.');
    }

    /**
     * Cadastra um novo veículo para o motorista autenticado via SQL puro.
     */
    public function cadastrarVeiculo(Request $request): RedirectResponse
    {
        $usuario = $this->dadosUsuarioLogado();

        if ($usuario['id_motorista'] === null) {
            return redirect()
                ->back()
                ->with('erro', 'Apenas usuários cadastrados como motorista (com CNH) podem cadastrar veículos.');
        }

        $motorista = new Motorista;
        if (count($motorista->lerVeiculos((int) $usuario['id_motorista'])) >= 3) {
            return redirect()
                ->back()
                ->with('erro', 'Limite de 3 veículos atingido. Exclua um veículo antes de cadastrar outro.');
        }

        $dados = $request->validate([
            'fabricante' => ['required', 'string', 'max:50'],
            'modelo' => ['required', 'string', 'max:50'],
            'cor' => ['required', 'string', 'max:30'],
            'placa' => ['required', 'string', 'max:8'],
            'ano' => ['required', 'integer', 'min:1995', 'max:2027'],
        ]);

        try {
            $motorista->cadastrarVeiculo((int) $usuario['id_motorista'], [
                'fabricante' => trim($dados['fabricante']),
                'modelo' => trim($dados['modelo']),
                'cor' => trim($dados['cor']),
                'placa' => strtoupper(trim($dados['placa'])),
                'ano' => (int) $dados['ano'],
            ]);
        } catch (Throwable) {
            return redirect()
                ->back()
                ->withInput()
                ->with('erro', 'Não foi possível cadastrar o veículo. Verifique se a placa já está cadastrada.');
        }

        return redirect()
            ->back()
            ->with('sucesso', 'Veículo cadastrado com sucesso!');
    }

    /**
     * Exclui um veículo pertencente ao motorista autenticado via SQL puro.
     */
    public function excluirVeiculo(int $idCarro): RedirectResponse
    {
        $usuario = $this->dadosUsuarioLogado();

        if ($usuario['id_motorista'] === null) {
            return redirect()
                ->back()
                ->with('erro', 'Apenas motoristas podem excluir veículos.');
        }

        $excluidos = (new Motorista)->excluirVeiculo((int) $usuario['id_motorista'], $idCarro);

        if ($excluidos === 0) {
            return redirect()
                ->back()
                ->with('erro', 'Veículo não encontrado ou não pertence ao seu perfil.');
        }

        return redirect()
            ->back()
            ->with('sucesso', 'Veículo excluído com sucesso!');
    }

    /**
     * Carrega os dados reais do usuário autenticado via SQL (Users::lerPropriosDados).
     *
     * @return array<string, mixed>
     */
    private function dadosUsuarioLogado(): array
    {
        $sessao = session('usuario_logado', []);
        $idUsuario = (int) ($sessao['id_usuario'] ?? 0);
        $dadosBanco = $idUsuario > 0 ? (new Users)->lerPropriosDados($idUsuario) : null;

        $nome = (string) ($dadosBanco['nome'] ?? $sessao['nome'] ?? '');
        $partes = explode(' ', trim($nome));
        $primeiroNome = $partes[0] !== '' ? $partes[0] : 'Usuário';
        $idMotorista = isset($dadosBanco['id_motorista'])
            ? (int) $dadosBanco['id_motorista']
            : (isset($sessao['id_motorista']) ? (int) $sessao['id_motorista'] : null);

        $totalCaronas = 0;
        if ($idUsuario > 0) {
            $idsCaronas = [];
            foreach ((new Users)->historicoViagensPassageiro($idUsuario) as $item) {
                $idsCaronas[(int) $item['id_carona']] = true;
            }
            if ($idMotorista !== null) {
                foreach ((new Motorista)->lerCaronasDadas($idMotorista) as $item) {
                    $idsCaronas[(int) $item['id_carona']] = true;
                }
            }
            $totalCaronas = count($idsCaronas);
        }

        return [
            'id_usuario' => $idUsuario,
            'id_motorista' => $idMotorista,
            'primeiro_nome' => $primeiroNome,
            'nome' => $nome,
            'iniciais' => $this->gerarIniciais($nome),
            'idade' => (int) ($dadosBanco['idade'] ?? 0),
            'sexo' => (string) ($dadosBanco['sexo'] ?? ''),
            'email_institucional' => (string) ($dadosBanco['email_institucional'] ?? $sessao['email_institucional'] ?? ''),
            'telefone' => (string) ($dadosBanco['telefone'] ?? ''),
            'matricula' => (string) ($dadosBanco['matricula'] ?? ''),
            'curso' => (string) ($dadosBanco['nome_curso'] ?? ''),
            'instituicao' => (string) ($dadosBanco['instituicao'] ?? ''),
            'ativo' => (bool) ($dadosBanco['ativo'] ?? true),
            'usuario_tipo' => $idMotorista !== null ? 2 : 1,
            'num_cnh' => (string) ($dadosBanco['num_cnh'] ?? 'Não cadastrada'),
            'avaliacao' => '—',
            'total_caronas' => $totalCaronas,
            'sinalizacoes' => 0,
            'endereco' => [
                'pais' => (string) ($dadosBanco['pais'] ?? 'Brasil'),
                'uf' => (string) ($dadosBanco['uf'] ?? ''),
                'municipio' => (string) ($dadosBanco['municipio'] ?? ''),
                'bairro' => (string) ($dadosBanco['bairro'] ?? ''),
                'rua' => (string) ($dadosBanco['rua'] ?? ''),
                'num_residencia' => (string) ($dadosBanco['num_residencia'] ?? ''),
                'cep' => (string) ($dadosBanco['cep'] ?? ''),
            ],
        ];
    }

    /**
     * Lista todos os contratos coletivos cadastrados pelo condutor logado via SQL puro.
     *
     * @return list<array<string, mixed>>
     */
    private function listarContratosDoCondutor(?int $idMotorista): array
    {
        if ($idMotorista === null) {
            return [];
        }

        $registros = (new Motorista)->lerContratosColetivos($idMotorista);
        $lista = [];

        foreach ($registros as $rota) {
            $ocupadas = (int) $rota['vagas_ocupadas'];
            $vagasDisponiveis = (int) $rota['vagas_disponiveis'];
            $totais = max($ocupadas + $vagasDisponiveis, 1);
            $valorTotal = (float) $rota['valor_total_estimado'];
            $valorPessoa = number_format($valorTotal / ($vagasDisponiveis + 1), 2, ',', '.');

            $lista[] = [
                'id_contrato' => (int) $rota['id_contrato'],
                'semestre' => 'ROTA FIXA · CONTRATO #'.$rota['id_contrato'],
                'titulo' => 'Casa → Campus',
                'origem_curta' => $rota['origem'],
                'destino_curto' => $rota['destino'],
                'recorrencia' => 'Seg–Sex',
                'vagas_disponiveis' => $vagasDisponiveis,
                'vagas_ocupadas' => $ocupadas,
                'vagas_totais' => $totais,
                'horario_saida' => '07:30',
                'valor_total_estimado' => number_format($valorTotal, 2, '.', ''),
                'valor_total_formatado' => number_format($valorTotal, 2, ',', '.'),
                'valor_pessoa' => $valorPessoa,
                'data_carona' => (string) ($rota['data_carona'] ?? date('Y-m-d')),
                'total_percorrido' => number_format((float) ($rota['total_percorrido'] ?? 0), 1, '.', ''),
            ];
        }

        return $lista;
    }

    /**
     * Lista rotas de carona disponíveis diretamente do banco via Users::lerCaronasBuscadas().
     *
     * @return list<array<string, mixed>>
     */
    private function listarCaronasCompativeis(
        string $origem = '',
        string $destino = '',
        string $sexo = '',
        bool $mostrarTodas = false
    ): array {
        $registros = (new Users)->lerCaronasBuscadas($origem, $destino, $sexo);
        $caronas = [];
        $contratosVistos = [];

        foreach ($registros as $item) {
            $idContrato = (int) $item['id_contrato'];
            if (isset($contratosVistos[$idContrato])) {
                continue;
            }
            $contratosVistos[$idContrato] = true;

            $vagas = (int) $item['vagas_disponiveis'];
            $valorTotal = (float) $item['valor_total_estimado'];
            $valorPessoa = $vagas > 0 ? $valorTotal / ($vagas + 1) : $valorTotal;

            $sexoMotorista = (string) ($item['sexo_motorista'] ?? '');
            $generoMotorista = 'Sem preferência';
            if ($sexoMotorista === 'F') {
                $generoMotorista = 'Feminino';
            } elseif ($sexoMotorista === 'M') {
                $generoMotorista = 'Masculino';
            }

            $caronas[] = [
                'id_carona' => $idContrato,
                'motorista' => $item['motorista'],
                'iniciais' => $this->gerarIniciais($item['motorista']),
                'avatar_bg' => '#d8e8f2',
                'avatar_cor' => '#24506e',
                'avaliacao' => 5.0,
                'avaliacao_formatada' => 'Verificado',
                'verificado' => true,
                'genero' => $generoMotorista,
                'curso' => $item['instituicao'],
                'horario' => '07:30',
                'tag_rotina' => 'Rota fixa · Contrato #'.$idContrato,
                'origem' => $item['origem'],
                'destino' => $item['destino'],
                'vagas' => $vagas,
                'preco' => number_format($valorPessoa, 2, ',', '.'),
                'veiculo' => trim(($item['modelo'] ?? 'Veículo').' · '.($item['cor'] ?? '').' · '.($item['placa'] ?? '')),
                'destaque_inicial' => $mostrarTodas || count($caronas) < 3,
            ];
        }

        return $caronas;
    }

    /**
     * Lista os veículos reais do motorista logado via Motorista::lerVeiculos().
     *
     * @return list<array<string, mixed>>
     */
    private function listarVeiculosCondutor(?int $idMotorista): array
    {
        if ($idMotorista === null) {
            return [];
        }

        $registros = (new Motorista)->lerVeiculos($idMotorista);
        $veiculos = [];

        foreach ($registros as $indice => $item) {
            $veiculos[] = [
                'id_carro' => (int) $item['id_carro'],
                'fabricante' => $item['fabricante'],
                'modelo' => $item['fabricante'].' '.$item['modelo'],
                'cor' => $item['cor'],
                'ano' => (int) $item['ano'],
                'placa' => $item['placa'],
                'lugares' => '5 lugares',
                'validado' => true,
                'principal' => $indice === 0,
            ];
        }

        return $veiculos;
    }

    /**
     * Gera notificações a partir das caronas agendadas do usuário via Users::historicoViagensPassageiro().
     *
     * @return list<array<string, mixed>>
     */
    private function listarNotificacoes(int $idUsuario): array
    {
        $notificacoes = [];

        $agendadas = (new Users)->historicoViagensPassageiro($idUsuario);
        foreach ($agendadas as $item) {
            if (! $item['realizado']) {
                $notificacoes[] = [
                    'id' => 1000 + (int) $item['id_carona'],
                    'titulo' => 'Carona agendada',
                    'descricao' => $item['origem'].' → '.$item['destino'].' com '.$item['motorista'].'.',
                    'tempo' => $item['data'],
                    'nao_lida' => false,
                ];
            }
        }

        return $notificacoes;
    }

    /**
     * Extrai até duas iniciais de um nome completo.
     */
    private function gerarIniciais(string $nome): string
    {
        $partes = array_values(array_filter(explode(' ', trim($nome))));
        if (count($partes) === 0) {
            return 'UC';
        }

        $primeira = mb_substr($partes[0], 0, 1);
        $segunda = isset($partes[1]) ? mb_substr($partes[1], 0, 1) : '';

        return strtoupper($primeira.$segunda);
    }
}
