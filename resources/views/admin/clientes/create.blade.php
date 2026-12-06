
@extends('layouts.admin')

@section('admin-content')
    <div class="mb-6">
        <a href="{{ route('admin.clientes.index') }}"
           class="text-orange-600 hover:text-orange-700 font-medium">
            ← Voltar para clientes
        </a>

        <h2 class="text-2xl font-bold text-gray-800 mt-3">Novo cliente</h2>
        <p class="text-gray-600 mt-1">Preencha os dados para cadastrar um cliente.</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-3xl">
        <form action="{{ route('admin.clientes.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nome completo *
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    maxlength="255"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    placeholder="Digite o nome do cliente"
                >

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="mb-5">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        E-mail
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        maxlength="255"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                        placeholder="exemplo@email.com"
                    >

                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                        Telefone *
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        required
                        maxlength="15"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                        placeholder="(00) 00000-0000"
                    >

                    @error('phone')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                    Endereço *
                </label>

                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    required
                    maxlength="500"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                    placeholder="Rua, número, bairro e cidade"
                >{{ old('address') }}</textarea>

                @error('address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                <a href="{{ route('admin.clientes.index') }}"
                   class="px-5 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 text-center font-semibold">
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="px-5 py-3 rounded-lg bg-orange-600 hover:bg-orange-700 text-white font-bold transition-colors cursor-pointer"
                >
                    Cadastrar cliente
                </button>
            </div>
        </form>
    </div>
@endsection
