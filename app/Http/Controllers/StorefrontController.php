<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    private const CART_KEY = 'foodavk_cart';

    public function index()
    {
        $categorias = Category::where('active', true)
            ->whereHas('products', function ($query) {
                $query->where('active', true);
            })
            ->with(['products' => function ($query) {
                $query->where('active', true)->orderBy('name');
            }])
            ->orderBy('name')
            ->get();

        $produtos = Product::with('category')
            ->where('active', true)
            ->whereHas('category', function ($query) {
                $query->where('active', true);
            })
            ->orderBy('name')
            ->get();

        $carrinho = $this->cartData();

        return view('cardapio.index', compact(
            'categorias',
            'produtos',
            'carrinho'
        ));
    }

    public function addToCart(Request $request)
    {
        $dados = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $produto = Product::where('active', true)
            ->whereHas('category', function ($query) {
                $query->where('active', true);
            })
            ->findOrFail($dados['product_id']);

        $carrinho = session()->get(self::CART_KEY, []);

        $id = (string) $produto->id;
        $quantidadeAtual = (int) ($carrinho[$id] ?? 0);

        if ($quantidadeAtual >= 99) {
            return response()->json([
                'message' => 'Limite de 99 unidades por produto.',
            ], 422);
        }

        $carrinho[$id] = $quantidadeAtual + 1;

        session()->put(self::CART_KEY, $carrinho);

        return response()->json($this->cartData());
    }

    public function updateCart(Request $request)
    {
        $dados = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $produto = Product::where('active', true)
            ->whereHas('category', function ($query) {
                $query->where('active', true);
            })
            ->findOrFail($dados['product_id']);

        $carrinho = session()->get(self::CART_KEY, []);

        $id = (string) $produto->id;

        if (!array_key_exists($id, $carrinho)) {
            return response()->json([
                'message' => 'Produto não encontrado no carrinho.',
            ], 404);
        }

        $carrinho[$id] = (int) $dados['quantity'];

        session()->put(self::CART_KEY, $carrinho);

        return response()->json($this->cartData());
    }

    public function removeFromCart(Request $request)
    {
        $dados = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $carrinho = session()->get(self::CART_KEY, []);

        unset($carrinho[(string) $dados['product_id']]);

        session()->put(self::CART_KEY, $carrinho);

        return response()->json($this->cartData());
    }

    private function cartData(): array
    {
        $carrinho = session()->get(self::CART_KEY, []);

        $produtos = Product::whereIn('id', array_keys($carrinho))
            ->where('active', true)
            ->whereHas('category', function ($query) {
                $query->where('active', true);
            })
            ->with('category')
            ->get()
            ->keyBy('id');

        $itens = [];
        $quantidadeTotal = 0;
        $subtotal = 0;

        foreach ($carrinho as $id => $quantidade) {
            $produto = $produtos->get((int) $id);

            if (!$produto) {
                continue;
            }

            $quantidade = (int) $quantidade;
            $preco = (float) $produto->price;
            $totalItem = $preco * $quantidade;

            $quantidadeTotal += $quantidade;
            $subtotal += $totalItem;

            $itens[] = [
                'id' => $produto->id,
                'name' => $produto->name,
                'description' => $produto->description,
                'price' => $preco,
                'quantity' => $quantidade,
                'line_total' => $totalItem,
                'image' => $produto->image
                    ? asset('storage/' . $produto->image)
                    : null,
                'category' => $produto->category?->name,
            ];
        }

        return [
            'items' => $itens,
            'count' => $quantidadeTotal,
            'subtotal' => round($subtotal, 2),
        ];
    }
}
