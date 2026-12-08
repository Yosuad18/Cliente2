@extends('layouts.app')

@section('title', 'records')

@section('content')
    <div class="page-heading">
        <div>
            <h2>records</h2>
            <p>Listado de records registradas.</p>
        </div>
        <a class="button button-primary" href="{{ route('record.create') }}">+ Crear record</a>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ganadas</th>
                    <th>perdidas</th>
                    <th>codigo</th>
                    <th>ID figther</th>
                    <th>Acciones</th> {{-- Agregado para que coincida con el colspan de abajo --}}
                </tr>
            </thead>
            <tbody>
                @isset($records)
                    @forelse ($records as $record)
                        <tr>
                            <td>{{ $record['id'] }}</td>
                            <td>{{ $record['ganadas'] }}</td>
                            <td>{{ $record['perdidas'] }}</td>
                            <td>{{ $record['codigo'] }}</td>
                            <td>{{ $record['figther_id'] ?? '-' }}</td>
                            <td class="actions">
                                <a class="button button-secondary" href="{{ route('record.show', $record['id']) }}">Ver</a>
                                <a class="button button-primary" href="{{ route('record.edit', $record['id']) }}">Editar</a>
                                <form class="inline-form" action="{{ route('record.destroy', $record['id']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button button-danger" type="submit" onclick="return confirm('Eliminar este record?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">No hay records registrados.</td></tr>
                    @endforelse
                @endisset {{-- SOLUCIÓN: Cerramos el @isset abierto arriba --}}
            </tbody>
        </table>
    </div>
@endsection