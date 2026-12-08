@extends('layouts.app')

@section('title', 'figthers')

@section('content')
    <div class="page-heading">
        <div>
            <h2>figthers</h2>
            <p>Listado de peleadores registrados.</p>
        </div>
        <a class="button button-primary" href="{{ route('figther.create') }}">+ Crear figther</a>
    </div>


    <div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>nombre</th>
                <th>categoria</th>
                <th>imagen</th>
                <th>ID del country</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($figthers as $figther)
                <tr>
                    <td>{{ $figther['id'] }}</td>
                    <td>{{ $figther['nombre'] }}</td>
                    <td>{{ $figther['categoria'] }}</td>
                    <td>
                        @if (!empty($figther['imagen_url']))
                            <img src="{{ $figther['imagen_url'] }}" alt="Imagen de {{ $figther['nombre'] }} {{ $figther['categoria'] }}" width="80">
                        @else
                            Sin imagen
                        @endif
                    </td>
                    <td>{{ $figther['country_id'] ?? '-' }}</td>
                    <td class="actions">
                        <a class="button button-secondary" href="{{ route('figther.show', $figther['id']) }}">Ver</a>
                        <a class="button button-primary" href="{{ route('figther.edit', $figther['id']) }}">Editar</a>
                        <form class="inline-form" action="{{ route('figther.destroy', $figther['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="button button-danger" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No hay figthers registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
@endsection
