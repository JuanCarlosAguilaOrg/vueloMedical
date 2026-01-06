<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/**
 * Class Medico
 *
 * @property $id
 * @property $nombre
 * @property $apellido
 * @property $cedula_profesional
 * @property $especialidad
 * @property $telefono
 * @property $correo_electronico
 * @property $created_at
 * @property $updated_at
 *
 * @property Cita[] $citas
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Medico extends Model
{

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['nombre', 'apellido', 'cedula_profesional', 'especialidad', 'telefono', 'correo_electronico'];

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
        return $this->hasMany(\App\Models\Cita::class, 'id', 'psicologo_id');
    }

}
