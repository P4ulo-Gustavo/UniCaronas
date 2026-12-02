<?php

namespace App\Http\Controllers;

use App\Models\Motorista;
use App\Models\Users;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        return view('pages.home', [
            'activeTab' => 'inicio',
            'modoInicial' => $modoInicial,
            'usuario' => $usuario,
            'rotinaBusca' => [
                'origem' => $origemPadrao,
                'destino' => $usuario['instituicao'],
                'dias_horario' => 'Seg–Sex · 07:30',
            ],
            'rotaCondutor' => $this->buscarRotaDoCondutor($usuario['id_motorista']),
            'caronas' => $this->listarCaronasCompativeis(),
            'solicitacoes' => $this->listarSolicitacoesPendentes($usuario['id_motorista']),
            'veiculos' => $this->listarVeiculosCondutor($usuario['id_motorista']),
            'notificacoes' => $this->listarNotificacoes($usuario['id_usuario'], $usuario['id_motorista']),
        ]);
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
                    'id_chat' => (int) $item['id_carona'],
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
                        'id_chat' => (int) $item['id_contrato'],
                    ];
                    break;
                }
            }
        }

        $rotinasDb = DB::select(
            "SELECT ci.id_contrato, ci.valor, ci.data_contratacao,
                    cc.origem, cc.destino, u_mot.nome AS motorista
             FROM contrato_individual ci
             INNER JOIN passageiro p ON p.id_passageiro = ci.id_passageiro
             INNER JOIN contrato_coletivo cc ON cc.id_contrato = ci.id_contrato
             INNER JOIN motorista m ON m.id_motorista = cc.id_motorista
             INNER JOIN usuario u_mot ON u_mot.id_usuario = m.id_usuario
             WHERE p.id_usuario = ? AND ci.status = 'Ativo'",
            [$idUsuario]
        );

        $rotinasSemanais = [];
        foreach ($rotinasDb as $rotina) {
            $rotinasSemanais[] = [
                'id_contrato' => (int) $rotina->id_contrato,
                'horario' => 'Ativo',
                'dias' => 'ROTA FIXA',
                'trajeto' => $rotina->origem.' → '.$rotina->destino,
                'detalhe' => 'com '.$rotina->motorista.' · desde '.$rotina->data_contratacao,
                'valor_pessoa' => 'R$ '.number_format((float) $rotina->valor, 2, ',', '.'),
            ];
        }

        $canceladasDb = DB::select(
            "SELECT ci.id_contrato_individual, ci.data_contratacao, ci.valor,
                    cc.origem, cc.destino, u_mot.nome AS motorista
             FROM contrato_individual ci
             INNER JOIN passageiro p ON p.id_passageiro = ci.id_passageiro
             INNER JOIN contrato_coletivo cc ON cc.id_contrato = ci.id_contrato
             INNER JOIN motorista m ON m.id_motorista = cc.id_motorista
             INNER JOIN usuario u_mot ON u_mot.id_usuario = m.id_usuario
             WHERE p.id_usuario = ? AND ci.status = 'Cancelado'",
            [$idUsuario]
        );

        $viagensCanceladas = [];
        foreach ($canceladasDb as $canc) {
            $viagensCanceladas[] = [
                'id_carona' => (int) $canc->id_contrato_individual,
                'data' => $canc->data_contratacao,
                'horario_embarque' => 'Contrato #'.$canc->id_contrato_individual,
                'trajeto' => $canc->origem.' → '.$canc->destino,
                'motorista' => $canc->motorista,
                'motivo' => 'Contrato marcado como Cancelado no banco de dados.',
                'valor_pago' => 'R$ '.number_format((float) $canc->valor, 2, ',', '.'),
            ];
        }

        return view('pages.viagens', [
            'activeTab' => 'viagens',
            'usuario' => $usuario,
            'viagemEmAndamento' => $viagemEmAndamento,
            'rotinasSemanais' => $rotinasSemanais,
            'viagensRealizadas' => $viagensRealizadas,
            'viagensCanceladas' => $viagensCanceladas,
            'veiculos' => $this->listarVeiculosCondutor($idMotorista),
            'notificacoes' => $this->listarNotificacoes($idUsuario, $idMotorista),
        ]);
    }

    /**
     * Renderiza a tela de Chat com os contatos reais vinculados às rotas do usuário.
     */
    public function chat(Request $request): View
    {
        $usuario = $this->dadosUsuarioLogado();
        $conversas = $this->listarContatosDaRota($usuario['id_usuario'], $usuario['id_motorista']);
        $primeiroId = count($conversas) > 0 ? $conversas[0]['id_chat'] : 0;
        $chatAtivoId = (int) $request->query('conversa', (string) $primeiroId);

        return view('pages.chat', [
            'activeTab' => 'chat',
            'usuario' => $usuario,
            'conversas' => $conversas,
            'chatAtivoId' => $chatAtivoId,
            'veiculos' => $this->listarVeiculosCondutor($usuario['id_motorista']),
            'notificacoes' => $this->listarNotificacoes($usuario['id_usuario'], $usuario['id_motorista']),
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
            'notificacoes' => $this->listarNotificacoes($usuario['id_usuario'], $usuario['id_motorista']),
        ]);
    }

    /**
     * Executa e exibe as 10 consultas SQL da aplicação diretamente do banco de dados.
     */
    public function consultas(): View
    {
        $usuario = $this->dadosUsuarioLogado();
        $users = new Users;
        $motorista = new Motorista;

        $idUsuarioConsulta = $usuario['id_usuario'];
        $idMotoristaConsulta = $usuario['id_motorista'] ?? 1;

        $autenticacao = DB::select(
            'SELECT u.id_usuario, u.nome, u.email_institucional, p.id_passageiro, m.id_motorista
             FROM usuario u
             INNER JOIN curso c ON c.id_curso = u.id_curso
             INNER JOIN instituicao i ON i.id_instituicao = c.id_instituicao
             LEFT JOIN passageiro p ON p.id_usuario = u.id_usuario
             LEFT JOIN motorista m ON m.id_usuario = u.id_usuario
             WHERE u.email_institucional = ? AND u.ativo = TRUE AND i.ativa = TRUE',
            [$usuario['email_institucional']]
        );

        $cursoAtivo = DB::select(
            'SELECT c.id_curso, c.nome_curso, i.nome AS instituicao
             FROM curso c
             INNER JOIN instituicao i ON i.id_instituicao = c.id_instituicao
             WHERE c.ativo = TRUE AND i.ativa = TRUE
             ORDER BY c.id_curso ASC'
        );

        $perfilUsuario = $users->lerPropriosDados($idUsuarioConsulta);

        $listaAutenticacao = [];
        foreach ($autenticacao as $row) {
            $listaAutenticacao[] = (array) $row;
        }

        $listaCursos = [];
        foreach ($cursoAtivo as $row) {
            $listaCursos[] = (array) $row;
        }

        $listaConsultas = [
            [
                'numero' => 1,
                'titulo' => 'Consulta de autenticação do usuário',
                'conceitos' => 'INNER JOIN · LEFT JOIN · WHERE',
                'objetivo' => 'Valida o acesso do usuário ativo e retorna seus IDs de passageiro e motorista para a sessão.',
                'dados' => $listaAutenticacao,
            ],
            [
                'numero' => 2,
                'titulo' => 'Verificação de cursos e instituições ativos (RN01)',
                'conceitos' => 'INNER JOIN · WHERE · ORDER BY',
                'objetivo' => 'Lista os cursos e instituições ativos no banco para validação de cadastro.',
                'dados' => $listaCursos,
            ],
            [
                'numero' => 3,
                'titulo' => 'Caronas dadas pelo motorista (ID '.$idMotoristaConsulta.')',
                'conceitos' => 'INNER JOIN · COUNT · ORDER BY DESC',
                'objetivo' => 'Lista as caronas ofertadas pelo motorista com o número de passageiros ativos, da mais recente à mais antiga.',
                'dados' => $motorista->lerCaronasDadas($idMotoristaConsulta),
            ],
            [
                'numero' => 4,
                'titulo' => 'Rotas de carona disponíveis para busca',
                'conceitos' => 'INNER JOIN · LEFT JOIN · ORDER BY ASC',
                'objetivo' => 'Mostra rotas com vagas disponíveis, motorista, instituição e veículo ordenadas pelo menor valor.',
                'dados' => $users->lerCaronasBuscadas(),
            ],
            [
                'numero' => 5,
                'titulo' => 'Dados completos do perfil do usuário logado',
                'conceitos' => 'INNER JOIN · LEFT JOIN',
                'objetivo' => 'Retorna dados pessoais, curso, instituição e papéis (passageiro/motorista) sem expor a senha.',
                'dados' => $perfilUsuario !== null ? [$perfilUsuario] : [],
            ],
            [
                'numero' => 6,
                'titulo' => 'Veículos cadastrados do motorista (ID '.$idMotoristaConsulta.')',
                'conceitos' => 'INNER JOIN · ORDER BY DESC',
                'objetivo' => 'Lista os veículos vinculados ao motorista ordenados do ano mais novo ao mais antigo.',
                'dados' => $motorista->lerVeiculos($idMotoristaConsulta),
            ],
            [
                'numero' => 7,
                'titulo' => 'Histórico de viagens contratadas pelo passageiro',
                'conceitos' => 'INNER JOIN múltiplo · ORDER BY DESC',
                'objetivo' => 'Mostra as caronas vinculadas ao contrato do passageiro, motorista, status e valor pago.',
                'dados' => $users->historicoViagensPassageiro($idUsuarioConsulta),
            ],
            [
                'numero' => 8,
                'titulo' => 'Total de usuários, motoristas e passageiros por instituição',
                'conceitos' => 'LEFT OUTER JOIN · GROUP BY · COUNT · ORDER BY',
                'objetivo' => 'Agrupa por instituição e contabiliza quantos usuários, motoristas e passageiros pertencem a cada uma.',
                'dados' => $users->totalUsuariosPorInstituicao(),
            ],
            [
                'numero' => 9,
                'titulo' => 'Resumo de caronas realizadas e quilometragem por motorista',
                'conceitos' => 'INNER JOIN · GROUP BY · COUNT / SUM / AVG · ORDER BY DESC',
                'objetivo' => 'Calcula quantas caronas cada motorista realizou, a soma total de km rodados e a média de km por viagem.',
                'dados' => $motorista->resumoKmPorMotorista(),
            ],
            [
                'numero' => 10,
                'titulo' => 'Passageiros cadastrados sem contrato individual',
                'conceitos' => 'INNER JOIN · LEFT OUTER JOIN (IS NULL) · ORDER BY ASC',
                'objetivo' => 'Identifica passageiros cadastrados que ainda não contrataram nenhuma carona fixa no sistema.',
                'dados' => $users->passageirosSemContrato(),
            ],
        ];

        return view('pages.consultas', [
            'activeTab' => 'perfil',
            'usuario' => $usuario,
            'consultas' => $listaConsultas,
            'veiculos' => $this->listarVeiculosCondutor($usuario['id_motorista']),
            'notificacoes' => $this->listarNotificacoes($usuario['id_usuario'], $usuario['id_motorista']),
        ]);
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
            $contagem = DB::selectOne(
                'SELECT COUNT(DISTINCT ca.id_carona) AS total
                 FROM carona ca
                 INNER JOIN contrato_coletivo cc ON cc.id_contrato = ca.id_contrato
                 LEFT JOIN motorista m ON m.id_motorista = cc.id_motorista
                 LEFT JOIN contrato_individual ci ON ci.id_contrato = cc.id_contrato
                 LEFT JOIN passageiro p ON p.id_passageiro = ci.id_passageiro
                 WHERE m.id_usuario = ? OR p.id_usuario = ?',
                [$idUsuario, $idUsuario]
            );
            $totalCaronas = $contagem !== null ? (int) $contagem->total : 0;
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
     * Busca a rota fixa cadastrada pelo condutor logado via SQL puro.
     *
     * @return array<string, mixed>|null
     */
    private function buscarRotaDoCondutor(?int $idMotorista): ?array
    {
        if ($idMotorista === null) {
            return null;
        }

        $rota = DB::selectOne(
            'SELECT id_contrato, vagas_disponiveis, valor_total_estimado, origem, destino
             FROM contrato_coletivo
             WHERE id_motorista = ?
             ORDER BY id_contrato DESC
             LIMIT 1',
            [$idMotorista]
        );

        if ($rota === null) {
            return null;
        }

        $ativos = DB::selectOne(
            "SELECT COUNT(*) AS total
             FROM contrato_individual
             WHERE id_contrato = ? AND status = 'Ativo'",
            [$rota->id_contrato]
        );

        $ocupadas = $ativos !== null ? (int) $ativos->total : 0;
        $totais = max($ocupadas + (int) $rota->vagas_disponiveis, 1);
        $valorPessoa = number_format(((float) $rota->valor_total_estimado) / $totais, 2, ',', '.');

        return [
            'id_contrato' => (int) $rota->id_contrato,
            'semestre' => 'ROTA FIXA · CONTRATO #'.$rota->id_contrato,
            'titulo' => 'Casa → Campus',
            'origem_curta' => $rota->origem,
            'destino_curto' => $rota->destino,
            'recorrencia' => 'Seg–Sex',
            'vagas_ocupadas' => $ocupadas,
            'vagas_totais' => $totais,
            'horario_saida' => '07:30',
            'valor_pessoa' => $valorPessoa,
        ];
    }

    /**
     * Lista rotas de carona disponíveis diretamente do banco via Users::lerCaronasBuscadas().
     *
     * @return list<array<string, mixed>>
     */
    private function listarCaronasCompativeis(): array
    {
        $registros = (new Users)->lerCaronasBuscadas();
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

            $caronas[] = [
                'id_carona' => $idContrato,
                'motorista' => $item['motorista'],
                'iniciais' => $this->gerarIniciais($item['motorista']),
                'avatar_bg' => '#d8e8f2',
                'avatar_cor' => '#24506e',
                'avaliacao' => 5.0,
                'avaliacao_formatada' => 'Verificado',
                'verificado' => true,
                'genero' => 'Sem preferência',
                'curso' => $item['instituicao'],
                'horario' => '07:30',
                'tag_rotina' => 'Rota fixa · Contrato #'.$idContrato,
                'origem' => $item['origem'],
                'destino' => $item['destino'],
                'vagas' => $vagas,
                'preco' => number_format($valorPessoa, 2, ',', '.'),
                'veiculo' => trim(($item['modelo'] ?? 'Veículo').' · '.($item['cor'] ?? '').' · '.($item['placa'] ?? '')),
                'destaque_inicial' => count($caronas) < 3,
            ];
        }

        return $caronas;
    }

    /**
     * Lista solicitações pendentes no banco para as rotas do condutor logado via SQL puro.
     *
     * @return list<array<string, mixed>>
     */
    private function listarSolicitacoesPendentes(?int $idMotorista): array
    {
        if ($idMotorista === null) {
            return [];
        }

        $sql = "SELECT ci.id_contrato_individual, ci.data_contratacao, ci.valor,
                       u.nome, c.nome_curso, cc.origem, cc.destino
                FROM contrato_individual ci
                INNER JOIN passageiro p ON p.id_passageiro = ci.id_passageiro
                INNER JOIN usuario u ON u.id_usuario = p.id_usuario
                INNER JOIN curso c ON c.id_curso = u.id_curso
                INNER JOIN contrato_coletivo cc ON cc.id_contrato = ci.id_contrato
                WHERE cc.id_motorista = ?
                  AND ci.status = 'Pendente'
                ORDER BY ci.data_contratacao DESC";

        $registros = DB::select($sql, [$idMotorista]);
        $lista = [];

        foreach ($registros as $item) {
            $lista[] = [
                'id_solicitacao' => (int) $item->id_contrato_individual,
                'nome' => $item->nome,
                'iniciais' => $this->gerarIniciais($item->nome),
                'avatar_bg' => '#dbeddf',
                'avatar_cor' => '#1f5c42',
                'avaliacao' => 'Verificado',
                'curso' => $item->nome_curso,
                'texto_antes' => 'Solicitou vaga na rota ',
                'texto_destaque' => $item->origem.' → '.$item->destino,
                'texto_depois' => ' (R$ '.number_format((float) $item->valor, 2, ',', '.').' em '.$item->data_contratacao.').',
            ];
        }

        return $lista;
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
     * Lista contatos reais de carona (motoristas ou passageiros dos contratos do usuário) via SQL.
     *
     * @return list<array<string, mixed>>
     */
    private function listarContatosDaRota(int $idUsuario, ?int $idMotorista): array
    {
        $conversas = [];

        $comoPassageiro = DB::select(
            'SELECT cc.id_contrato, cc.origem, cc.destino, ci.status, ci.data_contratacao,
                    u_mot.nome AS contato
             FROM contrato_individual ci
             INNER JOIN passageiro p ON p.id_passageiro = ci.id_passageiro
             INNER JOIN contrato_coletivo cc ON cc.id_contrato = ci.id_contrato
             INNER JOIN motorista m ON m.id_motorista = cc.id_motorista
             INNER JOIN usuario u_mot ON u_mot.id_usuario = m.id_usuario
             WHERE p.id_usuario = ?',
            [$idUsuario]
        );

        foreach ($comoPassageiro as $item) {
            $conversas[] = [
                'id_chat' => (int) $item->id_contrato,
                'tipo' => 'Individual',
                'nome' => $item->contato,
                'subtitulo' => $item->origem.' → '.$item->destino.' · '.$item->status,
                'iniciais' => $this->gerarIniciais($item->contato),
                'avatar_bg' => '#d8e8f2',
                'avatar_cor' => '#24506e',
                'horario_ultima' => $item->data_contratacao,
                'nao_lidas' => 0,
                'online' => true,
                'mensagens' => [],
            ];
        }

        if ($idMotorista !== null) {
            $comoMotorista = DB::select(
                'SELECT ci.id_contrato_individual, cc.origem, cc.destino, ci.status, ci.data_contratacao,
                        u_pas.nome AS contato
                 FROM contrato_individual ci
                 INNER JOIN contrato_coletivo cc ON cc.id_contrato = ci.id_contrato
                 INNER JOIN passageiro p ON p.id_passageiro = ci.id_passageiro
                 INNER JOIN usuario u_pas ON u_pas.id_usuario = p.id_usuario
                 WHERE cc.id_motorista = ?',
                [$idMotorista]
            );

            foreach ($comoMotorista as $item) {
                $conversas[] = [
                    'id_chat' => 1000 + (int) $item->id_contrato_individual,
                    'tipo' => 'Individual',
                    'nome' => $item->contato,
                    'subtitulo' => $item->origem.' → '.$item->destino.' · '.$item->status,
                    'iniciais' => $this->gerarIniciais($item->contato),
                    'avatar_bg' => '#dbeddf',
                    'avatar_cor' => '#1f5c42',
                    'horario_ultima' => $item->data_contratacao,
                    'nao_lidas' => 0,
                    'online' => true,
                    'mensagens' => [],
                ];
            }
        }

        return $conversas;
    }

    /**
     * Gera notificações a partir dos registros reais do banco (solicitações pendentes e caronas agendadas).
     *
     * @return list<array<string, mixed>>
     */
    private function listarNotificacoes(int $idUsuario, ?int $idMotorista): array
    {
        $notificacoes = [];

        foreach ($this->listarSolicitacoesPendentes($idMotorista) as $sol) {
            $notificacoes[] = [
                'id' => $sol['id_solicitacao'],
                'titulo' => 'Solicitação pendente',
                'descricao' => $sol['nome'].' ('.$sol['curso'].') solicitou vaga na rota '.$sol['texto_destaque'].'.',
                'tempo' => 'Pendente',
                'nao_lida' => true,
            ];
        }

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
