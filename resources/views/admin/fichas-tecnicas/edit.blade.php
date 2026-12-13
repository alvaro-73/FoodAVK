
@extends('layouts.admin')

@section('admin-content')

<div class="mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-red-800 mb-1">
                PRODUÇÃO / FICHAS TÉCNICAS
            </p>

            <h2 class="text-2xl font-bold text-gray-900">
                Ficha técnica
            </h2>

            <p class="text-gray-500 mt-1">
                Configure os ingredientes e acompanhe o custo de produção.
            </p>
        </div>

        <a href="{{ route('admin.fichas-tecnicas.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-gray-700 font-semibold hover:bg-gray-50 transition">
            ← Voltar
        </a>
    </div>
</div>

{{-- PRODUTO --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center text-3xl shrink-0">
            🍽️
        </div>

        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400">
                Produto selecionado
            </p>

            <h3 class="text-xl font-bold text-gray-900 mt-1">
                {{ $produto->name }}
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Ficha técnica e composição da receita
            </p>
        </div>
    </div>
</div>

{{-- ERROS --}}
@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
        <div class="flex items-center gap-2 mb-2 text-red-800 font-semibold">
            <span>⚠</span>
            <span>Verifique as informações abaixo</span>
        </div>

        <ul class="list-disc pl-5 text-sm text-red-700 space-y-1">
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

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        {{-- CABEÇALHO --}}
        <div class="px-6 py-5 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">
                Ingredientes da receita
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Selecione os ingredientes utilizados e informe a quantidade necessária.
            </p>
        </div>

        {{-- ORIENTAÇÃO --}}
        <div class="mx-6 mt-5 rounded-xl bg-amber-50 border border-amber-100 p-4">
            <div class="flex gap-3">
                <span class="text-xl">💡</span>

                <div>
                    <p class="font-semibold text-amber-900 text-sm">
                        Como preencher?
                    </p>

                    <p class="text-sm text-amber-800 mt-1">
                        Marque os ingredientes utilizados na receita e informe a quantidade consumida. O sistema calculará o custo de cada ingrediente automaticamente.
                    </p>

                    <p class="text-xs text-amber-700 mt-2">
                        Produtos industrializados ou bebidas podem ficar sem ingredientes cadastrados.
                    </p>
                </div>
            </div>
        </div>

        {{-- LISTA DE INGREDIENTES --}}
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
                    class="recipe-row rounded-2xl border border-gray-100 p-5 mb-4 last:mb-0 hover:border-red-100 hover:bg-[#FFFCFA] transition"
                    data-recipe-row
                    data-cost="{{ (float) $ingrediente->cost_per_unit }}"
                    data-cost-type="{{ $tipoCusto }}"
                    data-unit="{{ $ingrediente->unit }}"
                >

                    <div class="flex flex-col lg:flex-row lg:items-center gap-5">

                        {{-- SELEÇÃO E INFORMAÇÕES --}}
                        <div class="flex items-start gap-4 flex-1 min-w-0">

                            <input
                                type="checkbox"
                                name="ingredients[{{ $index }}][id]"
                                value="{{ $ingrediente->id }}"
                                class="recipe-checkbox mt-1 h-5 w-5 rounded border-gray-300 text-red-800 focus:ring-red-700"
                                {{ $selecionado ? 'checked' : '' }}
                            >

                            <div class="min-w-0">
                                <p class="font-bold text-gray-900">
                                    {{ $ingrediente->name }}
                                </p>

                                <div class="flex flex-wrap gap-2 mt-2">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Estoque: {{ $ingrediente->unit }}
                                    </span>

                                    <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-800">
                                        Compra: {{ $unidadesCusto[$tipoCusto] ?? $tipoCusto }}
                                    </span>
                                </div>

                                <p class="text-sm text-gray-500 mt-2">
                                    Preço de compra:
                                    <strong class="text-gray-800">
                                        R$ {{ number_format((float) $ingrediente->cost_per_unit, 2, ',', '.') }}
                                    </strong>
                                    / {{ $unidadesCusto[$tipoCusto] ?? $tipoCusto }}
                                </p>
                            </div>

                        </div>

                        {{-- QUANTIDADE --}}
                        <div class="w-full lg:w-52 shrink-0">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Quantidade utilizada
                            </label>

                            <input
                                type="number"
                                name="ingredients[{{ $index }}][quantity]"
                                value="{{ $quantidade }}"
                                min="0.001"
                                step="0.001"
                                placeholder="Ex.: 0.500"
                                class="recipe-quantity w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-800 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"
                            >

                            <p class="text-xs text-gray-400 mt-1">
                                Unidade: {{ $ingrediente->unit }}
                            </p>
                        </div>

                        {{-- CUSTO --}}
                        <div class="lg:w-44 lg:text-right shrink-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Custo na receita
                            </p>

                            <p class="recipe-cost text-xl font-bold text-[#600707] mt-2">
                                R$ 0,00
                            </p>
                        </div>

                    </div>

                    <p class="recipe-error hidden text-sm text-red-600 mt-3 rounded-lg bg-red-50 p-3"></p>

                </div>

            @empty

                <div class="py-12 text-center">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-50 flex items-center justify-center text-3xl mb-4">
                        📦
                    </div>

                    <h3 class="font-bold text-gray-800">
                        Nenhum ingrediente disponível
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                        Cadastre e ative ingredientes no módulo de estoque para adicioná-los às fichas técnicas.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- TOTAL --}}
        <div class="bg-[#FAF7F4] border-t border-gray-100 px-6 py-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <p class="text-sm font-semibold text-gray-600">
                        Custo total dos ingredientes
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Soma dos ingredientes selecionados para esta receita.
                    </p>
                </div>

                <div class="sm:text-right">
                    <p
                        id="recipe-total"
                        class="text-3xl font-bold text-[#600707]"
                    >
                        R$ 0,00
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Valor calculado automaticamente
                    </p>
                </div>

            </div>

        </div>

        {{-- BOTÕES --}}
        <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 p-6 border-t border-gray-100">

            <a
                href="{{ route('admin.fichas-tecnicas.index') }}"
                class="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-700 font-semibold hover:bg-gray-50 transition"
            >
                Cancelar
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#600707] px-6 py-3 font-semibold text-white shadow-sm hover:bg-[#7b1010] transition"
            >
                <span>✓</span>
                Salvar ficha técnica
            </button>

        </div>

    </div>
</form>

{{-- CÁLCULO AUTOMÁTICO --}}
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
