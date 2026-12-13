
@extends('layouts.app')

@section('title', 'Cardápio - FoodAVK')

@section('content')

<div class="min-h-screen bg-[#FAF7F4] text-gray-800">

    {{-- CABEÇALHO --}}
    <header class="sticky top-0 z-30 border-b border-[#EDE3DC] bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4">

            <a href="{{ route('cardapio.index') }}"
               class="text-2xl font-black tracking-tight text-[#600707]">
                FoodAVK<span class="text-[#B51219]">.</span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-semibold text-gray-600 md:flex">
                <a href="#inicio" class="transition hover:text-[#600707]">Início</a>
                <a href="#cardapio" class="transition hover:text-[#600707]">Cardápio</a>
                <a href="#sobre" class="transition hover:text-[#600707]">Sobre nós</a>

                <a href="{{ route('pedido.acompanhar') }}" class="transition hover:text-[#600707]">
                    Acompanhar pedido
                </a>

                @auth
                    <a href="{{ route('cliente.index') }}" class="transition hover:text-[#600707]">
                        Minha conta
                    </a>
                @else
                    <a href="{{ route('login') }}" class="transition hover:text-[#600707]">
                        Entrar
                    </a>
                @endauth
            </nav>

            <button onclick="abrirCarrinho()"
                class="relative flex shrink-0 items-center gap-2 rounded-xl bg-[#600707] px-4 py-3 text-sm font-bold text-white shadow-lg shadow-red-950/10 transition hover:bg-[#7b1010]">

                <span>Meu carrinho</span>
                <span class="text-lg">🛒</span>

                <span id="cart-count"
                    class="absolute -right-2 -top-2 flex h-6 min-w-6 items-center justify-center rounded-full bg-[#B51219] px-1 text-xs font-bold text-white">
                    {{ $carrinho['count'] }}
                </span>
            </button>

        </div>
    </header>

    {{-- BANNER PRINCIPAL --}}
    <section id="inicio" class="px-4 pt-8 sm:px-5">

        <div class="mx-auto grid max-w-7xl overflow-hidden rounded-3xl bg-[#600707] shadow-xl shadow-red-950/10 md:grid-cols-2">

            {{-- TEXTO --}}
            <div class="flex flex-col justify-center px-7 py-12 text-white sm:px-10 md:px-14 md:py-16">

                <span class="mb-5 w-fit rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-widest text-red-100">
                    Sabor e qualidade
                </span>

                <h1 class="text-4xl font-black leading-tight md:text-5xl">
                    O que você deseja
                    <span class="text-red-300">saborear hoje?</span>
                </h1>

                <p class="mt-5 max-w-md leading-7 text-red-100/80">
                    Bem-vindo ao cardápio digital oficial do FoodAVK.
                    Escolha seus pratos favoritos e faça seu pedido de maneira simples e rápida.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">

                    <a href="#cardapio"
                       class="rounded-xl bg-white px-6 py-4 font-bold text-[#600707] transition hover:bg-red-50">
                        Explorar cardápio
                    </a>

                    <span class="text-sm text-red-100/80">
                        ⏱️ Entrega estimada: 35–45 min
                    </span>

                </div>

            </div>

            {{-- PAINEL DA LOGO --}}
            <div class="relative flex min-h-[320px] items-center justify-center overflow-hidden bg-gradient-to-br from-[#8D1010] via-[#600707] to-[#350303] px-6 py-12 sm:min-h-[380px]">

                {{-- DECORAÇÃO --}}
                <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full border border-white/10"></div>

                <div class="absolute -bottom-24 -left-20 h-80 w-80 rounded-full border border-white/10"></div>

                <div class="absolute inset-0 opacity-[0.08]"
                    style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 24px 24px;">
                </div>

                {{-- LOGO FOODAVK --}}
                <div class="relative z-10 flex max-w-sm flex-col items-center text-center">

                    <div class="flex h-44 w-44 items-center justify-center overflow-hidden rounded-[2rem] border border-white/20 bg-[#FFFFF0] p-3 shadow-2xl sm:h-52 sm:w-52">

                        <img
    src="{{ asset('imagens/logo-foodavk.jpeg') }}"
    alt="Logo FoodAVK"
    class="h-full w-full object-contain"
