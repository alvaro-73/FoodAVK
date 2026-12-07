<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório FoodAVK</title>

    <style>
        @page {
            margin: 35px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #3730a3;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #3730a3;
            font-size: 24px;
            margin: 0 0 5px;
        }

        .header p {
            margin: 3px 0;
            color: #666;
        }

        h2 {
            font-size: 13px;
            color: #3730a3;
            border-bottom: 1px solid #ddd;
            padding-bottom: 6px;
            margin-top: 22px;
        }

        .cards {
            width: 100%;
            margin-bottom: 15px;
        }

        .card {
            width: 33.33%;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .card-label {
            color: #666;
            font-size: 9px;
        }

        .card-value {
            font-size: 16px;
            font-weight: bold;
            margin-top: 6px;
            color: #3730a3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th {
            background: #3730a3;
            color: white;
            padding: 8px 6px;
            text-align: left;
        }

        td {
            border-bottom: 1px solid #ddd;
            padding: 7px 6px;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 12px;
        }

        .footer {
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 8px;
            text-align: center;
            color: #777;
            font-size: 8px;
        }

        .notice {
            color: #666;
            font-size: 9px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>FoodAVK</h1>
        <p>Relatório administrativo de vendas e estoque</p>
        <p>
            Período:
            {{ $dataInicial->format('d/m/Y') }}
            até
            {{ $dataFinal->format('d/m/Y') }}
        </p>
        <p>Gerado em {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table class="cards">
        <tr>
            <td class="card">
                <div class="card-label">Faturamento total</div>
                <div class="card-value">
                    R$ {{ number_format($faturamento, 2, ',', '.') }}
                </div>
            </td>

            <td class="card">
                <div class="card-label">Pedidos concluídos</div>
                <div class="card-value">
                    {{ $totalPedidos }}
                </div>
            </td>

            <td class="card">
                <div class="card-label">Ticket médio</div>
                <div class="card-value">
                    R$ {{ number_format($ticketMedio, 2, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <h2>Produtos mais vendidos</h2>

    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Quantidade vendida</th>
                <th>Faturamento</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produtosMaisVendidos as $produto)
                <tr>
                    <td>{{ $produto->product_name }}</td>
                    <td>{{ $produto->quantidade_vendida }}</td>
                    <td>
                        R$ {{ number_format($produto->faturamento, 2, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty">
                        Nenhum produto vendido no período.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Pedidos por situação</h2>

    <table>
        <thead>
            <tr>
                <th>Situação</th>
                <th>Quantidade</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pedidosPorStatus as $pedido)
                <tr>
                    <td>
                        @switch($pedido->status)
                            @case('pending') Pendente @break
                            @case('preparing') Em preparação @break
                            @case('ready') Pronto @break
                            @case('completed') Concluído @break
                            @case('cancelled') Cancelado @break
                            @default {{ $pedido->status }}
                        @endswitch
                    </td>
                    <td>{{ $pedido->quantidade }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="empty">
                        Nenhum pedido no período.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Movimentações de estoque</h2>

    <table>
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Quantidade de registros</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movimentacoesPorTipo as $movimentacao)
                <tr>
                    <td>
                        @switch($movimentacao->type)
                            @case('entry') Entrada @break
                            @case('exit') Saída @break
                            @case('adjustment') Ajuste de estoque @break
                            @default {{ $movimentacao->type }}
                        @endswitch
                    </td>
                    <td>{{ $movimentacao->quantidade }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="empty">
                        Nenhuma movimentação no período.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="notice">
        Os ajustes representam a substituição do saldo pelo valor informado,
        e não uma entrada ou saída comum.
    </p>

    <h2>Histórico de movimentações</h2>

    <table>
        <thead>
            <tr>
                <th>Ingrediente</th>
                <th>Tipo</th>
                <th>Quantidade registrada</th>
                <th>Descrição</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ultimasMovimentacoes as $movimentacao)
                <tr>
                    <td>
                        {{ $movimentacao->ingredient?->name ?? 'Ingrediente removido' }}
                    </td>
                    <td>
                        @switch($movimentacao->type)
                            @case('entry') Entrada @break
                            @case('exit') Saída @break
                            @case('adjustment') Ajuste @break
                            @default {{ $movimentacao->type }}
                        @endswitch
                    </td>
                    <td>
                        {{ number_format($movimentacao->quantity, 3, ',', '.') }}
                        {{ $movimentacao->ingredient?->unit ?? '' }}
                    </td>
                    <td>{{ $movimentacao->description ?: 'Sem descrição' }}</td>
                    <td>{{ $movimentacao->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        Nenhuma movimentação encontrada.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Ingredientes com estoque baixo</h2>

    <table>
        <thead>
            <tr>
                <th>Ingrediente</th>
                <th>Estoque atual</th>
                <th>Estoque mínimo</th>
                <th>Unidade</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ingredientesEstoqueBaixo as $ingrediente)
                <tr>
                    <td>{{ $ingrediente->name }}</td>
                    <td>
                        {{ number_format($ingrediente->current_stock, 3, ',', '.') }}
                    </td>
                    <td>
                        {{ number_format($ingrediente->minimum_stock, 3, ',', '.') }}
                    </td>
                    <td>{{ $ingrediente->unit }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty">
                        Nenhum ingrediente com estoque baixo.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        FoodAVK - Relatório gerado automaticamente pelo sistema.
    </div>

</body>
</html>
