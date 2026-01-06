<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="paciente_id" class="form-label">{{ __('Paciente Id') }}</label>
            <select name="paciente_id" id="paciente_id" class="form-control @error('paciente_id') is-invalid @enderror">
                <option value="">-- Selecciona paciente --</option>
                @foreach($pacientes as $paciente)
                    <option value="{{ $paciente->id }}" {{ old('paciente_id', $historialClinico?->paciente_id) == $paciente->id ? 'selected' : '' }}>
                        {{ $paciente->nombre }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('paciente_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="cita_id" class="form-label">{{ __('Cita Id') }}</label>
            <select name="cita_id" id="cita_id" class="form-control @error('cita_id') is-invalid @enderror">
                <option value="">-- Selecciona cita --</option>
                @foreach($citas as $cita)
                    <option value="{{ $cita->id }}" {{ old('cita_id', $historialClinico?->cita_id) == $cita->id ? 'selected' : '' }}>
                        {{ $cita->fecha }} - {{ $cita->paciente?->nombre ?? 'Sin paciente' }} - {{ $cita->psicologo?->nombre ?? 'Sin psicólogo' }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('cita_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
         <!-- Fecha Registro -->
         <div class="form-group mb-2 mb20">
            <label for="fecha_registro" class="form-label">{{ __('Fecha Registro') }}</label>
            <input type="date" name="fecha_registro" class="form-control @error('fecha_registro') is-invalid @enderror"
            value="{{ old('fecha_registro', optional($historialClinico->fecha_registro)->format('Y-m-d')) }}"
            id="fecha_registro" placeholder="Fecha Registro">
            {!! $errors->first('fecha_registro', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="descripcion" class="form-label">{{ __('Descripcion') }}</label>
            <input type="text" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" value="{{ old('descripcion', $historialClinico?->descripcion) }}" id="descripcion" placeholder="Descripcion">
            {!! $errors->first('descripcion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="diagnostico" class="form-label">{{ __('Diagnostico') }}</label>
            <input type="text" name="diagnostico" class="form-control @error('diagnostico') is-invalid @enderror" value="{{ old('diagnostico', $historialClinico?->diagnostico) }}" id="diagnostico" placeholder="Diagnostico">
            {!! $errors->first('diagnostico', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="tratamiento" class="form-label">{{ __('Tratamiento') }}</label>
            <input type="text" name="tratamiento" class="form-control @error('tratamiento') is-invalid @enderror" value="{{ old('tratamiento', $historialClinico?->tratamiento) }}" id="tratamiento" placeholder="Tratamiento">
            {!! $errors->first('tratamiento', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="forma_llegada" class="form-label">{{ __('Forma Llegada') }}</label>
            <input type="text" name="forma_llegada" class="form-control @error('forma_llegada') is-invalid @enderror" value="{{ old('forma_llegada', $historialClinico?->forma_llegada) }}" id="forma_llegada" placeholder="Forma Llegada">
            {!! $errors->first('forma_llegada', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="temas_abordados" class="form-label">{{ __('Temas Abordados') }}</label>
            <input type="text" name="temas_abordados" class="form-control @error('temas_abordados') is-invalid @enderror" value="{{ old('temas_abordados', $historialClinico?->temas_abordados) }}" id="temas_abordados" placeholder="Temas Abordados">
            {!! $errors->first('temas_abordados', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="intervencion_terapeutica" class="form-label">{{ __('Intervencion Terapeutica') }}</label>
            <input type="text" name="intervencion_terapeutica" class="form-control @error('intervencion_terapeutica') is-invalid @enderror" value="{{ old('intervencion_terapeutica', $historialClinico?->intervencion_terapeutica) }}" id="intervencion_terapeutica" placeholder="Intervencion Terapeutica">
            {!! $errors->first('intervencion_terapeutica', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="tarea_asignada" class="form-label">{{ __('Tarea Asignada') }}</label>
            <input type="text" name="tarea_asignada" class="form-control @error('tarea_asignada') is-invalid @enderror" value="{{ old('tarea_asignada', $historialClinico?->tarea_asignada) }}" id="tarea_asignada" placeholder="Tarea Asignada">
            {!! $errors->first('tarea_asignada', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="observaciones_finales" class="form-label">{{ __('Observaciones Finales') }}</label>
            <input type="text" name="observaciones_finales" class="form-control @error('observaciones_finales') is-invalid @enderror" value="{{ old('observaciones_finales', $historialClinico?->observaciones_finales) }}" id="observaciones_finales" placeholder="Observaciones Finales">
            {!! $errors->first('observaciones_finales', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="estado_sesion" class="form-label">{{ __('Estado Sesion') }}</label>
            <select name="estado_sesion" id="estado_sesion" class="form-control @error('estado_sesion') is-invalid @enderror">
                <option value="">-- Selecciona estado --</option>
                <option value="En Proceso" {{ old('estado_sesion', $historialClinico?->estado_sesion) == 'En Proceso' ? 'selected' : '' }}>En Proceso</option>
                <option value="Finalizada" {{ old('estado_sesion', $historialClinico?->estado_sesion) == 'Finalizada' ? 'selected' : '' }}>Finalizada</option>
                <option value="Pendiente" {{ old('estado_sesion', $historialClinico?->estado_sesion) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
            </select>
            {!! $errors->first('estado_sesion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>
