<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\IngredientMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class IngredientMovementController extends Controller
{
    public function store(Request $request, Ingredient $ingrediente)
    {
        $dados = $request->validate([
            'type' => [
                'required',
                Rule::in(['entry', 'exit', 'adjustment']),
            ],
            'quantity' => [
                'required',
                'numeric',
                'min:0',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        if ($dados['type'] !== 'adjustment' && $dados['quantity'] <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'A quantidade deve ser maior que zero.',
            ]);
        }

        DB::transaction(function () use ($dados, $ingrediente) {

            $ingrediente = Ingredient::whereKey($ingrediente->id)
                ->lockForUpdate()
                ->firstOrFail();

            $quantidade = (float) $dados['quantity'];
            $estoqueAtual = (float) $ingrediente->current_stock;

            if ($dados['type'] === 'entry') {
                $novoEstoque = $estoqueAtual + $quantidade;
            } elseif ($dados['type'] === 'exit') {

                if ($quantidade > $estoqueAtual) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Estoque insuficiente para essa saída.',
                    ]);
                }

                $novoEstoque = $estoqueAtual - $quantidade;

            } else {
                $novoEstoque = $quantidade;
            }

            IngredientMovement::create([
                'ingredient_id' => $ingrediente->id,
                'type' => $dados['type'],
                'quantity' => $quantidade,
                'description' => $dados['description'] ?? null,
            ]);

            $ingrediente->update([
                'current_stock' => $novoEstoque,
            ]);
        });

        return redirect()
            ->route('admin.ingredientes.index')
            ->with('success', 'Movimentação de estoque registrada com sucesso!');
    }
}
