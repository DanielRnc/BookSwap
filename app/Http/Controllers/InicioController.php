<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InicioController extends Controller
{
    /** Página de inicio pública */
    public function inicio(): View
    {
        return view('inicio', [
            'ultimos' => Libro::with('propietario')->latest()->take(6)->get(),
            'totalLibros' => Libro::count(),
            'totalUsuarios' => User::count(),
        ]);
    }

    /** Zona privada: perfil con mis libros y mis préstamos */
    public function perfil(Request $request): View
    {
        $usuario = $request->user();

        return view('perfil', [
            'usuario' => $usuario,
            'misLibros' => $usuario->libros()->latest()->get(),
            'pedidos' => $usuario->prestamosSolicitados()->with('libro')->latest()->get(),
            'recibidos' => Prestamo::with(['libro', 'solicitante'])
                ->whereHas('libro', fn ($q) => $q->where('user_id', $usuario->id))
                ->latest()->get(),
        ]);
    }
}
