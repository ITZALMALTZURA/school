<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Materia extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'descripcion'];

    static function materias($busq = NULL)
    {

        if (isset($busq)) {
            $materias = DB::table('materias')
                ->where(function ($query) use ($busq) {
                    $query
                        ->where('nombre', 'LIKE', '%' . $busq . '%');
                })->orderBy('nombre', 'asc')
                ->paginate(50);
        } else {
            $materias = DB::table('materias')
                ->orderBy('nombre', 'asc')
                ->paginate(50);
        }
        return $materias;
    }

    static function materia($materia)
    {
        $count = DB::table('materias')
            ->where('.id', '=', $materia)->count();
        if ($count > 0) {
            $materia = DB::table('materias')
                ->where('id', '=', $materia)
                ->first();
        } else {
            $materia = NULL;
        }

        return $materia;
    }

    static function nueva_materia()
    {
        try {
            $now = Carbon::now();
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];

            if (empty($nombre) || empty($descripcion)) {
                return [
                    'type' => 'warning',
                    'message' => 'Todos los campos son obligatorios.'
                ];
            }

            $existe = DB::table('materias')->where('nombre', $nombre)->exists();

            if ($existe) {
                return [
                    'type' => 'error',
                    'message' => 'La materia ya está registrada.'
                ];
            }

            $created = DB::table('materias')->insert(
                [
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                    'created_at' => $now
                ]
            );
            if ($created) {
                return [
                    'type' => 'success',
                    'message' => 'Materia registrada con éxito.'
                ];
            } else {
                return [
                    'type' => 'info',
                    'message' => 'No se logró registrar la materia.'
                ];
            }
        } catch (\Exception $e) {
            // Log para depuración
            Log::error('Error al registrar la materia : ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar registrar la materia.'
            ];
        }
    }

    static function actualizar_materia()
    {
        try {
            $now = Carbon::now();
            $materia = $_POST['materia'];
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];

            if (empty($nombre) || empty($descripcion)) {
                return [
                    'type' => 'warning',
                    'message' => 'Todos los campos son obligatorios.'
                ];
            }

            $existe = DB::table('materias')->where('id', $materia)->first();

            if (!$existe) {
                return [
                    'type' => 'error',
                    'message' => 'La materia no existe.'
                ];
            }

            $updated = DB::table('materias')->where('id', '=', $materia)->update(
                [
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                    'updated_at' => $now
                ]
            );

            if ($updated) {
                return [
                    'type' => 'success',
                    'message' => 'Materia actualizada con éxito.'
                ];
            } else {
                return [
                    'type' => 'info',
                    'message' => 'No se detectaron cambios en los datos de la materia.'
                ];
            }
        } catch (\Exception $e) {
            // Log para depuración
            Log::error('Error al actualizar la materia con ID ' . ($materia ?? 'desconocido') . ': ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar actualizar la materia.'
            ];
        }
    }

    static function eliminar_materia($id)
    {
        try {
            // Verificar si existe el materia
            $id = (int)$id;
            $materia = DB::table('materias')->where('id', $id)->first();

            if (!$materia) {
                return [
                    'type' => 'error',
                    'message' => 'El materia no existe o ya fue eliminado.'
                ];
            }

            // Intentar eliminarlo
            $deleted = DB::table('materias')->where('id', $id)->delete();

            if ($deleted) {
                return [
                    'type' => 'success',
                    'message' => 'Materia eliminada correctamente.'
                ];
            } else {
                return [
                    'type' => 'warning',
                    'message' => 'No se pudo eliminar el materia.'
                ];
            }
        } catch (\Exception $e) {
            // Registrar el error para diagnóstico
            Log::error('Error al eliminar materia con ID ' . $id . ': ' . $e->getMessage());

            return [
                'type' => 'error',
                'message' => 'Ocurrió un error al intentar eliminar el materia.'
            ];
        }
    }
}
