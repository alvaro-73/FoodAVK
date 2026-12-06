@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Relatórios de Vendas</h2>
        <p class="text-gray-600 mt-1">
            Acompanhe os resultados do restaurante.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Filtrar período
        </h3>

        <form class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-gray-700 mb-2">Data inicial</label>
                <input type="date" class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block text-gray-700 mb-2">Data final</label>
                <input type="date" class="w-full border rounded-lg p-3">
            </div>

            <div class="flex items-end">
                <button type="button"
                    class="bg-orange-600 text-white px-5 py-3 rounded-lg w-full">
                    Consultar
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Faturamento</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-2">R$ 0,00</h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Total de pedidos</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-2">0</h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Ticket médio</p>
            <h3 class="text-2xl font-bold text-gray-800 mt-2">R$ 0,00</h3>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Produtos mais vendidos
        </h3>

        <p class="text-gray-500">
            O ranking de produtos aparecerá aqui após a implementação dos relatórios.
        </p>
    </div>

    <div class="mt-6">
        <a href="{{ route('admin.relatorios.index') }}"
            class="border px-5 py-2 rounded-lg inline-block">
            Voltar aos relatórios
        </a>
    </div>
@endsection