>

                        <span id="logo-fallback" class="hidden text-center text-sm font-bold text-[#600707]">
                            FoodAVK
                        </span>

                    </div>

                    <h2 class="mt-7 text-3xl font-black tracking-tight text-white">
                        FoodAVK
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-red-100">
                        Sabor, qualidade e praticidade em cada pedido.
                    </p>

                    <div class="mt-6 h-1 w-14 rounded-full bg-red-300"></div>

                </div>

            </div>

        </div>

    </section>

    {{-- CARDÁPIO --}}
    <main id="cardapio" class="mx-auto max-w-7xl px-5 py-14">

        <div class="mb-8">

            <span class="text-sm font-bold uppercase tracking-widest text-[#A00000]">
                Nosso menu
            </span>

            <h2 class="mt-2 text-3xl font-black text-gray-900">
                Explore nosso cardápio
            </h2>

            <p class="mt-2 text-gray-500">
                Escolha seus produtos favoritos e monte seu pedido.
            </p>

        </div>

        {{-- CATEGORIAS --}}
        <div class="mb-9 flex flex-wrap gap-3">

            <button type="button"
                onclick="filtrarCategoria('todas', this)"
                class="category-button rounded-full bg-[#600707] px-5 py-3 text-sm font-bold text-white transition">
                Todos
            </button>

            @foreach($categorias as $categoria)

                <button type="button"
                    onclick="filtrarCategoria('{{ $categoria->id }}', this)"
                    class="category-button rounded-full border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-600 transition hover:border-[#600707] hover:text-[#600707]">
                    {{ $categoria->name }}
                </button>

            @endforeach

        </div>

        {{-- PRODUTOS --}}
        @if($produtos->isEmpty())

            <div class="rounded-3xl border border-dashed border-gray-300 bg-white px-6 py-20 text-center">

                <div class="text-5xl">🍽️</div>

                <h3 class="mt-5 text-xl font-bold text-gray-900">
                    Cardápio em preparação
                </h3>

                <p class="mt-2 text-gray-500">
                    Ainda não temos produtos disponíveis.
                </p>

            </div>

        @else

            <div id="products-grid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                @foreach($produtos as $produto)

                    <article
                        data-category="{{ $produto->category_id }}"
                        class="product-card overflow-hidden rounded-2xl border border-[#EDE3DC] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                        {{-- IMAGEM DO PRODUTO --}}
                        <div class="relative flex h-52 items-center justify-center overflow-hidden bg-[#F3EFEB]">

                            @if($produto->image)

                                <img
                                    src="{{ asset('storage/' . $produto->image) }}"
                                    alt="{{ $produto->name }}"
                                    class="h-full w-full object-cover transition duration-500 hover:scale-105"
                                    loading="lazy">

                            @else

                                <span class="text-7xl">🍽️</span>

                            @endif

                            <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-[#600707] shadow-sm">
                                {{ $produto->category?->name ?? 'Produto' }}
                            </span>

                        </div>

                        {{-- INFORMAÇÕES --}}
                        <div class="p-5">

                            <h3 class="text-lg font-extrabold text-gray-900">
                                {{ $produto->name }}
                            </h3>

                            <p class="mt-2 min-h-12 text-sm leading-6 text-gray-500">
                                {{ $produto->description ?: 'Uma deliciosa opção do nosso cardápio.' }}
                            </p>

                            <div class="mt-5 flex items-center justify-between gap-3">

                                <span class="text-xl font-black text-[#600707]">
                                    R$ {{ number_format($produto->price, 2, ',', '.') }}
                                </span>

                                <button
                                    type="button"
                                    onclick="adicionarCarrinho({{ $produto->id }})"
                                    class="rounded-xl bg-[#600707] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#7b1010]">
                                    + Adicionar
                                </button>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

    </main>

    {{-- SOBRE --}}
    <section id="sobre" class="border-t border-[#EDE3DC] bg-white px-5 py-14">

        <div class="mx-auto max-w-7xl text-center">

            <div class="text-2xl font-black text-[#600707]">
                FoodAVK<span class="text-red-700">.</span>
            </div>

            <p class="mt-3 text-gray-500">
                Sabor, praticidade e qualidade em cada pedido.
            </p>

            <div class="mx-auto mt-6 h-1 w-16 rounded-full bg-[#600707]"></div>

            <p class="mt-5 text-sm text-gray-400">
                © {{ date('Y') }} FoodAVK. Todos os direitos reservados.
            </p>

        </div>

    </section>

</div>

{{-- FUNDO ESCURO DO CARRINHO --}}
<div id="cart-overlay"
    onclick="fecharCarrinho()"
    class="fixed inset-0 z-40 hidden bg-gray-950/60 backdrop-blur-sm">
</div>

{{-- CARRINHO LATERAL --}}
<aside id="cart-drawer"
    class="fixed right-0 top-0 z-50 flex h-full w-full max-w-md translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300">

    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5">

        <div>
            <h2 class="text-xl font-black text-[#600707]">
                Meu carrinho
            </h2>

            <p class="text-sm text-gray-500">
                Confira seus produtos
            </p>
        </div>

        <button onclick="fecharCarrinho()"
            class="flex h-10 w-10 items-center justify-center rounded-full bg-[#FAF7F4] text-xl text-gray-600 transition hover:bg-red-50 hover:text-[#600707]">
            ×
        </button>

    </div>

    <div id="cart-items" class="flex-1 space-y-4 overflow-y-auto p-6"></div>

    <div class="border-t border-gray-100 bg-white p-6">

        <div class="mb-5 flex justify-between text-lg font-black text-gray-900">
            <span>Subtotal</span>
            <span id="cart-subtotal" class="text-[#600707]">R$ 0,00</span>
        </div>

        <a id="checkout-button"
            href="{{ route('pedido.finalizar') }}"
            class="block rounded-xl bg-[#600707] px-5 py-4 text-center font-bold text-white transition hover:bg-[#7b1010]">
            Continuar pedido
        </a>

        <button onclick="fecharCarrinho()"
            class="mt-3 w-full py-2 text-sm font-semibold text-gray-500 transition hover:text-[#600707]">
            Continuar comprando
        </button>

    </div>

</aside>

{{-- FUNCIONALIDADES DO CARRINHO --}}
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let cart = @json($carrinho);

    const money = value => Number(value).toLocaleString('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });

    async function cartRequest(url, method, data) {

        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Não foi possível atualizar o carrinho.');
        }

        cart = result;
        renderCart();

        return result;
    }

    async function adicionarCarrinho(productId) {

        try {

            await cartRequest(
                @json(route('carrinho.adicionar')),
                'POST',
                { product_id: productId }
            );

            abrirCarrinho();

        } catch (error) {

            alert(error.message);

        }

    }

    async function alterarQuantidade(productId, quantity) {

        try {

            await cartRequest(
                @json(route('carrinho.atualizar')),
                'PATCH',
                {
                    product_id: productId,
                    quantity: quantity
                }
            );

        } catch (error) {

            alert(error.message);

        }

    }

    async function removerProduto(productId) {

        try {

            await cartRequest(
                @json(route('carrinho.remover')),
                'DELETE',
                { product_id: productId }
            );

        } catch (error) {

            alert(error.message);

        }

    }

    function renderCart() {

        const container = document.getElementById('cart-items');
        const count = document.getElementById('cart-count');
        const subtotal = document.getElementById('cart-subtotal');
        const checkout = document.getElementById('checkout-button');

        count.textContent = cart.count;
        subtotal.textContent = money(cart.subtotal);

        if (!cart.items || cart.items.length === 0) {

            container.innerHTML = `
                <div class="flex h-full flex-col items-center justify-center text-center">

                    <div class="text-6xl">🛒</div>

                    <h3 class="mt-5 text-lg font-bold text-gray-800">
                        Seu carrinho está vazio
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Adicione produtos do cardápio para continuar.
                    </p>

                </div>
            `;

            checkout.classList.add('pointer-events-none', 'opacity-50');

            return;
        }

        checkout.classList.remove('pointer-events-none', 'opacity-50');

        container.innerHTML = cart.items.map(item => `

            <div class="flex gap-4 border-b border-gray-100 pb-4">

                <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-xl bg-[#F3EFEB]">

                    ${item.image
                        ? `<img src="${escapeHtml(item.image)}" class="h-full w-full object-cover" alt="">`
                        : `<div class="flex h-full items-center justify-center text-3xl">🍽️</div>`
                    }

                </div>

                <div class="min-w-0 flex-1">

                    <h3 class="font-bold text-gray-800">
                        ${escapeHtml(item.name)}
                    </h3>

                    <p class="mt-1 text-sm font-semibold text-[#600707]">
                        ${money(item.line_total)}
                    </p>

                    <div class="mt-3 flex items-center gap-3">

                        <button onclick="alterarQuantidade(${item.id}, ${item.quantity - 1})"
                            ${item.quantity <= 1 ? 'disabled' : ''}
                            class="h-7 w-7 rounded-lg border border-gray-200 font-bold text-[#600707] disabled:opacity-30">
                            −
                        </button>

                        <span class="text-sm font-bold">
                            ${item.quantity}
                        </span>

                        <button onclick="alterarQuantidade(${item.id}, ${item.quantity + 1})"
                            ${item.quantity >= 99 ? 'disabled' : ''}
                            class="h-7 w-7 rounded-lg border border-gray-200 font-bold text-[#600707] disabled:opacity-30">
                            +
                        </button>

                        <button onclick="removerProduto(${item.id})"
                            class="ml-auto text-xs font-semibold text-red-600 hover:text-red-800">
                            Remover
                        </button>

                    </div>

                </div>

            </div>

        `).join('');

    }

    function escapeHtml(value) {

        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);

    }

    function abrirCarrinho() {

        document.getElementById('cart-overlay').classList.remove('hidden');

        const drawer = document.getElementById('cart-drawer');

        drawer.classList.remove('translate-x-full');

        document.body.classList.add('overflow-hidden');

    }

    function fecharCarrinho() {

        document.getElementById('cart-overlay').classList.add('hidden');

        const drawer = document.getElementById('cart-drawer');

        drawer.classList.add('translate-x-full');

        document.body.classList.remove('overflow-hidden');

    }

    function filtrarCategoria(categoryId, button) {

        document.querySelectorAll('.product-card').forEach(card => {

            card.classList.toggle(
                'hidden',
                categoryId !== 'todas' && card.dataset.category !== String(categoryId)
            );

        });

        document.querySelectorAll('.category-button').forEach(item => {

            item.classList.remove('bg-[#600707]', 'text-white');

            item.classList.add(
                'bg-white',
                'text-gray-600',
                'border',
                'border-gray-200'
            );

        });

        button.classList.remove(
            'bg-white',
            'text-gray-600',
            'border',
            'border-gray-200'
        );

        button.classList.add('bg-[#600707]', 'text-white');

    }

    renderCart();

    const params = new URLSearchParams(window.location.search);

    if (params.get('carrinho') === 'abrir') {

        abrirCarrinho();

        window.history.replaceState({}, '', window.location.pathname);

    }
</script>

@endsection
