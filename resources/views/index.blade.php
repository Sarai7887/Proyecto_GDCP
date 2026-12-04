@extends('layouts.app')

@section('title', 'MentalHealth & Care - Un espacio seguro para tu bienestar emocional')

@section('content')

  <!-- 1. HERO SECTION -->
  <section class="relative bg-gradient-to-b from-calma-50 via-white to-arena-50 pt-12 pb-20 overflow-hidden">
    <!-- Círculos decorativos de fondo con desenfoque suave (efecto calma) -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-calma-100/50 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 rounded-full bg-salvia-100/40 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        
        <!-- Texto del Hero -->
        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-calma-100/80 text-calma-800 text-xs sm:text-sm font-semibold border border-calma-200">
            <span class="w-2 h-2 rounded-full bg-calma-500 animate-ping"></span>
            <i class="fa-solid fa-leaf text-salvia-600"></i>
            <span>Tu salud emocional merece tiempo, escucha y cuidado</span>
          </div>

          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
            Un espacio seguro para tu <span class="text-transparent bg-clip-text bg-gradient-to-r from-calma-600 via-calma-500 to-salvia-600">bienestar emocional</span>
          </h1>

          <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
            Encuentra acompañamiento psicológico cálido, empático y profesional con terapeutas certificados. Diseñado para escucharte sin juicios, ya sea en consulta presencial o desde la tranquilidad de tu hogar.
          </p>

          <!-- Botones de Acción Principal -->
          <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
            <a href="{{ url('/contacto') }}" 
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-calma-500 hover:bg-calma-600 text-white font-bold text-base px-8 py-3.5 rounded-2xl shadow-lg hover:shadow-calma-500/30 transition-all duration-300 transform hover:-translate-y-0.5">
              <i class="fa-solid fa-envelope"></i>
              <span>Contactar Ahora</span>
            </a>

            <a href="{{ url('/servicios') }}" 
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-white hover:bg-slate-50 text-calma-700 border border-calma-200 font-bold text-base px-7 py-3.5 rounded-2xl shadow-sm transition-all duration-200">
              <i class="fa-solid fa-hands-holding-child text-calma-500"></i>
              <span>Conocer Servicios</span>
            </a>
          </div>

          <!-- Sellos de Tranquilidad -->
          <div class="pt-6 border-t border-slate-200/70 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-slate-600">
            <div class="flex items-center justify-center lg:justify-start gap-2">
              <i class="fa-solid fa-user-shield text-salvia-500 text-base"></i>
              <span>100% Confidencial</span>
            </div>
            <div class="flex items-center justify-center lg:justify-start gap-2">
              <i class="fa-solid fa-certificate text-calma-500 text-base"></i>
              <span>Cédulas Profesionales</span>
            </div>
            <div class="flex items-center justify-center lg:justify-start gap-2">
              <i class="fa-solid fa-video text-lavanda-500 text-base"></i>
              <span>Virtual & Presencial</span>
            </div>
          </div>
        </div>

        <!-- Imagen / Ilustración Acogedora -->
        <div class="lg:col-span-5 relative">
          <div class="relative mx-auto max-w-md lg:max-w-none">
            <div class="overflow-hidden rounded-3xl shadow-2xl border-4 border-white bg-calma-100">
              <img src="{{ asset('img/foto-inicio.jpg') }}" 
                   alt="Sesión de escucha terapéutica cálida y empática" 
                   class="w-full h-80 sm:h-96 object-cover object-center transform hover:scale-105 transition duration-500">
            </div>

            <!-- Tarjeta Flotante: Mensaje de Calma -->
            <div class="absolute -bottom-6 -left-4 sm:-left-6 bg-white/95 backdrop-blur-md p-4 sm:p-5 rounded-2xl shadow-suave border border-calma-100 max-w-xs sm:max-w-sm">
              <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-salvia-100 flex items-center justify-center text-salvia-600 font-bold text-lg shrink-0">
                  <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <div>
                  <h4 class="text-sm font-bold text-slate-800">No tienes que poder con todo</h4>
                  <p class="text-sm text-slate-600 leading-relaxed">Pedir apoyo es el primer paso hacia tu tranquilidad.</p>
                </div>
              </div>
            </div>

            <!-- Tarjeta Flotante Superior: Sesiones Seguras -->
            <div class="hidden sm:block absolute -top-4 -right-4 bg-white/95 backdrop-blur-md px-4 py-2.5 rounded-2xl shadow-suave border border-calma-100">
              <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <span class="text-sm font-bold text-slate-700">Terapeutas disponibles hoy</span>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- 2. MÉTRICAS DE IMPACTO -->
  <section class="bg-white py-12 border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        
        <div class="p-4">
          <div class="text-3xl sm:text-4xl font-extrabold text-calma-600 mb-1">+5,400</div>
          <div class="text-base font-semibold text-slate-800">Pacientes Acompañados</div>
          <p class="text-sm text-slate-500 mt-1">En procesos individuales y familiares</p>
        </div>

        <div class="p-4">
          <div class="text-3xl sm:text-4xl font-extrabold text-salvia-600 mb-1">+25</div>
          <div class="text-base font-semibold text-slate-800">Especialistas Certificados</div>
          <p class="text-sm text-slate-500 mt-1">Psicólogos clínicos y psiquiatras</p>
        </div>

        <div class="p-4">
          <div class="text-3xl sm:text-4xl font-extrabold text-lavanda-500 mb-1">+180</div>
          <div class="text-base font-semibold text-slate-800">Talleres & Grupos</div>
          <p class="text-sm text-slate-500 mt-1">Mindfulness, duelo y habilidades</p>
        </div>

        <div class="p-4">
          <div class="text-3xl sm:text-4xl font-extrabold text-emerald-600 mb-1">98%</div>
          <div class="text-base font-semibold text-slate-800">Satisfacción y Calidez</div>
          <p class="text-sm text-slate-500 mt-1">Evaluación en primeras sesiones</p>
        </div>

      </div>
    </div>
  </section>

  <!-- 3. RESUMEN DE ÁREAS DE APOYO -->
  <section class="py-20 bg-arena-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
          Cuidado Especializado
        </span>
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-3 mb-4">
          Áreas en las que podemos acompañarte
        </h2>
        <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
          Cada proceso es único. Adaptamos la intervención a tu momento de vida, necesidades y ritmo personal.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        
        <!-- Tarjeta 1: Ansiedad y Ataques de Pánico -->
        <a href="{{ url('/servicios') }}" 
           class="block bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-100 transition-all duration-300 group hover:-translate-y-1 cursor-pointer focus:outline-none focus:ring-2 focus:ring-calma-500">
          <div class="w-16 h-16 rounded-2xl bg-calma-50 text-calma-600 flex items-center justify-center text-3xl mb-6 group-hover:bg-calma-500 group-hover:text-white transition-colors duration-300 shadow-xs">
            <i class="fa-solid fa-brain"></i>
          </div>
          <h3 class="text-2xl font-bold text-slate-800 mb-3 group-hover:text-calma-700 transition-colors">Ansiedad y Angustia</h3>
          <p class="text-base text-slate-600 leading-relaxed mb-6">
            Aprende a regular pensamientos intrusivos, crisis de pánico, estrés constante y somatizaciones físicas mediante herramientas prácticas de TCC.
          </p>
          <span class="text-sm font-bold text-calma-600 group-hover:text-calma-700 inline-flex items-center gap-2 transition-colors">
            <span>Saber más sobre este apoyo</span>
            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1.5 transition-transform"></i>
          </span>
        </a>

        <!-- Tarjeta 2: Depresión y Desánimo -->
        <a href="{{ url('/servicios') }}" 
           class="block bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-100 transition-all duration-300 group hover:-translate-y-1 cursor-pointer focus:outline-none focus:ring-2 focus:ring-salvia-500">
          <div class="w-16 h-16 rounded-2xl bg-salvia-50 text-salvia-600 flex items-center justify-center text-3xl mb-6 group-hover:bg-salvia-600 group-hover:text-white transition-colors duration-300 shadow-xs">
            <i class="fa-solid fa-sun"></i>
          </div>
          <h3 class="text-2xl font-bold text-slate-800 mb-3 group-hover:text-salvia-700 transition-colors">Depresión y Estado de Ánimo</h3>
          <p class="text-base text-slate-600 leading-relaxed mb-6">
            Un espacio cálido para recuperar el sentido, la energía y el interés cuando la tristeza profunda, la apatía o el vacío emocional parecen abrumarte.
          </p>
          <span class="text-sm font-bold text-salvia-600 group-hover:text-salvia-700 inline-flex items-center gap-2 transition-colors">
            <span>Saber más sobre este apoyo</span>
            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1.5 transition-transform"></i>
          </span>
        </a>

        <!-- Tarjeta 3: Terapia de Pareja y Vínculos -->
        <a href="{{ url('/servicios') }}" 
           class="block bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-100 transition-all duration-300 group hover:-translate-y-1 cursor-pointer focus:outline-none focus:ring-2 focus:ring-lavanda-500">
          <div class="w-16 h-16 rounded-2xl bg-lavanda-100 text-lavanda-500 flex items-center justify-center text-3xl mb-6 group-hover:bg-lavanda-500 group-hover:text-white transition-colors duration-300 shadow-xs">
            <i class="fa-solid fa-heart"></i>
          </div>
          <h3 class="text-2xl font-bold text-slate-800 mb-3 group-hover:text-lavanda-700 transition-colors">Terapia de Pareja</h3>
          <p class="text-base text-slate-600 leading-relaxed mb-6">
            Mejora la comunicación asertiva, reconstruye la confianza mutua, resuelve conflictos recurrentes o acompaña cierres de ciclo de forma madura.
          </p>
          <span class="text-sm font-bold text-lavanda-600 group-hover:text-lavanda-700 inline-flex items-center gap-2 transition-colors">
            <span>Saber más sobre este apoyo</span>
            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1.5 transition-transform"></i>
          </span>
        </a>

        <!-- Tarjeta 4: Duelo y Pérdidas Significativas -->
        <a href="{{ url('/servicios') }}" 
           class="block bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-100 transition-all duration-300 group hover:-translate-y-1 cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-500">
          <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-3xl mb-6 group-hover:bg-amber-600 group-hover:text-white transition-colors duration-300 shadow-xs">
            <i class="fa-solid fa-feather-pointed"></i>
          </div>
          <h3 class="text-2xl font-bold text-slate-800 mb-3 group-hover:text-amber-700 transition-colors">Acompañamiento en Duelo</h3>
          <p class="text-base text-slate-600 leading-relaxed mb-6">
            Procesa la partida de un ser querido, separaciones afectivas o cambios drásticos de vida con la contención compasiva que este tránsito exige.
          </p>
          <span class="text-sm font-bold text-amber-600 group-hover:text-amber-700 inline-flex items-center gap-2 transition-colors">
            <span>Saber más sobre este apoyo</span>
            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1.5 transition-transform"></i>
          </span>
        </a>

        <!-- Tarjeta 5: Estrés Laboral y Burnout -->
        <a href="{{ url('/servicios') }}" 
           class="block bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-100 transition-all duration-300 group hover:-translate-y-1 cursor-pointer focus:outline-none focus:ring-2 focus:ring-teal-500">
          <div class="w-16 h-16 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-3xl mb-6 group-hover:bg-teal-600 group-hover:text-white transition-colors duration-300 shadow-xs">
            <i class="fa-solid fa-briefcase"></i>
          </div>
          <h3 class="text-2xl font-bold text-slate-800 mb-3 group-hover:text-teal-700 transition-colors">Estrés Laboral y Burnout</h3>
          <p class="text-base text-slate-600 leading-relaxed mb-6">
            Establecimiento de límites saludables, manejo de sobrecarga laboral y técnicas de equilibrio mental ante la fatiga crónica del trabajo moderno.
          </p>
          <span class="text-sm font-bold text-teal-600 group-hover:text-teal-700 inline-flex items-center gap-2 transition-colors">
            <span>Saber más sobre este apoyo</span>
            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1.5 transition-transform"></i>
          </span>
        </a>

        <!-- Tarjeta 6: Mindfulness y Regulación Emocional -->
        <a href="{{ url('/recursos') }}" 
           class="block bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-100 transition-all duration-300 group hover:-translate-y-1 cursor-pointer focus:outline-none focus:ring-2 focus:ring-salvia-500">
          <div class="w-16 h-16 rounded-2xl bg-salvia-100 text-salvia-700 flex items-center justify-center text-3xl mb-6 group-hover:bg-salvia-700 group-hover:text-white transition-colors duration-300 shadow-xs">
            <i class="fa-solid fa-spa"></i>
          </div>
          <h3 class="text-2xl font-bold text-slate-800 mb-3 group-hover:text-salvia-800 transition-colors">Mindfulness & Bienestar</h3>
          <p class="text-base text-slate-600 leading-relaxed mb-6">
            Ejercicios de atención plena, respiración consciente y grounding orientados a anclarte en el presente y disipar el ruido mental.
          </p>
          <span class="text-sm font-bold text-salvia-700 group-hover:text-salvia-800 inline-flex items-center gap-2 transition-colors">
            <span>Explorar ejercicios en vivo</span>
            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1.5 transition-transform"></i>
          </span>
        </a>

      </div>

    </div>
  </section>

  <!-- 4. RESEÑAS VERIFICADAS EN GOOGLE (CUTONALA - UDG) -->
  <section class="py-20 bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Encabezado con Calificación Google -->
      <div class="text-center max-w-3xl mx-auto mb-14">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-50 border border-slate-200 shadow-sm text-xs font-bold uppercase tracking-wider text-slate-700 mb-4">
          <i class="fa-brands fa-google text-blue-500"></i>
          <span>Reseñas verificadas en Google Maps</span>
        </div>
        
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-3">
          Opiniones de consultantes en CUTONALA - UDG
        </h2>

        <!-- Resumen de puntuación Google -->
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
          <span class="text-3xl font-extrabold text-slate-900">4.9</span>
          <div class="flex items-center text-amber-400 text-lg">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <span class="text-sm sm:text-base text-slate-600 font-medium">
            (Más de 140 opiniones en Google • Centro Universitario de Tonalá)
          </span>
        </div>
      </div>

      <!-- Cuadrícula de Reseñas de Google -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Reseña 1 -->
        <div class="bg-arena-50 rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta transition duration-300 relative group">
          <div class="absolute top-6 right-6 text-slate-400 group-hover:text-blue-500 transition">
            <i class="fa-brands fa-google text-lg"></i>
          </div>
          <div>
            <div class="flex items-center gap-3.5 mb-4">
              <div class="w-12 h-12 rounded-full bg-blue-500 text-white font-bold flex items-center justify-center text-sm shadow-sm shrink-0">
                SR
              </div>
              <div>
                <h4 class="font-bold text-slate-800 text-base">Sofía Ramírez</h4>
                <div class="flex items-center gap-2">
                  <div class="flex items-center text-amber-400 text-xs">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  </div>
                  <span class="text-xs text-slate-500">Hace 2 semanas</span>
                </div>
              </div>
            </div>
            <p class="text-slate-700 text-sm sm:text-base leading-relaxed mb-5">
              "Excelente atención en el centro de salud mental en CUTonalá. Llegué sintiéndome muy abrumada por la ansiedad escolar y aquí encontré psicólogos con enorme empatía y calidez humana. Las instalaciones son muy tranquilas."
            </p>
          </div>
          <div class="pt-3.5 border-t border-slate-200/60 flex items-center justify-between text-xs text-slate-500">
            <span class="text-emerald-700 font-semibold flex items-center gap-1.5">
              <i class="fa-solid fa-circle-check text-emerald-500"></i> Paciente verificado
            </span>
            <span class="text-slate-500 font-medium">Terapia Individual</span>
          </div>
        </div>

        <!-- Reseña 2 -->
        <div class="bg-arena-50 rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta transition duration-300 relative group">
          <div class="absolute top-6 right-6 text-slate-400 group-hover:text-blue-500 transition">
            <i class="fa-brands fa-google text-lg"></i>
          </div>
          <div>
            <div class="flex items-center gap-3.5 mb-4">
              <div class="w-12 h-12 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center text-sm shadow-sm shrink-0">
                DM
              </div>
              <div>
                <h4 class="font-bold text-slate-800 text-base">Diego Mendoza</h4>
                <div class="flex items-center gap-2">
                  <div class="flex items-center text-amber-400 text-xs">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  </div>
                  <span class="text-xs text-slate-500">Hace 1 mes</span>
                </div>
              </div>
            </div>
            <p class="text-slate-700 text-sm sm:text-base leading-relaxed mb-5">
              "Llevo 6 meses en sesiones con el Lic. Carlos en CUTonalá y ha sido un antes y un después para mi bienestar y mis relaciones. La puntualidad y la confidencialidad que manejan es impecable. 100% recomendado."
            </p>
          </div>
          <div class="pt-3.5 border-t border-slate-200/60 flex items-center justify-between text-xs text-slate-500">
            <span class="text-emerald-700 font-semibold flex items-center gap-1.5">
              <i class="fa-solid fa-circle-check text-emerald-500"></i> Local Guide
            </span>
            <span class="text-slate-500 font-medium">Terapia de Pareja</span>
          </div>
        </div>

        <!-- Reseña 3 -->
        <div class="bg-arena-50 rounded-3xl p-8 border border-slate-200/80 shadow-sm flex flex-col justify-between hover:shadow-tarjeta transition duration-300 relative group">
          <div class="absolute top-6 right-6 text-slate-400 group-hover:text-blue-500 transition">
            <i class="fa-brands fa-google text-lg"></i>
          </div>
          <div>
            <div class="flex items-center gap-3.5 mb-4">
              <div class="w-12 h-12 rounded-full bg-purple-600 text-white font-bold flex items-center justify-center text-sm shadow-sm shrink-0">
                MV
              </div>
              <div>
                <h4 class="font-bold text-slate-800 text-base">Mariana Valenzuela</h4>
                <div class="flex items-center gap-2">
                  <div class="flex items-center text-amber-400 text-xs">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  </div>
                  <span class="text-xs text-slate-500">Hace 3 meses</span>
                </div>
              </div>
            </div>
            <p class="text-slate-700 text-sm sm:text-base leading-relaxed mb-5">
              "Excelente espacio de escucha profesional sin ningún tipo de juicios. Tenía dudas sobre tomar sesiones presenciales o virtuales y la plataforma hace todo muy sencillo. Gracias a la Dra. María por su trato tan cálido."
            </p>
          </div>
          <div class="pt-3.5 border-t border-slate-200/60 flex items-center justify-between text-xs text-slate-500">
            <span class="text-emerald-700 font-semibold flex items-center gap-1.5">
              <i class="fa-solid fa-circle-check text-emerald-500"></i> Paciente verificado
            </span>
            <span class="text-slate-500 font-medium">TCC y Mindfulness</span>
          </div>
        </div>

      </div>

      <!-- Enlace directo para consultar en Google Maps -->
      <div class="text-center mt-12">
        <a href="https://www.google.com/maps/search/?api=1&query=CUTONALA+Centro+Universitario+de+Tonalá+-+UDG" 
           target="_blank" 
           rel="noopener noreferrer" 
           class="inline-flex items-center gap-2 text-sm font-bold text-slate-700 hover:text-calma-600 bg-white border border-slate-200 hover:border-calma-400 px-6 py-3 rounded-full shadow-sm transition">
          <i class="fa-brands fa-google text-blue-500"></i>
          <span>Ver todas las reseñas en Google Maps (CUTONALA - UDG)</span>
          <i class="fa-solid fa-arrow-up-right-from-square text-xs text-slate-400"></i>
        </a>
      </div>

    </div>
  </section>

  <!-- 5. BANNER LLAMADO A LA ACCIÓN (CTA) -->
  <section class="py-16 bg-gradient-to-r from-calma-700 via-calma-600 to-salvia-700 text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
      <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-white/10 text-white text-2xl mb-2 backdrop-blur-sm">
        <i class="fa-solid fa-seedling text-salvia-300"></i>
      </div>
      <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">
        Dar el primer paso es un acto de valentía y amor propio
      </h2>
      <p class="text-calma-100 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
        No tienes que resolverlo todo de inmediato. Elige la modalidad que mejor se adapte a ti y contáctanos con total confidencialidad.
      </p>
      <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="{{ url('/contacto') }}" 
           class="w-full sm:w-auto bg-white text-calma-800 hover:bg-calma-50 font-bold text-base px-8 py-3.5 rounded-2xl shadow-lg transition-all duration-200">
          <i class="fa-solid fa-envelope mr-2"></i> Ir a Contacto
        </a>
        <a href="{{ url('/guia-paciente') }}" 
           class="w-full sm:w-auto bg-calma-800/60 hover:bg-calma-800 text-white border border-white/20 font-semibold text-base px-6 py-3.5 rounded-2xl transition">
          <i class="fa-solid fa-circle-info mr-2"></i> ¿Cómo es la primera sesión?
        </a>
      </div>
    </div>
  </section>

  <!-- 6. AVISO ÉTICO Y LÍNEAS DE CONTENCIÓN -->
  <section class="py-10 bg-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
      <div class="bg-white p-6 sm:p-8 rounded-2xl border-l-4 border-calma-500 shadow-sm text-left flex flex-col sm:flex-row items-start gap-4">
        <div class="text-calma-600 text-2xl pt-1">
          <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div class="space-y-2">
          <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800">
            Aviso Importante sobre Atención en Crisis Inmediata
          </h3>
          <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            Las sesiones de consulta externa programadas en MentalHealth & Care no son un servicio de urgencias médicas. Si tú o una persona cercana se encuentra en una situación de crisis grave, ideación suicida o riesgo inmediato a su integridad física, llama al <strong>911</strong> o a la <strong>Línea de la Vida al 800 911 2000</strong> (atención médica y psicológica 24 horas, gratuita en toda la República).
          </p>
        </div>
      </div>
    </div>
  </section>

@endsection
