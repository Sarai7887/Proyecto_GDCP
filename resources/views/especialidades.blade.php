@extends('layouts.app')

@section('title', 'MentalHealth Care - Especialidades')

@section('content')
  <div class="text-center mb-5">
    <h1 class="display-6 fw-bold text-primary">Nuestras Especialidades</h1>
    <p class="lead text-muted">Tratamientos psicológicos enfocados en tus necesidades individuales.</p>
  </div>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body d-flex flex-column">
          <h2 class="h4 card-title fw-bold text-primary">Terapia Individual</h2>
          <p class="card-text text-secondary flex-grow-1">Atención personalizada para manejo de ansiedad, depresión, duelo y crecimiento personal.</p>
          <a href="{{ url('/contacto') }}" class="btn btn-primary mt-3 fw-bold">Agendar Consulta</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body d-flex flex-column">
          <h2 class="h4 card-title fw-bold text-primary">Terapia de Pareja</h2>
          <p class="card-text text-secondary flex-grow-1">Acompañamiento para mejorar la comunicación, resolución de conflictos y reconstrucción de la confianza.</p>
          <a href="{{ url('/contacto') }}" class="btn btn-primary mt-3 fw-bold">Agendar Consulta</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body d-flex flex-column">
          <h2 class="h4 card-title fw-bold text-primary">Terapia Infantil y Adolescentes</h2>
          <p class="card-text text-secondary flex-grow-1">Atención especializada para el manejo de emociones, problemas escolares y de conducta.</p>
          <a href="{{ url('/contacto') }}" class="btn btn-primary mt-3 fw-bold">Agendar Consulta</a>
        </div>
      </div>
    </div>
  </div>
@endsection