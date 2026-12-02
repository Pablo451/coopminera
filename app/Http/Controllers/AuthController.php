<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Muestra el formulario de inicio de sesión
    public function showLogin()
    {
        return view('auth.login');
    }

    // Procesa el intento de entrada del administrador
    public function login(Request $request)
    {
        // BUENA PRÁCTICA: Validación rigurosa de las credenciales de entrada
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Intenta iniciar sesión (Laravel encripta automáticamente la clave para comparar)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // BUENA PRÁCTICA: Previene la fijación de sesión maliciosa

            return redirect()->route('admin.dashboard');
        }

        // Si falla, regresa con un mensaje de error genérico (Buena práctica: no dar pistas al atacante)
        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    // Cierra la sesión de forma segura
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken(); // Reestablece el token CSRF por seguridad

        return redirect('/');
    }
}
