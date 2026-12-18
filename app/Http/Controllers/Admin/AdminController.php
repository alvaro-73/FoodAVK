<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $administradores = User::where('role', 'admin')
            ->orderBy('name')
            ->get();

        $clientes = User::where('role', 'cliente')
            ->orderBy('name')
            ->get();

        return view('admin.administradores.index', compact(
            'administradores',
            'clientes'
        ));
    }

    public function promover(User $usuario): RedirectResponse
    {
        if ($usuario->role === 'admin') {
            return back()->with('error', 'Esta conta já é administradora.');
        }

        if ($usuario->role !== 'cliente') {
            return back()->with('error', 'Esta conta não pode ser promovida.');
        }

        $usuario->update(['role' => 'admin']);

        return back()->with(
            'success',
            $usuario->name . ' agora é administrador(a).'
        );
    }

    public function rebaixar(User $usuario): RedirectResponse
    {
        if ($usuario->id === auth()->id()) {
            return back()->with(
                'error',
                'Você não pode retirar seu próprio acesso administrativo.'
            );
        }

        if ($usuario->role !== 'admin') {
            return back()->with('error', 'Esta conta não é administradora.');
        }

        $resultado = DB::transaction(function () use ($usuario) {
            $administradores = User::where('role', 'admin')
                ->lockForUpdate()
                ->get();

            if ($administradores->count() <= 1) {
                return false;
            }

            $usuarioAtualizado = User::lockForUpdate()
                ->findOrFail($usuario->id);

            if ($usuarioAtualizado->role !== 'admin') {
                return false;
            }

            $usuarioAtualizado->update(['role' => 'cliente']);

            return true;
        });

        if (!$resultado) {
            return back()->with(
                'error',
                'Não é possível remover o último administrador.'
            );
        }

        return back()->with(
            'success',
            $usuario->name . ' agora possui uma conta de cliente.'
        );
    }
}
