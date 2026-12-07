<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Ingredient;
use App\Models\IngredientMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Painel geral de relatórios.
     */
    public function index()
    {
        $relatorio = $this->gerarDadosRelatorioGeral();

        return view('admin.relatorios.index', $relatorio);
    }

    /**
     * Exporta o relatório geral em PDF.
     */
    public function exportarGeralPdf()
    {
        $relatorio = $this->gerarDadosRelatorioGeral();

        $pdf = Pdf::loadView(
            'admin.relatorios.pdf-geral',
            array_merge($relatorio, [
                'dataGeracao' => now(),
            ])
        );

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download(
            'relatorio-geral-foodavk-' . now()->format('Y-m-d') . '.pdf'
        );
    }

    /**
     * Exporta o relatório geral em CSV.
     */
    public function exportarGeralCsv()
    {
        $dados = $this->gerarDadosRelatorioGeral();

        $nomeArquivo = 'relatorio-geral-foodavk-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($dados) {
            $arquivo = fopen('php://output', 'w');

            // Permite que o Excel reconheça os acentos.
            fwrite($arquivo, "\xEF\xBB\xBF");

            $linha = function (array $campos) use ($arquivo) {
                fputcsv($arquivo, $campos, ';', '"', '');
            };

            // CABEÇALHO
            $linha(['FOODAVK - RELATÓRIO GERAL']);
            $linha(['Data de geração', now()->format('d/m/Y H:i')]);
            $linha([]);

            // RESUMO FINANCEIRO
            $linha(['RESUMO FINANCEIRO']);
            $linha(['Indicador', 'Valor']);

            $linha([
                'Faturamento total',
                number_format($dados['faturamento'], 2, ',', '.'),
            ]);

            $linha([
                'Pedidos concluídos',
                $dados['totalPedidos'],
            ]);

            $linha([
                'Ticket médio',
                number_format($dados['ticketMedio'], 2, ',', '.'),
            ]);

            $linha([]);

            // PEDIDOS POR STATUS
            $linha(['PEDIDOS POR STATUS']);
            $linha(['Status', 'Quantidade']);

            $statusLabels = [
                'pending' => 'Pendente',
                'preparing' => 'Em preparação',
                'ready' => 'Pronto',
                'completed' => 'Concluído',
                'cancelled' => 'Cancelado',
            ];

            foreach ($dados['pedidosPorStatus'] as $pedido) {
                $linha([
                    $statusLabels[$pedido->status] ?? $pedido->status,
                    $pedido->quantidade,
                ]);
            }

            if ($dados['pedidosPorStatus']->isEmpty()) {
                $linha(['Nenhum pedido registrado', 0]);
            }

            $linha([]);

            // PRODUTOS MAIS VENDIDOS
            $linha(['PRODUTOS MAIS VENDIDOS']);
            $linha(['Produto', 'Quantidade vendida', 'Faturamento']);

            foreach ($dados['produtosMaisVendidos'] as $produto) {
                $linha([
                    $produto->product_name,
                    $produto->quantidade_vendida,
                    number_format($produto->faturamento, 2, ',', '.'),
                ]);
            }

            if ($dados['produtosMaisVendidos']->isEmpty()) {
                $linha(['Nenhum produto vendido', 0, '0,00']);
            }

            $linha([]);

            // INGREDIENTES COM ESTOQUE BAIXO
            $linha(['INGREDIENTES COM ESTOQUE BAIXO']);
            $linha([
                'Ingrediente',
                'Estoque atual',
                'Estoque mínimo',
                'Unidade',
            ]);

            foreach ($dados['ingredientesEstoqueBaixo'] as $ingrediente) {
                $linha([
                    $ingrediente->name,
                    $ingrediente->current_stock,
                    $ingrediente->minimum_stock,
                    $ingrediente->unit,
                ]);
            }

            if ($dados['ingredientesEstoqueBaixo']->isEmpty()) {
                $linha(['Nenhum ingrediente com estoque baixo', '', '', '']);
            }

            $linha([]);

            // RESUMO DAS MOVIMENTAÇÕES
            $linha(['RESUMO DAS MOVIMENTAÇÕES']);
            $linha(['Tipo', 'Quantidade']);

            $tipos = [
                'entry' => 'Entradas',
                'exit' => 'Saídas',
                'adjustment' => 'Ajustes',
            ];

            foreach ($tipos as $tipo => $descricao) {
                $movimentacao = $dados['movimentacoesPorTipo']
                    ->firstWhere('type', $tipo);

                $linha([
                    $descricao,
                    $movimentacao->quantidade ?? 0,
                ]);
            }

            $linha([
                'Observação',
                'Ajustes representam a definição de um novo saldo, não uma entrada ou saída comum.',
            ]);

            $linha([]);

            // ÚLTIMAS MOVIMENTAÇÕES
            $linha(['ÚLTIMAS MOVIMENTAÇÕES']);

            $linha([
                'Ingrediente',
                'Tipo',
                'Quantidade',
                'Unidade',
                'Descrição',
                'Data',
            ]);

            $tiposMovimento = [
                'entry' => 'Entrada',
                'exit' => 'Saída',
                'adjustment' => 'Ajuste',
            ];

            foreach ($dados['ultimasMovimentacoes'] as $movimentacao) {
                $linha([
                    $movimentacao->ingredient?->name ?? 'Ingrediente removido',
                    $tiposMovimento[$movimentacao->type] ?? $movimentacao->type,
                    $movimentacao->quantity,
                    $movimentacao->ingredient?->unit ?? '',
                    $movimentacao->description ?: 'Sem descrição',
                    optional($movimentacao->created_at)->format('d/m/Y H:i') ?? '',
                ]);
            }

            if ($dados['ultimasMovimentacoes']->isEmpty()) {
                $linha(['Nenhuma movimentação registrada', '', '', '', '', '']);
            }

            fclose($arquivo);
        }, $nomeArquivo, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Relatório detalhado de vendas por período.
     */
    public function show(Request $request)
    {
        $dados = $this->validarPeriodo($request);

        $dataInicial = isset($dados['data_inicial'])
            ? Carbon::parse($dados['data_inicial'])->startOfDay()
            : now()->startOfMonth();

        $dataFinal = isset($dados['data_final'])
            ? Carbon::parse($dados['data_final'])->endOfDay()
            : now()->endOfDay();

        $relatorio = $this->gerarDadosRelatorio(
            $dataInicial,
            $dataFinal
        );

        return view('admin.relatorios.show', array_merge(
            $relatorio,
            compact('dataInicial', 'dataFinal')
        ));
    }

    /**
     * Exporta o relatório detalhado em PDF.
     */
    public function exportPdf(Request $request)
    {
        $dados = $this->validarPeriodo($request);

        $dataInicial = isset($dados['data_inicial'])
            ? Carbon::parse($dados['data_inicial'])->startOfDay()
            : now()->startOfMonth();

        $dataFinal = isset($dados['data_final'])
            ? Carbon::parse($dados['data_final'])->endOfDay()
            : now()->endOfDay();

        $relatorio = $this->gerarDadosRelatorio(
            $dataInicial,
            $dataFinal
        );

        $pdf = Pdf::loadView('admin.relatorios.pdf', array_merge(
            $relatorio,
            compact('dataInicial', 'dataFinal')
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download(
            'relatorio-vendas-' .
            $dataInicial->format('Y-m-d') .
            '-a-' .
            $dataFinal->format('Y-m-d') .
            '.pdf'
        );
    }

    /**
     * Valida as datas recebidas.
     */
    private function validarPeriodo(Request $request): array
    {
        return $request->validate([
            'data_inicial' => [
                'nullable',
                'date',
            ],
            'data_final' => [
                'nullable',
                'date',
                'after_or_equal:data_inicial',
            ],
        ]);
    }

    /**
     * Dados utilizados no painel geral, PDF geral e CSV.
     */
    private function gerarDadosRelatorioGeral(): array
    {
        $vendasConcluidas = Order::where('status', 'completed');

        $faturamento = (clone $vendasConcluidas)->sum('total');

        $totalPedidos = (clone $vendasConcluidas)->count();

        $ticketMedio = $totalPedidos > 0
            ? $faturamento / $totalPedidos
            : 0;

        $pedidosPorStatus = Order::select('status')
            ->selectRaw('COUNT(*) as quantidade')
            ->groupBy('status')
            ->get();

        $produtosMaisVendidos = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->select('order_items.product_name')
            ->selectRaw('SUM(order_items.quantity) as quantidade_vendida')
            ->selectRaw('SUM(order_items.subtotal) as faturamento')
            ->groupBy('order_items.product_name')
            ->orderByDesc('quantidade_vendida')
            ->limit(10)
            ->get();

        $ingredientesEstoqueBaixo = Ingredient::whereColumn(
            'current_stock',
            '<=',
            'minimum_stock'
        )
            ->orderBy('current_stock')
            ->get();

        $movimentacoesPorTipo = IngredientMovement::select('type')
            ->selectRaw('COUNT(*) as quantidade')
            ->groupBy('type')
            ->get();

        $ultimasMovimentacoes = IngredientMovement::with('ingredient')
            ->latest()
            ->limit(10)
            ->get();

        return compact(
            'faturamento',
            'totalPedidos',
            'ticketMedio',
            'pedidosPorStatus',
            'produtosMaisVendidos',
            'ingredientesEstoqueBaixo',
            'movimentacoesPorTipo',
            'ultimasMovimentacoes'
        );
    }

    /**
     * Dados utilizados na tela e no PDF detalhado.
     */
    private function gerarDadosRelatorio($dataInicial, $dataFinal): array
    {
        $vendasConcluidas = Order::where('status', 'completed')
            ->whereBetween('created_at', [
                $dataInicial,
                $dataFinal,
            ]);

        $faturamento = (clone $vendasConcluidas)->sum('total');

        $totalPedidos = (clone $vendasConcluidas)->count();

        $ticketMedio = $totalPedidos > 0
            ? $faturamento / $totalPedidos
            : 0;

        $produtosMaisVendidos = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [
                $dataInicial,
                $dataFinal,
            ])
            ->select('order_items.product_name')
            ->selectRaw('SUM(order_items.quantity) as quantidade_vendida')
            ->selectRaw('SUM(order_items.subtotal) as faturamento')
            ->groupBy('order_items.product_name')
            ->orderByDesc('quantidade_vendida')
            ->limit(10)
            ->get();

        $pedidosPorStatus = Order::whereBetween('created_at', [
            $dataInicial,
            $dataFinal,
        ])
            ->select('status')
            ->selectRaw('COUNT(*) as quantidade')
            ->groupBy('status')
            ->get();

        $movimentacoesPorTipo = IngredientMovement::whereBetween(
            'created_at',
            [$dataInicial, $dataFinal]
        )
            ->select('type')
            ->selectRaw('COUNT(*) as quantidade')
            ->groupBy('type')
            ->get();

        $ultimasMovimentacoes = IngredientMovement::with('ingredient')
            ->whereBetween('created_at', [
                $dataInicial,
                $dataFinal,
            ])
            ->latest()
            ->limit(20)
            ->get();

        $ingredientesEstoqueBaixo = Ingredient::whereColumn(
            'current_stock',
            '<=',
            'minimum_stock'
        )
            ->orderBy('current_stock')
            ->get();

        return compact(
            'faturamento',
            'totalPedidos',
            'ticketMedio',
            'produtosMaisVendidos',
            'pedidosPorStatus',
            'movimentacoesPorTipo',
            'ultimasMovimentacoes',
            'ingredientesEstoqueBaixo'
        );
    }
}
