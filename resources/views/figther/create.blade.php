@extends('layouts.app')

@section('title', 'Crear peleador')

@section('content')
    <h2>Crear figther</h2>

    <form class="form-card" action="{{ route('figther.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-field">
            <label for="nombre">nombre</label>
            <input class="form-input" id="nombre" name="nombre" type="text" required value="{{ old('nombre') }}">
            @error('nombre')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="nombre">categoria</label>
            <input class="form-input" id="categoria" name="categoria" type="text" required value="{{ old('categoria') }}">
            @error('categoria')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>


        <div class="form-field">
            <label for="imagen">imagen</label>
            <input class="form-input" id="imagen" name="imagen" type="file" accept="image/*" required>
            @error('imagen')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="country_id">country</label>
            <select class="form-select" id="country_id" name="country_id">
                <option value="">Seleccione un country</option>
                @isset($countries)
                    @foreach ($countries as $country)
                        <option value="{{ $country['id'] }}" @selected(old('country_id') == $country['id'])>
                            {{ $country['pais'] }} - {{ $country['ciudad'] }}
                        </option>
                    @endforeach
                @else
                    <option value="" disabled>No hay countrys enviados por el controlador</option>
                @endisset
            </select>
            @error('country_id')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('figther.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
