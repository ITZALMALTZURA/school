<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Alumno extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'apellido', 'email', 'fecha_nacimiento'];

    static function alumnos($busq = NULL)
    {

        if (isset($busq)) {
            $alumnos = DB::table('alumnos')
                ->where(function ($query) use ($busq) {
                    $query
                        ->where('nombre', 'LIKE', '%' . $busq . '%')
                        ->orwhere('apellido', 'LIKE', '%' . $busq . '%')
                        ->orwhere('email', 'LIKE', '%' . $busq . '%');
                })->orderBy('nombre', 'asc')
                ->paginate(50);
        } else {
            $alumnos = DB::table('alumnos')
                ->orderBy('nombre', 'asc')
                ->paginate(50);
        }
        return $alumnos;
    }

    static function alumno($alumno)
    {
        $count = DB::table('alumnos')
            ->where('.id', '=', $alumno)->count();
        if ($count > 0) {
            $alumno = DB::table('alumnos')
                ->where('id', '=', $alumno)
                ->first();
        } else {
            $alumno = NULL;
        }

        return $alumno;
    }

    static function nuevo_alumno()
    {
        try {
            $now = Carbon::now();
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $email = $_POST['email'];
            $fecha_nacimiento = $_POST['fecha_nacimiento'];

            if (empty($nombre) || empty($apellido) || empty($email) || empty($fecha_nacimiento)) {
                return [
                    'type' => 'warning',
                    'message' => 'Todos los campos son obligatorios.'
                ];
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return [
                    'type' => 'warning',
                    'message' => 'El correo electrónico no es válido.'
                ];
            }

            // Verificar si ya existe un alumno con ese correo
            $existe = DB::table('alumnos')->where('email', $email)->exists();

            if ($existe) {
                return [
                    'type' => 'error',
                    'message' => 'El correo ya está registrado.'
                ];
            }

            // Insertar nuevo alumno
            $created = DB::table('alumnos')->insert([
                'nombre' => $nombre,
                'apellido' => $apellido,
                'email' => $email,
                'fecha_nacimiento' => $fecha_nacimiento,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($created) {
                return [
                    'type' => 'success',
                    'message' => 'Alumno registrado con éxito.'
                ];
            } else {
                return [
                    'type' => 'info',
                    'message' => 'No se logró registrar al alumno.'
                ];
            }
        } catch (\Exception $e) {
            // Log para depuración
            Log::error('Error al registrar al alumno : ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar registrar el alumno.'
            ];
        }
    }

    static function actualizar_alumno()
    {
        try {

            $now = Carbon::now();
            $alumno = $_POST['alumno'];
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $email = $_POST['email'];
            $fecha_nacimiento = $_POST['fecha_nacimiento'];

            if (empty($alumno) || empty($nombre) || empty($apellido) || empty($email) || empty($fecha_nacimiento)) {
                return [
                    'type' => 'warning',
                    'message' => 'Todos los campos son obligatorios.'
                ];
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return [
                    'type' => 'warning',
                    'message' => 'El correo electrónico no es válido.'
                ];
            }

            $existe = DB::table('alumnos')->where('id', $alumno)->first();

            if (!$existe) {
                return [
                    'type' => 'error',
                    'message' => 'El alumno no existe.'
                ];
            }

            // Realizar la actualización
            $updated = DB::table('alumnos')
                ->where('id', $alumno)
                ->update([
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'email' => $email,
                    'fecha_nacimiento' => $fecha_nacimiento,
                    'updated_at' => $now,
                ]);

            // Verificar si realmente se actualizó algo
            if ($updated) {
                return [
                    'type' => 'success',
                    'message' => 'Alumno actualizado con éxito.'
                ];
            } else {
                return [
                    'type' => 'info',
                    'message' => 'No se detectaron cambios en los datos del alumno.'
                ];
            }
        } catch (\Exception $e) {
            // Log para depuración
            Log::error('Error al actualizar alumno con ID ' . ($alumno ?? 'desconocido') . ': ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar actualizar el alumno.'
            ];
        }
    }


    static function eliminar_alumno($id)
    {
        try {
            // Verificar si existe el alumno
            $id = (int)$id;
            $alumno = DB::table('alumnos')->where('id', $id)->first();

            if (!$alumno) {
                return [
                    'type' => 'error',
                    'message' => 'El alumno no existe o ya fue eliminado.'
                ];
            }

            // Intentar eliminarlo
            $deleted = DB::table('alumnos')->where('id', $id)->delete();

            if ($deleted) {
                return [
                    'type' => 'success',
                    'message' => 'Alumno eliminado correctamente.'
                ];
            } else {
                return [
                    'type' => 'warning',
                    'message' => 'No se pudo eliminar el alumno.'
                ];
            }
        } catch (\Exception $e) {
            // Registrar el error para diagnóstico
            Log::error('Error al eliminar alumno con ID ' . $id . ': ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar eliminar el alumno.'
            ];
        }
    }


    static function materias_alumno($numero)
    {
        $alumno = DB::table('alumnos')->where('id', $numero)->first();

        $materias = DB::table('materias')->orderBy('nombre', 'asc')->paginate(50);
        $alumno_materia = DB::table('alumno_materia')->where('alumno_id', $numero)->get();

        $materias_ids = $alumno_materia->pluck('materia_id')->toArray();

        foreach ($materias as $materia) {
            $materia->checked = in_array($materia->id, $materias_ids);
        }

        return [
            'alumno' => $alumno,
            'materias' => $materias->isEmpty() ? null : $materias,
            'alumno_materia' => $alumno_materia->isEmpty() ? null : $alumno_materia
        ];
    }

    static function actualizar_alumno_materia()
    {

        try {

            $now = Carbon::now();
            $alumno = $_POST['alumno'];
            $materias = $_POST['materias'];


            if (!$alumno || !is_array($materias)) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Datos inválidos.'
                ]);
            }

            // Eliminar materias actuales del alumno
            DB::table('alumno_materia')->where('alumno_id', $alumno)->delete();

            // Insertar nuevas materias
            foreach ($materias as $materia_id) {
                $updated =  DB::table('alumno_materia')->insert([
                    'alumno_id' => $alumno,
                    'materia_id' => $materia_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                if ($updated) {
                    $response = [
                        'type' => 'success',
                        'message' => 'Alumno actualizado con éxito.'
                    ];
                } else {
                    $response = [
                        'type' => 'info',
                        'message' => 'No se detectaron cambios en los datos del alumno.'
                    ];
                    break;
                }
            }

            return $response;
        } catch (\Exception $e) {
            // Log para depuración
            Log::error('Error al actualizar alumno con ID ' . ($alumno ?? 'desconocido') . ': ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar actualizar el alumno.'
            ];
        }
    }
}
