
@extends('layouts.admin')

@section('admin-content')
    <div class="max-w-4xl mx-auto">

        {{-- Cabeçalho --}}
        <div class="mb-7">
            <a href="{{ route('admin.ingredientes.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#800000] hover:text-[#B51219] transition">
                <span>←</span>
                Voltar para ingredientes
            </a>

            <div class="mt-5">
                <span class="text-xs font-bold uppercase tracking-wider text-[#A00000]">
                    Controle de estoque
                </span>

                <h2 class="text-3xl font-bold text-gray-800 mt-1">
                    Novo ingrediente
                </h2>

                <p class="text-gray-500 mt-2">
                    Cadastre um ingrediente e informe seus dados de estoque e custo de compra.
                </p>
            </div>
        </div>

        {{-- Formulário --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

            <div class="bg-[#600707] px-6 py-5">
                <h3 class="text-lg font-bold text-white">
                    Informações do ingrediente
                </h3>

                <p class="text-sm text-red-100 mt-1">
                    Preencha os dados para adicionar um ingrediente ao estoque.
                </p>
            </div>

            <form method="POST"
                  action="{{ route('admin.ingredientes.store') }}"
                  enctype="multipart/form-data"
                  class="p-6 md:p-8">

                @csrf

                {{-- Erros --}}
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl mb-6">
                        <p class="font-bold mb-2">Verifique os seguintes campos:</p>

                        <ul class="list-disc pl-5 text-sm space-y-1">
                            @foreach ($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Identificação --}}
                <div class="mb-8">
                    <h4 class="text-base font-bold text-gray-800 mb-4">
                        Identificação
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nome do ingrediente <span class="text-red-600">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                placeholder="Ex.: Carne bovina"
                                required
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-[#FFFCFA] text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
                            >
                        </div>

                        <div class="md:col-span-2">
                            <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                                Foto do ingrediente
                            </label>

                            <input
                                type="file"
                                name="image"
                                id="image"
                                accept="image/jpeg,image/png,image/webp"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-[#FFFCFA] text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#800000]/10 file:px-4 file:py-2 file:font-semibold file:text-[#800000] hover:file:bg-[#800000]/20 transition"
                            >

                            <p class="text-xs text-gray-400 mt-2">
                                Formatos JPG, PNG ou WEBP. Tamanho máximo: 2 MB.
                            </p>
                        </div>

                    </div>
                </div>

                <div class="border-t border-gray-100 my-7"></div>

                {{-- Unidade e custo --}}
                <div class="mb-8">
                    <h4 class="text-base font-bold text-gray-800 mb-4">
                        Unidade e custo de compra
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label for="unit" class="block text-sm font-semibold text-gray-700 mb-2">
                                Unidade de medida do estoque <span class="text-red-600">*</span>
                            </label>

                            <select
                                name="unit"
                                id="unit"
                                required
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-[#FFFCFA] text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
                            >
                                <option value="">Selecione uma unidade</option>
                                <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Quilograma (kg)</option>
                                <option value="g" {{ old('unit') == 'g' ? 'selected' : '' }}>Grama (g)</option>
                                <option value="L" {{ old('unit') == 'L' ? 'selected' : '' }}>Litro (L)</option>
                                <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>Mililitro (ml)</option>
                                <option value="un" {{ old('unit') == 'un' ? 'selected' : '' }}>Unidade (un)</option>
                            </select>
                        </div>

                        <div>
                            <label for="cost_type" class="block text-sm font-semibold text-gray-700 mb-2">
                                Tipo de custo <span class="text-red-600">*</span>
                            </label>

                            <select
                                name="cost_type"
                                id="cost_type"
                                required
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-[#FFFCFA] text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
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
                        </div>

                        <div class="md:col-span-2 bg-[#FAF7F4] rounded-xl p-4">
                            <p class="text-sm text-gray-600">
                                <strong class="text-[#800000]">Dica:</strong>
                                escolha como o preço de compra é informado. Por exemplo:
                                R$ 23,00 por kg ou R$ 5,00 por litro.
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <label for="cost_per_unit" class="block text-sm font-semibold text-gray-700 mb-2">
                                Custo de compra (R$) <span class="text-red-600">*</span>
                            </label>

                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold">
                                    R$
                                </span>

                                <input
                                    type="number"
                                    name="cost_per_unit"
                                    id="cost_per_unit"
                                    value="{{ old('cost_per_unit', 0) }}"
                                    step="0.01"
                                    min="0"
                                    required
                                    placeholder="23.00"
                                    class="w-full border border-gray-200 rounded-xl pl-12 pr-4 py-3 bg-[#FFFCFA] text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
                                >
                            </div>

                            <p class="text-xs text-gray-400 mt-2">
                                Informe o preço correspondente ao tipo de custo selecionado.
                            </p>
                        </div>

                    </div>
                </div>

                <div class="border-t border-gray-100 my-7"></div>

                {{-- Estoque --}}
                <div class="mb-8">
                    <h4 class="text-base font-bold text-gray-800 mb-4">
                        Controle de estoque
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label for="current_stock" class="block text-sm font-semibold text-gray-700 mb-2">
                                Quantidade em estoque <span class="text-red-600">*</span>
                            </label>

                            <input
                                type="number"
                                name="current_stock"
                                id="current_stock"
                                value="{{ old('current_stock', 0) }}"
                                step="0.001"
                                min="0"
                                required
                                placeholder="Ex.: 10"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-[#FFFCFA] text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
                            >

                            <p class="text-xs text-gray-400 mt-2">
                                Quantidade disponível atualmente.
                            </p>
                        </div>

                        <div>
                            <label for="minimum_stock" class="block text-sm font-semibold text-gray-700 mb-2">
                                Estoque mínimo <span class="text-red-600">*</span>
                            </label>

                            <input
                                type="number"
                                name="minimum_stock"
                                id="minimum_stock"
                                value="{{ old('minimum_stock', 0) }}"
                                step="0.001"
                                min="0"
                                required
                                placeholder="Ex.: 2"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-[#FFFCFA] text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
                            >

                            <p class="text-xs text-gray-400 mt-2">
                                Limite utilizado para identificar estoque baixo.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Botões --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-gray-100 pt-6">

                    <a
                        href="{{ route('admin.ingredientes.index') }}"
                        class="px-6 py-3 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 text-center font-semibold transition"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="px-6 py-3 rounded-xl bg-[#800000] hover:bg-[#600707] text-white font-bold shadow-sm transition cursor-pointer"
                    >
                        Salvar ingrediente
                    </button>

                </div>

            </form>
        </div>

        <p class="text-xs text-gray-400 mt-4">
            <span class="text-red-600">*</span> Campos obrigatórios.
        </p>

    </div>
@endsection
