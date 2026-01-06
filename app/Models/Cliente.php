<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/**
 * Class Cliente
 *
 * @property $id
 * @property $nombre
 * @property $correo_contacto
 * @property $telefono
 * @property $plan
 * @property $estado
 * @property $fecha_inicio
 * @property $fecha_fin
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Cliente extends Model
{
    protected $perPage = 20;

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'correo_contacto',
        'telefono',
        'plan',
        'estado',
        'fecha_inicio',
        'fecha_fin'
    ];

    /**
     * Boot method para inicializar eventos o scopes globales.
     */
    protected static function booted()
    {
        // Si quieres filtrar clientes por usuario logueado:
        // static::addGlobalScope('usuario', function ($query) {
        //     if (Auth::check() && Auth::user()->rol !== 'super_admin') {
        //         $query->where('user_id', Auth::id());
        //     }
        // });
    }

    /**
     * Ejemplo de relación si el cliente tuviera órdenes.
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */

}
