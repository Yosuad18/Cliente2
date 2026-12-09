@extends('layouts.app')

@section('title', 'Detalle de pet')

@section('content')
    <h2>Detalle de pet</h2>

    <section class="detail-card">
        <p class="detail-row"><strong>ID:</strong> {{ $pet['id'] }}</p>
        <p class="detail-row"><strong>nombre:</strong> {{ $pet['nombre'] }}</p>
        <p class="detail-row"><strong>edad:</strong> {{ $pet['edad'] }}</p>
        <p class="detail-row"><strong>imagen:</strong>
            @if (!empty($pet['imagen_url']))
                <img src="{{ $pet['imagen_url'] }}" alt="Imagen de {{ $pet['nombre'] }} {{ $pet['edad'] }}" width="160">
            @else
                Sin imagen
            @endif
        </p>
        <p class="detail-row"><strong>ID del shop:</strong> {{ $pet['shop_id'] ?? '-' }}</p>
        <p class="detail-row"><strong>Creado:</strong> {{ $pet['created_at'] ?? '-' }}</p>
        <p class="detail-row"><strong>Actualizado:</strong> {{ $pet['updated_at'] ?? '-' }}</p>
    </section>

    <div class="detail-actions">
        <a class="button button-muted" href="{{ route('pet.index') }}">Volver al listado</a>
        <a class="button button-primary" href="{{ route('pet.edit', $pet['id']) }}">Editar pets</a>
    </div>
@endsection
