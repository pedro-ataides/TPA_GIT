<?php

use App\Http\Controllers\EventoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PerguntaController;
use App\Http\Controllers\ModeracaoController;
use Illuminate\Support\Facades\Route;

// Rotas Públicas
Route::get('/', [EventoController::class, 'index'])->name('eventos.index');

// Rotas Protegidas (Apenas usuários LOGADOS)
Route::middleware('auth')->group(function () {
    
    // Rotas de Eventos
    Route::get('/eventos/create', [EventoController::class, 'create'])->name('eventos.create');
    Route::post('/eventos', [EventoController::class, 'store'])->name('eventos.store');
    Route::post('/eventos/{id}/perguntas', [EventoController::class, 'storePergunta'])->name('eventos.perguntas.store');
    
    // Rota de Votação
    Route::post('/perguntas/{pergunta}/votar', [PerguntaController::class, 'votar'])->name('perguntas.votar');
    
    // 🎫 NOVA ROTA: Aprovar/Rejeitar pergunta (Organizador)
    Route::patch('/perguntas/{pergunta}/aprovar', [PerguntaController::class, 'updateStatus'])->name('perguntas.updateStatus');

    // 🎫 Ticket #016: Rotas de Moderação
    Route::post('/perguntas/{pergunta}/moderar', [ModeracaoController::class, 'store'])->name('perguntas.moderar');
    Route::get('/eventos/{evento}/moderacoes', [ModeracaoController::class, 'index'])->name('eventos.moderacoes');
    Route::patch('/moderacoes/{moderacao}/status', [ModeracaoController::class, 'updateStatus'])->name('moderacoes.updateStatus');
    
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('auth.logout');
});

// Rotas para Visitantes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register.create');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login.create');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

// Rota de exibição do Evento
Route::get('/eventos/{id}', [EventoController::class, 'show'])->name('eventos.show');