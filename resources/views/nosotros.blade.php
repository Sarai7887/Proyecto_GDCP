@extends('layouts.app')

@section('title', 'MentalHealth & Care - Quiénes Somos y Filosofía Clínica')

@section('content')

  <!-- Cabecera de la Sección -->
  <section class="bg-gradient-to-b from-calma-50 to-white py-16 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
      <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3.5 py-1 rounded-full">
        Identidad Institucional
      </span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 mt-3 mb-4">
        Cuidado Emocional con Respaldo Científico y Calidez Humana
      </h1>
      <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
        Somos un centro interdisciplinario de salud mental y bienestar emocional comprometido en transformar la experiencia terapéutica en un proceso cercano, desestigmatizado y accesible para toda la comunidad.
      </p>
    </div>
  </section>

  <!-- Misión, Visión y Valores (Diseño Alternado Inspirado en Plataformas Clínicas Modernas) -->
  <section class="py-20 sm:py-28 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24 sm:space-y-32">
      
      <!-- ========================================== -->
      <!-- 1. NUESTRA MISIÓN (Texto Izquierda / Imagen Derecha) -->
      <!-- ========================================== -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
        
        <!-- Contenido Texto -->
        <div class="lg:col-span-6 space-y-6">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-calma-100 text-calma-700 text-xs font-bold uppercase tracking-wider">
            <i class="fa-solid fa-bullseye text-calma-500"></i>
            <span>Propósito y Compromiso</span>
          </div>

          <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight leading-tight">
            Nuestra Misión
          </h2>

          <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
            Facilitar el acceso a una psicoterapia ética, oportuna y personalizada, conectando a personas en momentos de vulnerabilidad con especialistas certificados bajo enfoques clínicos de eficacia comprobada.
          </p>

          <!-- Puntos Clave de la Misión -->
          <div class="pt-2 space-y-3.5">
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-calma-100 text-calma-600 flex items-center justify-center text-xs shrink-0 mt-0.5">
                <i class="fa-solid fa-check"></i>
              </div>
              <span class="text-base font-semibold text-slate-700">Acompañamiento clínico individualizado y oportuno</span>
            </div>

            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-calma-100 text-calma-600 flex items-center justify-center text-xs shrink-0 mt-0.5">
                <i class="fa-solid fa-check"></i>
              </div>
              <span class="text-base font-semibold text-slate-700">Especialistas con cédula profesional y certificación vigente</span>
            </div>

            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-calma-100 text-calma-600 flex items-center justify-center text-xs shrink-0 mt-0.5">
                <i class="fa-solid fa-check"></i>
              </div>
              <span class="text-base font-semibold text-slate-700">Enfoques de eficacia comprobada: TCC, Humanista y Sistémico</span>
            </div>
          </div>

          <div class="pt-4">
            <a href="{{ url('/servicios') }}" class="inline-flex items-center gap-2 text-calma-600 hover:text-calma-700 font-bold text-base group">
              <span>Explorar servicios y modalidades</span>
              <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
            </a>
          </div>
        </div>

        <!-- Imagen con Tarjeta Flotante Tipo Dashboard -->
        <div class="lg:col-span-6 relative">
          <!-- Fondo decorativo sutil -->
          <div class="absolute -top-8 -right-8 w-72 h-72 rounded-full bg-calma-100/50 blur-3xl pointer-events-none"></div>

          <div class="relative mx-auto max-w-lg lg:max-w-none">
            <!-- Imagen Principal -->
            <div class="overflow-hidden rounded-3xl shadow-xl border border-slate-200/80 bg-slate-100">
              <img src="https://images.unsplash.com/photo-1573497620053-ea5300f94f21?auto=format&fit=crop&w=1000&q=80" 
                   onerror="this.onerror=null; this.src='{{ asset('img/foto-inicio.jpg') }}';" 
                   alt="Sesión de psicoterapia cálida y profesional" 
                   class="w-full h-80 sm:h-96 lg:h-[420px] object-cover object-center transform hover:scale-105 transition duration-700">
            </div>

            <!-- Tarjeta Flotante (Dashboard Clínico estilo Ifeel) -->
            <div class="absolute -bottom-6 -left-4 sm:-bottom-8 sm:-left-8 w-72 sm:w-80 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-100 p-5">
              <!-- Barra superior con botones de ventana -->
              <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                <div class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                </div>
                <span class="text-xs font-mono text-slate-400 uppercase tracking-wider">Triage Clínico</span>
              </div>

              <!-- Contenido de la tarjeta -->
              <div class="space-y-3">
                <div>
                  <h4 class="text-sm font-bold text-slate-800">Evaluación de Bienestar</h4>
                  <div class="flex items-center gap-2 mt-1">
                    <span class="text-lg font-black text-calma-600">+1,200</span>
                    <span class="text-xs text-slate-500 font-medium">pacientes atendidos</span>
                  </div>
                </div>

                <!-- Mini barras comparativas -->
                <div class="bg-arena-50 p-3 rounded-xl border border-slate-100">
                  <div class="flex justify-between text-xs font-semibold text-slate-600 mb-1.5">
                    <span>Eficacia Terapéutica</span>
                    <span class="text-calma-600 font-bold">98.4%</span>
                  </div>
                  <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                    <div class="bg-gradient-to-r from-calma-500 to-salvia-500 h-full rounded-full" style="width: 98.4%"></div>
                  </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-500 font-medium pt-1">
                  <span class="flex items-center gap-1 text-emerald-600 font-bold">
                    <i class="fa-solid fa-clock"></i> Asignación &lt; 24 hrs
                  </span>
                  <span class="bg-calma-50 text-calma-700 px-2.5 py-0.5 rounded-md font-semibold">TCC / Humanista</span>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>


      <!-- ========================================== -->
      <!-- 2. NUESTRA VISIÓN (Imagen Izquierda / Texto Derecha) -->
      <!-- ========================================== -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
        
        <!-- Imagen con Tarjeta Flotante Tipo Dashboard (A la izquierda en escritorio) -->
        <div class="lg:col-span-6 relative order-2 lg:order-1">
          <!-- Fondo decorativo sutil -->
          <div class="absolute -bottom-8 -left-8 w-72 h-72 rounded-full bg-salvia-100/50 blur-3xl pointer-events-none"></div>

          <div class="relative mx-auto max-w-lg lg:max-w-none">
            <!-- Imagen Principal -->
            <div class="overflow-hidden rounded-3xl shadow-xl border border-slate-200/80 bg-slate-100">
              <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80" 
                   onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=80';" 
                   alt="Comunidad universitaria y bienestar colaborativo" 
                   class="w-full h-80 sm:h-96 lg:h-[420px] object-cover object-center transform hover:scale-105 transition duration-700">
            </div>

            <!-- Tarjeta Flotante (Dashboard Comunitario estilo Ifeel) -->
            <div class="absolute -bottom-6 -right-4 sm:-bottom-8 sm:-right-8 w-72 sm:w-80 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-100 p-5">
              <!-- Barra superior con botones de ventana -->
              <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                <div class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                </div>
                <span class="text-xs font-mono text-slate-400 uppercase tracking-wider">Red CUTONALA</span>
              </div>

              <!-- Contenido de la tarjeta -->
              <div class="space-y-3">
                <div>
                  <h4 class="text-sm font-bold text-slate-800">Impacto en Salud Mental</h4>
                  <div class="flex items-center gap-2 mt-1">
                    <span class="text-lg font-black text-salvia-600">100%</span>
                    <span class="text-xs text-slate-500 font-medium">cobertura abierta y sin estigmas</span>
                  </div>
                </div>

                <!-- Gráfica de Barras Miniatura estilo Ifeel -->
                <div class="bg-salvia-50/60 p-3 rounded-xl border border-salvia-100">
                  <div class="text-xs font-semibold text-salvia-700 mb-2 flex justify-between">
                    <span>Evolución de Consultas</span>
                    <span class="font-bold">+35% este ciclo</span>
                  </div>
                  <div class="flex items-end justify-between gap-1.5 h-12 pt-1">
                    <div class="w-full bg-salvia-200 rounded-t h-4" title="Ene"></div>
                    <div class="w-full bg-salvia-300 rounded-t h-6" title="Feb"></div>
                    <div class="w-full bg-salvia-300 rounded-t h-8" title="Mar"></div>
                    <div class="w-full bg-salvia-400 rounded-t h-9" title="Abr"></div>
                    <div class="w-full bg-salvia-500 rounded-t h-12" title="May (Pico)"></div>
                  </div>
                  <div class="flex justify-between text-xs text-slate-400 mt-1.5 font-mono">
                    <span>Ago</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dic</span>
                  </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-500 font-medium pt-1">
                  <span class="flex items-center gap-1 text-salvia-700 font-bold">
                    <i class="fa-solid fa-graduation-cap"></i> UDG Vinculación
                  </span>
                  <span class="bg-salvia-100 text-salvia-800 px-2.5 py-0.5 rounded-md font-semibold">Derecho Universal</span>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Contenido Texto (A la derecha en escritorio) -->
        <div class="lg:col-span-6 space-y-6 order-1 lg:order-2">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-salvia-100 text-salvia-700 text-xs font-bold uppercase tracking-wider">
            <i class="fa-solid fa-compass text-salvia-500"></i>
            <span>Horizontes y Futuro</span>
          </div>

          <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight leading-tight">
            Nuestra Visión
          </h2>

          <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
            Consolidarnos como el portal universitario y comunitario referente en salud mental preventiva, donde buscar ayuda emocional sea considerado un acto de valentía y un derecho universal garantizado.
          </p>

          <!-- Puntos Clave de la Visión -->
          <div class="pt-2 space-y-3.5">
            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-salvia-100 text-salvia-600 flex items-center justify-center text-xs shrink-0 mt-0.5">
                <i class="fa-solid fa-check"></i>
              </div>
              <span class="text-base font-semibold text-slate-700">Referente en salud preventiva y bienestar estudiantil</span>
            </div>

            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-salvia-100 text-salvia-600 flex items-center justify-center text-xs shrink-0 mt-0.5">
                <i class="fa-solid fa-check"></i>
              </div>
              <span class="text-base font-semibold text-slate-700">Desestigmatización de la terapia y el autocuidado</span>
            </div>

            <div class="flex items-start gap-3">
              <div class="w-6 h-6 rounded-full bg-salvia-100 text-salvia-600 flex items-center justify-center text-xs shrink-0 mt-0.5">
                <i class="fa-solid fa-check"></i>
              </div>
              <span class="text-base font-semibold text-slate-700">Acceso inclusivo, equitativo y sin barreras socioeconómicas</span>
            </div>
          </div>

          <div class="pt-4">
            <a href="{{ url('/recursos') }}" class="inline-flex items-center gap-2 text-salvia-600 hover:text-salvia-700 font-bold text-base group">
              <span>Conoce recursos preventivos y guías</span>
              <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
            </a>
          </div>
        </div>

      </div>


      <!-- ========================================== -->
      <!-- 3. NUESTROS VALORES (Texto Izquierda / Imagen Derecha) -->
      <!-- ========================================== -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
        
        <!-- Contenido Texto -->
        <div class="lg:col-span-6 space-y-6">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-lavanda-100 text-lavanda-700 text-xs font-bold uppercase tracking-wider">
            <i class="fa-solid fa-hand-holding-heart text-lavanda-500"></i>
            <span>Pilares Éticos</span>
          </div>

          <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight leading-tight">
            Nuestros Valores
          </h2>

          <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
            Confidencialidad absoluta, rigor científico, escucha activa sin juicios, inclusión social, perspectiva de género y profundo respeto por la dignidad de cada historia de vida.
          </p>

          <!-- Tarjetas de Valores Específicos -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
            <div class="p-4 sm:p-5 rounded-2xl bg-arena-50 border border-slate-200/80">
              <div class="flex items-center gap-2.5 text-lavanda-700 font-bold text-base mb-1.5">
                <i class="fa-solid fa-user-shield text-lavanda-500"></i>
                <span>Confidencialidad</span>
              </div>
              <p class="text-sm text-slate-600 leading-relaxed">Apego estricto al secreto profesional y NOM-004-SSA3-2012.</p>
            </div>

            <div class="p-4 sm:p-5 rounded-2xl bg-arena-50 border border-slate-200/80">
              <div class="flex items-center gap-2.5 text-lavanda-700 font-bold text-base mb-1.5">
                <i class="fa-solid fa-flask text-lavanda-500"></i>
                <span>Rigor Científico</span>
              </div>
              <p class="text-sm text-slate-600 leading-relaxed">Métodos clínicos validados y actualización profesional continua.</p>
            </div>

            <div class="p-4 sm:p-5 rounded-2xl bg-arena-50 border border-slate-200/80">
              <div class="flex items-center gap-2.5 text-lavanda-700 font-bold text-base mb-1.5">
                <i class="fa-solid fa-ear-listen text-lavanda-500"></i>
                <span>Escucha Activa</span>
              </div>
              <p class="text-sm text-slate-600 leading-relaxed">Espacio libre de juicios y validación de las emociones.</p>
            </div>

            <div class="p-4 sm:p-5 rounded-2xl bg-arena-50 border border-slate-200/80">
              <div class="flex items-center gap-2.5 text-lavanda-700 font-bold text-base mb-1.5">
                <i class="fa-solid fa-venus-mars text-lavanda-500"></i>
                <span>Inclusión y Género</span>
              </div>
              <p class="text-sm text-slate-600 leading-relaxed">Respeto por la diversidad y dignidad de cada historia.</p>
            </div>
          </div>

          <div class="pt-4">
            <a href="{{ url('/terapeutas') }}" class="inline-flex items-center gap-2 text-lavanda-600 hover:text-lavanda-700 font-bold text-base group">
              <span>Conoce a nuestro equipo clínico</span>
              <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
            </a>
          </div>
        </div>

        <!-- Imagen con Tarjeta Flotante Tipo Dashboard -->
        <div class="lg:col-span-6 relative">
          <!-- Fondo decorativo sutil -->
          <div class="absolute -top-8 -left-8 w-72 h-72 rounded-full bg-lavanda-100/50 blur-3xl pointer-events-none"></div>

          <div class="relative mx-auto max-w-lg lg:max-w-none">
            <!-- Imagen Principal -->
            <div class="overflow-hidden rounded-3xl shadow-xl border border-slate-200/80 bg-slate-100">
              <img src="https://images.unsplash.com/photo-1527689368864-3a821dbccc34?auto=format&fit=crop&w=1000&q=80" 
                   onerror="this.onerror=null; this.src='{{ asset('img/foto-inicio.jpg') }}';" 
                   alt="Ambiente empático, cálido y confidencial" 
                   class="w-full h-80 sm:h-96 lg:h-[420px] object-cover object-center transform hover:scale-105 transition duration-700">
            </div>

            <!-- Tarjeta Flotante (Dashboard de Confidencialidad estilo Ifeel) -->
            <div class="absolute -bottom-6 -left-4 sm:-bottom-8 sm:-left-8 w-72 sm:w-80 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-100 p-5">
              <!-- Barra superior con botones de ventana -->
              <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                <div class="flex items-center gap-1.5">
                  <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                  <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                </div>
                <span class="text-xs font-mono text-slate-400 uppercase tracking-wider">Garantía Ética</span>
              </div>

              <!-- Contenido de la tarjeta -->
              <div class="space-y-3">
                <div>
                  <h4 class="text-sm font-bold text-slate-800">Privacidad del Paciente</h4>
                  <div class="flex items-center gap-2 mt-1">
                    <span class="text-lg font-black text-lavanda-600">100%</span>
                    <span class="text-xs text-slate-500 font-medium">expediente clínico cifrado</span>
                  </div>
                </div>

                <!-- Lista de verificación de cumplimiento -->
                <div class="bg-lavanda-50/70 p-3 rounded-xl border border-lavanda-100 space-y-2">
                  <div class="flex items-center justify-between text-xs text-slate-700">
                    <span class="flex items-center gap-1.5 font-medium">
                      <i class="fa-solid fa-lock text-lavanda-500"></i> Cifrado AES-256
                    </span>
                    <span class="text-emerald-600 font-bold">Activo</span>
                  </div>
                  <div class="flex items-center justify-between text-xs text-slate-700">
                    <span class="flex items-center gap-1.5 font-medium">
                      <i class="fa-solid fa-certificate text-lavanda-500"></i> NOM-004-SSA3
                    </span>
                    <span class="text-emerald-600 font-bold">Validado</span>
                  </div>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-500 font-medium pt-1">
                  <span class="flex items-center gap-1 text-slate-600">
                    <i class="fa-solid fa-shield-heart text-lavanda-500"></i> Secreto Profesional
                  </span>
                  <span class="bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-md font-bold">Garantizado</span>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Historia y Compromiso con CUTONALA -->
  <section class="py-16 bg-arena-50 border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-salvia-600 bg-salvia-100 px-3 py-1 rounded-full">
            Alianza Universitaria & Social
          </span>
          <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-3 mb-5 leading-tight">
            Nacidos desde el compromiso con la salud comunitaria
          </h2>
          <p class="text-slate-600 text-base sm:text-lg leading-relaxed mb-4">
            MentalHealth & Care nace como una iniciativa para responder al incremento de cuadros de ansiedad, depresión y desgaste académico en el entorno de la educación superior y el área metropolitana de Guadalajara.
          </p>
          <p class="text-slate-600 text-base sm:text-lg leading-relaxed mb-6">
            Nuestra sede presencial opera en vinculación con el <strong>Centro Universitario de Tonalá (CUTONALA - UDG)</strong>, ofreciendo instalaciones modernas, seguras y acústicamente aisladas para sesiones presenciales, así como una robusta infraestructura de teleterapia cifrada para consultas remotas en todo el país.
          </p>

          <div class="grid grid-cols-2 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200">
              <span class="block text-2xl font-black text-calma-600 mb-1">+1,200</span>
              <span class="text-sm text-slate-600 font-medium">Pacientes atendidos con éxito</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200">
              <span class="block text-2xl font-black text-salvia-600 mb-1">100%</span>
              <span class="text-sm text-slate-600 font-medium">Terapeutas con cédula profesional</span>
            </div>
          </div>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
          <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2.5">
            <i class="fa-solid fa-shield-halved text-calma-500"></i>
            Pilares de Nuestro Modelo de Atención
          </h3>

          <div class="space-y-5">
            <div class="flex items-start gap-4">
              <span class="w-8 h-8 rounded-xl bg-calma-100 text-calma-700 flex items-center justify-center font-bold text-sm shrink-0">1</span>
              <div>
                <h4 class="font-bold text-slate-800 text-base">Evaluación y Diagnóstico Integral</h4>
                <p class="text-sm text-slate-600 leading-relaxed mt-1">Entrevistas clínicas estructuradas para comprender el contexto individual sin apresurar etiquetas diagnósticas.</p>
              </div>
            </div>

            <div class="flex items-start gap-4">
              <span class="w-8 h-8 rounded-xl bg-salvia-100 text-salvia-700 flex items-center justify-center font-bold text-sm shrink-0">2</span>
              <div>
                <h4 class="font-bold text-slate-800 text-base">Metodología Basada en Evidencia</h4>
                <p class="text-sm text-slate-600 leading-relaxed mt-1">Herramientas respaldadas por la investigación: TCC, Terapia Sistémica, Enfoque Humanista y Mindfulness.</p>
              </div>
            </div>

            <div class="flex items-start gap-4">
              <span class="w-8 h-8 rounded-xl bg-lavanda-100 text-lavanda-700 flex items-center justify-center font-bold text-sm shrink-0">3</span>
              <div>
                <h4 class="font-bold text-slate-800 text-base">Privacidad y Secreto Profesional</h4>
                <p class="text-sm text-slate-600 leading-relaxed mt-1">Cumplimiento estricto de la Norma Oficial Mexicana (NOM-004-SSA3-2012) sobre el expediente clínico y confidencialidad.</p>
              </div>
            </div>
          </div>

          <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ url('/servicios') }}" class="text-sm sm:text-base font-bold text-calma-600 hover:text-calma-700 inline-flex items-center gap-1.5 transition">
              <span>Explorar catálogo de servicios</span>
              <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
            <a href="{{ url('/terapeutas') }}" class="text-sm sm:text-base font-bold text-salvia-600 hover:text-salvia-700 inline-flex items-center gap-1.5 transition">
              <span>Conoce al equipo médico</span>
              <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- Llamado a la Acción (CTA) -->
  <section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <div class="bg-gradient-to-r from-calma-500 to-salvia-600 text-white rounded-3xl p-10 sm:p-12 shadow-md">
        <h2 class="text-2xl sm:text-3xl font-bold mb-3">
          ¿Listo para dar el primer paso hacia tu bienestar?
        </h2>
        <p class="text-white/90 text-base sm:text-lg max-w-2xl mx-auto mb-8 leading-relaxed">
          No estás solo. Contáctanos para una valoración inicial y descubre cómo nuestro equipo puede acompañarte en tu proceso personal.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
          <a href="{{ url('/contacto') }}" class="px-7 py-3.5 bg-white text-calma-700 font-bold rounded-2xl shadow-sm hover:bg-slate-100 transition text-base">
            <i class="fa-solid fa-envelope mr-1.5"></i> Ir a Contacto y Sedes
          </a>
          <a href="{{ url('/servicios') }}" class="px-7 py-3.5 bg-calma-700/60 hover:bg-calma-700 text-white font-bold rounded-2xl border border-white/20 transition text-base">
            <i class="fa-solid fa-hands-holding-child mr-1.5"></i> Ver Servicios
          </a>
        </div>
      </div>
    </div>
  </section>

@endsection
