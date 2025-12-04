<!DOCTYPE html>
<html lang="es">
<head>
    <title>@yield('titulo')</title>
    </head>
<body>
    @include('partials.nav')
    <div class="container">
        @yield('contenido')
    </div>
    
</body>
</html>