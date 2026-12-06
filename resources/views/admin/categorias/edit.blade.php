@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Editar Categoria</h2>
        <p class="text-gray-600 mt-1">Atualize os dados da categoria.</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">

        <form method="POST" action="{{ route('admin.categorias.update', $categoria) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nome da categoria</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $categoria->name) }}"
                    class="w-full border rounded-lg p-3"
                    required
                >

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Descrição</label>

                <textarea
                    name="description"
                    class="w-full border rounded-lg p-3"
                >{{ old('description', $categoria->description) }}</textarea>

                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="bg-orange-600 text-white px-5 py-2 rounded-lg"
                >
                    Salvar alterações
                </button>

                <a
                    href="{{ route('admin.categorias.index') }}"
                    class="border px-5 py-2 rounded-lg"
                >
                    Cancelar
                </a>
            </div>
        </form>

    </div>
@endsection