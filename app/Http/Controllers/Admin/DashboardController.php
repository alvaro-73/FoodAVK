<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hoje = now();

        // VENDAS
        $totalVendas = Order::where('status', 'completed')
            ->sum('total');

        $inicioSemanaAtual = $hoje->copy()->startOfWeek();
        $fimSemanaAtual = $hoje->copy()->endOfWeek();

        $inicioSemanaAnterior = $inicioSemanaAtual->copy()->subWeek();
        $fimSemanaAnterior = $inicioSemanaAtual->copy()->subSecond();

        $vendasSemanaAtual = Order::where('status', 'completed')
            ->whereBetween('created_at', [
                $inicioSemanaAtual,
                $fimSemanaAtual,
            ])
            ->sum('total');

        $vendasSemanaAnterior = Order::where('status', 'completed')
            ->whereBetween('created_at', [
                $inicioSemanaAnterior,
                $fimSemanaAnterior,
            ])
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

        // GRÁFICO SEMANAL
        $vendasDiarias = Order::where('status', 'completed')
            ->whereBetween('created_at', [
                $inicioSemanaAtual,
                $fimSemanaAtual,
            ])
            ->selectRaw('DAYOFWEEK(created_at) as dia')
            ->selectRaw('SUM(total) as faturamento')
            ->groupBy('dia')
            ->pluck('faturamento', 'dia');

        // MySQL: domingo = 1, segunda = 2, ..., sábado = 7
        $diasSemana = [
            2 => 'Seg',
            3 => 'Ter',
            4 => 'Qua',
            5 => 'Qui',
            6 => 'Sex',
            7 => 'Sáb',
            1 => 'Dom',
        ];

        $graficoSemanal = [];

        foreach ($diasSemana as $numero => $nome) {
            $graficoSemanal[] = [
                'label' => $nome,
                'valor' => (float) ($vendasDiarias[$numero] ?? 0),
            ];
        }

        // GRÁFICO MENSAL
        $inicioMes = $hoje->copy()->startOfMonth();
        $fimMes = $hoje->copy()->endOfMonth();

        $vendasMensais = Order::where('status', 'completed')
            ->whereBetween('created_at', [$inicioMes, $fimMes])
            ->selectRaw('WEEK(created_at, 1) as semana')
            ->selectRaw('SUM(total) as faturamento')
            ->groupBy('semana')
            ->pluck('faturamento', 'semana');

        $graficoMensal = [];

        for ($semana = 0; $semana < 5; $semana++) {
            $inicioPeriodo = $inicioMes->copy()->addDays($semana * 7);
            $fimPeriodo = $inicioPeriodo->copy()->addDays(6);

            if ($fimPeriodo->greaterThan($fimMes)) {
                $fimPeriodo = $fimMes->copy();
            }

            $valor = Order::where('status', 'completed')
                ->whereBetween('created_at', [
                    $inicioPeriodo->startOfDay(),
                    $fimPeriodo->endOfDay(),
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
