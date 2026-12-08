@extends('layouts.app')

@section('title', 'Detalle de figther')

@section('content')
    <h2>Detalle de figther</h2>

    <section class="detail-card">
        <p class="detail-row"><strong>ID:</strong> {{ $figther['id'] }}</p>
        <p class="detail-row"><strong>nombre:</strong> {{ $figther['nombre'] }}</p>
        <p class="detail-row"><strong>categoria:</strong> {{ $figther['categoria'] }}</p>
        <p class="detail-row"><strong>imagen:</strong>
            @if (!empty($figther['imagen_url']))
                <img src="{{ $figther['imagen_url'] }}" alt="Imagen de {{ $figther['nombre'] }} {{ $figther['categoria'] }}" width="160">
            @else
                Sin imagen
            @endif
        </p>
        <p class="detail-row"><strong>ID del country:</strong> {{ $figther['country_id'] ?? '-' }}</p>
        <p class="detail-row"><strong>Creado:</strong> {{ $figther['created_at'] ?? '-' }}</p>
        <p class="detail-row"><strong>Actualizado:</strong> {{ $figther['updated_at'] ?? '-' }}</p>
    </section>

    <div class="detail-actions">
        <a class="button button-muted" href="{{ route('figther.index') }}">Volver al listado</a>
        <a class="button button-primary" href="{{ route('figther.edit', $figther['id']) }}">Editar figthers</a>
    </div>
@endsection
