@extends('layouts.admin')

@section('admin-content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Produtos</h2>
            <p class="text-gray-600 mt-1">Gerencie os produtos do restaurante.</p>
        </div>

        <a href="{{ route('admin.produtos.create') }}"
           class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700">
            Novo produto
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

        @if($produtos->isEmpty())
            <p class="text-gray-500">
                Ainda não existem produtos cadastrados.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b text-gray-600">
                            <th class="py-3">Foto</th>
                            <th class="py-3">Produto</th>
                            <th class="py-3">Categoria</th>
                            <th class="py-3">Preço</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($produtos as $produto)
                            <tr class="border-b">
                                <td class="py-3">
                                    @if($produto->image)
                                        <img
                                            src="{{ asset('storage/' . $produto->image) }}"
                                            alt="{{ $produto->name }}"
                                            class="w-10 h-10 object-contain rounded-lg bg-gray-100"
                                        >
                                    @else
                                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <span class="text-xs text-gray-400">Sem foto</span>
                                        </div>
                                    @endif
                                </td>

                                <td class="py-3 font-medium text-gray-800">
                                    {{ $produto->name }}
                                </td>

                                <td class="py-3 text-gray-600">
                                    {{ $produto->category?->name ?? 'Sem categoria' }}
                                </td>

                                <td class="py-3 text-gray-800">
                                    R$ {{ number_format($produto->price, 2, ',', '.') }}
                                </td>

                                <td class="py-3">
                                    @if($produto->active)
                                        <span class="text-green-600">Ativo</span>
                                    @else
                                        <span class="text-red-600">Inativo</span>
                                    @endif
                                </td>

                                <td class="py-3">
                                    <div class="flex gap-2">
                                        <a
                                            href="{{ route('admin.produtos.edit', $produto) }}"
                                            class="inline-block bg-blue-600 text-white font-semibold px-3 py-2 rounded-lg hover:bg-blue-700"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.produtos.destroy', $produto) }}"
                                            onsubmit="return confirm('Tem certeza que deseja excluir este produto?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-bold transition-colors cursor-pointer"
                                            >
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
