<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UniCaronasController;
use Illuminate\Support\Facades\Route;

// Rotas públicas de autenticação (visitantes não autenticados)
Route::middleware('visitante')->group(function (): void {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'entrar'])->name('login.autenticar');
    Route::get('/cadastro', [AuthController::class, 'mostrarCadastro'])->name('cadastro');
    Route::post('/cadastro', [AuthController::class, 'registrar'])->name('cadastro.salvar');
});

// Rotas protegidas da aplicação (somente após login)
Route::middleware('autenticado')->group(function (): void {
    Route::get('/', [UniCaronasController::class, 'index'])->name('home');
    Route::post('/caronas', [UniCaronasController::class, 'criarCarona'])->name('caronas.criar');
    Route::put('/caronas/{idContrato}', [UniCaronasController::class, 'atualizarContratoColetivo'])->name('caronas.atualizar');
    Route::delete('/caronas/{idContrato}', [UniCaronasController::class, 'excluirContratoColetivo'])->name('caronas.excluir');

    Route::get('/viagens', [UniCaronasController::class, 'viagens'])->name('viagens');

    Route::get('/perfil', [UniCaronasController::class, 'perfil'])->name('perfil');
    Route::put('/perfil', [UniCaronasController::class, 'atualizarPerfil'])->name('perfil.atualizar');
    Route::delete('/perfil', [UniCaronasController::class, 'excluirPerfil'])->name('perfil.excluir');

    Route::post('/veiculos', [UniCaronasController::class, 'cadastrarVeiculo'])->name('veiculos.criar');
    Route::delete('/veiculos/{idCarro}', [UniCaronasController::class, 'excluirVeiculo'])->name('veiculos.excluir');

    Route::post('/logout', [AuthController::class, 'sair'])->name('logout');
});
