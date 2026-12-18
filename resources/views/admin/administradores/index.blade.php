
@extends('layouts.admin')

@section('title', 'Administradores - FoodAVK')

@section('admin-content')

<div class="space-y-8">

    {{-- CABEÇALHO --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-sm text-[#A47776] font-semibold uppercase tracking-wider">
                Gestão do sistema
            </p>

            <h1 class="text-3xl font-bold text-[#46262B] mt-1">
                Administradores
            </h1>

            <p class="text-gray-500 mt-2">
                Gerencie quem possui acesso ao painel administrativo.
            </p>
        </div>

        <div class="bg-[#F5E5DF] text-[#641E2B] px-5 py-3 rounded-xl">
            <span class="text-sm font-medium">Administradores cadastrados</span>
            <p class="text-2xl font-bold">{{ $administradores->count() }}</p>
        </div>
    </div>

    {{-- MENSAGENS --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    {{-- ADMINISTRADORES --}}
    <section class="bg-white rounded-2xl shadow-sm border border-[#EDE5DF] overflow-hidden">

        <div class="px-6 py-5 border-b border-[#EDE5DF]">
            <h2 class="text-xl font-bold text-[#46262B]">
                Contas administrativas
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Usuários que possuem acesso ao painel do FoodAVK.
            </p>
        </div>

        <div class="divide-y divide-gray-100">

            @forelse($administradores as $administrador)

                <div class="p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#F5E5DF] text-[#641E2B] flex items-center justify-center font-bold text-lg">
                            {{ strtoupper(substr($administrador->name, 0, 1)) }}
                        </div>

                        <div>
                            <h3 class="font-bold text-[#46262B]">
                                {{ $administrador->name }}

                                @if($administrador->id === auth()->id())
                                    <span class="text-xs text-gray-500 font-normal">
                                        (Você)
                                    </span>
                                @endif
                            </h3>

                            <p class="text-sm text-gray-500">
                                {{ $administrador->email }}
                            </p>

                            <span class="inline-block mt-2 text-xs font-semibold bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                Administrador
                            </span>
                        </div>
                    </div>

                    @if($administrador->id === auth()->id())
                        <span class="text-sm text-gray-400">
                            Sua conta atual
                        </span>
                    @else
                        <form
                            method="POST"
                            action="{{ route('admin.administradores.rebaixar', $administrador) }}"
                            onsubmit="return confirm('Tem certeza de que deseja retirar o acesso administrativo desta conta?')"
                        >
                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="px-5 py-2.5 rounded-xl bg-red-50 text-red-700 hover:bg-red-100 font-semibold transition"
                            >
                                Remover administrador
                            </button>
                        </form>
                    @endif

                </div>

            @empty

                <div class="p-8 text-center text-gray-500">
                    Nenhum administrador encontrado.
                </div>

            @endforelse

        </div>
    </section>

    {{-- CLIENTES --}}
    <section class="bg-white rounded-2xl shadow-sm border border-[#EDE5DF] overflow-hidden">

        <div class="px-6 py-5 border-b border-[#EDE5DF]">
            <h2 class="text-xl font-bold text-[#46262B]">
                Contas de clientes
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Promova uma conta para conceder acesso administrativo.
            </p>
        </div>

        <div class="divide-y divide-gray-100">

            @forelse($clientes as $cliente)

                <div class="p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center font-bold text-lg">
                            {{ strtoupper(substr($cliente->name, 0, 1)) }}
                        </div>

                        <div>
                            <h3 class="font-bold text-[#46262B]">
                                {{ $cliente->name }}
                            </h3>

                            <p class="text-sm text-gray-500">
                                {{ $cliente->email }}
                            </p>

                            <span class="inline-block mt-2 text-xs font-semibold bg-gray-100 text-gray-600 px-3 py-1 rounded-full">
                                Cliente
                            </span>
                        </div>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('admin.administradores.promover', $cliente) }}"
                        onsubmit="return confirm('Deseja conceder acesso administrativo a esta conta?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#641E2B] text-white hover:bg-[#7D2939] font-semibold transition"
                        >
                            Promover a administrador
                        </button>
                    </form>

                </div>

            @empty

                <div class="p-8 text-center text-gray-500">
                    Não existem contas de clientes cadastradas.
                </div>

            @endforelse

        </div>
    </section>

    {{-- AVISO --}}
    <div class="bg-[#F5EDE8] border border-[#E8D8CE] rounded-xl p-5">
        <p class="font-semibold text-[#641E2B]">
            Atenção à segurança
        </p>

        <p class="text-sm text-gray-600 mt-1">
            Administradores possuem acesso às funções de gerenciamento do restaurante.
            Conceda esse nível de acesso somente a pessoas autorizadas.
        </p>
    </div>

</div>

@endsection
