@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            Ficha Técnica: {{ $produto->name }}
        </h2>

        <p class="mt-1 text-gray-600">
            Cadastre os ingredientes e acompanhe automaticamente o custo da receita.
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
                    Marque somente os ingredientes utilizados na receita.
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

                        $tipoCusto = $ingrediente->cost_type ?? 'kg';

                        $unidadesCusto = [
                            'kg' => 'kg',
                            'L' => 'L',
                            'un' => 'un',
                        ];
                    @endphp

                    <div
                        class="recipe-row flex flex-col gap-4 border-b border-gray-100 py-5 last:border-0"
                        data-recipe-row
                        data-cost="{{ (float) $ingrediente->cost_per_unit }}"
                        data-cost-type="{{ $tipoCusto }}"
                        data-unit="{{ $ingrediente->unit }}"
                    >
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                            <div class="flex items-center gap-3 flex-1">
                                <input
                                    type="checkbox"
                                    name="ingredients[{{ $index }}][id]"
                                    value="{{ $ingrediente->id }}"
                                    class="recipe-checkbox h-5 w-5 rounded border-gray-300 text-indigo-600"
                                    {{ $selecionado ? 'checked' : '' }}
                                >

                                <div>
                                    <p class="font-medium text-gray-800">
                                        {{ $ingrediente->name }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        Estoque: {{ $ingrediente->unit }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        Compra:
                                        R$ {{ number_format((float) $ingrediente->cost_per_unit, 2, ',', '.') }}
                                        / {{ $unidadesCusto[$tipoCusto] ?? $tipoCusto }}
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
                                    class="recipe-quantity w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                            </div>

                            <div class="sm:w-40 sm:text-right">
                                <p class="text-xs text-gray-500">Custo na receita</p>

                                <p class="recipe-cost text-lg font-bold text-gray-800">
                                    R$ 0,00
                                </p>
                            </div>
                        </div>

                        <p class="recipe-error hidden text-sm text-red-600"></p>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">
                        Nenhum ingrediente ativo cadastrado.
                    </p>
                @endforelse
            </div>

            <div class="p-6 bg-orange-50 border-t border-orange-100">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="font-semibold text-gray-800">
                            Custo total dos ingredientes
                        </h3>

                        <p class="text-sm text-gray-500">
                            Soma dos ingredientes selecionados para esta receita.
                        </p>
                    </div>

                    <p
                        id="recipe-total"
                        class="text-3xl font-bold text-orange-600"
                    >
                        R$ 0,00
                    </p>
                </div>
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const linhas = document.querySelectorAll('[data-recipe-row]');
            const totalElemento = document.getElementById('recipe-total');

            const formatarMoeda = (valor) => {
                return valor.toLocaleString('pt-BR', {
                    style: 'currency',
                    currency: 'BRL'
                });
            };

            function calcularCusto(linha, quantidade) {
                const preco = Number(linha.dataset.cost);
                const tipoCusto = linha.dataset.costType;
                const unidade = linha.dataset.unit;

                if (!Number.isFinite(preco) || !Number.isFinite(quantidade)) {
                    return null;
                }

                if (tipoCusto === 'kg') {
                    if (unidade === 'kg') return quantidade * preco;
                    if (unidade === 'g') return (quantidade / 1000) * preco;
                }

                if (tipoCusto === 'L') {
                    if (unidade === 'L') return quantidade * preco;
                    if (unidade === 'ml') return (quantidade / 1000) * preco;
                }

                if (tipoCusto === 'un' && unidade === 'un') {
                    return quantidade * preco;
                }

                return null;
            }

            function atualizarCustos() {
                let total = 0;

                linhas.forEach(function (linha) {
                    const checkbox = linha.querySelector('.recipe-checkbox');
                    const campoQuantidade = linha.querySelector('.recipe-quantity');
                    const custoElemento = linha.querySelector('.recipe-cost');
                    const erroElemento = linha.querySelector('.recipe-error');

                    const quantidade = Number(campoQuantidade.value);

                    custoElemento.textContent = formatarMoeda(0);
                    erroElemento.classList.add('hidden');
                    erroElemento.textContent = '';

                    if (!checkbox.checked || !campoQuantidade.value || quantidade <= 0) {
                        return;
                    }

                    const custo = calcularCusto(linha, quantidade);

                    if (custo === null) {
                        erroElemento.textContent =
                            'A unidade do estoque não corresponde ao tipo de custo cadastrado. Confira este ingrediente.';
                        erroElemento.classList.remove('hidden');
                        return;
                    }

                    custoElemento.textContent = formatarMoeda(custo);
                    total += custo;
                });

                totalElemento.textContent = formatarMoeda(total);
            }

            linhas.forEach(function (linha) {
                linha.querySelector('.recipe-checkbox')
                    .addEventListener('change', atualizarCustos);

                linha.querySelector('.recipe-quantity')
                    .addEventListener('input', atualizarCustos);
            });

            atualizarCustos();
        });
    </script>
@endsection
