@extends('layouts.admin')

@section('admin-content')

<div class="space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Painel Administrativo
        </h2>

        <p class="text-gray-600 mt-1">
            Bem-vindo ao sistema FoodAVK.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <a href="{{ route('admin.categorias.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-700">Categorias</h3>
            <p class="text-sm text-gray-500 mt-2">Gerenciar categorias</p>
        </a>

        <a href="{{ route('admin.produtos.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-700">Produtos</h3>
            <p class="text-sm text-gray-500 mt-2">Gerenciar cardápio</p>
        </a>

        <a href="{{ route('admin.ingredientes.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-700">Ingredientes</h3>
            <p class="text-sm text-gray-500 mt-2">Controlar estoque</p>
        </a>

        <a href="{{ route('admin.fichas-tecnicas.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-700">Fichas técnicas</h3>
            <p class="text-sm text-gray-500 mt-2">Gerenciar receitas</p>
        </a>

        <a href="{{ route('admin.pedidos.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-700">Pedidos</h3>
            <p class="text-sm text-gray-500 mt-2">Acompanhar pedidos</p>
        </a>

        <a href="{{ route('admin.clientes.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-700">Clientes</h3>
            <p class="text-sm text-gray-500 mt-2">Gerenciar clientes</p>
        </a>

        <a href="{{ route('admin.relatorios.index') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-700">Relatórios</h3>
            <p class="text-sm text-gray-500 mt-2">Consultar resultados</p>
        </a>

        <a href="{{ route('profile.edit') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-md transition">
            <h3 class="font-semibold text-gray-700">Meu perfil</h3>
            <p class="text-sm text-gray-500 mt-2">Configurar conta</p>
        </a>

    </div>

</div>

@endsection