<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function show(Request $request)
    {
        $numero = $request->query('pedido');

        if (!$numero) {
            return view('cardapio.consultar');
        }

        $pedido = Order::with(['items', 'customer'])
            ->where('order_number', $numero)
            ->first();

        if (!$pedido) {
            return back()->withErrors([
                'pedido' => 'Não encontramos esse pedido. Confira o número e tente novamente.',
            ]);
        }

        return view('cardapio.acompanhar', compact('pedido'));
    }
}
