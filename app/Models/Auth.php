<?php

namespace App\Models;

interface Auth
{
    public function login(string $email, string $senha): ?array;

    public function cadastro(array $dados): int;
}
