@extends('layouts.cliente')

@section('cliente-content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Meu Perfil</h2>
    <p class="text-gray-600 mt-1">
        Consulte e atualize seus dados pessoais.
    </p>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-100 text-green-800 p-3">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 text-red-800 p-3">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('cliente.perfil.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nome completo</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $usuario->name) }}"
                required
                class="w-full border rounded-lg p-3"
            >
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">E-mail</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $usuario->email) }}"
                required
                class="w-full border rounded-lg p-3"
            >
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Telefone</label>
            <input
                type="text"
                name="phone"
                value="{{ old('phone', $cliente?->phone) }}"
                maxlength="20"
                class="w-full border rounded-lg p-3"
            >
        </div>

        <div class="flex gap-3">
            <button
                type="submit"
                class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-lg"
            >
                Salvar alterações
            </button>

            <a href="{{ route('cliente.index') }}"
                class="border px-5 py-2 rounded-lg">
                Voltar
            </a>
        </div>
    </form>
</div>

@endsection
