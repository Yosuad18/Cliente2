@extends('layouts.app')

@section('title', 'Editar shop')

@section('content')
    <h2>Editar shop</h2>

    <form class="form-card" action="{{ route('shop.update', $shop['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-field">
            <label for="lugar">Lugar</label>
            <input class="form-input" id="lugar" name="lugar" type="text" required value="{{ old('lugar', $shop['lugar']) }}">
            @error('lugar')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-field">
            <label for="direccion">Direccion</label>
            <input class="form-input" id="direccion" name="direccion" type="text" required value="{{ old('direccion', $shop['direccion']) }}">
            @error('direccion')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('shop.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
