<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\tarefaController;

// Redireciona a raiz para o login
Route::get('/', fn() => redirect()->route('login'));

// Rotas de autenticação (só acessa se NAO estiver logado)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/cadastro', [AuthController::class, 'showCadastro'])->name('cadastro');
    Route::post('/cadastro', [AuthController::class, 'cadastro']);
});

// Rotas de tarefas (só acessa se estiver loggado)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/tarefas', [tarefaController::class, 'index'])->name('tarefas.index');
    Route::get('/tarefas/criar', [tarefaController::class, 'create'])->name('tarefas.create');
    Route::post('/tarefas', [tarefaController::class, 'store'])->name('tarefas.store');
    Route::get('/tarefas/{tarefa}/editar', [tarefaController::class, 'edit'])->name('tarefas.edit');
    Route::put('/tarefas/{tarefa}', [tarefaController::class, 'update'])->name('tarefas.update');
    Route::patch('/tarefas/{tarefa}/concluir', [tarefaController::class, 'concluir'])->name('tarefas.concluir');
    Route::delete('/tarefas/{tarefa}', [tarefaController::class, 'destroy'])->name('tarefas.destroy');
});