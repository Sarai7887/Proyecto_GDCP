@extends('layouts.app')

@section('title', 'MentalHealth Care - Equipo')

@section('content')
  <div class="text-center mb-5">
    <h1 class="display-6 fw-bold text-primary">Nuestro Equipo de Especialistas</h1>
    <p class="lead text-muted">Psicólogos titulados y colegiados dedicados a acompañarte.</p>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm p-3">
        <div class="card-body">
          <h2 class="h4 fw-bold text-primary">Dra. María Fernández</h2>
          <p class="text-muted fw-bold mb-2">Psicóloga Clínica / Cédula Prof. 849302</p>
          <p class="card-text text-secondary">Especialista en Terapia Cognitivo-Conductual y trastornos de ansiedad con más de 12 años de experiencia.</p>
          <a href="{{ url('/contacto') }}" class="btn btn-sm btn-primary">Agendar con Dra. María</a>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card border-0 shadow-sm p-3">
        <div class="card-body">
          <h2 class="h4 fw-bold text-primary">Lic. Carlos Gómez</h2>
          <p class="text-muted fw-bold mb-2">Psicoterapeuta de Pareja / Cédula Prof. 938201</p>
          <p class="card-text text-secondary">Experto en resolución de conflictos, comunicación asertiva y terapia sistémica familiar.</p>
          <a href="{{ url('/contacto') }}" class="btn btn-sm btn-primary">Agendar con Lic. Carlos</a>
        </div>
      </div>
    </div>
  </div>
@endsection