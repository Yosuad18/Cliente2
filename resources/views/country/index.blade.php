@extends('layouts.app')

@section('title', 'countries')

@section('content')
    <div class="page-heading">
        <div>
            <h2>countrys</h2>
            <p>Listado de countrys registrados.</p>
        </div>
        <a class="button button-primary" href="{{ route('country.create') }}">+ Crear country</a>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>pais</th>
                    <th>ciudad</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($countries as $country)
                    <tr>
                        <td>{{ $country['id'] }}</td>
                        <td>{{ $country['pais'] }}</td>
                        <td>{{ $country['ciudad'] }}</td>
                        <td class="actions">
                            <a class="button button-secondary" href="{{ route('country.show', $country['id']) }}">Ver</a>
                            <a class="button button-primary" href="{{ route('country.edit', $country['id']) }}">Editar</a>
                            <form class="inline-form" action="{{ route('country.destroy', $country['id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="button button-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No hay countries registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
