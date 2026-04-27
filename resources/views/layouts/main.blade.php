<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mi Sistema')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .active-link { font-weight: bold; color: #0d6efd !important; border-bottom: 2px solid #0d6efd; }
        footer { background: #212529; color: white; padding: 20px 0; margin-top: 40px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Sistema Menús</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active-link' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('income') ? 'active-link' : '' }}" href="{{ route('income') }}">Ingresos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('expenses') ? 'active-link' : '' }}" href="{{ route('expenses') }}">Egresos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-5">
        @yield('content')
    </main>

    <footer class="text-center">
        <div class="container">
            <p class="mb-1">Actividad: Sistema de Plantillas Blade</p>
            <p class="mb-0">Realizado por: <strong>Brayan Eleazar Villegas Navarro</strong></p>
            <p>Matrícula: <strong>Al03091719</strong> | Universidad Tecmilenio</p>
        </div>
    </footer>

</body>
</html>