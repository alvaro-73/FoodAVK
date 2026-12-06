@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Relatórios</h2>
        <p class="text-gray-600 mt-1">Consulte as vendas e os resultados do restaurante.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Total de vendas</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">R$ 0,00</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Pedidos realizados</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">0</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Ticket médio</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">R$ 0,00</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mt-6">
        <p class="text-gray-500">
            Os relatórios aparecerão aqui quando houver vendas registradas.
        </p>
    </div>
@endsection