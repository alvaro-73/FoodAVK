@extends('layouts.app')

@section('title', 'FoodAVK - Área do Cliente')

@section('content')

<div class="min-h-screen bg-gray-50">

    <header class="bg-orange-600 text-white p-4">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">

            <a href="{{ route('cliente.index') }}" class="text-xl font-bold">
                FoodAVK
            </a>

            <nav class="flex flex-wrap items-center gap-4 text-sm font-medium">

                <a href="{{ route('home') }}" class="hover:text-orange-200">
                    Início
                </a>

                <a href="{{ route('cardapio.index') }}" class="hover:text-orange-200">
                    Cardápio
                </a>

                <a href="{{ route('cliente.index') }}" class="hover:text-orange-200">
                    Minha conta
                </a>

                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="hover:text-orange-200">
                    Painel administrativo
                </a>
                @endif

                <a href="{{ route('cliente.pedidos') }}" class="hover:text-orange-200">
                    Meus pedidos
                </a>

                <a href="{{ route('cliente.perfil') }}" class="hover:text-orange-200">
                    Meu perfil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="hover:text-orange-200">
                        Sair
                    </button>
                </form>

            </nav>

        </div>
    </header>

    <main class="max-w-7xl mx-auto p-6">
        @yield('cliente-content')
    </main>

</div>

@endsection