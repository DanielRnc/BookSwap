<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use App\Models\Libro;
use App\Models\Prestamo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Gestión de entidades y moderación de contenido desde el panel.
 */
class ModeracionController extends Controller
{
    public function libros(): View
    {
        return view('admin.libros', [
            'libros' => Libro::with('propietario')->latest()->paginate(25),
        ]);
    }

    public function prestamos(): View
    {
        return view('admin.prestamos', [
            'prestamos' => Prestamo::with(['libro', 'solicitante'])->latest()->paginate(25),
        ]);
    }

    public function comentarios(): View
    {
        return view('admin.comentarios', [
            'comentarios' => Comentario::with(['libro', 'autor'])->latest()->paginate(25),
        ]);
    }

    public function alternarComentario(Comentario $comentario): RedirectResponse
    {
        $comentario->update(['visible' => ! $comentario->visible]);

        return back()->with('ok', $comentario->visible ? 'Comentario visible.' : 'Comentario ocultado.');
    }

    public function borrarComentario(Comentario $comentario): RedirectResponse
    {
        $comentario->delete();

        return back()->with('ok', 'Comentario eliminado.');
    }
}
