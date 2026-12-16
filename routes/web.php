<?php

use App\Http\Controllers\Admin\EdicaoAtivaController;
use App\Http\Controllers\Admin\PainelController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn (Request $request): RedirectResponse => $request->user() !== null
    ? to_route('admin.painel')
    : to_route('login'))->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/entrar', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/entrar', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/sair', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'ativo'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', PainelController::class)->name('painel');
        Route::post('/edicao-ativa', [EdicaoAtivaController::class, 'update'])->name('edicao-ativa.update');
    });
