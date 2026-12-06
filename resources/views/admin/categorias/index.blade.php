@extends('layouts.admin')

@section('admin-content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Categorias</h2>
            <p class="text-gray-600 mt-1">Gerencie as categorias do cardápio.</p>
        </div>

        <a href="{{ route('admin.categorias.create') }}"
           class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700">
            Nova categoria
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
        @if($categorias->isEmpty())
            <p class="text-gray-500">Ainda não existem categorias cadastradas.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b text-gray-600">
                            <th class="py-3">Nome</th>
                            <th class="py-3">Descrição</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($categorias as $categoria)
                            <tr class="border-b">
                                <td class="py-3 font-medium text-gray-800">
                                    {{ $categoria->name }}
                                </td>

                                <td class="py-3 text-gray-600">
                                    {{ $categoria->description ?: 'Sem descrição' }}
                                </td>

                                <td class="py-3">
                                    @if($categoria->active)
                                        <span class="text-green-600">Ativa</span>
                                    @else
                                        <span class="text-red-600">Inativa</span>
                                    @endif
                                </td>

                                <td class="py-3">
                                    <div class="flex gap-3">
                                        <a href="{{ route('admin.categorias.edit', $categoria) }}"
                                           class="text-blue-600 hover:underline">
                                            Editar
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.categorias.destroy', $categoria) }}"
                                              onsubmit="return confirm('Tem certeza que deseja excluir esta categoria?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:underline">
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