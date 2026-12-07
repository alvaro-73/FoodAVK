@extends('layouts.admin')

@section('admin-content')

    {{-- Cabeçalho --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Relatórios de Vendas
            </h2>

            <p class="text-gray-600 mt-1">
                Acompanhe o desempenho das vendas em determinado período.
            </p>
        </div>

        <a href="{{ route('admin.relatorios.pdf', request()->only('data_inicial', 'data_final')) }}"
            class="inline-flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg transition">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-5 h-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 16V4m0 12-4-4m4 4 4-4M4 20h16" />
            </svg>

            Exportar PDF
        </a>
    </div>

    {{-- Filtro de período --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Filtrar período
        </h3>

        <form action="{{ route('admin.relatorios.show') }}"
            method="GET"
            class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label for="data_inicial"
                    class="block text-sm font-medium text-gray-700 mb-2">
                    Data inicial
                </label>

                <input
                    type="date"
                    name="data_inicial"
                    id="data_inicial"
                    value="{{ request('data_inicial', $dataInicial->format('Y-m-d')) }}"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>

            <div>
                <label for="data_final"
                    class="block text-sm font-medium text-gray-700 mb-2">
                    Data final
                </label>

                <input
                    type="date"
                    name="data_final"
                    id="data_final"
                    value="{{ request('data_final', $dataFinal->format('Y-m-d')) }}"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>

            <div class="flex items-end">
                <button type="submit"
                    class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-3 rounded-lg w-full transition">
                    Consultar
                </button>
            </div>

        </form>

        @if($errors->any())
            <div class="mt-4 bg-red-50 border border-red-200 text-red-700 rounded-lg p-4">
                @foreach($errors->all() as $erro)
                    <p>{{ $erro }}</p>
                @endforeach
            </div>
        @endif

    </div>

    {{-- Indicadores --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Faturamento</p>

            <h3 class="text-2xl font-bold text-green-600 mt-2">
                R$ {{ number_format($faturamento, 2, ',', '.') }}
            </h3>

            <p class="text-xs text-gray-400 mt-2">
                Somente pedidos concluídos
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Total de pedidos concluídos</p>

            <h3 class="text-2xl font-bold text-gray-800 mt-2">
                {{ $totalPedidos }}
            </h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Ticket médio</p>

            <h3 class="text-2xl font-bold text-gray-800 mt-2">
                R$ {{ number_format($ticketMedio, 2, ',', '.') }}
            </h3>
        </div>

    </div>

    {{-- Produtos mais vendidos --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-2">
            Produtos mais vendidos
        </h3>

        <p class="text-sm text-gray-500 mb-5">
            Ranking baseado nos pedidos concluídos dentro do período.
        </p>

        @if($produtosMaisVendidos->isNotEmpty())

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="py-3 pr-4">Posição</th>
                            <th class="py-3 pr-4">Produto</th>
                            <th class="py-3 pr-4">Quantidade vendida</th>
                            <th class="py-3">Faturamento</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @foreach($produtosMaisVendidos as $produto)
                            <tr>
                                <td class="py-4 pr-4 text-gray-500">
                                    {{ $loop->iteration }}º
                                </td>

                                <td class="py-4 pr-4 font-medium text-gray-800">
                                    {{ $produto->product_name }}
                                </td>

                                <td class="py-4 pr-4 text-gray-600">
                                    {{ number_format($produto->quantidade_vendida, 0, ',', '.') }}
                                </td>

                                <td class="py-4 font-semibold text-green-600">
                                    R$ {{ number_format($produto->faturamento, 2, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else
            <p class="text-gray-500 py-3">
                Nenhum produto vendido em pedidos concluídos neste período.
            </p>
        @endif

    </div>

    {{-- Pedidos por situação --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-5">
            Pedidos por situação
        </h3>

        @php
            $statusLabels = [
                'pending' => 'Pendente',
                'preparing' => 'Em preparação',
                'ready' => 'Pronto',
                'completed' => 'Concluído',
                'cancelled' => 'Cancelado',
            ];
        @endphp

        @if($pedidosPorStatus->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach($pedidosPorStatus as $pedidoStatus)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <p class="text-sm text-gray-500">
                            {{ $statusLabels[$pedidoStatus->status] ?? ucfirst($pedidoStatus->status) }}
                        </p>

                        <p class="text-2xl font-bold text-gray-800 mt-2">
                            {{ $pedidoStatus->quantidade }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">
                Nenhum pedido registrado neste período.
            </p>
        @endif

    </div>

    {{-- Movimentações de estoque --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-2">
            Movimentações de estoque
        </h3>

        <p class="text-sm text-gray-500 mb-5">
            Quantidade de registros feitos dentro do período consultado.
        </p>

        @php
            $tiposMovimentacao = [
                'entry' => 'Entradas',
                'exit' => 'Saídas',
                'adjustment' => 'Ajustes',
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach($tiposMovimentacao as $tipo => $nome)
                @php
                    $movimentacao = $movimentacoesPorTipo->firstWhere('type', $tipo);
                @endphp

                <div class="border border-gray-200 rounded-lg p-4">
                    <p class="text-sm text-gray-500">
                        {{ $nome }}
                    </p>

                    <p class="text-2xl font-bold text-gray-800 mt-2">
                        {{ $movimentacao->quantidade ?? 0 }}
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Movimentações registradas
                    </p>
                </div>
            @endforeach
        </div>

        <p class="text-xs text-gray-500 mt-4">
            Ajustes representam a definição de um novo saldo, não uma entrada ou saída comum.
        </p>

    </div>

    {{-- Histórico de movimentações --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-5">
            Histórico de movimentações
        </h3>

        @if($ultimasMovimentacoes->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="py-3 pr-4">Ingrediente</th>
                            <th class="py-3 pr-4">Tipo</th>
                            <th class="py-3 pr-4">Quantidade registrada</th>
                            <th class="py-3 pr-4">Descrição</th>
                            <th class="py-3">Data</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @foreach($ultimasMovimentacoes as $movimentacao)
                            <tr>
                                <td class="py-4 pr-4 font-medium text-gray-800">
                                    {{ $movimentacao->ingredient?->name ?? 'Ingrediente removido' }}
                                </td>

                                <td class="py-4 pr-4">
                                    @if($movimentacao->type === 'entry')
                                        <span class="text-green-600 font-medium">Entrada</span>
                                    @elseif($movimentacao->type === 'exit')
                                        <span class="text-red-600 font-medium">Saída</span>
                                    @else
                                        <span class="text-blue-600 font-medium">Ajuste</span>
                                    @endif
                                </td>

                                <td class="py-4 pr-4 text-gray-700">
                                    {{ number_format($movimentacao->quantity, 3, ',', '.') }}
                                    {{ $movimentacao->ingredient?->unit ?? '' }}
                                </td>

                                <td class="py-4 pr-4 text-gray-600">
                                    {{ $movimentacao->description ?: 'Sem descrição' }}
                                </td>

                                <td class="py-4 text-gray-500 whitespace-nowrap">
                                    {{ $movimentacao->created_at->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">
                Nenhuma movimentação registrada neste período.
            </p>
        @endif

    </div>

    {{-- Voltar --}}
    <div>
        <a href="{{ route('admin.relatorios.index') }}"
            class="inline-block border border-gray-300 hover:bg-gray-100 text-gray-700 px-5 py-3 rounded-lg transition">
            Voltar aos relatórios
        </a>
    </div>

@endsection
