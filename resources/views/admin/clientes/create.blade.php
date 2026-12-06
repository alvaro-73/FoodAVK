@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Novo cliente</h2>
        <p class="text-gray-600 mt-1">Cadastre um novo cliente no restaurante.</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('admin.clientes.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label for="name" class="block text-gray-700 font-medium mb-2">
                    Nome completo *
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                >

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="email" class="block text-gray-700 font-medium mb-2">
                    E-mail
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                >

                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="phone" class="block text-gray-700 font-medium mb-2">
                    Telefone
                </label>

                <input
                    type="text"
                    name="phone"
                    id="phone"
                    value="{{ old('phone') }}"
                    maxlength="15"
                    inputmode="numeric"
                    oninput="formatarTelefone(this)"
                    placeholder="(85) 99999-9999"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                >

                @error('phone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="address" class="block text-gray-700 font-medium mb-2">
                    Endereço
                </label>

                <textarea
                    name="address"
                    id="address"
                    rows="3"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                >{{ old('address') }}</textarea>

                @error('address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-lg font-bold transition-colors cursor-pointer"
                >
                    Cadastrar cliente
                </button>

                <a
                    href="{{ route('admin.clientes.index') }}"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-lg font-bold transition-colors"
                >
                    Cancelar
                </a>
            </div>
        </form>
    </div>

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
