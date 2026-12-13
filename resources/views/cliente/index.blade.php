
@extends('layouts.cliente')

@section('cliente-content')

<div class="space-y-8">

    {{-- BOAS-VINDAS --}}
    <section class="relative overflow-hidden rounded-3xl bg-[#641E2B] p-7 sm:p-10 text-white shadow-lg">

        <div class="absolute -right-12 -top-16 w-56 h-56 rounded-full border-[30px] border-white/5"></div>
        <div class="absolute -right-10 -bottom-24 w-52 h-52 rounded-full bg-white/5"></div>

        <div class="relative z-10 max-w-2xl">

            <span class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-widest text-[#E8C8B9]">
                <span>✦</span> Área do cliente
            </span>

            <h2 class="text-3xl sm:text-4xl font-extrabold mt-4">
                Minha Conta
            </h2>

            <p class="mt-3 text-[#F1DDD5] text-base sm:text-lg leading-relaxed">
                Bem-vindo ao FoodAVK! Estamos aqui para tornar sua experiência mais prática e especial.
            </p>

            <a href="{{ route('cardapio.index') }}"
               class="inline-flex items-center gap-3 mt-7 bg-[#FFF9F0] text-[#641E2B] font-bold px-6 py-3.5 rounded-xl hover:bg-[#F1E2D3] hover:-translate-y-0.5 transition duration-300 shadow-md">
                <span>🍔</span>
                Explorar cardápio
                <span>→</span>
            </a>

        </div>
    </section>


    {{-- TÍTULO DAS OPÇÕES --}}
    <section>

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-6">

            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#9A6262]">
                    Tudo em um só lugar
                </span>

                <h3 class="text-2xl font-extrabold text-[#3D2525] mt-2">
                    Acesso rápido
                </h3>

                <p class="text-[#81766F] text-sm mt-2">
                    Escolha o que deseja acessar na sua conta.
                </p>
            </div>

            <span class="text-sm text-[#9A6262] font-medium">
                4 opções disponíveis
            </span>

        </div>


        {{-- CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            {{-- CARDÁPIO --}}
            <a href="{{ route('cardapio.index') }}"
               class="group bg-[#FFFCF6] border border-[#E8D9C9] rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-[#641E2B]/40 transition duration-300">

                <div class="w-14 h-14 rounded-2xl bg-[#F0DFD5] flex items-center justify-center text-3xl group-hover:bg-[#641E2B] transition duration-300">
                    🍔
                </div>

                <h4 class="font-bold text-[#4A2929] text-lg mt-5">
                    Cardápio
                </h4>

                <p class="text-[#81766F] text-sm mt-2 leading-relaxed">
                    Explore nossos produtos e escolha seus favoritos.
                </p>

                <div class="mt-6 pt-4 border-t border-[#EDE3D9] flex items-center justify-between text-[#641E2B] font-bold text-sm">
                    Acessar cardápio
                    <span class="text-xl group-hover:translate-x-1 transition">→</span>
                </div>
            </a>


            {{-- CARRINHO --}}
            <a href="{{ route('carrinho.index') }}"
               class="group bg-[#FFFCF6] border border-[#E8D9C9] rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-[#641E2B]/40 transition duration-300">

                <div class="w-14 h-14 rounded-2xl bg-[#F0DFD5] flex items-center justify-center text-3xl group-hover:bg-[#641E2B] transition duration-300">
                    🛒
                </div>

                <h4 class="font-bold text-[#4A2929] text-lg mt-5">
                    Meu carrinho
                </h4>

                <p class="text-[#81766F] text-sm mt-2 leading-relaxed">
                    Confira seus itens e finalize sua compra.
                </p>

                <div class="mt-6 pt-4 border-t border-[#EDE3D9] flex items-center justify-between text-[#641E2B] font-bold text-sm">
                    Ver carrinho
                    <span class="text-xl group-hover:translate-x-1 transition">→</span>
                </div>
            </a>


            {{-- MEUS PEDIDOS --}}
            <a href="{{ route('cliente.pedidos') }}"
               class="group bg-[#FFFCF6] border border-[#E8D9C9] rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-[#641E2B]/40 transition duration-300">

                <div class="w-14 h-14 rounded-2xl bg-[#F0DFD5] flex items-center justify-center text-3xl group-hover:bg-[#641E2B] transition duration-300">
                    📋
                </div>

                <h4 class="font-bold text-[#4A2929] text-lg mt-5">
                    Meus pedidos
                </h4>

                <p class="text-[#81766F] text-sm mt-2 leading-relaxed">
                    Consulte seu histórico e os detalhes das suas compras.
                </p>

                <div class="mt-6 pt-4 border-t border-[#EDE3D9] flex items-center justify-between text-[#641E2B] font-bold text-sm">
                    Consultar pedidos
                    <span class="text-xl group-hover:translate-x-1 transition">→</span>
                </div>
            </a>


            {{-- ACOMPANHAR PEDIDO --}}
            <a href="{{ route('pedido.acompanhar') }}"
               class="group bg-[#FFFCF6] border border-[#E8D9C9] rounded-2xl p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-[#641E2B]/40 transition duration-300">

                <div class="w-14 h-14 rounded-2xl bg-[#F0DFD5] flex items-center justify-center text-3xl group-hover:bg-[#641E2B] transition duration-300">
                    📦
                </div>

                <h4 class="font-bold text-[#4A2929] text-lg mt-5">
                    Acompanhar pedido
                </h4>

                <p class="text-[#81766F] text-sm mt-2 leading-relaxed">
                    Veja em que etapa está o seu pedido.
                </p>

                <div class="mt-6 pt-4 border-t border-[#EDE3D9] flex items-center justify-between text-[#641E2B] font-bold text-sm">
                    Acompanhar agora
                    <span class="text-xl group-hover:translate-x-1 transition">→</span>
                </div>
            </a>

        </div>

    </section>


    {{-- DICA FOODAVK --}}
    <section class="bg-[#F2E7D9] border border-[#E5D3C0] rounded-2xl p-6">

        <div class="flex items-start gap-4">

            <div class="w-12 h-12 shrink-0 rounded-xl bg-[#641E2B] text-white flex items-center justify-center text-2xl">
                💡
            </div>

            <div>
                <h4 class="font-bold text-[#4A2929] text-lg">
                    Dica FoodAVK
                </h4>

                <p class="text-sm text-[#75665D] mt-2 leading-relaxed">
                    Faça seu pedido pelo cardápio digital e acompanhe todas as atualizações diretamente pela sua conta.
                </p>
            </div>

        </div>

    </section>

</div>

@endsection
