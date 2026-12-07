@extends('layouts.admin')

@section('admin-content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Pedido #{{ $pedido->order_number }}
            </h2>
            <p class="text-gray-600 mt-1">
                Detalhes completos do pedido.
            </p>
        </div>

        <a href="{{ route('admin.pedidos.index') }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-center cursor-pointer">
            Voltar
        </a>
    </div>

    @php
        $statusNomes = [
            'pending' => 'Pendente',
            'preparing' => 'Em preparação',
            'ready' => 'Pronto',
            'completed' => 'Concluído',
            'cancelled' => 'Cancelado',
        ];

        $statusCores = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'preparing' => 'bg-blue-100 text-blue-800',
            'ready' => 'bg-green-100 text-green-800',
            'completed' => 'bg-gray-100 text-gray-800',
            'cancelled' => 'bg-red-100 text-red-800',
        ];

        $formasPagamento = [
            'dinheiro' => 'Dinheiro',
            'pix' => 'PIX',
            'cartao' => 'Cartão',
        ];
    @endphp

    @if (session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-6">

            {{-- Produtos do pedido --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Produtos do pedido
                </h3>

                @if ($pedido->items->isEmpty())
                    <p class="text-gray-500">
                        Este pedido ainda não possui produtos.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="border-b border-gray-200">
                                <tr>
                                    <th class="py-3 text-sm font-semibold text-gray-600">Produto</th>
                                    <th class="py-3 text-sm font-semibold text-gray-600">Preço</th>
                                    <th class="py-3 text-sm font-semibold text-gray-600">Quantidade</th>
                                    <th class="py-3 text-sm font-semibold text-gray-600">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                @foreach ($pedido->items as $item)
                                    <tr>
                                        <td class="py-4 text-gray-800 font-medium">
                                            {{ $item->product_name }}
                                        </td>

                                        <td class="py-4 text-gray-600">
                                            R$ {{ number_format($item->unit_price, 2, ',', '.') }}
                                        </td>

                                        <td class="py-4 text-gray-600">
                                            {{ $item->quantity }}
                                        </td>

                                        <td class="py-4 text-gray-800 font-medium">
                                            R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="border-t border-gray-200 mt-5 pt-5 space-y-2">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>R$ {{ number_format($pedido->subtotal, 2, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between text-lg font-bold text-gray-800">
                        <span>Total</span>
                        <span>R$ {{ number_format($pedido->total, 2, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Observações --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">
                    Observações
                </h3>

                <p class="text-gray-600">
                    {{ $pedido->notes ?: 'Nenhuma observação informada.' }}
                </p>
            </div>

        </div>

        <div class="space-y-6">

            {{-- Atualizar status --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Gerenciar pedido
                </h3>

                <form method="POST"
                      action="{{ route('admin.pedidos.update-status', $pedido->id) }}">
                    @csrf
                    @method('PATCH')

                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Status do pedido
                    </label>

                    <select name="status"
                            id="status"
                            required
                            class="w-full border border-gray-300 rounded-lg px-3 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        @foreach ($statusNomes as $valor => $nome)
                            <option value="{{ $valor }}"
                                {{ old('status', $pedido->status) === $valor ? 'selected' : '' }}>
                                {{ $nome }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit"
                            class="w-full mt-4 bg-orange-600 hover:bg-orange-700 text-white font-semibold py-3 rounded-lg cursor-pointer transition">
                        Atualizar status
                    </button>
                </form>
            </div>

            {{-- Informações gerais --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Informações do pedido
                </h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Status atual</p>
                        <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-semibold {{ $statusCores[$pedido->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $statusNomes[$pedido->status] ?? 'Desconhecido' }}
                        </span>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Forma de pagamento</p>
                        <p class="font-medium text-gray-800">
                            {{ $formasPagamento[$pedido->payment_method] ?? 'Não informado' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Origem</p>
                        <p class="font-medium text-gray-800">
                            {{ $pedido->source === 'digital' ? 'Cardápio digital' : 'Cadastro manual' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Data do pedido</p>
                        <p class="font-medium text-gray-800">
                            {{ $pedido->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Informações do cliente --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Cliente
                </h3>

                @if ($pedido->customer)
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Nome</p>
                            <p class="font-medium text-gray-800">
                                {{ $pedido->customer->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">E-mail</p>
                            <p class="font-medium text-gray-800">
                                {{ $pedido->customer->email ?: 'Não informado' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Telefone</p>
                            <p class="font-medium text-gray-800">
                                {{ $pedido->customer->phone ?: 'Não informado' }}
                            </p>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500">
                        Cliente não informado.
                    </p>
                @endif
            </div>

        </div>
    </div>
@endsection