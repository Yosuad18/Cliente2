@extends('layouts.app')

@section('title', 'Editar country')

@section('content')
    <h2>Editar country</h2>

    <form class="form-card" action="{{ route('country.update', $country['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-field">
            <label for="pais">pais</label>
            <input class="form-input" id="pais" name="pais" type="text" required value="{{ old('pais', $country['pais']) }}">
            @error('pais')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-field">
            <label for="ciudad">ciudad</label>
            <input class="form-input" id="ciudad" name="ciudad" type="text" required value="{{ old('ciudad', $country['ciudad']) }}">
            @error('ciudad')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('country.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
