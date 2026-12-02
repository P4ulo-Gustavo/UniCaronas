<?php

namespace App\Http\Controllers;

use App\Models\Motorista;
use App\Models\Users;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class UniCaronasController extends Controller
{
    /**
     * Renderiza a Tela Inicial (Modo Passageiro e Modo Condutor).
     */
    public function index(Request $request): View
    {
        $modoInicial = $request->query('modo', 'passageiro') === 'condutor' ? 'condutor' : 'passageiro';

        return view('pages.home', [
            'activeTab' => 'inicio',
            'modoInicial' => $modoInicial,
            'usuario' => $this->dadosUsuarioLogado(),
            'rotinaBusca' => [
                'origem' => 'Residencial Alameda, Bloco B',
                'destino' => 'Campus Central · UniCentro',
                'dias_horario' => 'Seg–Sex · 07:30',
            ],
            'rotaCondutor' => [
                'semestre' => 'ROTA FIXA · SEMESTRE 2025.1',
                'titulo' => 'Casa → Campus',
                'origem_curta' => 'Residencial Alameda',
                'destino_curto' => 'UniCentro',
                'recorrencia' => 'Seg–Sex',
                'vagas_ocupadas' => 2,
                'vagas_totais' => 4,
                'horario_saida' => '07:30',
                'valor_pessoa' => '6,50',
            ],
            'caronas' => $this->listarCaronasCompativeis(),
            'solicitacoes' => $this->listarSolicitacoesPendentes(),
            'veiculos' => $this->listarVeiculosCondutor(),
            'notificacoes' => $this->listarNotificacoes(),
        ]);
    }

    /**
     * Renderiza a tela Minhas Viagens (Agendadas, Realizadas e Canceladas).
     */
    public function viagens(): View
    {
        return view('pages.viagens', [
            'activeTab' => 'viagens',
            'usuario' => $this->dadosUsuarioLogado(),
            'viagemEmAndamento' => [
                'id_carona' => 101,
                'status' => 'EM ANDAMENTO',
                'estimativa' => 'Chegada em 18 min',
                'iniciais' => 'CM',
                'avatar_bg' => '#d8e8f2',
                'avatar_cor' => '#24506e',
                'motorista' => 'Carlos Mendes',
                'veiculo_resumo' => 'Honda City · Branco · ABC-1D23',
                'destino' => 'UniCentro · Portão 2',
                'horario_chegada' => '08:02',
                'horario_partida' => '07:40',
                'valor_pago' => 'R$ 6,50',
                'id_chat' => 1,
            ],
            'rotinasSemanais' => [
                [
                    'id_contrato' => 301,
                    'horario' => '07:30',
                    'dias' => 'SEG–SEX',
                    'trajeto' => 'Casa → Campus Central',
                    'detalhe' => 'com André Costa · até 18/07',
                    'veiculo' => 'Toyota Corolla · Preto · QWE-2R45',
                    'valor_pessoa' => 'R$ 6,00',
                    'origem' => 'Residencial Alameda, Bloco B',
                    'destino' => 'Campus Central · Portão 1',
                ],
            ],
            'viagensRealizadas' => [
                [
                    'id_carona' => 88,
                    'data' => 'Ontem · 11/06/2026',
                    'horario_embarque' => '07:40',
                    'horario_chegada' => '08:05',
                    'trajeto' => 'Jardim das Flores → UniCentro · Portão 2',
                    'motorista' => 'Carlos Mendes',
                    'iniciais' => 'CM',
                    'avatar_bg' => '#d8e8f2',
                    'avatar_cor' => '#24506e',
                    'participantes' => ['Ana Souza', 'João Silva'],
                    'valor_pago' => 'R$ 6,50',
                    'avaliada' => false,
                    'nota_dada' => null,
                ],
                [
                    'id_carona' => 84,
                    'data' => 'Terça · 09/06/2026',
                    'horario_embarque' => '07:30',
                    'horario_chegada' => '07:58',
                    'trajeto' => 'Residencial Alameda → Campus Central',
                    'motorista' => 'André Costa',
                    'iniciais' => 'AC',
                    'avatar_bg' => '#e3eee6',
                    'avatar_cor' => '#1f5c42',
                    'participantes' => ['Mariana Rocha'],
                    'valor_pago' => 'R$ 6,00',
                    'avaliada' => true,
                    'nota_dada' => 5,
                ],
            ],
            'viagensCanceladas' => [
                [
                    'id_carona' => 79,
                    'data' => '04/06/2026',
                    'horario_embarque' => '07:30',
                    'trajeto' => 'Residencial Alameda → UniCentro · Portão 2',
                    'motorista' => 'Pedro Henrique',
                    'iniciais' => 'PH',
                    'motivo' => 'Cancelada pelo condutor com 50 min de antecedência (sem penalidade RN03).',
                    'sinalizacao_negativa' => false,
                    'valor_pago' => 'R$ 0,00',
                ],
            ],
            'veiculos' => $this->listarVeiculosCondutor(),
            'notificacoes' => $this->listarNotificacoes(),
        ]);
    }

    /**
     * Renderiza a tela de Chat Interno (Individual e Grupo da Rota).
     */
    public function chat(Request $request): View
    {
        $conversas = $this->listarConversas();
        $chatAtivoId = (int) $request->query('conversa', 1);

        return view('pages.chat', [
            'activeTab' => 'chat',
            'usuario' => $this->dadosUsuarioLogado(),
            'conversas' => $conversas,
            'chatAtivoId' => $chatAtivoId,
            'veiculos' => $this->listarVeiculosCondutor(),
            'notificacoes' => $this->listarNotificacoes(),
        ]);
    }

    /**
     * Renderiza a tela Meu Perfil (Conta, Vínculo Institucional, Estatísticas e Veículos).
     */
    public function perfil(): View
    {
        return view('pages.perfil', [
            'activeTab' => 'perfil',
            'usuario' => $this->dadosUsuarioLogado(),
            'instituicoes' => $this->listarInstituicoes(),
            'veiculos' => $this->listarVeiculosCondutor(),
            'notificacoes' => $this->listarNotificacoes(),
        ]);
    }

    /**
     * Executa e exibe as consultas SQL da aplicação diretamente do banco de dados.
     */
    public function consultas(): View
    {
        $users = new Users;
        $motorista = new Motorista;

        $autenticacao = DB::select(
            'SELECT u.id_usuario, u.nome, u.email_institucional, p.id_passageiro, m.id_motorista
             FROM usuario u
             INNER JOIN curso c ON c.id_curso = u.id_curso
             INNER JOIN instituicao i ON i.id_instituicao = c.id_instituicao
             LEFT JOIN passageiro p ON p.id_usuario = u.id_usuario
             LEFT JOIN motorista m ON m.id_usuario = u.id_usuario
             WHERE u.email_institucional = ? AND u.ativo = TRUE AND i.ativa = TRUE',
            ['marcos.alves@aluno.ifes.edu.br']
        );

        $cursoAtivo = DB::select(
            'SELECT c.id_curso, c.nome_curso, i.nome AS instituicao
             FROM curso c
             INNER JOIN instituicao i ON i.id_instituicao = c.id_instituicao
             WHERE c.id_curso = ? AND c.ativo = TRUE AND i.ativa = TRUE',
            [1]
        );

        $perfilUsuario = $users->lerPropriosDados(1);

        $listaConsultas = [
            [
                'numero' => 1,
                'titulo' => 'Consulta de autenticação do usuário',
                'conceitos' => 'INNER JOIN · LEFT JOIN · WHERE',
                'objetivo' => 'Valida o acesso de um usuário ativo e retorna seus IDs de passageiro e motorista para a sessão.',
                'dados' => array_map(static fn (object $row): array => (array) $row, $autenticacao),
            ],
            [
                'numero' => 2,
                'titulo' => 'Verificação de curso e instituição ativos (RN01)',
                'conceitos' => 'INNER JOIN · WHERE',
                'objetivo' => 'Confirma antes do cadastro se o curso existe e se tanto o curso quanto a instituição estão ativos.',
                'dados' => array_map(static fn (object $row): array => (array) $row, $cursoAtivo),
            ],
            [
                'numero' => 3,
                'titulo' => 'Caronas dadas pelo motorista (ID 1)',
                'conceitos' => 'INNER JOIN · COUNT · ORDER BY DESC',
                'objetivo' => 'Lista as caronas ofertadas por um motorista com o número de passageiros ativos, da mais recente à mais antiga.',
                'dados' => $motorista->lerCaronasDadas(1),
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
                'titulo' => 'Dados completos do perfil do usuário (ID 1)',
                'conceitos' => 'INNER JOIN · LEFT JOIN',
                'objetivo' => 'Retorna dados pessoais, curso, instituição e papéis (passageiro/motorista) sem expor a senha.',
                'dados' => $perfilUsuario !== null ? [$perfilUsuario] : [],
            ],
            [
                'numero' => 6,
                'titulo' => 'Veículos cadastrados do motorista (ID 1)',
                'conceitos' => 'INNER JOIN · ORDER BY DESC',
                'objetivo' => 'Lista os veículos vinculados a um motorista específico ordenados do ano mais novo ao mais antigo.',
                'dados' => $motorista->lerVeiculos(1),
            ],
            [
                'numero' => 7,
                'titulo' => 'Histórico de viagens contratadas pelo passageiro (Usuário 4)',
                'conceitos' => 'INNER JOIN múltiplo · ORDER BY DESC',
                'objetivo' => 'Mostra as caronas vinculadas ao contrato de um passageiro, motorista, status e valor pago.',
                'dados' => $users->historicoViagensPassageiro(4),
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
            'usuario' => $this->dadosUsuarioLogado(),
            'consultas' => $listaConsultas,
            'veiculos' => $this->listarVeiculosCondutor(),
            'notificacoes' => $this->listarNotificacoes(),
        ]);
    }

    /**
     * Carrega os dados do usuário autenticado a partir da sessão e do banco via SQL puro.
     *
     * @return array<string, mixed>
     */
    private function dadosUsuarioLogado(): array
    {
        $sessao = session('usuario_logado', []);
        $idUsuario = (int) ($sessao['id_usuario'] ?? 1);
        $dadosBanco = null;

        try {
            $dadosBanco = (new Users)->lerPropriosDados($idUsuario);
        } catch (Throwable) {
            $dadosBanco = null;
        }

        $nome = (string) ($dadosBanco['nome'] ?? $sessao['nome'] ?? 'Marcos Alves');
        $partes = preg_split('/\s+/', trim($nome)) ?: ['Marcos'];
        $primeiroNome = $partes[0];
        $iniciais = strtoupper(
            mb_substr($partes[0], 0, 1).(isset($partes[1]) ? mb_substr($partes[1], 0, 1) : '')
        );

        return [
            'id_usuario' => $idUsuario,
            'primeiro_nome' => $primeiroNome,
            'nome' => $nome,
            'iniciais' => $iniciais,
            'idade' => (int) ($dadosBanco['idade'] ?? 22),
            'sexo' => (string) ($dadosBanco['sexo'] ?? 'M'),
            'email_institucional' => (string) ($dadosBanco['email_institucional'] ?? $sessao['email_institucional'] ?? 'marcos.alves@aluno.ifes.edu.br'),
            'telefone' => (string) ($dadosBanco['telefone'] ?? '(27) 99812-4410'),
            'matricula' => (string) ($dadosBanco['matricula'] ?? '202310492'),
            'curso' => (string) ($dadosBanco['nome_curso'] ?? 'Sistemas de Informação'),
            'instituicao' => (string) ($dadosBanco['instituicao'] ?? 'IFES - Campus Serra'),
            'ativo' => (bool) ($dadosBanco['ativo'] ?? true),
            'usuario_tipo' => ! empty($dadosBanco['id_motorista'] ?? $sessao['id_motorista'] ?? null) ? 2 : 1,
            'num_cnh' => (string) ($dadosBanco['num_cnh'] ?? 'Não cadastrada'),
            'avaliacao' => '4,9',
            'total_caronas' => 38,
            'sinalizacoes' => 0,
            'endereco' => [
                'pais' => (string) ($dadosBanco['pais'] ?? 'Brasil'),
                'uf' => (string) ($dadosBanco['uf'] ?? 'ES'),
                'municipio' => (string) ($dadosBanco['municipio'] ?? 'Serra'),
                'bairro' => (string) ($dadosBanco['bairro'] ?? 'Laranjeiras'),
                'rua' => (string) ($dadosBanco['rua'] ?? 'Residencial Alameda, Bloco B'),
                'num_residencia' => (string) ($dadosBanco['num_residencia'] ?? '204'),
                'cep' => (string) ($dadosBanco['cep'] ?? '29165010'),
            ],
        ];
    }

    /**
     * Lista de caronas compatíveis para busca e filtragem dinâmica (RF03, RF04, RN02, RN06).
     *
     * @return list<array<string, mixed>>
     */
    private function listarCaronasCompativeis(): array
    {
        return [
            [
                'id_carona' => 101,
                'motorista' => 'Carlos Mendes',
                'iniciais' => 'CM',
                'avatar_bg' => '#d8e8f2',
                'avatar_cor' => '#24506e',
                'avaliacao' => 4.9,
                'avaliacao_formatada' => '4,9',
                'verificado' => true,
                'genero' => 'Masculino',
                'curso' => 'Engenharia Civil · UFES',
                'horario' => '07:40',
                'horario_chegada' => '08:02',
                'tag_rotina' => 'Rota fixa · Seg a Sex · Semestre 2025.1',
                'origem' => 'Jardim das Flores',
                'destino' => 'UniCentro · Portão 2',
                'vagas' => 2,
                'capacidade' => 4,
                'preco' => '6,50',
                'valor_total_estimado' => '26,00',
                'veiculo' => 'Honda City · Branco · ABC-1D23',
                'consumo_medio' => '12,5 km/l',
                'destaque_inicial' => true,
            ],
            [
                'id_carona' => 102,
                'motorista' => 'Ana Souza',
                'iniciais' => 'AS',
                'avatar_bg' => '#e3f1e8',
                'avatar_cor' => '#1f5c42',
                'avaliacao' => 4.9,
                'avaliacao_formatada' => '4,9',
                'verificado' => true,
                'genero' => 'Feminino',
                'curso' => 'Engenharia Mecânica · IFES Serra',
                'horario' => '07:25',
                'horario_chegada' => '07:50',
                'tag_rotina' => 'Rota fixa · Seg a Sex · Semestre 2025.1',
                'origem' => 'Parque Residencial Laranjeiras',
                'destino' => 'Campus Central · UniCentro',
                'vagas' => 3,
                'capacidade' => 4,
                'preco' => '5,50',
                'valor_total_estimado' => '22,00',
                'veiculo' => 'Hyundai HB20 · Prata · RTY-8J21',
                'consumo_medio' => '13,2 km/l',
                'destaque_inicial' => true,
            ],
            [
                'id_carona' => 103,
                'motorista' => 'André Costa',
                'iniciais' => 'AC',
                'avatar_bg' => '#e6efe9',
                'avatar_cor' => '#21573f',
                'avaliacao' => 4.8,
                'avaliacao_formatada' => '4,8',
                'verificado' => true,
                'genero' => 'Masculino',
                'curso' => 'Sistemas de Informação · IFES Serra',
                'horario' => '07:30',
                'horario_chegada' => '07:55',
                'tag_rotina' => 'Rota fixa · Seg a Sex · Semestre 2025.1',
                'origem' => 'Residencial Alameda',
                'destino' => 'Campus Central · Portão 1',
                'vagas' => 1,
                'capacidade' => 4,
                'preco' => '6,00',
                'valor_total_estimado' => '24,00',
                'veiculo' => 'Toyota Corolla · Preto · QWE-2R45',
                'consumo_medio' => '12,0 km/l',
                'destaque_inicial' => true,
            ],
            [
                'id_carona' => 104,
                'motorista' => 'Mariana Rocha',
                'iniciais' => 'MR',
                'avatar_bg' => '#f2e4ec',
                'avatar_cor' => '#6e2c53',
                'avaliacao' => 5.0,
                'avaliacao_formatada' => '5,0',
                'verificado' => true,
                'genero' => 'Feminino',
                'curso' => 'Arquitetura e Urbanismo · UFES',
                'horario' => '07:15',
                'horario_chegada' => '07:42',
                'tag_rotina' => 'Rota fixa · Seg, Qua e Sex · Semestre 2025.1',
                'origem' => 'Jardim Camburi',
                'destino' => 'UniCentro · Portão 2',
                'vagas' => 2,
                'capacidade' => 4,
                'preco' => '6,00',
                'valor_total_estimado' => '24,00',
                'veiculo' => 'Volkswagen Polo · Branco · KLM-9C12',
                'consumo_medio' => '13,8 km/l',
                'destaque_inicial' => false,
            ],
            [
                'id_carona' => 105,
                'motorista' => 'Beatriz Oliveira',
                'iniciais' => 'BO',
                'avatar_bg' => '#e8f0df',
                'avatar_cor' => '#335c2d',
                'avaliacao' => 4.7,
                'avaliacao_formatada' => '4,7',
                'verificado' => true,
                'genero' => 'Feminino',
                'curso' => 'Engenharia de Controle · IFES Serra',
                'horario' => '06:50',
                'horario_chegada' => '07:20',
                'tag_rotina' => 'Rota fixa · Seg a Sex · Semestre 2025.1',
                'origem' => 'Morada de Laranjeiras',
                'destino' => 'Campus Central · UniCentro',
                'vagas' => 2,
                'capacidade' => 4,
                'preco' => '5,00',
                'valor_total_estimado' => '20,00',
                'veiculo' => 'Fiat Argo · Cinza · OPL-3D88',
                'consumo_medio' => '13,5 km/l',
                'destaque_inicial' => false,
            ],
            [
                'id_carona' => 106,
                'motorista' => 'Lucas Ferreira',
                'iniciais' => 'LF',
                'avatar_bg' => '#dde8f0',
                'avatar_cor' => '#264d69',
                'avaliacao' => 4.6,
                'avaliacao_formatada' => '4,6',
                'verificado' => true,
                'genero' => 'Masculino',
                'curso' => 'Ciência da Computação · UFES',
                'horario' => '08:10',
                'horario_chegada' => '08:38',
                'tag_rotina' => 'Rota fixa · Ter e Qui · Semestre 2025.1',
                'origem' => 'Praia da Costa',
                'destino' => 'UniCentro · Biblioteca',
                'vagas' => 3,
                'capacidade' => 4,
                'preco' => '7,00',
                'valor_total_estimado' => '28,00',
                'veiculo' => 'Chevrolet Onix · Prata · DEF-4G56',
                'consumo_medio' => '14,0 km/l',
                'destaque_inicial' => false,
            ],
            [
                'id_carona' => 107,
                'motorista' => 'Camila Martins',
                'iniciais' => 'CM',
                'avatar_bg' => '#f0e9dd',
                'avatar_cor' => '#6b4f25',
                'avaliacao' => 4.5,
                'avaliacao_formatada' => '4,5',
                'verificado' => true,
                'genero' => 'Feminino',
                'curso' => 'Administração · UniCentro',
                'horario' => '07:05',
                'horario_chegada' => '07:35',
                'tag_rotina' => 'Rota fixa · Seg a Sex · Semestre 2025.1',
                'origem' => 'Valparaíso',
                'destino' => 'Campus Central · Portão 2',
                'vagas' => 2,
                'capacidade' => 4,
                'preco' => '5,80',
                'valor_total_estimado' => '23,20',
                'veiculo' => 'Renault Kwid · Branco · VBN-5F19',
                'consumo_medio' => '14,8 km/l',
                'destaque_inicial' => false,
            ],
            [
                'id_carona' => 108,
                'motorista' => 'Rafael Santos',
                'iniciais' => 'RS',
                'avatar_bg' => '#e2ece8',
                'avatar_cor' => '#1e5440',
                'avaliacao' => 4.4,
                'avaliacao_formatada' => '4,4',
                'verificado' => true,
                'genero' => 'Masculino',
                'curso' => 'Engenharia Elétrica · IFES Serra',
                'horario' => '06:30',
                'horario_chegada' => '06:58',
                'tag_rotina' => 'Rota fixa · Seg a Sex · Semestre 2025.1',
                'origem' => 'Colina de Laranjeiras',
                'destino' => 'UniCentro · Bloco C',
                'vagas' => 4,
                'capacidade' => 4,
                'preco' => '5,50',
                'valor_total_estimado' => '22,00',
                'veiculo' => 'Nissan Versa · Cinza · MNB-7A34',
                'consumo_medio' => '12,7 km/l',
                'destaque_inicial' => false,
            ],
            [
                'id_carona' => 109,
                'motorista' => 'Fernanda Lima',
                'iniciais' => 'FL',
                'avatar_bg' => '#e7f2ea',
                'avatar_cor' => '#1f5c42',
                'avaliacao' => 4.8,
                'avaliacao_formatada' => '4,8',
                'verificado' => true,
                'genero' => 'Feminino',
                'curso' => 'Direito · UniCentro',
                'horario' => '08:30',
                'horario_chegada' => '08:55',
                'tag_rotina' => 'Rota fixa · Seg a Qui · Semestre 2025.1',
                'origem' => 'Mata da Praia',
                'destino' => 'Campus Central · UniCentro',
                'vagas' => 2,
                'capacidade' => 4,
                'preco' => '6,20',
                'valor_total_estimado' => '24,80',
                'veiculo' => 'Peugeot 208 · Azul · ZXC-1E77',
                'consumo_medio' => '13,0 km/l',
                'destaque_inicial' => false,
            ],
            [
                'id_carona' => 110,
                'motorista' => 'Gabriel Ribeiro',
                'iniciais' => 'GR',
                'avatar_bg' => '#dfe9f2',
                'avatar_cor' => '#234c6b',
                'avaliacao' => 4.2,
                'avaliacao_formatada' => '4,2',
                'verificado' => true,
                'genero' => 'Masculino',
                'curso' => 'Sistemas de Informação · IFES Serra',
                'horario' => '07:50',
                'horario_chegada' => '08:18',
                'tag_rotina' => 'Rota fixa · Seg a Sex · Semestre 2025.1',
                'origem' => 'Bairro de Fátima',
                'destino' => 'UniCentro · Portão 2',
                'vagas' => 1,
                'capacidade' => 4,
                'preco' => '6,50',
                'valor_total_estimado' => '26,00',
                'veiculo' => 'Honda Fit · Prata · HJK-6B90',
                'consumo_medio' => '12,9 km/l',
                'destaque_inicial' => false,
            ],
            [
                'id_carona' => 111,
                'motorista' => 'Juliana Castro',
                'iniciais' => 'JC',
                'avatar_bg' => '#f2e6ea',
                'avatar_cor' => '#6e2d45',
                'avaliacao' => 4.6,
                'avaliacao_formatada' => '4,6',
                'verificado' => true,
                'genero' => 'Feminino',
                'curso' => 'Biomedicina · UniCentro',
                'horario' => '06:15',
                'horario_chegada' => '06:45',
                'tag_rotina' => 'Rota fixa · Seg a Sex · Semestre 2025.1',
                'origem' => 'Jardim Limoeiro',
                'destino' => 'Campus Central · Laboratórios',
                'vagas' => 3,
                'capacidade' => 4,
                'preco' => '5,90',
                'valor_total_estimado' => '23,60',
                'veiculo' => 'Citroën C3 · Branco · TGB-4N55',
                'consumo_medio' => '13,4 km/l',
                'destaque_inicial' => false,
            ],
            [
                'id_carona' => 112,
                'motorista' => 'Thiago Almeida',
                'iniciais' => 'TA',
                'avatar_bg' => '#e4eee7',
                'avatar_cor' => '#20563f',
                'avaliacao' => 4.1,
                'avaliacao_formatada' => '4,1',
                'verificado' => true,
                'genero' => 'Masculino',
                'curso' => 'Engenharia de Produção · UFES',
                'horario' => '08:45',
                'horario_chegada' => '09:10',
                'tag_rotina' => 'Rota fixa · Qua e Sex · Semestre 2025.1',
                'origem' => 'Enseada do Suá',
                'destino' => 'UniCentro · Portão 1',
                'vagas' => 2,
                'capacidade' => 4,
                'preco' => '6,80',
                'valor_total_estimado' => '27,20',
                'veiculo' => 'Ford Ka · Branco · YUI-2M41',
                'consumo_medio' => '13,1 km/l',
                'destaque_inicial' => false,
            ],
            [
                'id_carona' => 113,
                'motorista' => 'Bruno Nogueira',
                'iniciais' => 'BN',
                'avatar_bg' => '#ecefe9',
                'avatar_cor' => '#47574c',
                'avaliacao' => 3.7,
                'avaliacao_formatada' => '3,7',
                'verificado' => true,
                'genero' => 'Masculino',
                'curso' => 'Matemática · IFES Serra',
                'horario' => '07:20',
                'horario_chegada' => '07:50',
                'tag_rotina' => 'Carona pontual · Hoje',
                'origem' => 'Manguinhos',
                'destino' => 'Campus Central · UniCentro',
                'vagas' => 2,
                'capacidade' => 4,
                'preco' => '5,00',
                'valor_total_estimado' => '20,00',
                'veiculo' => 'Volkswagen Gol · Prata · QAZ-9W11',
                'consumo_medio' => '12,2 km/l',
                'destaque_inicial' => false,
            ],
            [
                'id_carona' => 114,
                'motorista' => 'Larissa Nunes',
                'iniciais' => 'LN',
                'avatar_bg' => '#e6f0ec',
                'avatar_cor' => '#1e5440',
                'avaliacao' => 4.9,
                'avaliacao_formatada' => '4,9',
                'verificado' => true,
                'genero' => 'Feminino',
                'curso' => 'Design · UniCentro',
                'horario' => '18:30',
                'horario_chegada' => '19:00',
                'tag_rotina' => 'Rota fixa · Noturno · Semestre 2025.1',
                'origem' => 'Residencial Alameda, Bloco A',
                'destino' => 'Campus Central · UniCentro',
                'vagas' => 2,
                'capacidade' => 4,
                'preco' => '6,50',
                'valor_total_estimado' => '26,00',
                'veiculo' => 'Hyundai Creta · Branco · PLK-8R22',
                'consumo_medio' => '11,4 km/l',
                'destaque_inicial' => false,
            ],
        ];
    }

    /**
     * Lista de solicitações pendentes no Perfil de Condutor (RF05).
     *
     * @return list<array<string, mixed>>
     */
    private function listarSolicitacoesPendentes(): array
    {
        return [
            [
                'id_solicitacao' => 501,
                'nome' => 'João Silva',
                'iniciais' => 'JS',
                'avatar_bg' => '#dbeddf',
                'avatar_cor' => '#1f5c42',
                'avaliacao' => '4,7',
                'curso' => 'Eng. Civil',
                'texto_antes' => 'Solicitou uma vaga fixa, de ',
                'texto_destaque' => 'segunda a sexta às 07:30',
                'texto_depois' => ', até o fim do semestre.',
                'tipo_acordo' => 'Semestral',
            ],
            [
                'id_solicitacao' => 502,
                'nome' => 'Ana Souza',
                'iniciais' => 'AS',
                'avatar_bg' => '#e3eee8',
                'avatar_cor' => '#21573f',
                'avaliacao' => '4,9',
                'curso' => 'Eng. Mecânica',
                'texto_antes' => 'Solicitou uma vaga fixa, de ',
                'texto_destaque' => 'segunda a sexta às 07:30',
                'texto_depois' => ', saindo de Laranjeiras.',
                'tipo_acordo' => 'Semestral',
            ],
        ];
    }

    /**
     * Lista de veículos vinculados ao condutor (RF02, Entidade Veículo).
     *
     * @return list<array<string, mixed>>
     */
    private function listarVeiculosCondutor(): array
    {
        return [
            [
                'id_carro' => 1,
                'fabricante' => 'Honda',
                'modelo' => 'Honda City',
                'cor' => 'Branco',
                'ano' => 2021,
                'placa' => 'ABC-1D23',
                'lugares' => '5 lugares',
                'capacidade_carona' => 4,
                'consumo_medio' => 12.5,
                'regular' => true,
                'validado' => true,
                'principal' => true,
            ],
        ];
    }

    /**
     * Conversas do Chat Interno (RF06, Entidades Chat e Mensagem).
     *
     * @return list<array<string, mixed>>
     */
    private function listarConversas(): array
    {
        return [
            [
                'id_chat' => 1,
                'tipo' => 'Individual',
                'nome' => 'Carlos Mendes',
                'subtitulo' => 'Honda City · Branco · ABC-1D23',
                'iniciais' => 'CM',
                'avatar_bg' => '#d8e8f2',
                'avatar_cor' => '#24506e',
                'horario_ultima' => '07:20',
                'nao_lidas' => 1,
                'online' => true,
                'mensagens' => [
                    [
                        'id_mensagem' => 1,
                        'autor' => 'Marcos Alves',
                        'propria' => true,
                        'tipo_conteudo' => 'Texto',
                        'conteudo' => 'Bom dia, Carlos! Já estou descendo para a portaria do Bloco B.',
                        'horario' => '07:14',
                        'status_leitura' => 'Lida',
                    ],
                    [
                        'id_mensagem' => 2,
                        'autor' => 'Marcos Alves',
                        'propria' => true,
                        'tipo_conteudo' => 'Localização',
                        'conteudo' => 'Portaria Principal · Residencial Alameda, Serra',
                        'horario' => '07:15',
                        'status_leitura' => 'Lida',
                    ],
                    [
                        'id_mensagem' => 3,
                        'autor' => 'Carlos Mendes',
                        'propria' => false,
                        'tipo_conteudo' => 'Texto',
                        'conteudo' => 'Estou saindo agora, chego em 10 minutos',
                        'horario' => '07:20',
                        'status_leitura' => 'Entregue',
                    ],
                ],
            ],
            [
                'id_chat' => 2,
                'tipo' => 'Grupo',
                'nome' => 'Casa-Campus 07:30',
                'subtitulo' => 'Rota fixa · 4 participantes · Semestre 2025.1',
                'iniciais' => 'CC',
                'avatar_bg' => '#d8ef93',
                'avatar_cor' => '#153f2e',
                'horario_ultima' => 'Ontem',
                'nao_lidas' => 0,
                'online' => true,
                'mensagens' => [
                    [
                        'id_mensagem' => 4,
                        'autor' => 'André Costa',
                        'propria' => false,
                        'tipo_conteudo' => 'Texto',
                        'conteudo' => 'Pessoal, amanhã saímos pontualmente às 07:30 pelo acesso principal.',
                        'horario' => '19:40',
                        'status_leitura' => 'Lida',
                    ],
                    [
                        'id_mensagem' => 5,
                        'autor' => 'Ana Souza',
                        'propria' => false,
                        'tipo_conteudo' => 'Texto',
                        'conteudo' => 'Combinado! Estarei no ponto da Rua das Acácias às 07:34.',
                        'horario' => '19:44',
                        'status_leitura' => 'Lida',
                    ],
                ],
            ],
            [
                'id_chat' => 3,
                'tipo' => 'Individual',
                'nome' => 'João Silva',
                'subtitulo' => 'Solicitação · Eng. Civil · 4,7 ★',
                'iniciais' => 'JS',
                'avatar_bg' => '#dbeddf',
                'avatar_cor' => '#1f5c42',
                'horario_ultima' => 'Seg',
                'nao_lidas' => 0,
                'online' => false,
                'mensagens' => [
                    [
                        'id_mensagem' => 6,
                        'autor' => 'João Silva',
                        'propria' => false,
                        'tipo_conteudo' => 'Texto',
                        'conteudo' => 'Olá Marcos! Enviei solicitação para sua rota fixa das 07:30 até o UniCentro.',
                        'horario' => '14:10',
                        'status_leitura' => 'Lida',
                    ],
                ],
            ],
        ];
    }

    /**
     * Lista de instituições conveniadas ativas (Entidade Instituição & Curso, RN01).
     *
     * @return list<array<string, mixed>>
     */
    private function listarInstituicoes(): array
    {
        return [
            [
                'id_instituicao' => 1,
                'nome' => 'IFES - Campus Serra',
                'dominio' => '@aluno.ifes.edu.br',
                'municipio' => 'Serra - ES',
                'ativa' => true,
                'cursos' => [
                    ['id_curso' => 1, 'nome_curso' => 'Sistemas de Informação'],
                    ['id_curso' => 2, 'nome_curso' => 'Engenharia Mecânica'],
                    ['id_curso' => 3, 'nome_curso' => 'Engenharia de Controle e Automação'],
                ],
            ],
            [
                'id_instituicao' => 2,
                'nome' => 'UFES - Campus Goiabeiras',
                'dominio' => '@edu.ufes.br',
                'municipio' => 'Vitória - ES',
                'ativa' => true,
                'cursos' => [
                    ['id_curso' => 4, 'nome_curso' => 'Engenharia Civil'],
                    ['id_curso' => 5, 'nome_curso' => 'Ciência da Computação'],
                    ['id_curso' => 6, 'nome_curso' => 'Arquitetura e Urbanismo'],
                ],
            ],
            [
                'id_instituicao' => 3,
                'nome' => 'UVV - Universidade Vila Velha',
                'dominio' => '@aluno.uvv.br',
                'municipio' => 'Vila Velha - ES',
                'ativa' => true,
                'cursos' => [
                    ['id_curso' => 7, 'nome_curso' => 'Direito'],
                    ['id_curso' => 8, 'nome_curso' => 'Medicina Veterinária'],
                    ['id_curso' => 9, 'nome_curso' => 'Administração'],
                ],
            ],
            [
                'id_instituicao' => 4,
                'nome' => 'IFES - Campus Vitória',
                'dominio' => '@aluno.ifes.edu.br',
                'municipio' => 'Vitória - ES',
                'ativa' => true,
                'cursos' => [
                    ['id_curso' => 10, 'nome_curso' => 'Engenharia Elétrica'],
                    ['id_curso' => 11, 'nome_curso' => 'Engenharia Sanitária e Ambiental'],
                    ['id_curso' => 12, 'nome_curso' => 'Matemática'],
                ],
            ],
            [
                'id_instituicao' => 5,
                'nome' => 'UCL - Faculdade do Centro Leste',
                'dominio' => '@aluno.ucl.br',
                'municipio' => 'Serra - ES',
                'ativa' => true,
                'cursos' => [
                    ['id_curso' => 13, 'nome_curso' => 'Engenharia de Produção'],
                    ['id_curso' => 14, 'nome_curso' => 'Sistemas de Informação'],
                    ['id_curso' => 15, 'nome_curso' => 'Análise e Desenvolvimento de Sistemas'],
                ],
            ],
        ];
    }

    /**
     * Lista de notificações em tempo real (RF09).
     *
     * @return list<array<string, mixed>>
     */
    private function listarNotificacoes(): array
    {
        return [
            [
                'id' => 1,
                'titulo' => 'Motorista a caminho',
                'descricao' => 'Carlos Mendes saiu de Jardim das Flores. Chegada estimada às 08:02.',
                'tempo' => 'Agora',
                'tipo' => 'andamento',
                'nao_lida' => true,
            ],
            [
                'id' => 2,
                'titulo' => 'Nova solicitação de rota fixa',
                'descricao' => 'João Silva (Eng. Civil · 4,7 ★) solicitou vaga de Seg–Sex às 07:30.',
                'tempo' => 'Há 14 min',
                'tipo' => 'solicitacao',
                'nao_lida' => true,
            ],
            [
                'id' => 3,
                'titulo' => 'Mensagem no chat',
                'descricao' => 'Carlos Mendes: "Estou saindo agora, chego em 10 minutos"',
                'tempo' => '07:20',
                'tipo' => 'chat',
                'nao_lida' => false,
            ],
        ];
    }
}
