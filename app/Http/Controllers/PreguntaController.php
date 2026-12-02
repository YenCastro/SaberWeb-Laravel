<?php

namespace App\Http\Controllers;

use App\Models\Pregunta;
use Illuminate\Http\Request;

class PreguntaController extends Controller
{
    // Mostrar todas las preguntas registradas
    public function index()
    {
        $preguntas = Pregunta::all();

        return view('preguntas.index', compact('preguntas'));
    }

    // Mostrar el formulario de registro
    public function create()
    {
        return view('preguntas.create');
    }

    // Guardar una nueva pregunta
    public function store(Request $request)
    {
        $datos = $request->validate([
            'enunciado' => 'required|string',
            'area' => 'required|string|max:100',
            'dificultad' => 'required|string|max:20',
        ]);

        Pregunta::create($datos);

        return redirect()->route('preguntas.index')
            ->with('success', 'Pregunta registrada correctamente.');
    }
}