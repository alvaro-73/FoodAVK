@extends('layouts.admin')

@section('admin-content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Clientes</h2>
            <p class="text-gray-600 mt-1">Gerencie os clientes do restaurante.</p>
        </div>

        <a href="{{ route('admin.clientes.create') }}"
           class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg font-bold transition-colors cursor-pointer">
            Novo cliente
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

    <div class="bg-white rounded-xl shadow p-6">
        @if($clientes->isEmpty())
            <p class="text-gray-500">Ainda não existem clientes cadastrados.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b text-gray-600">
                            <th class="py-3">Nome</th>
                            <th class="py-3">E-mail</th>
                            <th class="py-3">Telefone</th>
                            <th class="py-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($clientes as $cliente)
                            <tr class="border-b">
                                <td class="py-3 font-medium text-gray-800">
                                    {{ $cliente->name }}
                                </td>

                                <td class="py-3 text-gray-600">
                                    {{ $cliente->email ?? 'Não informado' }}
                                </td>

                                <td class="py-3 text-gray-600">
                                    {{ $cliente->phone ?? 'Não informado' }}
                                </td>

                                <td class="py-3">
                                    <div class="flex gap-2">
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