<?php

namespace App\Http\Controllers;

use App\Http\Requests\LibroRequest;
use App\Models\Libro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD 1: Libros.
 * Listado y detalle son públicos. Crear, editar y borrar requieren login
 * y solo puede hacerlo el propietario o un administrador.
 */
class LibroController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'genero' => ['nullable', 'string', 'max:50'],
        ]);

        $libros = Libro::with('propietario')
            ->buscar($request->input('q'), $request->input('genero'))
            ->orderBy('titulo')
            ->paginate(12)
            ->withQueryString();

        return view('libros.index', [
            'libros' => $libros,
            'generos' => Libro::GENEROS,
        ]);
    }

    public function show(Libro $libro): View
    {
        $libro->load(['propietario', 'comentarios' => fn ($q) => $q->where('visible', true)->with('autor')->latest()]);

        return view('libros.show', compact('libro'));
    }

    public function create(): View
    {
        return view('libros.form', ['libro' => new Libro, 'generos' => Libro::GENEROS]);
    }

    public function store(LibroRequest $request): RedirectResponse
    {
        $libro = $request->user()->libros()->create($request->validated());

        return redirect()->route('libros.show', $libro)->with('ok', 'Libro añadido.');
    }

    public function edit(Request $request, Libro $libro): View
    {
        $this->comprobarPropietario($request, $libro);

        return view('libros.form', ['libro' => $libro, 'generos' => Libro::GENEROS]);
    }

    public function update(LibroRequest $request, Libro $libro): RedirectResponse
    {
        $this->comprobarPropietario($request, $libro);

        $libro->update($request->validated());

        return redirect()->route('libros.show', $libro)->with('ok', 'Libro actualizado.');
    }

    public function destroy(Request $request, Libro $libro): RedirectResponse
    {
        $this->comprobarPropietario($request, $libro);

        $libro->delete();

        return redirect()->route('perfil')->with('ok', 'Libro eliminado.');
    }

    private function comprobarPropietario(Request $request, Libro $libro): void
    {
        $usuario = $request->user();

        abort_unless($usuario->esAdmin() || $libro->user_id === $usuario->id, 403);
    }
}
