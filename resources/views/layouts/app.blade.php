<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo', 'Medicamentos')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav><a href="{{ route('medicamentos.index') }}">Medicamentos</a></nav>

    @if (session('mensaje'))
        <p><strong>{{ session('mensaje') }}</strong></p>
    @endif

    @yield('contenido')
</body>
</html>