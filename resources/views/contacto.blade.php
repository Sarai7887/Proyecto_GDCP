@extends('layouts.app')

@section('title', 'MentalHealth Care - Contacto')

@section('content')
  <div class="row g-5">
    <div class="col-md-6">
      <h1 class="display-6 fw-bold text-primary mb-3">Agenda tu Cita</h1>
      <p class="text-secondary mb-4">Completa el formulario y nos pondremos en contacto contigo en menos de 24 horas.</p>
      
      <form action="#" method="POST" class="bg-white p-4 rounded shadow-sm">
        @csrf
        <div class="mb-3">
          <label for="nombre" class="form-label fw-bold">Nombre Completo</label>
          <input type="text" name="nombre" class="form-control" id="nombre" placeholder="Ej. Ana Gómez" required>
        </div>
        <div class="mb-3">
          <label for="correo" class="form-label fw-bold">Correo Electrónico</label>
          <input type="email" name="correo" class="form-control" id="correo" placeholder="ejemplo@correo.com" required>
        </div>
        <div class="mb-3">
          <label for="servicio" class="form-label fw-bold">Modalidad Deseada</label>
          <select name="servicio" class="form-select" id="servicio">
            <option selected>Selecciona una opción...</option>
            <option value="1">Consulta Presencial</option>
            <option value="2">Consulta En Línea</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="mensaje" class="form-label fw-bold">Motivo de Consulta</label>
          <textarea name="mensaje" class="form-control" id="mensaje" rows="3" placeholder="Escribe brevemente tu mensaje..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-bold">Enviar Solicitud</button>
      </form>
    </div>

    <div class="col-md-6">
      <div class="bg-white p-4 rounded shadow-sm h-100 d-flex flex-column justify-content-between">
        <div>
          <h2 class="h4 fw-bold text-primary mb-3">Información Directa</h2>
          <p class="text-secondary"><strong>Teléfono:</strong> +52 (55) 1234-5678</p>
          <p class="text-secondary"><strong>WhatsApp:</strong> +52 (55) 8765-4321</p>
          <p class="text-secondary"><strong>Correo:</strong> contacto@mentalhealthcare.com</p>
        </div>
        <div class="p-3 bg-light rounded border text-center my-3">
          <a href="{{ url('/locaciones') }}" class="btn btn-outline-primary fw-bold">Ver Sucursales y Direcciones</a>
        </div>
      </div>
    </div>
  </div>
@endsection