@extends('layouts.cliente')

@section('cliente-content')

    <div class="mb-8">
        <div class="bg-gradient-to-r from-orange-600 to-orange-500 rounded-2xl p-8 text-white shadow-lg">
            <span class="text-sm font-semibold uppercase tracking-wider text-orange-100">
                Área do cliente
            </span>

            <h2 class="text-3xl font-black mt-2">
                Minha Conta
            </h2>

            <p class="mt-3 text-orange-50">
                Bem-vindo ao FoodAVK! O que deseja fazer hoje?
            </p>

            <div class="mt-6">
                <a href="{{ route('cardapio.index') }}"
                   class="inline-flex items-center gap-2 bg-white text-orange-600 font-bold px-5 py-3 rounded-xl hover:bg-orange-50 transition shadow">
                    Explorar cardápio
                    <span>→</span>
                </a>
            </div>
        </div>
    </div>

    <div class="mb-5">
        <h3 class="text-xl font-bold text-gray-800">
            Acesso rápido
        </h3>
        <p class="text-gray-500 text-sm mt-1">
            Encontre facilmente os principais recursos da sua conta.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        {{-- Cardápio --}}
        <a href="{{ route('cardapio.index') }}"
           class="group bg-white border border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

            <div class="w-14 h-14 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center text-2xl group-hover:bg-orange-600 group-hover:text-white transition">
                🍔
            </div>

            <h4 class="font-bold text-gray-800 text-lg mt-5">
                Cardápio
            </h4>

            <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                Explore nossos produtos e escolha seus favoritos.
            </p>

            <div class="mt-5 text-orange-600 font-semibold text-sm flex items-center gap-2">
                Acessar cardápio <span>→</span>
            </div>
        </a>

        {{-- Carrinho --}}
        <a href="{{ route('carrinho.index') }}"
           class="group bg-white border border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

            <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center text-2xl group-hover:bg-blue-600 group-hover:text-white transition">
                🛒
            </div>

            <h4 class="font-bold text-gray-800 text-lg mt-5">
                Meu carrinho
            </h4>

            <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                Confira seus itens e finalize sua compra.
            </p>

            <div class="mt-5 text-blue-600 font-semibold text-sm flex items-center gap-2">
                Ver carrinho <span>→</span>
            </div>
        </a>

        {{-- Meus pedidos --}}
        <a href="{{ route('cliente.pedidos') }}"
           class="group bg-white border border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

            <div class="w-14 h-14 rounded-2xl bg-green-100 text-green-600 flex items-center justify-center text-2xl group-hover:bg-green-600 group-hover:text-white transition">
                📋
            </div>

            <h4 class="font-bold text-gray-800 text-lg mt-5">
                Meus pedidos
            </h4>

            <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                Consulte seu histórico e os detalhes das suas compras.
            </p>

            <div class="mt-5 text-green-600 font-semibold text-sm flex items-center gap-2">
                Consultar pedidos <span>→</span>
            </div>
        </a>

        {{-- Acompanhar pedido --}}
        <a href="{{ route('pedido.acompanhar') }}"
           class="group bg-white border border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">

            <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center text-2xl group-hover:bg-purple-600 group-hover:text-white transition">
                📦
            </div>

            <h4 class="font-bold text-gray-800 text-lg mt-5">
                Acompanhar pedido
            </h4>

            <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                Veja em que etapa está o seu pedido.
            </p>

            <div class="mt-5 text-purple-600 font-semibold text-sm flex items-center gap-2">
                Acompanhar agora <span>→</span>
            </div>
        </a>

    </div>

    <div class="mt-8 bg-orange-50 border border-orange-100 rounded-2xl p-5">
        <div class="flex items-start gap-3">
            <span class="text-2xl">💡</span>

            <div>
                <h4 class="font-bold text-gray-800">
                    Dica FoodAVK
                </h4>

                <p class="text-sm text-gray-600 mt-1">
                    Faça seu pedido pelo cardápio digital e acompanhe todas as atualizações pela sua conta.
                </p>
            </div>
        </div>
    </div>

@endsection