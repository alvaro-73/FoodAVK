@extends('layouts.cliente')

@section('cliente-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Meus Pedidos</h2>
        <p class="text-gray-600 mt-1">
            Consulte seu histórico e acompanhe seus pedidos.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-8 text-center">
        <h3 class="text-xl font-semibold text-gray-700">
            Nenhum pedido encontrado.
        </h3>

        <p class="text-gray-500 mt-2">
            Quando você realizar um pedido, ele aparecerá aqui.
        </p>

        <a href="{{ route('cardapio.index') }}"
            class="inline-block mt-6 bg-orange-600 text-white px-6 py-3 rounded-lg">
            Acessar cardápio
        </a>
    </div>

    <div class="mt-6">
        <a href="{{ route('cliente.index') }}"
            class="text-orange-600 hover:underline">
            Voltar à minha conta
        </a>
    </div>
@endsection