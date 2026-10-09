@extends('layouts.app')

@section('title', 'MentalHealth Care - Locaciones')

@section('content')
  <div class="text-center mb-5">
    <h1 class="display-6 fw-bold text-primary">Nuestras Sucursales</h1>
    <p class="lead text-muted">Contamos con espacios cómodos y privados diseñados para tu tranquilidad.</p>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm p-4 bg-white">
        <h2 class="h4 fw-bold text-primary">Sede Central</h2>
        <p class="text-secondary mb-1"><strong>Dirección:</strong> Av. Reforma #123, Piso 4, Col. Centro</p>
        <p class="text-secondary mb-1"><strong>Horario:</strong> Lunes a Viernes de 9:00 AM a 8:00 PM</p>
        <p class="text-secondary"><strong>Teléfono:</strong> +52 (55) 1234-5678</p>
        <a href="{{ url('/contacto') }}" class="btn btn-outline-primary btn-sm mt-2">Agendar en esta Sede</a>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card border-0 shadow-sm p-4 bg-white">
        <h2 class="h4 fw-bold text-primary">Sede Sur</h2>
        <p class="text-secondary mb-1"><strong>Dirección:</strong> Av. Insurgentes Sur #456, Col. Del Valle</p>
        <p class="text-secondary mb-1"><strong>Horario:</strong> Lunes a Sábado de 10:00 AM a 6:00 PM</p>
        <p class="text-secondary"><strong>Teléfono:</strong> +52 (55) 8765-4321</p>
        <a href="{{ url('/contacto') }}" class="btn btn-outline-primary btn-sm mt-2">Agendar en esta Sede</a>
      </div>
    </div>
  </div>
@endsection