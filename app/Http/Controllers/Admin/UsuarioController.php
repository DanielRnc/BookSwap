<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Gestión de usuarios desde el panel de administración.
 */
class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $usuarios = User::withCount('libros')
            ->when($request->input('q'), fn ($q, $texto) => $q->where('name', 'like', "%{$texto}%")->orWhere('email', 'like', "%{$texto}%"))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.usuarios', compact('usuarios'));
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $request->validate(['role' => ['required', Rule::in([User::ROL_ADMIN, User::ROL_USUARIO])]]);

        if ($usuario->is($request->user())) {
            return back()->withErrors(['role' => 'No puedes cambiarte el rol a ti mismo.']);
        }

        // role no está en $fillable a propósito, se asigna a mano
        $usuario->role = $request->input('role');
        $usuario->save();

        return back()->with('ok', "Rol de {$usuario->name} actualizado.");
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        if ($usuario->is($request->user())) {
            return back()->withErrors(['usuario' => 'No puedes borrar tu propia cuenta desde aquí.']);
        }

        $usuario->delete();

        return back()->with('ok', 'Usuario eliminado.');
    }
}
