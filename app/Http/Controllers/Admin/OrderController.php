<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Ingredient;
use App\Models\IngredientMovement;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $pedidos = Order::with('customer')
            ->latest()
            ->get();

        return view('admin.pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $clientes = Customer::orderBy('name')->get();

        $produtos = Product::where('active', true)
            ->orderBy('name')
            ->get();

        return view('admin.pedidos.create', compact('clientes', 'produtos'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'distinct',
                Rule::exists('products', 'id')->where('active', true),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Adicione pelo menos um produto ao pedido.',
            'items.min' => 'Adicione pelo menos um produto ao pedido.',
            'items.*.product_id.required' => 'Selecione um produto.',
            'items.*.product_id.distinct' => 'Não adicione o mesmo produto mais de uma vez.',
            'items.*.product_id.exists' => 'Um dos produtos selecionados não está disponível.',
            'items.*.quantity.required' => 'Informe a quantidade.',
            'items.*.quantity.min' => 'A quantidade deve ser pelo menos 1.',
        ]);

        $pedido = DB::transaction(function () use ($dados) {
            $subtotal = 0;
            $itens = [];

            foreach ($dados['items'] as $item) {
                $produto = Product::findOrFail($item['product_id']);

                $quantidade = (int) $item['quantity'];
                $preco = (float) $produto->price;
                $totalItem = $preco * $quantidade;

                $subtotal += $totalItem;

                $itens[] = [
                    'product_id' => $produto->id,
                    'product_name' => $produto->name,
                    'unit_price' => $preco,
                    'quantity' => $quantidade,
                    'subtotal' => $totalItem,
                ];
            }

            $pedido = Order::create([
                'customer_id' => $dados['customer_id'] ?? null,
                'order_number' => 'PED-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'source' => 'manual',
                'status' => 'pending',
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'notes' => $dados['notes'] ?? null,
            ]);

            foreach ($itens as $item) {
                $pedido->items()->create($item);
            }

            return $pedido;
        });

        return redirect()
            ->route('admin.pedidos.show', $pedido->id)
            ->with('success', 'Pedido cadastrado com sucesso!');
    }

    public function show(Order $pedido)
    {
        $pedido->load(['customer', 'items']);

        return view('admin.pedidos.show', compact('pedido'));
    }

    public function updateStatus(Request $request, Order $pedido)
    {
        $dados = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'preparing',
                    'ready',
                    'completed',
                    'cancelled',
                ]),
            ],
        ], [
            'status.required' => 'Selecione um status.',
            'status.in' => 'O status selecionado é inválido.',
        ]);

        DB::transaction(function () use ($pedido, $dados) {
            $pedido = Order::whereKey($pedido->id)
                ->lockForUpdate()
                ->firstOrFail();

            $statusAtual = $pedido->status;
            $novoStatus = $dados['status'];

            if ($statusAtual === $novoStatus) {
                return;
            }

            $transicoesPermitidas = [
                'pending' => ['preparing', 'cancelled'],
                'preparing' => ['ready', 'cancelled'],
                'ready' => ['completed', 'cancelled'],
                'completed' => [],
                'cancelled' => [],
            ];

            if (!in_array($novoStatus, $transicoesPermitidas[$statusAtual] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Essa alteração de status não é permitida.',
                ]);
            }

            /*
             * DESCONTAR INGREDIENTES AO INICIAR A PREPARAÇÃO
             */
            if ($novoStatus === 'preparing') {
                if ($pedido->stock_deducted_at) {
                    throw ValidationException::withMessages([
                        'status' => 'Os ingredientes deste pedido já foram descontados.',
                    ]);
                }

                $pedido->load('items.product.ingredients');

                $necessidades = [];

                foreach ($pedido->items as $item) {
                    $produto = $item->product;

                    // Produtos sem ficha técnica não geram consumo.
                    if (!$produto) {
                        continue;
                    }

                    foreach ($produto->ingredients as $ingrediente) {
                        $quantidadeReceita = (float) $ingrediente->pivot->quantity;
                        $quantidadeNecessaria = $quantidadeReceita * (int) $item->quantity;

                        $necessidades[$ingrediente->id] =
                            ($necessidades[$ingrediente->id] ?? 0)
                            + $quantidadeNecessaria;
                    }
                }

                $ingredientes = Ingredient::whereIn('id', array_keys($necessidades))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Primeiro verifica todo o estoque, antes de descontar qualquer ingrediente.
                foreach ($necessidades as $ingredienteId => $quantidadeNecessaria) {
                    $ingrediente = $ingredientes->get($ingredienteId);

                    if (!$ingrediente) {
                        throw ValidationException::withMessages([
                            'status' => 'Um ingrediente da ficha técnica não foi encontrado.',
                        ]);
                    }

                    $estoqueAtual = (float) $ingrediente->current_stock;
                    $quantidadeNecessaria = round($quantidadeNecessaria, 3);

                    if ($quantidadeNecessaria > $estoqueAtual) {
                        throw ValidationException::withMessages([
                            'status' => 'Estoque insuficiente de '
                                . $ingrediente->name
                                . '. Necessário: '
                                . number_format($quantidadeNecessaria, 3, ',', '.')
                                . ' '
                                . $ingrediente->unit
                                . '; disponível: '
                                . number_format($estoqueAtual, 3, ',', '.')
                                . ' '
                                . $ingrediente->unit
                                . '.',
                        ]);
                    }
                }

                // Depois da verificação, realiza os descontos.
                foreach ($necessidades as $ingredienteId => $quantidadeNecessaria) {
                    $ingrediente = $ingredientes->get($ingredienteId);
                    $quantidadeNecessaria = round($quantidadeNecessaria, 3);

                    $ingrediente->update([
                        'current_stock' => round(
                            (float) $ingrediente->current_stock - $quantidadeNecessaria,
                            3
                        ),
                    ]);

                    IngredientMovement::create([
                        'ingredient_id' => $ingrediente->id,
                        'order_id' => $pedido->id,
                        'type' => 'exit',
                        'quantity' => $quantidadeNecessaria,
                        'description' => 'Consumo dos ingredientes do pedido '
                            . $pedido->order_number,
                    ]);
                }

                // Marca o pedido mesmo se seus produtos não tiverem ingredientes.
                $pedido->stock_deducted_at = now();
            }

            /*
             * DEVOLVER INGREDIENTES AO CANCELAR UM PEDIDO
             */
            if ($novoStatus === 'cancelled') {
                if (
                    $pedido->stock_deducted_at
                    && !$pedido->stock_restored_at
                ) {
                    $saidas = IngredientMovement::where('order_id', $pedido->id)
                        ->where('type', 'exit')
                        ->orderBy('ingredient_id')
                        ->get();

                    foreach ($saidas as $saida) {
                        $ingrediente = Ingredient::whereKey($saida->ingredient_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        $quantidade = (float) $saida->quantity;

                        $ingrediente->update([
                            'current_stock' => round(
                                (float) $ingrediente->current_stock + $quantidade,
                                3
                            ),
                        ]);

                        IngredientMovement::create([
                            'ingredient_id' => $ingrediente->id,
                            'order_id' => $pedido->id,
                            'type' => 'entry',
                            'quantity' => $quantidade,
                            'description' => 'Devolução dos ingredientes do pedido '
                                . $pedido->order_number,
                        ]);
                    }

                    $pedido->stock_restored_at = now();
                }
            }

            $pedido->status = $novoStatus;
            $pedido->save();
        });

        return redirect()
            ->route('admin.pedidos.show', $pedido->id)
            ->with('success', 'Status do pedido atualizado com sucesso!');
    }
}
