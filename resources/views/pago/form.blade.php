<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="cita_id" class="form-label">{{ __('Cita Id') }}</label>
            <select name="cita_id" id="cita_id" class="form-control @error('cita_id') is-invalid @enderror">
                <option value="">-- Selecciona una cita --</option>
                @foreach($citas as $cita)
                    <option value="{{ $cita->id }}" {{ old('cita_id', $pago?->cita_id) == $cita->id ? 'selected' : '' }}>
                        {{ $cita->fecha }} - {{ $cita->paciente?->nombre ?? 'Sin paciente' }} - {{ $cita->medico?->nombre ?? 'Sin medico' }}
                    </option>
                @endforeach 
            </select>
            {!! $errors->first('cita_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="monto" class="form-label">{{ __('Monto') }}</label>
            <input type="text" name="monto" class="form-control @error('monto') is-invalid @enderror" value="{{ old('monto', $pago?->monto) }}" id="monto" placeholder="Monto">
            {!! $errors->first('monto', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha_pago" class="form-label">{{ __('Fecha Pago') }}</label>
            <input type="date" name="fecha_pago"
            class="form-control @error('fecha_pago') is-invalid @enderror"
            value="{{ old('fecha_pago', $pago?->fecha_pago ? \Carbon\Carbon::parse($pago->fecha_pago)->format('Y-m-d') : '') }}"
            id="fecha_pago" placeholder="Fecha Pago">
            {!! $errors->first('fecha_pago', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="metodo_pago" class="form-label">{{ __('Metodo Pago') }}</label>
            <select name="metodo_pago" id="metodo_pago" class="form-control @error('metodo_pago') is-invalid @enderror">
                <option value="">-- Selecciona método de pago --</option>
                <option value="Efectivo" {{ old('metodo_pago', $pago?->metodo_pago) == 'Efectivo' ? 'selected' : '' }}>Efectivo</option>
                <option value="Deposito" {{ old('metodo_pago', $pago?->metodo_pago) == 'Deposito' ? 'selected' : '' }}>Depósito</option>
                <option value="Transferencia" {{ old('metodo_pago', $pago?->metodo_pago) == 'Transferencia' ? 'selected' : '' }}>Transferencia</option>
            </select>
            {!! $errors->first('metodo_pago', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="estado_pago" class="form-label">{{ __('Estado Pago') }}</label>
            <select name="estado_pago" id="estado_pago" class="form-control @error('estado_pago') is-invalid @enderror">
                <option value="">-- Selecciona estado de pago --</option>
                <option value="Pendiente" {{ old('estado_pago', $pago?->estado_pago) == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="Pagado" {{ old('estado_pago', $pago?->estado_pago) == 'Pagado' ? 'selected' : '' }}>Pagado</option>
            </select>
            {!! $errors->first('estado_pago', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>
