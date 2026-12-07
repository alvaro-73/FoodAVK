<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório Geral - FoodAVK</title>

    <style>
        @page {
            margin: 35px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        h1 {
            font-size: 22px;
            margin: 0 0 5px;
            color: #1f2937;
        }

        h2 {
            font-size: 14px;
            color: #1f2937;
            border-bottom: 1px solid #ddd;
            padding-bottom: 6px;
            margin-top: 25px;
        }

        p {
            margin: 4px 0;
        }

        .cabecalho {
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .data {
            color: #666;
            font-size: 9px;
        }

        .indicadores {
            width: 100%;
            border-collapse: separate;
            border-spacing: 7px;
            margin: 0 -7px;
        }

        .indicador {
            width: 33.33%;
            background: #f3f4f6;
            padding: 12px;
            border-radius: 5px;
            vertical-align: top;
        }

        .indicador small {
            color: #666;
            font-size: 9px;
        }

        .indicador strong {
            display: block;
            font-size: 17px;
            margin-top: 6px;
            color: #111827;
        }

        table.dados {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.dados th,
        table.dados td {
            border: 1px solid #ddd;
            padding: 7px;
            text-align: left;
        }

        table.dados th {
            background: #f3f4f6;
            color: #374151;
            font-weight: bold;
        }

        .vazio {
            color: #777;
            text-align: center;
            padding: 12px;
        }

        .observacao {
            background: #f9fafb;
            border-left: 3px solid #6366f1;
            padding: 9px;
            margin-top: 10px;
            color: #555;
        }

        .rodape {
            margin-top: 25px;
            padding-top: 8px;
            border-top: 1px solid #ddd;
            color: #777;
            font-size: 8px;
            text-align: center;
        }

        .quebra {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

    <div class="cabecalho">
        <h1>FoodAVK</h1>
        <p><strong>Relatório Geral de Administração</strong></p>
        <p class="data">
            Gerado em:
            {{ $dataGeracao->format('d/m/Y H:i') }}
        </p>
    </div>

    <h2>Resumo financeiro</h2>

    <table class="indicadores">
        <tr>
            <td class="indicador">
                <small>Faturamento total</small>
                <strong>
                    R$ {{ number_format($faturamento, 2, ',', '.') }}
                </strong>
            </td>

            <td class="indicador">
                <small>Pedidos concluídos</small>
                <strong>{{ $totalPedidos }}</strong>
            </td>

            <td class="indicador">
                <small>Ticket médio</small>
                <strong>
                    R$ {{ number_format($ticketMedio, 2, ',', '.') }}
                </strong>
            </td>
        </tr>
    </table>

    <div class="quebra">
        <h2>Pedidos por status</h2>

        <table class="dados">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Quantidade</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pedidosPorStatus as $pedido)
                    @php
                        $status = [
                            'pending' => 'Pendente',
                            'preparing' => 'Em preparação',
                            'ready' => 'Pronto',
                            'completed' => 'Concluído',
                            'cancelled' => 'Cancelado',
                        ];
                    @endphp

                    <tr>
                        <td>
                            {{ $status[$pedido->status] ?? ucfirst($pedido->status) }}
                        </td>
                        <td>{{ $pedido->total }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="vazio">
                            Nenhum pedido encontrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="quebra">
        <h2>Produtos mais vendidos</h2>

        <table class="dados">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Quantidade vendida</th>
                    <th>Total vendido</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produtosMaisVendidos as $produto)
                    <tr>
                        <td>{{ $produto->product_name }}</td>
                        <td>{{ $produto->quantidade_vendida }}</td>
                        <td>
                            R$ {{ number_format($produto->faturamento, 2, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="vazio">
                            Nenhum produto vendido no período.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="quebra">
        <h2>Ingredientes com estoque baixo</h2>

        <table class="dados">
            <thead>
                <tr>
                    <th>Ingrediente</th>
                    <th>Estoque atual</th>
                    <th>Estoque mínimo</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ingredientesEstoqueBaixo as $ingrediente)
                    <tr>
                        <td>{{ $ingrediente->name }}</td>
                        <td>
                            {{ $ingrediente->current_stock }}
                            {{ $ingrediente->unit }}
                        </td>
                        <td>
                            {{ $ingrediente->minimum_stock }}
                            {{ $ingrediente->unit }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="vazio">
                            Nenhum ingrediente com estoque baixo.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="quebra">
        <h2>Movimentações de estoque</h2>

        <table class="dados">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Quantidade de movimentações</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $tipos = [
                        'entry' => 'Entradas',
                        'exit' => 'Saídas',
                        'adjustment' => 'Ajustes',
                    ];
                @endphp

                @foreach ($tipos as $tipo => $descricao)
                    <tr>
                        <td>{{ $descricao }}</td>
                        <td>{{ $movimentacoesPorTipo[$tipo] ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="observacao">
            <strong>Observação:</strong>
            os ajustes representam a definição de um novo saldo de estoque,
            e não uma entrada ou saída comum.
        </div>
    </div>

    <div class="quebra">
        <h2>Últimas movimentações</h2>

        <table class="dados">
            <thead>
                <tr>
                    <th>Ingrediente</th>
                    <th>Tipo</th>
                    <th>Quantidade</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ultimasMovimentacoes as $movimentacao)
                    @php
                        $tiposMovimento = [
                            'entry' => 'Entrada',
                            'exit' => 'Saída',
                            'adjustment' => 'Ajuste',
                        ];
                    @endphp

                    <tr>
                        <td>
                            {{ $movimentacao->ingredient?->name ?? 'Ingrediente removido' }}
                        </td>
                        <td>
                            {{ $tiposMovimento[$movimentacao->type] ?? ucfirst($movimentacao->type) }}
                        </td>
                        <td>
                            {{ $movimentacao->quantity }}
                            {{ $movimentacao->ingredient?->unit ?? '' }}
                        </td>
                        <td>
                            {{ optional($movimentacao->created_at)->format('d/m/Y H:i') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="vazio">
                            Nenhuma movimentação encontrada.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="rodape">
        FoodAVK - Relatório gerado automaticamente pelo sistema.
    </div>

</body>
</html>
