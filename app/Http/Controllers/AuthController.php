<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'correo' => ['required', 'email'],
            'contrasena' => ['required', 'string'],
        ]);

        $usuario = Usuario::where('correo', $credentials['correo'])->first();

        if (! $usuario || ! Hash::check($credentials['contrasena'], $usuario->contrasena)) {
            return back()
                ->withInput($request->only('correo', 'remember'))
                ->withErrors([
                    'correo' => 'El correo electrónico o la contraseña son incorrectos.',
                ]);
        }

        if (isset($usuario->estado) && (int) $usuario->estado !== 1) {
            return back()
                ->withInput($request->only('correo', 'remember'))
                ->withErrors([
                    'correo' => 'Tu cuenta se encuentra inactiva. Contacta a soporte técnico.',
                ]);
        }

        Auth::login($usuario, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($usuario);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByRole(Usuario $usuario)
    {
        return match (true) {
            $usuario->tieneRol('Administrador', 1) => redirect()->intended(route('admin.dashboard')),
            $usuario->tieneRol('Organizador', 2) => redirect()->intended(route('organizador.eventos.index')),
            default => redirect()->intended(route('estudiante.dashboard')),
        };
    }
}
