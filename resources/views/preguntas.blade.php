@extends('layouts.app')

@section('title', 'MentalHealth & Care - Preguntas Frecuentes (FAQ)')

@section('content')

  <!-- Cabecera -->
  <section class="bg-gradient-to-b from-calma-50 to-white py-14 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
      <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
        Dudas Comunes
      </span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 mt-3 mb-4">
        Preguntas Frecuentes
      </h1>
      <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
        Resolvemos tus principales inquietudes sobre la confidencialidad, enfoques terapéuticos, costos, modalidades y protocolos de atención.
      </p>

      <!-- Barra de Búsqueda Interactiva -->
      <div class="mt-8 max-w-xl mx-auto relative">
        <input type="text" id="faq-search" placeholder="Busca tu duda (ej. psiquiatra, crisis, confidencial, online)..." 
               class="w-full text-base bg-white border border-slate-300 rounded-2xl py-3.5 pl-12 pr-4 shadow-sm focus:outline-none focus:ring-2 focus:ring-calma-500 text-slate-700">
        <i class="fa-solid fa-magnifying-glass text-slate-400 absolute left-4 top-4 text-base"></i>
      </div>
    </div>
  </section>

  <!-- Acordeón de Preguntas -->
  <section class="py-16 bg-arena-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
      
      <div id="faqs-list" class="space-y-4">
        
        <!-- FAQ 1: Confidencialidad -->
        <div class="faq-item bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition"
             data-keywords="confidencial secreto privacidad datos doctor expediente legal">
          <button class="faq-header w-full p-6 text-left flex items-center justify-between gap-4 focus:outline-none cursor-pointer">
            <span class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-3">
              <i class="fa-solid fa-user-shield text-calma-500 w-5"></i>
              ¿Toda la información compartida en sesión es 100% confidencial?
            </span>
            <i class="fa-solid fa-chevron-down text-slate-400 text-sm transition-transform duration-300 shrink-0"></i>
          </button>
          <div class="faq-content hidden px-6 pb-6 pt-3 text-base text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/50">
            Sí, de forma absoluta. Todos nuestros psicólogos y psiquiatras están legal y deontológicamente obligados a salvaguardar el secreto profesional. Ningún dato clínico ni testimonio es compartido con familiares, parejas, empleadores o aseguradoras sin tu consentimiento previo por escrito. La única excepción legal es ante una situación evidente y manifiesta de riesgo inminente para tu vida o la de terceros.
          </div>
        </div>

        <!-- FAQ 2: Psicólogo vs Psiquiatra -->
        <div class="faq-item bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition"
             data-keywords="diferencia psicologo psiquiatra medicina farmacos pastillas receta">
          <button class="faq-header w-full p-6 text-left flex items-center justify-between gap-4 focus:outline-none cursor-pointer">
            <span class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-3">
              <i class="fa-solid fa-stethoscope text-teal-600 w-5"></i>
              ¿Cuál es la diferencia entre un psicólogo y un psiquiatra?
            </span>
            <i class="fa-solid fa-chevron-down text-slate-400 text-sm transition-transform duration-300 shrink-0"></i>
          </button>
          <div class="faq-content hidden px-6 pb-6 pt-3 text-base text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/50">
            El <strong>psicólogo clínico</strong> es un profesional graduado en psicología con formación de posgrado en psicoterapia; utiliza intervenciones conductuales, emocionales y cognitivas a través del diálogo y herramientas terapéuticas (no receta medicamentos). Por su parte, el <strong>psiquiatra</strong> es un médico cirujano especializado en salud mental que puede diagnosticar desbalances neurobiológicos y, si es necesario, prescribir y supervisar tratamiento farmacológico. En nuestro centro, ambos perfiles colaboran de forma interdisciplinaria.
          </div>
        </div>

        <!-- FAQ 3: ¿Cómo saber qué terapia necesito? -->
        <div class="faq-item bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition"
             data-keywords="cual terapia necesito tipo servicio elegir primera vez recomendacion">
          <button class="faq-header w-full p-6 text-left flex items-center justify-between gap-4 focus:outline-none cursor-pointer">
            <span class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-3">
              <i class="fa-solid fa-compass text-salvia-600 w-5"></i>
              ¿Cómo sé qué tipo de terapia necesito si nunca he ido?
            </span>
            <i class="fa-solid fa-chevron-down text-slate-400 text-sm transition-transform duration-300 shrink-0"></i>
          </button>
          <div class="faq-content hidden px-6 pb-6 pt-3 text-base text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/50">
            No tienes que saberlo de antemano. A través de nuestros canales de contacto puedes solicitar orientación inicial. En la primera consulta de valoración evaluamos tus síntomas y motivo de consulta, y te orientamos sobre si te conviene un enfoque Cognitivo-Conductual, Terapia de Pareja, o bien una valoración integral.
          </div>
        </div>

        <!-- FAQ 4: Qué hacer ante una crisis -->
        <div class="faq-item bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition"
             data-keywords="crisis urgencia suicidio autolesion emergencia panico ayuda inmediata">
          <button class="faq-header w-full p-6 text-left flex items-center justify-between gap-4 focus:outline-none cursor-pointer">
            <span class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-3">
              <i class="fa-solid fa-triangle-exclamation text-alivio-500 w-5"></i>
              ¿Qué hago si estoy viviendo una crisis severa o pensamientos de autolesión?
            </span>
            <i class="fa-solid fa-chevron-down text-slate-400 text-sm transition-transform duration-300 shrink-0"></i>
          </button>
          <div class="faq-content hidden px-6 pb-6 pt-3 text-base text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/50">
            Las citas programadas de este portal no son un servicio de urgencias médicas inmediatas. Si te encuentras en un estado de angustia inmanejable o tienes pensamientos de hacerte daño, llama sin demora a la <strong>Línea de la Vida al 800 911 2000</strong> (disponible 24/7 y gratuita) o marca al <strong>911</strong>. No estás solo; hay personal especializado listo para escucharte en cualquier minuto del día o de la noche.
          </div>
        </div>

        <!-- FAQ 5: Duración del proceso -->
        <div class="faq-item bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition"
             data-keywords="duracion cuanto tiempo tarda proceso semanas meses sesiones">
          <button class="faq-header w-full p-6 text-left flex items-center justify-between gap-4 focus:outline-none cursor-pointer">
            <span class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-3">
              <i class="fa-regular fa-clock text-lavanda-500 w-5"></i>
              ¿Cuánto tiempo dura un proceso terapéutico?
            </span>
            <i class="fa-solid fa-chevron-down text-slate-400 text-sm transition-transform duration-300 shrink-0"></i>
          </button>
          <div class="faq-content hidden px-6 pb-6 pt-3 text-base text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/50">
            La duración varía según los objetivos del paciente. Enfoques como la Terapia Cognitivo-Conductual suelen plantear metas a corto y mediano plazo (de 12 a 24 sesiones con frecuencia semanal o quincenal). Procesos de autoconocimiento profundo o duelo pueden requerir otros ritmos. Siempre se revisa el progreso periódicamente junto con el terapeuta.
          </div>
        </div>

        <!-- FAQ 6: Sesiones en línea -->
        <div class="faq-item bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition"
             data-keywords="online virtual videollamada internet distancia zoom conexion celular">
          <button class="faq-header w-full p-6 text-left flex items-center justify-between gap-4 focus:outline-none cursor-pointer">
            <span class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-3">
              <i class="fa-solid fa-video text-calma-500 w-5"></i>
              ¿Cómo funcionan las consultas en línea y qué necesito?
            </span>
            <i class="fa-solid fa-chevron-down text-slate-400 text-sm transition-transform duration-300 shrink-0"></i>
          </button>
          <div class="faq-content hidden px-6 pb-6 pt-3 text-base text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/50">
            Solo necesitas un dispositivo (computadora, tablet o smartphone) con conexión a internet estable, cámara, micrófono y audífonos. Te recomendamos conectarte desde una habitación privada donde nadie pueda interrumpirte. Minutos antes de tu cita recibirás un enlace cifrado seguro; no es necesario instalar software complejo.
          </div>
        </div>

        <!-- FAQ 7: Cancelación y Reprogramación -->
        <div class="faq-item bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition"
             data-keywords="cancelar cambiar mover reprogramar horario tiempo aviso">
          <button class="faq-header w-full p-6 text-left flex items-center justify-between gap-4 focus:outline-none cursor-pointer">
            <span class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-3">
              <i class="fa-solid fa-calendar-xmark text-slate-500 w-5"></i>
              ¿Qué ocurre si necesito cancelar o reprogramar una sesión?
            </span>
            <i class="fa-solid fa-chevron-down text-slate-400 text-sm transition-transform duration-300 shrink-0"></i>
          </button>
          <div class="faq-content hidden px-6 pb-6 pt-3 text-base text-slate-600 leading-relaxed border-t border-slate-100 bg-slate-50/50">
            Entendemos que pueden surgir imprevistos. Te solicitamos avisar con al menos 24 horas de antelación a través de WhatsApp o nuestro correo para reasignar tu horario sin penalización alguna y permitir que otra persona que necesite apoyo pueda ocupar ese espacio.
          </div>
        </div>

      </div>

      <!-- Mensaje cuando la búsqueda no coincide -->
      <div id="no-faqs-found" class="hidden text-center py-12">
        <i class="fa-regular fa-face-meh text-3xl text-slate-400 mb-2 block"></i>
        <p class="text-base font-semibold text-slate-700">No encontramos preguntas que coincidan con tu búsqueda.</p>
        <p class="text-sm text-slate-500 mt-1">¿Tienes una duda específica? Escríbenos directamente en nuestra página de contacto.</p>
        <a href="{{ url('/contacto') }}" class="inline-block mt-3 text-sm font-bold text-calma-600 underline">
          Ir a Contacto y Sedes
        </a>
      </div>

    </div>
  </section>

