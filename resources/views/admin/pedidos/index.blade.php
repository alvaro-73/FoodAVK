@extends('layouts.admin')

@section('admin-content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Pedidos</h2>
            <p class="text-gray-600 mt-1">Gerencie e acompanhe os pedidos do restaurante.</p>
        </div>

        <a href="{{ route('admin.pedidos.create') }}"
           class="bg-orange-600 hover:bg-orange-700 text-white font-medium px-5 py-3 rounded-lg cursor-pointer transition">
            + Novo pedido
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Pendentes</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">
                {{ $pedidos->where('status', 'pending')->count() }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Em preparação</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">
                {{ $pedidos->where('status', 'preparing')->count() }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Concluídos</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">
                {{ $pedidos->where('status', 'completed')->count() }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        @if($pedidos->isEmpty())
            <p class="text-gray-500">
                Ainda não existem pedidos cadastrados.
            </p>
        @else
            @php
                $formasPagamento = [
                    'dinheiro' => 'Dinheiro',
                    'pix' => 'PIX',
                    'cartao' => 'Cartão',
                ];
            @endphp

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b text-gray-500 text-sm">
                            <th class="py-3 px-2">Pedido</th>
                            <th class="py-3 px-2">Cliente</th>
                            <th class="py-3 px-2">Origem</th>
                            <th class="py-3 px-2">Pagamento</th>
                            <th class="py-3 px-2">Total</th>
                            <th class="py-3 px-2">Status</th>
                            <th class="py-3 px-2">Data</th>
                            <th class="py-3 px-2">Ação</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pedidos as $pedido)
                            <tr class="border-b last:border-0">
                                <td class="py-3 px-2 font-semibold">
                                    {{ $pedido->order_number }}
                                </td>

                                <td class="py-3 px-2">
                                    {{ $pedido->customer->name ?? 'Não identificado' }}
                                </td>

                                <td class="py-3 px-2">
                                    {{ $pedido->source === 'manual' ? 'Manual' : 'Digital' }}
                                </td>

                                <td class="py-3 px-2">
                                    {{ $formasPagamento[$pedido->payment_method] ?? 'Não informado' }}
                                </td>

                                <td class="py-3 px-2">
                                    R$ {{ number_format($pedido->total, 2, ',', '.') }}
                                </td>

                                <td class="py-3 px-2">
                                    @php
                                        $status = [
                                            'pending' => 'Pendente',
                                            'preparing' => 'Em preparação',
                                            'ready' => 'Pronto',
                                            'completed' => 'Concluído',
                                            'cancelled' => 'Cancelado',
                                        ];
                                    @endphp

                                    {{ $status[$pedido->status] ?? $pedido->status }}
                                </td>

                                <td class="py-3 px-2">
                                    {{ $pedido->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="py-3 px-2">
                                    <a href="{{ route('admin.pedidos.show', $pedido->id) }}"
                                       class="text-orange-600 hover:text-orange-800 font-medium cursor-pointer">
                                        Ver detalhes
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