<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class MateriaController extends Controller
{
    public function vista_materias(Request $request)
    {
        $busq = $request->busq;
        if (isset($request->busq)) {
            $materias = Materia::materias($busq);
        } else {
            $materias = Materia::materias();
        }
        return view('materias', compact('materias'));
    }
    public function vista_materia($numero)
    {
        $materia = Materia::materia($numero);
        return view('materia', compact('materia'));
    }



    public function nueva_materia()
    {
        $response = Materia::nueva_materia();
        return response()->json($response, 200);
    }


    public function vista_actualizar_materia($numero)
    {

        $materia = Materia::materia($numero);
        return response()->json($materia, 200);
    }
    public function actualizar_materia()
    {
        $materia = Materia::actualizar_materia();
        return response()->json($materia, 200);
    }

    public function eliminar_materia($numero)
    {
        $response = Materia::eliminar_materia($numero);
        return response()->json($response, 200);
    }
}
