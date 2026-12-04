<!-- Footer Principal y Canales de Apoyo Urgente -->
<footer class="bg-slate-900 text-slate-300 pt-16 pb-8 border-t-4 border-calma-500 mt-auto">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Cuadrícula Principal del Footer -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
      
      <!-- Columna 1: Identidad y Propósito -->
      <div class="space-y-4">
        <div class="flex items-center gap-2">
          <img src="{{ asset('img/logo.svg') }}" alt="MentalHealth & Care" class="h-10 w-auto brightness-0 invert">
        </div>
        <p class="text-sm text-slate-400 leading-relaxed">
          Un espacio seguro y ético enfocado en la salud mental, el acompañamiento psicológico y el bienestar integral de cada individuo y familia.
        </p>
        <div class="pt-2 flex items-center gap-3 text-slate-400">
          <a href="#" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-calma-500 hover:text-white flex items-center justify-center transition" aria-label="Facebook">
            <i class="fa-brands fa-facebook-f text-sm"></i>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-calma-500 hover:text-white flex items-center justify-center transition" aria-label="Instagram">
            <i class="fa-brands fa-instagram text-sm"></i>
          </a>
        </div>
      </div>

      <!-- Columna 2: Enlaces Rápidos -->
      <div>
        <h4 class="text-white font-bold text-base mb-4 tracking-wide flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-calma-400"></span>
          Explorar el Portal
        </h4>
        <ul class="space-y-2.5 text-sm">
          <li>
            <a href="{{ url('/') }}" class="hover:text-calma-300 transition flex items-center gap-2">
              <i class="fa-solid fa-angle-right text-xs text-calma-400"></i> Inicio
            </a>
          </li>
          <li>
            <a href="{{ url('/nosotros') }}" class="hover:text-calma-300 transition flex items-center gap-2">
              <i class="fa-solid fa-angle-right text-xs text-calma-400"></i> Quiénes Somos
            </a>
          </li>
          <li>
            <a href="{{ url('/servicios') }}" class="hover:text-calma-300 transition flex items-center gap-2">
              <i class="fa-solid fa-angle-right text-xs text-calma-400"></i> Servicios Terapéuticos
            </a>
          </li>
          <li>
            <a href="{{ url('/terapeutas') }}" class="hover:text-calma-300 transition flex items-center gap-2">
              <i class="fa-solid fa-angle-right text-xs text-calma-400"></i> Directorio de Especialistas
            </a>
          </li>
          <li>
            <a href="{{ url('/contacto') }}" class="hover:text-calma-300 transition flex items-center gap-2">
              <i class="fa-solid fa-angle-right text-xs text-calma-400"></i> Contacto y Sedes
            </a>
          </li>
          <li>
            <a href="{{ url('/guia-paciente') }}" class="hover:text-calma-300 transition flex items-center gap-2">
              <i class="fa-solid fa-angle-right text-xs text-calma-400"></i> Guía: Tu Primera Sesión
            </a>
          </li>
          <li>
            <a href="{{ url('/recursos') }}" class="hover:text-calma-300 transition flex items-center gap-2">
              <i class="fa-solid fa-angle-right text-xs text-calma-400"></i> Ejercicios & Recursos
            </a>
          </li>
          <li>
            <a href="{{ url('/preguntas') }}" class="hover:text-calma-300 transition flex items-center gap-2">
              <i class="fa-solid fa-angle-right text-xs text-calma-400"></i> Preguntas Frecuentes (FAQ)
            </a>
          </li>
        </ul>
      </div>

      <!-- Columna 3: Modalidades y Compromiso -->
      <div>
        <h4 class="text-white font-bold text-base mb-4 tracking-wide flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-calma-400"></span>
          Modalidades de Consulta
        </h4>
        <p class="text-sm text-slate-400 mb-4 leading-relaxed">
          Atención psicológica programada enfocada en tu bienestar integral con total flexibilidad y privacidad:
        </p>
        <div class="space-y-3">
          <div class="p-4 bg-slate-800/80 rounded-xl border border-slate-700/80">
            <span class="text-sm text-calma-300 font-semibold block flex items-center gap-1.5">
              <i class="fa-solid fa-video text-calma-400"></i> Consulta en Línea
            </span>
            <p class="text-sm text-slate-400 mt-1 leading-relaxed">Videollamadas privadas y cifradas desde la comodidad de tu hogar.</p>
          </div>

          <div class="p-4 bg-slate-800/80 rounded-xl border border-slate-700/80">
            <span class="text-sm text-salvia-300 font-semibold block flex items-center gap-1.5">
              <i class="fa-solid fa-location-dot text-salvia-400"></i> Consulta Presencial
            </span>
            <p class="text-sm text-slate-400 mt-1 leading-relaxed">Consultorios en CUTONALA - Centro Universitario de Tonalá (UDG).</p>
          </div>
        </div>
      </div>

      <!-- Columna 4: Atención & Confidencialidad -->
      <div>
        <h4 class="text-white font-bold text-base mb-4 tracking-wide flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-salvia-400"></span>
          Atención y Contacto
        </h4>
        <ul class="space-y-3.5 text-sm text-slate-300">
          <li class="flex items-start gap-2.5">
            <i class="fa-solid fa-clock text-calma-400 mt-1"></i>
            <div>
              <span class="font-semibold block text-white text-sm">Horarios de Consultorio:</span>
              <span class="text-sm text-slate-400">Lunes a Viernes: 08:00 - 20:00 hrs</span>
              <span class="text-sm text-slate-400 block">Sábados: 09:00 - 15:00 hrs</span>
            </div>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fa-solid fa-envelope text-calma-400 mt-1"></i>
            <div>
              <span class="font-semibold block text-white text-sm">Correo Electrónico:</span>
              <a href="mailto:soporte@mentalhealthcare.com" class="text-sm text-slate-400 hover:text-white transition">
                soporte@mentalhealthcare.com
              </a>
            </div>
          </li>
          <li class="flex items-start gap-2.5">
            <i class="fa-solid fa-user-shield text-salvia-400 mt-1"></i>
            <div>
              <span class="font-semibold block text-white text-sm">Confidencialidad Médica:</span>
              <span class="text-sm text-slate-400 leading-relaxed block">
                Sesiones bajo secreto profesional y cifrado de datos clínicos.
              </span>
            </div>
          </li>
        </ul>
      </div>

    </div>

    <!-- Barra Inferior de Derechos y Aviso Legal -->
    <div class="pt-8 border-t border-slate-800 text-sm text-slate-400 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
      <div>
        <p>&copy; {{ date('Y') }} <strong>MentalHealth & Care</strong>. Todos los derechos reservados. Desarrollado con vocación para el cuidado de la salud mental.</p>
        <p class="text-sm text-slate-500 mt-1 leading-relaxed">Este portal es un entorno seguro de orientación y consulta terapéutica. No sustituye la intervención médica en salas de urgencias hospitalarias.</p>
      </div>

      <div class="flex items-center gap-6 shrink-0">
        <a href="{{ url('/politicas') }}" class="hover:text-calma-300 transition underline underline-offset-4 text-sm">
          Aviso de Privacidad & NOM de Salud
        </a>
        <a href="{{ url('/preguntas') }}" class="hover:text-calma-300 transition underline underline-offset-4 text-sm">
          Términos de Servicio
        </a>
      </div>
    </div>

  </div>
</footer>
