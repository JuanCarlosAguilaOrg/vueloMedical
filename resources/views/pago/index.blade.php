@extends('layouts.app')

@section('template_title')
    Pagos
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Pagos') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('pagos.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                           <form method="GET" action="{{ route('pagos.index') }}" class="mb-3">
                                <div class="input-group">
                                    <input
                                            type="text"
                                            name="search"
                                            class="form-control"
                                            placeholder="Buscar pagos..."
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
									<th >Cita Id</th>
									<th >Monto</th>
									<th >Fecha Pago</th>
									<th >Metodo Pago</th>
									<th >Estado Pago</th>

                                    <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pagos as $pago)
                                        <tr>
                                            <td>{{ ++$i }}</td>

										<td >  @if($pago->cita)
                                            <div>
                                                <strong>Fecha:</strong> {{ $pago->cita->fecha ?? '—' }}<br>

                                                <strong>Paciente:</strong>
                                                {{ $pago->cita->paciente->nombre ?? '' }}
                                                {{ $pago->cita->paciente->apellido ?? '—' }}<br>

                                                <strong>Medico:</strong>
                                                {{ $pago->cita->medico->nombre ?? '' }}
                                                {{ $pago->cita->medico->apellido ?? '—' }}
                                            </div>
                                        @else
                                            <span class="text-muted">Sin cita</span>
                                        @endif</td>
										<td >{{ $pago->monto }}</td>
										<td >{{ $pago->fecha_pago }}</td>
										<td >{{ $pago->metodo_pago }}</td>
										<td >{{ $pago->estado_pago }}</td>

                                            <td>
                                                <form action="{{ route('pagos.destroy', $pago->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('pagos.show', $pago->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('pagos.edit', $pago->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $pagos->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
