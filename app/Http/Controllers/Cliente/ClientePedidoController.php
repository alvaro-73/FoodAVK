<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientePedidoController extends Controller
{
    public function index(Request $request)
    {
        $cliente = $request->user()->customer;

        $pedidos = $cliente
            ? $cliente->orders()
                ->with('items')
                ->latest()
                ->paginate(10)
            : collect();

        return view('cliente.pedidos', compact('pedidos'));
    }

    public function show(Request $request, $pedido)
    {
        $cliente = $request->user()->customer;

        if (!$cliente) {
            abort(404);
        }

        $pedido = $cliente->orders()
            ->with('items')
            ->findOrFail($pedido);

        return view('cliente.pedido-show', compact('pedido'));
    }
}
