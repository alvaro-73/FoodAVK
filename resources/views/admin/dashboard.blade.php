
@extends('layouts.admin')

@section('admin-content')

@php
    $maxSemanal = max(1, collect($graficoSemanal)->max('valor'));
    $maxMensal = max(1, collect($graficoMensal)->max('valor'));

    $indicadores = [
        [
            'titulo' => 'Faturamento total',
            'valor' => 'R$ ' . number_format($totalVendas, 2, ',', '.'),
            'descricao' => 'Comparado à semana anterior',
            'detalhe' => ($variacaoVendas >= 0 ? '+' : '') . number_format($variacaoVendas, 1, ',', '.') . '%',
            'positivo' => $variacaoVendas >= 0,
            'icone' => 'R$',
            'cor' => 'bg-[#F8E9E5] text-[#8F1717]',
        ],
        [
            'titulo' => 'Total de pedidos',
            'valor' => number_format($totalPedidos, 0, ',', '.'),
            'descricao' => $pedidosPendentes . ' aguardando aceite',
            'icone' => '▤',
            'cor' => 'bg-[#F9EFE0] text-[#94651F]',
        ],
        [
            'titulo' => 'Produtos cadastrados',
            'valor' => number_format($totalProdutos, 0, ',', '.'),
            'descricao' => $produtosAtivos . ' disponíveis no cardápio',
            'icone' => '◇',
            'cor' => 'bg-[#F1EDE2] text-[#80652D]',
        ],
        [
            'titulo' => 'Clientes cadastrados',
            'valor' => number_format($totalClientes, 0, ',', '.'),
            'descricao' => 'Consumidores registrados',
            'icone' => '♙',
            'cor' => 'bg-[#F7E9E9] text-[#8F1717]',
        ],
    ];

    $statusPedidos = [
        [
            'nome' => 'Pendentes',
            'chave' => 'pending',
            'cor' => 'bg-amber-500',
            'fundo' => 'bg-amber-50',
            'texto' => 'text-amber-800'
        ],
        [
            'nome' => 'Preparando',
            'chave' => 'preparing',
            'cor' => 'bg-[#A00000]',
            'fundo' => 'bg-[#FBEDED]',
            'texto' => 'text-[#8A1111]'
        ],
        [
            'nome' => 'Prontos',
            'chave' => 'ready',
            'cor' => 'bg-[#9A7040]',
            'fundo' => 'bg-[#F8F0E5]',
            'texto' => 'text-[#805B31]'
        ],
        [
            'nome' => 'Concluídos',
            'chave' => 'completed',
            'cor' => 'bg-emerald-600',
            'fundo' => 'bg-emerald-50',
            'texto' => 'text-emerald-800'
        ],
    ];

    $statusConfig = [
        'pending' => [
            'label' => 'Pendente',
            'classe' => 'bg-amber-50 text-amber-800'
        ],
        'preparing' => [
            'label' => 'Em preparação',
            'classe' => 'bg-[#FBEDED] text-[#8A1111]'
        ],
        'ready' => [
            'label' => 'Pronto',
            'classe' => 'bg-[#F8F0E5] text-[#805B31]'
        ],
        'completed' => [
            'label' => 'Concluído',
            'classe' => 'bg-emerald-50 text-emerald-800'
        ],
        'cancelled' => [
            'label' => 'Cancelado',
            'classe' => 'bg-red-50 text-red-700'
        ],
    ];
@endphp

