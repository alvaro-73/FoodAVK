<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'fulfillment_type' => ['required', 'in:delivery,pickup'],
            'payment_method' => ['required', 'in:dinheiro,pix,cartao'],
            'delivery_address' => [
                'nullable',
                'required_if:fulfillment_type,delivery',
                'string',
                'max:2000',
            ],
            'delivery_complement' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $carrinho = session()->get('foodavk_cart', []);
        $usuario = $request->user();

        if (empty($carrinho)) {
            return redirect()
                ->route('cardapio.index')
                ->with('error', 'Seu carrinho está vazio.');
        }

        $pedido = DB::transaction(function () use ($dados, $carrinho, $usuario) {

            $ids = array_map('intval', array_keys($carrinho));

            $produtos = Product::whereIn('id', $ids)
                ->where('active', true)
                ->whereHas('category', function ($query) {
                    $query->where('active', true);
                })
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($produtos->count() !== count($carrinho)) {
                throw ValidationException::withMessages([
                    'carrinho' => 'Um ou mais produtos não estão mais disponíveis. Confira seu carrinho.',
                ]);
            }

            $subtotalCentavos = 0;
            $itens = [];

            foreach ($carrinho as $id => $quantidade) {
                $produto = $produtos->get((int) $id);
                $quantidade = filter_var($quantidade, FILTER_VALIDATE_INT);

                if (!$produto || !$quantidade || $quantidade < 1 || $quantidade > 99) {
                    throw ValidationException::withMessages([
                        'carrinho' => 'Existe um produto com quantidade inválida no carrinho.',
                    ]);
                }

                $precoCentavos = (int) round((float) $produto->price * 100);
                $totalItemCentavos = $precoCentavos * $quantidade;

                $subtotalCentavos += $totalItemCentavos;

                $itens[] = [
                    'product_id' => $produto->id,
                    'product_name' => $produto->name,
                    'unit_price' => $precoCentavos / 100,
                    'quantity' => $quantidade,
                    'subtotal' => $totalItemCentavos / 100,
                ];
            }

            if ($usuario) {
                $customer = Customer::firstOrNew([
                    'user_id' => $usuario->id,
                ]);
            } else {
                $customer = Customer::firstOrNew([
                    'name' => $dados['name'],
                    'phone' => $dados['phone'],
                ]);
            }

            $customer->name = $dados['name'];
            $customer->phone = $dados['phone'];

            if ($dados['fulfillment_type'] === 'delivery') {
                $customer->address = $dados['delivery_address'];
            }

            if ($usuario) {
                $customer->user_id = $usuario->id;
            }

            $customer->save();

            do {
                $numeroPedido = 'FAVK-'
                    . now()->format('ymd')
                    . '-'
                    . Str::upper(Str::random(6));
            } while (Order::where('order_number', $numeroPedido)->exists());

            $subtotal = $subtotalCentavos / 100;

            $pedido = Order::create([
                'customer_id' => $customer->id,
                'order_number' => $numeroPedido,
                'source' => 'digital',
                'status' => 'pending',
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'notes' => $dados['notes'] ?? null,
                'fulfillment_type' => $dados['fulfillment_type'],
                'payment_method' => $dados['payment_method'],
                'delivery_address' => $dados['fulfillment_type'] === 'delivery'
                    ? $dados['delivery_address']
                    : null,
                'delivery_complement' => $dados['fulfillment_type'] === 'delivery'
                    ? ($dados['delivery_complement'] ?? null)
                    : null,
            ]);

            foreach ($itens as $item) {
                OrderItem::create([
                    'order_id' => $pedido->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $pedido;
        });

        session()->forget('foodavk_cart');

        return redirect()
            ->route('pedido.acompanhar', ['pedido' => $pedido->order_number])
            ->with('success', 'Pedido realizado com sucesso!');
    }
}
