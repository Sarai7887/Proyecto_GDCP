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
        <div class="p-7 rounded-3xl bg-arena-50 border border-slate-200/80 shadow-sm flex items-start gap-4">
          <div class="w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-phone"></i>
          </div>
          <div class="space-y-1">
            <h3 class="text-base font-bold text-slate-800">Línea de Atención Telefónica</h3>
            <p class="text-sm text-slate-600 leading-relaxed">Atención en recepción y dudas generales.</p>
            <a href="tel:3320002300" class="inline-block text-base font-bold text-calma-600 hover:text-calma-700 transition pt-1">
              +52 (33) 2000-2300
            </a>
            <span class="block text-sm text-slate-500 mt-1">Lun - Vie: 08:00 - 20:00 hrs</span>
          </div>
        </div>

        <!-- Canal 2: WhatsApp -->
        <div class="p-7 rounded-3xl bg-arena-50 border border-slate-200/80 shadow-sm flex items-start gap-4">
          <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-brands fa-whatsapp"></i>
          </div>
          <div class="space-y-1">
            <h3 class="text-base font-bold text-slate-800">WhatsApp de Orientación</h3>
            <p class="text-sm text-slate-600 leading-relaxed">Respuestas rápidas sobre disponibilidad.</p>
            <a href="https://wa.me/523320002300" target="_blank" rel="noopener noreferrer" class="inline-block text-base font-bold text-emerald-600 hover:text-emerald-700 transition pt-1">
              +52 (33) 2000-2300
            </a>
            <span class="block text-sm text-slate-500 mt-1">Mensajes 24/7 (respuesta en horario hábil)</span>
          </div>
        </div>

        <!-- Canal 3: Correo Electrónico -->
        <div class="p-7 rounded-3xl bg-arena-50 border border-slate-200/80 shadow-sm flex items-start gap-4">
          <div class="w-12 h-12 rounded-2xl bg-lavanda-100 text-lavanda-600 flex items-center justify-center text-xl shrink-0">
            <i class="fa-solid fa-envelope"></i>
          </div>
          <div class="space-y-1">
            <h3 class="text-base font-bold text-slate-800">Correo Electrónico</h3>
            <p class="text-sm text-slate-600 leading-relaxed">Consultas institucionales o convenios.</p>
            <a href="mailto:saludmental@cutonala.udg.mx" class="inline-block text-base font-bold text-lavanda-600 hover:text-lavanda-700 transition break-all pt-1">
              saludmental@cutonala.udg.mx
            </a>
            <span class="block text-sm text-slate-500 mt-1">Respuesta en menos de 24 horas</span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Sedes Físicas y Mapa -->
  <section class="py-16 bg-arena-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Información de Sede y Reseñas (5 columnas) -->
        <div class="lg:col-span-5 space-y-6">
          
          <!-- Sede Principal: CUTonalá -->
          <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center gap-3 mb-3">
              <span class="w-9 h-9 rounded-xl bg-calma-100 text-calma-600 flex items-center justify-center text-base font-bold shrink-0">
                <i class="fa-solid fa-graduation-cap"></i>
              </span>
              <h2 class="text-lg font-bold text-slate-800">CUTONALA - Centro Universitario de Tonalá</h2>
            </div>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-3">
              <i class="fa-solid fa-location-dot text-calma-500 mr-1.5"></i>
              Nuevo Periférico No. 555, Ejido San José Tatepozco, C.P. 45425, Tonalá, Jalisco, México (UDG)
            </p>
            <p class="text-sm text-slate-600 leading-relaxed mb-4">
              <i class="fa-regular fa-clock text-slate-400 mr-1.5"></i>
              Lunes a Viernes de 08:00 a 20:00 hrs | Sábados de 09:00 a 14:00 hrs
            </p>
            <div class="text-sm text-slate-600 leading-relaxed bg-slate-50 p-3.5 rounded-xl border border-slate-100">
              *Módulo de Consulta Externa y Atención Psicológica Integral. Estacionamiento general y accesos universales.
            </div>
          </div>

          <!-- Reseñas de Google en CUTonalá -->
          <div class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <div class="w-11 h-11 rounded-xl bg-slate-50 flex items-center justify-center text-xl text-blue-500 shrink-0">
                <i class="fa-brands fa-google"></i>
              </div>
              <div>
                <div class="flex items-center gap-2 text-sm">
                  <span class="font-extrabold text-slate-800">4.9</span>
                  <div class="flex text-amber-400 text-xs">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  </div>
                  <span class="text-slate-500 font-semibold">(+140 reseñas)</span>
                </div>
                <span class="text-sm text-slate-500 block">Ficha en Google Maps (CUTONALA - UDG)</span>
              </div>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query=CUTONALA+Centro+Universitario+de+Tonalá+-+UDG" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-calma-600 hover:text-calma-700 hover:underline flex items-center gap-1.5 shrink-0">
              <span>Ver reseñas</span>
              <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
            </a>
          </div>

        </div>

        <!-- Mapa Embebido Accesible (7 columnas) -->
        <div class="lg:col-span-7">
          <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between mb-3 px-2">
              <span class="text-sm font-bold text-slate-700 flex items-center gap-2">
                <i class="fa-solid fa-map-location-dot text-calma-500"></i>
                Ubicación en el Mapa
              </span>
              <span class="text-xs text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full font-bold uppercase tracking-wider">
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
        </div>

      </div>

    </div>
  </section>

@endsection
