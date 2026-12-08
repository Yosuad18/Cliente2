@extends('layouts.app')

@section('title', 'Personas')

@section('content')
    <div class="page-heading">
        <div>
            <h2>Personas</h2>
            <p>Listado de personas registradas.</p>
        </div>
        <a class="button button-primary" href="{{ route('person.create') }}">+ Crear persona</a>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>ID del pet</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($person as $persona)
                    <tr>
                        <td>{{ $persona['id'] }}</td>
                        <td>{{ $persona['nombre'] }}</td>
                        <td>{{ $persona['apellido'] }}</td>
                        <td>{{ $persona['pet_id'] ?? '-' }}</td>
                        <td class="actions">
                            <a class="button button-secondary" href="{{ route('person.show', $persona['id']) }}">Ver</a>
                            <a class="button button-primary" href="{{ route('person.edit', $persona['id']) }}">Editar</a>
                            <form class="inline-form" action="{{ route('person.destroy', $persona['id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="button button-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No hay personas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
