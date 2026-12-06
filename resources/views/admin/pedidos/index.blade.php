@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Pedidos</h2>
        <p class="text-gray-600 mt-1">Gerencie e acompanhe os pedidos do restaurante.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Pendentes</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">0</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Em preparação</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">0</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Concluídos</p>
            <p class="text-2xl font-bold text-gray-800 mt-2">0</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <p class="text-gray-500">
            Ainda não existem pedidos cadastrados.
        </p>
    </div>
@endsection