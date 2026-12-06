@extends('layouts.app')

@section('title', 'Finalizar Pedido - FoodAVK')

@section('content')
<div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-4xl mx-auto">

        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            Finalizar Pedido
        </h1>

        <p class="text-gray-500 mb-8">
            Informe os dados necessários para concluir seu pedido.
        </p>

        <div class="bg-white rounded-xl shadow p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                Dados de entrega
            </h2>

            <form>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Endereço</label>
                    <input type="text" placeholder="Rua, número e bairro"
                        class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Complemento</label>
                    <input type="text" placeholder="Apartamento, referência etc."
                        class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Forma de recebimento</label>
                    <select class="w-full border rounded-lg p-3">
                        <option value="">Selecione</option>
                        <option value="delivery">Entrega</option>
                        <option value="pickup">Retirada no estabelecimento</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Observações</label>
                    <textarea rows="3" placeholder="Alguma orientação para o restaurante?"
                        class="w-full border rounded-lg p-3"></textarea>
                </div>

                <div class="border-t pt-5 mt-6">
                    <h3 class="font-semibold text-gray-800 mb-3">
                        Resumo do pedido
                    </h3>

                    <p class="text-gray-500">Os produtos do carrinho aparecerão aqui.</p>

                    <p class="text-xl font-bold text-gray-800 mt-4">
                        Total: R$ 0,00
                    </p>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="button"
                        class="bg-orange-600 text-white px-5 py-3 rounded-lg">
                        Confirmar pedido
                    </button>

                    <a href="{{ route('carrinho.index') }}"
                        class="border px-5 py-3 rounded-lg">
                        Voltar ao carrinho
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection