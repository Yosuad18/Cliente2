@extends('layouts.app')

@section('title', 'Shops')

@section('content')
    <div class="page-heading">
        <div>
            <h2>Shops</h2>
            <p>Listado de shops registrados.</p>
        </div>
        <a class="button button-primary" href="{{ route('shop.create') }}">+ Crear shop</a>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Lugar</th>
                    <th>Direccion</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($shops as $shop)
                    <tr>
                        <td>{{ $shop['id'] }}</td>
                        <td>{{ $shop['lugar'] }}</td>
                        <td>{{ $shop['direccion'] }}</td>
                        <td class="actions">
                            <a class="button button-secondary" href="{{ route('shop.show', $shop['id']) }}">Ver</a>
                            <a class="button button-primary" href="{{ route('shop.edit', $shop['id']) }}">Editar</a>
                            <form class="inline-form" action="{{ route('shop.destroy', $shop['id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="button button-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No hay shops registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
