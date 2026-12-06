@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Editar Produto</h2>
        <p class="text-gray-600 mt-1">Atualize as informações do produto.</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">

        <form method="POST" action="{{ route('admin.produtos.update', $produto) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nome do produto</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $produto->name) }}"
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
                            @selected(old('category_id', $produto->category_id) == $categoria->id)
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
                    class="w-full border rounded-lg p-3"
                >{{ old('description', $produto->description) }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Preço (R$)</label>
                <input
                    type="number"
                    name="price"
                    value="{{ old('price', $produto->price) }}"
                    step="0.01"
                    min="0.01"
                    class="w-full border rounded-lg p-3"
                    required
                >
                @error('price')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Foto do produto</label>

                @if($produto->image)
                    <div class="mb-3">
                        <img
                            src="{{ asset('storage/' . $produto->image) }}"
                            alt="{{ $produto->name }}"
                            class="w-24 h-24 object-cover rounded-lg"
                        >
                        <p class="text-gray-500 text-sm mt-1">Foto atual</p>
                    </div>
                @else
                    <p class="text-gray-500 text-sm mb-2">Este produto ainda não possui foto.</p>
                @endif

                <input
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full border rounded-lg p-3"
                >

                <p class="text-gray-500 text-sm mt-1">
                    Opcional. Selecione uma nova foto para substituir a atual. JPG, PNG ou WEBP, até 2 MB.
                </p>

                @error('image')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="bg-orange-600 text-white px-5 py-2 rounded-lg cursor-pointer"
                >
                    Salvar alterações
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
