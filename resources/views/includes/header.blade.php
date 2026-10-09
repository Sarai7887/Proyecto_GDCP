<header class="bg-white border-bottom sticky-top py-2">
  <div class="container d-flex justify-content-between align-items-center">
    
    <!-- LOGO A LA IZQUIERDA -->
    <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center me-4">
      <img src="{{ asset('img/logo.svg') }}" alt="MentalHealth Care" height="65">
    </a>

    <!-- NAVEGACIÓN DERECHA -->
    <nav class="navbar navbar-expand-lg navbar-light p-0">
      <ul class="navbar-nav d-flex flex-row align-items-center gap-3 gap-md-4">
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">INICIO</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ Request::is('nosotros') ? 'active' : '' }}" href="{{ url('/nosotros') }}">NOSOTROS</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ Request::is('especialidades') ? 'active' : '' }}" href="{{ url('/especialidades') }}">ESPECIALIDADES</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ Request::is('equipo') ? 'active' : '' }}" href="{{ url('/equipo') }}">EQUIPO</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ Request::is('locaciones') ? 'active' : '' }}" href="{{ url('/locaciones') }}">LOCACIONES</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ Request::is('recursos') ? 'active' : '' }}" href="{{ url('/recursos') }}">RECURSOS</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ Request::is('blog') ? 'active' : '' }}" href="{{ url('/blog') }}">BLOG</a>
        </li>
        <li class="nav-item ms-2">
          <a class="btn btn-agendar-custom text-white fw-bold px-3 py-2" href="{{ url('/contacto') }}">AGENDAR CITA</a>
        </li>
      </ul>
    </nav>

  </div>
</header>