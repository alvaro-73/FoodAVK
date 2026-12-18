<?php

use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\IngredientMovementController;
use App\Http\Controllers\Admin\ProductRecipeController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\Cliente\ClientePedidoController;
use App\Http\Controllers\Cliente\ClientePerfilController;

/*
|--------------------------------------------------------------------------
| Rotas públicas
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Cardápio público
Route::get('/cardapio', [StorefrontController::class, 'index'])
    ->name('cardapio.index');

// Consulta de acompanhamento do pedido
Route::get('/cardapio/consultar', function () {
    return view('cardapio.consultar');
})->name('cardapio.consultar');

// Carrinho
Route::get('/carrinho', function () {
    return redirect()->route('cardapio.index', [
        'carrinho' => 'abrir',
    ]);
})->name('carrinho.index');

// Ações do carrinho
Route::post('/carrinho/adicionar', [StorefrontController::class, 'addToCart'])
    ->name('carrinho.adicionar');

Route::patch('/carrinho/atualizar', [StorefrontController::class, 'updateCart'])
    ->name('carrinho.atualizar');

Route::delete('/carrinho/remover', [StorefrontController::class, 'removeFromCart'])
    ->name('carrinho.remover');

// Checkout
Route::get('/finalizar-pedido', function () {
    $carrinho = session()->get('foodavk_cart', []);

    if (empty($carrinho)) {
        return redirect()->route('cardapio.index')
            ->with('error', 'Adicione produtos antes de finalizar o pedido.');
    }

    return view('cardapio.checkout');
})->name('pedido.finalizar');

Route::post('/finalizar-pedido', [CheckoutController::class, 'store'])
    ->name('pedido.store');

// Acompanhamento
Route::get('/acompanhar-pedido', [OrderTrackingController::class, 'show'])
    ->name('pedido.acompanhar');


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
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Gerenciamento de administradores
        Route::get('/administradores', [AdminController::class, 'index'])
            ->name('administradores.index');

        Route::patch(
            '/administradores/{usuario}/promover',
            [AdminController::class, 'promover']
        )->name('administradores.promover');

        Route::patch(
            '/administradores/{usuario}/rebaixar',
            [AdminController::class, 'rebaixar']
        )->name('administradores.rebaixar');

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

        // PDF geral
        Route::get(
            '/relatorios/pdf',
            [ReportController::class, 'exportarGeralPdf']
        )->name('relatorios.geral.pdf');

        // CSV geral
        Route::get(
            '/relatorios/csv',
            [ReportController::class, 'exportarGeralCsv']
        )->name('relatorios.geral.csv');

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

        Route::get(
            '/relatorios/vendas',
            [ReportController::class, 'show']
        )->name('relatorios.show');

        // PDF de vendas
        Route::get(
            '/relatorios/vendas/pdf',
            [ReportController::class, 'exportPdf']
        )->name('relatorios.pdf');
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

    Route::get('/meus-pedidos', [ClientePedidoController::class, 'index'])
        ->name('cliente.pedidos');

    Route::get('/meus-pedidos/{pedido}', [ClientePedidoController::class, 'show'])
        ->name('cliente.pedido-show');

    Route::get('/meu-perfil', [ClientePerfilController::class, 'edit'])
        ->name('cliente.perfil');

    Route::put('/meu-perfil', [ClientePerfilController::class, 'update'])
        ->name('cliente.perfil.update');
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
