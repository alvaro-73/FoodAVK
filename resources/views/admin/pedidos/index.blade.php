
@extends('layouts.admin')

@section('admin-content')

    @php
        $formasPagamento = [
            'dinheiro' => 'Dinheiro',
            'pix' => 'PIX',
            'cartao' => 'Cartão',
        ];

        $status = [
            'pending' => 'Pendente',
            'preparing' => 'Em preparação',
            'ready' => 'Pronto',
            'completed' => 'Concluído',
            'cancelled' => 'Cancelado',
        ];

        $coresStatus = [
            'pending' => 'bg-amber-100 text-amber-800',
            'preparing' => 'bg-blue-100 text-blue-800',
            'ready' => 'bg-emerald-100 text-emerald-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
        ];
    @endphp

    {{-- Cabeçalho --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <span class="text-sm font-semibold text-red-800 uppercase tracking-wider">
                Gerenciamento
            </span>

            <h2 class="text-3xl font-bold text-gray-900 mt-1">
                Pedidos
            </h2>

            <p class="text-gray-500 mt-2">
                Gerencie e acompanhe os pedidos do restaurante.
            </p>
        </div>

        <a href="{{ route('admin.pedidos.create') }}"
           class="inline-flex items-center gap-2 bg-[#600707] hover:bg-[#800909] text-white font-semibold px-5 py-3 rounded-xl shadow-sm transition duration-200">
            <span class="text-xl">+</span>
            Novo pedido
        </a>
    </div>

    {{-- Indicadores --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Pendentes</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $pedidos->where('status', 'pending')->count() }}
                    </p>
                    <p class="text-xs text-amber-700 mt-2 font-medium">
                        Aguardando atendimento
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-2xl">
                    🕒
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Em preparação</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $pedidos->where('status', 'preparing')->count() }}
                    </p>
                    <p class="text-xs text-blue-700 mt-2 font-medium">
                        Sendo preparados
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl">
                    👨‍🍳
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Concluídos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $pedidos->where('status', 'completed')->count() }}
                    </p>
                    <p class="text-xs text-green-700 mt-2 font-medium">
                        Pedidos finalizados
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-2xl">
                    ✓
                </div>
            </div>
        </div>

    </div>

    {{-- Lista de pedidos --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

        <div class="flex flex-wrap items-center justify-between gap-3 p-6 border-b border-gray-100">
            <div>
                <h3 class="text-lg font-bold text-gray-900">
                    Todos os pedidos
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Consulte os pedidos e acompanhe seus respectivos status.
                </p>
            </div>

            <span class="text-sm font-semibold text-[#600707] bg-red-50 px-4 py-2 rounded-full">
                {{ $pedidos->count() }} pedido(s)
            </span>
        </div>

        @if($pedidos->isEmpty())

            <div class="flex flex-col items-center justify-center text-center py-16 px-6">
                <div class="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center text-4xl mb-5">
                    🧾
                </div>

                <h3 class="text-lg font-bold text-gray-800">
                    Nenhum pedido encontrado
                </h3>

                <p class="text-gray-500 text-sm mt-2 max-w-sm">
                    Ainda não existem pedidos cadastrados. Quando um novo pedido for realizado, ele aparecerá aqui.
                </p>

                <a href="{{ route('admin.pedidos.create') }}"
                   class="mt-6 bg-[#600707] hover:bg-[#800909] text-white font-semibold px-5 py-3 rounded-xl transition">
                    + Cadastrar pedido
                </a>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[950px]">

                    <thead class="bg-[#FAF7F4]">
                        <tr class="text-xs uppercase tracking-wider text-gray-500">
                            <th class="py-4 px-5 font-semibold">Pedido</th>
                            <th class="py-4 px-5 font-semibold">Cliente</th>
                            <th class="py-4 px-5 font-semibold">Origem</th>
                            <th class="py-4 px-5 font-semibold">Pagamento</th>
                            <th class="py-4 px-5 font-semibold">Total</th>
                            <th class="py-4 px-5 font-semibold">Status</th>
                            <th class="py-4 px-5 font-semibold">Data</th>
                            <th class="py-4 px-5 font-semibold">Ação</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($pedidos as $pedido)

                            <tr class="hover:bg-[#FFFCFA] transition duration-150">

                                <td class="py-4 px-5">
                                    <span class="font-bold text-[#600707]">
                                        #{{ $pedido->order_number }}
                                    </span>
                                </td>

                                <td class="py-4 px-5">
                                    <span class="font-medium text-gray-800">
                                        {{ $pedido->customer->name ?? 'Não identificado' }}
                                    </span>
                                </td>

                                <td class="py-4 px-5">
                                    <span class="inline-flex items-center gap-2 text-sm text-gray-600">
                                        <span class="w-2 h-2 rounded-full {{ $pedido->source === 'manual' ? 'bg-purple-500' : 'bg-blue-500' }}"></span>
                                        {{ $pedido->source === 'manual' ? 'Manual' : 'Digital' }}
                                    </span>
                                </td>

                                <td class="py-4 px-5 text-sm text-gray-600">
                                    {{ $formasPagamento[$pedido->payment_method] ?? 'Não informado' }}
                                </td>

                                <td class="py-4 px-5">
                                    <span class="font-bold text-gray-900">
                                        R$ {{ number_format($pedido->total, 2, ',', '.') }}
                                    </span>
                                </td>

                                <td class="py-4 px-5">
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold {{ $coresStatus[$pedido->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $status[$pedido->status] ?? $pedido->status }}
                                    </span>
                                </td>

                                <td class="py-4 px-5 text-sm text-gray-500 whitespace-nowrap">
                                    {{ $pedido->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="py-4 px-5">
                                    <a href="{{ route('admin.pedidos.show', $pedido->id) }}"
                                       class="inline-flex items-center gap-1 text-sm font-semibold text-[#800909] hover:text-[#B51219] transition whitespace-nowrap">
                                        Ver detalhes
                                        <span>→</span>
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

        @endif

    </div>

@endsection
