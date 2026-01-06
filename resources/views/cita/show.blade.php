@extends('layouts.app')

@section('template_title')
    {{ $cita->name ?? __('Show') . " " . __('Cita') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Cita</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('citas.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha:</strong>
                                    {{ $cita->fecha }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Hora:</strong>
                                    {{ $cita->hora }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Paciente Id:</strong>
                                    {{ $cita->paciente_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Psicologo Id:</strong>
                                    {{ $cita->psicologo_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Motivo Consulta:</strong>
                                    {{ $cita->motivo_consulta }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Estado:</strong>
                                    {{ $cita->estado }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
