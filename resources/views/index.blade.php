@extends('layouts.app')

@section('title', 'MentalHealth Care - Inicio')

@section('content')
  <!-- SECCIÓN HERO -->
  <section class="row align-items-center mb-5 p-4 bg-white rounded shadow-sm">
    <div class="col-md-7">
      <h1 class="display-5 fw-bold text-primary mb-3">Tu bienestar emocional es nuestra prioridad</h1>
      <p class="lead text-secondary mb-4">Encuentra atención psicológica especializada con profesionales certificados. Modalidad presencial y en línea.</p>
      <div class="d-flex gap-2">
        <a href="{{ url('/contacto') }}" class="btn btn-primary btn-lg fw-bold">Agendar Cita</a>
        <a href="{{ url('/especialidades') }}" class="btn btn-outline-primary btn-lg">Ver Especialidades</a>
      </div>
    </div>
    <div class="col-md-5 text-center mt-4 mt-md-0">
      <img src="{{ asset('img/foto-inicio.jpg') }}" alt="MentalHealth Care" class="img-fluid rounded">
    </div>
  </section>

  <!-- SECCIÓN DE ACCESOS RÁPIDOS -->
  <section class="mb-5">
    <h2 class="h3 fw-bold text-center mb-4">Servicios e Información para ti</h2>
    <div class="row g-4">
      
      <div class="col-md-4">
        <div class="card h-100 p-3 border-0 shadow-sm text-center">
          <div class="card-body d-flex flex-column">
            <h3 class="h5 fw-bold text-primary">Nuestras Especialidades</h3>
            <p class="card-text text-muted flex-grow-1">Atención individual, de pareja, infantil y terapia cognitivo-conductual.</p>
            <a href="{{ url('/especialidades') }}" class="btn btn-sm btn-outline-primary mt-2">Conocer Más</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 p-3 border-0 shadow-sm text-center">
          <div class="card-body d-flex flex-column">
            <h3 class="h5 fw-bold text-primary">Nuestras Sucursales</h3>
            <p class="card-text text-muted flex-grow-1">Ubicaciones accesibles y consultorios privados acondicionados para ti.</p>
            <a href="{{ url('/locaciones') }}" class="btn btn-sm btn-outline-primary mt-2">Ver Ubicaciones</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 p-3 border-0 shadow-sm text-center">
          <div class="card-body d-flex flex-column">
            <h3 class="h5 fw-bold text-primary">Recursos Gratuitos</h3>
            <p class="card-text text-muted flex-grow-1">Descarga guías de apoyo, tests de autoevaluación y material de lectura.</p>
            <a href="{{ url('/recursos') }}" class="btn btn-sm btn-outline-primary mt-2">Explorar Recursos</a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- SECCIÓN AVISO LEGAL / DISCLAIMER -->
  <section class="my-5">
    <div class="card card-disclaimer-destacado p-4 text-center mx-auto" style="max-width: 1200px;">
      <div class="card-body">
        <h3 class="h5 fw-bold text-primary text-uppercase mb-3" style="letter-spacing: 1px;">
          Aviso Legal / Disclaimer
        </h3>
        <p class="card-text fw-bold text-dark mb-2">
          Tenga en cuenta que MentalHealth Care no está diseñado ni capacitado para atender situaciones de crisis o emergencias inmediatas.
        </p>
        <p class="card-text text-muted small mb-0">
          Si en algún momento experimenta una crisis emocional grave, por favor comuníquese de inmediato al 911 o acuda al centro de salud más cercano.
        </p>
      </div>
    </div>
  </section>
@endsection