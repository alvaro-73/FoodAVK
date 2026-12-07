@extends('layouts.app')

@section('title', 'Finalizar Pedido - FoodAVK')

@section('content')

@php
    $clienteLogado = auth()->user()?->customer;
@endphp

<div class="min-h-screen bg-slate-50 px-5 py-12">

    <div class="mx-auto max-w-5xl">

        <a href="{{ route('cardapio.index') }}"
            class="text-sm font-semibold text-orange-600 hover:underline">
            ← Voltar ao cardápio
        </a>

        <div class="mb-8 mt-6">
            <span class="text-sm font-bold uppercase tracking-widest text-orange-600">
                Última etapa
            </span>

            <h1 class="mt-2 text-3xl font-black text-slate-900">
                Finalizar pedido
            </h1>

            <p class="mt-2 text-slate-500">
                Informe seus dados para concluir sua compra.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold">Não foi possível finalizar o pedido:</p>

                <ul class="mt-2 list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl bg-red-50 p-4 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('pedido.store') }}" method="POST"
            class="grid gap-8 lg:grid-cols-3">

            @csrf

            {{-- DADOS DO CLIENTE --}}
            <div class="space-y-6 lg:col-span-2">

                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <h2 class="text-xl font-black text-slate-900">
                        Seus dados
                    </h2>

                    @auth
                        <p class="mt-2 text-sm text-green-700">
                            Seus dados da conta foram preenchidos automaticamente.
                        </p>
                    @endauth

                    <div class="mt-6 grid gap-5 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Nome completo *
                            </label>

                            <input type="text"
                                name="name"
                                value="{{ old('name', auth()->user()?->name) }}"
                                required
                                maxlength="150"
                                placeholder="Digite seu nome"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Telefone / WhatsApp *
                            </label>

                            <input type="tel"
                                name="phone"
                                value="{{ old('phone', $clienteLogado?->phone) }}"
                                required
                                maxlength="20"
                                placeholder="(85) 99999-9999"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                        </div>

                    </div>

                </section>

                {{-- RECEBIMENTO --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <h2 class="text-xl font-black text-slate-900">
                        Como deseja receber?
                    </h2>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">

                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-orange-500">

                            <input type="radio"
                                name="fulfillment_type"
                                value="delivery"
                                {{ old('fulfillment_type', 'delivery') === 'delivery' ? 'checked' : '' }}
                                onchange="atualizarRecebimento()"
                                class="h-5 w-5 accent-orange-600">

                            <div>
                                <span class="block font-bold text-slate-800">
                                    🚚 Entrega
                                </span>

                                <span class="text-sm text-slate-500">
                                    Receba no seu endereço
                                </span>
                            </div>

                        </label>

                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-orange-500">

                            <input type="radio"
                                name="fulfillment_type"
                                value="pickup"
                                {{ old('fulfillment_type') === 'pickup' ? 'checked' : '' }}
                                onchange="atualizarRecebimento()"
                                class="h-5 w-5 accent-orange-600">

                            <div>
                                <span class="block font-bold text-slate-800">
                                    🏪 Retirada
                                </span>

                                <span class="text-sm text-slate-500">
                                    Retire no estabelecimento
                                </span>
                            </div>

                        </label>

                    </div>

                    {{-- ENDEREÇO --}}
                    <div id="delivery-fields" class="mt-6 space-y-5">

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Endereço completo *
                            </label>

                            <textarea name="delivery_address"
                                id="delivery_address"
                                rows="3"
                                maxlength="2000"
                                placeholder="Rua, número, bairro e cidade"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">{{ old('delivery_address', $clienteLogado?->address) }}</textarea>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Complemento / Referência
                            </label>

                            <input type="text"
                                name="delivery_complement"
                                maxlength="255"
                                value="{{ old('delivery_complement') }}"
                                placeholder="Ex.: próximo à praça"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
                        </div>

                    </div>

                </section>

                {{-- FORMA DE PAGAMENTO --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <h2 class="text-xl font-black text-slate-900">
                        Forma de pagamento
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Como deseja pagar seu pedido?
                    </p>

                    <div class="mt-5 grid gap-4 sm:grid-cols-3">

                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-orange-500">

                            <input type="radio"
                                name="payment_method"
                                value="dinheiro"
                                {{ old('payment_method') === 'dinheiro' ? 'checked' : '' }}
                                required
                                class="h-5 w-5 accent-orange-600">

                            <span class="font-bold text-slate-800">
                                💵 Dinheiro
                            </span>

                        </label>

                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-orange-500">

                            <input type="radio"
                                name="payment_method"
                                value="pix"
                                {{ old('payment_method') === 'pix' ? 'checked' : '' }}
                                required
                                class="h-5 w-5 accent-orange-600">

                            <span class="font-bold text-slate-800">
                                PIX
                            </span>

                        </label>

                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-orange-500">

                            <input type="radio"
                                name="payment_method"
                                value="cartao"
                                {{ old('payment_method') === 'cartao' ? 'checked' : '' }}
                                required
                                class="h-5 w-5 accent-orange-600">

                            <span class="font-bold text-slate-800">
                                💳 Cartão
                            </span>

                        </label>

                    </div>

                    @error('payment_method')
                        <p class="mt-3 text-sm font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </section>

                {{-- OBSERVAÇÕES --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <h2 class="text-xl font-black text-slate-900">
                        Observações
                    </h2>

                    <textarea name="notes"
                        rows="3"
                        maxlength="2000"
                        placeholder="Alguma informação adicional sobre seu pedido?"
                        class="mt-5 w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100">{{ old('notes') }}</textarea>

                </section>

            </div>

            {{-- RESUMO DO PEDIDO --}}
            <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h2 class="text-xl font-black text-slate-900">
                    Seu pedido
                </h2>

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

                <div class="mt-5 space-y-4">

                    @foreach($carrinho as $id => $quantidade)

                        @php
                            $produto = $produtos->get((int) $id);

                            if (!$produto) {
                                continue;
                            }

                            $totalItem = (float) $produto->price * (int) $quantidade;
                            $subtotal += $totalItem;
                        @endphp

                        <div class="flex justify-between gap-3 text-sm">

                            <div>
                                <p class="font-bold text-slate-800">
                                    {{ $produto->name }}
                                </p>

                                <p class="text-slate-500">
                                    {{ $quantidade }} unidade(s)
                                </p>
                            </div>

                            <span class="font-bold text-slate-800">
                                R$ {{ number_format($totalItem, 2, ',', '.') }}
                            </span>

                        </div>

                    @endforeach

                </div>

                <div class="my-5 border-t border-slate-200"></div>

                <div class="flex justify-between text-lg font-black">
                    <span>Total</span>

                    <span class="text-orange-600">
                        R$ {{ number_format($subtotal, 2, ',', '.') }}
                    </span>
                </div>

                <p class="mt-3 text-xs leading-5 text-slate-500">
                    O valor será confirmado com base nos preços atuais dos produtos.
                </p>

                <button type="submit"
                    class="mt-7 w-full rounded-xl bg-orange-600 px-5 py-4 font-bold text-white transition hover:bg-orange-700">
                    Confirmar pedido
                </button>

                <p class="mt-4 text-center text-xs text-slate-400">
                    Seu pedido será enviado ao restaurante para confirmação.
                </p>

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

    atualizarRecebimento();
</script>

@endsection
