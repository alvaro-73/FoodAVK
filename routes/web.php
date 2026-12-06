<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\IngredientMovementController;
use App\Http\Controllers\Admin\ProductRecipeController;
use App\Http\Controllers\Admin\ReportController;

/*
|--------------------------------------------------------------------------
| Rotas públicas
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/cardapio', function () {
    return view('cardapio.index');
})->name('cardapio.index');

Route::get('/carrinho', function () {
    return view('cardapio.carrinho');
})->name('carrinho.index');

Route::get('/finalizar-pedido', function () {
    return view('cardapio.finalizar');
})->name('pedido.finalizar');

Route::get('/acompanhar-pedido', function () {
    return view('cardapio.acompanhar');
})->name('pedido.acompanhar');

/*
|--------------------------------------------------------------------------
| Rotas administrativas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Categorias
        Route::resource('categorias', CategoryController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        // Produtos
        Route::resource('produtos', ProductController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        // Clientes
        Route::resource('clientes', CustomerController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        // Ingredientes
        Route::resource('ingredientes', IngredientController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        // Ativar e desativar ingredientes
        Route::patch(
            '/ingredientes/{ingrediente}/status',
            [IngredientController::class, 'toggleStatus']
        )->name('ingredientes.toggle-status');

        // Movimentações de estoque
        Route::post(
            '/ingredientes/{ingrediente}/movimentacoes',
            [IngredientMovementController::class, 'store']
        )->name('ingredientes.movements.store');

        // Fichas técnicas
        Route::get(
            '/fichas-tecnicas',
            [ProductRecipeController::class, 'index']
        )->name('fichas-tecnicas.index');

        Route::get(
            '/fichas-tecnicas/{produto}/edit',
            [ProductRecipeController::class, 'edit']
        )->name('fichas-tecnicas.edit');

        Route::put(
            '/fichas-tecnicas/{produto}',
            [ProductRecipeController::class, 'update']
        )->name('fichas-tecnicas.update');

        // Pedidos administrativos
        Route::get('/pedidos', [OrderController::class, 'index'])
            ->name('pedidos.index');

        Route::get('/pedidos/create', [OrderController::class, 'create'])
            ->name('pedidos.create');

        Route::post('/pedidos', [OrderController::class, 'store'])
            ->name('pedidos.store');

        Route::get('/pedidos/{pedido}', [OrderController::class, 'show'])
            ->name('pedidos.show');

        Route::patch(
            '/pedidos/{pedido}/status',
            [OrderController::class, 'updateStatus']
        )->name('pedidos.update-status');

        // Relatórios
        Route::get(
            '/relatorios',
            [ReportController::class, 'index']
        )->name('relatorios.index');
    });

/*
|--------------------------------------------------------------------------
| Rotas do cliente
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/cliente', function () {
        return view('cliente.index');
    })->name('cliente.index');

    Route::get('/meus-pedidos', function () {
        return view('cliente.pedidos');
    })->name('cliente.pedidos');

    Route::get('/meus-pedidos/{pedido}', function ($pedido) {
        return view('cliente.pedido-show', compact('pedido'));
    })->name('cliente.pedido-show');

    Route::get('/meu-perfil', function () {
        return view('cliente.perfil');
    })->name('cliente.perfil');
});

/*
|--------------------------------------------------------------------------
| Perfil do usuário
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Autenticação
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
