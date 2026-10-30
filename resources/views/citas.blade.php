@extends('layouts.app')

@section('title', 'MentalHealth & Care - Agendar Sesión Terapéutica')

@section('content')

  <!-- Cabecera -->
  <section class="bg-gradient-to-b from-calma-50 to-white py-12 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
      <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
        Paso a Paso
      </span>
      <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3 mb-3">
        Agendar Consulta Terapéutica
      </h1>
      <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
        Elige tu motivo de consulta, modalidad y horario de mayor comodidad. Toda la información enviada se encuentra protegida bajo estricto secreto profesional.
      </p>
    </div>
  </section>

  <!-- Contenedor del Formulario y Resumen -->
  <section class="py-12 bg-arena-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
      
      <!-- CONTENEDOR 1: FORMULARIO DE AGENDAMIENTO -->
      <div id="booking-form-container" class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-6 sm:p-10">
        
        <form id="appointment-form" class="space-y-8" onsubmit="event.preventDefault(); processAppointment();">
          
          <!-- Paso 1: Motivo de Consulta y Especialidad -->
          <div>
            <div class="flex items-center gap-2 mb-4">
              <span class="w-7 h-7 rounded-full bg-calma-500 text-white text-xs font-bold flex items-center justify-center">1</span>
              <h2 class="text-lg font-bold text-slate-800">Motivo de Consulta o Servicio</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
              <label class="cursor-pointer border border-slate-200 rounded-2xl p-3.5 hover:border-calma-500 transition has-[:checked]:border-calma-500 has-[:checked]:bg-calma-50/50 flex items-start gap-3">
                <input type="radio" name="motivo" value="Terapia Individual (Ansiedad/Estrés)" class="mt-1 text-calma-500 focus:ring-calma-500" checked>
                <div>
                  <span class="text-xs font-bold text-slate-800 block">Terapia Individual</span>
                  <span class="text-[11px] text-slate-500">Ansiedad, depresión, desarrollo personal</span>
                </div>
              </label>

              <label class="cursor-pointer border border-slate-200 rounded-2xl p-3.5 hover:border-calma-500 transition has-[:checked]:border-calma-500 has-[:checked]:bg-calma-50/50 flex items-start gap-3">
                <input type="radio" name="motivo" value="Terapia de Pareja" class="mt-1 text-calma-500 focus:ring-calma-500">
                <div>
                  <span class="text-xs font-bold text-slate-800 block">Terapia de Pareja</span>
                  <span class="text-[11px] text-slate-500">Comunicación, acuerdos, conflictos</span>
                </div>
              </label>

              <label class="cursor-pointer border border-slate-200 rounded-2xl p-3.5 hover:border-calma-500 transition has-[:checked]:border-calma-500 has-[:checked]:bg-calma-50/50 flex items-start gap-3">
                <input type="radio" name="motivo" value="Terapia Infantil y Adolescente" class="mt-1 text-calma-500 focus:ring-calma-500">
                <div>
                  <span class="text-xs font-bold text-slate-800 block">Infantil y Adolescentes</span>
                  <span class="text-[11px] text-slate-500">Emociones, escuela, conducta</span>
                </div>
              </label>

              <label class="cursor-pointer border border-slate-200 rounded-2xl p-3.5 hover:border-calma-500 transition has-[:checked]:border-calma-500 has-[:checked]:bg-calma-50/50 flex items-start gap-3">
                <input type="radio" name="motivo" value="Evaluación Psiquiátrica Médica" class="mt-1 text-calma-500 focus:ring-calma-500">
                <div>
                  <span class="text-xs font-bold text-slate-800 block">Psiquiatría y Salud Integral</span>
                  <span class="text-[11px] text-slate-500">Diagnóstico médico y farmacológico</span>
                </div>
              </label>

              <label class="cursor-pointer border border-slate-200 rounded-2xl p-3.5 hover:border-calma-500 transition has-[:checked]:border-calma-500 has-[:checked]:bg-calma-50/50 flex items-start gap-3">
                <input type="radio" name="motivo" value="Acompañamiento en Duelo" class="mt-1 text-calma-500 focus:ring-calma-500">
                <div>
                  <span class="text-xs font-bold text-slate-800 block">Acompañamiento en Duelo</span>
                  <span class="text-[11px] text-slate-500">Pérdidas afectivas y transiciones</span>
                </div>
              </label>

              <label class="cursor-pointer border border-slate-200 rounded-2xl p-3.5 hover:border-calma-500 transition has-[:checked]:border-calma-500 has-[:checked]:bg-calma-50/50 flex items-start gap-3">
                <input type="radio" name="motivo" value="Primer Paso / Asignación por Perfil" class="mt-1 text-calma-500 focus:ring-calma-500">
                <div>
                  <span class="text-xs font-bold text-slate-800 block">Orientación Inicial</span>
                  <span class="text-[11px] text-slate-500">Quiero que el centro me asigne</span>
                </div>
              </label>
            </div>
          </div>

          <!-- Paso 2: Terapeuta y Modalidad -->
          <div>
            <div class="flex items-center gap-2 mb-4">
              <span class="w-7 h-7 rounded-full bg-calma-500 text-white text-xs font-bold flex items-center justify-center">2</span>
              <h2 class="text-lg font-bold text-slate-800">Especialista y Modalidad</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="terapeuta-select" class="block text-xs font-bold text-slate-700 mb-1">
                  Especialista de Preferencia:
                </label>
                <select id="terapeuta-select" required class="w-full text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
                  <option value="Cualquiera disponible (Asignación Óptima)">Cualquiera disponible (Asignación Óptima por Perfil)</option>
                  <option value="Dra. María Fernández (TCC y Ansiedad)">Dra. María Fernández (TCC y Ansiedad)</option>
                  <option value="Lic. Carlos Gómez (Pareja y Familia)">Lic. Carlos Gómez (Pareja y Familia)</option>
                  <option value="Dra. Sofía Valenzuela (Psiquiatría)">Dra. Sofía Valenzuela (Psiquiatría)</option>
                  <option value="Mtro. Alejandro Morales (Neuropsicología y ACT)">Mtro. Alejandro Morales (Neuropsicología y ACT)</option>
                  <option value="Lic. Elena Rivas (Infantil y Juvenil)">Lic. Elena Rivas (Infantil y Juvenil)</option>
                </select>
              </div>

              <div>
                <label for="modalidad-select" class="block text-xs font-bold text-slate-700 mb-1">
                  Modalidad de Consulta:
                </label>
                <select id="modalidad-select" required class="w-full text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
                  <option value="En Línea (Videollamada Cifrada 1 a 1)">En Línea (Videollamada Privada y Cifrada)</option>
                  <option value="Presencial - CUTONALA (Centro Universitario de Tonalá - UDG)">Presencial - CUTONALA (Centro Universitario de Tonalá - UDG)</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Paso 3: Fecha y Horario -->
          <div>
            <div class="flex items-center gap-2 mb-4">
              <span class="w-7 h-7 rounded-full bg-calma-500 text-white text-xs font-bold flex items-center justify-center">3</span>
              <h2 class="text-lg font-bold text-slate-800">Fecha y Horario Deseado</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="fecha-cita" class="block text-xs font-bold text-slate-700 mb-1">
                  Fecha Tentativa:
                </label>
                <input type="date" id="fecha-cita" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                       class="w-full text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
              </div>

              <div>
                <label for="horario-select" class="block text-xs font-bold text-slate-700 mb-1">
                  Horario de Preferencia:
                </label>
                <select id="horario-select" required class="w-full text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
                  <option value="09:00 hrs">09:00 AM (Mañana)</option>
                  <option value="11:00 hrs">11:00 AM (Mañana)</option>
                  <option value="13:00 hrs">01:00 PM (Mediodía)</option>
                  <option value="16:00 hrs">04:00 PM (Tarde)</option>
                  <option value="18:00 hrs">06:00 PM (Tarde)</option>
                  <option value="19:30 hrs">07:30 PM (Vespertino)</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Paso 4: Datos del Paciente -->
          <div>
            <div class="flex items-center gap-2 mb-4">
              <span class="w-7 h-7 rounded-full bg-calma-500 text-white text-xs font-bold flex items-center justify-center">4</span>
              <h2 class="text-lg font-bold text-slate-800">Tus Datos de Contacto</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
              <div>
                <label for="paciente-nombre" class="block text-xs font-bold text-slate-700 mb-1">
                  Nombre Completo:
                </label>
                <input type="text" id="paciente-nombre" required placeholder="Ej. Ana Sofía Martínez"
                       class="w-full text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
              </div>

              <div>
                <label for="paciente-email" class="block text-xs font-bold text-slate-700 mb-1">
                  Correo Electrónico (para confirmación):
                </label>
                <input type="email" id="paciente-email" required placeholder="tu.correo@ejemplo.com"
                       class="w-full text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
              </div>

              <div>
                <label for="paciente-telefono" class="block text-xs font-bold text-slate-700 mb-1">
                  Teléfono / WhatsApp:
                </label>
                <input type="tel" id="paciente-telefono" required placeholder="Ej. 55 1234 5678"
                       class="w-full text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
              </div>

              <div>
                <label for="paciente-edad" class="block text-xs font-bold text-slate-700 mb-1">
                  Edad del Paciente:
                </label>
                <input type="number" id="paciente-edad" required min="5" max="110" placeholder="Ej. 28"
                       class="w-full text-sm bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
              </div>
            </div>

            <div>
              <label for="paciente-notas" class="block text-xs font-bold text-slate-700 mb-1">
                ¿Hay algo breve que desees compartir antes de tu sesión? (Opcional):
              </label>
              <textarea id="paciente-notas" rows="2" placeholder="Ej. Me siento abrumado en mi trabajo y me cuesta conciliar el sueño..."
                        class="w-full text-sm bg-arena-50 border border-slate-200 rounded-xl p-3 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500"></textarea>
            </div>
          </div>

          <!-- Consentimiento y Confidencialidad -->
          <div class="p-4 bg-salvia-50/60 rounded-2xl border border-salvia-200">
            <label class="flex items-start gap-3 cursor-pointer">
              <input type="checkbox" id="check-privacidad" required class="mt-1 text-salvia-600 focus:ring-salvia-500 rounded">
              <span class="text-xs text-slate-700 leading-relaxed">
                Acepto los términos de confidencialidad y el aviso de privacidad conforme a las normas éticas y de salud mental. Entiendo que toda mi información está resguardada bajo secreto profesional.
              </span>
            </label>
          </div>

          <!-- Botón de Envío -->
          <div class="text-center pt-2">
            <button type="submit" 
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-calma-500 hover:bg-calma-600 text-white font-bold text-base px-10 py-3.5 rounded-2xl shadow-lg transition duration-200 transform hover:-translate-y-0.5">
              <i class="fa-solid fa-check"></i>
              <span>Confirmar y Generar Folio de Cita</span>
            </button>
            <p class="text-[11px] text-slate-400 mt-2">
              <i class="fa-solid fa-lock text-slate-400 mr-1"></i> Formulario cifrado con tecnología SSL de 256 bits.
            </p>
          </div>

        </form>

      </div>

      <!-- CONTENEDOR 2: COMPROBANTE Y FOLIO DE CITA GENERADO (Oculto inicialmente) -->
      <div id="booking-confirmation-container" class="hidden bg-white rounded-3xl shadow-xl border border-calma-200 p-6 sm:p-10 animate-fade-in">
        
        <div class="text-center pb-6 border-b border-slate-100">
          <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 text-3xl flex items-center justify-center mx-auto mb-3 shadow-inner">
            <i class="fa-solid fa-circle-check"></i>
          </div>
          <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">
            Cita Reservada con Éxito
          </span>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
            ¡Tu consulta ha quedado registrada!
          </h2>
          <p class="text-slate-600 text-sm mt-1">
            Hemos generado tu resumen de cita y enviado las instrucciones de acceso a tu correo.
          </p>
        </div>

        <!-- Tarjeta de Resumen con Folio -->
        <div class="my-6 p-6 rounded-2xl bg-gradient-to-br from-calma-50/70 to-salvia-50/70 border border-calma-200/80 space-y-4">
          <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 pb-3 border-b border-calma-200/60">
            <div>
              <span class="text-[11px] text-slate-500 uppercase tracking-wider font-bold block">Folio de Atención:</span>
              <span id="summary-folio" class="text-xl font-mono font-extrabold text-calma-700">MHC-2026-0000</span>
            </div>
            <div class="text-right">
              <span class="text-[11px] text-slate-500 uppercase tracking-wider font-bold block">Estado:</span>
              <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-100/80 px-2.5 py-0.5 rounded-full">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Confirmada
              </span>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
              <span class="text-slate-500 font-semibold block">Paciente:</span>
              <span id="summary-nombre" class="font-bold text-slate-800 text-sm">-</span>
            </div>

            <div>
              <span class="text-slate-500 font-semibold block">Servicio / Motivo:</span>
              <span id="summary-motivo" class="font-bold text-slate-800 text-sm">-</span>
            </div>

            <div>
              <span class="text-slate-500 font-semibold block">Terapeuta Asignado:</span>
              <span id="summary-terapeuta" class="font-bold text-slate-800 text-sm">-</span>
            </div>

            <div>
              <span class="text-slate-500 font-semibold block">Fecha y Hora:</span>
              <span id="summary-fecha" class="font-bold text-slate-800 text-sm">-</span>
            </div>

            <div class="sm:col-span-2">
              <span class="text-slate-500 font-semibold block">Modalidad & Acceso:</span>
              <span id="summary-modalidad" class="font-bold text-calma-700 text-sm">-</span>
            </div>
          </div>
        </div>

        <!-- Instrucciones y Recomendaciones -->
        <div class="p-4 bg-arena-50 rounded-2xl border border-slate-200 text-xs text-slate-600 space-y-2 mb-6">
          <div class="font-bold text-slate-800 flex items-center gap-1.5">
            <i class="fa-solid fa-circle-info text-calma-500"></i>
            <span>Instrucciones para tu sesión:</span>
          </div>
          <p>• Si elegiste modalidad <strong>En Línea</strong>, 15 minutos antes de la hora recibirás el enlace privado de videollamada cifrada a tu WhatsApp y correo.</p>
          <p>• Si elegiste modalidad <strong>Presencial</strong>, te sugerimos llegar 10 minutos antes a la recepción de la clínica con tu número de folio.</p>
          <p>• Recuerda que puedes reprogramar con hasta 24 horas de antelación sin ningún cargo.</p>
        </div>

        <!-- Botones de Acción Posterior -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
          <button onclick="window.print()" class="w-full sm:w-auto bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-print"></i>
            <span>Imprimir o Guardar Comprobante</span>
          </button>

          <button onclick="resetBookingView()" class="w-full sm:w-auto bg-calma-100 hover:bg-calma-200 text-calma-800 font-bold text-xs px-5 py-2.5 rounded-xl transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Agendar otra consulta</span>
          </button>

          <a href="{{ url('/') }}" class="w-full sm:w-auto text-slate-600 hover:text-calma-600 font-semibold text-xs py-2.5 px-4 transition text-center">
            Volver al Inicio
          </a>
        </div>

      </div>

    </div>
  </section>

