<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
/**
 * Class Pago
 *
 * @property $id
 * @property $cita_id
 * @property $monto
 * @property $fecha_pago
 * @property $metodo_pago
 * @property $estado_pago
 * @property $created_at
 * @property $updated_at
 *
 * @property Cita $cita
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Pago extends Model
{

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['cita_id', 'monto', 'fecha_pago', 'metodo_pago', 'estado_pago'];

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
        return $this->belongsTo(Paciente::class);
    }
    public function cita()
    {
        return $this->belongsTo(\App\Models\Cita::class, 'cita_id', 'id');
    }
    public function psicologo()
        {
            return $this->belongsTo(Psicologo::class);
        }

}
