@extends('layouts.app')

@section('title', 'Detalle de country')

@section('content')
    <h2>Detalle de country</h2>

    <section class="detail-card">
        <p class="detail-row"><strong>ID:</strong> {{ $country['id'] }}</p>
        <p class="detail-row"><strong>pais:</strong> {{ $country['pais'] }}</p>
        <p class="detail-row"><strong>ciudad:</strong> {{ $country['ciudad'] }}</p>
        <p class="detail-row"><strong>Creado:</strong> {{ $country['created_at'] ?? '-' }}</p>
        <p class="detail-row"><strong>Actualizado:</strong> {{ $country['updated_at'] ?? '-' }}</p>
    </section>

    <div class="detail-actions">
        <a class="button button-muted" href="{{ route('country.index') }}">Volver al listado</a>
        <a class="button button-primary" href="{{ route('country.edit', $country['id']) }}">Editar country</a>
    </div>
@endsection
