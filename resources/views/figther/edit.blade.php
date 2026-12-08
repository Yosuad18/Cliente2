@extends('layouts.app')

@section('title', 'Editar figther')

@section('content')
    <h2>Editar figther</h2>

    <form class="form-card" action="{{ route('figther.update', $figther['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-field">
            <label for="nombre">nombre</label>
            <input class="form-input" id="nombre" name="nombre" type="text" required value="{{ old('nombre', $figther['nombre']) }}">
            @error('nombre')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="posiscion">categoria</label>
            <input class="form-input" id="categoria" name="categoria" type="text" required value="{{ old('categoria', $figther['categoria']) }}">
            @error('categoria')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>


        <div class="form-field">
            <label for="country_id">country</label>
            <select class="form-select" id="country_id" name="country_id">
                <option value="">Seleccione un country</option>
                @foreach ($country as $country)
                    <option value="{{ $country['id'] }}" @selected(old('country_id', $figther['country_id']) == $country['id'])>
                        {{ $country['pais'] }} -- {{ $country['ciudad'] }}
                    </option>
                @endforeach
            </select>
            @error('country_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('figther.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
