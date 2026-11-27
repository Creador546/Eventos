<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $roles = Rol::orderBy('nombre')->get();

        $query = Usuario::with('rol')->orderByDesc('id_usuario');

        if ($request->filled('buscar')) {
            $termino = trim($request->string('buscar'));
            $query->where(function ($q) use ($termino) {
                $q->where('nombre', 'like', "%{$termino}%")
                  ->orWhere('correo', 'like', "%{$termino}%");
            });
        }

        if ($request->filled('rol')) {
            $query->where('id_rol', $request->integer('rol'));
        }

        if ($request->has('estado') && $request->input('estado') !== '' && $request->input('estado') !== null) {
            $query->where('estado', (bool) $request->integer('estado'));
        }

        $usuarios = $query->paginate(10)->withQueryString();

        $totalUsuarios = Usuario::count();
        $conteosPorRol = Usuario::selectRaw('id_rol, COUNT(*) as total')
            ->groupBy('id_rol')
            ->pluck('total', 'id_rol');

        return view('admin.admin_usuarios', compact(
            'usuarios',
            'roles',
            'totalUsuarios',
            'conteosPorRol'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:120', 'unique:usuarios,correo'],
            'id_rol' => ['required', 'integer', 'exists:roles,id_rol'],
            'contrasena' => ['required', 'string', 'min:8', 'max:255'],
            'estado' => ['nullable', 'boolean'],
        ]);

        Usuario::create([
            'nombre' => $validated['nombre'],
            'correo' => $validated['correo'],
            'id_rol' => $validated['id_rol'],
            'contrasena' => Hash::make($validated['contrasena']),
            'estado' => $request->boolean('estado', true),
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function update(Request $request, Usuario $usuario): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => [
                'required',
                'email',
                'max:120',
                Rule::unique('usuarios', 'correo')->ignore($usuario->id_usuario, 'id_usuario'),
            ],
            'id_rol' => ['required', 'integer', 'exists:roles,id_rol'],
            'contrasena' => ['nullable', 'string', 'min:8', 'max:255'],
            'estado' => ['nullable', 'boolean'],
        ]);

        $datos = [
            'nombre' => $validated['nombre'],
            'correo' => $validated['correo'],
            'id_rol' => $validated['id_rol'],
            'estado' => $request->has('estado') ? $request->boolean('estado') : $usuario->estado,
        ];

        if (!empty($validated['contrasena'])) {
            $datos['contrasena'] = Hash::make($validated['contrasena']);
        }

        $usuario->update($datos);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function toggleEstado(Usuario $usuario): RedirectResponse
    {
        $usuario->update([
            'estado' => !$usuario->estado,
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Estado de la cuenta actualizado.');
    }

    public function destroy(Request $request, Usuario $usuario): RedirectResponse
    {
        if ($request->user() && (int) $request->user()->id_usuario === (int) $usuario->id_usuario) {
            return redirect()
                ->route('usuarios.index')
                ->with('error', 'No puedes eliminar tu propia cuenta activa.');
        }

        try {
            $usuario->delete();

            return redirect()
                ->route('usuarios.index')
                ->with('success', 'Usuario eliminado correctamente.');
        } catch (QueryException $e) {
            return redirect()
                ->route('usuarios.index')
                ->with(
                    'error',
                    'No se puede eliminar este usuario porque tiene inscripciones asociadas en el sistema. Puedes desactivar su cuenta para bloquear el acceso.'
                );
        }
    }
}