<div class="space-y-7">

    {{-- BOAS-VINDAS --}}
    <section class="relative overflow-hidden rounded-[28px] bg-[#5C0606] text-white p-6 md:p-9 shadow-lg">

        <div class="absolute -right-12 -top-20 w-64 h-64 rounded-full border-[35px] border-white/5"></div>
        <div class="absolute right-32 -bottom-24 w-48 h-48 rounded-full bg-[#A00000]/40"></div>

        <div class="relative z-10 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-6">

            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wider text-[#F8DECF] mb-4">
                    <span class="w-2 h-2 rounded-full bg-[#F3C27B]"></span>
                    PAINEL DE CONTROLE
                </div>

                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                    Olá, {{ auth()->user()->name }}!
                </h1>

                <p class="text-sm md:text-base text-[#F2D8D0] mt-2 max-w-xl">
                    Bem-vindo ao FoodAVK. Acompanhe o desempenho e gerencie seu restaurante em um só lugar.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">

                <a href="{{ route('cardapio.index') }}"
                   target="_blank"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                    ☷ Ver cardápio
                </a>

                <a href="{{ route('admin.pedidos.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#FFF9E9] px-5 py-3 text-sm font-bold text-[#5C0606] hover:bg-white transition shadow-md">
                    Gerenciar pedidos →
                </a>

            </div>
        </div>
    </section>

    {{-- INDICADORES --}}
    <section>

        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold text-[#4A1717]">
                    Resumo do restaurante
                </h2>

                <p class="text-sm text-[#927C72] mt-1">
                    Os principais números do seu negócio.
                </p>
            </div>

            <span class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-[#927C72]">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Dados do sistema
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 2xl:grid-cols-4 gap-4">

            @foreach($indicadores as $item)
                <article class="group bg-white rounded-2xl border border-[#EDE1D8] p-5 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200">

                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-[#8B7770]">
                            {{ $item['titulo'] }}
                        </p>

                        <span class="w-11 h-11 rounded-xl flex items-center justify-center font-extrabold text-lg {{ $item['cor'] }}">
                            {{ $item['icone'] }}
                        </span>
                    </div>

                    <p class="text-2xl md:text-3xl font-extrabold text-[#421515] mt-5 tracking-tight">
                        {{ $item['valor'] }}
                    </p>

                    <div class="flex flex-wrap items-center gap-2 mt-3">

                        @if(isset($item['detalhe']))
                            <span class="text-xs font-bold {{ $item['positivo'] ? 'text-emerald-700' : 'text-red-700' }}">
                                {{ $item['detalhe'] }}
                            </span>
                        @endif

                        <span class="text-xs text-[#9A8981]">
                            {{ $item['descricao'] }}
                        </span>

                    </div>
                </article>
            @endforeach

        </div>
    </section>

    {{-- PEDIDOS EM ANDAMENTO --}}
    <section class="bg-white rounded-2xl border border-[#EDE1D8] p-5 md:p-6 shadow-sm">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">

            <div>
                <h2 class="text-lg font-bold text-[#4A1717]">
                    Pedidos em andamento
                </h2>

                <p class="text-sm text-[#927C72] mt-1">
                    Acompanhe cada etapa dos pedidos.
                </p>
            </div>

            <a href="{{ route('admin.pedidos.index') }}"
               class="text-sm font-bold text-[#A00000] hover:text-[#5C0606] transition">
                Acessar pedidos →
            </a>

        </div>

        <div class="grid grid-cols-2 xl:grid-cols-4 gap-3">

            @foreach($statusPedidos as $status)
                <div class="rounded-xl border border-[#F0E7DF] p-4 {{ $status['fundo'] }}">

                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $status['cor'] }}"></span>

                        <p class="text-xs sm:text-sm font-semibold {{ $status['texto'] }}">
                            {{ $status['nome'] }}
                        </p>
                    </div>

                    <p class="text-3xl font-extrabold text-[#421515] mt-3">
                        {{ $pedidosPorStatus[$status['chave']] ?? 0 }}
                    </p>

                </div>
            @endforeach

        </div>
    </section>

    {{-- VENDAS E MAIS VENDIDOS --}}
    <div class="grid grid-cols-1 2xl:grid-cols-3 gap-5">

        {{-- GRÁFICO --}}
        <section id="painel-vendas"
                 class="2xl:col-span-2 bg-white rounded-2xl border border-[#EDE1D8] p-5 md:p-6 shadow-sm">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">

                <div>
                    <h2 class="text-lg font-bold text-[#4A1717]">
                        Desempenho de vendas
                    </h2>

                    <p class="text-sm text-[#927C72] mt-1">
                        Acompanhe o faturamento por período.
                    </p>
                </div>

                <div class="flex items-center gap-1 bg-[#F8F3EE] p-1 rounded-xl">

                    <button type="button"
                            id="btn-semanal"
                            onclick="mostrarGrafico('semanal')"
                            class="px-4 py-2 rounded-lg text-xs font-bold bg-[#5C0606] text-white shadow-sm transition">
                        Semanal
                    </button>

                    <button type="button"
                            id="btn-mensal"
                            onclick="mostrarGrafico('mensal')"
                            class="px-4 py-2 rounded-lg text-xs font-bold text-[#806D65] hover:text-[#5C0606] transition">
                        Mensal
                    </button>

                </div>
            </div>

            {{-- GRÁFICO SEMANAL --}}
            <div id="grafico-semanal"
                 class="flex items-end justify-between gap-2 sm:gap-4 h-64 border-b border-[#EEE5DE] pb-2">

                @foreach($graficoSemanal as $dia)
                    <div class="flex-1 h-full min-w-0 flex flex-col items-center justify-end gap-3">

                        <span class="text-[10px] sm:text-xs font-semibold text-[#806D65] whitespace-nowrap">
                            {{ number_format($dia['valor'], 0, ',', '.') }}
                        </span>

                        <div class="w-full max-w-12 flex-1 flex items-end">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-[#5C0606] to-[#B52E35] hover:brightness-110 transition"
                                 style="height: {{ $dia['valor'] > 0 ? max(5, ($dia['valor'] / $maxSemanal) * 100) : 2 }}%">
                            </div>
                        </div>

                        <span class="text-[10px] sm:text-xs text-[#927C72] font-medium">
                            {{ $dia['label'] }}
                        </span>

                    </div>
                @endforeach

            </div>

            {{-- GRÁFICO MENSAL --}}
            <div id="grafico-mensal"
                 class="hidden items-end justify-between gap-2 sm:gap-4 h-64 border-b border-[#EEE5DE] pb-2">

                @foreach($graficoMensal as $semana)
                    <div class="flex-1 h-full min-w-0 flex flex-col items-center justify-end gap-3">

                        <span class="text-[10px] sm:text-xs font-semibold text-[#806D65] whitespace-nowrap">
                            {{ number_format($semana['valor'], 0, ',', '.') }}
                        </span>

                        <div class="w-full max-w-12 flex-1 flex items-end">
                            <div class="w-full rounded-t-lg bg-gradient-to-t from-[#8A1111] to-[#D65A50] hover:brightness-110 transition"
                                 style="height: {{ $semana['valor'] > 0 ? max(5, ($semana['valor'] / $maxMensal) * 100) : 2 }}%">
                            </div>
                        </div>

                        <span class="text-[10px] sm:text-xs text-[#927C72] font-medium">
                            {{ $semana['label'] }}
                        </span>

                    </div>
                @endforeach

            </div>

            <p class="text-xs text-[#A18F86] mt-4">
                Valores apresentados em reais (R$).
            </p>

        </section>

        {{-- MAIS VENDIDOS --}}
        <section class="bg-white rounded-2xl border border-[#EDE1D8] p-5 md:p-6 shadow-sm">

            <div class="flex items-start justify-between mb-6">

                <div>
                    <h2 class="text-lg font-bold text-[#4A1717]">
                        Mais vendidos
                    </h2>

                    <p class="text-sm text-[#927C72] mt-1">
                        Destaques do cardápio.
                    </p>
                </div>

                <span class="rounded-full bg-[#FBEDED] text-[#8A1111] px-3 py-1.5 text-xs font-bold">
                    TOP 4
                </span>

            </div>

            <div class="space-y-4">

                @forelse($maisVendidos as $index => $produto)

                    <div class="flex items-center gap-3 pb-4 {{ !$loop->last ? 'border-b border-[#F0E8E1]' : '' }}">

                        <div class="w-10 h-10 flex-shrink-0 rounded-xl flex items-center justify-center font-extrabold
                            {{ $index === 0 ? 'bg-[#5C0606] text-white' : 'bg-[#F8F0E9] text-[#6E2929]' }}">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="font-bold text-sm text-[#421515] break-words">
                                {{ $produto->product_name }}
                            </p>

                            <p class="text-xs text-[#9A8981] mt-1">
                                {{ $produto->quantidade_vendida }} unidades vendidas
                            </p>

                        </div>

                        <p class="text-sm font-extrabold text-[#8A1111] whitespace-nowrap">
                            R$ {{ number_format($produto->faturamento, 2, ',', '.') }}
                        </p>

                    </div>

                @empty

                    <div class="py-10 text-center">

                        <div class="text-3xl mb-3">◇</div>

                        <p class="text-sm font-semibold text-[#6E5550]">
                            Nenhuma venda registrada
                        </p>

                        <p class="text-xs text-[#A18F86] mt-1">
                            Os produtos vendidos aparecerão aqui.
                        </p>

                    </div>

                @endforelse

            </div>
        </section>

    </div>

    {{-- PEDIDOS RECENTES --}}
    <section class="bg-white rounded-2xl border border-[#EDE1D8] shadow-sm overflow-hidden">

        <div class="p-5 md:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div>
                <h2 class="text-lg font-bold text-[#4A1717]">
                    Pedidos recentes
                </h2>

                <p class="text-sm text-[#927C72] mt-1">
                    Últimas movimentações do restaurante.
                </p>
            </div>

            <a href="{{ route('admin.pedidos.index') }}"
               class="inline-flex items-center gap-2 text-sm font-bold text-[#A00000] hover:text-[#5C0606] transition">
                Ver todos os pedidos →
            </a>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-[#FAF5EF] text-[#8D7770] text-[10px] uppercase tracking-wider">

                    <tr>
                        <th class="px-5 md:px-6 py-4 font-bold">Pedido</th>
                        <th class="px-5 md:px-6 py-4 font-bold">Cliente</th>
                        <th class="px-5 md:px-6 py-4 font-bold">Itens</th>
                        <th class="px-5 md:px-6 py-4 font-bold">Valor</th>
                        <th class="px-5 md:px-6 py-4 font-bold">Status</th>
                        <th class="px-5 md:px-6 py-4 font-bold">Data</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-[#F0E8E1]">

                    @forelse($pedidosRecentes as $pedido)

                        @php
                            $status = $statusConfig[$pedido->status] ?? [
                                'label' => $pedido->status,
                                'classe' => 'bg-gray-100 text-gray-700',
                            ];
                        @endphp

                        <tr class="hover:bg-[#FFFCF8] transition">

                            <td class="px-5 md:px-6 py-4 font-extrabold text-[#5C0606] whitespace-nowrap">
                                {{ $pedido->order_number }}
                            </td>

                            <td class="px-5 md:px-6 py-4">

                                <p class="font-semibold text-[#421515]">
                                    {{ $pedido->customer?->name ?? 'Cliente não identificado' }}
                                </p>

                                <p class="text-xs text-[#A18F86] mt-1">
                                    {{ $pedido->source === 'manual' ? 'Pedido manual' : 'Cardápio digital' }}
                                </p>

                            </td>

                            <td class="px-5 md:px-6 py-4 text-[#806D65] whitespace-nowrap">
                                {{ $pedido->items->sum('quantity') }} itens
                            </td>

                            <td class="px-5 md:px-6 py-4 font-bold text-[#421515] whitespace-nowrap">
                                R$ {{ number_format($pedido->total, 2, ',', '.') }}
                            </td>

                            <td class="px-5 md:px-6 py-4 whitespace-nowrap">

                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold {{ $status['classe'] }}">
                                    {{ $status['label'] }}
                                </span>

                            </td>

                            <td class="px-5 md:px-6 py-4 text-[#806D65] whitespace-nowrap">
                                {{ $pedido->created_at?->format('d/m/Y H:i') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#927C72]">
                                Nenhum pedido registrado até o momento.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </section>

</div>

{{-- ALTERNÂNCIA DOS GRÁFICOS --}}
<script>
    function mostrarGrafico(tipo) {
        const semanal = document.getElementById('grafico-semanal');
        const mensal = document.getElementById('grafico-mensal');

        const btnSemanal = document.getElementById('btn-semanal');
        const btnMensal = document.getElementById('btn-mensal');

        if (!semanal || !mensal || !btnSemanal || !btnMensal) {
            return;
        }

        if (tipo === 'semanal') {

            semanal.classList.remove('hidden');
            semanal.classList.add('flex');

            mensal.classList.add('hidden');
            mensal.classList.remove('flex');

            btnSemanal.className =
                'px-4 py-2 rounded-lg text-xs font-bold bg-[#5C0606] text-white shadow-sm transition';

            btnMensal.className =
                'px-4 py-2 rounded-lg text-xs font-bold text-[#806D65] hover:text-[#5C0606] transition';

        } else {

            mensal.classList.remove('hidden');
            mensal.classList.add('flex');

            semanal.classList.add('hidden');
            semanal.classList.remove('flex');

            btnMensal.className =
                'px-4 py-2 rounded-lg text-xs font-bold bg-[#5C0606] text-white shadow-sm transition';

            btnSemanal.className =
                'px-4 py-2 rounded-lg text-xs font-bold text-[#806D65] hover:text-[#5C0606] transition';

        }
    }
</script>

@endsection
