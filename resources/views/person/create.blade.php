@extends('layouts.app')

@section('title', 'Crear persona')

@section('content')
    <h2>Crear persona</h2>

    <form class="form-card" action="{{ route('person.store') }}" method="POST">
        @csrf

        <div class="form-field">
            <label for="nombre">Nombre</label>
            <input class="form-input" id="nombre" name="nombre" type="text" required value="{{ old('nombre') }}">
            @error('nombre')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-field">
            <label for="apellido">Apellido</label>
            <input class="form-input" id="apellido" name="apellido" type="text" required value="{{ old('apellido') }}">
            @error('apellido')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-field">
            <label for="pet_id">Pet</label>
            <select class="form-select" id="pet_id" name="pet_id">
                <option value="">Seleccione un pet</option>
                @foreach ($pets as $pet)
                    <option value="{{ $pet['id'] }}" @selected(old('pet_id') == $pet['id'])>
                        {{ $pet['nombre'] }} - {{ $pet['edad'] }}
                    </option>
                @endforeach
            </select>
            @error('pet_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('person.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
