@extends('layouts.app')

@section('title', 'Meu Carrinho - FoodAVK')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">

    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Meu Carrinho</h1>

        <p class="text-gray-500 mb-8">
            Confira seus produtos antes de finalizar o pedido.
        </p>

        <div class="bg-white rounded-xl shadow p-8 text-center">
            <h2 class="text-xl font-semibold text-gray-700">
                Seu carrinho está vazio.
            </h2>

            <p class="text-gray-500 mt-2">
                Adicione produtos do nosso cardápio para continuar.
            </p>

            <a href="{{ route('cardapio.index') }}"
               class="inline-block mt-6 bg-orange-600 text-white px-6 py-3 rounded-lg">
                Ver cardápio
            </a>
        </div>

    </div>

</div>
@endsection