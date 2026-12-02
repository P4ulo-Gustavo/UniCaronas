<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Users implements Auth
{
    /**
     * Autentica um usuário por e-mail institucional e senha usando SQL puro.
     *
     * @return array<string, mixed>|null
     */
    public function login(string $email, string $senha): ?array
    {
        $sql = 'SELECT u.id_usuario, u.nome, u.email_institucional, u.senha,
                       p.id_passageiro, m.id_motorista
                FROM usuario u
                INNER JOIN curso c ON c.id_curso = u.id_curso
                INNER JOIN instituicao i ON i.id_instituicao = c.id_instituicao
                LEFT JOIN passageiro p ON p.id_usuario = u.id_usuario
                LEFT JOIN motorista m ON m.id_usuario = u.id_usuario
                WHERE u.email_institucional = ?
                  AND u.ativo = TRUE
                  AND i.ativa = TRUE';

        $usuario = DB::selectOne($sql, [$email]);

        if ($usuario === null) {
            return null;
        }

        if (! password_verify($senha, $usuario->senha)) {
            return null;
        }

        $dados = (array) $usuario;
        unset($dados['senha']);

        return $dados;
    }

    /**
     * Cadastra um novo usuário, vincula como passageiro e opcionalmente como motorista.
     *
     * @param  array<string, mixed>  $dados
     */
    public function cadastro(array $dados): int
    {
        $sqlCurso = 'SELECT c.id_curso
                     FROM curso c
                     INNER JOIN instituicao i ON i.id_instituicao = c.id_instituicao
                     WHERE c.id_curso = ?
                       AND c.ativo = TRUE
                       AND i.ativa = TRUE';

        $curso = DB::selectOne($sqlCurso, [$dados['id_curso']]);

        if ($curso === null) {
            return 0;
        }

        $senhaHash = password_hash($dados['senha'], PASSWORD_BCRYPT);
        $cep = str_replace('-', '', $dados['cep']);

        $sqlUsuario = 'INSERT INTO usuario (
                           nome, idade, email_institucional, senha, telefone, sexo,
                           matricula, ativo, pais, uf, municipio, bairro, rua,
                           num_residencia, cep, id_curso
                       ) VALUES (?, ?, ?, ?, ?, ?, ?, TRUE, ?, ?, ?, ?, ?, ?, ?, ?)';

        DB::insert($sqlUsuario, [
            $dados['nome'],
            $dados['idade'],
            $dados['email_institucional'],
            $senhaHash,
            $dados['telefone'],
            $dados['sexo'] ?? null,
            $dados['matricula'],
            $dados['pais'] ?? 'Brasil',
            $dados['uf'],
            $dados['municipio'],
            $dados['bairro'] ?? null,
            $dados['rua'] ?? null,
            $dados['num_residencia'] ?? null,
            $cep,
            $dados['id_curso'],
        ]);

        $idUsuario = (int) DB::getPdo()->lastInsertId();

        DB::insert('INSERT INTO passageiro (id_usuario) VALUES (?)', [$idUsuario]);

        if (! empty($dados['eh_motorista']) && ! empty($dados['num_cnh'])) {
            DB::insert(
                'INSERT INTO motorista (num_cnh, id_usuario) VALUES (?, ?)',
                [$dados['num_cnh'], $idUsuario]
            );
        }

        return $idUsuario;
    }

    /**
     * Consulta 1: Lê os dados completos do próprio usuário (sem a senha).
     *
     * @return array<string, mixed>|null
     */
    public function lerPropriosDados(int $idUsuario): ?array
    {
        $sql = 'SELECT u.id_usuario, u.nome, u.idade, u.email_institucional, u.telefone,
                       u.sexo, u.matricula, u.ativo, u.pais, u.uf, u.municipio,
                       u.bairro, u.rua, u.num_residencia, u.cep,
                       c.nome_curso, i.nome AS instituicao,
                       p.id_passageiro, m.id_motorista, m.num_cnh
                FROM usuario u
                INNER JOIN curso c ON c.id_curso = u.id_curso
                INNER JOIN instituicao i ON i.id_instituicao = c.id_instituicao
                LEFT JOIN passageiro p ON p.id_usuario = u.id_usuario
                LEFT JOIN motorista m ON m.id_usuario = u.id_usuario
                WHERE u.id_usuario = ?';

        $usuario = DB::selectOne($sql, [$idUsuario]);

        if ($usuario === null) {
            return null;
        }

        return (array) $usuario;
    }

    /**
     * Consulta 2: Busca rotas de carona disponíveis com motorista, instituição e veículo.
     *
     * @return list<array<string, mixed>>
     */
    public function lerCaronasBuscadas(string $origem = '', string $destino = ''): array
    {
        $sql = 'SELECT cc.id_contrato, cc.origem, cc.destino, cc.vagas_disponiveis,
                       cc.valor_total_estimado, u.nome AS motorista, i.nome AS instituicao,
                       v.modelo, v.cor, v.placa
                FROM contrato_coletivo cc
                INNER JOIN motorista m ON m.id_motorista = cc.id_motorista
                INNER JOIN usuario u ON u.id_usuario = m.id_usuario
                INNER JOIN curso c ON c.id_curso = u.id_curso
                INNER JOIN instituicao i ON i.id_instituicao = c.id_instituicao
                LEFT JOIN veiculo v ON v.id_motorista = m.id_motorista
                WHERE cc.vagas_disponiveis > 0';

        $parametros = [];

        if ($origem !== '') {
            $sql .= ' AND cc.origem LIKE ?';
            $parametros[] = '%'.$origem.'%';
        }

        if ($destino !== '') {
            $sql .= ' AND cc.destino LIKE ?';
            $parametros[] = '%'.$destino.'%';
        }

        $sql .= ' ORDER BY cc.valor_total_estimado ASC';

        $resultados = DB::select($sql, $parametros);
        $lista = [];

        foreach ($resultados as $linha) {
            $lista[] = (array) $linha;
        }

        return $lista;
    }

    /**
     * Consulta 3: Histórico de caronas contratadas por um passageiro.
     *
     * @return list<array<string, mixed>>
     */
    public function historicoViagensPassageiro(int $idUsuario): array
    {
        $sql = 'SELECT ca.id_carona, ca.data, ca.realizado, ca.total_percorrido,
                       cc.origem, cc.destino, ci.status, ci.valor,
                       u_mot.nome AS motorista
                FROM contrato_individual ci
                INNER JOIN passageiro p ON p.id_passageiro = ci.id_passageiro
                INNER JOIN contrato_coletivo cc ON cc.id_contrato = ci.id_contrato
                INNER JOIN motorista m ON m.id_motorista = cc.id_motorista
                INNER JOIN usuario u_mot ON u_mot.id_usuario = m.id_usuario
                INNER JOIN carona ca ON ca.id_contrato = cc.id_contrato
                WHERE p.id_usuario = ?
                ORDER BY ca.data DESC';

        $resultados = DB::select($sql, [$idUsuario]);
        $lista = [];

        foreach ($resultados as $linha) {
            $lista[] = (array) $linha;
        }

        return $lista;
    }

    /**
     * Consulta 4: Total de usuários, motoristas e passageiros por instituição.
     *
     * @return list<array<string, mixed>>
     */
    public function totalUsuariosPorInstituicao(): array
    {
        $sql = 'SELECT i.nome AS instituicao,
                       COUNT(DISTINCT u.id_usuario) AS total_usuarios,
                       COUNT(DISTINCT m.id_motorista) AS total_motoristas,
                       COUNT(DISTINCT p.id_passageiro) AS total_passageiros
                FROM instituicao i
                LEFT JOIN curso c ON c.id_instituicao = i.id_instituicao
                LEFT JOIN usuario u ON u.id_curso = c.id_curso
                LEFT JOIN motorista m ON m.id_usuario = u.id_usuario
                LEFT JOIN passageiro p ON p.id_usuario = u.id_usuario
                GROUP BY i.id_instituicao, i.nome
                ORDER BY total_usuarios DESC, i.nome ASC';

        $resultados = DB::select($sql);
        $lista = [];

        foreach ($resultados as $linha) {
            $lista[] = (array) $linha;
        }

        return $lista;
    }

    /**
     * Consulta 5: Quantidade de contratos individuais, valor total e média por status.
     *
     * @return list<array<string, mixed>>
     */
    public function totalContratosPorStatus(): array
    {
        $sql = 'SELECT status,
                       COUNT(id_contrato_individual) AS total_contratos,
                       SUM(valor) AS valor_total,
                       AVG(valor) AS valor_medio
                FROM contrato_individual
                GROUP BY status
                ORDER BY total_contratos DESC';

        $resultados = DB::select($sql);
        $lista = [];

        foreach ($resultados as $linha) {
            $lista[] = (array) $linha;
        }

        return $lista;
    }

    /**
     * Consulta 6: Passageiros cadastrados que ainda não possuem contrato individual.
     *
     * @return list<array<string, mixed>>
     */
    public function passageirosSemContrato(): array
    {
        $sql = 'SELECT p.id_passageiro, u.nome, u.email_institucional,
                       c.nome_curso, i.nome AS instituicao
                FROM passageiro p
                INNER JOIN usuario u ON u.id_usuario = p.id_usuario
                INNER JOIN curso c ON c.id_curso = u.id_curso
                INNER JOIN instituicao i ON i.id_instituicao = c.id_instituicao
                LEFT JOIN contrato_individual ci ON ci.id_passageiro = p.id_passageiro
                WHERE ci.id_contrato_individual IS NULL
                ORDER BY i.nome ASC, u.nome ASC';

        $resultados = DB::select($sql);
        $lista = [];

        foreach ($resultados as $linha) {
            $lista[] = (array) $linha;
        }

        return $lista;
    }

    /**
     * Cria um pedido de carona (contrato_individual) para o usuário em um contrato coletivo.
     */
    public function criarPedidoCarona(int $idUsuario, int $idContrato, float $valor): int
    {
        $passageiro = DB::selectOne(
            'SELECT id_passageiro FROM passageiro WHERE id_usuario = ?',
            [$idUsuario]
        );

        if ($passageiro === null) {
            return 0;
        }

        $sql = "INSERT INTO contrato_individual (data_contratacao, status, valor, id_passageiro, id_contrato)
                VALUES (?, 'Pendente', ?, ?, ?)";

        DB::insert($sql, [
            date('Y-m-d'),
            $valor,
            $passageiro->id_passageiro,
            $idContrato,
        ]);

        $idContratoIndividual = (int) DB::getPdo()->lastInsertId();

        DB::update(
            'UPDATE contrato_coletivo
             SET id_contrato_individual = ?
             WHERE id_contrato = ? AND id_contrato_individual IS NULL',
            [$idContratoIndividual, $idContrato]
        );

        return $idContratoIndividual;
    }

    /**
     * Exclui a conta do usuário do banco de dados.
     */
    public function excluirConta(int $idUsuario): int
    {
        return DB::delete('DELETE FROM usuario WHERE id_usuario = ?', [$idUsuario]);
    }
}
