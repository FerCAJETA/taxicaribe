<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Muestra la pantalla de Login
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    // Procesa el formulario cuando le dan "Entrar"
    public function login(Request $request)
    {
        // 1. Buscamos al usuario por su correo Y que sea administrador
        $user = DB::table('usuarios')
            ->where('email', $request->email)
            ->where('rol', 'admin') // <-- Seguridad extra
            ->first();

        // 2. Verificamos contraseña
        if ($user && Hash::check($request->password, $user->password_hash)) {
            
            session([
                'admin_id' => $user->id,
                'admin_nombre' => $user->nombre_completo,
                'admin_rol' => $user->rol
            ]);

            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Correo o contraseña incorrectos.');
    }

    // Para cerrar sesión
    public function logout()
    {
        session()->forget(['admin_id', 'admin_nombre', 'admin_rol']);
        return redirect('/admin/login');
    }
}