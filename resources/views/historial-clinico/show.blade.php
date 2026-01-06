@extends('layouts.app')

@section('template_title')
    {{ $historialClinico->name ?? __('Show') . " " . __('Historial Clinico') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Historial Clinico</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('historial-clinicos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Paciente Id:</strong>
                                    {{ $historialClinico->paciente_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Cita Id:</strong>
                                    {{ $historialClinico->cita_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha Registro:</strong>
                                    {{ $historialClinico->fecha_registro }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Descripcion:</strong>
                                    {{ $historialClinico->descripcion }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Diagnostico:</strong>
                                    {{ $historialClinico->diagnostico }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Tratamiento:</strong>
                                    {{ $historialClinico->tratamiento }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Forma Llegada:</strong>
                                    {{ $historialClinico->forma_llegada }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Temas Abordados:</strong>
                                    {{ $historialClinico->temas_abordados }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Intervencion Terapeutica:</strong>
                                    {{ $historialClinico->intervencion_terapeutica }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Tarea Asignada:</strong>
                                    {{ $historialClinico->tarea_asignada }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Observaciones Finales:</strong>
                                    {{ $historialClinico->observaciones_finales }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Estado Sesion:</strong>
                                    {{ $historialClinico->estado_sesion }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
