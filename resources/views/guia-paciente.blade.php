@extends('layouts.app')

@section('title', 'MentalHealth & Care - Guía para tu Primera Sesión Terapéutica')

@section('content')

  <!-- Cabecera -->
  <section class="bg-gradient-to-b from-calma-50 to-white py-14 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
      <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
        Tu Primer Paso
      </span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 mt-3 mb-4">
        Guía para tu Primera Sesión
      </h1>
      <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
        Es completamente normal sentir nerviosismo, curiosidad o incertidumbre antes de comenzar. Aquí te explicamos qué esperar, cómo prepararte y desmitificamos la psicoterapia.
      </p>
    </div>
  </section>

  <!-- 1. ¿QUÉ ESPERAR EN TU PRIMERA CONSULTA? -->
  <section class="py-16 bg-arena-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
      
      <div class="text-center mb-12">
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-3">
          ¿Qué ocurre realmente en la primera cita?
        </h2>
        <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto">
          La primera sesión se conoce como <em>encuadre y evaluación inicial</em>. No estás en un interrogatorio ni bajo un juicio moral.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-3">
          <div class="w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl font-bold">
            1
          </div>
          <h3 class="text-xl font-bold text-slate-800">Conexión y Escucha</h3>
          <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            Tu especialista te invitará a hablar sobre el motivo que te trajo a consulta hoy, qué emociones has experimentado recientemente y cuáles son tus principales preocupaciones.
          </p>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-3">
          <div class="w-12 h-12 rounded-2xl bg-salvia-100 text-salvia-600 flex items-center justify-center text-xl font-bold">
            2
          </div>
          <h3 class="text-xl font-bold text-slate-800">El "Encuadre"</h3>
          <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            Se explican las reglas del espacio: confidencialidad médica, duración de las sesiones (50-60 min), periodicidad sugerida y canales de comunicación entre sesiones.
          </p>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-3">
          <div class="w-12 h-12 rounded-2xl bg-lavanda-100 text-lavanda-600 flex items-center justify-center text-xl font-bold">
            3
          </div>
          <h3 class="text-xl font-bold text-slate-800">Objetivos en Conjunto</h3>
          <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            No se te impondrán metas arbitrarias. Terapeuta y paciente acuerdan juntos hacia dónde desean caminar (ej. aprender a regular la ansiedad, superar un duelo o poner límites).
          </p>
        </div>

      </div>

    </div>
  </section>

  <!-- 2. MITOS VS REALIDADES SOBRE LA TERAPIA -->
  <section class="py-16 bg-white border-y border-slate-100">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
      
      <div class="text-center mb-12 max-w-2xl mx-auto">
        <span class="text-xs font-bold uppercase tracking-wider text-salvia-600 bg-salvia-50 px-3 py-1 rounded-full">
          Claridad y Empatía
        </span>
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-3 mb-3">
          Mitos vs. Realidades
        </h2>
        <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
          Superar prejuicios sociales es el primer paso para acceder a un bienestar emocional pleno.
        </p>
      </div>

      <div class="space-y-5">
        
        <!-- Mito 1 -->
        <div class="grid grid-cols-1 md:grid-cols-2 rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
          <div class="bg-rose-50/70 p-6 sm:p-7 border-b md:border-b-0 md:border-r border-rose-100 flex items-start gap-3.5">
            <span class="px-2.5 py-1 rounded-full bg-rose-200 text-rose-800 font-bold text-xs uppercase tracking-wider shrink-0">
              MITO
            </span>
            <div>
              <h3 class="text-base font-bold text-rose-900 mb-1.5">"Ir a terapia es solo para personas con problemas muy graves o 'locas'."</h3>
              <p class="text-sm text-rose-800 leading-relaxed">Falso estigma arraigado durante décadas en la sociedad.</p>
            </div>
          </div>
          <div class="bg-emerald-50/70 p-6 sm:p-7 flex items-start gap-3.5">
            <span class="px-2.5 py-1 rounded-full bg-emerald-200 text-emerald-800 font-bold text-xs uppercase tracking-wider shrink-0">
              REAL
            </span>
            <div>
              <h3 class="text-base font-bold text-emerald-950 mb-1.5">Cualquier persona puede beneficiarse de la terapia.</h3>
              <p class="text-sm text-emerald-900 leading-relaxed">Es un espacio de autoconocimiento, gestión del estrés, prevención y crecimiento personal, antes de que el malestar se convierta en una crisis.</p>
            </div>
          </div>
        </div>

        <!-- Mito 2 -->
        <div class="grid grid-cols-1 md:grid-cols-2 rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
          <div class="bg-rose-50/70 p-6 sm:p-7 border-b md:border-b-0 md:border-r border-rose-100 flex items-start gap-3.5">
            <span class="px-2.5 py-1 rounded-full bg-rose-200 text-rose-800 font-bold text-xs uppercase tracking-wider shrink-0">
              MITO
            </span>
            <div>
              <h3 class="text-base font-bold text-rose-900 mb-1.5">"El terapeuta me va a decir qué hacer con mi vida y solucionará todo."</h3>
              <p class="text-sm text-rose-800 leading-relaxed">Expectativa pasiva de que el terapeuta da órdenes o consejos mágicos.</p>
            </div>
          </div>
          <div class="bg-emerald-50/70 p-6 sm:p-7 flex items-start gap-3.5">
            <span class="px-2.5 py-1 rounded-full bg-emerald-200 text-emerald-800 font-bold text-xs uppercase tracking-wider shrink-0">
              REAL
            </span>
            <div>
              <h3 class="text-base font-bold text-emerald-950 mb-1.5">El terapeuta te brinda herramientas y preguntas reflexivas.</h3>
              <p class="text-sm text-emerald-900 leading-relaxed">No toma decisiones por ti ni te juzga; te acompaña a clarificar tus propios valores y recuperar tu capacidad de decisión autónoma.</p>
            </div>
          </div>
        </div>

        <!-- Mito 3 -->
        <div class="grid grid-cols-1 md:grid-cols-2 rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
          <div class="bg-rose-50/70 p-6 sm:p-7 border-b md:border-b-0 md:border-r border-rose-100 flex items-start gap-3.5">
            <span class="px-2.5 py-1 rounded-full bg-rose-200 text-rose-800 font-bold text-xs uppercase tracking-wider shrink-0">
              MITO
            </span>
            <div>
              <h3 class="text-base font-bold text-rose-900 mb-1.5">"Pedir ayuda psicológica es una señal de debilidad o incapacidad."</h3>
              <p class="text-sm text-rose-800 leading-relaxed">Creencia de que uno debe "aguantar y poder con todo solo".</p>
            </div>
          </div>
          <div class="bg-emerald-50/70 p-6 sm:p-7 flex items-start gap-3.5">
            <span class="px-2.5 py-1 rounded-full bg-emerald-200 text-emerald-800 font-bold text-xs uppercase tracking-wider shrink-0">
              REAL
            </span>
            <div>
              <h3 class="text-base font-bold text-emerald-950 mb-1.5">Pedir apoyo requiere valentía, consciencia y madurez.</h3>
              <p class="text-sm text-emerald-900 leading-relaxed">Reconocer nuestras vulnerabilidades y trabajarlas activamente es el signo más claro de fortaleza y responsabilidad emocional.</p>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- 3. MARCO DE CONFIDENCIALIDAD Y PROTOCOLO DE URGENCIAS -->
  <section class="py-16 bg-arena-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
        
        <!-- Tarjeta de Confidencialidad -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl mb-4">
              <i class="fa-solid fa-user-shield"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-3">Confidencialidad Paciente-Terapeuta</h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-5">
              Todo lo conversado dentro de la sesión está protegido bajo estricto <strong>secreto profesional</strong> y regulado por la normativa de salud correspondiente. Ni familiares, ni empresas ni terceras personas pueden acceder a tu expediente clínico sin tu consentimiento expreso por escrito.
            </p>
            <div class="text-sm text-slate-600 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-100">
              <em>*Única excepción ética y legal:</em> Cuando exista evidencia clara de riesgo inminente para tu vida o la de un tercero, donde se activará la red de auxilio correspondiente.
            </div>
          </div>
        </div>

        <!-- Tarjeta de Recomendaciones para tu Sesión -->
        <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-salvia-100 text-salvia-600 flex items-center justify-center text-xl mb-4">
              <i class="fa-solid fa-list-check"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-3">Recomendaciones para tu Sesión</h3>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-4">
              Consejos prácticos para que tu consulta sea cómoda y provechosa:
            </p>
            <ul class="text-sm sm:text-base space-y-3 text-slate-700 leading-relaxed mb-6">
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-check text-salvia-500 mt-1"></i>
                <span><strong>Puntualidad:</strong> Conéctate o llega 5-10 minutos antes para aclimatarte sin prisas.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-check text-salvia-500 mt-1"></i>
                <span><strong>Privacidad:</strong> Si es virtual, busca una habitación tranquila y usa audífonos.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-check text-salvia-500 mt-1"></i>
                <span><strong>Cuaderno de notas:</strong> Puedes tener a la mano libreta para apuntar reflexiones o tareas.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-check text-salvia-500 mt-1"></i>
                <span><strong>Sin presiones:</strong> No tienes que contarlo todo de golpe; respeta tu propio ritmo.</span>
              </li>
            </ul>
          </div>

          <div class="pt-5 border-t border-slate-100">
            <a href="{{ url('/contacto') }}" class="w-full text-center bg-calma-500 hover:bg-calma-600 text-white font-bold py-3 rounded-xl block text-sm sm:text-base transition">
              Estoy listo para comenzar: Ir a Contacto
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>

@endsection
