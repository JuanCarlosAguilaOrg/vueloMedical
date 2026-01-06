<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="fecha" class="form-label">{{ __('Fecha') }}</label>
            <input type="date" name="fecha" class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha', $cita?->fecha) }}" id="fecha" placeholder="Fecha">
            {!! $errors->first('fecha', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="hora" class="form-label">{{ __('Hora') }}</label>
            <input type="time"
            name="hora"
            id="hora"
            class="form-control @error('hora') is-invalid @enderror"
            value="{{ old('hora', $cita?->hora ? \Carbon\Carbon::parse($cita->hora)->format('H:i') : '') }}"
            required>
            {!! $errors->first('hora', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="paciente_id" class="form-label">{{ __('Paciente Id') }}</label>
            <select name="paciente_id" id="paciente_id"
            class="form-control @error('paciente_id') is-invalid @enderror">
            <option value="">-- Selecciona un paciente --</option>
            @foreach ($pacientes as $paciente)
                <option value="{{ $paciente->id }}"
                    {{ old('paciente_id', $cita?->paciente_id) == $paciente->id ? 'selected' : '' }}>
                    {{ $paciente->nombre . ' ' . $paciente->apellido }}
                </option>
            @endforeach
            </select>
            {!! $errors->first('paciente_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="medico_id" class="form-label">{{ __('medico Id') }}</label>
            <select name="medico_id" id="medico_id"
            class="form-control @error('medico_id') is-invalid @enderror">
            <option value="">-- Selecciona un psicólogo --</option>
                @foreach ($medicos as $medico)
                    <option value="{{ $medico->id }}"
                        {{ old('medico_id', $cita?->medico_id) == $medico->id ? 'selected' : '' }}>
                        {{ $medico->nombre . ' ' . $medico->apellido }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('medico_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="motivo_consulta" class="form-label">{{ __('Motivo Consulta') }}</label>
            <input type="text" name="motivo_consulta" class="form-control @error('motivo_consulta') is-invalid @enderror" value="{{ old('motivo_consulta', $cita?->motivo_consulta) }}" id="motivo_consulta" placeholder="Motivo Consulta">
            {!! $errors->first('motivo_consulta', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="estado" class="form-label">{{ __('Estado') }}</label>
            <select name="estado" id="estado"
            class="form-control @error('estado') is-invalid @enderror">
        <option value="">-- Selecciona estado --</option>
        <option value="Programada" {{ old('estado', $cita?->estado) == 'Programada' ? 'selected' : '' }}>Programada</option>
        <option value="Completada" {{ old('estado', $cita?->estado) == 'Completada' ? 'selected' : '' }}>Completada</option>
        <option value="Cancelada" {{ old('estado', $cita?->estado) == 'Cancelada' ? 'selected' : '' }}>Cancelada</option>
        </select>
        {!! $errors->first('estado', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>
