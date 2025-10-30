<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class AlumnoController extends Controller
{

    public function vista_alumnos(Request $request)
    {
        $busq = $request->busq;
        if (isset($request->busq)) {
            $alumnos = Alumno::alumnos($busq);
        } else {
            $alumnos = Alumno::alumnos();
        }
        return view('alumnos', compact('alumnos'));
    }


    public function nuevo_alumno()
    {
        $response = Alumno::nuevo_alumno();
        return response()->json($response, 200);
    }


    public function vista_actualizar_alumno($numero)
    {

        $alumno = Alumno::Alumno($numero);
        return response()->json($alumno, 200);
    }
    public function actualizar_alumno()
    {
        $alumno = Alumno::actualizar_alumno();
        // return Redirect::to($ruta);
        return response()->json($alumno, 200);
    }

    public function eliminar_alumno($numero)
    {
        $response = Alumno::eliminar_alumno($numero);
        return response()->json($response, 200);
    }

    public function vista_materias_alumno($numero)
    {
        $alumno = Alumno::materias_alumno($numero);
        return response()->json($alumno, 200);
    }
     public function actualizar_alumno_materia()
    {
        $alumno = Alumno::actualizar_alumno_materia();
        return response()->json($alumno, 200);
    }
}
