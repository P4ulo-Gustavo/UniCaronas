<?php

namespace App\Models;

interface Auth
{
    /**
     * Autentica um usuário pelo e-mail institucional e senha.
     *
     * @return array<string, mixed>|null
     */
    public function login(string $email, string $senha): ?array;

    /**
     * Cadastra um novo usuário no banco de dados.
     *
     * @param  array<string, mixed>  $dados
     */
    public function cadastro(array $dados): int;
}
