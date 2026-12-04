@extends('layouts.app')

@section('title', 'MentalHealth & Care - Recursos Educativos y Ejercicios de Calma')

@section('content')

  <!-- Cabecera -->
  <section class="bg-gradient-to-b from-calma-50 to-white py-14 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
      <span class="text-xs font-bold uppercase tracking-wider text-salvia-600 bg-salvia-100 px-3 py-1 rounded-full">
        Bienestar &amp; Herramientas Prácticas
      </span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 mt-3 mb-4">
        Recursos Educativos y Ejercicios de Calma
      </h1>
      <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
        Ponemos a tu disposición ejercicios interactivos de respiración guiada, técnicas de anclaje sensory-grounding, guías clínicas completas y materiales descargables para cultivar tu serenidad en el día a día.
      </p>
    </div>
  </section>

  <!-- 1. EJERCICIOS INTERACTIVOS EN VIVO (HERRAMIENTA CLAVE DE MINDFULNESS) -->
  <section class="py-16 bg-arena-50 border-b border-slate-200/60">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
      
      <div class="text-center mb-12 max-w-2xl mx-auto">
        <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
          Herramienta Interactiva
        </span>
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-3 mb-2">
          Pausa Activa: Ejercicios de Descompresión
        </h2>
        <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
          Si sientes tensión en el pecho o sobrecarga mental en este instante, tómate 2 minutos para realizar esta práctica guiada.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
        
        <!-- Widget 1: Respiración Guiada 4-7-8 -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between text-center relative overflow-hidden">
          <div class="absolute -top-12 -right-12 w-40 h-40 bg-calma-100/50 rounded-full blur-2xl pointer-events-none"></div>

          <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-calma-50 text-calma-700 text-xs font-bold uppercase tracking-wider mb-4">
              <i class="fa-solid fa-wind"></i> Técnica 4-7-8 (Dr. Andrew Weil)
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Respiración Diafragmática Guiada</h3>
            <p class="text-sm text-slate-600 leading-relaxed mb-6">
              Inhala por la nariz (4s), sostén el aire suavemente (7s) y exhala por la boca (8s).
            </p>

            <!-- Círculo animado de respiración -->
            <div class="relative w-48 h-48 mx-auto my-4 flex items-center justify-center">
              <div id="breath-pulse" class="absolute inset-0 rounded-full bg-calma-100/60 transition-all duration-1000 ease-in-out scale-100"></div>
              <div id="breath-circle" class="relative z-10 w-36 h-36 rounded-full bg-gradient-to-tr from-calma-500 to-salvia-500 text-white flex flex-col items-center justify-center shadow-lg transition-transform duration-1000 ease-in-out">
                <span id="breath-action" class="text-xs font-bold uppercase tracking-wider">Listo</span>
                <span id="breath-timer" class="text-2xl font-mono font-extrabold my-0.5">--</span>
                <span class="text-xs text-calma-100">segundos</span>
              </div>
            </div>

            <p id="breath-hint" class="text-sm font-semibold text-calma-700 min-h-[1.75rem] mt-3">
              Haz clic en "Iniciar Práctica" para comenzar.
            </p>
          </div>

          <div class="pt-6 border-t border-slate-100 flex items-center justify-center gap-3">
            <button id="btn-breath-toggle" type="button" onclick="toggleBreathing()" 
                    class="bg-calma-500 hover:bg-calma-600 text-white font-bold text-sm px-6 py-2.5 rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer">
              <i class="fa-solid fa-play" id="breath-icon"></i>
              <span id="breath-btn-text">Iniciar Práctica Guiada</span>
            </button>
            <button type="button" onclick="resetBreathing()" class="text-sm text-slate-600 hover:text-slate-800 font-bold px-3.5 py-2.5 rounded-xl hover:bg-slate-100 transition cursor-pointer">
              Reiniciar
            </button>
          </div>
        </div>

        <!-- Widget 2: Técnica Grounding 5-4-3-2-1 -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-2 mb-4">
              <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-salvia-50 text-salvia-700 text-xs font-bold uppercase tracking-wider">
                <i class="fa-solid fa-anchor"></i> Anclaje al Presente
              </div>
              <span id="grounding-progress" class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                0/5 pasos
              </span>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Técnica de los 5 Sentidos (Grounding)</h3>
            <p class="text-sm text-slate-600 leading-relaxed mb-4">
              Excelente para interrumpir espirales de pensamiento ansioso o momentos de despersonalización:
            </p>

            <div class="space-y-2.5 text-sm leading-relaxed">
              <label class="flex items-center gap-3 p-3 rounded-xl bg-arena-50 hover:bg-calma-50/60 border border-slate-100 cursor-pointer transition">
                <input type="checkbox" class="grounding-check rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
                <span class="font-bold text-calma-700 w-5">5</span>
                <span class="text-slate-700">Identifica <strong>5 cosas que puedes ver</strong> a tu alrededor.</span>
              </label>

              <label class="flex items-center gap-3 p-3 rounded-xl bg-arena-50 hover:bg-calma-50/60 border border-slate-100 cursor-pointer transition">
                <input type="checkbox" class="grounding-check rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
                <span class="font-bold text-salvia-600 w-5">4</span>
                <span class="text-slate-700">Toca <strong>4 texturas u objetos físicos</strong> con tus manos.</span>
              </label>

              <label class="flex items-center gap-3 p-3 rounded-xl bg-arena-50 hover:bg-calma-50/60 border border-slate-100 cursor-pointer transition">
                <input type="checkbox" class="grounding-check rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
                <span class="font-bold text-lavanda-500 w-5">3</span>
                <span class="text-slate-700">Presta atención a <strong>3 sonidos distintos</strong> en el ambiente.</span>
              </label>

              <label class="flex items-center gap-3 p-3 rounded-xl bg-arena-50 hover:bg-calma-50/60 border border-slate-100 cursor-pointer transition">
                <input type="checkbox" class="grounding-check rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
                <span class="font-bold text-amber-600 w-5">2</span>
                <span class="text-slate-700">Percibe <strong>2 olores</strong> presentes en tu entorno.</span>
              </label>

              <label class="flex items-center gap-3 p-3 rounded-xl bg-arena-50 hover:bg-calma-50/60 border border-slate-100 cursor-pointer transition">
                <input type="checkbox" class="grounding-check rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
                <span class="font-bold text-teal-600 w-5">1</span>
                <span class="text-slate-700">Reconoce <strong>1 sabor</strong> o sensación en tu boca y bebe agua.</span>
              </label>
            </div>
          </div>

          <div class="pt-5 mt-4 border-t border-slate-100 flex items-center justify-between text-sm text-slate-600 gap-2">
            <span id="grounding-status-msg" class="font-semibold text-salvia-700 flex items-center gap-1.5">
              <i class="fa-solid fa-leaf"></i> Marca cada paso conforme lo completes
            </span>
            <button type="button" onclick="resetGrounding()" class="text-sm font-bold text-slate-600 hover:text-calma-600 px-3 py-1.5 rounded-lg hover:bg-slate-100 transition cursor-pointer shrink-0">
              Reiniciar pasos
            </button>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- 2. ARTÍCULOS EDUCATIVOS DE SALUD MENTAL -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="text-center max-w-2xl mx-auto mb-8">
        <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
          Lecturas de Bienestar
        </span>
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-3 mb-2">
          Artículos y Guías Psicoeducativas
        </h2>
        <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
          Información sustentada en psicología clínica explicada con sencillez y calidez. Haz clic en cualquier guía para leerla completa.
        </p>
      </div>

      <!-- Filtro rápido por categoría -->
      <div class="flex flex-wrap items-center justify-center gap-2.5 mb-10" id="filtros-articulos">
        <button type="button" data-categoria="todos" onclick="filtrarArticulos('todos', this)" class="btn-filtro-recurso px-4 py-2 rounded-full text-sm font-bold bg-calma-500 text-white shadow-sm transition cursor-pointer">
          Todas las guías (6)
        </button>
        <button type="button" data-categoria="ansiedad" onclick="filtrarArticulos('ansiedad', this)" class="btn-filtro-recurso px-4 py-2 rounded-full text-sm font-bold bg-slate-100 text-slate-600 hover:bg-calma-50 hover:text-calma-700 transition cursor-pointer">
          Ansiedad
        </button>
        <button type="button" data-categoria="estres" onclick="filtrarArticulos('estres', this)" class="btn-filtro-recurso px-4 py-2 rounded-full text-sm font-bold bg-slate-100 text-slate-600 hover:bg-salvia-50 hover:text-salvia-700 transition cursor-pointer">
          Estrés Laboral
        </button>
        <button type="button" data-categoria="duelo" onclick="filtrarArticulos('duelo', this)" class="btn-filtro-recurso px-4 py-2 rounded-full text-sm font-bold bg-slate-100 text-slate-600 hover:bg-lavanda-50 hover:text-lavanda-700 transition cursor-pointer">
          Duelo &amp; Afecto
        </button>
        <button type="button" data-categoria="vinculos" onclick="filtrarArticulos('vinculos', this)" class="btn-filtro-recurso px-4 py-2 rounded-full text-sm font-bold bg-slate-100 text-slate-600 hover:bg-teal-50 hover:text-teal-700 transition cursor-pointer">
          Vínculos y Familia
        </button>
        <button type="button" data-categoria="sueno" onclick="filtrarArticulos('sueno', this)" class="btn-filtro-recurso px-4 py-2 rounded-full text-sm font-bold bg-slate-100 text-slate-600 hover:bg-amber-50 hover:text-amber-700 transition cursor-pointer">
          Sueño &amp; Hábitos
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- Artículo 1 -->
        <article data-cat="ansiedad" onclick="abrirGuia('panico')" class="articulo-card bg-arena-50 rounded-3xl p-7 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta hover:-translate-y-1 hover:border-calma-300 transition duration-300 cursor-pointer group">
          <div>
            <div class="flex items-center justify-between mb-3.5">
              <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-calma-100 text-calma-800">
                Ansiedad
              </span>
              <span class="text-sm text-slate-500">Lectura: 4 min</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2.5 leading-snug group-hover:text-calma-700 transition-colors">
              5 Técnicas para controlar los ataques de pánico antes de que escalen
            </h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-5">
              Comprende por qué el cuerpo activa la respuesta de "lucha o huida" y cómo recuperar la sensación de seguridad corporal cuando sientes taquicardia o falta de aire.
            </p>
          </div>
          <button type="button" onclick="event.stopPropagation(); abrirGuia('panico')" class="w-full pt-4 border-t border-slate-200/60 flex items-center justify-between text-sm font-bold text-calma-600 hover:text-calma-700 cursor-pointer">
            <span>Leer guía completa</span>
            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </button>
        </article>

        <!-- Artículo 2 -->
        <article data-cat="estres" onclick="abrirGuia('burnout')" class="articulo-card bg-arena-50 rounded-3xl p-7 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta hover:-translate-y-1 hover:border-salvia-300 transition duration-300 cursor-pointer group">
          <div>
            <div class="flex items-center justify-between mb-3.5">
              <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-salvia-100 text-salvia-800">
                Estrés Laboral
              </span>
              <span class="text-sm text-slate-500">Lectura: 5 min</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2.5 leading-snug group-hover:text-salvia-700 transition-colors">
              Burnout: Señales tempranas del agotamiento mental y cómo poner límites
            </h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-5">
              Aprende a diferenciar el cansancio habitual del síndrome de desgaste por empatía y trabajo excesivo, y descubre fórmulas asertivas para decir "no".
            </p>
          </div>
          <button type="button" onclick="event.stopPropagation(); abrirGuia('burnout')" class="w-full pt-4 border-t border-slate-200/60 flex items-center justify-between text-sm font-bold text-salvia-600 hover:text-salvia-700 cursor-pointer">
            <span>Leer guía completa</span>
            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </button>
        </article>

        <!-- Artículo 3 -->
        <article data-cat="duelo" onclick="abrirGuia('duelo')" class="articulo-card bg-arena-50 rounded-3xl p-7 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta hover:-translate-y-1 hover:border-lavanda-300 transition duration-300 cursor-pointer group">
          <div>
            <div class="flex items-center justify-between mb-3.5">
              <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-lavanda-100 text-lavanda-800">
                Duelo &amp; Afecto
              </span>
              <span class="text-sm text-slate-500">Lectura: 6 min</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2.5 leading-snug group-hover:text-lavanda-700 transition-colors">
              Las etapas del duelo no son lineales: cómo acompañarte con compasión
            </h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-5">
              Desmitificamos la idea de que el duelo es una escalera progresiva. Validar la tristeza, el enojo o la nostalgia es parte fundamental de la sanación de una pérdida.
            </p>
          </div>
          <button type="button" onclick="event.stopPropagation(); abrirGuia('duelo')" class="w-full pt-4 border-t border-slate-200/60 flex items-center justify-between text-sm font-bold text-lavanda-600 hover:text-lavanda-700 cursor-pointer">
            <span>Leer guía completa</span>
            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </button>
        </article>

        <!-- Artículo 4 -->
        <article data-cat="vinculos" onclick="abrirGuia('asertividad')" class="articulo-card bg-arena-50 rounded-3xl p-7 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta hover:-translate-y-1 hover:border-teal-300 transition duration-300 cursor-pointer group">
          <div>
            <div class="flex items-center justify-between mb-3.5">
              <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-teal-100 text-teal-800">
                Vínculos y Familia
              </span>
              <span class="text-sm text-slate-500">Lectura: 5 min</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2.5 leading-snug group-hover:text-teal-700 transition-colors">
              Comunicación asertiva en pareja y familia: hablar sin herir ni callar
            </h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-5">
              Conoce la fórmula "Yo siento / Cuando ocurre / Necesito" para transformar discusiones recurrentes en acuerdos claros y respetuosos.
            </p>
          </div>
          <button type="button" onclick="event.stopPropagation(); abrirGuia('asertividad')" class="w-full pt-4 border-t border-slate-200/60 flex items-center justify-between text-sm font-bold text-teal-700 hover:text-teal-800 cursor-pointer">
            <span>Leer guía completa</span>
            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </button>
        </article>

        <!-- Artículo 5 -->
        <article data-cat="sueno" onclick="abrirGuia('sueno')" class="articulo-card bg-arena-50 rounded-3xl p-7 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta hover:-translate-y-1 hover:border-amber-300 transition duration-300 cursor-pointer group">
          <div>
            <div class="flex items-center justify-between mb-3.5">
              <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-amber-100 text-amber-800">
                Sueño &amp; Hábitos
              </span>
              <span class="text-sm text-slate-500">Lectura: 4 min</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2.5 leading-snug group-hover:text-amber-700 transition-colors">
              Higiene digital y descanso mental: cómo desconectar antes de dormir
            </h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-5">
              Descubre por qué el "scroll infinito" nocturno mantiene el sistema nervioso en alerta y cómo crear una rutina de cierre de 30 minutos para dormir mejor.
            </p>
          </div>
          <button type="button" onclick="event.stopPropagation(); abrirGuia('sueno')" class="w-full pt-4 border-t border-slate-200/60 flex items-center justify-between text-sm font-bold text-amber-700 hover:text-amber-800 cursor-pointer">
            <span>Leer guía completa</span>
            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </button>
        </article>

        <!-- Artículo 6 -->
        <article data-cat="ansiedad" onclick="abrirGuia('adolescentes')" class="articulo-card bg-arena-50 rounded-3xl p-7 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta hover:-translate-y-1 hover:border-calma-300 transition duration-300 cursor-pointer group">
          <div>
            <div class="flex items-center justify-between mb-3.5">
              <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-calma-100 text-calma-800">
                Ansiedad &amp; Juventud
              </span>
              <span class="text-sm text-slate-500">Lectura: 5 min</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2.5 leading-snug group-hover:text-calma-700 transition-colors">
              Ansiedad académica y presión social: herramientas para estudiantes
            </h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-5">
              Estrategias prácticas para manejar el miedo al fracaso en exámenes, combatir la procrastinación ansiosa y pedir apoyo a tiempo.
            </p>
          </div>
          <button type="button" onclick="event.stopPropagation(); abrirGuia('adolescentes')" class="w-full pt-4 border-t border-slate-200/60 flex items-center justify-between text-sm font-bold text-calma-600 hover:text-calma-700 cursor-pointer">
            <span>Leer guía completa</span>
            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </button>
        </article>

      </div>

    </div>
  </section>

  <!-- 3. MATERIALES DESCARGABLES (PDFs REALES + VISTA PREVIA) -->
  <section class="py-16 bg-arena-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="text-center mb-12">
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-3">
          Materiales Descargables Gratuitos
        </h2>
        <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto">
          Visualiza la información aquí mismo o descarga los archivos PDF listos para guardar o imprimir para tu diario emocional.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Material 1 -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 flex flex-col justify-between gap-6 shadow-sm hover:shadow-md transition">
          <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center text-2xl shrink-0">
              <i class="fa-regular fa-file-pdf"></i>
            </div>
            <div class="min-w-0 flex-1">
              <h4 class="text-lg font-bold text-slate-800">Plantilla de Autorregistro TCC</h4>
              <p class="text-sm sm:text-base text-slate-600 leading-relaxed mt-1">
                Situación → Pensamiento → Emoción → Conducta
              </p>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <button type="button" onclick="abrirPreviewMaterial('tcc')"
                    class="bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-sm px-4 py-2.5 rounded-xl border border-slate-200 transition cursor-pointer">
              Ver info
            </button>
            <a href="{{ asset('docs/plantilla-autorregistro-tcc.pdf') }}"
               download="Plantilla_Autorregistro_TCC.pdf"
               onclick="mostrarToastDescarga('Plantilla de Autorregistro TCC (PDF)')"
               class="inline-flex items-center gap-2 bg-calma-500 hover:bg-calma-600 text-white font-bold text-sm px-5 py-2.5 rounded-xl shadow-xs transition">
              <i class="fa-solid fa-download"></i>
              <span>Descargar</span>
            </a>
          </div>
        </div>

        <!-- Material 2 -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 flex flex-col justify-between gap-6 shadow-sm hover:shadow-md transition">
          <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center text-2xl shrink-0">
              <i class="fa-regular fa-file-pdf"></i>
            </div>
            <div class="min-w-0 flex-1">
              <h4 class="text-lg font-bold text-slate-800">Guía de Higiene del Sueño</h4>
              <p class="text-sm sm:text-base text-slate-600 leading-relaxed mt-1">
                10 Pautas para conciliar un descanso reparador
              </p>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <button type="button" onclick="abrirPreviewMaterial('higiene')"
                    class="bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-sm px-4 py-2.5 rounded-xl border border-slate-200 transition cursor-pointer">
              Ver info
            </button>
            <a href="{{ asset('docs/guia-higiene-sueno.pdf') }}"
               download="Guia_Higiene_del_Sueno.pdf"
               onclick="mostrarToastDescarga('Guía de Higiene del Sueño (PDF)')"
               class="inline-flex items-center gap-2 bg-calma-500 hover:bg-calma-600 text-white font-bold text-sm px-5 py-2.5 rounded-xl shadow-xs transition">
              <i class="fa-solid fa-download"></i>
              <span>Descargar</span>
            </a>
          </div>
        </div>

        <!-- Material 3 -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 flex flex-col justify-between gap-6 shadow-sm hover:shadow-md transition">
          <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center text-2xl shrink-0">
              <i class="fa-regular fa-file-pdf"></i>
            </div>
            <div class="min-w-0 flex-1">
              <h4 class="text-lg font-bold text-slate-800">Plan de Calma para Crisis de Ansiedad</h4>
              <p class="text-sm sm:text-base text-slate-600 leading-relaxed mt-1">
                Protocolo rápido 4-7-8 y anclaje 5-4-3-2-1
              </p>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <button type="button" onclick="abrirPreviewMaterial('crisis')"
                    class="bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-sm px-4 py-2.5 rounded-xl border border-slate-200 transition cursor-pointer">
              Ver info
            </button>
            <a href="{{ asset('docs/plan-calma-crisis-ansiedad.pdf') }}"
               download="Plan_Calma_Crisis_Ansiedad.pdf"
               onclick="mostrarToastDescarga('Plan de Calma para Crisis de Ansiedad (PDF)')"
               class="inline-flex items-center gap-2 bg-calma-500 hover:bg-calma-600 text-white font-bold text-sm px-5 py-2.5 rounded-xl shadow-xs transition">
              <i class="fa-solid fa-download"></i>
              <span>Descargar</span>
            </a>
          </div>
        </div>

        <!-- Material 4 -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200 flex flex-col justify-between gap-6 shadow-sm hover:shadow-md transition">
          <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center text-2xl shrink-0">
              <i class="fa-regular fa-file-pdf"></i>
            </div>
            <div class="min-w-0 flex-1">
              <h4 class="text-lg font-bold text-slate-800">Rueda Emocional y Diario de Autocuidado</h4>
              <p class="text-sm sm:text-base text-slate-600 leading-relaxed mt-1">
                Registro semanal de emociones y gratitud
              </p>
            </div>
          </div>
          <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <button type="button" onclick="abrirPreviewMaterial('diario')"
                    class="bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-sm px-4 py-2.5 rounded-xl border border-slate-200 transition cursor-pointer">
              Ver info
            </button>
            <a href="{{ asset('docs/diario-emocional-gratitud.pdf') }}"
               download="Diario_Emocional_Autocuidado.pdf"
               onclick="mostrarToastDescarga('Rueda Emocional y Diario de Autocuidado (PDF)')"
               class="inline-flex items-center gap-2 bg-calma-500 hover:bg-calma-600 text-white font-bold text-sm px-5 py-2.5 rounded-xl shadow-xs transition">
              <i class="fa-solid fa-download"></i>
              <span>Descargar</span>
            </a>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- MODAL INTERACTIVO PARA LEER GUÍAS COMPLETAS Y VISTA PREVIA DE MATERIALES -->
  <div id="modal-recurso" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-titulo">
    <div id="modal-panel" class="bg-white rounded-3xl max-w-2xl w-full max-h-[88vh] overflow-y-auto shadow-2xl border border-slate-200 relative">
      
      <!-- Cabecera del Modal -->
      <div class="sticky top-0 bg-white/95 backdrop-blur-md px-6 sm:px-8 py-5 border-b border-slate-100 flex items-start justify-between gap-4 z-10">
        <div>
          <div class="flex items-center gap-2 mb-1.5">
            <span id="modal-badge" class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-calma-100 text-calma-800"></span>
            <span id="modal-meta" class="text-sm text-slate-500"></span>
          </div>
          <h3 id="modal-titulo" class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-snug"></h3>
        </div>
        <button type="button" onclick="cerrarModalRecurso()" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center shrink-0 transition cursor-pointer" aria-label="Cerrar ventana">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Cuerpo del Modal -->
      <div id="modal-cuerpo" class="px-6 sm:px-8 py-6 space-y-5 text-base text-slate-700 leading-relaxed">
      </div>

      <!-- Pie del Modal -->
      <div class="sticky bottom-0 bg-slate-50 px-6 sm:px-8 py-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <a id="modal-btn-descarga" href="#" download class="hidden inline-flex items-center gap-2 bg-calma-500 hover:bg-calma-600 text-white font-bold text-sm px-5 py-2.5 rounded-xl shadow-sm transition">
          <i class="fa-solid fa-download"></i>
          <span>Descargar PDF</span>
        </a>
        <a href="{{ url('/contacto') }}" class="inline-flex items-center gap-2 text-sm font-bold text-calma-700 hover:text-calma-800 bg-calma-50 hover:bg-calma-100 px-4 py-2.5 rounded-xl border border-calma-200 transition">
          <i class="fa-solid fa-headset"></i>
          <span>¿Necesitas orientación? Contáctanos</span>
        </a>
        <button type="button" onclick="cerrarModalRecurso()" class="ml-auto bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold text-sm px-5 py-2.5 rounded-xl transition cursor-pointer">
          Cerrar
        </button>
      </div>

    </div>
  </div>

  <!-- Toast de confirmación de descarga -->
  <div id="toast-descarga" class="hidden fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-xl flex items-center gap-3 text-sm sm:text-base border border-slate-700">
    <i class="fa-solid fa-circle-check text-emerald-400 text-lg"></i>
    <div>
      <strong class="block font-bold">Descarga iniciada</strong>
      <span id="toast-descarga-nombre" class="text-slate-300 text-sm"></span>
    </div>
  </div>

