@extends('layouts.app')

@section('title', 'MentalHealth Care - Recursos')

@section('content')
  <div class="text-center mb-5">
    <h1 class="display-6 fw-bold text-primary">Recursos Gratuitos</h1>
    <p class="lead text-muted">Herramientas y guías prácticas para complementar tu proceso terapéutico.</p>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm p-4 bg-white h-100 d-flex flex-column justify-content-between">
        <div>
          <span class="badge bg-primary mb-2">Guía PDF</span>
          <h2 class="h4 fw-bold text-dark">Guía de Manejo del Estrés Diario</h2>
          <p class="text-secondary">Estrategias sencillas de respiración y organizadores para reducir la sobrecarga mental.</p>
        </div>
        <button class="btn btn-outline-primary fw-bold mt-3 align-self-start">Descargar Guía</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card border-0 shadow-sm p-4 bg-white h-100 d-flex flex-column justify-content-between">
        <div>
          <span class="badge bg-primary mb-2">Plantilla</span>
          <h2 class="h4 fw-bold text-dark">Registro de Pensamientos y Emociones</h2>
          <p class="text-secondary">Plantilla de autorregistro utilizada en Terapia Cognitivo-Conductual para identificar sesgos.</p>
        </div>
        <button class="btn btn-outline-primary fw-bold mt-3 align-self-start">Descargar Plantilla</button>
      </div>
    </div>
  </div>
@endsection