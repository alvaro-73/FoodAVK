@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detalhes do Pedido</h2>
        <p class="text-gray-600 mt-1">
            Consulte todas as informações do pedido.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Informações gerais
            </h3>

            <p class="text-gray-600 mb-3">
                Número: <strong>Será gerado pelo sistema</strong>
            </p>

            <p class="text-gray-600 mb-3">
                Cliente: <strong>Não informado</strong>
            </p>

            <p class="text-gray-600 mb-3">
                Data: <strong>Não informada</strong>
            </p>

            <p class="text-gray-600">
                Status: <strong>Aguardando implementação</strong>
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Resumo financeiro
            </h3>

            <p class="text-gray-600 mb-3">Subtotal: R$ 0,00</p>
            <p class="text-gray-600 mb-3">Descontos: R$ 0,00</p>

            <div class="border-t pt-4 mt-4">
                <p class="text-xl font-bold text-gray-800">
                    Total: R$ 0,00
                </p>
            </div>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6 mt-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Produtos do pedido
        </h3>

        <p class="text-gray-500">
            Os produtos adicionados ao pedido aparecerão aqui.
        </p>
    </div>

    <div class="mt-6">
        <a href="{{ route('admin.pedidos.index') }}"
           class="border px-5 py-2 rounded-lg inline-block">
            Voltar aos pedidos
        </a>
    </div>
@endsection