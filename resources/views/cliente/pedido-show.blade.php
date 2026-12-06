@extends('layouts.cliente')

@section('cliente-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detalhes do Pedido</h2>
        <p class="text-gray-600 mt-1">
            Confira os produtos e o andamento do seu pedido.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Informações do pedido
        </h3>

        <p class="text-gray-600 mb-3">Número: Aguardando implementação</p>
        <p class="text-gray-600 mb-3">Data: Não informada</p>
        <p class="text-gray-600">Status: Aguardando confirmação</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Produtos
        </h3>

        <p class="text-gray-500">
            Os produtos do pedido aparecerão aqui.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Resumo
        </h3>

        <p class="text-gray-600 mb-2">Subtotal: R$ 0,00</p>

        <div class="border-t pt-4 mt-4">
            <p class="text-xl font-bold text-gray-800">Total: R$ 0,00</p>
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('cliente.pedidos') }}"
            class="border px-5 py-2 rounded-lg inline-block">
            Voltar aos meus pedidos
        </a>
    </div>
@endsection