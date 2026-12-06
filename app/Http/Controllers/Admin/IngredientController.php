<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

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
            'current_stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'cost_per_unit' => ['required', 'numeric', 'min:0'],
        ]);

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
            'current_stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'cost_per_unit' => ['required', 'numeric', 'min:0'],
        ]);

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

    public function destroy(Ingredient $ingrediente)
    {
        return redirect()
            ->route('admin.ingredientes.index')
            ->with('error', 'A exclusão ficará disponível depois da implementação das movimentações de estoque e fichas técnicas.');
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
