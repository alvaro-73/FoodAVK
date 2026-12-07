@extends('layouts.app')

@section('title', 'Cardápio - FoodAVK')

@section('content')

<div class="min-h-screen bg-slate-50 text-slate-800">

    {{-- CABEÇALHO --}}
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">

            <a href="{{ route('cardapio.index') }}" class="text-2xl font-black tracking-tight text-orange-600">
                FoodAVK<span class="text-slate-800">.</span>
            </a>

<nav class="hidden items-center gap-7 text-sm font-semibold text-slate-600 md:flex">
    <a href="#inicio" class="hover:text-orange-600">Início</a>
    <a href="#cardapio" class="hover:text-orange-600">Cardápio</a>
    <a href="#sobre" class="hover:text-orange-600">Sobre nós</a>

    <a href="{{ route('pedido.acompanhar') }}" class="hover:text-orange-600">
    Acompanhar pedido
    </a>

    @auth
        <a href="{{ route('cliente.index') }}" class="hover:text-orange-600">
            Minha conta
        </a>
    @else
        <a href="{{ route('login') }}" class="hover:text-orange-600">
            Entrar
        </a>
    @endauth
</nav>

            <button onclick="abrirCarrinho()"
                class="relative flex items-center gap-2 rounded-xl bg-orange-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-orange-200 transition hover:bg-orange-700">
                <span>Meu carrinho</span>
                <span class="text-lg">🛒</span>
                <span id="cart-count"
                    class="absolute -right-2 -top-2 flex h-6 min-w-6 items-center justify-center rounded-full bg-slate-900 px-1 text-xs text-white">
                    {{ $carrinho['count'] }}
                </span>
            </button>

        </div>
    </header>

    {{-- BANNER --}}
    <section id="inicio" class="px-5 pt-8">
        <div class="mx-auto grid max-w-7xl overflow-hidden rounded-3xl bg-slate-900 md:grid-cols-2">

            <div class="flex flex-col justify-center px-8 py-14 text-white md:px-14">

                <span class="mb-5 w-fit rounded-full bg-orange-500/20 px-4 py-2 text-xs font-bold uppercase tracking-widest text-orange-300">
                    Sabor e qualidade
                </span>

                <h1 class="text-4xl font-black leading-tight md:text-5xl">
                    O que você deseja
                    <span class="text-orange-400">saborear hoje?</span>
                </h1>

                <p class="mt-5 max-w-md leading-7 text-slate-300">
                    Bem-vindo ao cardápio digital oficial do FoodAVK.
                    Escolha seus pratos favoritos e faça seu pedido de maneira simples e rápida.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="#cardapio"
                        class="rounded-xl bg-orange-600 px-6 py-4 font-bold text-white transition hover:bg-orange-700">
                        Explorar cardápio
                    </a>

                    <span class="text-sm text-slate-300">
                        ⏱️ Entrega estimada: 35–45 min
                    </span>
                </div>

            </div>

            <div class="relative hidden min-h-80 items-center justify-center bg-gradient-to-br from-orange-500 to-orange-800 md:flex">
                <div class="absolute inset-0 opacity-20"
                    style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 22px 22px;">
                </div>

                <div class="relative text-center">
                    <div class="text-9xl">🍔</div>
                    <p class="mt-5 text-xl font-black text-white">Feito para matar sua fome!</p>
                </div>
            </div>

        </div>
    </section>

    {{-- CARDÁPIO --}}
    <main id="cardapio" class="mx-auto max-w-7xl px-5 py-14">

        <div class="mb-8">
            <span class="text-sm font-bold uppercase tracking-widest text-orange-600">
                Nosso menu
            </span>

            <h2 class="mt-2 text-3xl font-black text-slate-900">
                Explore nosso cardápio
            </h2>

            <p class="mt-2 text-slate-500">
                Escolha seus produtos favoritos.
            </p>
        </div>

        {{-- CATEGORIAS --}}
        <div class="mb-9 flex flex-wrap gap-3">

            <button type="button"
                onclick="filtrarCategoria('todas', this)"
                class="category-button rounded-full bg-orange-600 px-5 py-3 text-sm font-bold text-white">
                Todos
            </button>

            @foreach($categorias as $categoria)
                <button type="button"
                    onclick="filtrarCategoria('{{ $categoria->id }}', this)"
                    class="category-button rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:border-orange-500 hover:text-orange-600">
                    {{ $categoria->name }}
                </button>
            @endforeach

        </div>

        {{-- PRODUTOS --}}
        @if($produtos->isEmpty())

            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-20 text-center">
                <div class="text-5xl">🍽️</div>
                <h3 class="mt-5 text-xl font-bold">Cardápio em preparação</h3>
                <p class="mt-2 text-slate-500">
                    Ainda não temos produtos disponíveis.
                </p>
            </div>

        @else

            <div id="products-grid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                @foreach($produtos as $produto)

                    <article
                        data-category="{{ $produto->category_id }}"
                        class="product-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">

                        <div class="relative flex h-52 items-center justify-center overflow-hidden bg-slate-100">

                            @if($produto->image)
                                <img
                                    src="{{ asset('storage/' . $produto->image) }}"
                                    alt="{{ $produto->name }}"
                                    class="h-full w-full object-cover"
                                    loading="lazy">
                            @else
                                <span class="text-7xl">🍽️</span>
                            @endif

                            <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-bold text-slate-700">
                                {{ $produto->category?->name ?? 'Produto' }}
                            </span>

                        </div>

                        <div class="p-5">

                            <h3 class="text-lg font-extrabold text-slate-900">
                                {{ $produto->name }}
                            </h3>

                            <p class="mt-2 min-h-12 text-sm leading-6 text-slate-500">
                                {{ $produto->description ?: 'Uma deliciosa opção do nosso cardápio.' }}
                            </p>

                            <div class="mt-5 flex items-center justify-between gap-3">

                                <span class="text-xl font-black text-orange-600">
                                    R$ {{ number_format($produto->price, 2, ',', '.') }}
                                </span>

                                <button
                                    type="button"
                                    onclick="adicionarCarrinho({{ $produto->id }})"
                                    class="rounded-xl bg-orange-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-orange-700">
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
    <section id="sobre" class="border-t border-slate-200 bg-white px-5 py-12">
        <div class="mx-auto max-w-7xl text-center">
            <h2 class="text-2xl font-black text-slate-900">FoodAVK</h2>
            <p class="mt-3 text-slate-500">
                Sabor, praticidade e qualidade em cada pedido.
            </p>
            <p class="mt-5 text-sm text-slate-400">
                © {{ date('Y') }} FoodAVK. Todos os direitos reservados.
            </p>
        </div>
    </section>

