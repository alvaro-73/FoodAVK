 @extends('layouts.app')

@section('title', 'Painel Administrativo - FoodAVK')

@section('content')

<div class="min-h-screen bg-[#F8F5F2] flex flex-col md:flex-row">

    {{-- MENU LATERAL --}}
    <aside class="w-full md:w-64 bg-[#641E2B] text-white flex flex-col md:min-h-screen shadow-xl">

        {{-- LOGO FOODAVK --}}
        <div class="px-5 py-5 border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}"
               class="flex flex-col items-center">

                <img
                    src="{{ asset('imagens/logo-foodavk.jpeg') }}"
                    alt="Logo FoodAVK"
                    class="w-full max-w-[190px] h-auto object-contain"
                >

                <span class="text-[10px] tracking-[0.25em] text-[#F2D9D5] mt-2">
                    PAINEL ADMINISTRATIVO
                </span>

            </a>
        </div>

        {{-- NAVEGAÇÃO --}}
        <nav class="flex-1 px-4 py-6 space-y-2">

            <p class="px-3 mb-3 text-xs uppercase tracking-widest text-[#E7BFC0] font-bold">
                Principal
            </p>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('admin.dashboard') ? 'bg-[#B52E35] text-white shadow-lg' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <span class="text-lg">▦</span>
                <span class="font-medium">Dashboard</span>
            </a>

            <a href="{{ route('admin.pedidos.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('admin.pedidos.*') ? 'bg-[#B52E35] text-white shadow-lg' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <span class="text-lg">▤</span>
                <span class="font-medium">Pedidos</span>
            </a>

            <p class="px-3 pt-6 mb-3 text-xs uppercase tracking-widest text-[#E7BFC0] font-bold">
                Gerenciamento
            </p>

            <a href="{{ route('admin.produtos.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition">
                <span class="text-lg">♧</span>
                <span class="font-medium">Produtos</span>
            </a>

            <a href="{{ route('admin.categorias.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition">
                <span class="text-lg">▧</span>
                <span class="font-medium">Categorias</span>
            </a>

            <a href="{{ route('admin.ingredientes.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition">
                <span class="text-lg">♨</span>
                <span class="font-medium">Ingredientes</span>
            </a>

            <a href="{{ route('admin.fichas-tecnicas.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition">
                <span class="text-lg">▤</span>
                <span class="font-medium">Fichas técnicas</span>
            </a>

            <a href="{{ route('admin.clientes.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition">
                <span class="text-lg">♙</span>
                <span class="font-medium">Clientes</span>
            </a>

            <p class="px-3 pt-6 mb-3 text-xs uppercase tracking-widest text-[#E7BFC0] font-bold">
                Gestão
            </p>

            <a href="{{ route('admin.relatorios.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition">
                <span class="text-lg">▥</span>
                <span class="font-medium">Relatórios</span>
            </a>

            {{-- ADMINISTRADORES --}}
            <a href="{{ route('admin.administradores.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition
               {{ request()->routeIs('admin.administradores.*') ? 'bg-[#B52E35] text-white shadow-lg' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                <span class="text-lg">♙</span>
                <span class="font-medium">Administradores</span>
            </a>

            <a href="{{ route('cardapio.index') }}"
               target="_blank"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/80 hover:bg-white/10 hover:text-white transition">
                <span class="text-lg">☷</span>
                <span class="font-medium">Cardápio digital</span>
            </a>

        </nav>

        {{-- RODAPÉ DO MENU --}}
        <div class="p-4 border-t border-white/10">

            <a href="{{ route('cliente.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/80 hover:bg-white/10 transition">
                <span>♙</span>
                <span class="text-sm">Área do cliente</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf

                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-[#FFD5D5] hover:bg-red-900/40 transition">
                    <span>↪</span>
                    <span class="font-medium">Sair do sistema</span>
                </button>
            </form>

        </div>

    </aside>

    {{-- ÁREA PRINCIPAL --}}
    <div class="flex-1 min-w-0 flex flex-col">

        {{-- CABEÇALHO --}}
        <header class="bg-white border-b border-[#EDE5DF] px-5 md:px-8 py-5 flex flex-wrap items-center justify-between gap-4">

            <div>
                <p class="text-xs uppercase tracking-widest text-[#A47776] font-semibold">
                    FoodAVK / Administração
                </p>

                <h2 class="text-xl font-bold text-[#46262B] mt-1">
                    Gestão do restaurante
                </h2>
            </div>

            <div class="flex items-center gap-3">

                <div class="hidden sm:block text-right">
                    <p class="text-sm font-bold text-[#46262B]">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-gray-500">
                        Administrador
                    </p>
                </div>

                <div class="w-11 h-11 rounded-full bg-[#F5E5DF] text-[#641E2B] flex items-center justify-center font-bold text-lg">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>

        {{-- CONTEÚDO DAS PÁGINAS --}}
        <main class="flex-1 p-5 md:p-8">
            @yield('admin-content')
        </main>

        {{-- RODAPÉ --}}
        <footer class="px-8 py-5 text-center text-xs text-[#A47776]">
            © {{ date('Y') }} FoodAVK — Sistema de Gestão de Restaurante
        </footer>

    </div>

</div>

@endsection