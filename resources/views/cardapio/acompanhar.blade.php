@extends('layouts.app')

@section('title', 'Acompanhar Pedido - FoodAVK')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">

    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            Acompanhar Pedido
        </h1>

        <p class="text-gray-500 mb-8">
            Consulte o andamento do seu pedido.
        </p>

        <div class="bg-white rounded-xl shadow p-8">
            <form>
                <label class="block text-gray-700 font-medium mb-2">
                    Número do pedido
                </label>

                <input
                    type="text"
                    placeholder="Digite o número do pedido"
                    class="w-full border border-gray-300 rounded-lg p-3 mb-4"
                >

                <button
                    type="button"
                    class="bg-orange-600 text-white px-6 py-3 rounded-lg"
                >
                    Consultar pedido
                </button>
            </form>

            <p class="text-gray-500 text-sm mt-6">
                O acompanhamento estará disponível quando o sistema de pedidos for implementado.
            </p>
        </div>

    </div>

</div>
@endsection