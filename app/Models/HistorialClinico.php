<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
/**
 * Class HistorialClinico
 *
 * @property $id
 * @property $paciente_id
 * @property $cita_id
 * @property $fecha_registro
 * @property $descripcion
 * @property $diagnostico
 * @property $tratamiento
 * @property $forma_llegada
 * @property $temas_abordados
 * @property $intervencion_terapeutica
 * @property $tarea_asignada
 * @property $observaciones_finales
 * @property $estado_sesion
 * @property $created_at
 * @property $updated_at
 *
 * @property Cita $cita
 * @property Paciente $paciente
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class HistorialClinico extends Model
{

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['paciente_id', 'cita_id', 'fecha_registro', 'descripcion', 'diagnostico', 'tratamiento', 'forma_llegada', 'temas_abordados', 'intervencion_terapeutica', 'tarea_asignada', 'observaciones_finales', 'estado_sesion'];

    protected $casts = [
        'fecha_registro' => 'date',
    ];


    protected static function booted()
    {
        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->rol !== 'super_admin') {
                $model->user_id = auth()->id();
            }
        });


        static::addGlobalScope('usuario', function ($query) {
            if (Auth::check() && Auth::user()->rol !== 'super_admin') {
                $query->where('user_id', Auth::id());
            }
        });
    }
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cita()
    {
        return $this->belongsTo(\App\Models\Cita::class, 'cita_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function paciente()
    {
        return $this->belongsTo(\App\Models\Paciente::class, 'paciente_id', 'id');
    }

}
