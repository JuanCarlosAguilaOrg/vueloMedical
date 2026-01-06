@extends('layouts.app')

@section('template_title')
    Citas
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Citas') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('citas.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                        <form method="GET" action="{{ route('citas.index') }}" class="mb-3">
                            <div class="input-group">
                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Buscar por nombre, apellido o cédula..."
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
									<th >Fecha</th>
									<th >Hora</th>
									<th >Paciente</th>
									<th >Medico</th>
									<th >Motivo Consulta</th>
									<th >Estado</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($citas as $cita)
                                        <tr>
                                            <td>{{ ++$i }}</td>

										<td >{{ $cita->fecha }}</td>
										<td >{{ $cita->hora }}</td>
                                        <td>{{ $cita->paciente?->nombre ?? 'Sin nombre' }}</td>
                                        <td>{{ $cita->medico?->nombre ?? 'Sin nombre' }}</td>
										<td >{{ $cita->motivo_consulta }}</td>
										<td >{{ $cita->estado }}</td>

                                            <td>
                                                <form action="{{ route('citas.destroy', $cita->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('citas.show', $cita->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('citas.edit', $cita->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                <div class="mt-3">
                    <strong>Total:</strong> {{ $citas->total() }} |
                    <strong>Por página:</strong> {{ $citas->perPage() }} |
                    <strong>Última página:</strong> {{ $citas->lastPage() }}
                </div>
                {!! $citas->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
