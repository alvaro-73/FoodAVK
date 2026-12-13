
@extends('layouts.admin')

@section('admin-content')

    @php
        $statusNomes = [
            'pending' => 'Pendente',
            'preparing' => 'Em preparação',
            'ready' => 'Pronto',
            'completed' => 'Concluído',
            'cancelled' => 'Cancelado',
        ];

        $statusCores = [
            'pending' => 'bg-amber-100 text-amber-800',
            'preparing' => 'bg-blue-100 text-blue-800',
            'ready' => 'bg-emerald-100 text-emerald-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
        ];

        $formasPagamento = [
            'dinheiro' => 'Dinheiro',
            'pix' => 'PIX',
            'cartao' => 'Cartão',
        ];
    @endphp

    {{-- Cabeçalho --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <span class="text-sm font-semibold text-red-800 uppercase tracking-wider">
                Gerenciamento de pedidos
            </span>

            <h2 class="text-3xl font-bold text-gray-900 mt-1">
                Pedido #{{ $pedido->order_number }}
            </h2>

            <p class="text-gray-500 mt-2">
                Confira os produtos, valores e informações deste pedido.
            </p>
        </div>

        <a href="{{ route('admin.pedidos.index') }}"
           class="inline-flex items-center justify-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold px-5 py-3 rounded-xl transition">
            <span>←</span>
            Voltar aos pedidos
        </a>

    </div>

    {{-- Mensagem de sucesso --}}
    @if (session('success'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-2xl mb-6">
            <span class="text-xl">✓</span>
            <p class="font-medium">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Erros --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-2xl mb-6">
            <div class="flex items-center gap-2 font-bold mb-2">
                <span>⚠️</span>
                Verifique as informações:
            </div>

            <ul class="list-disc pl-6 text-sm space-y-1">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Resumo superior --}}
    <div class="bg-[#600707] rounded-2xl p-6 sm:p-8 mb-6 text-white shadow-sm">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

            <div>
                <p class="text-sm text-red-100 font-medium">
                    Valor total do pedido
                </p>

                <p class="text-3xl sm:text-4xl font-bold mt-2">
                    R$ {{ number_format($pedido->total, 2, ',', '.') }}
                </p>

                <p class="text-sm text-red-100 mt-3">
                    Registrado em {{ $pedido->created_at->format('d/m/Y às H:i') }}
                </p>
            </div>

            <div>
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold {{ $statusCores[$pedido->status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ $statusNomes[$pedido->status] ?? 'Desconhecido' }}
                </span>
            </div>

        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Coluna principal --}}
        <div class="xl:col-span-2 space-y-6">

            {{-- Produtos --}}
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

                <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                    <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-xl">
                        🛍️
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Produtos do pedido
                        </h3>

                        <p class="text-sm text-gray-500">
                            Itens e valores registrados neste pedido.
                        </p>
                    </div>
                </div>

                @if ($pedido->items->isEmpty())

                    <div class="text-center py-12 px-6">
                        <div class="text-4xl mb-3">🧾</div>

                        <p class="font-semibold text-gray-800">
                            Nenhum produto encontrado
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            Este pedido ainda não possui produtos.
                        </p>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="w-full text-left min-w-[550px]">

                            <thead class="bg-[#FAF7F4]">
                                <tr class="text-xs uppercase tracking-wider text-gray-500">
                                    <th class="py-4 px-6 font-semibold">Produto</th>
                                    <th class="py-4 px-4 font-semibold">Preço</th>
                                    <th class="py-4 px-4 font-semibold">Quantidade</th>
                                    <th class="py-4 px-6 font-semibold text-right">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @foreach ($pedido->items as $item)

                                    <tr class="hover:bg-[#FFFCFA] transition">

                                        <td class="py-4 px-6">
                                            <span class="font-semibold text-gray-800">
                                                {{ $item->product_name }}
                                            </span>
                                        </td>

                                        <td class="py-4 px-4 text-sm text-gray-600 whitespace-nowrap">
                                            R$ {{ number_format($item->unit_price, 2, ',', '.') }}
                                        </td>

                                        <td class="py-4 px-4">
                                            <span class="inline-flex items-center justify-center min-w-9 px-3 py-1 bg-gray-100 rounded-lg text-sm font-semibold text-gray-700">
                                                {{ $item->quantity }}
                                            </span>
                                        </td>

                                        <td class="py-4 px-6 text-right font-semibold text-gray-800 whitespace-nowrap">
                                            R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                @endif

                {{-- Totais --}}
                <div class="bg-[#FFFCFA] border-t border-gray-100 p-6">

                    <div class="max-w-sm ml-auto space-y-3">

                        <div class="flex justify-between text-gray-500">
                            <span>Subtotal</span>

                            <span class="font-medium text-gray-800">
                                R$ {{ number_format($pedido->subtotal, 2, ',', '.') }}
                            </span>
                        </div>

                        <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                            <span class="font-bold text-gray-900">
                                Total do pedido
                            </span>

                            <span class="text-xl font-bold text-[#600707]">
                                R$ {{ number_format($pedido->total, 2, ',', '.') }}
                            </span>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Observações --}}
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

                <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                    <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-xl">
                        📝
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Observações
                        </h3>

                        <p class="text-sm text-gray-500">
                            Informações adicionais sobre o pedido.
                        </p>
                    </div>
                </div>

                <div class="p-6">
                    <p class="text-gray-600 leading-relaxed whitespace-pre-line">
                        {{ $pedido->notes ?: 'Nenhuma observação foi informada para este pedido.' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- Coluna lateral --}}
        <div class="space-y-6">

            {{-- Gerenciar status --}}
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

                <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                    <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-xl">
                        ⚙️
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Gerenciar pedido
                        </h3>

                        <p class="text-sm text-gray-500">
                            Atualize o andamento.
                        </p>
                    </div>
                </div>

                <div class="p-6">

                    <form method="POST"
                          action="{{ route('admin.pedidos.update-status', $pedido->id) }}">

                        @csrf
                        @method('PATCH')

                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                            Status do pedido
                        </label>

                        <select name="status"
                                id="status"
                                required
                                class="w-full border border-gray-200 bg-gray-50 rounded-xl px-4 py-3 text-gray-700 focus:bg-white focus:border-[#800909] focus:ring-2 focus:ring-red-100 outline-none transition">

                            @foreach ($statusNomes as $valor => $nome)

                                <option value="{{ $valor }}"
                                    {{ old('status', $pedido->status) === $valor ? 'selected' : '' }}>
                                    {{ $nome }}
                                </option>

                            @endforeach

                        </select>

                        <button type="submit"
                                class="w-full mt-4 bg-[#600707] hover:bg-[#800909] text-white font-bold py-3 rounded-xl shadow-sm transition">
                            Atualizar status
                        </button>

                    </form>

                </div>
            </div>

            {{-- Informações gerais --}}
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

                <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                    <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-xl">
                        📋
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Informações do pedido
                    </h3>
                </div>

                <div class="p-6 space-y-5">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">
                            Status atual
                        </p>

                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold {{ $statusCores[$pedido->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $statusNomes[$pedido->status] ?? 'Desconhecido' }}
                        </span>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">
                            Forma de pagamento
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $formasPagamento[$pedido->payment_method] ?? 'Não informado' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">
                            Origem
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $pedido->source === 'digital' ? 'Cardápio digital' : 'Cadastro manual' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">
                            Data do pedido
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $pedido->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Cliente --}}
            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">

                <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                    <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center text-xl">
                        👤
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Cliente
                        </h3>

                        <p class="text-sm text-gray-500">
                            Dados do responsável pelo pedido.
                        </p>
                    </div>
                </div>

                <div class="p-6">

                    @if ($pedido->customer)

                        <div class="space-y-4">

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">
                                    Nome
                                </p>

                                <p class="font-semibold text-gray-800">
                                    {{ $pedido->customer->name }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">
                                    E-mail
                                </p>

                                <p class="font-medium text-gray-700 break-all">
                                    {{ $pedido->customer->email ?: 'Não informado' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">
                                    Telefone
                                </p>

                                <p class="font-medium text-gray-700">
                                    {{ $pedido->customer->phone ?: 'Não informado' }}
                                </p>
                            </div>

                        </div>

                    @else

                        <div class="text-center py-5">
                            <div class="text-3xl mb-2">👤</div>

                            <p class="text-sm text-gray-500">
                                Cliente não informado.
                            </p>
                        </div>

                    @endif

                </div>
            </div>

        </div>

    </div>

@endsection
