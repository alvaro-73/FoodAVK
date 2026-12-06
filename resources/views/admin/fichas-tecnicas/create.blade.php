@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Nova Ficha Técnica</h2>
        <p class="text-gray-600 mt-1">
            Defina os ingredientes e as quantidades utilizadas em um produto.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-3xl">
        <form>
            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Produto</label>
                <select class="w-full border rounded-lg p-3">
                    <option value="">Selecione um produto</option>
                </select>
            </div>

            <div class="border-t pt-5">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Ingredientes da receita
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Ingrediente</label>
                        <select class="w-full border rounded-lg p-3">
                            <option value="">Selecione um ingrediente</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 mb-2">
                            Quantidade utilizada
                        </label>
                        <input type="number" min="0" step="0.001"
                            placeholder="Ex.: 150"
                            class="w-full border rounded-lg p-3">
                    </div>
                </div>

                <p class="text-sm text-gray-500">
                    Depois vamos permitir adicionar vários ingredientes à mesma receita.
                </p>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="button"
                    class="bg-orange-600 text-white px-5 py-2 rounded-lg">
                    Salvar ficha técnica
                </button>

                <a href="{{ route('admin.fichas-tecnicas.index') }}"
                    class="border px-5 py-2 rounded-lg">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
@endsection