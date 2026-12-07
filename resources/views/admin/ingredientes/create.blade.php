@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Novo Ingrediente</h2>
        <p class="text-gray-600 mt-1">Cadastre um ingrediente para controlar o estoque.</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">

        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-5">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.ingredientes.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-gray-700 mb-2">Nome do ingrediente</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    placeholder="Ex.: Carne bovina"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3"
                >
            </div>

            <div class="mb-4">
                <label for="image" class="block text-gray-700 mb-2">Foto do ingrediente</label>
                <input
                    type="file"
                    name="image"
                    id="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full border border-gray-300 rounded-lg p-3"
                >

                <p class="text-xs text-gray-500 mt-1">
                    Formatos JPG, PNG ou WEBP. Tamanho máximo: 2 MB.
                </p>
            </div>

            <div class="mb-4">
                <label for="unit" class="block text-gray-700 mb-2">Unidade de medida do estoque</label>
                <select
                    name="unit"
                    id="unit"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3"
                >
                    <option value="">Selecione</option>
                    <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Quilograma (kg)</option>
                    <option value="g" {{ old('unit') == 'g' ? 'selected' : '' }}>Grama (g)</option>
                    <option value="L" {{ old('unit') == 'L' ? 'selected' : '' }}>Litro (L)</option>
                    <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>Mililitro (ml)</option>
                    <option value="un" {{ old('unit') == 'un' ? 'selected' : '' }}>Unidade (un)</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="cost_type" class="block text-gray-700 mb-2">Tipo de custo</label>
                <select
                    name="cost_type"
                    id="cost_type"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3"
                >
                    <option value="kg" {{ old('cost_type', 'kg') == 'kg' ? 'selected' : '' }}>
                        Por quilograma (kg)
                    </option>
                    <option value="L" {{ old('cost_type') == 'L' ? 'selected' : '' }}>
                        Por litro (L)
                    </option>
                    <option value="un" {{ old('cost_type') == 'un' ? 'selected' : '' }}>
                        Por unidade (un)
                    </option>
                </select>

                <p class="text-xs text-gray-500 mt-1">
                    Escolha como o preço de compra do ingrediente é informado.
                    Por exemplo: R$ 23,00 por kg ou R$ 5,00 por litro.
                </p>
            </div>

            <div class="mb-4">
                <label for="current_stock" class="block text-gray-700 mb-2">Quantidade em estoque</label>
                <input
                    type="number"
                    name="current_stock"
                    id="current_stock"
                    value="{{ old('current_stock', 0) }}"
                    step="0.001"
                    min="0"
                    required
                    placeholder="Ex.: 10"
                    class="w-full border border-gray-300 rounded-lg p-3"
                >
            </div>

            <div class="mb-4">
                <label for="minimum_stock" class="block text-gray-700 mb-2">Estoque mínimo</label>
                <input
                    type="number"
                    name="minimum_stock"
                    id="minimum_stock"
                    value="{{ old('minimum_stock', 0) }}"
                    step="0.001"
                    min="0"
                    required
                    placeholder="Ex.: 2"
                    class="w-full border border-gray-300 rounded-lg p-3"
                >
            </div>

            <div class="mb-6">
                <label for="cost_per_unit" class="block text-gray-700 mb-2">Custo de compra (R$)</label>
                <input
                    type="number"
                    name="cost_per_unit"
                    id="cost_per_unit"
                    value="{{ old('cost_per_unit', 0) }}"
                    step="0.01"
                    min="0"
                    required
                    placeholder="Ex.: 23.00"
                    class="w-full border border-gray-300 rounded-lg p-3"
                >

                <p class="text-xs text-gray-500 mt-1">
                    Informe o preço correspondente ao tipo de custo selecionado.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <button
                    type="submit"
                    class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-lg cursor-pointer transition"
                >
                    Salvar ingrediente
                </button>

                <a
                    href="{{ route('admin.ingredientes.index') }}"
                    class="border border-gray-300 hover:bg-gray-100 px-5 py-2 rounded-lg cursor-pointer transition"
                >
                    Cancelar
                </a>
            </div>
        </form>
    </div>
@endsection
