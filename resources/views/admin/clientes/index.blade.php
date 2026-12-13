
@extends('layouts.admin')

@section('admin-content')

    {{-- Cabeçalho --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <span class="text-sm font-semibold text-red-800 uppercase tracking-wider">
                Gerenciamento
            </span>

            <h2 class="text-3xl font-bold text-gray-900 mt-1">
                Clientes
            </h2>

            <p class="text-gray-500 mt-2">
                Gerencie os clientes cadastrados no restaurante.
            </p>
        </div>

        <a href="{{ route('admin.clientes.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#600707] hover:bg-[#800909] text-white font-semibold px-5 py-3 rounded-xl shadow-sm transition duration-200">
            <span class="text-xl">+</span>
            Novo cliente
        </a>
    </div>

    {{-- Mensagens --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 p-4 rounded-2xl mb-6">
            <span class="text-xl">✓</span>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 p-4 rounded-2xl mb-6">
            <span class="text-xl">⚠️</span>
            <p class="font-medium">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Indicadores --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Total de clientes
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $clientes->count() }}
                    </p>

                    <p class="text-xs text-[#800909] font-medium mt-2">
                        Clientes cadastrados
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-2xl">
                    👥
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Clientes com e-mail
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $clientes->whereNotNull('email')->count() }}
                    </p>

                    <p class="text-xs text-blue-700 font-medium mt-2">
                        Com e-mail informado
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-2xl">
                    ✉️
                </div>
            </div>
        </div>

    </div>

    {{-- Lista de clientes --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

        <div class="flex flex-wrap items-center justify-between gap-3 p-6 border-b border-gray-100">
            <div>
                <h3 class="text-lg font-bold text-gray-900">
                    Todos os clientes
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Confira os dados dos clientes cadastrados.
                </p>
            </div>

            <span class="text-sm font-semibold text-[#600707] bg-red-50 px-4 py-2 rounded-full">
                {{ $clientes->count() }} cliente(s)
            </span>
        </div>

        @if($clientes->isEmpty())

            <div class="flex flex-col items-center justify-center text-center py-16 px-6">
                <div class="w-20 h-20 rounded-full bg-red-50 flex items-center justify-center text-4xl mb-5">
                    👥
                </div>

                <h3 class="text-lg font-bold text-gray-800">
                    Nenhum cliente cadastrado
                </h3>

                <p class="text-gray-500 text-sm mt-2 max-w-sm">
                    Ainda não existem clientes cadastrados. Cadastre o primeiro para começar a organizar seus clientes.
                </p>

                <a href="{{ route('admin.clientes.create') }}"
                   class="mt-6 bg-[#600707] hover:bg-[#800909] text-white font-semibold px-5 py-3 rounded-xl transition">
                    + Novo cliente
                </a>
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[700px]">

                    <thead class="bg-[#FAF7F4]">
                        <tr class="text-xs uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-4 font-semibold">Cliente</th>
                            <th class="px-6 py-4 font-semibold">E-mail</th>
                            <th class="px-6 py-4 font-semibold">Telefone</th>
                            <th class="px-6 py-4 font-semibold">Ações</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach($clientes as $cliente)

                            <tr class="hover:bg-[#FFFCFA] transition duration-150">

                                {{-- Nome --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-red-50 text-[#800909] flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($cliente->name, 0, 1)) }}
                                        </div>

                                        <span class="font-semibold text-gray-800">
                                            {{ $cliente->name }}
                                        </span>
                                    </div>
                                </td>

                                {{-- E-mail --}}
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $cliente->email ?? 'Não informado' }}
                                </td>

                                {{-- Telefone --}}
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $cliente->phone ?? 'Não informado' }}
                                </td>

                                {{-- Ações --}}
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center gap-2">

                                        <a href="{{ route('admin.clientes.edit', $cliente) }}"
                                           class="inline-flex items-center gap-2 bg-red-50 hover:bg-red-100 text-[#800909] px-4 py-2 rounded-lg text-sm font-semibold transition">
                                            ✏️ Editar
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.clientes.destroy', $cliente) }}"
                                              onsubmit="return confirm('Tem certeza que deseja excluir este cliente?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="inline-flex items-center gap-2 bg-gray-100 hover:bg-red-100 text-gray-600 hover:text-red-700 px-4 py-2 rounded-lg text-sm font-semibold transition">
                                                🗑️ Excluir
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

        <div class="px-6 py-4 bg-[#FFFCFA] border-t border-gray-100">
            <p class="text-xs text-gray-500">
                Exibindo {{ $clientes->count() }} cliente(s).
            </p>
        </div>

    </div>

@endsection
