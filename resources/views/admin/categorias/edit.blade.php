
@extends('layouts.admin')

@section('admin-content')

<div class="space-y-6">

    {{-- Cabeçalho --}}
    <div>
        <a href="{{ route('admin.categorias.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[#600707] hover:text-[#A00000] mb-4">
            ← Voltar para categorias
        </a>

        <span class="block text-sm font-semibold text-red-800 uppercase tracking-wider">
            Gerenciamento
        </span>

        <h2 class="text-3xl font-bold text-gray-900 mt-1">
            Editar categoria
        </h2>

        <p class="text-gray-500 mt-1">
            Atualize as informações e mantenha seu cardápio organizado.
        </p>
    </div>

    {{-- Erros de validação --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4">
            <p class="font-semibold mb-2">
                Verifique as informações preenchidas:
            </p>

            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulário --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden max-w-4xl">

        <div class="p-6 border-b border-gray-100 bg-[#FFFCFA]">
            <div class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                    🗂️
                </div>

                <div>
                    <h3 class="text-lg font-bold text-gray-900">
                        Informações da categoria
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Altere os dados da categoria selecionada.
                    </p>
                </div>

            </div>
        </div>

        <form
            method="POST"
            action="{{ route('admin.categorias.update', $categoria) }}"
        >
            @csrf
            @method('PUT')

            <div class="p-6 space-y-6">

                {{-- Nome --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nome da categoria *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $categoria->name) }}"
                        placeholder="Ex.: Hambúrgueres"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#600707] transition"
                        required
                    >

                    @error('name')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Descrição --}}
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                        Descrição
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Descreva os produtos que fazem parte desta categoria..."
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#600707] transition resize-y"
                    >{{ old('description', $categoria->description) }}</textarea>

                    @error('description')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Botões --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 p-6 border-t border-gray-100 bg-[#FFFCFA]">

                <a
                    href="{{ route('admin.categorias.index') }}"
                    class="text-center px-6 py-3 rounded-xl border border-gray-200 text-gray-600 font-semibold hover:bg-gray-100 transition"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-[#600707] hover:bg-[#850D0D] text-white font-semibold shadow-sm transition cursor-pointer"
                >
                    Salvar alterações
                </button>

            </div>

        </form>
    </div>

</div>

@endsection
