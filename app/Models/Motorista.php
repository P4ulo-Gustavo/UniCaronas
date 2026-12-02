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
     * Consulta 9: Total de caronas realizadas, km total e média de km por motorista.
     *
     * @return list<array<string, mixed>>
     */
    public function resumoKmPorMotorista(): array
    {
        $sql = 'SELECT u.nome AS motorista,
                       COUNT(ca.id_carona) AS total_caronas_realizadas,
                       SUM(ca.total_percorrido) AS total_km,
                       AVG(ca.total_percorrido) AS media_km
                FROM motorista m
                INNER JOIN usuario u ON u.id_usuario = m.id_usuario
                INNER JOIN contrato_coletivo cc ON cc.id_motorista = m.id_motorista
                INNER JOIN carona ca ON ca.id_contrato = cc.id_contrato
                WHERE ca.realizado = TRUE
                GROUP BY m.id_motorista, u.nome
                ORDER BY total_km DESC';

        $resultados = DB::select($sql);
        $lista = [];

        foreach ($resultados as $linha) {
            $lista[] = (array) $linha;
        }

        return $lista;
    }

    /**
     * Consulta 10: Quantidade de veículos cadastrados por motorista (incluindo quem tem 0).
     *
     * @return list<array<string, mixed>>
     */
    public function quantidadeVeiculosPorMotorista(): array
    {
        $sql = 'SELECT u.nome AS motorista, m.num_cnh,
                       COUNT(v.id_carro) AS total_veiculos
                FROM motorista m
                INNER JOIN usuario u ON u.id_usuario = m.id_usuario
                LEFT JOIN veiculo v ON v.id_motorista = m.id_motorista
                GROUP BY m.id_motorista, u.nome, m.num_cnh
                ORDER BY total_veiculos DESC, u.nome ASC';

        $resultados = DB::select($sql);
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
                            vagas_disponiveis, valor_total_estimado, origem, destino,
                            id_motorista, id_contrato_individual
                        ) VALUES (?, ?, ?, ?, ?, NULL)';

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
}
