@extends('layouts.app')

@section('title', 'Detalle de persona')

@section('content')
    <h2>Detalle de persona</h2>

    <section class="detail-card">
        <p class="detail-row"><strong>ID:</strong> {{ $person['id'] }}</p>
        <p class="detail-row"><strong>Nombre:</strong> {{ $person['nombre'] }}</p>
        <p class="detail-row"><strong>Apellido:</strong> {{ $person['apellido'] }}</p>
        <p class="detail-row"><strong>ID del pet:</strong> {{ $person['pet_id'] ?? '-' }}</p>
        <p class="detail-row"><strong>Creado:</strong> {{ $person['created_at'] ?? '-' }}</p>
        <p class="detail-row"><strong>Actualizado:</strong> {{ $person['updated_at'] ?? '-' }}</p>
    </section>

    <div class="detail-actions">
        <a class="button button-muted" href="{{ route('person.index') }}">Volver al listado</a>
        <a class="button button-primary" href="{{ route('person.edit', $person['id']) }}">Editar persona</a>
    </div>
@endsection
