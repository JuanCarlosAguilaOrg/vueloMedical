<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HistorialClinicoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
			'paciente_id' => 'required',
			'cita_id' => 'required',
			'fecha_registro' => 'required',
			'descripcion' => 'string',
			'diagnostico' => 'string',
			'tratamiento' => 'string',
			'forma_llegada' => 'string',
			'temas_abordados' => 'string',
			'intervencion_terapeutica' => 'string',
			'tarea_asignada' => 'string',
			'observaciones_finales' => 'string',
			'estado_sesion' => 'required',
        ];
    }
}
