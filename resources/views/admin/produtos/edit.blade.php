
@extends('layouts.admin')

@section('admin-content')

<div class="space-y-6">

    {{-- Cabeçalho --}}
    <div>
        <a href="{{ route('admin.produtos.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[#600707] hover:text-[#A00000] mb-4">
            ← Voltar para produtos
        </a>

        <span class="block text-sm font-semibold text-red-800 uppercase tracking-wider">
            Gerenciamento
        </span>

        <h2 class="text-3xl font-bold text-gray-900 mt-1">
            Editar produto
        </h2>

        <p class="text-gray-500 mt-1">
            Atualize as informações e mantenha seu cardápio organizado.
        </p>
    </div>

    {{-- Erros de validação --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4">
            <p class="font-semibold mb-2">Verifique as informações preenchidas:</p>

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
            <h3 class="text-lg font-bold text-gray-900">
                Informações do produto
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Altere os campos que deseja atualizar.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('admin.produtos.update', $produto) }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="p-6 space-y-6">

                {{-- Nome --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nome do produto *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $produto->name) }}"
                        placeholder="Ex.: Hambúrguer Artesanal"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#600707] transition"
                        required
                    >

                    @error('name')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Categoria e preço --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Categoria *
                        </label>

                        <select
                            id="category_id"
                            name="category_id"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#600707] transition"
                            required
                        >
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
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">
                            Preço (R$) *
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-medium">
                                R$
                            </span>

                            <input
                                type="number"
                                id="price"
                                name="price"
                                value="{{ old('price', $produto->price) }}"
                                step="0.01"
                                min="0.01"
                                class="w-full border border-gray-200 rounded-xl pl-12 pr-4 py-3 text-gray-800 focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#600707] transition"
                                required
                            >
                        </div>

                        @error('price')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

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
                        placeholder="Descreva os ingredientes, características e detalhes do produto..."
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-200 focus:border-[#600707] transition resize-y"
                    >{{ old('description', $produto->description) }}</textarea>

                    @error('description')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Foto atual --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Foto do produto
                    </label>

                    <div class="border border-gray-200 rounded-2xl p-5 bg-[#FFFCFA]">

                        @if($produto->image)

                            <div class="flex flex-col sm:flex-row items-center gap-5">

                                <img
                                    src="{{ asset('storage/' . $produto->image) }}"
                                    alt="{{ $produto->name }}"
                                    class="w-28 h-28 object-cover rounded-2xl border border-gray-200 shadow-sm"
                                >

                                <div class="text-center sm:text-left">
                                    <p class="font-semibold text-gray-800">
                                        Foto atual
                                    </p>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Esta é a imagem exibida no cadastro do produto.
                                    </p>

                                    <span class="inline-block mt-3 px-3 py-1 bg-green-50 text-green-700 text-xs font-semibold rounded-full">
                                        Imagem cadastrada
                                    </span>
                                </div>

                            </div>

                        @else

                            <div class="flex items-center gap-4">
                                <div class="w-20 h-20 rounded-xl bg-red-50 flex items-center justify-center text-3xl">
                                    🍽️
                                </div>

                                <div>
                                    <p class="font-semibold text-gray-800">
                                        Sem foto cadastrada
                                    </p>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Você pode adicionar uma imagem agora.
                                    </p>
                                </div>
                            </div>

                        @endif

                        <div class="mt-5 pt-5 border-t border-gray-200">

                            <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                                Escolher nova foto
                            </label>

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                                class="hidden"
                            >

                            <label
                                for="image"
                                class="inline-flex items-center justify-center px-4 py-2 bg-[#600707] hover:bg-[#850D0D] text-white text-sm font-semibold rounded-lg cursor-pointer transition"
                            >
                                Selecionar imagem
                            </label>

                            <p id="nome-arquivo" class="text-xs text-gray-500 mt-2">
                                Nenhuma nova imagem selecionada.
                            </p>

                            <p class="text-gray-500 text-xs mt-2">
                                Opcional. Selecione uma nova foto para substituir a atual. JPG, PNG ou WEBP, até 2 MB.
                            </p>

                        </div>

                    </div>

                    @error('image')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Botões --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 p-6 border-t border-gray-100 bg-[#FFFCFA]">

                <a
                    href="{{ route('admin.produtos.index') }}"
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

<script>
    document.getElementById('image')?.addEventListener('change', function () {
        const nomeArquivo = document.getElementById('nome-arquivo');

        nomeArquivo.textContent = this.files.length
            ? this.files[0].name
            : 'Nenhuma nova imagem selecionada.';
    });
</script>

@endsection
