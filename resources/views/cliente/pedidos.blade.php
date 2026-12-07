@extends('layouts.cliente')

@section('cliente-content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Meus Pedidos</h2>
    <p class="text-gray-600 mt-1">
        Consulte seu histórico e acompanhe seus pedidos.
    </p>
</div>

@forelse ($pedidos as $pedido)

    <div class="bg-white rounded-xl shadow p-6 mb-5">

        <div class="flex flex-wrap justify-between items-start gap-4 mb-5">

            <div>
                <h3 class="text-lg font-bold text-gray-800">
                    Pedido #{{ $pedido->order_number }}
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $pedido->created_at->format('d/m/Y \à\s H:i') }}
                </p>
            </div>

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

            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusAtual[1] }}">
                {{ $statusAtual[0] }}
            </span>

        </div>

        <div class="border-t border-gray-100 pt-4">

            <h4 class="font-semibold text-gray-700 mb-3">
                Produtos
            </h4>

            <div class="space-y-2">

                @foreach ($pedido->items as $item)
                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-gray-600">
                            {{ $item->quantity }}x {{ $item->product_name }}
                        </span>

                        <span class="font-medium text-gray-800">
                            R$ {{ number_format((float) $item->subtotal, 2, ',', '.') }}
                        </span>
                    </div>
                @endforeach

            </div>

        </div>

        <div class="border-t border-gray-100 mt-4 pt-4 flex flex-wrap justify-between items-center gap-4">

            <div>
                <p class="text-sm text-gray-500">Total do pedido</p>

                <p class="text-xl font-bold text-gray-800">
                    R$ {{ number_format((float) $pedido->total, 2, ',', '.') }}
                </p>
            </div>

            <a href="{{ route('cliente.pedido-show', $pedido->id) }}"
                class="inline-block bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-lg transition">
                Ver detalhes
            </a>

        </div>

    </div>

@empty

    <div class="bg-white rounded-xl shadow p-8 text-center">

        <h3 class="text-xl font-semibold text-gray-700">
            Nenhum pedido encontrado.
        </h3>

        <p class="text-gray-500 mt-2">
            Quando você realizar um pedido logado em sua conta, ele aparecerá aqui.
        </p>

        <a href="{{ route('cardapio.index') }}"
            class="inline-block mt-6 bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg transition">
            Acessar cardápio
        </a>

    </div>

@endforelse

@if ($pedidos instanceof \Illuminate\Contracts\Pagination\Paginator)
    <div class="mt-6">
        {{ $pedidos->links() }}
    </div>
@endif

<div class="mt-6">
    <a href="{{ route('cliente.index') }}"
        class="text-orange-600 hover:underline">
        Voltar à minha conta
    </a>
</div>

@endsection
