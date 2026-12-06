@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Novo Cliente</h2>
        <p class="text-gray-600 mt-1">
            Cadastre um cliente no FoodAVK.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <form>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nome completo</label>
                <input type="text" placeholder="Nome do cliente"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">E-mail</label>
                <input type="email" placeholder="cliente@email.com"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Telefone</label>
                <input type="text" placeholder="(00) 00000-0000"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Endereço</label>
                <textarea rows="3" placeholder="Endereço completo"
                    class="w-full border rounded-lg p-3"></textarea>
            </div>

            <div class="flex gap-3">
                <button type="button"
                    class="bg-orange-600 text-white px-5 py-2 rounded-lg">
                    Salvar cliente
                </button>

                <a href="{{ route('admin.clientes.index') }}"
                    class="border px-5 py-2 rounded-lg">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
@endsection