
@extends('layouts.admin')

@section('admin-content')

{{-- CABEÇALHO --}}
<div class="mb-8">
    <div class="flex flex-col gap-5">
        <div>
            <p class="text-sm font-semibold text-red-800 mb-1">
                ANÁLISE / DESEMPENHO
            </p>

            <h2 class="text-2xl font-bold text-gray-900">
                Relatórios
            </h2>

            <p class="text-gray-500 mt-1">
                Acompanhe as vendas, o desempenho dos produtos e a situação do estoque.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row flex-wrap gap-3">
            <a href="{{ route('admin.relatorios.show') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#600707] px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#7b1010] transition">
                <span>📊</span>
                Relatório detalhado
            </a>

            <a href="{{ route('admin.relatorios.geral.pdf') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                <span>📄</span>
                Baixar PDF
            </a>

            <a href="{{ route('admin.relatorios.geral.csv') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                <span>📥</span>
                Baixar CSV
            </a>
        </div>
    </div>
</div>

{{-- INDICADORES --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-8">

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">
                    Faturamento total
                </p>

                <h3 class="text-2xl font-bold text-green-700 mt-2">
                    R$ {{ number_format($faturamento, 2, ',', '.') }}
                </h3>

                <p class="text-xs text-gray-400 mt-2">
                    Apenas pedidos concluídos
                </p>
            </div>

            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-2xl">
                💰
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">
                    Pedidos concluídos
                </p>

                <h3 class="text-2xl font-bold text-gray-900 mt-2">
                    {{ $totalPedidos }}
                </h3>

                <p class="text-xs text-gray-400 mt-2">
                    Total de pedidos finalizados
                </p>
            </div>

            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                🛍️
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">
                    Ticket médio
                </p>

                <h3 class="text-2xl font-bold text-gray-900 mt-2">
                    R$ {{ number_format($ticketMedio, 2, ',', '.') }}
                </h3>

                <p class="text-xs text-gray-400 mt-2">
                    Média por pedido concluído
                </p>
            </div>

            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-2xl">
                📈
            </div>
        </div>
    </div>

</div>

{{-- PEDIDOS POR STATUS --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">

    <div class="mb-5">
        <h3 class="text-lg font-bold text-gray-900">
            Pedidos por situação
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            Distribuição dos pedidos conforme o andamento.
        </p>
    </div>

    @php
        $statusLabels = [
            'pending' => 'Pendente',
            'preparing' => 'Em preparação',
            'ready' => 'Pronto',
            'completed' => 'Concluído',
            'cancelled' => 'Cancelado',
        ];

        $statusColors = [
            'pending' => 'bg-amber-50 text-amber-700',
            'preparing' => 'bg-blue-50 text-blue-700',
            'ready' => 'bg-purple-50 text-purple-700',
            'completed' => 'bg-green-50 text-green-700',
            'cancelled' => 'bg-red-50 text-red-700',
        ];
    @endphp

    @if($pedidosPorStatus->isNotEmpty())

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

            @foreach($pedidosPorStatus as $pedidoStatus)

                <div class="rounded-xl border border-gray-100 bg-[#FFFCFA] p-4">
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$pedidoStatus->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ $statusLabels[$pedidoStatus->status] ?? ucfirst($pedidoStatus->status) }}
                    </span>

                    <p class="text-3xl font-bold text-gray-900 mt-4">
                        {{ $pedidoStatus->quantidade }}
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Pedidos registrados
                    </p>
                </div>

            @endforeach

        </div>

    @else

        <div class="py-8 text-center">
            <p class="text-gray-500">
                Nenhum pedido registrado.
            </p>
        </div>

    @endif

</div>

{{-- PRODUTOS MAIS VENDIDOS --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">

    <div class="px-6 py-5 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-900">
            Produtos mais vendidos
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            Produtos com maior quantidade de vendas em pedidos concluídos.
        </p>
    </div>

    @if($produtosMaisVendidos->isNotEmpty())

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-[#FAF7F4]">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Produto
                        </th>

                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Quantidade vendida
                        </th>

                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Faturamento
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @foreach($produtosMaisVendidos as $produto)

                        <tr class="hover:bg-[#FFFCFA] transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $produto->product_name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ number_format($produto->quantidade_vendida, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 font-bold text-green-700">
                                R$ {{ number_format($produto->faturamento, 2, ',', '.') }}
                            </td>
                        </tr>

                    @endforeach

                </tbody>
            </table>
        </div>

    @else

        <div class="px-6 py-12 text-center">
            <div class="text-3xl mb-3">🍽️</div>

            <p class="font-semibold text-gray-800">
                Nenhuma venda registrada
            </p>

            <p class="text-sm text-gray-500 mt-1">
                Ainda não existem produtos vendidos em pedidos concluídos.
            </p>
        </div>

    @endif

</div>

{{-- INGREDIENTES COM ESTOQUE BAIXO --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">

    <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="text-lg font-bold text-gray-900">
                Ingredientes com estoque baixo
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Ingredientes que precisam de atenção ou reposição.
            </p>
        </div>

        <a href="{{ route('admin.ingredientes.index') }}"
           class="inline-flex items-center justify-center gap-2 text-sm font-semibold text-[#600707] hover:text-red-900 transition">
            Ver ingredientes →
        </a>
    </div>

    @if($ingredientesEstoqueBaixo->isNotEmpty())

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-[#FAF7F4]">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Ingrediente
                        </th>

                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Estoque atual
                        </th>

                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Estoque mínimo
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @foreach($ingredientesEstoqueBaixo as $ingrediente)

                        <tr class="hover:bg-[#FFFCFA] transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $ingrediente->name }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full bg-red-50 px-3 py-1 font-semibold text-red-700">
                                    {{ number_format($ingrediente->current_stock, 3, ',', '.') }}
                                    {{ $ingrediente->unit }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ number_format($ingrediente->minimum_stock, 3, ',', '.') }}
                                {{ $ingrediente->unit }}
                            </td>
                        </tr>

                    @endforeach

                </tbody>
            </table>
        </div>

    @else

        <div class="px-6 py-10 text-center">
            <div class="text-3xl mb-3">✅</div>

            <p class="font-semibold text-green-700">
                Estoque em dia!
            </p>

            <p class="text-sm text-gray-500 mt-1">
                Todos os ingredientes estão acima do estoque mínimo.
            </p>
        </div>

    @endif

</div>

{{-- MOVIMENTAÇÕES DE ESTOQUE --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">

    <div class="mb-5">
        <h3 class="text-lg font-bold text-gray-900">
            Movimentações de estoque
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            Resumo das entradas, saídas e ajustes registrados.
        </p>
    </div>

    @php
        $tiposMovimentacao = [
            'entry' => [
                'nome' => 'Entradas',
                'cor' => 'text-green-700',
                'fundo' => 'bg-green-50',
                'icone' => '📥',
            ],
            'exit' => [
                'nome' => 'Saídas',
                'cor' => 'text-red-700',
                'fundo' => 'bg-red-50',
                'icone' => '📤',
            ],
            'adjustment' => [
                'nome' => 'Ajustes',
                'cor' => 'text-blue-700',
                'fundo' => 'bg-blue-50',
                'icone' => '⚙️',
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        @foreach($tiposMovimentacao as $tipo => $informacoes)

            @php
                $movimentacao = $movimentacoesPorTipo->firstWhere('type', $tipo);
            @endphp

            <div class="rounded-xl border border-gray-100 p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-600">
                        {{ $informacoes['nome'] }}
                    </p>

                    <div class="w-10 h-10 rounded-xl {{ $informacoes['fundo'] }} flex items-center justify-center text-lg">
                        {{ $informacoes['icone'] }}
                    </div>
                </div>

                <p class="text-3xl font-bold {{ $informacoes['cor'] }} mt-4">
                    {{ $movimentacao->quantidade ?? 0 }}
                </p>

                <p class="text-xs text-gray-400 mt-1">
                    Movimentações registradas
                </p>
            </div>

        @endforeach

    </div>

    <div class="mt-5 rounded-xl bg-[#FAF7F4] p-4">
        <p class="text-xs text-gray-600">
            <strong>Observação:</strong> os ajustes representam a definição de um novo saldo de estoque, não uma entrada ou saída comum.
        </p>
    </div>

</div>

{{-- ÚLTIMAS MOVIMENTAÇÕES --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">

    <div class="px-6 py-5 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-900">
            Últimas movimentações
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            Histórico recente das alterações no estoque.
        </p>
    </div>

    @if($ultimasMovimentacoes->isNotEmpty())

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-[#FAF7F4]">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Ingrediente
                        </th>

                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Tipo
                        </th>

                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Quantidade
                        </th>

                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Descrição
                        </th>

                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Data
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @foreach($ultimasMovimentacoes as $movimentacao)

                        <tr class="hover:bg-[#FFFCFA] transition">

                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $movimentacao->ingredient?->name ?? 'Ingrediente removido' }}
                            </td>

                            <td class="px-6 py-4">
                                @if($movimentacao->type === 'entry')
                                    <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                        Entrada
                                    </span>
                                @elseif($movimentacao->type === 'exit')
                                    <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                        Saída
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                        Ajuste
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-gray-700 whitespace-nowrap">
                                {{ number_format($movimentacao->quantity, 3, ',', '.') }}
                                {{ $movimentacao->ingredient?->unit ?? '' }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $movimentacao->description ?: 'Sem descrição' }}
                            </td>

                            <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                                {{ $movimentacao->created_at->format('d/m/Y H:i') }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>
            </table>
        </div>

    @else

        <div class="px-6 py-12 text-center">
            <div class="text-3xl mb-3">📋</div>

            <p class="font-semibold text-gray-800">
                Nenhuma movimentação registrada
            </p>

            <p class="text-sm text-gray-500 mt-1">
                As movimentações realizadas aparecerão aqui.
            </p>
        </div>

    @endif

</div>

@endsection
