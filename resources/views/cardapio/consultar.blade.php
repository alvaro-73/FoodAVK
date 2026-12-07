@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 px-5 py-16">
    <div class="mx-auto max-w-xl">

        <a href="{{ route('cardapio.index') }}"
            class="text-sm font-semibold text-orange-600 hover:underline">
            ← Voltar ao cardápio
        </a>

        <div class="mt-8 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">

            <div class="text-center">
                <div class="text-5xl">📦</div>

                <h1 class="mt-5 text-3xl font-black text-slate-900">
                    Acompanhar pedido
                </h1>

                <p class="mt-3 text-slate-500">
                    Informe o número do seu pedido para consultar o andamento.
                </p>
            </div>

            @if($errors->any())
                <div class="mt-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('pedido.acompanhar') }}" method="GET" class="mt-8">

                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Número do pedido
                </label>

                <input
                    type="text"
                    name="pedido"
                    value="{{ old('pedido') }}"
                    required
                    maxlength="30"
                    placeholder="Ex.: FAVK-261206-ABC123"
                    class="w-full rounded-xl border border-slate-300 px-4 py-4 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-100"
                >

                <button type="submit"
                    class="mt-5 w-full rounded-xl bg-orange-600 px-5 py-4 font-bold text-white transition hover:bg-orange-700">
                    Consultar pedido
                </button>

            </form>

        </div>
    </div>
</div>
@endsection
