@extends('layouts.app')

@section('title', 'Editar record')

@section('content')
    <h2>Editar record</h2>

    <form class="form-card" action="{{ route('record.update', $records['id']) }}" method="POST">
        @csrf
        @method('PUT')

        @foreach (['ganadas' => 'ganadas', 'perdidas' => 'perdidas'] as $field => $label)
            <div class="form-field">
                <label for="{{ $field }}">{{ $label }}</label>
                <input class="form-input" id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'ganadas' ? 'number' : 'text' }}" @if ($field === 'ganadas') min="0" @endif required value="{{ old($field, $records[$field]) }}">
                @error($field)<div class="field-error">{{ $message }}</div>@enderror
            </div>
        @endforeach

        <div class="form-field">
            <label for="figther_id">figther</label>
            <select class="form-select" id="figther_id" name="figther_id">
                <option value="">Seleccione un figther</option>
                @foreach ($figthers as $figther)
                    <option value="{{ $figther['id'] }}" @selected(old('figther_id', $records['figther_id']) == $figther['id'])>
                        {{ $figther['nombre'] }} {{ $figther['categoria'] }}
                    </option>
                @endforeach
            </select>
            @error('figther_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('records.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
