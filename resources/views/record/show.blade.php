@extends('layouts.app')

@section('title', 'Detalle de record')

@section('content')
    <h2>Detalle de record</h2>

    <section class="detail-card">
        <p class="detail-row"><strong>ID:</strong> {{ $records['id'] }}</p>
        <p class="detail-row"><strong>ganadas:</strong> {{ $records['ganadas'] }}</p>
        <p class="detail-row"><strong>perdidas:</strong> {{ $records['perdidas'] }}</p>
        <p class="detail-row"><strong>codigo:</strong> {{ $records['codigo'] }}</p>
        <p class="detail-row"><strong>ID figther:</strong> {{ $records['figther_id'] }}</p>
        <p class="detail-row"><strong>Creado:</strong> {{ $records['created_at'] ?? '-' }}</p>
        <p class="detail-row"><strong>Actualizado:</strong> {{ $records['updated_at'] ?? '-' }}</p>
    </section>

    <div class="detail-actions">
        <a class="button button-muted" href="{{ route('record.index') }}">Volver al listado</a>
        <a class="button button-primary" href="{{ route('record.edit', $records['id']) }}">Editar record</a>
    </div>
@endsection
