<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
/**
 * Class Paciente
 *
 * @property $id
 * @property $nombre
 * @property $apellido
 * @property $fecha_nacimiento
 * @property $sexo
 * @property $telefono
 * @property $correo_electronico
 * @property $direccion
 * @property $created_at
 * @property $updated_at
 *
 * @property Cita[] $citas
 * @property HistorialClinico[] $historialClinicos
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Paciente extends Model
{

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['nombre', 'apellido', 'fecha_nacimiento', 'sexo', 'telefono', 'correo_electronico', 'direccion'];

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
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function citas()
    {
        return $this->hasMany(\App\Models\Cita::class, 'id', 'paciente_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function historialClinicos()
    {
        return $this->hasMany(\App\Models\HistorialClinico::class, 'id', 'paciente_id');
    }

}
