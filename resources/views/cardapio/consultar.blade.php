
@extends('layouts.app')

@section('title', 'Acompanhar Pedido - FoodAVK')

@section('content')

<div class="min-h-screen bg-[#FAF7F4] px-5 py-16 text-gray-800">

    <div class="mx-auto max-w-xl">

        {{-- VOLTAR --}}
        <a href="{{ route('cardapio.index') }}"
           class="inline-flex items-center gap-2 text-sm font-bold text-red-700 transition hover:text-red-900">
            ← Voltar ao cardápio
        </a>

        {{-- CARD PRINCIPAL --}}
        <div class="mt-8 overflow-hidden rounded-[2rem] border border-orange-100 bg-white shadow-xl shadow-orange-900/5">

            {{-- CABEÇALHO --}}
            <div class="bg-[#8F2025] px-8 py-10 text-center text-white">

                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-white/15 text-5xl">
                    📦
                </div>

                <h1 class="mt-5 text-3xl font-black">
                    Acompanhar pedido
                </h1>

                <p class="mt-3 text-sm leading-relaxed text-red-100">
                    Quer saber como está seu pedido?
                    Informe o número abaixo!
                </p>

            </div>

            {{-- CONTEÚDO --}}
            <div class="p-7 sm:p-9">

                <div class="mb-7 text-center">
                    <h2 class="text-xl font-extrabold text-gray-800">
                        Consulte seu pedido
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Digite o código recebido ao finalizar sua compra.
                    </p>
                </div>

                {{-- ERROS --}}
                @if($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- FORMULÁRIO --}}
                <form action="{{ route('pedido.acompanhar') }}" method="GET">

                    <label class="mb-2 block text-sm font-bold text-gray-700">
                        Número do pedido
                    </label>

                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xl">
                            🔎
                        </span>

                        <input
                            type="text"
                            name="pedido"
                            value="{{ request('pedido', old('pedido')) }}"
                            required
                            maxlength="30"
                            placeholder="Ex.: FAVK-261206-ABC123"
                            class="w-full rounded-2xl border border-orange-200 bg-[#FFFCF9] py-4 pl-12 pr-4 font-medium text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-red-500 focus:ring-4 focus:ring-red-100"
                        >
                    </div>

                    <button
                        type="submit"
                        class="mt-6 flex w-full items-center justify-center gap-2 rounded-2xl bg-[#8F2025] px-5 py-4 font-extrabold text-white shadow-lg shadow-red-900/15 transition hover:-translate-y-0.5 hover:bg-[#74191D]">
                        Consultar pedido
                        <span>→</span>
                    </button>

                </form>

                {{-- INFORMAÇÃO --}}
                <div class="mt-7 rounded-2xl bg-[#FAF3EC] p-4">
                    <div class="flex items-start gap-3">
                        <span class="text-xl">💡</span>

                        <div>
                            <p class="text-sm font-bold text-gray-800">
                                Onde encontrar meu código?
                            </p>

                            <p class="mt-1 text-xs leading-relaxed text-gray-600">
                                O número do pedido é disponibilizado após a finalização da compra. Utilize esse código para acompanhar o andamento.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <p class="mt-6 text-center text-xs font-medium text-gray-400">
            FoodAVK • Acompanhe seu pedido com facilidade ❤️
        </p>

    </div>
</div>

@endsection
