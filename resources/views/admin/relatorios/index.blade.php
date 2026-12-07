@extends('layouts.admin')

@section('admin-content')

    {{-- Cabeçalho --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Relatórios</h2>
            <p class="text-gray-600 mt-1">
                Acompanhe as vendas e os resultados do restaurante.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('admin.relatorios.show') }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg text-center transition">
                Relatório detalhado de vendas
            </a>

            <a href="{{ route('admin.relatorios.geral.pdf') }}"
            class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg text-center transition">
                Baixar PDF
            </a>

            <a href="{{ route('admin.relatorios.geral.csv') }}"
            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-lg text-center transition">
                Baixar CSV
            </a>
        </div>
    </div>

    {{-- Indicadores principais --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Faturamento total</p>
            <p class="text-2xl font-bold text-green-600 mt-2">
                R$ {{ number_format($faturamento, 2, ',', '.') }}
            </p>
            <p class="text-xs text-gray-400 mt-2">
                Apenas pedidos concluídos
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Pedidos concluídos</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">
                {{ $totalPedidos }}
            </p>
            <p class="text-xs text-gray-400 mt-2">
                Total de pedidos finalizados
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Ticket médio</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">
                R$ {{ number_format($ticketMedio, 2, ',', '.') }}
            </p>
            <p class="text-xs text-gray-400 mt-2">
                Média por pedido concluído
            </p>
        </div>

    </div>

    {{-- Pedidos por status --}}
    <div class="bg-white rounded-xl shadow p-6 mt-6">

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
                Nenhum pedido registrado.
            </p>

        @endif

    </div>

    {{-- Produtos mais vendidos --}}
    <div class="bg-white rounded-xl shadow p-6 mt-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-5">
            Produtos mais vendidos
        </h3>

        @if($produtosMaisVendidos->isNotEmpty())

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="py-3 pr-4">Produto</th>
                            <th class="py-3 pr-4">Quantidade vendida</th>
                            <th class="py-3">Faturamento</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @foreach($produtosMaisVendidos as $produto)

                            <tr>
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

            <p class="text-gray-500">
                Ainda não existem produtos vendidos em pedidos concluídos.
            </p>

        @endif

    </div>

    {{-- Ingredientes com estoque baixo --}}
    <div class="bg-white rounded-xl shadow p-6 mt-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
            <h3 class="text-lg font-semibold text-gray-800">
                Ingredientes com estoque baixo
            </h3>

            <a href="{{ route('admin.ingredientes.index') }}"
                class="text-orange-600 hover:text-orange-700 text-sm font-medium">
                Ver ingredientes
            </a>
        </div>

        @if($ingredientesEstoqueBaixo->isNotEmpty())

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="py-3 pr-4">Ingrediente</th>
                            <th class="py-3 pr-4">Estoque atual</th>
                            <th class="py-3">Estoque mínimo</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @foreach($ingredientesEstoqueBaixo as $ingrediente)

                            <tr>
                                <td class="py-4 pr-4 font-medium text-gray-800">
                                    {{ $ingrediente->name }}
                                </td>

                                <td class="py-4 pr-4 text-red-600 font-semibold">
                                    {{ number_format($ingrediente->current_stock, 3, ',', '.') }}
                                    {{ $ingrediente->unit }}
                                </td>

                                <td class="py-4 text-gray-600">
                                    {{ number_format($ingrediente->minimum_stock, 3, ',', '.') }}
                                    {{ $ingrediente->unit }}
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <p class="text-green-600">
                Todos os ingredientes estão acima do estoque mínimo.
            </p>

        @endif

    </div>

    {{-- Resumo das movimentações --}}
    <div class="bg-white rounded-xl shadow p-6 mt-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-5">
            Movimentações de estoque
        </h3>

        @php
            $tiposMovimentacao = [
                'entry' => [
                    'nome' => 'Entradas',
                    'cor' => 'text-green-600',
                ],
                'exit' => [
                    'nome' => 'Saídas',
                    'cor' => 'text-red-600',
                ],
                'adjustment' => [
                    'nome' => 'Ajustes',
                    'cor' => 'text-blue-600',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            @foreach($tiposMovimentacao as $tipo => $informacoes)

                @php
                    $movimentacao = $movimentacoesPorTipo->firstWhere('type', $tipo);
                @endphp

                <div class="border border-gray-200 rounded-lg p-4">
                    <p class="text-sm text-gray-500">
                        {{ $informacoes['nome'] }}
                    </p>

                    <p class="text-2xl font-bold {{ $informacoes['cor'] }} mt-2">
                        {{ $movimentacao->quantidade ?? 0 }}
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Movimentações registradas
                    </p>
                </div>

            @endforeach

        </div>

        <p class="text-xs text-gray-500 mt-4">
            Os ajustes representam a definição de um novo saldo de estoque,
            não uma entrada ou saída comum.
        </p>

    </div>

    {{-- Últimas movimentações --}}
    <div class="bg-white rounded-xl shadow p-6 mt-6">

        <h3 class="text-lg font-semibold text-gray-800 mb-5">
            Últimas movimentações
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
                Nenhuma movimentação de estoque registrada.
            </p>

        @endif

    </div>

@endsection
