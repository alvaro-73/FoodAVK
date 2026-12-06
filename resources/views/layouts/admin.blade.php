@extends('layouts.app')

@section('title', 'Painel Administrativo - FoodAVK')

@section('content')

<div class="min-h-screen bg-gray-100">

    <header class="bg-orange-600 text-white p-4">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">

            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">
                FoodAVK - Administração
            </a>

            <nav class="flex flex-wrap items-center gap-4 text-sm font-medium">

                <a href="{{ route('home') }}" class="hover:text-orange-200">
                    Início
                </a>

                <a href="{{ route('admin.dashboard') }}" class="hover:text-orange-200">
                    Painel
                </a>

                <a href="{{ route('cliente.index') }}" class="hover:text-orange-200">
                    Área do cliente
                </a>

                <a href="{{ route('admin.categorias.index') }}" class="hover:text-orange-200">
                    Categorias
                </a>

                <a href="{{ route('admin.produtos.index') }}" class="hover:text-orange-200">
                    Produtos
                </a>

                <a href="{{ route('admin.ingredientes.index') }}" class="hover:text-orange-200">
                    Ingredientes
                </a>

                <a href="{{ route('admin.fichas-tecnicas.index') }}" class="hover:text-orange-200">
                    Fichas técnicas
                </a>

                <a href="{{ route('admin.pedidos.index') }}" class="hover:text-orange-200">
                    Pedidos
                </a>

                <a href="{{ route('admin.clientes.index') }}" class="hover:text-orange-200">
                    Clientes
                </a>

                <a href="{{ route('admin.relatorios.index') }}" class="hover:text-orange-200">
                    Relatórios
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
        @yield('admin-content')
    </main>

</div>

@endsection
