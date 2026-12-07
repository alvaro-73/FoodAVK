@extends('layouts.cliente')

@section('cliente-content')

@php
    $status = [
        'pending' => ['Pendente', 'bg-yellow-100 text-yellow-800'],
        'preparing' => ['Em preparação', 'bg-blue-100 text-blue-800'],
        'ready' => ['Pronto', 'bg-purple-100 text-purple-800'],
        'completed' => ['Concluído', 'bg-green-100 text-green-800'],
        'cancelled' => ['Cancelado', 'bg-red-100 text-red-800'],
    ];

    $statusAtual = $status[$pedido->status] ?? ['Indefinido', 'bg-gray-100 text-gray-700'];
@endphp

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Detalhes do Pedido</h2>
    <p class="text-gray-600 mt-1">
        Confira os produtos e o andamento do seu pedido.
    </p>
</div>

<div class="bg-white rounded-xl shadow p-6 mb-6">

    <div class="flex flex-wrap justify-between items-center gap-3 mb-5">

        <h3 class="text-lg font-bold text-gray-800">
            Pedido #{{ $pedido->order_number }}
        </h3>

        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusAtual[1] }}">
            {{ $statusAtual[0] }}
        </span>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <p class="text-sm text-gray-500">Data do pedido</p>
            <p class="font-medium text-gray-800">
                {{ $pedido->created_at->format('d/m/Y H:i') }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Tipo de atendimento</p>
            <p class="font-medium text-gray-800">
                {{ $pedido->fulfillment_type === 'pickup' ? 'Retirada no local' : 'Entrega' }}
            </p>
        </div>

        @if ($pedido->fulfillment_type === 'delivery')
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Endereço de entrega</p>
                <p class="font-medium text-gray-800">
                    {{ $pedido->delivery_address }}
                </p>

                @if ($pedido->delivery_complement)
                    <p class="text-sm text-gray-600 mt-1">
                        Complemento: {{ $pedido->delivery_complement }}
                    </p>
                @endif
            </div>
        @endif

        @if ($pedido->notes)
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Observações</p>
                <p class="font-medium text-gray-800">
                    {{ $pedido->notes }}
                </p>
            </div>
        @endif

    </div>

</div>

<div class="bg-white rounded-xl shadow p-6 mb-6">

    <h3 class="text-lg font-semibold text-gray-800 mb-5">
        Produtos do pedido
    </h3>

    <div class="space-y-4">

        @foreach ($pedido->items as $item)
            <div class="flex justify-between items-center gap-4 border-b pb-4">

                <div>
                    <p class="font-semibold text-gray-800">
                        {{ $item->product_name }}
                    </p>

                    <p class="text-sm text-gray-500">
                        {{ $item->quantity }} unidade(s) ×
                        R$ {{ number_format((float) $item->unit_price, 2, ',', '.') }}
                    </p>
                </div>

                <p class="font-semibold text-gray-800">
                    R$ {{ number_format((float) $item->subtotal, 2, ',', '.') }}
                </p>

            </div>
        @endforeach

    </div>

</div>

<div class="bg-white rounded-xl shadow p-6">

    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        Resumo financeiro
    </h3>

    <div class="flex justify-between mb-3 text-gray-600">
        <span>Subtotal</span>
        <span>
            R$ {{ number_format((float) $pedido->subtotal, 2, ',', '.') }}
        </span>
    </div>

    <div class="border-t pt-4 mt-4 flex justify-between items-center">
        <span class="text-lg font-bold text-gray-800">Total</span>

        <span class="text-2xl font-bold text-orange-600">
            R$ {{ number_format((float) $pedido->total, 2, ',', '.') }}
        </span>
    </div>

</div>

<div class="mt-6">
    <a href="{{ route('cliente.pedidos') }}"
        class="inline-block border border-gray-300 hover:bg-gray-100 px-5 py-2 rounded-lg transition">
        Voltar aos meus pedidos
    </a>
</div>

@endsection
