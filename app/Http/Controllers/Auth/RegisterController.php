<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    // Muestra la vista de registro que ya tienes
    public function showRegistrationForm()
    {
        return view('registro');
    }

    public function register(Request $request)
    {
        // 1. Validación de datos
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // 'confirmed' busca un campo 'password_confirmation'
        ]);

        // 2. Creación del usuario (El created_at se genera automáticamente)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Almacena el hash de la contraseña
        ]);

        // 3. Inicio de sesión automático después del registro
        Auth::login($user);

        // 4. Redirección al dashboard (vista principal)
        return redirect()->route('dashboard');
    }
}