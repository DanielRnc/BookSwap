<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\User;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function index(): View
    {
        return view('admin.panel', [
            'usuarios' => User::count(),
            'libros' => Libro::count(),
            'prestamosPendientes' => Prestamo::where('estado', 'pendiente')->count(),
            'comentariosOcultos' => Comentario::where('visible', false)->count(),
        ]);
    }
}
