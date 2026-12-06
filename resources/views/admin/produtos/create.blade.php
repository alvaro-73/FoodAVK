@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Novo Produto</h2>
        <p class="text-gray-600 mt-1">Cadastre um produto no cardápio.</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">

        <form method="POST" action="{{ route('admin.produtos.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nome do produto</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Ex.: Hambúrguer Artesanal"
                    class="w-full border rounded-lg p-3"
                    required
                >

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Categoria</label>

                <select name="category_id" class="w-full border rounded-lg p-3" required>
                    <option value="">Selecione uma categoria</option>

                    @foreach($categorias as $categoria)
                        <option
                            value="{{ $categoria->id }}"
                            @selected(old('category_id') == $categoria->id)
                        >
                            {{ $categoria->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Descrição</label>

                <textarea
                    name="description"
                    placeholder="Descreva o produto"
                    class="w-full border rounded-lg p-3"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Preço (R$)</label>

                <input
                    type="number"
                    name="price"
                    value="{{ old('price') }}"
                    step="0.01"
                    min="0.01"
                    placeholder="Ex.: 25.90"
                    class="w-full border rounded-lg p-3"
                    required
                >

                @error('price')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Foto do produto</label>

                <input
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full border rounded-lg p-3"
                >

                <p class="text-gray-500 text-sm mt-1">
                    Opcional. Formatos JPG, PNG ou WEBP. Máximo de 2 MB.
                </p>

                @error('image')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="bg-orange-600 text-white px-5 py-2 rounded-lg"
                >
                    Salvar produto
                </button>

                <a
                    href="{{ route('admin.produtos.index') }}"
                    class="border px-5 py-2 rounded-lg"
                >
                    Cancelar
                </a>
            </div>
        </form>

    </div>
@endsection
