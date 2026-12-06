@extends('layouts.app')

@section('title', 'Cardápio - FoodAVK')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Nosso Cardápio</h1>
                <p class="text-gray-500 mt-2">Escolha seus produtos favoritos.</p>
            </div>

            <a href="{{ route('carrinho.index') }}"
               class="bg-orange-600 text-white px-5 py-3 rounded-lg">
                Meu carrinho
            </a>
        </div>

        <div class="bg-white rounded-xl shadow p-8 text-center">
            <h2 class="text-xl font-semibold text-gray-700">
                Nosso cardápio estará disponível em breve.
            </h2>

            <p class="text-gray-500 mt-2">
                Os produtos cadastrados no restaurante aparecerão aqui.
            </p>
        </div>

        <div class="mt-6">
            <a href="{{ route('home') }}" class="text-orange-600 hover:underline">
                Voltar ao início
            </a>
        </div>
    </div>

</div>
@endsection