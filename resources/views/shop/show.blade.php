@extends('layouts.app')

@section('title', 'Detalle de shop')

@section('content')
    <h2>Detalle de shop</h2>

    <section class="detail-card">
        <p class="detail-row"><strong>ID:</strong> {{ $shop['id'] }}</p>
        <p class="detail-row"><strong>Lugar:</strong> {{ $shop['lugar'] }}</p>
        <p class="detail-row"><strong>Direccion:</strong> {{ $shop['direccion'] }}</p>
        <p class="detail-row"><strong>Creado:</strong> {{ $shop['created_at'] ?? '-' }}</p>
        <p class="detail-row"><strong>Actualizado:</strong> {{ $shop['updated_at'] ?? '-' }}</p>
    </section>

    <div class="detail-actions">
        <a class="button button-muted" href="{{ route('shop.index') }}">Volver al listado</a>
        <a class="button button-primary" href="{{ route('shop.edit', $shop['id']) }}">Editar shop</a>
    </div>
@endsection
