<?php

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

        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Categorias
        Route::get('/categorias', function () {
            return view('admin.categorias.index');
        })->name('categorias.index');

        Route::get('/categorias/create', function () {
            return view('admin.categorias.create');
        })->name('categorias.create');

        // Produtos
        Route::get('/produtos', function () {
            return view('admin.produtos.index');
        })->name('produtos.index');

        Route::get('/produtos/create', function () {
            return view('admin.produtos.create');
        })->name('produtos.create');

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
        Route::get('/pedidos', function () {
            return view('admin.pedidos.index');
        })->name('pedidos.index');

        Route::get('/pedidos/create', function () {
            return view('admin.pedidos.create');
        })->name('pedidos.create');

        Route::get('/pedidos/{pedido}', function ($pedido) {
            return view('admin.pedidos.show');
        })->whereNumber('pedido')->name('pedidos.show');

        // Clientes
        Route::get('/clientes', function () {
            return view('admin.clientes.index');
        })->name('clientes.index');

        Route::get('/clientes/create', function () {
            return view('admin.clientes.create');
        })->name('clientes.create');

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

    // Pedidos do cliente
    Route::get('/minha-conta/pedidos', function () {
        return view('cliente.pedidos');
    })->name('cliente.pedidos');

    Route::get('/minha-conta/pedidos/{pedido}', function ($pedido) {
        return view('cliente.pedido-show');
    })->whereNumber('pedido')->name('cliente.pedido.show');

    // Perfil do cliente
    Route::get('/minha-conta/perfil', function () {
        return view('cliente.perfil');
    })->name('cliente.perfil');

    // Dashboard padrão do Breeze
    Route::get('/dashboard', function () {
        return redirect()->route('cliente.index');
    })->name('dashboard');

    // Perfil padrão do Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
