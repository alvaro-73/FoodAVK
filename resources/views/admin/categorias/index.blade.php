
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
                Categorias
            </h2>

            <p class="text-gray-500 mt-1">
                Organize os produtos em categorias no cardápio.
            </p>
        </div>

        <a href="{{ route('admin.categorias.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#600707] hover:bg-[#850D0D] text-white font-semibold px-5 py-3 rounded-xl shadow-sm transition">
            <span class="text-lg">+</span>
            Nova categoria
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
                    <p class="text-sm text-gray-500">Total de categorias</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $categorias->count() }}
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                    🗂️
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Categorias ativas</p>
                    <h3 class="text-3xl font-bold text-green-700 mt-2">
                        {{ $categorias->where('active', true)->count() }}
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
                    <p class="text-sm text-gray-500">Categorias inativas</p>
                    <h3 class="text-3xl font-bold text-red-700 mt-2">
                        {{ $categorias->where('active', false)->count() }}
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                    ⏸️
                </div>
            </div>
        </div>

    </div>

    {{-- Lista de categorias --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="p-5 sm:p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">
                Lista de categorias
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Visualize e gerencie as categorias cadastradas.
            </p>
        </div>

        @if($categorias->isEmpty())

            <div class="flex flex-col items-center justify-center text-center py-16 px-5">

                <div class="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center text-4xl mb-4">
                    🗂️
                </div>

                <h3 class="text-lg font-bold text-gray-800">
                    Nenhuma categoria cadastrada
                </h3>

                <p class="text-gray-500 text-sm mt-2 max-w-sm">
                    Cadastre categorias para organizar melhor os produtos do restaurante.
                </p>

                <a href="{{ route('admin.categorias.create') }}"
                   class="mt-5 bg-[#600707] hover:bg-[#850D0D] text-white px-5 py-3 rounded-xl font-semibold transition">
                    Cadastrar primeira categoria
                </a>

            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-[#FAF7F4]">
                        <tr class="text-xs uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-4 font-semibold">Categoria</th>
                            <th class="px-6 py-4 font-semibold">Descrição</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-center">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($categorias as $categoria)

                            <tr class="hover:bg-[#FFFCFA] transition-colors">

                                {{-- Nome --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">

                                        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-xl shrink-0">
                                            🍽️
                                        </div>

                                        <span class="font-semibold text-gray-800">
                                            {{ $categoria->name }}
                                        </span>

                                    </div>
                                </td>

                                {{-- Descrição --}}
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-600">
                                        {{ $categoria->description ?: 'Sem descrição' }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4">
                                    @if($categoria->active)
                                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-green-50 text-green-700 text-xs font-bold">
                                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                            Ativa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 text-red-700 text-xs font-bold">
                                            <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                            Inativa
                                        </span>
                                    @endif
                                </td>

                                {{-- Ações --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a
                                            href="{{ route('admin.categorias.edit', $categoria) }}"
                                            class="px-3 py-2 rounded-lg bg-[#F8EEEE] text-[#600707] hover:bg-[#EEDADA] text-sm font-semibold transition"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.categorias.destroy', $categoria) }}"
                                            onsubmit="return confirm('Tem certeza que deseja excluir esta categoria?')"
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
                Exibindo {{ $categorias->count() }} categoria(s).
            </p>
        </div>

    </div>

</div>

@endsection
