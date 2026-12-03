<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Motorista extends Users
{
    /**
     * Cadastra um novo veículo para o motorista.
     *
     * @param  array<string, mixed>  $dados
     */
    public function cadastrarVeiculo(int $idMotorista, array $dados): int
    {
        $sql = 'INSERT INTO veiculo (fabricante, modelo, cor, placa, ano, id_motorista)
                VALUES (?, ?, ?, ?, ?, ?)';

        DB::insert($sql, [
            $dados['fabricante'],
            $dados['modelo'],
            $dados['cor'],
            $dados['placa'],
            $dados['ano'],
            $idMotorista,
        ]);

        return (int) DB::getPdo()->lastInsertId();
    }

    /**
     * Consulta 7: Lista os veículos cadastrados de um motorista.
     *
     * @return list<array<string, mixed>>
     */
    public function lerVeiculos(int $idMotorista): array
    {
        $sql = 'SELECT v.id_carro, v.fabricante, v.modelo, v.cor, v.placa, v.ano,
                       u.nome AS motorista
                FROM veiculo v
                INNER JOIN motorista m ON m.id_motorista = v.id_motorista
                INNER JOIN usuario u ON u.id_usuario = m.id_usuario
                WHERE v.id_motorista = ?
                ORDER BY v.ano DESC';

        $resultados = DB::select($sql, [$idMotorista]);
        $lista = [];

        foreach ($resultados as $linha) {
            $lista[] = (array) $linha;
        }

        return $lista;
    }

    /**
     * Consulta 3: Lista as caronas ofertadas/dadas por um motorista.
     *
     * @return list<array<string, mixed>>
     */
    public function lerCaronasDadas(int $idMotorista): array
    {
        $sql = "SELECT ca.id_carona, ca.data, ca.realizado, ca.total_percorrido,
                       cc.id_contrato, cc.origem, cc.destino,
                       cc.vagas_disponiveis, cc.valor_total_estimado,
                       (
                           SELECT COUNT(*)
                           FROM contrato_individual ci
                           WHERE ci.id_contrato = cc.id_contrato
                             AND ci.status = 'Ativo'
                       ) AS passageiros_ativos
                FROM carona ca
                INNER JOIN contrato_coletivo cc ON cc.id_contrato = ca.id_contrato
                WHERE cc.id_motorista = ?
                ORDER BY ca.data DESC, ca.id_carona DESC";

        $resultados = DB::select($sql, [$idMotorista]);
        $lista = [];

        foreach ($resultados as $linha) {
            $lista[] = (array) $linha;
        }

        return $lista;
    }

    /**
     * Exclui um veículo pertencente ao motorista.
     */
    public function excluirVeiculo(int $idMotorista, int $idCarro): int
    {
        return DB::delete(
            'DELETE FROM veiculo WHERE id_carro = ? AND id_motorista = ?',
            [$idCarro, $idMotorista]
        );
    }

    /**
     * Disponibiliza uma nova carona (cria contrato coletivo e carona).
     *
     * @param  array<string, mixed>  $dados
     * @return array{id_contrato: int, id_carona: int}
     */
    public function disponibilizarCarona(int $idMotorista, array $dados): array
    {
        $sqlContrato = 'INSERT INTO contrato_coletivo (
                            vagas_disponiveis, valor_total_estimado, origem, destino, id_motorista
                        ) VALUES (?, ?, ?, ?, ?)';

        DB::insert($sqlContrato, [
            $dados['vagas_disponiveis'],
            $dados['valor_total_estimado'],
            $dados['origem'],
            $dados['destino'],
            $idMotorista,
        ]);

        $idContrato = (int) DB::getPdo()->lastInsertId();

        $sqlCarona = 'INSERT INTO carona (data, realizado, total_percorrido, id_contrato)
                      VALUES (?, ?, ?, ?)';

        DB::insert($sqlCarona, [
            $dados['data'],
            $dados['realizado'] ?? false,
            $dados['total_percorrido'] ?? 0,
            $idContrato,
        ]);

        $idCarona = (int) DB::getPdo()->lastInsertId();

        return [
            'id_contrato' => $idContrato,
            'id_carona' => $idCarona,
        ];
    }

    /**
     * Lista todos os contratos coletivos lançados pelo motorista.
     *
     * @return list<array<string, mixed>>
     */
    public function lerContratosColetivos(int $idMotorista): array
    {
        $sql = "SELECT cc.id_contrato, cc.vagas_disponiveis, cc.valor_total_estimado,
                       cc.origem, cc.destino,
                       (
                           SELECT COUNT(*)
                           FROM contrato_individual ci
                           WHERE ci.id_contrato = cc.id_contrato
                             AND ci.status = 'Ativo'
                       ) AS vagas_ocupadas,
                       (
                           SELECT ca.data
                           FROM carona ca
                           WHERE ca.id_contrato = cc.id_contrato
                           ORDER BY ca.id_carona DESC
                           LIMIT 1
                       ) AS data_carona,
                       (
                           SELECT ca.total_percorrido
                           FROM carona ca
                           WHERE ca.id_contrato = cc.id_contrato
                           ORDER BY ca.id_carona DESC
                           LIMIT 1
                       ) AS total_percorrido
                FROM contrato_coletivo cc
                WHERE cc.id_motorista = ?
                ORDER BY cc.id_contrato DESC";

        $resultados = DB::select($sql, [$idMotorista]);
        $lista = [];

        foreach ($resultados as $linha) {
            $lista[] = (array) $linha;
        }

        return $lista;
    }

    /**
     * Atualiza os dados de um contrato coletivo pertencente ao motorista.
     *
     * @param  array<string, mixed>  $dados
     */
    public function atualizarContratoColetivo(int $idMotorista, int $idContrato, array $dados): bool
    {
        $contrato = DB::selectOne(
            'SELECT id_contrato FROM contrato_coletivo WHERE id_contrato = ? AND id_motorista = ?',
            [$idContrato, $idMotorista]
        );

        if ($contrato === null) {
            return false;
        }

        $sql = 'UPDATE contrato_coletivo
                SET origem = ?, destino = ?, vagas_disponiveis = ?, valor_total_estimado = ?
                WHERE id_contrato = ? AND id_motorista = ?';

        DB::update($sql, [
            $dados['origem'],
            $dados['destino'],
            $dados['vagas_disponiveis'],
            $dados['valor_total_estimado'],
            $idContrato,
            $idMotorista,
        ]);

        if (! empty($dados['data'])) {
            $carona = DB::selectOne(
                'SELECT id_carona FROM carona WHERE id_contrato = ? ORDER BY id_carona DESC LIMIT 1',
                [$idContrato]
            );

            if ($carona !== null) {
                DB::update(
                    'UPDATE carona SET data = ?, total_percorrido = ? WHERE id_carona = ?',
                    [
                        $dados['data'],
                        $dados['total_percorrido'] ?? 0,
                        $carona->id_carona,
                    ]
                );
            }
        }

        return true;
    }

    /**
     * Exclui um contrato coletivo do motorista e seus registros dependentes (ON DELETE RESTRICT).
     */
    public function excluirContratoColetivo(int $idMotorista, int $idContrato): int
    {
        $contrato = DB::selectOne(
            'SELECT id_contrato FROM contrato_coletivo WHERE id_contrato = ? AND id_motorista = ?',
            [$idContrato, $idMotorista]
        );

        if ($contrato === null) {
            return 0;
        }

        DB::delete('DELETE FROM carona WHERE id_contrato = ?', [$idContrato]);
        DB::delete('DELETE FROM contrato_individual WHERE id_contrato = ?', [$idContrato]);

        return DB::delete(
            'DELETE FROM contrato_coletivo WHERE id_contrato = ? AND id_motorista = ?',
            [$idContrato, $idMotorista]
        );
    }
}
