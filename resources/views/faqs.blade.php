@extends('layouts.app')

@section('title', 'MentalHealth Care - Preguntas Frecuentes')

@section('content')
  <div class="text-center mb-5">
    <h1 class="display-6 fw-bold text-primary">Preguntas Frecuentes (FAQs)</h1>
    <p class="lead text-muted">Respuestas a las dudas más comunes de nuestros consultantes.</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-9">
      <div class="accordion" id="accordionFaqs">
        
        <div class="accordion-item mb-3 border shadow-sm rounded">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button fw-bold text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
              ¿Cuánto dura cada sesión psicológica?
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionFaqs">
            <div class="accordion-body text-secondary">
              Cada sesión individual tiene una duración de 50 minutos. Las sesiones de pareja o familiares se extienden hasta 80 minutos.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-3 border shadow-sm rounded">
          <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button collapsed fw-bold text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
              ¿Cómo funciona la modalidad en línea?
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFaqs">
            <div class="accordion-body text-secondary">
              Se realiza a través de videollamada cifrada de alta calidad. Te enviamos un enlace de acceso seguro a tu correo antes de tu cita programada.
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
@endsection