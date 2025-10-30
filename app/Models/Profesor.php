<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Profesor extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'apellido', 'email'];

    static function profesores($busq = NULL)
    {

        if (isset($busq)) {
            $profesores = DB::table('profesores')
                ->where(function ($query) use ($busq) {
                    $query
                        ->where('nombre', 'LIKE', '%' . $busq . '%')
                        ->orwhere('apellido', 'LIKE', '%' . $busq . '%')
                        ->orwhere('email', 'LIKE', '%' . $busq . '%');
                })->orderBy('nombre', 'asc')
                ->paginate(50);
        } else {
            $profesores = DB::table('profesores')
                ->orderBy('nombre', 'asc')
                ->paginate(50);
        }
        return $profesores;
    }

    static function profesor($profesor)
    {
        $count = DB::table('profesores')
            ->where('.id', '=', $profesor)->count();
        if ($count > 0) {
            $profesor = DB::table('profesores')
                ->where('id', '=', $profesor)
                ->first();
        } else {
            $profesor = NULL;
        }

        return $profesor;
    }

    static function nuevo_profesor()
    {
        try {
            $now = Carbon::now();
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $email = $_POST['email'];

            if (empty($nombre) || empty($apellido) || empty($email)) {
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

            $existe = DB::table('profesores')->where('email', $email)->exists();

            if ($existe) {
                return [
                    'type' => 'error',
                    'message' => 'El correo ya está registrado.'
                ];
            }


            $created = DB::table('profesores')->insert(
                [
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'email' => $email,
                    'created_at' => $now
                ]
            );

            if ($created) {
                return [
                    'type' => 'success',
                    'message' => 'Profesor registrado con éxito.'
                ];
            } else {
                return [
                    'type' => 'info',
                    'message' => 'No se logró registrar al profesor.'
                ];
            }
        } catch (\Exception $e) {
            // Log para depuración
            Log::error('Error al registrar al profesor : ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar registrar el profesor.'
            ];
        }
    }

    static function actualizar_profesor()
    {
        try {
            $now = Carbon::now();
            $profesor = $_POST['profesor'];
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $email = $_POST['email'];

            if (empty($nombre) || empty($apellido) || empty($email)) {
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
            $existe = DB::table('profesores')->where('id', $profesor)->first();

            if (!$existe) {
                return [
                    'type' => 'error',
                    'message' => 'El profesor no existe.'
                ];
            }

            $updated = DB::table('profesores')->where('id', '=', $profesor)->update(
                [
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'email' => $email,
                    'updated_at' => $now
                ]
            );

            if ($updated) {
                return [
                    'type' => 'success',
                    'message' => 'Profesor actualizado con éxito.'
                ];
            } else {
                return [
                    'type' => 'info',
                    'message' => 'No se detectaron cambios en los datos del profesor.'
                ];
            }
        } catch (\Exception $e) {
            // Log para depuración
            Log::error('Error al actualizar profesor con ID ' . ($profesor ?? 'desconocido') . ': ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar actualizar el profesor.'
            ];
        }
    }

    static function eliminar_profesor($id)
    {
        try {
            // Verificar si existe el profesor
            $id = (int)$id;
            $profesor = DB::table('profesores')->where('id', $id)->first();

            if (!$profesor) {
                return [
                    'type' => 'error',
                    'message' => 'El profesor no existe o ya fue eliminado.'
                ];
            }

            // Intentar eliminarlo
            $deleted = DB::table('profesores')->where('id', $id)->delete();

            if ($deleted) {
                return [
                    'type' => 'success',
                    'message' => 'Profesor eliminado correctamente.'
                ];
            } else {
                return [
                    'type' => 'warning',
                    'message' => 'No se pudo eliminar el profesor.'
                ];
            }
        } catch (\Exception $e) {
            // Registrar el error para diagnóstico
            Log::error('Error al eliminar profesor con ID ' . $id . ': ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar eliminar el profesor.'
            ];
        }
    }

    static function materias_profesor($numero)
    {
        $profesor = DB::table('profesores')->where('id', $numero)->first();

        $materias = DB::table('materias')->orderBy('nombre', 'asc')->paginate(50);
        $profesor_materia = DB::table('profesor_materia')->where('profesor_id', $numero)->get();

        $materias_ids = $profesor_materia->pluck('materia_id')->toArray();

        foreach ($materias as $materia) {
            $materia->checked = in_array($materia->id, $materias_ids);
        }

        return [
            'profesor' => $profesor,
            'materias' => $materias->isEmpty() ? null : $materias,
            'profesor_materia' => $profesor_materia->isEmpty() ? null : $profesor_materia
        ];
    }

    static function actualizar_profesor_materia()
    {

        try {

            $now = Carbon::now();
            $profesor = $_POST['profesor'];
            $materias = $_POST['materias'];


            if (!$profesor || !is_array($materias)) {
                return response()->json([
                    'type' => 'error',
                    'message' => 'Datos inválidos.'
                ]);
            }

            // Eliminar materias actuales del profesor
            DB::table('profesor_materia')->where('profesor_id', $profesor)->delete();

            // Insertar nuevas materias
            foreach ($materias as $materia_id) {
                $updated =  DB::table('profesor_materia')->insert([
                    'profesor_id' => $profesor,
                    'materia_id' => $materia_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                if ($updated) {
                    $response = [
                        'type' => 'success',
                        'message' => 'Profesor actualizado con éxito.'
                    ];
                } else {
                    $response = [
                        'type' => 'info',
                        'message' => 'No se detectaron cambios en los datos del profesor.'
                    ];
                    break;
                }
            }

            return $response;
        } catch (\Exception $e) {
            // Log para depuración
            Log::error('Error al actualizar profesor con ID ' . ($profesor ?? 'desconocido') . ': ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar actualizar el profesor.'
            ];
        }
    }
}
