@extends('layouts.app')

@section('title', 'MentalHealth Care - Blog')

@section('content')
  <div class="text-center mb-5">
    <h1 class="display-6 fw-bold text-primary">Blog & Artículos</h1>
    <p class="lead text-muted">Lecturas informativas sobre psicología y bienestar emocional.</p>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card h-100 border-0 shadow-sm">
        <div class="card-body d-flex flex-column">
          <span class="badge bg-primary mb-2 align-self-start">Ansiedad</span>
          <h2 class="h4 card-title fw-bold">5 Técnicas para controlar los ataques de pánico</h2>
          <p class="card-text text-secondary flex-grow-1">Aprende ejercicios prácticos de respiración y grounding para recuperar el control en momentos de crisis.</p>
          <a href="{{ url('/contacto') }}" class="btn btn-outline-primary btn-sm fw-bold mt-3 align-self-start">Más Información</a>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card h-100 border-0 shadow-sm">
        <div class="card-body d-flex flex-column">
          <span class="badge bg-primary mb-2 align-self-start">Hábitos</span>
          <h2 class="h4 card-title fw-bold">La importancia del descanso en la salud mental</h2>
          <p class="card-text text-secondary flex-grow-1">Descubre cómo la higiene del sueño influye directamente en la regulación emocional y el manejo del estrés.</p>
          <a href="{{ url('/contacto') }}" class="btn btn-outline-primary btn-sm fw-bold mt-3 align-self-start">Más Información</a>
        </div>
      </div>
    </div>
  </div>
@endsection