<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredientes = Ingredient::with([
            'movements' => function ($query) {
                $query->latest();
            }
        ])->orderBy('name')->get();

        return view('admin.ingredientes.index', compact('ingredientes'));
    }

    public function create()
    {
        return view('admin.ingredientes.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:ingredients,name'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'unit' => ['required', Rule::in(['kg', 'g', 'L', 'ml', 'un'])],
            'cost_type' => ['required', Rule::in(['kg', 'L', 'un'])],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'cost_per_unit' => ['required', 'numeric', 'min:0'],
        ]);

        $this->validarCompatibilidade(
            $dados['unit'],
            $dados['cost_type']
        );

        if ($request->hasFile('image')) {
            $dados['image'] = $request->file('image')
                ->store('ingredientes', 'public');
        }

        $dados['active'] = true;

        Ingredient::create($dados);

        return redirect()
            ->route('admin.ingredientes.index')
            ->with('success', 'Ingrediente cadastrado com sucesso!');
    }

    public function edit(Ingredient $ingrediente)
    {
        return view('admin.ingredientes.edit', compact('ingrediente'));
    }

    public function update(Request $request, Ingredient $ingrediente)
    {
        $dados = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ingredients', 'name')->ignore($ingrediente->id)
            ],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'unit' => ['required', Rule::in(['kg', 'g', 'L', 'ml', 'un'])],
            'cost_type' => ['required', Rule::in(['kg', 'L', 'un'])],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'cost_per_unit' => ['required', 'numeric', 'min:0'],
        ]);

        $this->validarCompatibilidade(
            $dados['unit'],
            $dados['cost_type']
        );

        if ($request->hasFile('image')) {
            if ($ingrediente->image) {
                Storage::disk('public')->delete($ingrediente->image);
            }

            $dados['image'] = $request->file('image')
                ->store('ingredientes', 'public');
        }

        $ingrediente->update($dados);

        return redirect()
            ->route('admin.ingredientes.index')
            ->with('success', 'Ingrediente atualizado com sucesso!');
    }

    private function validarCompatibilidade(string $unit, string $costType): void
    {
        $compatibilidade = [
            'kg' => ['kg', 'g'],
            'L' => ['L', 'ml'],
            'un' => ['un'],
        ];

        if (!in_array($unit, $compatibilidade[$costType], true)) {
            throw ValidationException::withMessages([
                'cost_type' => 'O tipo de custo selecionado não corresponde à unidade de medida do estoque.',
            ]);
        }
    }

    public function destroy(Ingredient $ingrediente)
    {
        if ($ingrediente->movements()->exists()) {
            return redirect()
                ->route('admin.ingredientes.index')
                ->with('error', 'Não é possível excluir este ingrediente porque ele possui histórico de movimentações de estoque. Você pode desativá-lo.');
        }

        if ($ingrediente->products()->exists()) {
            return redirect()
                ->route('admin.ingredientes.index')
                ->with('error', 'Não é possível excluir este ingrediente porque ele está vinculado a uma ou mais fichas técnicas. Você pode desativá-lo.');
        }

        $imagem = $ingrediente->image;

        $ingrediente->delete();

        if ($imagem) {
            Storage::disk('public')->delete($imagem);
        }

        return redirect()
            ->route('admin.ingredientes.index')
            ->with('success', 'Ingrediente excluído com sucesso!');
    }

    public function toggleStatus(Ingredient $ingrediente)
    {
        $ingrediente->update([
            'active' => !$ingrediente->active
        ]);

        return redirect()
            ->route('admin.ingredientes.index')
            ->with('success', 'Status do ingrediente atualizado com sucesso!');
    }
}
