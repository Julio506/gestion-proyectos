<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;

class ProyectoController extends Controller
{
    public function index()
    {
        $proyectos = Proyecto::with('usuario')->get();

        return view('proyectos.index', compact('proyectos'));
    }

    public function show($id)
    {
        $proyecto = Proyecto::with(['usuario', 'tareas.usuario'])->findOrFail($id);

        return view('proyectos.show', compact('proyecto'));
    }
}

