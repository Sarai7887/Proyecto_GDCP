@extends('layouts.app')

@section('title', 'MentalHealth & Care - Términos y Condiciones de Servicio')

@section('content')

  <!-- Cabecera -->
  <section class="bg-gradient-to-b from-calma-50 to-white py-14 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
      <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
        Marco Legal y Condiciones de Uso
      </span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 mt-3 mb-4">
        Términos y Condiciones de Servicio
      </h1>
      <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
        Lineamientos claros que regulan el uso informativo, psicoeducativo y de orientación de nuestro portal, así como las condiciones de atención psicológica y confidencialidad clínica.
      </p>
    </div>
  </section>

  <!-- Contenido Legal de Términos y Condiciones -->
  <section class="py-16 bg-arena-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-8">
      
      <div class="bg-white p-8 sm:p-12 rounded-3xl border border-slate-200/80 shadow-sm space-y-8 text-base text-slate-600 leading-relaxed">
        
        <!-- Sección 1 -->
        <div>
          <div class="flex items-center gap-3 mb-3">
            <span class="w-8 h-8 rounded-xl bg-calma-100 text-calma-600 flex items-center justify-center font-bold text-sm shrink-0">1</span>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Uso Informativo, Orientación y Alcance del Servicio</h2>
          </div>
          <p class="mb-3">
            El portal <strong>MentalHealth &amp; Care</strong> tiene como propósito brindar información psicoeducativa, ejercicios prácticos de autorregulación emocional (como respiración guiada y técnicas de anclaje) y facilitar la orientación inicial hacia los servicios de atención psicológica y psiquiátrica vinculados a la sede <strong>CUTONALA - UDG</strong> y modalidad en línea.
          </p>
          <p>
            La lectura de artículos, guías clínicas o la descarga de plantillas gratuitas disponibles en este sitio web <strong>no sustituye una evaluación diagnóstica ni constituye una relación terapéutica formal</strong>. El vínculo profesional paciente-terapeuta inicia únicamente tras la valoración clínica directa con un especialista acreditado.
          </p>
        </div>

        <!-- Sección 2 -->
        <div>
          <div class="flex items-center gap-3 mb-3">
            <span class="w-8 h-8 rounded-xl bg-salvia-100 text-salvia-600 flex items-center justify-center font-bold text-sm shrink-0">2</span>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Reserva, Horarios y Cancelación de Consultas</h2>
          </div>
          <p class="mb-3">
            Las solicitudes de orientación, informes de disponibilidad y programación de citas se gestionan a través de nuestros canales oficiales publicados en la sección de <a href="{{ url('/contacto') }}" class="text-calma-600 hover:text-calma-700 font-semibold underline underline-offset-2">Contacto y Sedes</a> (línea telefónica, WhatsApp institucional y correo electrónico).
          </p>
          <ul class="list-disc pl-5 space-y-2">
            <li><strong>Puntualidad y tolerancia:</strong> Las sesiones tienen una duración estimada de 45 a 60 minutos (o de 60 a 75 minutos en terapia de pareja y familiar). Te pedimos conectarte o presentarte de 5 a 10 minutos antes de tu hora acordada.</li>
            <li><strong>Reprogramación y cancelaciones:</strong> Cualquier cambio o cancelación de cita debe notificarse con al menos <strong>24 horas de anticipación</strong> por nuestros canales oficiales para respetar la agenda clínica y brindar oportunidad a otros consultantes.</li>
            <li><strong>Modalidad en línea:</strong> Para consultas virtuales es responsabilidad del usuario contar con conexión estable a internet y un espacio físico privado.</li>
          </ul>
        </div>

        <!-- Sección 3 -->
        <div>
          <div class="flex items-center gap-3 mb-3">
            <span class="w-8 h-8 rounded-xl bg-lavanda-100 text-lavanda-600 flex items-center justify-center font-bold text-sm shrink-0">3</span>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Confidencialidad Clínica y Protección de Datos</h2>
          </div>
          <p class="mb-3">
            Todo el equipo de especialistas de <strong>MentalHealth &amp; Care</strong> ejerce bajo el Código Ético del Psicólogo y las disposiciones aplicables en materia de expediente clínico y privacidad (incluyendo la norma <strong>NOM-004-SSA3</strong>). Ningún testimonio o dato clínico es divulgado a terceros sin autorización expresa, salvo en las excepciones legales de riesgo vital descritas en nuestro marco ético.
          </p>
          <p>
            Para conocer a detalle cómo resguardamos tu privacidad y los límites legales del secreto profesional, consulta nuestro <a href="{{ url('/politicas') }}" class="text-calma-600 hover:text-calma-700 font-semibold underline underline-offset-2">Aviso de Privacidad y Marco Ético</a>.
          </p>
        </div>

        <!-- Sección 4 -->
        <div>
          <div class="flex items-center gap-3 mb-3">
            <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-sm shrink-0">4</span>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Propiedad Intelectual y Uso de Materiales Gratuitos</h2>
          </div>
          <p>
            Los textos psicoeducativos, plantillas de autorregistro TCC, guías de higiene del sueño, planes de calma y diarios de autocuidado descargables en formato PDF son proporcionados exclusivamente para <strong>uso personal, educativo y terapéutico sin fines de lucro</strong>. Queda prohibida su reproducción comercial o alteración atribuyendo autoría ajena al centro.
          </p>
        </div>

        <!-- Sección 5: Aviso de Urgencias Médicas -->
        <div class="bg-alivio-50 border-l-4 border-alivio-500 p-6 rounded-2xl space-y-2.5">
          <div class="flex items-center gap-2.5 text-alivio-600 font-bold text-lg">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <h2 class="text-xl font-bold text-slate-900">Aviso Importante sobre Urgencias Médicas y Crisis</h2>
          </div>
          <p class="text-base text-slate-700 leading-relaxed">
            <strong>MentalHealth &amp; Care</strong> ofrece orientación y consulta externa programada; <strong>no es un servicio de urgencias médicas ni atención hospitalaria de emergencia</strong>. Si tú o alguien cercano atraviesa una crisis emocional grave, riesgo inminente de autolesión o peligro para su integridad física, acude al servicio de urgencias más cercano o comunícate de inmediato al <strong>911</strong> o a la <strong>Línea de la Vida al 800 911 2000</strong> (servicio gratuito disponible las 24 horas en todo México).
          </p>
        </div>

        <!-- Pie del documento -->
        <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
          <span class="text-sm text-slate-500">Última actualización: Diciembre 2026 • MentalHealth &amp; Care (CUTONALA - UDG).</span>
          <div class="flex flex-wrap items-center gap-3">
            <a href="{{ url('/politicas') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm sm:text-base px-5 py-2.5 rounded-xl transition">
              Ver Aviso de Privacidad
            </a>
            <a href="{{ url('/contacto') }}" class="bg-calma-500 hover:bg-calma-600 text-white font-bold text-sm sm:text-base px-6 py-2.5 rounded-xl shadow-sm transition">
              Ir a Contacto
            </a>
          </div>
        </div>

      </div>

    </div>
  </section>

@endsection
