<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductRecipeController extends Controller
{
    public function index()
    {
        $produtos = Product::with('ingredients')
            ->orderBy('name')
            ->get();

        foreach ($produtos as $produto) {
            $custoTotal = 0;

            foreach ($produto->ingredients as $ingrediente) {
                $custoUnitario = $this->calcularCustoPorUnidadeEstoque($ingrediente);

                $custoIngrediente = $custoUnitario * (float) $ingrediente->pivot->quantity;

                $ingrediente->setAttribute('recipe_cost', $custoIngrediente);

                $custoTotal += $custoIngrediente;
            }

            $produto->setAttribute('recipe_total_cost', $custoTotal);
        }

        return view('admin.fichas-tecnicas.index', compact('produtos'));
    }

    public function edit(Product $produto)
    {
        $produto->load('ingredients');

        $ingredientes = Ingredient::where('active', true)
            ->orderBy('name')
            ->get();

        foreach ($ingredientes as $ingrediente) {
            $custoUnitario = $this->calcularCustoPorUnidadeEstoque($ingrediente);

            $vinculado = $produto->ingredients->firstWhere('id', $ingrediente->id);

            $quantidade = $vinculado
                ? (float) $vinculado->pivot->quantity
                : 0;

            $ingrediente->setAttribute('cost_per_stock_unit', $custoUnitario);
            $ingrediente->setAttribute(
                'recipe_cost',
                $custoUnitario * $quantidade
            );
        }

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

            $ingrediente = Ingredient::findOrFail($item['id']);

            // Confere se o tipo de custo corresponde à unidade do estoque.
            $this->calcularCustoPorUnidadeEstoque($ingrediente);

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

    private function calcularCustoPorUnidadeEstoque(Ingredient $ingrediente): float
    {
        $custo = (float) $ingrediente->cost_per_unit;

        $tipoCusto = $ingrediente->cost_type;
        $unidade = $ingrediente->unit;

        if ($tipoCusto === 'kg' && $unidade === 'kg') {
            return $custo;
        }

        if ($tipoCusto === 'kg' && $unidade === 'g') {
            return $custo / 1000;
        }

        if ($tipoCusto === 'L' && $unidade === 'L') {
            return $custo;
        }

        if ($tipoCusto === 'L' && $unidade === 'ml') {
            return $custo / 1000;
        }

        if ($tipoCusto === 'un' && $unidade === 'un') {
            return $custo;
        }

        throw ValidationException::withMessages([
            'cost_type' => "O ingrediente {$ingrediente->name} possui uma unidade de estoque incompatível com seu tipo de custo. Edite o ingrediente e corrija essa configuração.",
        ]);
    }
}
