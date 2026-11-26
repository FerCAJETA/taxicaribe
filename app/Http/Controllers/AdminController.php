<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // 1. El Cadenero: Si no es admin, lo pateamos al login
        if (!session()->has('admin_id')) {
            return redirect('/admin/login');
        }

        // 2. Buscamos todas las reservas ordenadas por las más recientes
        $reservas = DB::table('reservas')
            ->orderBy('fecha_creacion', 'desc')
            ->get();

        // 3. Mandamos los datos a la vista del Dashboard
        return view('admin.dashboard', compact('reservas'));
    }
}