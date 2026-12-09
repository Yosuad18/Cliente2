@extends('layouts.app')

@section('title', 'Editar pet')

@section('content')
    <h2>Editar pet</h2>

    <form class="form-card" action="{{ route('pet.update', $pet['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-field">
            <label for="nombre">nombre</label>
            <input class="form-input" id="nombre" name="nombre" type="text" required value="{{ old('nombre', $pet['nombre']) }}">
            @error('nombre')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="posiscion">edad</label>
            <input class="form-input" id="edad" name="edad" type="text" required value="{{ old('edad', $pet['edad']) }}">
            @error('edad')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>


        <div class="form-field">
            <label for="shop_id">shop</label>
            <select class="form-select" id="shop_id" name="shop_id">
                <option value="">Seleccione un shop</option>
                @foreach ($shop as $shop)
                    <option value="{{ $shop['id'] }}" @selected(old('shop_id', $pet['shop_id']) == $shop['id'])>
                        {{ $shop['lugar'] }} -- {{ $shop['direccion'] }}
                    </option>
                @endforeach
            </select>
            @error('shop_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('pet.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
