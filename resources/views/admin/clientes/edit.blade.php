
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
                    Editar cliente
                </h2>

                <p class="text-gray-500 mt-2">
                    Atualize as informações cadastrais do cliente.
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
                    Confira e altere os dados necessários.
                </p>
            </div>

            <form action="{{ route('admin.clientes.update', $cliente) }}"
                  method="POST"
                  class="p-6 md:p-8">

                @csrf
                @method('PUT')

                {{-- Nome --}}
                <div class="mb-6">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nome completo <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $cliente->name) }}"
                        required
                        maxlength="255"
                        placeholder="Digite o nome completo"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
                    >

                    @error('name')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- E-mail e telefone --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            E-mail
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', $cliente->email) }}"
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
                            name="phone"
                            id="phone"
                            value="{{ old('phone', $cliente->phone) }}"
                            maxlength="15"
                            inputmode="numeric"
                            oninput="formatarTelefone(this)"
                            placeholder="(85) 99999-9999"
                            required
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition"
                        >

                        @error('phone')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Endereço --}}
                <div class="mt-6 mb-8">
                    <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                        Endereço <span class="text-red-600">*</span>
                    </label>

                    <textarea
                        name="address"
                        id="address"
                        rows="4"
                        maxlength="500"
                        required
                        placeholder="Rua, número, bairro e cidade"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-gray-700 bg-[#FFFCFA] focus:outline-none focus:ring-2 focus:ring-[#800000]/20 focus:border-[#800000] transition resize-y"
                    >{{ old('address', $cliente->address) }}</textarea>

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
                        Salvar alterações
                    </button>

                </div>

            </form>
        </div>

        <p class="text-xs text-gray-400 mt-4">
            <span class="text-red-600">*</span> Campos obrigatórios.
        </p>

    </div>

    {{-- Formatação automática do telefone --}}
    <script>
        function formatarTelefone(input) {
            let numeros = input.value.replace(/\D/g, '').slice(0, 11);

            if (numeros.length <= 2) {
                input.value = numeros ? '(' + numeros : '';
            } else if (numeros.length <= 6) {
                input.value = '(' + numeros.slice(0, 2) + ') ' + numeros.slice(2);
            } else if (numeros.length <= 10) {
                input.value = '(' + numeros.slice(0, 2) + ') ' +
                    numeros.slice(2, 6) + '-' + numeros.slice(6);
            } else {
                input.value = '(' + numeros.slice(0, 2) + ') ' +
                    numeros.slice(2, 7) + '-' + numeros.slice(7);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const telefone = document.getElementById('phone');

            if (telefone.value) {
                formatarTelefone(telefone);
            }
        });
    </script>
@endsection
