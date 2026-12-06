@extends('layouts.cliente')

@section('cliente-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Minha Conta</h2>
        <p class="text-gray-600 mt-1">
            Bem-vindo ao FoodAVK!
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <a href="{{ route('cardapio.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-800">Cardápio</h3>
            <p class="text-gray-500 text-sm mt-2">Confira nossos produtos.</p>
        </a>

        <a href="{{ route('carrinho.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-800">Meu carrinho</h3>
            <p class="text-gray-500 text-sm mt-2">Confira seus itens.</p>
        </a>

        <a href="{{ route('pedido.acompanhar') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-800">Acompanhar pedido</h3>
            <p class="text-gray-500 text-sm mt-2">Veja o andamento do pedido.</p>
        </a>

    </div>
@endsection