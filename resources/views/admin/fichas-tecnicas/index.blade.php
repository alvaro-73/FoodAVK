
@extends('layouts.admin')

@section('admin-content')

<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-red-800 mb-1">
                PRODUÇÃO / RECEITAS
            </p>

            <h2 class="text-2xl font-bold text-gray-900">
                Fichas técnicas
            </h2>

            <p class="mt-1 text-gray-500">
                Gerencie os ingredientes e acompanhe o custo de cada receita.
            </p>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
        <div class="flex items-center gap-2">
            <span class="font-bold">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    </div>
@endif

{{-- INDICADORES --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-7">

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">
                    Produtos cadastrados
                </p>

                <h3 class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $produtos->count() }}
                </h3>

                <p class="text-xs text-gray-400 mt-1">
                    Produtos disponíveis para ficha técnica
                </p>
            </div>

            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                🍽️
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">
                    Custo total das receitas
                </p>

                <h3 class="text-3xl font-bold text-[#600707] mt-2">
                    R$ {{ number_format((float) $produtos->sum('recipe_total_cost'), 2, ',', '.') }}
                </h3>

                <p class="text-xs text-gray-400 mt-1">
                    Soma dos custos exibidos nesta listagem
                </p>
            </div>

            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-2xl">
                💰
            </div>
        </div>
    </div>

</div>

{{-- LISTAGEM --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

    <div class="px-6 py-5 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-900">
            Receitas cadastradas
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            Consulte os ingredientes e edite a composição de cada produto.
        </p>
    </div>

    @if ($produtos->isNotEmpty())

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-[#FAF7F4]">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Produto
                        </th>

                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Ingredientes
                        </th>

                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-gray-500">
                            Custo da receita
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-gray-500">
                            Ações
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @foreach ($produtos as $produto)
                        <tr class="hover:bg-[#FFFCFA] transition">

                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-xl shrink-0">
                                        🍴
                                    </div>

                                    <div>
                                        <p class="font-semibold text-gray-900">
                                            {{ $produto->name }}
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            Produto cadastrado
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5">
                                @php
                                    $quantidadeIngredientes = $produto->ingredients->count();
                                @endphp

                                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm font-semibold
                                    {{ $quantidadeIngredientes > 0 ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $quantidadeIngredientes }}
                                    {{ $quantidadeIngredientes === 1 ? 'ingrediente' : 'ingredientes' }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <p class="font-bold text-gray-900">
                                    R$ {{ number_format((float) $produto->recipe_total_cost, 2, ',', '.') }}
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    Custo calculado da receita
                                </p>
                            </td>

                            <td class="px-6 py-5 text-right">
                                <a
                                    href="{{ route('admin.fichas-tecnicas.edit', $produto) }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#600707] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#7b1010] transition shadow-sm"
                                >
                                    <span>✎</span>
                                    Editar ficha
                                </a>
                            </td>

                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

    @else

        <div class="px-6 py-16 text-center">
            <div class="mx-auto mb-4 w-16 h-16 rounded-2xl bg-red-50 flex items-center justify-center text-3xl">
                📋
            </div>

            <h3 class="text-lg font-bold text-gray-800">
                Nenhum produto cadastrado
            </h3>

            <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                Cadastre produtos primeiro para poder criar e gerenciar suas fichas técnicas.
            </p>
        </div>

    @endif

</div>

@endsection
