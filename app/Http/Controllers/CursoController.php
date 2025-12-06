<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::all();
        return view('cursos', compact('cursos'));
    }

    public function crear()
    {
        $curso = new Curso();
        $curso->nombre = 'Desarrollo Web';
        $curso->descripcion = 'Aprende a diseñar experiencias digitales, trabaja en proyectos reales';
        $curso->save();
        return 'Curso creado';
    }

}
