<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'category_id.required' => 'Selecione uma categoria.',
            'category_id.exists' => 'A categoria selecionada não existe.',
            'name.required' => 'O nome do produto é obrigatório.',
            'price.required' => 'O preço é obrigatório.',
            'price.numeric' => 'Informe um preço válido.',
            'price.min' => 'O preço deve ser maior que zero.',
            'image.image' => 'O arquivo enviado deve ser uma imagem.',
            'image.mimes' => 'A imagem deve ser JPG, PNG ou WEBP.',
            'image.max' => 'A imagem deve ter no máximo 5 MB.',
        ]);

        if ($request->hasFile('image')) {
            $dados['image'] = $request->file('image')
                ->store('produtos', 'public');
        }

        $dados['active'] = true;

        Product::create($dados);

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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            if ($produto->image) {
                Storage::disk('public')->delete($produto->image);
            }

            $dados['image'] = $request->file('image')
                ->store('produtos', 'public');
        }

        $produto->update($dados);

        return redirect()
            ->route('admin.produtos.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy(Product $produto)
    {
        if ($produto->orderItems()->exists()) {
            return redirect()
                ->route('admin.produtos.index')
                ->with('error', 'Não é possível excluir este produto porque ele possui pedidos registrados. Você pode desativá-lo.');
        }

        if ($produto->stockMovements()->exists()) {
            return redirect()
                ->route('admin.produtos.index')
                ->with('error', 'Não é possível excluir este produto porque ele possui histórico de movimentações de estoque. Você pode desativá-lo.');
        }

        if ($produto->ingredients()->exists()) {
            return redirect()
                ->route('admin.produtos.index')
                ->with('error', 'Não é possível excluir este produto porque ele possui uma ficha técnica com ingredientes vinculados. Você pode desativá-lo.');
        }

        $imagem = $produto->image;

        $produto->delete();

        if ($imagem) {
            Storage::disk('public')->delete($imagem);
        }

        return redirect()
            ->route('admin.produtos.index')
            ->with('success', 'Produto excluído com sucesso!');
    }
}
