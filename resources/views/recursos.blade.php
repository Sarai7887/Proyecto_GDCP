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
        Ponemos a tu disposición ejercicios interactivos de respiración guiada, técnicas de anclaje sensory-grounding y artículos formativos para cultivar tu serenidad en el día a día.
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
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-2 mb-2">
          Pausa Activa: Ejercicios de Descompresión
        </h2>
        <p class="text-sm text-slate-600">
          Si sientes tensión en el pecho o sobrecarga mental en este instante, tómate 2 minutos para realizar esta práctica guiada.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
        
        <!-- Widget 1: Respiración Guiada 4-7-8 -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between text-center relative overflow-hidden">
          <div class="absolute -top-12 -right-12 w-40 h-40 bg-calma-100/50 rounded-full blur-2xl pointer-events-none"></div>

          <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-calma-50 text-calma-700 text-xs font-bold mb-4">
              <i class="fa-solid fa-wind"></i> Técnica 4-7-8 (Dr. Andrew Weil)
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Respiración Diafragmática Guiada</h3>
            <p class="text-xs text-slate-500 mb-6">
              Inhala por la nariz (4s), sostén el aire suavemente (7s) y exhala por la boca (8s).
            </p>

            <!-- Círculo animado de respiración -->
            <div class="relative w-48 h-48 mx-auto my-4 flex items-center justify-center">
              <!-- Ondas exteriores -->
              <div id="breath-pulse" class="absolute inset-0 rounded-full bg-calma-100/60 transition-all duration-1000 ease-in-out scale-100"></div>
              
              <!-- Círculo interior interactivo -->
              <div id="breath-circle" class="relative z-10 w-36 h-36 rounded-full bg-gradient-to-tr from-calma-500 to-salvia-500 text-white flex flex-col items-center justify-center shadow-lg transition-transform duration-1000 ease-in-out">
                <span id="breath-action" class="text-xs font-bold uppercase tracking-wider">Listo</span>
                <span id="breath-timer" class="text-2xl font-mono font-extrabold my-0.5">--</span>
                <span class="text-[10px] text-calma-100">segundos</span>
              </div>
            </div>

            <!-- Indicador descriptivo -->
            <p id="breath-hint" class="text-xs font-semibold text-calma-700 h-6 mt-3">
              Haz clic en "Iniciar Práctica" para comenzar.
            </p>
          </div>

          <!-- Controles del ejercicio -->
          <div class="pt-6 border-t border-slate-100 flex items-center justify-center gap-3">
            <button id="btn-breath-toggle" onclick="toggleBreathing()" 
                    class="bg-calma-500 hover:bg-calma-600 text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-md transition flex items-center gap-2">
              <i class="fa-solid fa-play" id="breath-icon"></i>
              <span id="breath-btn-text">Iniciar Práctica Guiada</span>
            </button>
            <button onclick="resetBreathing()" class="text-xs text-slate-400 hover:text-slate-600 font-bold px-3 py-2 transition">
              Reiniciar
            </button>
          </div>
        </div>

        <!-- Widget 2: Técnica Grounding 5-4-3-2-1 -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between">
          <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-salvia-50 text-salvia-700 text-xs font-bold mb-4">
              <i class="fa-solid fa-anchor"></i> Anclaje al Presente
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Técnica de los 5 Sentidos (Grounding)</h3>
            <p class="text-xs text-slate-500 mb-4">
              Excelente para interrumpir espirales de pensamiento ansioso o momentos de despersonalización:
            </p>

            <div class="space-y-2 text-xs">
              <label class="flex items-center gap-3 p-2.5 rounded-xl bg-arena-50 hover:bg-calma-50/60 border border-slate-100 cursor-pointer transition">
                <input type="checkbox" class="rounded text-calma-500 focus:ring-calma-500">
                <span class="font-bold text-calma-700 w-5">5</span>
                <span class="text-slate-700">Identifica <strong>5 cosas que puedes ver</strong> a tu alrededor.</span>
              </label>

              <label class="flex items-center gap-3 p-2.5 rounded-xl bg-arena-50 hover:bg-calma-50/60 border border-slate-100 cursor-pointer transition">
                <input type="checkbox" class="rounded text-calma-500 focus:ring-calma-500">
                <span class="font-bold text-salvia-600 w-5">4</span>
                <span class="text-slate-700">Toca <strong>4 texturas u objetos físicos</strong> con tus manos.</span>
              </label>

              <label class="flex items-center gap-3 p-2.5 rounded-xl bg-arena-50 hover:bg-calma-50/60 border border-slate-100 cursor-pointer transition">
                <input type="checkbox" class="rounded text-calma-500 focus:ring-calma-500">
                <span class="font-bold text-lavanda-500 w-5">3</span>
                <span class="text-slate-700">Presta atención a <strong>3 sonidos distintos</strong> en el ambiente.</span>
              </label>

              <label class="flex items-center gap-3 p-2.5 rounded-xl bg-arena-50 hover:bg-calma-50/60 border border-slate-100 cursor-pointer transition">
                <input type="checkbox" class="rounded text-calma-500 focus:ring-calma-500">
                <span class="font-bold text-amber-600 w-5">2</span>
                <span class="text-slate-700">Percibe <strong>2 olores</strong> presentes en tu entorno.</span>
              </label>

              <label class="flex items-center gap-3 p-2.5 rounded-xl bg-arena-50 hover:bg-calma-50/60 border border-slate-100 cursor-pointer transition">
                <input type="checkbox" class="rounded text-calma-500 focus:ring-calma-500">
                <span class="font-bold text-teal-600 w-5">1</span>
                <span class="text-slate-700">Reconoce <strong>1 sabor</strong> o sensación en tu boca y bebe agua.</span>
              </label>
            </div>
          </div>

          <div class="pt-5 mt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <span>¿Completaste todos los pasos?</span>
            <span class="font-bold text-salvia-700 flex items-center gap-1">
              <i class="fa-solid fa-leaf"></i> Respira y date crédito
            </span>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- 2. ARTÍCULOS EDUCATIVOS DE SALUD MENTAL -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
          Lecturas de Bienestar
        </span>
        <h2 class="text-3xl font-bold text-slate-900 mt-2 mb-2">
          Artículos y Guías Psicoeducativas
        </h2>
        <p class="text-slate-600 text-sm">
          Información sustentada en psicología clínica explicada con sencillez y calidez.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- Artículo 1 -->
        <article class="bg-arena-50 rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta transition duration-300">
          <div>
            <div class="flex items-center justify-between mb-3">
              <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-calma-100 text-calma-800">
                Ansiedad
              </span>
              <span class="text-xs text-slate-500">Lectura: 4 min</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2 leading-snug">
              5 Técnicas para controlar los ataques de pánico antes de que escalen
            </h3>
            <p class="text-xs text-slate-600 leading-relaxed mb-4">
              Comprende por qué el cuerpo activa la respuesta de "lucha o huida" y cómo recuperar la sensación de seguridad corporal cuando sientes taquicardia o falta de aire.
            </p>
          </div>
          <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between text-xs font-bold text-calma-600">
            <span>Guía completa disponible</span>
            <i class="fa-solid fa-arrow-right"></i>
          </div>
        </article>

        <!-- Artículo 2 -->
        <article class="bg-arena-50 rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta transition duration-300">
          <div>
            <div class="flex items-center justify-between mb-3">
              <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-salvia-100 text-salvia-800">
                Estrés Laboral
              </span>
              <span class="text-xs text-slate-500">Lectura: 5 min</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2 leading-snug">
              Burnout: Señales tempranas del agotamiento mental y cómo poner límites
            </h3>
            <p class="text-xs text-slate-600 leading-relaxed mb-4">
              Aprende a diferenciar el cansancio habitual del síndrome de desgaste por empatía y trabajo excesivo, y descubre fórmulas asertivas para decir "no".
            </p>
          </div>
          <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between text-xs font-bold text-salvia-600">
            <span>Guía completa disponible</span>
            <i class="fa-solid fa-arrow-right"></i>
          </div>
        </article>

        <!-- Artículo 3 -->
        <article class="bg-arena-50 rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta transition duration-300">
          <div>
            <div class="flex items-center justify-between mb-3">
              <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-lavanda-100 text-lavanda-800">
                Duelo &amp; Afecto
              </span>
              <span class="text-xs text-slate-500">Lectura: 6 min</span>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-2 leading-snug">
              Las etapas del duelo no son lineales: cómo acompañarte con compasión
            </h3>
            <p class="text-xs text-slate-600 leading-relaxed mb-4">
              Desmitificamos la idea de que el duelo es una escalera progresiva. Validar la tristeza, el enojo o la nostalgia es parte fundamental de la sanación de una pérdida.
            </p>
          </div>
          <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between text-xs font-bold text-lavanda-600">
            <span>Guía completa disponible</span>
            <i class="fa-solid fa-arrow-right"></i>
          </div>
        </article>

      </div>

    </div>
  </section>

  <!-- 3. MATERIALES DESCARGABLES (PDFs) -->
  <section class="py-16 bg-arena-50 border-t border-slate-100">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
      
      <div class="text-center mb-10">
        <h2 class="text-2xl font-bold text-slate-900 mb-2">
          Materiales Descargables Gratuitos
        </h2>
        <p class="text-xs sm:text-sm text-slate-600">
          Guarda estas plantillas prácticas en tus dispositivos o imprímelas para tu diario emocional.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="bg-white p-6 rounded-2xl border border-slate-200 flex items-center justify-between shadow-sm">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-100 text-red-600 flex items-center justify-center text-xl">
              <i class="fa-regular fa-file-pdf"></i>
            </div>
            <div>
              <h4 class="text-sm font-bold text-slate-800">Plantilla de Autorregistro TCC</h4>
              <p class="text-[11px] text-slate-500">Situación → Pensamiento → Emoción → Conducta</p>
            </div>
          </div>
          <button onclick="alert('Descargando: Plantilla de Autorregistro TCC (PDF). Guardada con éxito.')" 
                  class="bg-calma-50 hover:bg-calma-500 text-calma-700 hover:text-white font-bold text-xs px-3.5 py-2 rounded-xl border border-calma-200 transition">
            Descargar
          </button>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 flex items-center justify-between shadow-sm">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-red-100 text-red-600 flex items-center justify-center text-xl">
              <i class="fa-regular fa-file-pdf"></i>
            </div>
            <div>
              <h4 class="text-sm font-bold text-slate-800">Guía de Higiene del Sueño</h4>
              <p class="text-[11px] text-slate-500">10 Pautas para conciliar un descanso reparador</p>
            </div>
          </div>
          <button onclick="alert('Descargando: Guía de Higiene del Sueño (PDF). Guardada con éxito.')" 
                  class="bg-calma-50 hover:bg-calma-500 text-calma-700 hover:text-white font-bold text-xs px-3.5 py-2 rounded-xl border border-calma-200 transition">
            Descargar
          </button>
        </div>

      </div>

    </div>
  </section>

@endsection

@push('scripts')
<script>
  let breathingInterval = null;
  let isBreathing = false;
  let currentPhase = 'idle'; // 'inhale', 'hold', 'exhale'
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
</script>
@endpush
