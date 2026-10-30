@extends('layouts.app')

@section('title', 'MentalHealth & Care - Contacto, Sedes y Línea de Apoyo')

@section('content')

  <!-- Cabecera -->
  <section class="bg-gradient-to-b from-calma-50 to-white py-14 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
      <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
        Estamos Aquí para Orientarte
      </span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 mt-3 mb-4">
        Contacto y Sedes de Atención
      </h1>
      <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
        Comunícate con nuestro equipo de atención o visítanos en nuestro módulo de atención psicológica en CUTONALA - UDG.
      </p>
    </div>
  </section>

  <!-- Sección de Contacto: Canales Rápidos -->
  <section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Canal 1: Teléfono -->
        <div class="p-6 rounded-3xl bg-arena-50 border border-slate-200/80 shadow-sm flex items-start gap-4">
          <div class="w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-phone"></i>
          </div>
          <div>
            <h3 class="text-sm font-bold text-slate-800">Línea de Atención Telefónica</h3>
            <p class="text-xs text-slate-500 mb-2">Atención en recepción y dudas generales.</p>
            <a href="tel:3320002300" class="text-sm font-bold text-calma-600 hover:text-calma-700 transition">
              +52 (33) 2000-2300
            </a>
            <span class="block text-[11px] text-slate-400 mt-1">Lun - Vie: 08:00 - 20:00 hrs</span>
          </div>
        </div>

        <!-- Canal 2: WhatsApp -->
        <div class="p-6 rounded-3xl bg-arena-50 border border-slate-200/80 shadow-sm flex items-start gap-4">
          <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-brands fa-whatsapp"></i>
          </div>
          <div>
            <h3 class="text-sm font-bold text-slate-800">WhatsApp de Orientación</h3>
            <p class="text-xs text-slate-500 mb-2">Respuestas rápidas sobre disponibilidad.</p>
            <a href="https://wa.me/523320002300" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-emerald-600 hover:text-emerald-700 transition">
              +52 (33) 2000-2300
            </a>
            <span class="block text-[11px] text-slate-400 mt-1">Mensajes 24/7 (respuesta en horario hábil)</span>
          </div>
        </div>

        <!-- Canal 3: Correo Electrónico -->
        <div class="p-6 rounded-3xl bg-arena-50 border border-slate-200/80 shadow-sm flex items-start gap-4">
          <div class="w-12 h-12 rounded-2xl bg-lavanda-100 text-lavanda-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-envelope"></i>
          </div>
          <div>
            <h3 class="text-sm font-bold text-slate-800">Correo Electrónico</h3>
            <p class="text-xs text-slate-500 mb-2">Consultas institucionales o convenios.</p>
            <a href="mailto:saludmental@cutonala.udg.mx" class="text-sm font-bold text-lavanda-600 hover:text-lavanda-700 transition break-all">
              saludmental@cutonala.udg.mx
            </a>
            <span class="block text-[11px] text-slate-400 mt-1">Respuesta en menos de 24 horas</span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Formulario de Contacto y Sedes -->
  <section class="py-16 bg-arena-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Formulario (7 columnas) -->
        <div class="lg:col-span-7 bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-sm">
          <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900 mb-1">Envíanos un Mensaje</h2>
            <p class="text-xs sm:text-sm text-slate-600">
              Escríbenos para cualquier duda respecto a nuestras terapias, horarios o costos.
            </p>
          </div>

          <!-- Mensaje de confirmación del formulario -->
          <div id="contact-success-msg" class="hidden mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-emerald-600 text-lg mt-0.5"></i>
            <div>
              <strong>¡Mensaje enviado con éxito!</strong>
              <p class="mt-0.5 text-xs text-emerald-700">Uno de nuestros coordinadores clínicos se pondrá en contacto contigo a la brevedad.</p>
            </div>
          </div>

          <form id="contact-form" onsubmit="event.preventDefault(); submitContact();" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="c-nombre" class="block text-xs font-bold text-slate-700 mb-1">Nombre Completo *</label>
                <input type="text" id="c-nombre" required placeholder="Tu nombre" 
                       class="w-full text-xs sm:text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
              </div>

              <div>
                <label for="c-email" class="block text-xs font-bold text-slate-700 mb-1">Correo Electrónico *</label>
                <input type="email" id="c-email" required placeholder="tu.correo@ejemplo.com" 
                       class="w-full text-xs sm:text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="c-telefono" class="block text-xs font-bold text-slate-700 mb-1">Teléfono o WhatsApp</label>
                <input type="tel" id="c-telefono" placeholder="33 1234 5678" 
                       class="w-full text-xs sm:text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
              </div>

              <div>
                <label for="c-asunto" class="block text-xs font-bold text-slate-700 mb-1">Tipo de Consulta *</label>
                <select id="c-asunto" required class="w-full text-xs sm:text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
                  <option value="Informes de Terapia">Informes de Terapia</option>
                  <option value="Dudas sobre Modalidad Online">Dudas sobre Modalidad En Línea</option>
                  <option value="Consulta Psiquiátrica">Consulta Psiquiátrica</option>
                  <option value="Talleres y Grupos">Talleres y Grupos de Apoyo</option>
                  <option value="Otro motivo">Otro motivo</option>
                </select>
              </div>
            </div>

            <div>
              <label for="c-mensaje" class="block text-xs font-bold text-slate-700 mb-1">Mensaje *</label>
              <textarea id="c-mensaje" required rows="4" placeholder="¿En qué podemos orientarte?" 
                        class="w-full text-xs sm:text-sm bg-arena-50 border border-slate-200 rounded-xl p-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500"></textarea>
            </div>

            <div class="pt-2">
              <button type="submit" 
                      class="bg-calma-500 hover:bg-calma-600 text-white font-bold text-sm px-8 py-3 rounded-xl shadow-md transition duration-200 flex items-center justify-center gap-2">
                <i class="fa-regular fa-paper-plane"></i>
                <span>Enviar Consulta</span>
              </button>
            </div>
          </form>
        </div>

        <!-- Sedes Físicas y Mapa (5 columnas) -->
        <div class="lg:col-span-5 space-y-6">
          
          <!-- Sede Principal: CUTonalá -->
          <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center gap-3 mb-2">
              <span class="w-8 h-8 rounded-xl bg-calma-100 text-calma-600 flex items-center justify-center text-sm font-bold">
                <i class="fa-solid fa-graduation-cap"></i>
              </span>
              <h3 class="text-base font-bold text-slate-800">CUTONALA - Centro Universitario de Tonalá</h3>
            </div>
            <p class="text-xs text-slate-600 mb-2">
              <i class="fa-solid fa-location-dot text-calma-500 mr-1.5"></i>
              Nuevo Periférico No. 555, Ejido San José Tatepozco, C.P. 45425, Tonalá, Jalisco, México (UDG)
            </p>
            <p class="text-xs text-slate-500 mb-3">
              <i class="fa-regular fa-clock text-slate-400 mr-1.5"></i>
              Lunes a Viernes de 08:00 a 20:00 hrs | Sábados de 09:00 a 14:00 hrs
            </p>
            <div class="text-[11px] text-slate-500 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
              *Módulo de Consulta Externa y Atención Psicológica Integral. Estacionamiento general y accesos universales.
            </div>
          </div>

          <!-- Mapa Embebido Accesible -->
          <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between mb-3 px-2">
              <span class="text-xs font-bold text-slate-700 flex items-center gap-2">
                <i class="fa-solid fa-map-location-dot text-calma-500"></i>
                Ubicación en el Mapa
              </span>
              <span class="text-[11px] text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full font-semibold">
                CUTONALA - UDG
              </span>
            </div>
            <div class="rounded-2xl overflow-hidden border border-slate-200 aspect-video w-full bg-slate-100 min-h-[300px]">
              <iframe 
                title="Ubicación CUTONALA Centro Universitario de Tonalá - UDG"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14942.09419101281!2d-103.23891085871936!3d20.566666395509127!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842f4b24202abe73%3A0xd33161e2e4345862!2sCUTONALA%20Centro%20Universitario%20de%20Tonal%C3%A1%20-%20UDG!5e0!3m2!1ses!2smx!4v1793403439718!5m2!1ses!2smx" 
                class="w-full h-full border-0" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="strict-origin-when-cross-origin">
              </iframe>
            </div>
          </div>

          <!-- Reseñas de Google en CUTonalá -->
          <div class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-lg text-blue-500">
                <i class="fa-brands fa-google"></i>
              </div>
              <div>
                <div class="flex items-center gap-1.5 text-xs">
                  <span class="font-extrabold text-slate-800">4.9</span>
                  <div class="flex text-amber-400 text-[11px]">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  </div>
                  <span class="text-slate-400 font-semibold">(+140 reseñas)</span>
                </div>
                <span class="text-[11px] text-slate-500 block">Ficha en Google Maps (CUTONALA - UDG)</span>
              </div>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query=CUTONALA+Centro+Universitario+de+Tonalá+-+UDG" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-calma-600 hover:text-calma-700 hover:underline flex items-center gap-1">
              <span>Ver reseñas</span>
              <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
            </a>
          </div>

        </div>

      </div>

    </div>
  </section>

@endsection

@push('scripts')
<script>
  function submitContact() {
    document.getElementById('contact-form').reset();
    const successMsg = document.getElementById('contact-success-msg');
    successMsg.classList.remove('hidden');
    window.scrollTo({ top: 300, behavior: 'smooth' });
  }
</script>
@endpush
