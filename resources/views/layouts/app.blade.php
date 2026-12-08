<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestión de peleadores')</title>
    <style>
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="site-name" href="{{ route('home') }}">Record ufc</a>
            <nav class="main-nav" aria-label="Navegacion principal">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <a href="{{ route('country.index') }}" class="{{ request()->routeIs('country.*') ? 'active' : '' }}" @if (request()->routeIs('country.*')) aria-current="page" @endif>country</a>
                <a href="{{ route('figther.index') }}" class="{{ request()->routeIs('figther.*') ? 'active' : '' }}" @if (request()->routeIs('figther.*')) aria-current="page" @endif>figther</a>
                <a href="{{ route('record.index') }}" class="{{ request()->routeIs('record.*') ? 'active' : '' }}" @if (request()->routeIs('record.*')) aria-current="page" @endif>record</a>
            </nav>
        </div>
    </header>

    <main class="main-content">
        @if ($errors->has('api'))
            <p class="notice notice-error">{{ $errors->first('api') }}</p>
        @endif
        @if (session('success'))
            <p class="notice">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="notice notice-error">{{ session('error') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
