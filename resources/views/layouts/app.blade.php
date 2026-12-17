<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo', 'Medicamentos')</title>
</head>
<body>
    <nav><a href="{{ route('medicamentos.index') }}">Medicamentos</a></nav>

    @if (session('mensaje'))
        <p><strong>{{ session('mensaje') }}</strong></p>
    @endif

    @yield('contenido')
</body>
</html>