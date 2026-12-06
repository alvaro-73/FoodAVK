@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            Ficha Técnica: {{ $produto->name }}
        </h2>

        <p class="mt-1 text-gray-600">
            Cadastre os ingredientes utilizados neste produto.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
            <p class="font-semibold mb-2">Verifique os seguintes erros:</p>

            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.fichas-tecnicas.update', $produto) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="rounded-xl bg-white shadow overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800">
                    Ingredientes do produto
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Marque somente os ingredientes que fazem parte da receita.
                    Produtos industrializados ou bebidas podem ficar sem ingredientes.
                </p>
            </div>

            <div class="p-6">
                @forelse ($ingredientes as $index => $ingrediente)
                    @php
                        $vinculado = $produto->ingredients->firstWhere('id', $ingrediente->id);

                        $selecionado = old(
                            "ingredients.$index.id",
                            $vinculado ? $ingrediente->id : null
                        );

                        $quantidade = old(
                            "ingredients.$index.quantity",
                            $vinculado ? $vinculado->pivot->quantity : ''
                        );
                    @endphp

                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 border-b border-gray-100 py-4 last:border-0">
                        <div class="flex items-center gap-3 flex-1">
                            <input
                                type="checkbox"
                                name="ingredients[{{ $index }}][id]"
                                value="{{ $ingrediente->id }}"
                                class="h-5 w-5 rounded border-gray-300 text-indigo-600"
                                {{ $selecionado ? 'checked' : '' }}
                            >

                            <div>
                                <p class="font-medium text-gray-800">
                                    {{ $ingrediente->name }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Unidade: {{ $ingrediente->unit }}
                                </p>
                            </div>
                        </div>

                        <div class="w-full sm:w-48">
                            <label class="block text-sm font-medium text-gray-600 mb-1">
                                Quantidade utilizada
                            </label>

                            <input
                                type="number"
                                name="ingredients[{{ $index }}][quantity]"
                                value="{{ $quantidade }}"
                                min="0.001"
                                step="0.001"
                                placeholder="Ex.: 0.500"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">
                        Nenhum ingrediente ativo cadastrado.
                    </p>
                @endforelse
            </div>

            <div class="flex flex-col sm:flex-row justify-between gap-3 p-6 bg-gray-50 border-t border-gray-100">
                <a
                    href="{{ route('admin.fichas-tecnicas.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-gray-700 hover:bg-gray-100"
                >
                    Voltar
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 font-medium text-white hover:bg-indigo-700"
                >
                    Salvar ficha técnica
                </button>
            </div>
        </div>
    </form>
@endsection
