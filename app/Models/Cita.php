<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
/**
 * Class Cita
 *
 * @property $id
 * @property $fecha
 * @property $hora
 * @property $paciente_id
 * @property $psicologo_id
 * @property $motivo_consulta
 * @property $estado
 * @property $created_at
 * @property $updated_at
 *
 * @property Paciente $paciente
 * @property Medico $psicologo
 * @property HistorialClinico[] $historialClinicos
 * @property Pago[] $pagos
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Cita extends Model
{

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['fecha', 'hora', 'paciente_id', 'medico_id', 'motivo_consulta', 'estado'];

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
    public function paciente()
    {
        return $this->belongsTo(\App\Models\Paciente::class, 'paciente_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function medico()
    {
        return $this->belongsTo(\App\Models\Medico::class, 'medico_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function historialClinicos()
    {
        return $this->hasMany(\App\Models\HistorialClinico::class, 'id', 'cita_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pagos()
    {
        return $this->hasMany(\App\Models\Pago::class, 'id', 'cita_id');
    }

}
