<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'MentalHealth Care')</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Hoja de Estilos Personalizada -->
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">

  <!-- Header & Navbar reutilizables -->
  @include('includes.header')

  <!-- Contenido Dinámico inyectado por las vistas -->
  <main class="container my-5 flex-grow-1">
    @yield('content')
  </main>

  <!-- Footer reutilizable -->
  @include('includes.footer')

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>