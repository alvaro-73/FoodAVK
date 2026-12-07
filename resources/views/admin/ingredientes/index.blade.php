@extends('layouts.admin')

@section('admin-content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Ingredientes</h2>
            <p class="text-gray-600 mt-1">Gerencie os ingredientes e acompanhe o estoque.</p>
        </div>

        <a href="{{ route('admin.ingredientes.create') }}"
           class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-center cursor-pointer transition">
            + Novo ingrediente
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-5">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-5">
            <p class="font-semibold mb-1">Não foi possível registrar a movimentação:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Total de ingredientes</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalIngredientes }}</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Sem estoque</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ $semEstoque }}</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Estoque baixo</p>
            <p class="text-2xl font-bold text-orange-600 mt-1">{{ $estoqueBaixo }}</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Ingredientes ativos</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $ativos }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        @if ($ingredientes->isEmpty())
            <div class="p-10 text-center">
                <h3 class="text-lg font-semibold text-gray-700">Nenhum ingrediente cadastrado</h3>
                <p class="text-gray-500 mt-2">Comece cadastrando seu primeiro ingrediente.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-5 py-4 text-sm font-semibold text-gray-600">Foto</th>
                            <th class="px-5 py-4 text-sm font-semibold text-gray-600">Ingrediente</th>
                            <th class="px-5 py-4 text-sm font-semibold text-gray-600">Estoque atual</th>
                            <th class="px-5 py-4 text-sm font-semibold text-gray-600">Estoque mínimo</th>
                            <th class="px-5 py-4 text-sm font-semibold text-gray-600">Custo de compra</th>
                            <th class="px-5 py-4 text-sm font-semibold text-gray-600">Situação</th>
                            <th class="px-5 py-4 text-sm font-semibold text-gray-600">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @foreach ($ingredientes as $ingrediente)
                            @php
                                $baixo = (float) $ingrediente->current_stock > 0
                                    && $ingrediente->current_stock <= $ingrediente->minimum_stock;

                                $zerado = (float) $ingrediente->current_stock <= 0;

                                $tipoCusto = $ingrediente->cost_type ?? 'kg';
                                $unidadeCusto = $unidadesCusto[$tipoCusto] ?? $tipoCusto;
                            @endphp

                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4">
                                    @if ($ingrediente->image)
                                        <img src="{{ asset('storage/' . $ingrediente->image) }}"
                                            alt="{{ $ingrediente->name }}"
                                            class="w-11 h-11 object-cover rounded-lg">
                                    @else
                                        <div class="w-11 h-11 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <span class="text-xs text-gray-400">Sem foto</span>
                                        </div>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <button type="button"
                                        onclick="document.getElementById('historico-{{ $ingrediente->id }}').classList.toggle('hidden')"
                                        class="font-semibold text-gray-800 hover:text-orange-600 cursor-pointer text-left">
                                        {{ $ingrediente->name }}
                                        <span class="text-orange-600 text-xs ml-1">▼ Histórico</span>
                                    </button>
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ number_format((float) $ingrediente->current_stock, 3, ',', '.') }}
                                    {{ $ingrediente->unit }}
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ number_format((float) $ingrediente->minimum_stock, 3, ',', '.') }}
                                    {{ $ingrediente->unit }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-semibold text-gray-800">
                                        R$ {{ number_format((float) $ingrediente->cost_per_unit, 2, ',', '.') }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        / {{ $unidadeCusto }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    @if (!$ingrediente->active)
                                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            Inativo
                                        </span>
                                    @elseif ($zerado)
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            Sem estoque
                                        </span>
                                    @elseif ($baixo)
                                        <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            Estoque baixo
                                        </span>
                                    @else
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            Normal
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <form action="{{ route('admin.ingredientes.toggle-status', $ingrediente->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="{{ $ingrediente->active ? 'text-red-600 hover:text-red-800' : 'text-green-600 hover:text-green-800' }} font-medium cursor-pointer">
                                                {{ $ingrediente->active ? 'Desativar' : 'Ativar' }}
                                            </button>
                                        </form>

                                        <a href="{{ route('admin.ingredientes.edit', $ingrediente->id) }}"
                                           class="text-blue-600 hover:text-blue-800 font-medium cursor-pointer">
                                            Editar
                                        </a>

                                        <button type="button"
                                            onclick="document.getElementById('movimentacao-{{ $ingrediente->id }}').classList.toggle('hidden')"
                                            class="text-orange-600 hover:text-orange-800 font-medium cursor-pointer">
                                            Movimentar
                                        </button>

                                        <form action="{{ route('admin.ingredientes.destroy', $ingrediente->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Tem certeza que deseja excluir este ingrediente?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-medium cursor-pointer">
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="7" class="px-5 py-4 bg-gray-50">

                                    <div id="movimentacao-{{ $ingrediente->id }}" class="hidden mb-5">
                                        <div class="max-w-2xl">
                                            <h3 class="font-semibold text-gray-800 mb-3">
                                                Movimentar estoque: {{ $ingrediente->name }}
                                            </h3>

                                            <form action="{{ route('admin.ingredientes.movements.store', $ingrediente->id) }}"
                                                  method="POST"
                                                  class="bg-white border border-gray-200 rounded-lg p-4 space-y-4">
                                                @csrf

                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Tipo de movimentação
                                                    </label>

                                                    <select name="type" required
                                                        class="w-full border border-gray-300 rounded-lg px-3 py-2">
                                                        <option value="entry">Entrada</option>
                                                        <option value="exit">Saída</option>
                                                        <option value="adjustment">Ajuste de estoque</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Quantidade
                                                    </label>

                                                    <input type="number"
                                                        name="quantity"
                                                        min="0"
                                                        step="0.001"
                                                        required
                                                        class="w-full border border-gray-300 rounded-lg px-3 py-2">

                                                    <p class="text-xs text-gray-500 mt-1">
                                                        Unidade: {{ $ingrediente->unit }}.
                                                        Para ajuste, informe o estoque total correto, não a diferença.
                                                    </p>
                                                </div>

                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Descrição (opcional)
                                                    </label>

                                                    <textarea name="description"
                                                        rows="2"
                                                        maxlength="1000"
                                                        class="w-full border border-gray-300 rounded-lg px-3 py-2"
                                                        placeholder="Ex.: Compra de mercadorias ou correção de inventário"></textarea>
                                                </div>

                                                <div class="flex flex-wrap gap-3">
                                                    <button type="submit"
                                                        class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg cursor-pointer">
                                                        Registrar movimentação
                                                    </button>

                                                    <button type="button"
                                                        onclick="document.getElementById('movimentacao-{{ $ingrediente->id }}').classList.add('hidden')"
                                                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg cursor-pointer">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <div id="historico-{{ $ingrediente->id }}" class="hidden">
                                        <div class="border-t border-gray-200 pt-4">
                                            <h4 class="font-semibold text-gray-800 mb-3">
                                                Histórico de movimentações: {{ $ingrediente->name }}
                                            </h4>

                                            @if ($ingrediente->movements->isEmpty())
                                                <p class="text-sm text-gray-500">
                                                    Nenhuma movimentação registrada.
                                                </p>
                                            @else
                                                <div class="overflow-x-auto">
                                                    <table class="w-full max-w-3xl text-sm text-left">
                                                        <thead>
                                                            <tr class="text-gray-500 border-b">
                                                                <th class="py-2 pr-4">Data</th>
                                                                <th class="py-2 pr-4">Tipo</th>
                                                                <th class="py-2 pr-4">Quantidade</th>
                                                                <th class="py-2">Descrição</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            @foreach ($ingrediente->movements as $movimentacao)
                                                                <tr class="border-b border-gray-100">
                                                                    <td class="py-2 pr-4 text-gray-600">
                                                                        {{ $movimentacao->created_at->format('d/m/Y H:i') }}
                                                                    </td>

                                                                    <td class="py-2 pr-4">
                                                                        @if ($movimentacao->type === 'entry')
                                                                            <span class="text-green-700 font-medium">Entrada</span>
                                                                        @elseif ($movimentacao->type === 'exit')
                                                                            <span class="text-red-700 font-medium">Saída</span>
                                                                        @else
                                                                            <span class="text-blue-700 font-medium">Ajuste</span>
                                                                        @endif
                                                                    </td>

                                                                    <td class="py-2 pr-4 text-gray-700">
                                                                        {{ number_format((float) $movimentacao->quantity, 3, ',', '.') }}
                                                                        {{ $ingrediente->unit }}
                                                                    </td>

                                                                    <td class="py-2 text-gray-600">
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