</div>

{{-- FUNDO ESCURO DO CARRINHO --}}
<div id="cart-overlay"
    onclick="fecharCarrinho()"
    class="fixed inset-0 z-40 hidden bg-slate-950/50">
</div>

{{-- CARRINHO LATERAL --}}
<aside id="cart-drawer"
    class="fixed right-0 top-0 z-50 flex h-full w-full max-w-md translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300">

    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
        <div>
            <h2 class="text-xl font-black text-slate-900">Meu carrinho</h2>
            <p class="text-sm text-slate-500">Confira seus produtos</p>
        </div>

        <button onclick="fecharCarrinho()"
            class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-xl hover:bg-slate-200">
            ×
        </button>
    </div>

    <div id="cart-items" class="flex-1 space-y-4 overflow-y-auto p-6"></div>

    <div class="border-t border-slate-200 bg-white p-6">

        <div class="mb-5 flex justify-between text-lg font-black">
            <span>Subtotal</span>
            <span id="cart-subtotal">R$ 0,00</span>
        </div>

        <a id="checkout-button"
            href="{{ route('pedido.finalizar') }}"
            class="block rounded-xl bg-orange-600 px-5 py-4 text-center font-bold text-white transition hover:bg-orange-700">
            Continuar pedido
        </a>

        <button onclick="fecharCarrinho()"
            class="mt-3 w-full py-2 text-sm font-semibold text-slate-500 hover:text-orange-600">
            Continuar comprando
        </button>

    </div>

</aside>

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
                    <h3 class="mt-5 text-lg font-bold text-slate-800">
                        Seu carrinho está vazio
                    </h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Adicione produtos do cardápio para continuar.
                    </p>
                </div>
            `;

            checkout.classList.add('pointer-events-none', 'opacity-50');
            return;
        }

        checkout.classList.remove('pointer-events-none', 'opacity-50');

        container.innerHTML = cart.items.map(item => `
            <div class="flex gap-4 border-b border-slate-100 pb-4">

                <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-xl bg-slate-100">
                    ${item.image
                        ? `<img src="${escapeHtml(item.image)}" class="h-full w-full object-cover" alt="">`
                        : `<div class="flex h-full items-center justify-center text-3xl">🍽️</div>`
                    }
                </div>

                <div class="min-w-0 flex-1">
                    <h3 class="font-bold text-slate-800">${escapeHtml(item.name)}</h3>

                    <p class="mt-1 text-sm font-semibold text-orange-600">
                        ${money(item.line_total)}
                    </p>

                    <div class="mt-3 flex items-center gap-3">

                        <button onclick="alterarQuantidade(${item.id}, ${item.quantity - 1})"
                            ${item.quantity <= 1 ? 'disabled' : ''}
                            class="h-7 w-7 rounded-lg border border-slate-200 font-bold disabled:opacity-30">
                            −
                        </button>

                        <span class="text-sm font-bold">${item.quantity}</span>

                        <button onclick="alterarQuantidade(${item.id}, ${item.quantity + 1})"
                            ${item.quantity >= 99 ? 'disabled' : ''}
                            class="h-7 w-7 rounded-lg border border-slate-200 font-bold disabled:opacity-30">
                            +
                        </button>

                        <button onclick="removerProduto(${item.id})"
                            class="ml-auto text-xs font-semibold text-red-500 hover:text-red-700">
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
            item.classList.remove('bg-orange-600', 'text-white');
            item.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
        });

        button.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
        button.classList.add('bg-orange-600', 'text-white');
    }

    renderCart();

    const params = new URLSearchParams(window.location.search);

    if (params.get('carrinho') === 'abrir') {
        abrirCarrinho();
        window.history.replaceState({}, '', window.location.pathname);
    }
</script>

@endsection
