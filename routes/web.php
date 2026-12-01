<?php

use App\Http\Controllers\UniCaronasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UniCaronasController::class, 'index'])->name('home');
Route::get('/viagens', [UniCaronasController::class, 'viagens'])->name('viagens');
Route::get('/chat', [UniCaronasController::class, 'chat'])->name('chat');
Route::get('/perfil', [UniCaronasController::class, 'perfil'])->name('perfil');
Route::get('/cadastro', [UniCaronasController::class, 'cadastro'])->name('cadastro');
