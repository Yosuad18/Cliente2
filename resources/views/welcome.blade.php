@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <section class="home-intro">
        <h1>Panel de gestión del ufc</h1>
        <p>Administra desde un solo lugar los country, figther y record.</p>
    </section>

    <section class="home-grid" aria-label="Secciones del sistema">
        <article class="home-card">
            <h2>country</h2>
            <p>Consulta y administra los country registrados.</p>
            <a class="button button-primary" href="{{ route('country.index') }}">Ver country</a>
        </article>
        <article class="home-card">
            <h2>figther</h2>
            <p>Consulta los figther y sus datos registrados.</p>
            <a class="button button-primary" href="{{ route('figther.index') }}">Ver figther</a>
        </article>
        <article class="home-card">
            <h2>record</h2>
            <p>Consulta y administra las record de los figther.</p>
            <a class="button button-primary" href="{{ route('record.index') }}">Ver record</a>
        </article>
    </section>
@endsection