@extends('layouts.admin')

@section('admin-content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Clientes</h2>
            <p class="text-gray-600 mt-1">Gerencie os clientes cadastrados no restaurante.</p>
        </div>

        <a href="{{ route('admin.clientes.create') }}"
           class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg font-bold transition-colors cursor-pointer text-center">
            + Novo cliente
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Total de clientes</p>
            <p class="text-2xl font-bold text-orange-600 mt-2">
                {{ $clientes->count() }}
            </p>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-gray-500 text-sm">Clientes com e-mail</p>
            <p class="text-2xl font-bold text-blue-600 mt-2">
                {{ $clientes->whereNotNull('email')->count() }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Todos os clientes</h3>
            <p class="text-sm text-gray-500 mt-1">
                {{ $clientes->count() }} cliente(s) cadastrado(s).
            </p>
        </div>

        @if($clientes->isEmpty())
            <div class="p-8 text-center">
                <p class="text-gray-500">Ainda não existem clientes cadastrados.</p>
                <p class="text-gray-400 text-sm mt-1">
                    Clique em Novo cliente para cadastrar o primeiro.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">Nome</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">E-mail</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">Telefone</th>
                            <th class="px-6 py-3 text-sm font-semibold text-gray-600">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @foreach($clientes as $cliente)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-800">
                                    {{ $cliente->name }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $cliente->email ?? 'Não informado' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $cliente->phone ?? 'Não informado' }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.clientes.edit', $cliente) }}"
                                           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold transition-colors cursor-pointer">
                                            Editar
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.clientes.destroy', $cliente) }}"
                                              onsubmit="return confirm('Tem certeza que deseja excluir este cliente?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-bold transition-colors cursor-pointer">
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
