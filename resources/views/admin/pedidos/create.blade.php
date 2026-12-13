
@extends('layouts.admin')

@section('admin-content')

    {{-- Cabeçalho --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <span class="text-sm font-semibold text-red-800 uppercase tracking-wider">
                Gerenciamento
            </span>

            <h2 class="text-3xl font-bold text-gray-900 mt-1">
                Novo pedido
            </h2>

            <p class="text-gray-500 mt-2">
                Registre um pedido manualmente no restaurante.
            </p>
        </div>

        <a href="{{ route('admin.pedidos.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold px-5 py-3 rounded-xl transition">
            <span>←</span>
            Voltar aos pedidos
        </a>
    </div>

    {{-- Erros --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-5 mb-6">
            <div class="flex items-start gap-3">
                <span class="text-xl">⚠️</span>

                <div>
                    <p class="font-bold mb-2">Não foi possível registrar o pedido.</p>

                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.pedidos.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <div class="xl:col-span-2 space-y-6">

                {{-- Cliente --}}
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

                    <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-xl">
                            👤
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-gray-900">
                                Informações do cliente
                            </h3>

                            <p class="text-sm text-gray-500">
                                Selecione o cliente responsável pelo pedido.
                            </p>
                        </div>
                    </div>

                    <div class="p-6">
                        <label for="customer_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Cliente
                        </label>

                        <select name="customer_id"
                                id="customer_id"
                                class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 text-gray-700 focus:bg-white focus:border-[#800909] focus:ring-2 focus:ring-red-100 outline-none transition">

                            <option value="">Cliente não informado</option>

                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}"
                                    {{ old('customer_id') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->name }}
                                </option>
                            @endforeach

                        </select>

                        @if ($clientes->isEmpty())
                            <div class="mt-3 flex items-start gap-2 bg-amber-50 text-amber-800 rounded-xl p-3 text-sm">
                                <span>ℹ️</span>
                                <p>
                                    Nenhum cliente cadastrado. Você pode registrar o pedido sem selecionar um cliente.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Produtos --}}
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

                    <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-xl">
                            🛍️
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-gray-900">
                                Produtos do pedido
                            </h3>

                            <p class="text-sm text-gray-500">
                                Adicione os produtos e informe as quantidades.
                            </p>
                        </div>
                    </div>

                    <div class="p-6">

                        <div id="itens-container" class="space-y-4">

                            <div class="item-pedido bg-[#FAF7F4] border border-gray-100 rounded-xl p-4">

                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-sm font-bold text-[#600707]">
                                        Item do pedido
                                    </span>

                                    <span class="text-xs text-gray-400">
                                        Produto 01
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">

                                    <div class="sm:col-span-7">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Produto
                                        </label>

                                        <select name="items[0][product_id]"
                                                class="produto-select w-full border border-gray-200 bg-white rounded-xl px-3 py-3 text-gray-700 focus:border-[#800909] focus:ring-2 focus:ring-red-100 outline-none transition"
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
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Quantidade
                                        </label>

                                        <input type="number"
                                               name="items[0][quantity]"
                                               class="quantidade-input w-full border border-gray-200 bg-white rounded-xl px-3 py-3 text-gray-700 focus:border-[#800909] focus:ring-2 focus:ring-red-100 outline-none transition"
                                               min="1"
                                               value="1"
                                               required>
                                    </div>

                                    <div class="sm:col-span-2 flex items-end">
                                        <button type="button"
                                                class="remover-item w-full bg-red-50 hover:bg-red-100 text-red-700 font-semibold rounded-xl px-3 py-3 transition">
                                            Remover
                                        </button>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <button type="button"
                                id="adicionar-item"
                                class="mt-5 inline-flex items-center gap-2 bg-red-50 hover:bg-red-100 text-[#800909] font-semibold px-5 py-3 rounded-xl transition">
                            <span class="text-lg">+</span>
                            Adicionar produto
                        </button>

                    </div>
                </div>

                {{-- Observações --}}
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

                    <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-xl">
                            📝
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-gray-900">
                                Observações
                            </h3>

                            <p class="text-sm text-gray-500">
                                Adicione informações importantes sobre o pedido.
                            </p>
                        </div>
                    </div>

                    <div class="p-6">
                        <textarea name="notes"
                                  rows="4"
                                  class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 text-gray-700 focus:bg-white focus:border-[#800909] focus:ring-2 focus:ring-red-100 outline-none transition resize-y"
                                  placeholder="Observações sobre o pedido...">{{ old('notes') }}</textarea>
                    </div>

                </div>

            </div>

            {{-- Resumo --}}
            <div class="xl:col-span-1">

                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden xl:sticky xl:top-6">

                    <div class="bg-[#600707] text-white p-6">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center text-xl">
                                🧾
                            </div>

                            <div>
                                <h3 class="text-lg font-bold">
                                    Resumo do pedido
                                </h3>

                                <p class="text-sm text-red-100">
                                    Confira os valores antes de registrar.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">

                        <div class="flex justify-between text-gray-500 mb-4">
                            <span>Subtotal</span>
                            <span id="subtotal" class="font-semibold text-gray-800">
                                R$ 0,00
                            </span>
                        </div>

                        <div class="flex justify-between text-gray-500 mb-5">
                            <span>Quantidade de itens</span>
                            <span id="quantidade-total" class="font-semibold text-gray-800">
                                0
                            </span>
                        </div>

                        <div class="border-t border-dashed border-gray-200 pt-5">
                            <div class="flex justify-between items-center gap-3">
                                <span class="font-bold text-gray-800">
                                    Total
                                </span>

                                <span id="total" class="text-2xl font-bold text-[#600707]">
                                    R$ 0,00
                                </span>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full mt-7 bg-[#600707] hover:bg-[#800909] text-white py-4 rounded-xl font-bold shadow-sm transition duration-200">
                            Registrar pedido
                        </button>

                        <a href="{{ route('admin.pedidos.index') }}"
                           class="block text-center text-gray-500 hover:text-[#600707] font-medium mt-4 transition">
                            Cancelar e voltar
                        </a>

                    </div>

                    <div class="bg-[#FAF7F4] border-t border-gray-100 px-6 py-4">
                        <p class="text-xs text-gray-500 text-center">
                            Confira os produtos e as quantidades antes de finalizar o cadastro.
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </form>

    {{-- Cálculo automático --}}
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
                let quantidadeTotal = 0;

                container.querySelectorAll('.item-pedido').forEach(item => {
                    const produto = item.querySelector('.produto-select');
                    const quantidade = item.querySelector('.quantidade-input');

                    const preco = Number(
                        produto.selectedOptions[0]?.dataset.preco || 0
                    );

                    const qtd = Math.max(0, Number(quantidade.value) || 0);

                    total += preco * qtd;

                    if (produto.value) {
                        quantidadeTotal += qtd;
                    }
                });

                document.getElementById('subtotal').textContent = formatarMoeda(total);
                document.getElementById('total').textContent = formatarMoeda(total);
                document.getElementById('quantidade-total').textContent = quantidadeTotal;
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