@endsection

@push('scripts')
<script>
  // Prellenar parámetros si vienen en la URL
  document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const terapeutaParam = urlParams.get('terapeuta');
    const servicioParam = urlParams.get('servicio');

    if (terapeutaParam) {
      const select = document.getElementById('terapeuta-select');
      for (let option of select.options) {
        if (option.value.toLowerCase().includes(terapeutaParam.replace('-', ' '))) {
          option.selected = true;
          break;
        }
      }
    }
  });

  function processAppointment() {
    const nombre = document.getElementById('paciente-nombre').value.trim();
    const motivoRadio = document.querySelector('input[name="motivo"]:checked');
    const motivo = motivoRadio ? motivoRadio.value : 'Consulta General';
    const terapeuta = document.getElementById('terapeuta-select').value;
    const modalidad = document.getElementById('modalidad-select').value;
    const fecha = document.getElementById('fecha-cita').value;
    const horario = document.getElementById('horario-select').value;

    // Generar un Folio Único Simulado (ej. MHC-2026-8942)
    const randomDigits = Math.floor(1000 + Math.random() * 9000);
    const folio = 'MHC-2026-' + randomDigits;

    // Inyectar valores al resumen
    document.getElementById('summary-folio').textContent = folio;
    document.getElementById('summary-nombre').textContent = nombre;
    document.getElementById('summary-motivo').textContent = motivo;
    document.getElementById('summary-terapeuta').textContent = terapeuta;
    document.getElementById('summary-fecha').textContent = fecha + ' a las ' + horario;
    document.getElementById('summary-modalidad').textContent = modalidad;

    // Alternar vistas
    document.getElementById('booking-form-container').classList.add('hidden');
    document.getElementById('booking-confirmation-container').classList.remove('hidden');

    // Desplazar arriba suavemente
    window.scrollTo({ top: 120, behavior: 'smooth' });
  }

  function resetBookingView() {
    document.getElementById('appointment-form').reset();
    document.getElementById('booking-confirmation-container').classList.add('hidden');
    document.getElementById('booking-form-container').classList.remove('hidden');
    window.scrollTo({ top: 120, behavior: 'smooth' });
  }
</script>
@endpush
