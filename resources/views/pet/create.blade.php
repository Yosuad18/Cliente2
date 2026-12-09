@extends('layouts.app')

@section('title', 'Crear pet')

@section('content')
    <h2>Crear pet</h2>

    <form class="form-card" action="{{ route('pet.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-field">
            <label for="nombre">nombre</label>
            <input class="form-input" id="nombre" name="nombre" type="text" required value="{{ old('nombre') }}">
            @error('nombre')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="nombre">edad</label>
            <input class="form-input" id="edad" name="edad" type="text" required value="{{ old('edad') }}">
            @error('edad')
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
            <label for="shop_id">shop</label>
            <select class="form-select" id="shop_id" name="shop_id">
                <option value="">Seleccione un shop</option>
                @isset($shop)
                    @foreach ($shop as $shop)
                        <option value="{{ $shop['id'] }}" @selected(old('shop_id') == $shop['id'])>
                            {{ $shop['lugar'] }} - {{ $shop['direccion'] }}
                        </option>
                    @endforeach
                @else
                    <option value="" disabled>No hay shops enviados por el controlador</option>
                @endisset
            </select>
            @error('shop_id')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('pet.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
