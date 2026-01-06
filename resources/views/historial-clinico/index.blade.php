@extends('layouts.app')

@section('template_title')
    Historial Clinicos
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Historial Clinicos') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('historial-clinicos.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  {{ __('Crear Nuevo') }}
                                </a>
                              </div>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body bg-white">
                        <form method="GET" action="{{ route('historial-clinicos.index') }}" class="mb-3">
                            <div class="input-group">
                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Buscar por paciente o cita"
                                    value="{{ request('search') }}"
                                >
                                 <button class="btn btn-primary" type="submit">
                                    Buscar
                                </button>
                            </div>     
                            </form> 
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                        <th>No</th>

									<th >Paciente</th>
									<th >Cita</th>
									<th >Fecha Registro</th>
									<th >Descripcion</th>
									<th >Diagnostico</th>
									<th >Tratamiento</th>
									<th >Forma Llegada</th>
									<th >Temas Abordados</th>
									<th >Intervencion Terapeutica</th>
									<th >Tarea Asignada</th>
									<th >Observaciones Finales</th>
									<th >Estado Sesion</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($historialClinicos as $historialClinico)
                                        <tr>
                                            <td>{{ ++$i }}</td>

                                        <td>{{ $historialClinico->paciente?->nombre ?? 'Sin paciente' }}</td>
                                        <td>
                                            {{ $historialClinico->cita?->fecha ?? 'Sin fecha' }} -
                                            {{ $historialClinico->cita?->psicologo?->nombre ?? 'Sin psicólogo' }}
                                        </td>
										<td >{{ $historialClinico->fecha_registro }}</td>
										<td >{{ $historialClinico->descripcion }}</td>
										<td >{{ $historialClinico->diagnostico }}</td>
										<td >{{ $historialClinico->tratamiento }}</td>
										<td >{{ $historialClinico->forma_llegada }}</td>
										<td >{{ $historialClinico->temas_abordados }}</td>
										<td >{{ $historialClinico->intervencion_terapeutica }}</td>
										<td >{{ $historialClinico->tarea_asignada }}</td>
										<td >{{ $historialClinico->observaciones_finales }}</td>
										<td >{{ $historialClinico->estado_sesion }}</td>

                                            <td>
                                                <form action="{{ route('historial-clinicos.destroy', $historialClinico->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('historial-clinicos.show', $historialClinico->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('historial-clinicos.edit', $historialClinico->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;"><i class="fa fa-fw fa-trash"></i> {{ __('Delete') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $historialClinicos->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
