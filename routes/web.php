<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Página inicial
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Cardápio digital
Route::get('/cardapio', function () {
    return view('cardapio.index');
})->name('cardapio.index');

// Carrinho
Route::get('/carrinho', function () {
    return view('cardapio.carrinho');
})->name('carrinho.index');

// Finalizar pedido
Route::get('/finalizar-pedido', function () {
    return view('cardapio.checkout');
})->name('pedido.checkout');

// Acompanhamento de pedidos
Route::get('/acompanhar-pedido', function () {
    return view('cardapio.acompanhar');
})->name('pedido.acompanhar');

// Área administrativa
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Painel administrativo
        Route::get('/', function () {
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
        Route::get('/ingredientes', function () {
            return view('admin.ingredientes.index');
        })->name('ingredientes.index');

        Route::get('/ingredientes/create', function () {
            return view('admin.ingredientes.create');
        })->name('ingredientes.create');

        // Fichas técnicas
        Route::get('/fichas-tecnicas', function () {
            return view('admin.fichas-tecnicas.index');
        })->name('fichas-tecnicas.index');

        Route::get('/fichas-tecnicas/create', function () {
            return view('admin.fichas-tecnicas.create');
        })->name('fichas-tecnicas.create');

        // Pedidos
        Route::get('/pedidos', [OrderController::class, 'index'])
            ->name('pedidos.index');

        Route::get('/pedidos/create', [OrderController::class, 'create'])
            ->name('pedidos.create');

        Route::post('/pedidos', [OrderController::class, 'store'])
            ->name('pedidos.store');

        Route::get('/pedidos/{pedido}', [OrderController::class, 'show'])
            ->whereNumber('pedido')
            ->name('pedidos.show');

        // Atualizar status do pedido
        Route::patch('/pedidos/{pedido}/status', [OrderController::class, 'updateStatus'])
            ->whereNumber('pedido')
            ->name('pedidos.update-status');

        // Relatórios
        Route::get('/relatorios', function () {
            return view('admin.relatorios.index');
        })->name('relatorios.index');

        Route::get('/relatorios/detalhes', function () {
            return view('admin.relatorios.show');
        })->name('relatorios.show');
    });

// Área do cliente
Route::middleware(['auth'])->group(function () {

    Route::get('/minha-conta', function () {
        return view('cliente.index');
    })->name('cliente.index');

    Route::get('/minha-conta/pedidos', function () {
        return view('cliente.pedidos');
    })->name('cliente.pedidos');

    Route::get('/minha-conta/pedidos/{pedido}', function ($pedido) {
        return view('cliente.pedido-show');
    })->whereNumber('pedido')
      ->name('cliente.pedido.show');

    Route::get('/minha-conta/perfil', function () {
        return view('cliente.perfil');
    })->name('cliente.perfil');

    Route::get('/dashboard', function () {
        return redirect()->route('cliente.index');
    })->name('dashboard');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
