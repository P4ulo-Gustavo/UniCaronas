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
    Route::get('/viagens', [UniCaronasController::class, 'viagens'])->name('viagens');
    Route::get('/perfil', [UniCaronasController::class, 'perfil'])->name('perfil');
    Route::get('/consultas', [UniCaronasController::class, 'consultas'])->name('consultas');
    Route::post('/logout', [AuthController::class, 'sair'])->name('logout');
});
