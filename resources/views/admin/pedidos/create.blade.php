@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Novo Pedido</h2>
        <p class="text-gray-600 mt-1">
            Registre manualmente um pedido no sistema.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-3xl">
        <form>
            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Cliente</label>
                <select class="w-full border rounded-lg p-3">
                    <option value="">Selecione um cliente</option>
                </select>
            </div>

            <div class="border-t pt-5">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Produtos do pedido
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Produto</label>
                        <select class="w-full border rounded-lg p-3">
                            <option value="">Selecione um produto</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 mb-2">Quantidade</label>
                        <input type="number" min="1" value="1"
                            class="w-full border rounded-lg p-3">
                    </div>
                </div>

                <p class="text-sm text-gray-500">
                    Depois vamos permitir adicionar vários produtos e calcular o total automaticamente.
                </p>
            </div>

            <div class="mt-6">
                <label class="block text-gray-700 mb-2">Observações</label>
                <textarea rows="3"
                    placeholder="Observações sobre o pedido"
                    class="w-full border rounded-lg p-3"></textarea>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="button"
                    class="bg-orange-600 text-white px-5 py-2 rounded-lg">
                    Registrar pedido
                </button>

                <a href="{{ route('admin.pedidos.index') }}"
                    class="border px-5 py-2 rounded-lg">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
@endsection