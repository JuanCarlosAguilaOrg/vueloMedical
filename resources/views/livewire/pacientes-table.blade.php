<div>
    <div class="mb-3">
        <input
            type="text"
            class="form-control"
            placeholder="Buscar pacientes..."
            wire:model.debounce.500ms="search"
        />        
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Fecha Nacimiento</th>
                    <th>Sexo</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pacientes as $i => $paciente)
                    <tr>
                        <td>{{ $pacientes->firstItem() + $i }}</td>
                        <td>{{ $paciente->nombre }}</td>
                        <td>{{ $paciente->apellido }}</td>
                        <td>{{ $paciente->fecha_nacimiento }}</td>
                        <td>{{ $paciente->sexo }}</td>
                        <td>{{ $paciente->telefono }}</td>
                        <td>{{ $paciente->correo_electronico }}</td>
                        <td>{{ $paciente->direccion }}</td>
                        <td>
                            <form action="{{ route('pacientes.destroy', $paciente->id) }}" method="POST">
                                <a class="btn btn-sm btn-primary" href="{{ route('pacientes.show', $paciente->id) }}">Ver</a>
                                <a class="btn btn-sm btn-success" href="{{ route('pacientes.edit', $paciente->id) }}">Editar</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="event.preventDefault(); confirm('¿Seguro que deseas eliminar?') ? this.closest('form').submit() : false;">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>
        {{ $pacientes->links() }}
    </div>
</div>
