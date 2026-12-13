
@extends('layouts.app')

@section('title', 'Finalizar Pedido - FoodAVK')

@section('content')

@php
    $clienteLogado = auth()->user()?->customer;
@endphp

<div class="min-h-screen bg-[#FAF7F4] px-4 py-10 sm:px-6">

    <div class="mx-auto max-w-6xl">

        <a href="{{ route('cardapio.index') }}"
            class="inline-flex items-center gap-2 text-sm font-bold text-[#600707] transition hover:text-[#B51219]">
            <span>←</span> Voltar ao cardápio
        </a>

        <div class="mb-9 mt-7">
            <span class="inline-block rounded-full bg-[#F4E5E2] px-4 py-2 text-xs font-black uppercase tracking-wider text-[#8D1717]">
                Última etapa da compra
            </span>

            <h1 class="mt-4 text-3xl font-black tracking-tight text-[#3D1717] sm:text-4xl">
                Finalizar pedido
            </h1>

            <p class="mt-2 text-sm text-gray-500 sm:text-base">
                Confira seus dados e escolha como deseja receber seu pedido.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
                <p class="font-bold">Não foi possível finalizar o pedido:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('pedido.store') }}" method="POST"
            class="grid items-start gap-7 lg:grid-cols-3">

            @csrf

            <div class="space-y-6 lg:col-span-2">

                {{-- DADOS DO CLIENTE --}}
                <section class="rounded-3xl border border-[#EDE3DC] bg-white p-5 shadow-sm sm:p-7">

                    <div class="mb-6 flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F6E9E5] text-xl">
                            👤
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-[#3D1717]">Seus dados</h2>
                            <p class="text-sm text-gray-500">Informações para identificar seu pedido.</p>
                        </div>
                    </div>

                    @auth
                        <div class="mb-5 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">
                            ✓ Seus dados da conta foram preenchidos automaticamente.
                        </div>
                    @endauth

                    <div class="grid gap-5 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label class="mb-2 block text-sm font-bold text-gray-700">Nome completo *</label>
                            <input type="text" name="name"
                                value="{{ old('name', auth()->user()?->name) }}"
                                required maxlength="150"
                                placeholder="Digite seu nome completo"
                                class="w-full rounded-xl border border-gray-200 bg-[#FFFCFA] px-4 py-3 outline-none transition focus:border-[#8D1717] focus:ring-2 focus:ring-[#F4E5E2]">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-2 block text-sm font-bold text-gray-700">Telefone / WhatsApp *</label>
                            <input type="tel" name="phone"
                                value="{{ old('phone', $clienteLogado?->phone) }}"
                                required maxlength="20"
                                placeholder="(85) 99999-9999"
                                class="w-full rounded-xl border border-gray-200 bg-[#FFFCFA] px-4 py-3 outline-none transition focus:border-[#8D1717] focus:ring-2 focus:ring-[#F4E5E2]">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </section>

                {{-- RECEBIMENTO --}}
                <section class="rounded-3xl border border-[#EDE3DC] bg-white p-5 shadow-sm sm:p-7">

                    <div class="mb-6 flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F6E9E5] text-xl">
                            🛵
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-[#3D1717]">Como deseja receber?</h2>
                            <p class="text-sm text-gray-500">Escolha a opção mais conveniente.</p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">

                        <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-[#EDE3DC] bg-[#FFFCFA] p-5 transition hover:border-[#8D1717]">
                            <input type="radio" name="fulfillment_type" value="delivery"
                                {{ old('fulfillment_type', 'delivery') === 'delivery' ? 'checked' : '' }}
                                onchange="atualizarRecebimento()"
                                class="h-5 w-5 accent-[#600707]">

                            <div>
                                <span class="block font-black text-[#3D1717]">🚚 Entrega</span>
                                <span class="mt-1 block text-sm text-gray-500">Receba no seu endereço.</span>
                            </div>
                        </label>

                        <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-[#EDE3DC] bg-[#FFFCFA] p-5 transition hover:border-[#8D1717]">
                            <input type="radio" name="fulfillment_type" value="pickup"
                                {{ old('fulfillment_type') === 'pickup' ? 'checked' : '' }}
                                onchange="atualizarRecebimento()"
                                class="h-5 w-5 accent-[#600707]">

                            <div>
                                <span class="block font-black text-[#3D1717]">🏪 Retirada</span>
                                <span class="mt-1 block text-sm text-gray-500">Retire no estabelecimento.</span>
                            </div>
                        </label>

                    </div>

                    <div id="delivery-fields" class="mt-6 space-y-5">

                        <div>
                            <label class="mb-2 block text-sm font-bold text-gray-700">Endereço completo *</label>
                            <textarea name="delivery_address" id="delivery_address"
                                rows="3" maxlength="2000"
                                placeholder="Rua, número, bairro e cidade"
                                class="w-full rounded-xl border border-gray-200 bg-[#FFFCFA] px-4 py-3 outline-none transition focus:border-[#8D1717] focus:ring-2 focus:ring-[#F4E5E2]">{{ old('delivery_address', $clienteLogado?->address) }}</textarea>
                            @error('delivery_address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-gray-700">Complemento / Referência</label>
                            <input type="text" name="delivery_complement"
                                maxlength="255"
                                value="{{ old('delivery_complement') }}"
                                placeholder="Ex.: próximo à praça"
                                class="w-full rounded-xl border border-gray-200 bg-[#FFFCFA] px-4 py-3 outline-none transition focus:border-[#8D1717] focus:ring-2 focus:ring-[#F4E5E2]">
                        </div>

                    </div>
                </section>

                {{-- PAGAMENTO --}}
                <section class="rounded-3xl border border-[#EDE3DC] bg-white p-5 shadow-sm sm:p-7">

                    <div class="mb-6 flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F6E9E5] text-xl">
                            💳
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-[#3D1717]">Forma de pagamento</h2>
                            <p class="text-sm text-gray-500">Selecione como deseja pagar.</p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">

                        @foreach([
                            'dinheiro' => ['💵', 'Dinheiro'],
                            'pix' => ['📱', 'PIX'],
                            'cartao' => ['💳', 'Cartão']
                        ] as $valor => $dados)

                            <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-[#EDE3DC] bg-[#FFFCFA] p-4 transition hover:border-[#8D1717]">
                                <input type="radio" name="payment_method"
                                    value="{{ $valor }}"
                                    {{ old('payment_method') === $valor ? 'checked' : '' }}
                                    required
                                    class="h-5 w-5 accent-[#600707]">
                                <span class="text-lg">{{ $dados[0] }}</span>
                                <span class="font-bold text-[#3D1717]">{{ $dados[1] }}</span>
                            </label>

                        @endforeach

                    </div>

                    @error('payment_method')
                        <p class="mt-3 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </section>

                {{-- OBSERVAÇÕES --}}
                <section class="rounded-3xl border border-[#EDE3DC] bg-white p-5 shadow-sm sm:p-7">

                    <div class="mb-5 flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F6E9E5] text-xl">
                            📝
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-[#3D1717]">Observações</h2>
                            <p class="text-sm text-gray-500">Alguma informação adicional?</p>
                        </div>
                    </div>

                    <textarea name="notes" rows="3" maxlength="2000"
                        placeholder="Escreva aqui suas observações..."
                        class="w-full rounded-xl border border-gray-200 bg-[#FFFCFA] px-4 py-3 outline-none transition focus:border-[#8D1717] focus:ring-2 focus:ring-[#F4E5E2]">{{ old('notes') }}</textarea>
                </section>

            </div>

            {{-- RESUMO --}}
            <aside class="h-fit rounded-3xl border border-[#EDE3DC] bg-white p-6 shadow-sm lg:sticky lg:top-6">

                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F6E9E5] text-xl">
                        🛍️
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-[#3D1717]">Seu pedido</h2>
                        <p class="text-xs text-gray-500">Resumo da sua compra</p>
                    </div>
                </div>

                @php
                    $carrinho = session()->get('foodavk_cart', []);
                    $ids = array_map('intval', array_keys($carrinho));

                    $produtos = \App\Models\Product::whereIn('id', $ids)
                        ->where('active', true)
                        ->whereHas('category', function ($query) {
                            $query->where('active', true);
                        })
                        ->get()
                        ->keyBy('id');

                    $subtotal = 0;
                @endphp

                <div class="space-y-4">

                    @foreach($carrinho as $id => $quantidade)

                        @php
                            $produto = $produtos->get((int) $id);

                            if (!$produto) {
                                continue;
                            }

                            $totalItem = (float) $produto->price * (int) $quantidade;
                            $subtotal += $totalItem;
                        @endphp

                        <div class="flex items-start justify-between gap-3 border-b border-dashed border-[#EDE3DC] pb-4">
                            <div>
                                <p class="font-bold text-[#3D1717]">{{ $produto->name }}</p>
                                <p class="mt-1 text-sm text-gray-500">{{ $quantidade }} unidade(s)</p>
                            </div>

                            <span class="whitespace-nowrap text-sm font-bold text-[#600707]">
                                R$ {{ number_format($totalItem, 2, ',', '.') }}
                            </span>
                        </div>

                    @endforeach

                    @if($produtos->isEmpty())
                        <p class="py-5 text-center text-sm text-gray-500">
                            Nenhum produto disponível no carrinho.
                        </p>
                    @endif

                </div>

                <div class="my-5 border-t border-[#EDE3DC]"></div>

                <div class="flex items-center justify-between">
                    <span class="font-bold text-gray-600">Total do pedido</span>
                    <span class="text-2xl font-black text-[#8D1717]">
                        R$ {{ number_format($subtotal, 2, ',', '.') }}
                    </span>
                </div>

                <div class="mt-5 rounded-xl bg-[#FAF7F4] p-4 text-xs leading-5 text-gray-500">
                    🔒 Confira seus dados antes de confirmar. O pedido será enviado ao restaurante.
                </div>

                <button type="submit"
                    class="mt-6 w-full rounded-xl bg-[#600707] px-5 py-4 font-black text-white shadow-lg shadow-[#600707]/15 transition hover:-translate-y-0.5 hover:bg-[#8D1717]">
                    Confirmar pedido →
                </button>

                <a href="{{ route('cardapio.index') }}"
                    class="mt-4 block text-center text-sm font-bold text-gray-500 transition hover:text-[#600707]">
                    Continuar comprando
                </a>

            </aside>

        </form>
    </div>
</div>

<script>
    function atualizarRecebimento() {
        const tipo = document.querySelector(
            'input[name="fulfillment_type"]:checked'
        )?.value;

        const campos = document.getElementById('delivery-fields');
        const endereco = document.getElementById('delivery_address');

        if (tipo === 'delivery') {
            campos.classList.remove('hidden');
            endereco.required = true;
        } else {
            campos.classList.add('hidden');
            endereco.required = false;
        }
    }

    document.addEventListener('DOMContentLoaded', atualizarRecebimento);
    atualizarRecebimento();
</script>

@endsection
