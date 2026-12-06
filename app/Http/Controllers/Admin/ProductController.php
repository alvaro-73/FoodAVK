<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $produtos = Product::with('category')
            ->orderBy('name')
            ->get();

        return view('admin.produtos.index', compact('produtos'));
    }

    public function create()
    {
        $categorias = Category::where('active', true)
            ->orderBy('name')
            ->get();

        return view('admin.produtos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0.01'],
        ], [
            'category_id.required' => 'Selecione uma categoria.',
            'category_id.exists' => 'A categoria selecionada não existe.',
            'name.required' => 'O nome do produto é obrigatório.',
            'price.required' => 'O preço é obrigatório.',
            'price.numeric' => 'Informe um preço válido.',
            'price.min' => 'O preço deve ser maior que zero.',
        ]);

        Product::create([
            'category_id' => $dados['category_id'],
            'name' => $dados['name'],
            'description' => $dados['description'] ?? null,
            'price' => $dados['price'],
            'active' => true,
        ]);

        return redirect()
            ->route('admin.produtos.index')
            ->with('success', 'Produto cadastrado com sucesso!');
    }

    public function edit(Product $produto)
    {
        $categorias = Category::orderBy('name')->get();

        return view('admin.produtos.edit', compact('produto', 'categorias'));
    }

    public function update(Request $request, Product $produto)
    {
        $dados = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0.01'],
        ]);

        $produto->update($dados);

        return redirect()
            ->route('admin.produtos.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy(Product $produto)
    {
        if (
            $produto->orderItems()->exists() ||
            $produto->stockMovements()->exists()
        ) {
            return redirect()
                ->route('admin.produtos.index')
                ->with('error', 'Não é possível excluir um produto que possui pedidos ou movimentações de estoque.');
        }

        $produto->delete();

        return redirect()
            ->route('admin.produtos.index')
            ->with('success', 'Produto excluído com sucesso!');
    }
}