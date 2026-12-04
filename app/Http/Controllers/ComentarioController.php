<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function store(Request $request, Libro $libro): RedirectResponse
    {
        $datos = $request->validate([
            'texto' => ['required', 'string', 'min:3', 'max:1000'],
            'valoracion' => ['nullable', 'integer', 'between:1,5'],
        ]);

        $comentario = $libro->comentarios()->make($datos);
        $comentario->user_id = $request->user()->id;
        $comentario->save();

        return back()->with('ok', 'Comentario publicado.');
    }
}
