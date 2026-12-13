<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function show(Request $request)
    {
        $numero = trim($request->query('pedido', ''));

        if (empty($numero)) {
            return view('cardapio.consultar');
        }

        $pedido = Order::with(['items', 'customer'])
            ->where('order_number', $numero)
            ->first();

        if (!$pedido) {
            return redirect()
                ->route('cardapio.consultar')
                ->withErrors([
                    'pedido' => 'Não encontramos esse pedido. Confira o número e tente novamente.'
                ]);
        }

        return view('cardapio.acompanhar', compact('pedido'));
    }
}
