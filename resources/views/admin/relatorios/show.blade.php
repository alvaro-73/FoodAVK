
@extends('layouts.admin')

@section('admin-content')

{{-- CABEÇALHO --}}
<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-red-800 mb-1">
                ANÁLISE / VENDAS
            </p>

            <h2 class="text-2xl font-bold text-gray-900">
                Relatórios de vendas
            </h2>

            <p class="text-gray-500 mt-1">
                Acompanhe o desempenho das vendas em determinado período.
            </p>
        </div>

        <a href="{{ route('admin.relatorios.pdf', request()->only('data_inicial', 'data_final')) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#600707] px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#7b1010] transition">
            <span>📄</span>
            Exportar PDF
        </a>
    </div>
</div>

{{-- FILTRO DE PERÍODO --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">

    <div class="mb-5">
        <h3 class="text-lg font-bold text-gray-900">
            Filtrar período
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            Selecione as datas para consultar os resultados das vendas.
        </p>
    </div>

    <form action="{{ route('admin.relatorios.show') }}"
          method="GET"
          class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <div>
            <label for="data_inicial" class="block text-sm font-semibold text-gray-700 mb-2">
                Data inicial
            </label>

            <input
                type="date"
                name="data_inicial"
                id="data_inicial"
                value="{{ request('data_inicial', $dataInicial->format('Y-m-d')) }}"
                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-800 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"
            >
        </div>

        <div>
            <label for="data_final" class="block text-sm font-semibold text-gray-700 mb-2">
                Data final
            </label>

            <input
                type="date"
                name="data_final"
                id="data_final"
                value="{{ request('data_final', $dataFinal->format('Y-m-d')) }}"
                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-800 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"
            >
        </div>

        <div class="flex items-end">
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#600707] px-5 py-3 font-semibold text-white hover:bg-[#7b1010] transition">
                <span>🔎</span>
                Consultar relatório
            </button>
        </div>

    </form>

    @if($errors->any())
        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <p class="font-semibold mb-2">
                Não foi possível realizar a consulta:
            </p>

            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

</div>

{{-- INDICADORES --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-8">

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">
                    Faturamento
                </p>

                <h3 class="text-2xl font-bold text-green-700 mt-2">
                    R$ {{ number_format($faturamento, 2, ',', '.') }}
                </h3>

                <p class="text-xs text-gray-400 mt-2">
                    Somente pedidos concluídos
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
                    Pedidos finalizados no período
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

{{-- PRODUTOS MAIS VENDIDOS --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">

    <div class="px-6 py-5 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-900">
            Produtos mais vendidos
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            Ranking baseado nos pedidos concluídos dentro do período.
        </p>
    </div>

    @if($produtosMaisVendidos->isNotEmpty())

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-[#FAF7F4]">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-gray-500">
                            Posição
                        </th>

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

                            <td class="px-6 py-4">
                                <span class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-red-50 text-sm font-bold text-[#600707]">
                                    {{ $loop->iteration }}
                                </span>
                            </td>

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
                Nenhuma venda encontrada
            </p>

            <p class="text-sm text-gray-500 mt-1">
                Nenhum produto foi vendido em pedidos concluídos neste período.
            </p>
        </div>

    @endif

</div>

{{-- PEDIDOS POR SITUAÇÃO --}}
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

        <p class="text-gray-500 py-4">
            Nenhum pedido registrado neste período.
        </p>

    @endif

</div>

{{-- MOVIMENTAÇÕES DE ESTOQUE --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">

    <div class="mb-5">
        <h3 class="text-lg font-bold text-gray-900">
            Movimentações de estoque
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            Quantidade de registros feitos dentro do período consultado.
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
            <strong>Observação:</strong> ajustes representam a definição de um novo saldo, não uma entrada ou saída comum.
        </p>
    </div>

</div>

{{-- HISTÓRICO DE MOVIMENTAÇÕES --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-6">

    <div class="px-6 py-5 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-900">
            Histórico de movimentações
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            Registros de alterações no estoque durante o período consultado.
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
                            Quantidade registrada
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
                Nenhuma movimentação encontrada
            </p>

            <p class="text-sm text-gray-500 mt-1">
                Não existem movimentações registradas neste período.
            </p>
        </div>

    @endif

</div>

{{-- VOLTAR --}}
<div class="flex justify-start pb-6">
    <a href="{{ route('admin.relatorios.index') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 font-semibold text-gray-700 hover:bg-gray-50 transition">
        ← Voltar aos relatórios
    </a>
</div>

@endsection
