@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Novo pedido</h2>
        <p class="text-gray-600 mt-1">Registre um pedido manualmente no restaurante.</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-700 rounded-lg p-4 mb-6">
            <p class="font-semibold mb-2">Verifique os seguintes campos:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pedidos.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                {{-- Cliente --}}
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Informações do cliente
                    </h3>

                    <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Cliente
                    </label>

                    <select name="customer_id" id="customer_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:outline-none">
                        <option value="">Cliente não informado</option>

                        @foreach ($clientes as $cliente)
                            <option value="{{ $cliente->id }}"
                                {{ old('customer_id') == $cliente->id ? 'selected' : '' }}>
                                {{ $cliente->name }}
                            </option>
                        @endforeach
                    </select>

                    @if ($clientes->isEmpty())
                        <p class="text-sm text-gray-500 mt-2">
                            Nenhum cliente cadastrado. Você pode registrar o pedido sem selecionar um cliente.
                        </p>
                    @endif
                </div>

                {{-- Produtos --}}
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Produtos do pedido
                    </h3>

                    <div id="itens-container" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 item-pedido">
                            <div class="sm:col-span-7">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Produto
                                </label>

                                <select name="items[0][product_id]"
                                        class="produto-select w-full border border-gray-300 rounded-lg px-3 py-3"
                                        required>
                                    <option value="">Selecione um produto</option>

                                    @foreach ($produtos as $produto)
                                        <option value="{{ $produto->id }}"
                                                data-preco="{{ $produto->price }}">
                                            {{ $produto->name }} -
                                            R$ {{ number_format($produto->price, 2, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-3">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Quantidade
                                </label>

                                <input type="number"
                                       name="items[0][quantity]"
                                       class="quantidade-input w-full border border-gray-300 rounded-lg px-3 py-3"
                                       min="1"
                                       value="1"
                                       required>
                            </div>

                            <div class="sm:col-span-2 flex items-end">
                                <button type="button"
                                        class="remover-item w-full bg-red-100 hover:bg-red-200 text-red-700 rounded-lg px-3 py-3 cursor-pointer">
                                    Remover
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="adicionar-item"
                            class="mt-5 bg-orange-100 hover:bg-orange-200 text-orange-700 px-4 py-2 rounded-lg cursor-pointer">
                        + Adicionar produto
                    </button>
                </div>

                {{-- Observações --}}
                <div class="bg-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Observações
                    </h3>

                    <textarea name="notes" rows="4"
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:outline-none"
                              placeholder="Observações sobre o pedido...">{{ old('notes') }}</textarea>
                </div>
            </div>

            {{-- Resumo --}}
            <div>
                <div class="bg-white rounded-xl shadow p-6 sticky top-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-5">
                        Resumo do pedido
                    </h3>

                    <div class="flex justify-between text-gray-600 mb-3">
                        <span>Subtotal</span>
                        <span id="subtotal">R$ 0,00</span>
                    </div>

                    <div class="border-t border-gray-200 pt-4 flex justify-between text-lg font-bold text-gray-800">
                        <span>Total</span>
                        <span id="total">R$ 0,00</span>
                    </div>

                    <button type="submit"
                            class="w-full mt-6 bg-orange-600 hover:bg-orange-700 text-white py-3 rounded-lg font-semibold cursor-pointer">
                        Registrar pedido
                    </button>

                    <a href="{{ route('admin.pedidos.index') }}"
                       class="block text-center text-gray-600 hover:text-gray-800 mt-4 cursor-pointer">
                        Cancelar
                    </a>
                </div>
            </div>

        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('itens-container');
            const adicionar = document.getElementById('adicionar-item');

            let contador = 1;

            function formatarMoeda(valor) {
                return valor.toLocaleString('pt-BR', {
                    style: 'currency',
                    currency: 'BRL'
                });
            }

            function calcularTotal() {
                let total = 0;

                container.querySelectorAll('.item-pedido').forEach(item => {
                    const produto = item.querySelector('.produto-select');
                    const quantidade = item.querySelector('.quantidade-input');

                    const preco = Number(
                        produto.selectedOptions[0]?.dataset.preco || 0
                    );

                    const qtd = Math.max(0, Number(quantidade.value) || 0);

                    total += preco * qtd;
                });

                document.getElementById('subtotal').textContent = formatarMoeda(total);
                document.getElementById('total').textContent = formatarMoeda(total);
            }

            function atualizarEventos(item) {
                item.querySelector('.produto-select')
                    .addEventListener('change', calcularTotal);

                item.querySelector('.quantidade-input')
                    .addEventListener('input', calcularTotal);

                item.querySelector('.remover-item')
                    .addEventListener('click', function () {
                        if (container.querySelectorAll('.item-pedido').length > 1) {
                            item.remove();
                            calcularTotal();
                        }
                    });
            }

            adicionar.addEventListener('click', function () {
                const primeiroItem = container.querySelector('.item-pedido');
                const novoItem = primeiroItem.cloneNode(true);

                novoItem.querySelector('.produto-select').name =
                    `items[${contador}][product_id]`;

                novoItem.querySelector('.produto-select').selectedIndex = 0;

                novoItem.querySelector('.quantidade-input').name =
                    `items[${contador}][quantity]`;

                novoItem.querySelector('.quantidade-input').value = 1;

                container.appendChild(novoItem);

                atualizarEventos(novoItem);

                contador++;
                calcularTotal();
            });

            container.querySelectorAll('.item-pedido').forEach(atualizarEventos);

            calcularTotal();
        });
    </script>
@endsection
