<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GoldSaleController;
use App\Http\Controllers\CharacterSaleController;

Route::get('/', function () {
    return redirect()->route('user.dashboard');
});

// Rotas de autenticação
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Rotas para o sistema de registro
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// Rotas para outras funcionalidades
Route::get('/status', [RegisterController::class, 'status'])->name('status');
Route::get('/gold', [RegisterController::class, 'gold'])->name('gold');
Route::get('/characters', [RegisterController::class, 'characters'])->name('characters');
Route::get('/gm', [RegisterController::class, 'gm'])->name('gm');
Route::get('/change', [RegisterController::class, 'change'])->name('change');

// Rotas do painel do usuário
Route::prefix('user')->name('user.')->group(function () {
    Route::get('/', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('/characters', [UserController::class, 'characters'])->name('characters');
    Route::get('/settings', [UserController::class, 'settings'])->name('settings');
    Route::post('/settings', [UserController::class, 'updateSettings'])->name('settings.update');
        Route::get('/history', [UserController::class, 'history'])->name('history');

        // Rotas para vendas de gold
        Route::get('/gold-sales', [GoldSaleController::class, 'index'])->name('gold-sales');
        Route::get('/sell-gold', [GoldSaleController::class, 'create'])->name('sell-gold');
        Route::post('/sell-gold', [GoldSaleController::class, 'store'])->name('sell-gold.post');
        Route::post('/gold-sales/{id}/cancel', [GoldSaleController::class, 'cancel'])->name('gold-sales.cancel');
        Route::post('/gold-sales/{id}/buy', [GoldSaleController::class, 'buy'])->name('gold-sales.buy');
        Route::post('/gold-sales-sync', [GoldSaleController::class, 'syncPending'])->name('gold-sales.sync');
        Route::get('/gold-sales-debug', [GoldSaleController::class, 'debug'])->name('gold-sales.debug');

    // Rotas para vendas de personagem
    Route::get('/character-sales', [CharacterSaleController::class, 'index'])->name('character-sales');
    Route::get('/sell-character', [CharacterSaleController::class, 'create'])->name('sell-character');
    Route::post('/sell-character', [CharacterSaleController::class, 'store'])->name('sell-character.post');
    Route::post('/character-sales/{id}/cancel', [CharacterSaleController::class, 'cancel'])->name('character-sales.cancel');
    Route::post('/character-sales/{id}/buy', [CharacterSaleController::class, 'buy'])->name('character-sales.buy');

    });

// API para inventário de personagem (sem autenticação para AJAX)
Route::get('/api/character-inventory/{characterId}', [CharacterSaleController::class, 'getInventory'])->name('api.character-inventory');

// Rotas do painel administrativo
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/stats', [AdminController::class, 'stats'])->name('stats');

    // Busca de usuários
    Route::get('/search', [AdminController::class, 'search'])->name('search');

    // Edição de usuários
    Route::get('/user/{id}/edit', [AdminController::class, 'userEdit'])->name('user.edit');
    Route::put('/user/{id}', [AdminController::class, 'userUpdate'])->name('user.update');
    Route::delete('/user/{id}', [AdminController::class, 'userDelete'])->name('user.delete');
});
