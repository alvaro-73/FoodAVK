@extends('layouts.admin')

@section('admin-content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Ingredientes e Estoque</h2>
            <p class="text-gray-600 mt-1">Controle os ingredientes e as quantidades disponíveis.</p>
        </div>

        <button class="bg-orange-600 text-white px-4 py-2 rounded-lg">
            Novo ingrediente
        </button>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <p class="text-gray-500">
            Ainda não existem ingredientes cadastrados.
        </p>
    </div>
@endsection