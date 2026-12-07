@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-slate-50 px-5 py-12">

    <div class="mx-auto max-w-3xl">

        <a href="{{ route('cardapio.index') }}"
            class="text-sm font-semibold text-orange-600 hover:underline">
            ← Voltar ao cardápio
        </a>

        <div class="mt-8 rounded-3xl border border-slate-200 bg-white p-7 shadow-sm sm:p-10">

            <div class="text-center">

                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-orange-100 text-4xl">
                    🍔
                </div>

                <p class="mt-6 text-sm font-bold uppercase tracking-widest text-orange-600">
                    FoodAVK
                </p>

                <h1 class="mt-2 text-3xl font-black text-slate-900">
                    Acompanhar pedido
                </h1>

                <p class="mt-2 text-slate-500">
                    Acompanhe o andamento do seu pedido.
                </p>

                <div class="mt-6 rounded-2xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Número do pedido</p>
                    <p class="mt-1 text-xl font-black text-slate-900">
                        {{ $pedido->order_number }}
                    </p>
                </div>

            </div>

            @php
                $status = [
                    'pending' => [
                        'titulo' => 'Pedido recebido',
                        'descricao' => 'Seu pedido foi recebido pelo restaurante.',
                        'icone' => '📥',
                        'cor' => 'orange',
                    ],
                    'preparing' => [
                        'titulo' => 'Em preparação',
                        'descricao' => 'Seu pedido está sendo preparado.',
                        'icone' => '👨‍🍳',
                        'cor' => 'blue',
                    ],
                    'ready' => [
                        'titulo' => 'Pedido pronto',
                        'descricao' => 'Seu pedido está pronto para entrega ou retirada.',
                        'icone' => '✅',
                        'cor' => 'green',
                    ],
                    'completed' => [
                        'titulo' => 'Pedido concluído',
                        'descricao' => 'Seu pedido foi finalizado. Obrigado pela preferência!',
                        'icone' => '🎉',
                        'cor' => 'green',
                    ],
                    'cancelled' => [
                        'titulo' => 'Pedido cancelado',
                        'descricao' => 'Este pedido foi cancelado pelo restaurante.',
                        'icone' => '❌',
                        'cor' => 'red',
                    ],
                ];

                $atual = $status[$pedido->status] ?? $status['pending'];

                $etapas = [
                    'pending' => 'Pedido recebido',
                    'preparing' => 'Em preparação',
                    'ready' => 'Pedido pronto',
                    'completed' => 'Concluído',
                ];

                $ordem = array_search($pedido->status, array_keys($etapas));

                if ($ordem === false) {
                    $ordem = -1;
                }
            @endphp

            <div class="mt-8 rounded-2xl border border-slate-200 p-5">

                <div class="flex items-center gap-4">

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-{{ $atual['cor'] }}-100 text-2xl">
                        {{ $atual['icone'] }}
                    </div>

                    <div>
                        <p class="text-lg font-black text-slate-900">
                            {{ $atual['titulo'] }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $atual['descricao'] }}
                        </p>
                    </div>

                </div>

                @if($pedido->status !== 'cancelled')

                    <div class="mt-8 space-y-5">

                        @foreach($etapas as $chave => $nome)

                            @php
                                $indice = array_search($chave, array_keys($etapas));
                                $concluida = $ordem >= $indice;
                                $ativa = $pedido->status === $chave;
                            @endphp

                            <div class="flex items-center gap-4">

                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full
                                    {{ $concluida ? 'bg-green-500 text-white' : 'bg-slate-100 text-slate-400' }}">
                                    {{ $concluida ? '✓' : $indice + 1 }}
                                </div>

                                <div>
                                    <p class="font-bold {{ $ativa ? 'text-orange-600' : ($concluida ? 'text-slate-800' : 'text-slate-400') }}">
                                        {{ $nome }}
                                    </p>
                                </div>

                            </div>

                        @endforeach

                    </div>

                @endif

            </div>

            <div class="mt-8">

                <h2 class="text-lg font-black text-slate-900">
                    Resumo do pedido
                </h2>

                <div class="mt-4 divide-y divide-slate-100">

                    @foreach($pedido->items as $item)

                        <div class="flex justify-between gap-4 py-4">

                            <div>
                                <p class="font-bold text-slate-800">
                                    {{ $item->quantity }}x {{ $item->product_name }}
                                </p>

                                <p class="text-sm text-slate-500">
                                    R$ {{ number_format($item->unit_price, 2, ',', '.') }} cada
                                </p>
                            </div>

                            <p class="font-bold text-slate-800">
                                R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                            </p>

                        </div>

                    @endforeach

                </div>

                <div class="mt-4 flex justify-between border-t border-slate-200 pt-5 text-xl font-black">
                    <span>Total</span>
                    <span class="text-orange-600">
                        R$ {{ number_format($pedido->total, 2, ',', '.') }}
                    </span>
                </div>

                <div class="mt-6 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">
                    <p>
                        <strong>Recebimento:</strong>
                        {{ $pedido->fulfillment_type === 'delivery' ? 'Entrega' : 'Retirada' }}
                    </p>

                    @if($pedido->fulfillment_type === 'delivery')
                        <p class="mt-2">
                            <strong>Endereço:</strong>
                            {{ $pedido->delivery_address }}
                        </p>

                        @if($pedido->delivery_complement)
                            <p class="mt-1">
                                <strong>Complemento:</strong>
                                {{ $pedido->delivery_complement }}
                            </p>
                        @endif
                    @endif
                </div>

            </div>

            <div class="mt-8 text-center">

                <p class="text-sm text-slate-500">
                    A página atualiza automaticamente a cada 10 segundos.
                </p>

                <a href="{{ url()->current() }}?pedido={{ urlencode($pedido->order_number) }}"
                    class="mt-4 inline-block rounded-xl bg-orange-600 px-6 py-3 font-bold text-white hover:bg-orange-700">
                    Atualizar agora
                </a>

            </div>

        </div>

    </div>

</div>

<script>
    setTimeout(function () {
        window.location.reload();
    }, 10000);
</script>

@endsection
