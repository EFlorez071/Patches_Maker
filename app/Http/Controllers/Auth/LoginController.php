<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // Muestra la vista de login que ya tienes
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // 1. Validación de datos
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Intento de autenticación
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3. Redirección exitosa
            return redirect()->intended('/dashboard');
        }

        // 4. Fallo de autenticación
        throw ValidationException::withMessages([
            'email' => __('auth.failed'), // Mensaje de error de autenticación
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout(); // Cierra la sesión
        $request->session()->invalidate(); // Invalida la sesión actual
        $request->session()->regenerateToken(); // Regenera el token CSRF

        // Redirecciona al index o a la página de login
        return redirect('/');
    }
}