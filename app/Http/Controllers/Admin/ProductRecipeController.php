<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductRecipeController extends Controller
{
    public function index()
    {
        $produtos = Product::with('ingredients')
            ->orderBy('name')
            ->get();

        return view('admin.fichas-tecnicas.index', compact('produtos'));
    }

    public function edit(Product $produto)
    {
        $produto->load('ingredients');

        $ingredientes = Ingredient::where('active', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.fichas-tecnicas.edit',
            compact('produto', 'ingredientes')
        );
    }

    public function update(Request $request, Product $produto)
    {
        $dados = $request->validate([
            'ingredients' => ['nullable', 'array'],
            'ingredients.*.id' => ['nullable', 'integer', 'exists:ingredients,id'],
            'ingredients.*.quantity' => ['nullable', 'numeric', 'gt:0'],
        ]);

        $relacionamentos = [];

        foreach ($dados['ingredients'] ?? [] as $item) {
            if (empty($item['id'])) {
                continue;
            }

            if (empty($item['quantity'])) {
                return back()
                    ->withErrors([
                        'ingredients' => 'Informe a quantidade de todos os ingredientes selecionados.',
                    ])
                    ->withInput();
            }

            $relacionamentos[$item['id']] = [
                'quantity' => $item['quantity'],
            ];
        }

        DB::transaction(function () use ($produto, $relacionamentos) {
            $produto->ingredients()->sync($relacionamentos);
        });

        return redirect()
            ->route('admin.fichas-tecnicas.index')
            ->with('success', 'Ficha técnica atualizada com sucesso!');
    }
}
