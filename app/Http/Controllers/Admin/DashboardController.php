<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hoje = now();

        // VENDAS
        $totalVendas = Order::where('status', 'completed')->sum('total');

        $inicioSemanaAtual = $hoje->copy()->startOfWeek();
        $fimSemanaAtual = $hoje->copy()->endOfWeek();

        $inicioSemanaAnterior = $inicioSemanaAtual->copy()->subWeek();
        $fimSemanaAnterior = $inicioSemanaAtual->copy()->subSecond();

        $vendasSemanaAtual = Order::where('status', 'completed')
            ->whereBetween('created_at', [$inicioSemanaAtual, $fimSemanaAtual])
            ->sum('total');

        $vendasSemanaAnterior = Order::where('status', 'completed')
            ->whereBetween('created_at', [$inicioSemanaAnterior, $fimSemanaAnterior])
            ->sum('total');

        $variacaoVendas = $vendasSemanaAnterior > 0
            ? (($vendasSemanaAtual - $vendasSemanaAnterior) / $vendasSemanaAnterior) * 100
            : ($vendasSemanaAtual > 0 ? 100 : 0);

        // PEDIDOS
        $totalPedidos = Order::count();
        $pedidosPendentes = Order::where('status', 'pending')->count();

        $pedidosPorStatus = Order::select('status')
            ->selectRaw('COUNT(*) as quantidade')
            ->groupBy('status')
            ->pluck('quantidade', 'status');

        // PRODUTOS
        $totalProdutos = Product::count();
        $produtosAtivos = Product::where('active', true)->count();

        // CLIENTES
        $totalClientes = Customer::count();

        // GRÁFICO SEMANAL - COMPATÍVEL COM SQLITE
        $vendasDaSemana = Order::where('status', 'completed')
            ->whereBetween('created_at', [$inicioSemanaAtual, $fimSemanaAtual])
            ->get(['created_at', 'total']);

        $diasSemana = [
            1 => 'Seg',
            2 => 'Ter',
            3 => 'Qua',
            4 => 'Qui',
            5 => 'Sex',
            6 => 'Sáb',
            7 => 'Dom',
        ];

        $valoresDiarios = array_fill(1, 7, 0);

        foreach ($vendasDaSemana as $venda) {
            $dia = \Carbon\Carbon::parse($venda->created_at)->dayOfWeekIso;
            $valoresDiarios[$dia] += (float) $venda->total;
        }

        $graficoSemanal = [];

        foreach ($diasSemana as $numero => $nome) {
            $graficoSemanal[] = [
                'label' => $nome,
                'valor' => $valoresDiarios[$numero],
            ];
        }

        // GRÁFICO MENSAL
        $inicioMes = $hoje->copy()->startOfMonth();
        $fimMes = $hoje->copy()->endOfMonth();

        $graficoMensal = [];

        for ($semana = 0; $semana < 5; $semana++) {
            $inicioPeriodo = $inicioMes->copy()->addDays($semana * 7);
            $fimPeriodo = $inicioPeriodo->copy()->addDays(6);

            if ($fimPeriodo->greaterThan($fimMes)) {
                $fimPeriodo = $fimMes->copy();
            }

            $valor = Order::where('status', 'completed')
                ->whereBetween('created_at', [
                    $inicioPeriodo->copy()->startOfDay(),
                    $fimPeriodo->copy()->endOfDay(),
                ])
                ->sum('total');

            $graficoMensal[] = [
                'label' => 'Sem. ' . ($semana + 1),
                'valor' => (float) $valor,
            ];
        }

        // PRODUTOS MAIS VENDIDOS
        $maisVendidos = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')
            ->select('order_items.product_name')
            ->selectRaw('SUM(order_items.quantity) as quantidade_vendida')
            ->selectRaw('SUM(order_items.subtotal) as faturamento')
            ->groupBy('order_items.product_name')
            ->orderByDesc('quantidade_vendida')
            ->limit(4)
            ->get();

        // PEDIDOS RECENTES
        $pedidosRecentes = Order::with(['customer', 'items'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalVendas',
            'vendasSemanaAtual',
            'variacaoVendas',
            'totalPedidos',
            'pedidosPendentes',
            'pedidosPorStatus',
            'totalProdutos',
            'produtosAtivos',
            'totalClientes',
            'graficoSemanal',
            'graficoMensal',
            'maisVendidos',
            'pedidosRecentes'
        ));
    }
}
