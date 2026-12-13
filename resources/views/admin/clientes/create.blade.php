
@extends('layouts.admin')

@section('admin-content')
    <div class="max-w-4xl mx-auto">

        {{-- Cabeçalho --}}
        <div class="mb-7">
            <a href="{{ route('admin.clientes.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#800000] hover:text-[#B51219] transition">
                <span>←</span>
                Voltar para clientes
            </a>

            <div class="mt-5">
                <span class="text-xs font-bold uppercase tracking-wider text-[#A00000]">
                    Gestão de clientes
                </span>

                <h2 class="text-3xl font-bold text-gray-800 mt-1">
                    Novo cliente
                </h2>

                <p class="text-gray-500 mt-2">
                    Cadastre as informações do cliente para facilitar o gerenciamento dos pedidos.
                </p>
            </div>
        </div>

        {{-- Formulário --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

            <div class="bg-[#600707] px-6 py-5">
                <h3 class="text-lg font-bold text-white">
                    Dados do cliente
                </h3>
                <p class="text-sm text-red-100 mt-1">
                    Preencha os campos abaixo para realizar o cadastro.
                </p>
            </div>

            <form action="{{ route('admin.clientes.store') }}" method="POST" class="p-6 md:p-8">
                @csrf

                <div class="mb-6">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nome completo <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="255"
                        placeholder="Digite o nome completo"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
                    >

                    @error('name')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            E-mail
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            maxlength="255"
                            placeholder="exemplo@email.com"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
                        >

                        @error('email')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            Telefone <span class="text-red-600">*</span>
                        </label>

                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            required
                            maxlength="15"
                            placeholder="(00) 00000-0000"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
                        >

                        @error('phone')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="mt-6 mb-8">
                    <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                        Endereço <span class="text-red-600">*</span>
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        rows="4"
                        required
                        maxlength="500"
                        placeholder="Rua, número, bairro e cidade"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition resize-y"
                    >{{ old('address') }}</textarea>

                    @error('address')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Botões --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-gray-100 pt-6">

                    <a href="{{ route('admin.clientes.index') }}"
                       class="px-6 py-3 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 text-center font-semibold transition">
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="px-6 py-3 rounded-xl bg-[#800000] hover:bg-[#600707] text-white font-bold shadow-sm transition cursor-pointer">
                        Cadastrar cliente
                    </button>

                </div>
            </form>
        </div>

        <p class="text-xs text-gray-400 mt-4">
            <span class="text-red-600">*</span> Campos obrigatórios.
        </p>

    </div>
@endsection