@endsection

@push('scripts')
<script>
  // =========================================================================
  // 1. RESPIRACIÓN GUIADA 4-7-8
  // =========================================================================
  let breathingInterval = null;
  let isBreathing = false;
  let currentPhase = 'idle';
  let secondsRemaining = 0;

  const circle = document.getElementById('breath-circle');
  const pulse = document.getElementById('breath-pulse');
  const actionText = document.getElementById('breath-action');
  const timerText = document.getElementById('breath-timer');
  const hintText = document.getElementById('breath-hint');
  const btnText = document.getElementById('breath-btn-text');
  const btnIcon = document.getElementById('breath-icon');

  function toggleBreathing() {
    if (isBreathing) {
      pauseBreathing();
    } else {
      startBreathing();
    }
  }

  function startBreathing() {
    isBreathing = true;
    btnText.textContent = 'Pausar Práctica';
    btnIcon.classList.remove('fa-play');
    btnIcon.classList.add('fa-pause');
    runPhase('inhale');
  }

  function pauseBreathing() {
    isBreathing = false;
    clearInterval(breathingInterval);
    btnText.textContent = 'Reanudar Práctica';
    btnIcon.classList.remove('fa-pause');
    btnIcon.classList.add('fa-play');
    hintText.textContent = 'Pausa tomada. Respira a tu ritmo natural.';
  }

  function resetBreathing() {
    isBreathing = false;
    clearInterval(breathingInterval);
    currentPhase = 'idle';
    actionText.textContent = 'Listo';
    timerText.textContent = '--';
    hintText.textContent = 'Haz clic en "Iniciar Práctica" para comenzar.';
    btnText.textContent = 'Iniciar Práctica Guiada';
    btnIcon.classList.remove('fa-pause');
    btnIcon.classList.add('fa-play');
    circle.style.transform = 'scale(1)';
    pulse.style.transform = 'scale(1)';
  }

  function runPhase(phase) {
    if (!isBreathing) return;

    currentPhase = phase;
    if (phase === 'inhale') {
      secondsRemaining = 4;
      actionText.textContent = 'Inhala';
      hintText.textContent = 'Inhala lenta y profundamente por tu nariz (4 seg)...';
      circle.style.transform = 'scale(1.25)';
      pulse.style.transform = 'scale(1.35)';
    } else if (phase === 'hold') {
      secondsRemaining = 7;
      actionText.textContent = 'Sostén';
      hintText.textContent = 'Mantén el aire con calma en tus pulmones (7 seg)...';
      circle.style.transform = 'scale(1.25)';
      pulse.style.transform = 'scale(1.30)';
    } else if (phase === 'exhale') {
      secondsRemaining = 8;
      actionText.textContent = 'Exhala';
      hintText.textContent = 'Suelta el aire por la boca lentamente con un suspiro (8 seg)...';
      circle.style.transform = 'scale(0.9)';
      pulse.style.transform = 'scale(0.95)';
    }

    timerText.textContent = secondsRemaining;

    breathingInterval = setInterval(() => {
      secondsRemaining--;
      timerText.textContent = secondsRemaining;

      if (secondsRemaining <= 0) {
        clearInterval(breathingInterval);
        if (currentPhase === 'inhale') {
          runPhase('hold');
        } else if (currentPhase === 'hold') {
          runPhase('exhale');
        } else if (currentPhase === 'exhale') {
          runPhase('inhale');
        }
      }
    }, 1000);
  }

  // =========================================================================
  // 2. PROGRESO INTERACTIVO GROUNDING 5-4-3-2-1
  // =========================================================================
  const groundingChecks = document.querySelectorAll('.grounding-check');
  const groundingProgress = document.getElementById('grounding-progress');
  const groundingStatusMsg = document.getElementById('grounding-status-msg');

  function updateGroundingProgress() {
    let completados = 0;
    groundingChecks.forEach(cb => {
      if (cb.checked) completados++;
    });
    if (groundingProgress) {
      groundingProgress.textContent = completados + '/5 pasos';
      if (completados === 5) {
        groundingProgress.className = 'text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700';
      } else {
        groundingProgress.className = 'text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600';
      }
    }
    if (groundingStatusMsg) {
      if (completados === 5) {
        groundingStatusMsg.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-600"></i> ¡Anclaje completado! Respira y date crédito.';
      } else if (completados > 0) {
        groundingStatusMsg.innerHTML = '<i class="fa-solid fa-leaf"></i> Muy bien, continúa a tu propio ritmo.';
      } else {
        groundingStatusMsg.innerHTML = '<i class="fa-solid fa-leaf"></i> Marca cada paso conforme lo completes';
      }
    }
  }

  groundingChecks.forEach(cb => cb.addEventListener('change', updateGroundingProgress));

  function resetGrounding() {
    groundingChecks.forEach(cb => { cb.checked = false; });
    updateGroundingProgress();
  }

  // =========================================================================
  // 3. FILTRO DE ARTÍCULOS PSICOEDUCATIVOS
  // =========================================================================
  function filtrarArticulos(categoria, boton) {
    document.querySelectorAll('.btn-filtro-recurso').forEach(btn => {
      btn.classList.remove('bg-calma-500', 'text-white', 'shadow-sm');
      btn.classList.add('bg-slate-100', 'text-slate-600');
    });
    if (boton) {
      boton.classList.remove('bg-slate-100', 'text-slate-600');
      boton.classList.add('bg-calma-500', 'text-white', 'shadow-sm');
    }
    document.querySelectorAll('.articulo-card').forEach(card => {
      if (categoria === 'todos' || card.getAttribute('data-cat') === categoria) {
        card.classList.remove('hidden');
      } else {
        card.classList.add('hidden');
      }
    });
  }

  // =========================================================================
  // 4. BASE DE CONTENIDO COMPLETO PARA GUÍAS Y VISTA PREVIA DE PDFs
  // =========================================================================
  const guiasContenido = {
    panico: {
      badge: 'Ansiedad',
      badgeClass: 'bg-calma-100 text-calma-800',
      meta: 'Lectura: 4 min • Guía Clínica',
      titulo: '5 Técnicas para controlar los ataques de pánico antes de que escalen',
      html: `
        <p class="text-slate-600">Un ataque de pánico ocurre cuando la amígdala cerebral interpreta una señal interna o externa como peligro inminente y dispara la respuesta de <strong>lucha o huida</strong>. Aunque la taquicardia, el mareo o la falta de aire se sienten muy intensos, no representan un peligro vital.</p>
        <div class="bg-calma-50/70 p-5 rounded-2xl border border-calma-100 space-y-2.5">
          <h4 class="font-bold text-calma-800 text-base">5 pasos de contención inmediata:</h4>
          <ol class="list-decimal pl-5 space-y-2 text-sm sm:text-base text-slate-700 leading-relaxed">
            <li><strong>Nombra lo que pasa:</strong> Repítete "Esto es ansiedad, es incómodo pero no peligroso; bajará en unos minutos". Evita luchar contra las sensaciones.</li>
            <li><strong>Alarga tu exhalación (4-7-8):</strong> No intentes meter aire rápido; enfócate en soltar el aire lento durante 6 a 8 segundos para activar el nervio vago.</li>
            <li><strong>Temperatura fría en muñecas o rostro:</strong> El agua fría activa el reflejo de inmersión mamífero, desacelerando el ritmo cardíaco de forma natural.</li>
            <li><strong>Anclaje sensorial 5-4-3-2-1:</strong> Describe objetos reales en voz baja (color, textura, temperatura) para sacar la atención de los pensamientos catastróficos.</li>
            <li><strong>Relaja hombros y mandíbula:</strong> Suelta los puños, despega la lengua del paladar y apoya ambos pies firmes en el piso.</li>
          </ol>
        </div>
        <p class="text-sm text-slate-600 leading-relaxed"><strong>Cuándo pedir apoyo profesional:</strong> Si los episodios se repiten o comienzas a evitar lugares por miedo a sentirlos de nuevo, la Terapia Cognitivo-Conductual (TCC) tiene alta efectividad.</p>
      `
    },
    burnout: {
      badge: 'Estrés Laboral',
      badgeClass: 'bg-salvia-100 text-salvia-800',
      meta: 'Lectura: 5 min • Guía Clínica',
      titulo: 'Burnout: Señales tempranas del agotamiento mental y cómo poner límites',
      html: `
        <p class="text-slate-600">El síndrome de <strong>burnout</strong> o desgaste ocupacional no es simple cansancio de viernes; es un estado de agotamiento físico, emocional y cognitivo sostenido que no se resuelve con un fin de semana de descanso.</p>
        <div class="bg-salvia-50/70 p-5 rounded-2xl border border-salvia-100 space-y-2.5">
          <h4 class="font-bold text-salvia-800 text-base">Señales tempranas de alerta:</h4>
          <ul class="list-disc pl-5 space-y-1.5 text-sm sm:text-base text-slate-700 leading-relaxed">
            <li>Despertar cansado incluso después de dormir 7 u 8 horas.</li>
            <li>Cinismo, irritabilidad o desconexión emocional frente a tareas o personas.</li>
            <li>Dificultad para concentrarse y sensación constante de que nunca es suficiente.</li>
          </ul>
        </div>
        <div class="bg-arena-50 p-5 rounded-2xl border border-slate-200 space-y-2.5">
          <h4 class="font-bold text-slate-800 text-base">Fórmulas asertivas para poner límites sin culpa:</h4>
          <ul class="list-disc pl-5 space-y-1.5 text-sm sm:text-base text-slate-700 leading-relaxed">
            <li><em>"Puedo apoyarte con esto, pero para entregarlo bien tendría que mover la entrega de X para mañana."</em></li>
            <li><em>"Mi horario de atención termina a las 18:00; lo reviso a primera hora mañana."</em></li>
            <li>Bloquea en tu agenda 20 minutos reales de comida y micro-pausas de 5 minutos cada 90 minutos.</li>
          </ul>
        </div>
      `
    },
    duelo: {
      badge: 'Duelo & Afecto',
      badgeClass: 'bg-lavanda-100 text-lavanda-800',
      meta: 'Lectura: 6 min • Tanatología',
      titulo: 'Las etapas del duelo no son lineales: cómo acompañarte con compasión',
      html: `
        <p class="text-slate-600">Muchas personas se angustian creyendo que el duelo debe avanzar en orden rígido (negación, ira, negociación, tristeza, aceptación). En la práctica clínica sabemos que el duelo se parece más a las <strong>olas del mar</strong>: hay días tranquilos y fechas donde la ola vuelve con fuerza.</p>
        <div class="bg-lavanda-50/70 p-5 rounded-2xl border border-lavanda-100 space-y-2.5">
          <h4 class="font-bold text-lavanda-800 text-base">Principios para transitar una pérdida:</h4>
          <ul class="list-disc pl-5 space-y-2 text-sm sm:text-base text-slate-700 leading-relaxed">
            <li><strong>Permiso para sentir sin calendario:</strong> No existe un tiempo único "correcto" para dejar de extrañar.</li>
            <li><strong>Modelo dual del duelo:</strong> Es sano alternar momentos de llorar y recordar con momentos de distraerse o retomar rutinas cotidianas.</li>
            <li><strong>Rituales significativos:</strong> Escribir una carta no enviada, encender una vela o hablar de recuerdos ayuda a integrar la pérdida.</li>
            <li><strong>Red de apoyo:</strong> Permitir que personas de confianza te acompañen en silencio o tareas prácticas reduce la sensación de aislamiento.</li>
          </ul>
        </div>
        <p class="text-sm text-slate-600 leading-relaxed">En MentalHealth &amp; Care contamos con nuestro <strong>Círculo de Acompañamiento en Duelo</strong> y atención tanatológica individual.</p>
      `
    },
    asertividad: {
      badge: 'Vínculos y Familia',
      badgeClass: 'bg-teal-100 text-teal-800',
      meta: 'Lectura: 5 min • Terapia Sistémica',
      titulo: 'Comunicación asertiva en pareja y familia: hablar sin herir ni callar',
      html: `
        <p class="text-slate-600">Cuando surge un conflicto solemos caer en dos extremos: callar para evitar problemas (pasividad) o reclamar desde el enojo generalizando con "siempre" o "nunca" (agresividad). La <strong>asertividad</strong> propone expresar necesidades claras cuidando el vínculo.</p>
        <div class="bg-teal-50/70 p-5 rounded-2xl border border-teal-100 space-y-2.5">
          <h4 class="font-bold text-teal-800 text-base">La fórmula de los 3 pasos ("Mensajes Yo"):</h4>
          <ol class="list-decimal pl-5 space-y-2 text-sm sm:text-base text-slate-700 leading-relaxed">
            <li><strong>Describe el hecho concreto sin juzgar:</strong> <em>"Cuando cambiamos los planes sin avisar..."</em></li>
            <li><strong>Expresa tu emoción en primera persona:</strong> <em>"...me siento abrumado y poco considerado..."</em></li>
            <li><strong>Pide una acción específica y viable:</strong> <em>"...¿podríamos avisarnos al menos con dos horas de anticipación?"</em></li>
          </ol>
        </div>
        <p class="text-sm text-slate-600 leading-relaxed">Tip clínico: Si la discusión supera el punto de calma, acuerden una pausa de 20 minutos para regularse y retomen la charla después.</p>
      `
    },
    sueno: {
      badge: 'Sueño & Hábitos',
      badgeClass: 'bg-amber-100 text-amber-800',
      meta: 'Lectura: 4 min • Salud Integral',
      titulo: 'Higiene digital y descanso mental: cómo desconectar antes de dormir',
      html: `
        <p class="text-slate-600">Revisar noticias, correos o redes sociales en la cama envía dos mensajes contradictorios al cerebro: la luz de la pantalla frena la melatonina y el contenido emocional mantiene activo el estado de alerta.</p>
        <div class="bg-amber-50/70 p-5 rounded-2xl border border-amber-100 space-y-2.5">
          <h4 class="font-bold text-amber-800 text-base">Rutina de transición de 30 minutos:</h4>
          <ul class="list-disc pl-5 space-y-1.5 text-sm sm:text-base text-slate-700 leading-relaxed">
            <li><strong>Minuto 0-10 (Descarga mental):</strong> Anota en papel los 3 pendientes de mañana para dejar de repasarlos mentalmente.</li>
            <li><strong>Minuto 10-20 (Luz cálida):</strong> Activa el modo descanso del teléfono, déjalo cargando lejos de la almohada y baja la intensidad de las luces.</li>
            <li><strong>Minuto 20-30 (Señal corporal):</strong> Ducha tibia, estiramientos suaves de cuello o 4 ciclos de respiración 4-7-8 ya acostado.</li>
          </ul>
        </div>
      `
    },
    adolescentes: {
      badge: 'Ansiedad & Juventud',
      badgeClass: 'bg-calma-100 text-calma-800',
      meta: 'Lectura: 5 min • Psicología Juvenil',
      titulo: 'Ansiedad académica y presión social: herramientas para estudiantes',
      html: `
        <p class="text-slate-600">El miedo a equivocarse suele disfrazarse de flojera o <strong>procrastinación</strong>: cuanto más grande percibimos una tarea o examen, más bloqueado se siente el cerebro para empezarla.</p>
        <div class="bg-calma-50/70 p-5 rounded-2xl border border-calma-100 space-y-2.5">
          <h4 class="font-bold text-calma-800 text-base">Estrategias prácticas para desbloquearse:</h4>
          <ul class="list-disc pl-5 space-y-2 text-sm sm:text-base text-slate-700 leading-relaxed">
            <li><strong>Regla de los 5 minutos:</strong> Comprométete a trabajar solo 5 minutos en el paso más pequeño (abrir el documento, leer una página). Empezar reduce la ansiedad anticipatoria.</li>
            <li><strong>Bloques Pomodoro suaves (25/5):</strong> 25 minutos de enfoque sin notificaciones seguidos de 5 minutos reales de estiramiento o agua.</li>
            <li><strong>Separa tu valor de una calificación:</strong> Una nota mide un desempeño puntual en un día concreto, nunca tu valor ni tu futuro completo.</li>
          </ul>
        </div>
      `
    }
  };

  const materialesPreview = {
    tcc: {
      badge: 'PDF Descargable',
      badgeClass: 'bg-red-100 text-red-700',
      meta: 'Hoja de trabajo TCC',
      titulo: 'Plantilla de Autorregistro TCC',
      archivo: "{{ asset('docs/plantilla-autorregistro-tcc.pdf') }}",
      nombreArchivo: 'Plantilla_Autorregistro_TCC.pdf',
      html: `
        <p class="text-slate-600">Esta plantilla te permite analizar situaciones difíciles siguiendo el modelo cognitivo-conductual en 5 columnas:</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm leading-relaxed">
          <div class="p-3.5 bg-arena-50 rounded-xl border border-slate-200"><strong>1. Situación:</strong> ¿Qué pasó, dónde y con quién?</div>
          <div class="p-3.5 bg-arena-50 rounded-xl border border-slate-200"><strong>2. Pensamiento automático:</strong> ¿Qué idea cruzó tu mente?</div>
          <div class="p-3.5 bg-arena-50 rounded-xl border border-slate-200"><strong>3. Emoción (0-100%):</strong> ¿Qué sentiste y qué intensidad tuvo?</div>
          <div class="p-3.5 bg-arena-50 rounded-xl border border-slate-200"><strong>4. Pensamiento alternativo:</strong> ¿Qué otra explicación realista existe?</div>
        </div>
        <p class="text-sm text-slate-600 leading-relaxed">Incluye un ejemplo clínico resuelto y dos hojas de registro listas para imprimir o llenar en PDF.</p>
      `
    },
    higiene: {
      badge: 'PDF Descargable',
      badgeClass: 'bg-red-100 text-red-700',
      meta: 'Guía práctica',
      titulo: 'Guía de Higiene del Sueño (10 Pautas)',
      archivo: "{{ asset('docs/guia-higiene-sueno.pdf') }}",
      nombreArchivo: 'Guia_Higiene_del_Sueno.pdf',
      html: `
        <p class="text-slate-600">Resumen de las 10 pautas clínicas recomendadas para mejorar la calidad del descanso nocturno:</p>
        <ul class="list-disc pl-5 space-y-2 text-sm sm:text-base text-slate-700 leading-relaxed">
          <li>Mantener un horario fijo al despertar todos los días.</li>
          <li>Desconexión de pantallas 60 minutos antes de dormir.</li>
          <li>Evitar cafeína y estimulantes después de las 15:00 hrs.</li>
          <li>Aplicar la regla de los 20 minutos si aparece inquietud en la cama.</li>
          <li>Exposición a 15 minutos de luz solar natural por la mañana.</li>
        </ul>
      `
    },
    crisis: {
      badge: 'PDF Descargable',
      badgeClass: 'bg-red-100 text-red-700',
      meta: 'Protocolo rápido',
      titulo: 'Plan de Calma para Crisis de Ansiedad',
      archivo: "{{ asset('docs/plan-calma-crisis-ansiedad.pdf') }}",
      nombreArchivo: 'Plan_Calma_Crisis_Ansiedad.pdf',
      html: `
        <p class="text-slate-600">Guía portátil paso a paso para consultar en momentos de sobrecarga emocional o ataque de pánico:</p>
        <ul class="list-disc pl-5 space-y-2 text-sm sm:text-base text-slate-700 leading-relaxed">
          <li><strong>Paso 1:</strong> Protocolo de respiración 4-7-8 para frenar la hiperventilación.</li>
          <li><strong>Paso 2:</strong> Checklist de anclaje sensorial 5-4-3-2-1.</li>
          <li><strong>Paso 3:</strong> Frases de contención y teléfonos de orientación inmediata.</li>
        </ul>
      `
    },
    diario: {
      badge: 'PDF Descargable',
      badgeClass: 'bg-red-100 text-red-700',
      meta: 'Autocuidado diario',
      titulo: 'Rueda Emocional y Diario de Autocuidado',
      archivo: "{{ asset('docs/diario-emocional-gratitud.pdf') }}",
      nombreArchivo: 'Diario_Emocional_Autocuidado.pdf',
      html: `
        <p class="text-slate-600">Herramienta breve de 5 minutos diarios para identificar emociones primarias, reconocer necesidades básicas y registrar 3 momentos positivos del día.</p>
      `
    }
  };

  const modalRecurso = document.getElementById('modal-recurso');
  const modalPanel = document.getElementById('modal-panel');
  const modalBadge = document.getElementById('modal-badge');
  const modalMeta = document.getElementById('modal-meta');
  const modalTitulo = document.getElementById('modal-titulo');
  const modalCuerpo = document.getElementById('modal-cuerpo');
  const modalBtnDescarga = document.getElementById('modal-btn-descarga');

  function abrirGuia(clave) {
    const data = guiasContenido[clave];
    if (!data) return;
    modalBadge.className = 'text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md ' + data.badgeClass;
    modalBadge.textContent = data.badge;
    modalMeta.textContent = data.meta;
    modalTitulo.textContent = data.titulo;
    modalCuerpo.innerHTML = data.html;
    modalBtnDescarga.classList.add('hidden');
    modalRecurso.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  }

  function abrirPreviewMaterial(clave) {
    const data = materialesPreview[clave];
    if (!data) return;
    modalBadge.className = 'text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md ' + data.badgeClass;
    modalBadge.textContent = data.badge;
    modalMeta.textContent = data.meta;
    modalTitulo.textContent = data.titulo;
    modalCuerpo.innerHTML = data.html;
    modalBtnDescarga.href = data.archivo;
    modalBtnDescarga.setAttribute('download', data.nombreArchivo);
    modalBtnDescarga.onclick = function () { mostrarToastDescarga(data.titulo); };
    modalBtnDescarga.classList.remove('hidden');
    modalRecurso.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  }

  function cerrarModalRecurso() {
    modalRecurso.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }

  if (modalRecurso) {
    modalRecurso.addEventListener('click', function (e) {
      if (e.target === modalRecurso) {
        cerrarModalRecurso();
      }
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modalRecurso && !modalRecurso.classList.contains('hidden')) {
      cerrarModalRecurso();
    }
  });

  // =========================================================================
  // 5. TOAST DE DESCARGA DE PDF
  // =========================================================================
  let toastTimeout = null;
  function mostrarToastDescarga(nombre) {
    const toast = document.getElementById('toast-descarga');
    const toastNombre = document.getElementById('toast-descarga-nombre');
    if (!toast || !toastNombre) return;
    toastNombre.textContent = nombre;
    toast.classList.remove('hidden');
    clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
      toast.classList.add('hidden');
    }, 3500);
  }
</script>
@endpush
