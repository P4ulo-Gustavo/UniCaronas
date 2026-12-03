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
                  AND c.ativo = TRUE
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
    public function lerCaronasBuscadas(string $origem = '', string $destino = '', string $sexo = ''): array
    {
        $sql = 'SELECT cc.id_contrato, cc.origem, cc.destino, cc.vagas_disponiveis,
                       cc.valor_total_estimado, u.nome AS motorista, u.sexo AS sexo_motorista,
                       i.nome AS instituicao, v.modelo, v.cor, v.placa
                FROM contrato_coletivo cc
                INNER JOIN motorista m ON m.id_motorista = cc.id_motorista
                INNER JOIN usuario u ON u.id_usuario = m.id_usuario
                INNER JOIN curso c ON c.id_curso = u.id_curso
                INNER JOIN instituicao i ON i.id_instituicao = c.id_instituicao
                LEFT JOIN veiculo v ON v.id_carro = (
                    SELECT MIN(v2.id_carro)
                    FROM veiculo v2
                    WHERE v2.id_motorista = m.id_motorista
                )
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

        if ($sexo !== '') {
            $sql .= ' AND u.sexo = ?';
            $parametros[] = $sexo;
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
        $sql = "SELECT ca.id_carona, ca.data, ca.realizado, ca.total_percorrido,
                       cc.origem, cc.destino, ci.status, ci.valor,
                       u_mot.nome AS motorista
                FROM contrato_individual ci
                INNER JOIN passageiro p ON p.id_passageiro = ci.id_passageiro
                INNER JOIN contrato_coletivo cc ON cc.id_contrato = ci.id_contrato
                INNER JOIN motorista m ON m.id_motorista = cc.id_motorista
                INNER JOIN usuario u_mot ON u_mot.id_usuario = m.id_usuario
                INNER JOIN carona ca ON ca.id_contrato = cc.id_contrato
                WHERE p.id_usuario = ?
                  AND ci.status = 'Ativo'
                ORDER BY ca.data DESC";

        $resultados = DB::select($sql, [$idUsuario]);
        $lista = [];

        foreach ($resultados as $linha) {
            $lista[] = (array) $linha;
        }

        return $lista;
    }

    /**
     * Atualiza os dados cadastrais da conta do usuário (e opcionalmente senha e CNH).
     *
     * @param  array<string, mixed>  $dados
     */
    public function atualizarConta(int $idUsuario, array $dados): int
    {
        $cep = str_replace('-', '', (string) $dados['cep']);

        $sql = 'UPDATE usuario
                SET nome = ?, idade = ?, telefone = ?, sexo = ?,
                    uf = ?, municipio = ?, bairro = ?, rua = ?,
                    num_residencia = ?, cep = ?
                WHERE id_usuario = ?';

        $linhas = DB::update($sql, [
            $dados['nome'],
            $dados['idade'],
            $dados['telefone'],
            $dados['sexo'] ?? null,
            strtoupper((string) $dados['uf']),
            $dados['municipio'],
            $dados['bairro'] ?? null,
            $dados['rua'] ?? null,
            $dados['num_residencia'] ?? null,
            $cep,
            $idUsuario,
        ]);

        if (! empty($dados['nova_senha'])) {
            $senhaHash = password_hash((string) $dados['nova_senha'], PASSWORD_BCRYPT);
            DB::update(
                'UPDATE usuario SET senha = ? WHERE id_usuario = ?',
                [$senhaHash, $idUsuario]
            );
        }

        if (! empty($dados['num_cnh'])) {
            $motoristaExistente = DB::selectOne(
                'SELECT id_motorista FROM motorista WHERE id_usuario = ?',
                [$idUsuario]
            );

            if ($motoristaExistente !== null) {
                DB::update(
                    'UPDATE motorista SET num_cnh = ? WHERE id_usuario = ?',
                    [$dados['num_cnh'], $idUsuario]
                );
            } else {
                DB::insert(
                    'INSERT INTO motorista (num_cnh, id_usuario) VALUES (?, ?)',
                    [$dados['num_cnh'], $idUsuario]
                );
            }
        }

        return $linhas;
    }

    /**
     * Exclui a conta do usuário e seus registros dependentes respeitando ON DELETE RESTRICT.
     */
    public function excluirConta(int $idUsuario): int
    {
        $motorista = DB::selectOne(
            'SELECT id_motorista FROM motorista WHERE id_usuario = ?',
            [$idUsuario]
        );

        if ($motorista !== null) {
            $idMotorista = (int) $motorista->id_motorista;

            DB::delete(
                'DELETE FROM carona
                 WHERE id_contrato IN (
                     SELECT id_contrato FROM contrato_coletivo WHERE id_motorista = ?
                 )',
                [$idMotorista]
            );

            DB::delete(
                'DELETE FROM contrato_individual
                 WHERE id_contrato IN (
                     SELECT id_contrato FROM contrato_coletivo WHERE id_motorista = ?
                 )',
                [$idMotorista]
            );

            DB::delete('DELETE FROM contrato_coletivo WHERE id_motorista = ?', [$idMotorista]);
            DB::delete('DELETE FROM veiculo WHERE id_motorista = ?', [$idMotorista]);
            DB::delete('DELETE FROM motorista WHERE id_motorista = ?', [$idMotorista]);
        }

        $passageiro = DB::selectOne(
            'SELECT id_passageiro FROM passageiro WHERE id_usuario = ?',
            [$idUsuario]
        );

        if ($passageiro !== null) {
            $idPassageiro = (int) $passageiro->id_passageiro;

            DB::delete('DELETE FROM contrato_individual WHERE id_passageiro = ?', [$idPassageiro]);
            DB::delete('DELETE FROM passageiro WHERE id_passageiro = ?', [$idPassageiro]);
        }

        return DB::delete('DELETE FROM usuario WHERE id_usuario = ?', [$idUsuario]);
    }
}
