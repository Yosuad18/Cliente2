@extends('layouts.app')

@section('title', 'pets')

@section('content')
    <div class="page-heading">
        <div>
            <h2>pets</h2>
            <p>Listado de pets registrados.</p>
        </div>
        <a class="button button-primary" href="{{ route('pet.create') }}">+ Crear pet</a>
    </div>

    <div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>nombre</th>
                <th>edad</th>
                <th>imagen</th>
                <th>ID del shop</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pets as $pet)
                <tr>
                    <td>{{ $pet['id'] }}</td>
                    <td>{{ $pet['nombre'] }}</td>
                    <td>{{ $pet['edad'] }}</td>
                    <td>
                        @if (!empty($pet['imagen_url']))
                            <img src="{{ $pet['imagen_url'] }}" alt="Imagen de {{ $pet['nombre'] }} {{ $pet['edad'] }}" width="80">
                        @else
                            Sin imagen
                        @endif
                    </td>
                    <td>{{ $pet['shop_id'] ?? '-' }}</td>
                    <td class="actions">
                        <a class="button button-secondary" href="{{ route('pet.show', $pet['id']) }}">Ver</a>
                        <a class="button button-primary" href="{{ route('pet.edit', $pet['id']) }}">Editar</a>
                        <form class="inline-form" action="{{ route('pet.destroy', $pet['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="button button-danger" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No hay pets registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
@endsection
