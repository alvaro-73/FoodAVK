<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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

        $pedido->update([
            'status' => $dados['status'],
        ]);

        return redirect()
            ->route('admin.pedidos.show', $pedido->id)
            ->with('success', 'Status do pedido atualizado com sucesso!');
    }
}