@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const faqItems = document.querySelectorAll('.faq-item');
    const searchInput = document.getElementById('faq-search');
    const noResults = document.getElementById('no-faqs-found');

    // Toggle de Acordeón
    faqItems.forEach(item => {
      const header = item.querySelector('.faq-header');
      const content = item.querySelector('.faq-content');
      const arrow = item.querySelector('.fa-chevron-down');

      header.addEventListener('click', () => {
        const isHidden = content.classList.contains('hidden');

        // Cerrar otros acordeones si se prefiere comportamiento exclusivo
        faqItems.forEach(otherItem => {
          otherItem.querySelector('.faq-content').classList.add('hidden');
          otherItem.querySelector('.fa-chevron-down').classList.remove('rotate-180');
        });

        if (isHidden) {
          content.classList.remove('hidden');
          arrow.classList.add('rotate-180');
        }
      });
    });

    // Filtro de Búsqueda en Vivo
    if (searchInput) {
      searchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();
        let matchCount = 0;

        faqItems.forEach(item => {
          const text = (item.innerText + ' ' + (item.getAttribute('data-keywords') || '')).toLowerCase();
          if (text.includes(query)) {
            item.classList.remove('hidden');
            matchCount++;
          } else {
            item.classList.add('hidden');
          }
        });

        if (matchCount === 0) {
          noResults.classList.remove('hidden');
        } else {
          noResults.classList.add('hidden');
        }
      });
    }
  });
</script>
@endpush
