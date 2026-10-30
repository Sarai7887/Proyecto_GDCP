@extends('layouts.app')

@section('title', 'MentalHealth & Care - Servicios y Áreas de Atención Terapéutica')

@section('content')

  <!-- Cabecera de la Sección -->
  <section class="bg-gradient-to-b from-calma-50 to-white py-14 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
      <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
        Catálogo Terapéutico
      </span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 mt-3 mb-4">
        Servicios y Áreas de Atención
      </h1>
      <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
        Modalidades y programas clínicos adaptados a cada etapa del ciclo vital. Te acompañamos a través de intervenciones basadas en evidencia científica y un trato profundamente humano.
      </p>
    </div>
  </section>

  <!-- Catálogo de Terapias -->
  <section class="py-16 bg-arena-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- 1. Terapia Individual -->
        <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-user"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 - 60 min
              </span>
            </div>
            
            <h3 class="text-xl font-bold text-slate-800 mb-2">Terapia Individual</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Atención personalizada para el manejo de ansiedad, episodios depresivos, toma de decisiones, autoestima y reconfiguración de proyectos de vida.
            </p>

            <div class="space-y-2 mb-6 text-xs text-slate-600">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-calma-500"></i>
                <span><strong>Modalidad:</strong> Presencial o En Línea (videollamada)</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-calma-500"></i>
                <span><strong>Enfoque:</strong> Cognitivo-Conductual / Humanista</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=individual" 
             class="w-full text-center bg-calma-50 hover:bg-calma-500 text-calma-700 hover:text-white font-bold py-2.5 rounded-xl border border-calma-200 hover:border-calma-500 transition duration-200 text-sm">
            Agendar Terapia Individual
          </a>
        </div>

        <!-- 2. Terapia de Pareja -->
        <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-salvia-100 text-salvia-600 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-user-group"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                60 - 75 min
              </span>
            </div>
            
            <h3 class="text-xl font-bold text-slate-800 mb-2">Terapia de Pareja</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Espacio neutral para abordar dinámicas de conflicto, heridas de confianza, acuerdos de convivencia, vida afectiva y comunicación constructiva.
            </p>

            <div class="space-y-2 mb-6 text-xs text-slate-600">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-salvia-500"></i>
                <span><strong>Modalidad:</strong> Presencial o En Línea conjunta</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-salvia-500"></i>
                <span><strong>Enfoque:</strong> Sistémico Relacional y Vincular</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=pareja" 
             class="w-full text-center bg-salvia-50 hover:bg-salvia-600 text-salvia-700 hover:text-white font-bold py-2.5 rounded-xl border border-salvia-200 hover:border-salvia-600 transition duration-200 text-sm">
            Agendar Terapia de Pareja
          </a>
        </div>

        <!-- 3. Terapia Infantil y Adolescentes -->
        <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-lavanda-100 text-lavanda-500 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-child-reaching"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 min
              </span>
            </div>
            
            <h3 class="text-xl font-bold text-slate-800 mb-2">Infantil y Adolescentes</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Regulación de emociones en edad escolar, conducta, dificultades de adaptación, ludoterapia y acompañamiento psicopedagógico familiar.
            </p>

            <div class="space-y-2 mb-6 text-xs text-slate-600">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-lavanda-500"></i>
                <span><strong>Modalidad:</strong> Preferente Presencial (Lúdico)</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-lavanda-500"></i>
                <span><strong>Enfoque:</strong> Terapia de Juego y Cognitivo-Conductual</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=infantil" 
             class="w-full text-center bg-lavanda-50 hover:bg-lavanda-500 text-lavanda-600 hover:text-white font-bold py-2.5 rounded-xl border border-lavanda-200 hover:border-lavanda-500 transition duration-200 text-sm">
            Agendar Terapia Infantil
          </a>
        </div>

        <!-- 4. Psiquiatría y Salud Integral -->
        <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-stethoscope"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                45 - 60 min
              </span>
            </div>
            
            <h3 class="text-xl font-bold text-slate-800 mb-2">Psiquiatría y Salud Integral</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Evaluación médica neurológica y farmacológica ética en casos de insomnio refractario, trastorno bipolar, TDAH y trastornos severos del ánimo.
            </p>

            <div class="space-y-2 mb-6 text-xs text-slate-600">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-teal-600"></i>
                <span><strong>Modalidad:</strong> Presencial / Seguimiento mixto</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-teal-600"></i>
                <span><strong>Enfoque:</strong> Modelo Biopsicosocial y Farmacoterapia</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=psiquiatria" 
             class="w-full text-center bg-teal-50 hover:bg-teal-700 text-teal-800 hover:text-white font-bold py-2.5 rounded-xl border border-teal-200 hover:border-teal-700 transition duration-200 text-sm">
            Consulta Psiquiátrica
          </a>
        </div>

        <!-- 5. Grupos de Apoyo y Talleres -->
        <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-people-roof"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                90 min
              </span>
            </div>
            
            <h3 class="text-xl font-bold text-slate-800 mb-2">Grupos de Apoyo y Talleres</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Círculos guiados de duelo, grupos para cuidadores de enfermos crónicos, talleres vivenciales de mindfulness y gestión de la ira.
            </p>

            <div class="space-y-2 mb-6 text-xs text-slate-600">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-amber-600"></i>
                <span><strong>Modalidad:</strong> Sesiones grupales semanales</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-amber-600"></i>
                <span><strong>Enfoque:</strong> Apoyo entre pares y psicoeducación</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=grupos" 
             class="w-full text-center bg-amber-50 hover:bg-amber-600 text-amber-800 hover:text-white font-bold py-2.5 rounded-xl border border-amber-200 hover:border-amber-600 transition duration-200 text-sm">
            Inscribirme a un Grupo
          </a>
        </div>

        <!-- 6. Acompañamiento en Duelo y Transiciones de Vida -->
        <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-feather-pointed"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 - 60 min
              </span>
            </div>
            
            <h3 class="text-xl font-bold text-slate-800 mb-2">Acompañamiento en Duelo</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Atención tanatológica cálida para procesar pérdidas de seres queridos, rupturas afectivas o cambios de etapa con respeto a tus propios tiempos.
            </p>

            <div class="space-y-2 mb-6 text-xs text-slate-600">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-calma-500"></i>
                <span><strong>Modalidad:</strong> Presencial o En Línea</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-check text-calma-500"></i>
                <span><strong>Enfoque:</strong> Tanatología y Psicología Humanista</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=duelo" 
             class="w-full text-center bg-calma-50 hover:bg-calma-500 text-calma-700 hover:text-white font-bold py-2.5 rounded-xl border border-calma-200 hover:border-calma-500 transition duration-200 text-sm">
            Agendar Terapia de Duelo
          </a>
        </div>

      </div>

    </div>
  </section>

  <!-- Sección de Enfoques Terapéuticos Explicados -->
  <section class="py-16 bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="text-xs font-bold uppercase tracking-wider text-salvia-600 bg-salvia-100 px-3 py-1 rounded-full">
          Metodología Científica
        </span>
        <h2 class="text-3xl font-bold text-slate-900 mt-3 mb-3">
          ¿En qué corrientes psicológicas trabajamos?
        </h2>
        <p class="text-slate-600 text-sm sm:text-base">
          Conocer el enfoque te ayuda a entender cómo será tu proceso. Todas nuestras corrientes cuentan con respaldo de eficacia terapéutica.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Enfoque 1 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-calma-500 text-white flex items-center justify-center font-bold">1</span>
            <h3 class="text-lg font-bold text-slate-800">Terapia Cognitivo-Conductual (TCC)</h3>
          </div>
          <p class="text-slate-600 text-sm leading-relaxed">
            Se enfoca en identificar cómo los pensamientos influyen en las emociones y las conductas. Es un modelo estructurado, práctico y con metas a corto y mediano plazo, altamente recomendado para trastornos de ansiedad, fobias y depresión.
          </p>
        </div>

        <!-- Enfoque 2 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-salvia-600 text-white flex items-center justify-center font-bold">2</span>
            <h3 class="text-lg font-bold text-slate-800">Enfoque Humanista y Centrado en la Persona</h3>
          </div>
          <p class="text-slate-600 text-sm leading-relaxed">
            Reconoce la capacidad innata de cada ser humano para sanar y autorrealizarse. El terapeuta ofrece una aceptación incondicional y empática, permitiendo explorar emociones profundas sin juicio alguno.
          </p>
        </div>

        <!-- Enfoque 3 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-lavanda-500 text-white flex items-center justify-center font-bold">3</span>
            <h3 class="text-lg font-bold text-slate-800">Terapia Sistémica y Familiar</h3>
          </div>
          <p class="text-slate-600 text-sm leading-relaxed">
            Comprende que los problemas del individuo no ocurren de manera aislada, sino dentro de una red de relaciones familiares y sociales. Ideal para resolver dinámicas tóxicas familiares y conflictos de pareja.
          </p>
        </div>

        <!-- Enfoque 4 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold">4</span>
            <h3 class="text-lg font-bold text-slate-800">Aceptación y Compromiso (ACT) & Mindfulness</h3>
          </div>
          <p class="text-slate-600 text-sm leading-relaxed">
            Basada en la flexibilidad psicológica: en lugar de luchar contra pensamientos dolorosos, aprendemos a aceptarlos y a tomar acciones concretas alineadas con nuestros valores más profundos de vida.
          </p>
        </div>

      </div>

    </div>
  </section>

@endsection
