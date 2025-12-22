<?php

namespace App\Http\Controllers\AdminDsh;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DshAnalisisController extends Controller
{
    public function index()
    {
        // Aquí cargaremos los eventos de muestreo que ya tienen resultados subidos
        // Por ahora retornamos la vista vacía para que el botón funcione
        return view('admin-dsh.analisis.index');
    }
}