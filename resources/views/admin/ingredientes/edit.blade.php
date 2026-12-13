
@extends('layouts.admin')

@section('admin-content')

<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-red-800 mb-1">
                ESTOQUE / INGREDIENTES
            </p>

            <h2 class="text-2xl font-bold text-gray-900">
                Editar ingrediente
            </h2>

            <p class="text-gray-500 mt-1">
                Atualize os dados e as informações de estoque deste ingrediente.
            </p>
        </div>

        <a href="{{ route('admin.ingredientes.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 font-semibold hover:bg-gray-50 transition">
            ← Voltar
        </a>
    </div>
</div>

<div class="max-w-4xl">

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
            <div class="flex items-center gap-2 mb-2 text-red-800 font-semibold">
                <span>⚠</span>
                <span>Não foi possível atualizar o ingrediente</span>
            </div>

            <ul class="list-disc pl-5 text-sm text-red-700 space-y-1">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.ingredientes.update', $ingrediente->id) }}"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- IDENTIFICAÇÃO --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">
                    Identificação do ingrediente
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Informações básicas e imagem do produto.
                </p>
            </div>

            <div class="p-6 space-y-5">

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nome do ingrediente <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $ingrediente->name) }}"
                        required
                        placeholder="Ex.: Farinha de trigo"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-800 outline-none transition focus:border-red-800 focus:ring-2 focus:ring-red-100"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Foto do ingrediente
                    </label>

                    <div class="flex flex-col sm:flex-row gap-5 items-start">

                        <div class="shrink-0">
                            @if ($ingrediente->image)
                                <img
                                    src="{{ asset('storage/' . $ingrediente->image) }}"
                                    alt="{{ $ingrediente->name }}"
                                    class="w-32 h-32 object-cover rounded-2xl border border-gray-200 shadow-sm"
                                >
                            @else
                                <div class="w-32 h-32 rounded-2xl bg-gray-100 border border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400">
                                    <span class="text-3xl">📦</span>
                                    <span class="text-xs mt-2">Sem foto</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 w-full">
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                                Escolher nova foto
                            </label>

                            <input
                                type="file"
                                name="image"
                                id="image"
                                accept="image/jpeg,image/png,image/webp"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 p-3 text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-red-50 file:px-4 file:py-2 file:font-semibold file:text-red-800 hover:file:bg-red-100"
                            >

                            <p class="text-xs text-gray-500 mt-2">
                                JPG, PNG ou WEBP. Tamanho máximo de 2 MB.
                            </p>

                            <p class="text-xs text-green-700 mt-2">
                                Se não selecionar outra imagem, a foto atual será mantida.
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- UNIDADE E CUSTO --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">
                    Unidade e custo
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Defina como o ingrediente é medido e comprado.
                </p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label for="unit" class="block text-sm font-semibold text-gray-700 mb-2">
                        Unidade de medida <span class="text-red-600">*</span>
                    </label>

                    <select
                        name="unit"
                        id="unit"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-800 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"
                    >
                        <option value="kg" {{ old('unit', $ingrediente->unit) == 'kg' ? 'selected' : '' }}>
                            Quilograma (kg)
                        </option>

                        <option value="g" {{ old('unit', $ingrediente->unit) == 'g' ? 'selected' : '' }}>
                            Grama (g)
                        </option>

                        <option value="L" {{ old('unit', $ingrediente->unit) == 'L' ? 'selected' : '' }}>
                            Litro (L)
                        </option>

                        <option value="ml" {{ old('unit', $ingrediente->unit) == 'ml' ? 'selected' : '' }}>
                            Mililitro (ml)
                        </option>

                        <option value="un" {{ old('unit', $ingrediente->unit) == 'un' ? 'selected' : '' }}>
                            Unidade (un)
                        </option>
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
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-800 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"
                    >
                        <option value="kg" {{ old('cost_type', $ingrediente->cost_type) == 'kg' ? 'selected' : '' }}>
                            Por quilograma (kg)
                        </option>

                        <option value="L" {{ old('cost_type', $ingrediente->cost_type) == 'L' ? 'selected' : '' }}>
                            Por litro (L)
                        </option>

                        <option value="un" {{ old('cost_type', $ingrediente->cost_type) == 'un' ? 'selected' : '' }}>
                            Por unidade (un)
                        </option>
                    </select>
                </div>

                <div class="md:col-span-2 rounded-xl bg-amber-50 border border-amber-100 p-4">
                    <p class="text-sm text-amber-800">
                        <strong>Importante:</strong> escolha o tipo de custo correspondente à unidade usada na compra. Isso ajuda a manter o cálculo dos custos correto.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <label for="cost_per_unit" class="block text-sm font-semibold text-gray-700 mb-2">
                        Custo de compra (R$) <span class="text-red-600">*</span>
                    </label>

                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-semibold">
                            R$
                        </span>

                        <input
                            type="number"
                            name="cost_per_unit"
                            id="cost_per_unit"
                            value="{{ old('cost_per_unit', $ingrediente->cost_per_unit) }}"
                            step="0.01"
                            min="0"
                            required
                            placeholder="0,00"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-12 pr-4 py-3 text-gray-800 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"
                        >
                    </div>

                    <p class="text-xs text-gray-500 mt-2">
                        Informe o preço correspondente ao tipo de custo selecionado.
                    </p>
                </div>

            </div>
        </div>

        {{-- ESTOQUE --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">
                    Controle de estoque
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Atualize as quantidades e o limite mínimo.
                </p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label for="current_stock" class="block text-sm font-semibold text-gray-700 mb-2">
                        Quantidade em estoque <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        name="current_stock"
                        id="current_stock"
                        value="{{ old('current_stock', $ingrediente->current_stock) }}"
                        step="0.001"
                        min="0"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-800 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"
                    >

                    <p class="text-xs text-gray-500 mt-2">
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
                        value="{{ old('minimum_stock', $ingrediente->minimum_stock) }}"
                        step="0.001"
                        min="0"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-800 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"
                    >

                    <p class="text-xs text-gray-500 mt-2">
                        Limite para identificar quando o estoque está baixo.
                    </p>
                </div>

            </div>
        </div>

        {{-- AÇÕES --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pb-6">

            <a
                href="{{ route('admin.ingredientes.index') }}"
                class="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-700 font-semibold hover:bg-gray-50 transition"
            >
                Cancelar
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#600707] hover:bg-[#7b1010] text-white font-semibold shadow-sm transition"
            >
                <span>✓</span>
                Atualizar ingrediente
            </button>

        </div>

    </form>
</div>

@endsection
