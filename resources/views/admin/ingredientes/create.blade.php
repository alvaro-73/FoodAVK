@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Novo Ingrediente</h2>
        <p class="text-gray-600 mt-1">Cadastre um ingrediente para controlar o estoque.</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <form>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nome do ingrediente</label>
                <input type="text" placeholder="Ex.: Carne bovina"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Unidade de medida</label>
                <select class="w-full border rounded-lg p-3">
                    <option value="">Selecione</option>
                    <option value="kg">Quilograma (kg)</option>
                    <option value="g">Grama (g)</option>
                    <option value="l">Litro (L)</option>
                    <option value="ml">Mililitro (ml)</option>
                    <option value="un">Unidade (un)</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Quantidade em estoque</label>
                <input type="number" step="0.001" min="0" placeholder="Ex.: 10"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Estoque mínimo</label>
                <input type="number" step="0.001" min="0" placeholder="Ex.: 2"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="flex gap-3">
                <button type="button" class="bg-orange-600 text-white px-5 py-2 rounded-lg">
                    Salvar ingrediente
                </button>

                <a href="{{ route('admin.ingredientes.index') }}"
                   class="border px-5 py-2 rounded-lg">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
@endsection