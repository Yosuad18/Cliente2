@extends('layouts.app')

@section('title', 'Crear record')

@section('content')
    <h2>Crear record</h2>

    <form class="form-card" action="{{ route('record.store') }}" method="POST">
        @csrf

        <div class="form-field">
            <label for="ganadas">ganadas</label>
            <input class="form-input" id="ganadas" name="ganadas" type="text" required value="{{ old('ganadas') }}">
            @error('ganadas')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-field">
            <label for="perdidas">perdidas</label>
            <input class="form-input" id="perdidas" name="perdidas" type="text" required value="{{ old('perdidas') }}">
            @error('perdidas')<div class="field-error">{{ $message }}</div>@enderror
        </div>
    
        <div class="form-field">
            <label for="figther_id">figther</label>
            <select class="form-select" id="figther_id" name="figther_id" required>
                <option value="">Seleccione un figther</option>
                @isset($figthers)
                    @forelse ($figthers as $figther)
                        <option value="{{ $figther['id'] }}" @selected(old('figther_id') == $figther['id'])>
                            {{ $figther['nombre'] }} {{ $figther['categoria'] }}
                        </option>
                    @empty
                        <option value="" disabled>No hay figthers registrados</option>
                    @endforelse
                @endisset
            </select>
            @error('figther_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('record.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
