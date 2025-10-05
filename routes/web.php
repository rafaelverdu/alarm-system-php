<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlarmeController;
use App\Http\Controllers\EquipamentoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Alarme routes
    Route::get('/alarmes', [AlarmeController::class, 'index'])->name('alarmes.index');
    Route::get('/alarmes/create', [AlarmeController::class, 'create'])->name('alarmes.create');
    Route::post('/alarmes', [AlarmeController::class, 'store'])->name('alarmes.store');
    Route::post('/alarmes/{alarme}/ativar', [AlarmeController::class, 'ativar'])->name('alarmes.ativar');
    Route::post('/alarmes/{alarme}/desativar', [AlarmeController::class, 'desativar'])->name('alarmes.desativar');
    
    // Equipamento routes
    Route::get('/equipamentos', [EquipamentoController::class, 'index'])->name('equipamentos.index');
    Route::get('/equipamentos/create', [EquipamentoController::class, 'create'])->name('equipamentos.create');
    Route::post('/equipamentos', [EquipamentoController::class, 'store'])->name('equipamentos.store');
    Route::get('/equipamentos/{equipamento}/edit', [EquipamentoController::class, 'edit'])->name('equipamentos.edit');
    Route::patch('/equipamentos/{equipamento}', [EquipamentoController::class, 'update'])->name('equipamentos.update');
    Route::delete('/equipamentos/{equipamento}', [EquipamentoController::class, 'destroy'])->name('equipamentos.destroy');
});

require __DIR__.'/auth.php';
