
@extends('layouts.app')

@section('title', 'Acompanhar Pedido - FoodAVK')

@section('content')

<div class="min-h-screen bg-[#FAF7F4] px-4 py-10 sm:px-6">

    <div class="mx-auto max-w-4xl">

        <a href="{{ route('cardapio.index') }}"
            class="inline-flex items-center gap-2 text-sm font-bold text-[#600707] transition hover:text-[#B51219]">
            ← Voltar ao cardápio
        </a>

        <div class="mb-8 mt-7">
            <span class="inline-block rounded-full bg-[#F4E5E2] px-4 py-2 text-xs font-black uppercase tracking-wider text-[#8D1717]">
                FoodAVK • Acompanhamento
            </span>

            <h1 class="mt-4 text-3xl font-black text-[#3D1717] sm:text-4xl">
                Acompanhe seu pedido
            </h1>

            <p class="mt-2 text-gray-500">
                Veja as atualizações e confira os detalhes da sua compra.
            </p>
        </div>

        @php
            $status = [
                'pending' => [
                    'titulo' => 'Pedido recebido',
                    'descricao' => 'Seu pedido foi recebido pelo restaurante.',
                    'icone' => '📥',
                    'fundo' => 'bg-amber-50',
                    'texto' => 'text-amber-700',
                    'borda' => 'border-amber-200',
                ],
                'preparing' => [
                    'titulo' => 'Em preparação',
                    'descricao' => 'A equipe está preparando seu pedido com carinho.',
                    'icone' => '👨‍🍳',
                    'fundo' => 'bg-blue-50',
                    'texto' => 'text-blue-700',
                    'borda' => 'border-blue-200',
                ],
                'ready' => [
                    'titulo' => 'Pedido pronto',
                    'descricao' => 'Seu pedido está pronto para entrega ou retirada.',
                    'icone' => '✅',
                    'fundo' => 'bg-green-50',
                    'texto' => 'text-green-700',
                    'borda' => 'border-green-200',
                ],
                'completed' => [
                    'titulo' => 'Pedido concluído',
                    'descricao' => 'Seu pedido foi finalizado. Obrigado pela preferência!',
                    'icone' => '🎉',
                    'fundo' => 'bg-green-50',
                    'texto' => 'text-green-700',
                    'borda' => 'border-green-200',
                ],
                'cancelled' => [
                    'titulo' => 'Pedido cancelado',
                    'descricao' => 'Este pedido foi cancelado pelo restaurante.',
                    'icone' => '❌',
                    'fundo' => 'bg-red-50',
                    'texto' => 'text-red-700',
                    'borda' => 'border-red-200',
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

        {{-- STATUS ATUAL --}}
        <section class="overflow-hidden rounded-3xl border border-[#EDE3DC] bg-white shadow-sm">

            <div class="border-b border-[#EDE3DC] bg-[#600707] px-6 py-7 text-white sm:px-8">

                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-sm font-semibold text-white/70">
                            Número do pedido
                        </p>

                        <h2 class="mt-1 text-2xl font-black">
                            #{{ $pedido->order_number }}
                        </h2>
                    </div>

                    <div class="rounded-2xl border border-white/20 bg-white/10 px-5 py-3">
                        <p class="text-xs font-semibold text-white/70">
                            Status atual
                        </p>

                        <p class="mt-1 font-black">
                            {{ $atual['titulo'] }}
                        </p>
                    </div>

                </div>

            </div>

            <div class="p-5 sm:p-8">

                <div class="flex flex-col gap-4 rounded-2xl border {{ $atual['borda'] }} {{ $atual['fundo'] }} p-5 sm:flex-row sm:items-center">

                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white text-3xl shadow-sm">
                        {{ $atual['icone'] }}
                    </div>

                    <div>
                        <p class="text-xl font-black {{ $atual['texto'] }}">
                            {{ $atual['titulo'] }}
                        </p>

                        <p class="mt-1 text-sm text-gray-600">
                            {{ $atual['descricao'] }}
                        </p>
                    </div>

                </div>

                {{-- ETAPAS --}}
                @if($pedido->status !== 'cancelled')

                    <div class="mt-9">

                        <h3 class="mb-6 text-lg font-black text-[#3D1717]">
                            Progresso do pedido
                        </h3>

                        <div class="space-y-6">

                            @foreach($etapas as $chave => $nome)

                                @php
                                    $indice = array_search($chave, array_keys($etapas));
                                    $concluida = $ordem >= $indice;
                                    $ativa = $pedido->status === $chave;
                                @endphp

                                <div class="flex items-center gap-4">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full font-black
                                        {{ $concluida ? 'bg-[#600707] text-white' : 'border-2 border-gray-200 bg-white text-gray-400' }}">
                                        {{ $concluida ? '✓' : $indice + 1 }}
                                    </div>

                                    <div class="flex-1">
                                        <p class="font-bold {{ $ativa ? 'text-[#8D1717]' : ($concluida ? 'text-[#3D1717]' : 'text-gray-400') }}">
                                            {{ $nome }}
                                        </p>

                                        @if($ativa)
                                            <p class="mt-1 text-xs font-semibold text-[#8D1717]">
                                                Etapa atual
                                            </p>
                                        @elseif($concluida)
                                            <p class="mt-1 text-xs text-green-700">
                                                Etapa concluída
                                            </p>
                                        @endif
                                    </div>

                                    @if($ativa)
                                        <span class="rounded-full bg-[#F4E5E2] px-3 py-1 text-xs font-bold text-[#8D1717]">
                                            Atual
                                        </span>
                                    @endif

                                </div>

                            @endforeach

                        </div>

                    </div>

                @endif

            </div>

        </section>

        {{-- RESUMO DO PEDIDO --}}
        <section class="mt-7 rounded-3xl border border-[#EDE3DC] bg-white p-5 shadow-sm sm:p-8">

            <div class="mb-6 flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F6E9E5] text-xl">
                    🛍️
                </div>

                <div>
                    <h2 class="text-xl font-black text-[#3D1717]">
                        Resumo do pedido
                    </h2>

                    <p class="text-sm text-gray-500">
                        Confira os produtos da sua compra.
                    </p>
                </div>
            </div>

            <div class="divide-y divide-[#F0EAE5]">

                @foreach($pedido->items as $item)

                    <div class="flex items-center justify-between gap-4 py-5">

                        <div>
                            <p class="font-bold text-[#3D1717]">
                                {{ $item->quantity }}x {{ $item->product_name }}
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                R$ {{ number_format($item->unit_price, 2, ',', '.') }} cada
                            </p>
                        </div>

                        <p class="whitespace-nowrap font-black text-[#600707]">
                            R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                        </p>

                    </div>

                @endforeach

            </div>

            <div class="mt-5 flex items-center justify-between rounded-2xl bg-[#FAF7F4] p-5">
                <span class="font-bold text-gray-600">Total do pedido</span>

                <span class="text-2xl font-black text-[#8D1717]">
                    R$ {{ number_format($pedido->total, 2, ',', '.') }}
                </span>
            </div>

        </section>

        {{-- ENTREGA --}}
        <section class="mt-7 rounded-3xl border border-[#EDE3DC] bg-white p-5 shadow-sm sm:p-8">

            <div class="mb-5 flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F6E9E5] text-xl">
                    🚚
                </div>

                <div>
                    <h2 class="text-xl font-black text-[#3D1717]">
                        Informações de recebimento
                    </h2>

                    <p class="text-sm text-gray-500">
                        Como você receberá seu pedido.
                    </p>
                </div>
            </div>

            <div class="space-y-4 rounded-2xl bg-[#FAF7F4] p-5 text-sm">

                <div>
                    <p class="font-bold text-gray-500">Tipo de recebimento</p>

                    <p class="mt-1 font-bold text-[#3D1717]">
                        {{ $pedido->fulfillment_type === 'delivery' ? '🚚 Entrega' : '🏪 Retirada' }}
                    </p>
                </div>

                @if($pedido->fulfillment_type === 'delivery')

                    <div class="border-t border-[#EDE3DC] pt-4">
                        <p class="font-bold text-gray-500">Endereço</p>

                        <p class="mt-1 text-[#3D1717]">
                            {{ $pedido->delivery_address }}
                        </p>
                    </div>

                    @if($pedido->delivery_complement)
                        <div class="border-t border-[#EDE3DC] pt-4">
                            <p class="font-bold text-gray-500">Complemento / Referência</p>

                            <p class="mt-1 text-[#3D1717]">
                                {{ $pedido->delivery_complement }}
                            </p>
                        </div>
                    @endif

                @endif

            </div>

        </section>

        {{-- ATUALIZAÇÃO --}}
        <section class="mt-7 rounded-3xl border border-[#EDE3DC] bg-white p-6 text-center shadow-sm">

            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#F6E9E5] text-xl">
                🔄
            </div>

            <h3 class="mt-4 font-black text-[#3D1717]">
                Acompanhe as atualizações
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                Esta página atualiza automaticamente a cada 10 segundos.
            </p>

            <a href="{{ url()->current() }}?pedido={{ urlencode($pedido->order_number) }}"
                class="mt-5 inline-flex items-center justify-center rounded-xl bg-[#600707] px-7 py-3 font-bold text-white transition hover:bg-[#8D1717]">
                Atualizar agora
            </a>

        </section>

    </div>

</div>

<script>
    setTimeout(function () {
        window.location.reload();
    }, 10000);
</script>

@endsection
