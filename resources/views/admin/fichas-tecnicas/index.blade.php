@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Fichas Técnicas</h2>
        <p class="mt-1 text-gray-600">
            Gerencie os ingredientes utilizados em cada produto.
        </p>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                            Produto
                        </th>

                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                            Ingredientes cadastrados
                        </th>

                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">
                            Custo da receita
                        </th>

                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600">
                            Ações
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($produtos as $produto)
                        @php
                            $custo = $produto->ingredients->sum(function ($ingrediente) {
                                return (float) $ingrediente->pivot->quantity
                                    * (float) $ingrediente->cost_per_unit;
                            });
                        @endphp

                        <tr>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-800">
                                    {{ $produto->name }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $produto->ingredients->count() }}
                                {{ $produto->ingredients->count() === 1 ? 'ingrediente' : 'ingredientes' }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                R$ {{ number_format($custo, 2, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a
                                    href="{{ route('admin.fichas-tecnicas.edit', $produto) }}"
                                    class="inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                                >
                                    Editar ficha
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                Nenhum produto cadastrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
