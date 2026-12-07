@extends('layouts.admin')

@section('admin-content')

@php
    $statusConfig = [
        'pending' => ['label' => 'Pendente', 'color' => 'amber'],
        'preparing' => ['label' => 'Em preparação', 'color' => 'blue'],
        'ready' => ['label' => 'Pronto', 'color' => 'violet'],
        'completed' => ['label' => 'Concluído', 'color' => 'emerald'],
        'cancelled' => ['label' => 'Cancelado', 'color' => 'red'],
    ];

    $maxSemanal = max(1, collect($graficoSemanal)->max('valor'));
    $maxMensal = max(1, collect($graficoMensal)->max('valor'));
@endphp

<div class="space-y-8">

    {{-- CABEÇALHO --}}
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5">
        <div>
            <div class="flex items-center gap-2 text-sm font-semibold text-indigo-600 mb-2">
                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                Gestão integrada • FoodAVK
            </div>

            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                Painel de Controle Executivo
            </h1>

            <p class="text-gray-500 mt-2">
                Olá, {{ auth()->user()->name }}! Aqui está o resumo operacional do seu restaurante.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('cardapio.index') }}"
               target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-white border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0-1.414-1.414M7.05 7.05 5.636 5.636"/>
                </svg>
                Abrir Cardápio Público
            </a>

            <a href="{{ route('admin.pedidos.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition font-semibold shadow-sm">
                Gerenciar Pedidos
            </a>

            <a href="{{ route('admin.produtos.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-gray-900 text-white rounded-xl hover:bg-gray-800 transition font-semibold shadow-sm">
                + Novo Produto
            </a>
        </div>
    </div>

    {{-- INDICADORES --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Total de Vendas</p>
                <span class="w-11 h-11 flex items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 font-bold text-xl">R$</span>
            </div>

            <p class="text-2xl font-bold text-gray-900 mt-4">
                R$ {{ number_format($totalVendas, 2, ',', '.') }}
            </p>

            <p class="text-sm mt-2 {{ $variacaoVendas >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                {{ $variacaoVendas >= 0 ? '+' : '' }}{{ number_format($variacaoVendas, 1, ',', '.') }}% em relação à semana passada
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Quantidade de Pedidos</p>
                <span class="w-11 h-11 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600 text-xl">▤</span>
            </div>

            <p class="text-2xl font-bold text-gray-900 mt-4">
                {{ $totalPedidos }}
            </p>

            <p class="text-sm text-gray-500 mt-2">
                {{ $pedidosPendentes }} aguardando aceite agora
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Produtos Cadastrados</p>
                <span class="w-11 h-11 flex items-center justify-center rounded-xl bg-violet-50 text-violet-600 text-xl">◇</span>
            </div>

            <p class="text-2xl font-bold text-gray-900 mt-4">
                {{ $totalProdutos }}
            </p>

            <p class="text-sm text-gray-500 mt-2">
                {{ $produtosAtivos }} ativos no cardápio digital
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Clientes Cadastrados</p>
                <span class="w-11 h-11 flex items-center justify-center rounded-xl bg-amber-50 text-amber-600 text-xl">♙</span>
            </div>

            <p class="text-2xl font-bold text-gray-900 mt-4">
                {{ $totalClientes }}
            </p>

            <p class="text-sm text-gray-500 mt-2">
                Base de consumidores cadastrados
            </p>
        </div>
    </div>

    {{-- PEDIDOS EM ANDAMENTO --}}
    <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 md:p-6">
        <div class="flex items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    Resumo dos Pedidos em Andamento
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Acompanhe a situação atual dos pedidos.
                </p>
            </div>

            <a href="{{ route('admin.pedidos.index') }}"
               class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 whitespace-nowrap">
                Ver quadro completo →
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([
                'pending' => ['Pendente', 'amber'],
                'preparing' => ['Em preparação', 'blue'],
                'ready' => ['Pronto', 'violet'],
                'completed' => ['Concluído', 'emerald'],
            ] as $status => $config)

                <div class="rounded-xl p-4 border border-{{ $config[1] }}-100 bg-{{ $config[1] }}-50">
                    <p class="text-sm font-medium text-gray-600">
                        {{ $config[0] }}
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $pedidosPorStatus[$status] ?? 0 }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- GRÁFICO E MAIS VENDIDOS --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- GRÁFICO --}}
        <section class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-5 md:p-6"
                 id="painel-vendas">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">
                        Desempenho de Vendas
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Faturamento bruto consolidado por período.
                    </p>
                </div>

                <div class="flex bg-gray-100 rounded-lg p-1">
                    <button type="button"
                            id="btn-semanal"
                            onclick="mostrarGrafico('semanal')"
                            class="px-4 py-2 rounded-md text-sm font-semibold bg-white text-indigo-600 shadow-sm">
                        Semanal
                    </button>

                    <button type="button"
                            id="btn-mensal"
                            onclick="mostrarGrafico('mensal')"
                            class="px-4 py-2 rounded-md text-sm font-semibold text-gray-500">
                        Mensal
                    </button>
                </div>
            </div>

            <div class="flex items-end justify-between gap-2 h-64 px-2"
                 id="grafico-semanal">

                @foreach($graficoSemanal as $dia)
                    <div class="flex-1 flex flex-col items-center justify-end h-full gap-3">
                        <span class="text-xs font-semibold text-gray-600">
                            R$ {{ number_format($dia['valor'], 0, ',', '.') }}
                        </span>

                        <div class="w-full max-w-12 rounded-t-lg bg-indigo-500 hover:bg-indigo-600 transition"
                             style="height: {{ $dia['valor'] > 0 ? max(5, ($dia['valor'] / $maxSemanal) * 100) : 2 }}%">
                        </div>

                        <span class="text-xs text-gray-500">
                            {{ $dia['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="hidden items-end justify-between gap-2 h-64 px-2"
                 id="grafico-mensal">

                @foreach($graficoMensal as $semana)
                    <div class="flex-1 flex flex-col items-center justify-end h-full gap-3">
                        <span class="text-xs font-semibold text-gray-600">
                            R$ {{ number_format($semana['valor'], 0, ',', '.') }}
                        </span>

                        <div class="w-full max-w-12 rounded-t-lg bg-violet-500 hover:bg-violet-600 transition"
                             style="height: {{ $semana['valor'] > 0 ? max(5, ($semana['valor'] / $maxMensal) * 100) : 2 }}%">
                        </div>

                        <span class="text-xs text-gray-500">
                            {{ $semana['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- MAIS VENDIDOS --}}
        <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 md:p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">
                        Mais Vendidos
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Produtos em destaque
                    </p>
                </div>

                <span class="text-xs font-semibold bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-full">
                    Top 4
                </span>
            </div>

            <div class="space-y-5">
                @forelse($maisVendidos as $index => $produto)
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 flex-shrink-0 rounded-lg bg-gray-100 flex items-center justify-center text-sm font-bold text-gray-600">
                            {{ $index + 1 }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-gray-800 text-sm break-words">
                                {{ $produto->product_name }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                {{ $produto->quantidade_vendida }} unidades vendidas
                            </p>

                            <p class="text-sm font-bold text-indigo-600 mt-1">
                                R$ {{ number_format($produto->faturamento, 2, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <p class="text-sm text-gray-500">
                            Ainda não há produtos vendidos em pedidos concluídos.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- PEDIDOS RECENTES --}}
    <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 md:p-6">
            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    Pedidos Recentes
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Últimas movimentações registradas no sistema.
                </p>
            </div>

            <a href="{{ route('admin.pedidos.index') }}"
               class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                Todos os Pedidos →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Pedido</th>
                        <th class="px-6 py-4 font-semibold">Cliente</th>
                        <th class="px-6 py-4 font-semibold">Itens</th>
                        <th class="px-6 py-4 font-semibold">Total</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Data</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($pedidosRecentes as $pedido)
                        @php
                            $status = $statusConfig[$pedido->status] ?? [
                                'label' => $pedido->status,
                                'color' => 'gray',
                            ];
                        @endphp

                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-bold text-gray-800 whitespace-nowrap">
                                {{ $pedido->order_number }}
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">
                                    {{ $pedido->customer?->name ?? 'Cliente não identificado' }}
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $pedido->source === 'manual' ? 'Pedido manual' : 'Cardápio digital' }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                                {{ $pedido->items->sum('quantity') }} itens
                            </td>

                            <td class="px-6 py-4 font-semibold text-gray-800 whitespace-nowrap">
                                R$ {{ number_format($pedido->total, 2, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $status['color'] === 'amber' ? 'bg-amber-50 text-amber-700' : '' }}
                                    {{ $status['color'] === 'blue' ? 'bg-blue-50 text-blue-700' : '' }}
                                    {{ $status['color'] === 'violet' ? 'bg-violet-50 text-violet-700' : '' }}
                                    {{ $status['color'] === 'emerald' ? 'bg-emerald-50 text-emerald-700' : '' }}
                                    {{ $status['color'] === 'red' ? 'bg-red-50 text-red-700' : '' }}
                                    {{ $status['color'] === 'gray' ? 'bg-gray-100 text-gray-700' : '' }}">
                                    {{ $status['label'] }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                                {{ $pedido->created_at?->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                Nenhum pedido registrado até o momento.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

{{-- ALTERNÂNCIA DO GRÁFICO --}}
<script>
    function mostrarGrafico(tipo) {
        const semanal = document.getElementById('grafico-semanal');
        const mensal = document.getElementById('grafico-mensal');

        const btnSemanal = document.getElementById('btn-semanal');
        const btnMensal = document.getElementById('btn-mensal');

        if (tipo === 'semanal') {
            semanal.classList.remove('hidden');
            semanal.classList.add('flex');

            mensal.classList.add('hidden');
            mensal.classList.remove('flex');

            btnSemanal.className = 'px-4 py-2 rounded-md text-sm font-semibold bg-white text-indigo-600 shadow-sm';
            btnMensal.className = 'px-4 py-2 rounded-md text-sm font-semibold text-gray-500';
        } else {
            mensal.classList.remove('hidden');
            mensal.classList.add('flex');

            semanal.classList.add('hidden');
            semanal.classList.remove('flex');

            btnMensal.className = 'px-4 py-2 rounded-md text-sm font-semibold bg-white text-indigo-600 shadow-sm';
            btnSemanal.className = 'px-4 py-2 rounded-md text-sm font-semibold text-gray-500';
        }
    }
</script>

@endsection
