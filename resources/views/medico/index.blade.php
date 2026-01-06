@extends('layouts.app')

@section('template_title')
    Medicos
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Medicos') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('medicos.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                        <form method="GET" action="{{ route('medicos.index') }}" class="mb-3">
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
									<th >Nombre</th>
									<th >Apellido</th>
									<th >Cedula Profesional</th>
									<th >Especialidad</th>
									<th >Telefono</th>
									<th >Correo Electronico</th>
                                    <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($medicos as $medico)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $medico->nombre }}</td>
										<td >{{ $medico->apellido }}</td>
										<td >{{ $medico->cedula_profesional }}</td>
										<td >{{ $medico->especialidad }}</td>
										<td >{{ $medico->telefono }}</td>
										<td >{{ $medico->correo_electronico }}</td>

                                            <td>
                                                <form action="{{ route('medicos.destroy', $medico->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('medicos.show', $medico->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('medicos.edit', $medico->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                    <strong>Total:</strong> {{ $medicos->total() }} |
                    <strong>Por página:</strong> {{ $medicos->perPage() }} |
                    <strong>Última página:</strong> {{ $medicos->lastPage() }}
                </div>
                {!! $medicos->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
