<!-- Header y Barra de Navegación Principal -->
<header class="bg-white/95 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50 shadow-sm transition-all duration-300">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-20">
      
      <!-- Logo de la Plataforma -->
      <a href="{{ url('/') }}" class="flex items-center gap-3 group focus:outline-none" aria-label="MentalHealth & Care Inicio">
        <img src="{{ asset('img/logo.svg') }}" alt="MentalHealth & Care" class="h-12 w-auto transition-transform duration-300 group-hover:scale-105">
      </a>

      <!-- Menú de Navegación Escritorio -->
      <nav class="hidden lg:flex items-center gap-6 xl:gap-8" aria-label="Navegación Principal">
        <a href="{{ url('/') }}" 
           class="text-sm font-semibold tracking-wide transition-colors duration-200 py-2 border-b-2 {{ Request::is('/') ? 'text-calma-600 border-calma-600' : 'text-slate-600 hover:text-calma-600 border-transparent' }}">
          INICIO
        </a>

        <a href="{{ url('/servicios') }}" 
           class="text-sm font-semibold tracking-wide transition-colors duration-200 py-2 border-b-2 {{ Request::is('servicios') || Request::is('especialidades') ? 'text-calma-600 border-calma-600' : 'text-slate-600 hover:text-calma-600 border-transparent' }}">
          SERVICIOS
        </a>

        <a href="{{ url('/terapeutas') }}" 
           class="text-sm font-semibold tracking-wide transition-colors duration-200 py-2 border-b-2 {{ Request::is('terapeutas') || Request::is('equipo') ? 'text-calma-600 border-calma-600' : 'text-slate-600 hover:text-calma-600 border-transparent' }}">
          ESPECIALISTAS
        </a>

        <a href="{{ url('/guia-paciente') }}" 
           class="text-sm font-semibold tracking-wide transition-colors duration-200 py-2 border-b-2 {{ Request::is('guia-paciente') || Request::is('primer-paso') ? 'text-calma-600 border-calma-600' : 'text-slate-600 hover:text-calma-600 border-transparent' }}">
          GUÍA DEL PACIENTE
        </a>

        <a href="{{ url('/recursos') }}" 
           class="text-sm font-semibold tracking-wide transition-colors duration-200 py-2 border-b-2 {{ Request::is('recursos') || Request::is('blog') ? 'text-calma-600 border-calma-600' : 'text-slate-600 hover:text-calma-600 border-transparent' }}">
          RECURSOS & CALMA
        </a>

        <a href="{{ url('/preguntas') }}" 
           class="text-sm font-semibold tracking-wide transition-colors duration-200 py-2 border-b-2 {{ Request::is('preguntas') || Request::is('faqs') ? 'text-calma-600 border-calma-600' : 'text-slate-600 hover:text-calma-600 border-transparent' }}">
          FAQS
        </a>

        <a href="{{ url('/contacto') }}" 
           class="text-sm font-semibold tracking-wide transition-colors duration-200 py-2 border-b-2 {{ Request::is('contacto') ? 'text-calma-600 border-calma-600' : 'text-slate-600 hover:text-calma-600 border-transparent' }}">
          CONTACTO
        </a>
      </nav>

      <!-- Botón de Llamada a la Acción (CTA) para Citas -->
      <div class="hidden lg:flex items-center">
        <a href="{{ url('/citas') }}" 
           class="inline-flex items-center gap-2 bg-calma-500 hover:bg-calma-600 text-white font-semibold text-sm px-4 py-2 rounded-full shadow-sm hover:shadow transition-all duration-200 whitespace-nowrap">
          <i class="fa-regular fa-calendar-check text-xs"></i>
          <span>Consultar</span>
        </a>
      </div>

      <!-- Botón Hamburguesa Móvil -->
      <div class="flex lg:hidden items-center">
        <button id="mobile-menu-btn" type="button" aria-expanded="false" aria-label="Abrir menú de navegación"
                class="p-2 rounded-xl text-slate-600 hover:text-calma-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-calma-500 transition">
          <svg id="menu-icon-open" class="h-6 w-6 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg id="menu-icon-close" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

    </div>
  </div>

  <!-- Menú Desplegable Responsivo para Dispositivos Móviles -->
  <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-100 bg-white/95 px-4 pt-3 pb-6 space-y-2 shadow-xl animate-fade-in">
    <a href="{{ url('/') }}" 
       class="block px-3 py-2.5 rounded-xl text-base font-semibold {{ Request::is('/') ? 'bg-calma-50 text-calma-600' : 'text-slate-700 hover:bg-slate-50' }}">
      <i class="fa-solid fa-house w-6 text-calma-500"></i> Inicio
    </a>

    <a href="{{ url('/servicios') }}" 
       class="block px-3 py-2.5 rounded-xl text-base font-semibold {{ Request::is('servicios') || Request::is('especialidades') ? 'bg-calma-50 text-calma-600' : 'text-slate-700 hover:bg-slate-50' }}">
      <i class="fa-solid fa-hands-holding-child w-6 text-calma-500"></i> Servicios Terapéuticos
    </a>

    <a href="{{ url('/terapeutas') }}" 
       class="block px-3 py-2.5 rounded-xl text-base font-semibold {{ Request::is('terapeutas') || Request::is('equipo') ? 'bg-calma-50 text-calma-600' : 'text-slate-700 hover:bg-slate-50' }}">
      <i class="fa-solid fa-user-doctor w-6 text-calma-500"></i> Directorio de Especialistas
    </a>

    <a href="{{ url('/guia-paciente') }}" 
       class="block px-3 py-2.5 rounded-xl text-base font-semibold {{ Request::is('guia-paciente') || Request::is('primer-paso') ? 'bg-calma-50 text-calma-600' : 'text-slate-700 hover:bg-slate-50' }}">
      <i class="fa-solid fa-compass w-6 text-calma-500"></i> Guía del Paciente (1° Sesión)
    </a>

    <a href="{{ url('/recursos') }}" 
       class="block px-3 py-2.5 rounded-xl text-base font-semibold {{ Request::is('recursos') || Request::is('blog') ? 'bg-calma-50 text-calma-600' : 'text-slate-700 hover:bg-slate-50' }}">
      <i class="fa-solid fa-spa w-6 text-calma-500"></i> Recursos & Ejercicios de Calma
    </a>

    <a href="{{ url('/preguntas') }}" 
       class="block px-3 py-2.5 rounded-xl text-base font-semibold {{ Request::is('preguntas') || Request::is('faqs') ? 'bg-calma-50 text-calma-600' : 'text-slate-700 hover:bg-slate-50' }}">
      <i class="fa-solid fa-circle-question w-6 text-calma-500"></i> Preguntas Frecuentes
    </a>

    <a href="{{ url('/contacto') }}" 
       class="block px-3 py-2.5 rounded-xl text-base font-semibold {{ Request::is('contacto') ? 'bg-calma-50 text-calma-600' : 'text-slate-700 hover:bg-slate-50' }}">
      <i class="fa-solid fa-envelope w-6 text-calma-500"></i> Contacto y Clínicas
    </a>

    <div class="pt-4 border-t border-slate-100">
      <a href="{{ url('/citas') }}" 
         class="w-full text-center bg-calma-500 hover:bg-calma-600 text-white font-semibold text-sm py-2.5 rounded-xl shadow-sm transition block">
        <i class="fa-regular fa-calendar-check mr-2"></i> Consultar
      </a>
    </div>
  </div>
</header>
