<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ClientAuthController extends Controller
{
    // 1. Mostrar la pantalla de Login / Registro
    public function showLogin()
    {
        return view('client.auth.login');
    }
    
    // Mostrar la pantalla de Registro
    public function showRegister()
    {
        return view('client.auth.register');
    }

    // 2. Procesar el Inicio de Sesión
    public function login(Request $request)
    {
        // Buscamos al usuario asegurándonos de que sea 'cliente'
        $user = DB::table('usuarios')
            ->where('email', $request->email)
            ->where('rol', 'cliente')
            ->first();

        // Verificamos la contraseña
        if ($user && Hash::check($request->password, $user->password_hash)) {
            // Le damos su "gafete" de cliente
            session([
                'cliente_id' => $user->id,
                'cliente_nombre' => $user->nombre_completo,
            ]);
            return redirect('/mi-cuenta');
        }

        return back()->with('error_login', 'Correo o contraseña incorrectos.');
    }

    // 3. Procesar el Registro de un Nuevo Cliente
    public function register(Request $request)
    {
        // Verificamos si el correo ya existe
        $existe = DB::table('usuarios')->where('email', $request->email)->first();
        if ($existe) {
            return back()->with('error_registro', 'Este correo ya está registrado. Intenta iniciar sesión.');
        }

        // Creamos al nuevo cliente en tu tabla 'usuarios'
        $userId = DB::table('usuarios')->insertGetId([
            'nombre_completo' => $request->nombre,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
            'telefono' => $request->telefono,
            'rol' => 'cliente',
            'fecha_registro' => now()
        ]);

        // Le iniciamos sesión automáticamente
        session([
            'cliente_id' => $userId,
            'cliente_nombre' => $request->nombre,
        ]);

        return redirect('/mi-cuenta');
    }

    // 4. Cerrar sesión
    public function logout()
    {
        session()->forget(['cliente_id', 'cliente_nombre']);
        return redirect('/login');
    }
}