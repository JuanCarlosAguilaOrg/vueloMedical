@extends('layouts.app')

@section('content')
   <div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">

                        <span id="card_title">
                            {{ __('Pacientes') }}
                        </span>

                         <div class="float-right">
                            <a href="{{ route('pacientes.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                    <form method="GET" action="{{ route('pacientes.index') }}" class="mb-3">
                                <div class="input-group">
                                    <input
                                            type="text"
                                            name="search"
                                            class="form-control"
                                            placeholder="Buscar paciente..."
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
                                <th >Fecha Nacimiento</th>
                                <th >Sexo</th>
                                <th >Telefono</th>
                                <th >Correo Electronico</th>
                                <th >Direccion</th>

                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pacientes as $paciente)
                                    <tr>
                                        <td>{{ ++$i }}</td>

                                    <td >{{ $paciente->nombre }}</td>
                                    <td >{{ $paciente->apellido }}</td>
                                    <td >{{ $paciente->fecha_nacimiento }}</td>
                                    <td >{{ $paciente->sexo }}</td>
                                    <td >{{ $paciente->telefono }}</td>
                                    <td >{{ $paciente->correo_electronico }}</td>
                                    <td >{{ $paciente->direccion }}</td>

                                        <td>
                                            <form action="{{ route('pacientes.destroy', $paciente->id) }}" method="POST">
                                                <a class="btn btn-sm btn-primary " href="{{ route('pacientes.show', $paciente->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                <a class="btn btn-sm btn-success" href="{{ route('pacientes.edit', $paciente->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
            {!! $pacientes->withQueryString()->links() !!}
        </div>
    </div>
</div>
@endsection
