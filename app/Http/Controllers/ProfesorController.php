<?php

namespace App\Http\Controllers;

use App\Models\profesor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class profesorController extends Controller
{
    public function vista_profesores(Request $request)
    {
        $busq = $request->busq;
        if (isset($request->busq)) {
            $profesores = Profesor::profesores($busq);
        } else {
            $profesores = Profesor::profesores();
        }
        return view('profesores', compact('profesores'));
    }
    public function vista_profesor($profesor)
    {
        $profesor = Profesor::profesor($profesor);
        return view('profesor', compact('profesor'));
    }



    public function nuevo_profesor()
    {
        $response = Profesor::nuevo_profesor();
        return response()->json($response, 200);
    }


    public function vista_actualizar_profesor($numero)
    {

        $profesor = Profesor::profesor($numero);
        return response()->json($profesor, 200);
    }
    public function actualizar_profesor()
    {
        $profesor = Profesor::actualizar_profesor();
        return response()->json($profesor, 200);
    }
    public function eliminar_profesor($numero)
    {
        $response = Profesor::eliminar_profesor($numero);
        return response()->json($response, 200);
    }

    public function vista_materias_profesor($numero)
    {
        $profesor = Profesor::materias_profesor($numero);
        return response()->json($profesor, 200);
    }
    public function actualizar_profesor_materia()
    {
        $profesor = Profesor::actualizar_profesor_materia();
        return response()->json($profesor, 200);
    }
}
