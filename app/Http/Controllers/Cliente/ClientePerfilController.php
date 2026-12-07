<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ClientePerfilController extends Controller
{
    public function edit(Request $request)
    {
        $usuario = $request->user();
        $cliente = $usuario->customer;

        return view('cliente.perfil', compact('usuario', 'cliente'));
    }

    public function update(Request $request)
    {
        $usuario = $request->user();

        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($usuario->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($usuario, $dados) {
            $usuario->update([
                'name' => $dados['name'],
                'email' => $dados['email'],
            ]);

            $cliente = $usuario->customer;

            if (!$cliente) {
                $cliente = $usuario->customer()->make();
            }

            $cliente->name = $dados['name'];
            $cliente->phone = $dados['phone'] ?? null;
            $cliente->save();
        });

        return redirect()
            ->route('cliente.perfil')
            ->with('success', 'Seus dados foram atualizados com sucesso!');
    }
}
