
@extends('layouts.admin')

@section('admin-content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Pedidos</h2>
            <p class="text-gray-600 mt-1">Gerencie e acompanhe os pedidos do restaurante.</p>
        </div>

        <a href="{{ route('admin.pedidos.create') }}"
           class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg cursor-pointer text-center">
            + Novo pedido
        </a>
    </div>

    @php
        $pendentes = $pedidos->where('status', 'pending')->count();
        $preparando = $pedidos->where('status', 'preparing')->count();
        $concluidos = $pedidos->where('status', 'completed')->count();

        $statusNomes = [
            'pending' => 'Pendente',
            'preparing' => 'Em preparação',
            'ready' => 'Pronto',
            'completed' => 'Concluído',
            'cancelled' => 'Cancelado',
        ];

        $statusCores = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'preparing' => 'bg-blue-100 text-blue-800',
            'ready' => 'bg-green-100 text-green-800',
            'completed' => 'bg-gray-100 text-gray-800',
            'cancelled' => 'bg-red-100 text-red-800',
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Pendentes</p>
            <p class="text-2xl font-bold text-yellow-600 mt-2">{{ $pendentes }}</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Em preparação</p>
            <p class="text-2xl font-bold text-blue-600 mt-2">{{ $preparando }}</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Concluídos</p>
            <p class="text-2xl font-bold text-green-600 mt-2">{{ $concluidos }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Todos os pedidos</h3>
            <p class="text-sm text-gray-500 mt-1">
                {{ $pedidos->count() }} pedido(s) registrado(s).
            </p>
        </div>

        @if ($pedidos->isEmpty())
            <div class="p-8 text-center">
                <p class="text-gray-500">Ainda não existem pedidos cadastrados.</p>
                <p class="text-gray-400 text-sm mt-1">Os novos pedidos aparecerão aqui.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">Pedido</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">Cliente</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">Origem</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">Total</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">Status</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">Data</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @foreach ($pedidos as $pedido)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    #{{ $pedido->order_number }}
                                </td>

                                <td class="px-6 py-4 text-gray-700">
                                    {{ $pedido->customer?->name ?? 'Cliente não informado' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $pedido->source === 'digital' ? 'Digital' : 'Manual' }}
                                </td>

                                <td class="px-6 py-4 text-gray-700">
                                    R$ {{ number_format($pedido->total, 2, ',', '.') }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusCores[$pedido->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $statusNomes[$pedido->status] ?? 'Desconhecido' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-gray-600 text-sm">
                                    {{ $pedido->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.pedidos.show', $pedido->id) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium cursor-pointer">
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
