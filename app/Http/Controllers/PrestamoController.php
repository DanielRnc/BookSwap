<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD 2: Préstamos.
 * - Crear: un usuario solicita un libro de otro.
 * - Leer: listado en el perfil y detalle.
 * - Actualizar: el propietario acepta, rechaza o marca como devuelto; el solicitante cancela.
 * - Borrar: el solicitante borra una solicitud que siga pendiente.
 */
class PrestamoController extends Controller
{
    public function store(Request $request, Libro $libro): RedirectResponse
    {
        $usuario = $request->user();

        if ($libro->user_id === $usuario->id) {
            return back()->withErrors(['prestamo' => 'No puedes pedirte tu propio libro.']);
        }

        if (! $libro->estaDisponible()) {
            return back()->withErrors(['prestamo' => 'Este libro está prestado ahora mismo.']);
        }

        $yaPedido = $libro->prestamos()
            ->where('solicitante_id', $usuario->id)
            ->where('estado', 'pendiente')
            ->exists();

        if ($yaPedido) {
            return back()->withErrors(['prestamo' => 'Ya tienes una solicitud pendiente para este libro.']);
        }

        $datos = $request->validate([
            'fecha_inicio' => ['required', 'date', 'after_or_equal:today'],
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'],
            'mensaje' => ['nullable', 'string', 'max:500'],
        ]);

        $prestamo = new Prestamo($datos);
        $prestamo->libro_id = $libro->id;
        $prestamo->solicitante_id = $usuario->id;
        $prestamo->estado = 'pendiente';
        $prestamo->save();

        return redirect()->route('prestamos.show', $prestamo)->with('ok', 'Solicitud enviada al propietario.');
    }

    public function show(Request $request, Prestamo $prestamo): View
    {
        $prestamo->load(['libro.propietario', 'solicitante']);
        $this->comprobarImplicado($request, $prestamo);

        return view('prestamos.show', compact('prestamo'));
    }

    public function update(Request $request, Prestamo $prestamo): RedirectResponse
    {
        $prestamo->load('libro');
        $this->comprobarImplicado($request, $prestamo);

        $usuario = $request->user();
        $esPropietario = $prestamo->libro->user_id === $usuario->id || $usuario->esAdmin();
        $esSolicitante = $prestamo->solicitante_id === $usuario->id;

        $request->validate([
            'estado' => ['required', Rule::in(['aceptado', 'rechazado', 'devuelto', 'cancelado'])],
        ]);
        $nuevo = $request->input('estado');

        // Transiciones permitidas según quién eres
        $permitido = match ($nuevo) {
            'aceptado', 'rechazado' => $esPropietario && $prestamo->estado === 'pendiente',
            'devuelto' => $esPropietario && $prestamo->estado === 'aceptado',
            'cancelado' => $esSolicitante && $prestamo->estado === 'pendiente',
        };

        if (! $permitido) {
            return back()->withErrors(['estado' => 'No puedes hacer ese cambio en este préstamo.']);
        }

        if ($nuevo === 'aceptado' && ! $prestamo->libro->estaDisponible()) {
            return back()->withErrors(['estado' => 'El libro ya está prestado a otra persona.']);
        }

        $prestamo->update(['estado' => $nuevo]);

        // El estado del libro va de la mano del préstamo
        if ($nuevo === 'aceptado') {
            $prestamo->libro->update(['estado' => 'prestado']);
        } elseif ($nuevo === 'devuelto') {
            $prestamo->libro->update(['estado' => 'disponible']);
        }

        return back()->with('ok', 'Préstamo actualizado.');
    }

    public function destroy(Request $request, Prestamo $prestamo): RedirectResponse
    {
        $usuario = $request->user();

        abort_unless(
            $usuario->esAdmin() || ($prestamo->solicitante_id === $usuario->id && $prestamo->estado === 'pendiente'),
            403
        );

        $prestamo->delete();

        return redirect()->route('perfil')->with('ok', 'Solicitud eliminada.');
    }

    private function comprobarImplicado(Request $request, Prestamo $prestamo): void
    {
        $usuario = $request->user();

        abort_unless(
            $usuario->esAdmin()
                || $prestamo->solicitante_id === $usuario->id
                || $prestamo->libro->user_id === $usuario->id,
            403
        );
    }
}
