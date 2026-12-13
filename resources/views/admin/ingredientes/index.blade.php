
@extends('layouts.admin')

@section('admin-content')
    @php
        $totalIngredientes = $ingredientes->count();

        $semEstoque = $ingredientes->filter(function ($ingrediente) {
            return $ingrediente->active && (float) $ingrediente->current_stock <= 0;
        })->count();

        $estoqueBaixo = $ingredientes->filter(function ($ingrediente) {
            return $ingrediente->active
                && (float) $ingrediente->current_stock > 0
                && $ingrediente->current_stock <= $ingrediente->minimum_stock;
        })->count();

        $ativos = $ingredientes->where('active', true)->count();

        $unidadesCusto = [
            'kg' => 'kg',
            'L' => 'L',
            'un' => 'un',
        ];
    @endphp

    {{-- Cabeçalho --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#A00000]">
                Controle de estoque
            </span>

            <h2 class="text-3xl font-bold text-gray-800 mt-1">
                Ingredientes
            </h2>

            <p class="text-gray-500 mt-2">
                Gerencie os ingredientes, acompanhe o estoque e registre movimentações.
            </p>
        </div>

        <a href="{{ route('admin.ingredientes.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#800000] hover:bg-[#600707] text-white px-5 py-3 rounded-xl font-bold shadow-sm transition">
            <span class="text-xl">+</span>
            Novo ingrediente
        </a>
    </div>

    {{-- Mensagens --}}
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl mb-5">
            <div class="flex items-center gap-2">
                <span class="font-bold">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl mb-5">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl mb-5">
            <p class="font-bold mb-2">Não foi possível registrar a movimentação:</p>

            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Indicadores --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-7">

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Total de ingredientes</p>
                <span class="w-10 h-10 rounded-xl bg-[#800000]/10 flex items-center justify-center text-xl">🥬</span>
            </div>
            <p class="text-3xl font-bold text-gray-800 mt-3">{{ $totalIngredientes }}</p>
            <p class="text-xs text-gray-400 mt-1">Ingredientes cadastrados</p>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Sem estoque</p>
                <span class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-xl">⚠️</span>
            </div>
            <p class="text-3xl font-bold text-red-600 mt-3">{{ $semEstoque }}</p>
            <p class="text-xs text-gray-400 mt-1">Precisam de reposição</p>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Estoque baixo</p>
                <span class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-xl">📦</span>
            </div>
            <p class="text-3xl font-bold text-amber-600 mt-3">{{ $estoqueBaixo }}</p>
            <p class="text-xs text-gray-400 mt-1">Abaixo do mínimo recomendado</p>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Ingredientes ativos</p>
                <span class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-xl">✓</span>
            </div>
            <p class="text-3xl font-bold text-green-600 mt-3">{{ $ativos }}</p>
            <p class="text-xs text-gray-400 mt-1">Disponíveis no sistema</p>
        </div>

    </div>

    {{-- Tabela de ingredientes --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-5 md:px-6 py-5 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-800">Lista de ingredientes</h3>
            <p class="text-sm text-gray-500 mt-1">
                Consulte os níveis de estoque e gerencie cada ingrediente.
            </p>
        </div>

        @if ($ingredientes->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 rounded-2xl bg-[#800000]/10 flex items-center justify-center mx-auto mb-4 text-3xl">
                    🥗
                </div>

                <h3 class="text-lg font-bold text-gray-800">
                    Nenhum ingrediente cadastrado
                </h3>

                <p class="text-gray-500 mt-2 mb-5">
                    Comece cadastrando seu primeiro ingrediente para controlar o estoque.
                </p>

                <a href="{{ route('admin.ingredientes.create') }}"
                   class="inline-flex items-center justify-center bg-[#800000] hover:bg-[#600707] text-white px-5 py-3 rounded-xl font-semibold transition">
                    + Cadastrar ingrediente
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[1050px]">

                    <thead class="bg-[#FAF7F4] border-b border-gray-100">
                        <tr>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-500">Foto</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-500">Ingrediente</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-500">Estoque atual</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-500">Estoque mínimo</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-500">Custo de compra</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-500">Situação</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wide text-gray-500">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach ($ingredientes as $ingrediente)
                            @php
                                $baixo = (float) $ingrediente->current_stock > 0
                                    && $ingrediente->current_stock <= $ingrediente->minimum_stock;

                                $zerado = (float) $ingrediente->current_stock <= 0;

                                $tipoCusto = $ingrediente->cost_type ?? 'kg';
                                $unidadeCusto = $unidadesCusto[$tipoCusto] ?? $tipoCusto;
                            @endphp

                            {{-- Linha principal --}}
                            <tr class="hover:bg-[#FFFCFA] transition">

                                <td class="px-5 py-4">
                                    @if ($ingrediente->image)
                                        <img
                                            src="{{ asset('storage/' . $ingrediente->image) }}"
                                            alt="{{ $ingrediente->name }}"
                                            class="w-12 h-12 object-cover rounded-xl border border-gray-100"
                                        >
                                    @else
                                        <div class="w-12 h-12 bg-[#FAF7F4] rounded-xl flex items-center justify-center">
                                            <span class="text-xl">🥕</span>
                                        </div>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <button
                                        type="button"
                                        onclick="document.getElementById('historico-{{ $ingrediente->id }}').classList.toggle('hidden')"
                                        class="font-bold text-gray-800 hover:text-[#800000] cursor-pointer text-left transition"
                                    >
                                        {{ $ingrediente->name }}

                                        <span class="block text-xs font-medium text-[#800000] mt-1">
                                            ▼ Ver histórico
                                        </span>
                                    </button>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-bold text-gray-800">
                                        {{ number_format((float) $ingrediente->current_stock, 3, ',', '.') }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ $ingrediente->unit }}</span>
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ number_format((float) $ingrediente->minimum_stock, 3, ',', '.') }}
                                    <span class="text-xs text-gray-400">{{ $ingrediente->unit }}</span>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-bold text-gray-800">
                                        R$ {{ number_format((float) $ingrediente->cost_per_unit, 2, ',', '.') }}
                                    </span>
                                    <span class="block text-xs text-gray-400">
                                        por {{ $unidadeCusto }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    @if (!$ingrediente->active)
                                        <span class="inline-flex px-3 py-1.5 rounded-full bg-gray-100 text-gray-600 text-xs font-bold">
                                            Inativo
                                        </span>
                                    @elseif ($zerado)
                                        <span class="inline-flex px-3 py-1.5 rounded-full bg-red-50 text-red-700 text-xs font-bold">
                                            Sem estoque
                                        </span>
                                    @elseif ($baixo)
                                        <span class="inline-flex px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">
                                            Estoque baixo
                                        </span>
                                    @else
                                        <span class="inline-flex px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-bold">
                                            Normal
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2">

                                        <form action="{{ route('admin.ingredientes.toggle-status', $ingrediente->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="{{ $ingrediente->active ? 'text-red-600 hover:text-red-800' : 'text-green-600 hover:text-green-800' }} text-sm font-semibold cursor-pointer transition"
                                            >
                                                {{ $ingrediente->active ? 'Desativar' : 'Ativar' }}
                                            </button>
                                        </form>

                                        <a href="{{ route('admin.ingredientes.edit', $ingrediente->id) }}"
                                           class="text-[#800000] hover:text-[#B51219] text-sm font-semibold transition">
                                            Editar
                                        </a>

                                        <button
                                            type="button"
                                            onclick="document.getElementById('movimentacao-{{ $ingrediente->id }}').classList.toggle('hidden')"
                                            class="text-amber-700 hover:text-amber-900 text-sm font-semibold cursor-pointer transition"
                                        >
                                            Movimentar
                                        </button>

                                        <form action="{{ route('admin.ingredientes.destroy', $ingrediente->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Tem certeza que deseja excluir este ingrediente?')">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="text-red-600 hover:text-red-800 text-sm font-semibold cursor-pointer transition"
                                            >
                                                Excluir
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                            {{-- Área de movimentação e histórico --}}
                            <tr>
                                <td colspan="7" class="px-5 md:px-6 py-4 bg-[#FAF7F4]/70">

                                    {{-- Formulário de movimentação --}}
                                    <div id="movimentacao-{{ $ingrediente->id }}" class="hidden mb-5">
                                        <div class="max-w-2xl">

                                            <div class="mb-3">
                                                <h3 class="font-bold text-gray-800">
                                                    Movimentar estoque
                                                </h3>
                                                <p class="text-sm text-gray-500">
                                                    Ingrediente: {{ $ingrediente->name }}
                                                </p>
                                            </div>

                                            <form
                                                action="{{ route('admin.ingredientes.movements.store', $ingrediente->id) }}"
                                                method="POST"
                                                class="bg-white border border-gray-200 rounded-2xl p-5 space-y-4"
                                            >
                                                @csrf

                                                <div>
                                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                        Tipo de movimentação
                                                    </label>

                                                    <select
                                                        name="type"
                                                        required
                                                        class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000]"
                                                    >
                                                        <option value="entry">Entrada</option>
                                                        <option value="exit">Saída</option>
                                                        <option value="adjustment">Ajuste de estoque</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                        Quantidade
                                                    </label>

                                                    <input
                                                        type="number"
                                                        name="quantity"
                                                        min="0"
                                                        step="0.001"
                                                        required
                                                        class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000]"
                                                    >

                                                    <p class="text-xs text-gray-500 mt-2">
                                                        Unidade: {{ $ingrediente->unit }}.
                                                        Para ajuste, informe o estoque total correto, não a diferença.
                                                    </p>
                                                </div>

                                                <div>
                                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                                        Descrição (opcional)
                                                    </label>

                                                    <textarea
                                                        name="description"
                                                        rows="3"
                                                        maxlength="1000"
                                                        placeholder="Ex.: Compra de mercadorias ou correção de inventário"
                                                        class="w-full border border-gray-200 rounded-xl px-4 py-3 bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] resize-y"
                                                    ></textarea>
                                                </div>

                                                <div class="flex flex-wrap gap-3">
                                                    <button
                                                        type="submit"
                                                        class="bg-[#800000] hover:bg-[#600707] text-white px-5 py-3 rounded-xl font-bold transition cursor-pointer"
                                                    >
                                                        Registrar movimentação
                                                    </button>

                                                    <button
                                                        type="button"
                                                        onclick="document.getElementById('movimentacao-{{ $ingrediente->id }}').classList.add('hidden')"
                                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-3 rounded-xl font-semibold transition cursor-pointer"
                                                    >
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    {{-- Histórico de movimentações --}}
                                    <div id="historico-{{ $ingrediente->id }}" class="hidden">
                                        <div class="border-t border-gray-200 pt-5">

                                            <h4 class="font-bold text-gray-800 mb-1">
                                                Histórico de movimentações
                                            </h4>

                                            <p class="text-sm text-gray-500 mb-4">
                                                Registro de entradas, saídas e ajustes de {{ $ingrediente->name }}.
                                            </p>

                                            @if ($ingrediente->movements->isEmpty())
                                                <div class="bg-white border border-gray-100 rounded-xl p-5 text-center">
                                                    <p class="text-sm text-gray-500">
                                                        Nenhuma movimentação registrada.
                                                    </p>
                                                </div>
                                            @else
                                                <div class="overflow-x-auto bg-white border border-gray-100 rounded-xl">
                                                    <table class="w-full max-w-4xl text-sm text-left">

                                                        <thead class="bg-gray-50">
                                                            <tr>
                                                                <th class="px-4 py-3 font-bold text-gray-500">Data</th>
                                                                <th class="px-4 py-3 font-bold text-gray-500">Tipo</th>
                                                                <th class="px-4 py-3 font-bold text-gray-500">Quantidade</th>
                                                                <th class="px-4 py-3 font-bold text-gray-500">Descrição</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody class="divide-y divide-gray-100">
                                                            @foreach ($ingrediente->movements as $movimentacao)
                                                                <tr>
                                                                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                                                                        {{ $movimentacao->created_at->format('d/m/Y H:i') }}
                                                                    </td>

                                                                    <td class="px-4 py-3">
                                                                        @if ($movimentacao->type === 'entry')
                                                                            <span class="font-bold text-green-700">Entrada</span>
                                                                        @elseif ($movimentacao->type === 'exit')
                                                                            <span class="font-bold text-red-700">Saída</span>
                                                                        @else
                                                                            <span class="font-bold text-blue-700">Ajuste</span>
                                                                        @endif
                                                                    </td>

                                                                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">
                                                                        {{ number_format((float) $movimentacao->quantity, 3, ',', '.') }}
                                                                        {{ $ingrediente->unit }}
                                                                    </td>

                                                                    <td class="px-4 py-3 text-gray-600">
                                                                        {{ $movimentacao->description ?: '—' }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>

                                                    </table>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
