
@extends('layouts.admin')

@section('admin-content')

<div class="space-y-6">

    {{-- Cabeçalho --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-sm font-semibold text-red-800 uppercase tracking-wider">
                Gerenciamento
            </span>

            <h2 class="text-3xl font-bold text-gray-900 mt-1">
                Produtos
            </h2>

            <p class="text-gray-500 mt-1">
                Gerencie os produtos disponíveis no restaurante.
            </p>
        </div>

        <a href="{{ route('admin.produtos.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#600707] hover:bg-[#850D0D] text-white font-semibold px-5 py-3 rounded-xl shadow-sm transition duration-200">
            <span class="text-lg">+</span>
            Novo produto
        </a>
    </div>

    {{-- Mensagens --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 p-4 rounded-xl">
            <span class="text-xl">✓</span>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 p-4 rounded-xl">
            <span class="text-xl">!</span>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- Indicadores --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total de produtos</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $produtos->count() }}
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                    🍽️
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Produtos ativos</p>
                    <h3 class="text-3xl font-bold text-green-700 mt-2">
                        {{ $produtos->where('active', true)->count() }}
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-2xl">
                    ✓
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Produtos inativos</p>
                    <h3 class="text-3xl font-bold text-red-700 mt-2">
                        {{ $produtos->where('active', false)->count() }}
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                    ⏸️
                </div>
            </div>
        </div>

    </div>

    {{-- Tabela de produtos --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 sm:p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">
                Lista de produtos
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Confira os produtos cadastrados no sistema.
            </p>
        </div>

        @if($produtos->isEmpty())

            <div class="flex flex-col items-center justify-center text-center py-16 px-5">
                <div class="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center text-4xl mb-4">
                    🍽️
                </div>

                <h3 class="text-lg font-bold text-gray-800">
                    Nenhum produto cadastrado
                </h3>

                <p class="text-gray-500 text-sm mt-2 max-w-sm">
                    Comece adicionando os produtos do restaurante para organizar seu cardápio.
                </p>

                <a href="{{ route('admin.produtos.create') }}"
                   class="mt-5 bg-[#600707] hover:bg-[#850D0D] text-white px-5 py-3 rounded-xl font-semibold transition">
                    Cadastrar primeiro produto
                </a>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#FAF7F4]">
                        <tr class="text-xs uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-4 font-semibold">Foto</th>
                            <th class="px-6 py-4 font-semibold">Produto</th>
                            <th class="px-6 py-4 font-semibold">Categoria</th>
                            <th class="px-6 py-4 font-semibold">Preço</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-center">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($produtos as $produto)

                            <tr class="hover:bg-[#FFFCFA] transition-colors">

                                {{-- Foto --}}
                                <td class="px-6 py-4">
                                    @if($produto->image)
                                        <img
                                            src="{{ asset('storage/' . $produto->image) }}"
                                            alt="{{ $produto->name }}"
                                            class="w-14 h-14 object-cover rounded-xl border border-gray-100 bg-gray-50"
                                        >
                                    @else
                                        <div class="w-14 h-14 bg-[#FAF7F4] rounded-xl flex items-center justify-center text-2xl">
                                            🍴
                                        </div>
                                    @endif
                                </td>

                                {{-- Nome --}}
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-gray-800">
                                        {{ $produto->name }}
                                    </span>
                                </td>

                                {{-- Categoria --}}
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600">
                                        {{ $produto->category?->name ?? 'Sem categoria' }}
                                    </span>
                                </td>

                                {{-- Preço --}}
                                <td class="px-6 py-4">
                                    <span class="font-bold text-[#600707]">
                                        R$ {{ number_format($produto->price, 2, ',', '.') }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4">
                                    @if($produto->active)
                                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-bold">
                                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                            Ativo
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 text-red-700 text-xs font-bold">
                                            <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                            Inativo
                                        </span>
                                    @endif
                                </td>

                                {{-- Ações --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a
                                            href="{{ route('admin.produtos.edit', $produto) }}"
                                            class="px-3 py-2 rounded-lg bg-[#F8EEEE] text-[#600707] hover:bg-[#EEDADA] text-sm font-semibold transition"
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
                                                class="px-3 py-2 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 text-sm font-semibold transition cursor-pointer"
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

        <div class="px-6 py-4 border-t border-gray-100 bg-[#FFFCFA]">
            <p class="text-sm text-gray-500">
                Exibindo {{ $produtos->count() }} produto(s).
            </p>
        </div>

    </div>

</div>

@endsection
