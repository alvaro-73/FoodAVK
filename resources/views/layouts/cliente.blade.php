
@extends('layouts.app')

@section('title', 'FoodAVK - Área do Cliente')

@section('content')

<div class="min-h-screen bg-[#F3E9D9]">

    {{-- CABEÇALHO --}}
    <header class="bg-[#641E2B] text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4">

            <div class="flex flex-wrap items-center justify-between gap-6">

                {{-- LOGO --}}
                <a href="{{ route('cliente.index') }}"
                   class="flex items-center gap-4 shrink-0">

                    <img
                        src="{{ asset('imagens/logo-foodavk.jpeg') }}"
                        alt="Logo FoodAVK"
                        class="w-12 h-12 rounded-xl object-contain bg-white p-1"
                    >

                    <span class="text-2xl font-extrabold tracking-wide">
                        FoodAVK
                    </span>

                </a>

                {{-- MENU --}}
                <nav
                    class="text-sm font-semibold"
                    style="display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; column-gap: 30px; row-gap: 16px;"
                >

                    <a href="{{ route('home') }}"
                       class="text-[#F1DDD5] hover:text-white transition">
                        Início
                    </a>

                    <a href="{{ route('cardapio.index') }}"
                       class="text-[#F1DDD5] hover:text-white transition">
                        Cardápio
                    </a>

                    <a href="{{ route('cliente.index') }}"
                       class="text-white hover:text-[#E8C8B9] transition">
                        Minha conta
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="text-[#F1DDD5] hover:text-white transition">
                            Painel administrativo
                        </a>
                    @endif

                    <a href="{{ route('cliente.pedidos') }}"
                       class="text-[#F1DDD5] hover:text-white transition">
                        Meus pedidos
                    </a>

                    <a href="{{ route('cliente.perfil') }}"
                       class="text-[#F1DDD5] hover:text-white transition">
                        Meu perfil
                    </a>

                    {{-- SAIR --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="bg-[#FFF8EF] text-[#641E2B] hover:bg-[#EEDCCB] px-5 py-2.5 rounded-lg font-bold transition"
                        >
                            Sair
                        </button>
                    </form>

                </nav>

            </div>
        </div>
    </header>

    {{-- CONTEÚDO --}}
    <main class="max-w-7xl mx-auto px-5 py-8">
        @yield('cliente-content')
    </main>

</div>

@endsection
