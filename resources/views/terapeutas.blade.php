@extends('layouts.app')

@section('title', 'MentalHealth & Care - Directorio de Psicólogos y Especialistas')

@section('content')

  <!-- Cabecera de la Sección -->
  <section class="bg-gradient-to-b from-calma-50 to-white py-14 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
      <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
        Equipo Clínico Certificado
      </span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 mt-3 mb-4">
        Directorio de Especialistas
      </h1>
      <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
        Conoce a nuestras psicólogas, terapeutas y médicos psiquiatras con cédula profesional vigente. Puedes filtrar según tu motivo de consulta o modalidad de preferencia.
      </p>
    </div>
  </section>

  <!-- Barra de Filtros Interactivos -->
  <section class="py-8 bg-white border-b border-slate-100 sticky top-20 z-40 shadow-sm backdrop-blur-md bg-white/95">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <!-- Filtros Rápidos -->
        <div class="flex flex-wrap items-center gap-3">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider mr-1">Filtrar por:</span>
          
          <!-- Filtro Especialidad -->
          <select id="filter-especialidad" class="text-xs sm:text-sm font-medium bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
            <option value="todos">Todas las Especialidades</option>
            <option value="ansiedad">Ansiedad y Depresión</option>
            <option value="pareja">Pareja y Familia</option>
            <option value="infantil">Infantil y Adolescentes</option>
            <option value="psiquiatria">Psiquiatría y Salud Integral</option>
          </select>

          <!-- Filtro Modalidad -->
          <select id="filter-modalidad" class="text-xs sm:text-sm font-medium bg-arena-50 border border-slate-200 rounded-xl px-3.5 py-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-calma-500">
            <option value="todos">Cualquier Modalidad</option>
            <option value="online">En Línea (Videollamada)</option>
            <option value="presencial">Presencial en Consultorio</option>
          </select>

          <!-- Botón Limpiar -->
          <button id="btn-reset-filters" class="text-xs text-calma-600 hover:text-calma-800 font-bold px-2 py-1 transition flex items-center gap-1">
            <i class="fa-solid fa-rotate-left"></i> Limpiar filtros
          </button>
        </div>

        <!-- Contador de Resultados -->
        <div class="text-xs font-semibold text-slate-500 flex items-center gap-2">
          <span>Mostrando:</span>
          <span id="therapist-count" class="bg-calma-100 text-calma-800 px-2 py-0.5 rounded-full font-bold">5 especialistas</span>
        </div>

      </div>

    </div>
  </section>

  <!-- Lista de Especialistas -->
  <section class="py-16 bg-arena-50 min-h-[500px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div id="therapists-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- Especialista 1: Dra. María Fernández -->
        <div class="therapist-card bg-white rounded-3xl p-7 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between"
             data-especialidad="ansiedad"
             data-modalidad="online,presencial">
          <div>
            <div class="flex items-center gap-4 mb-5">
              <div class="relative w-16 h-16 shrink-0">
                <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=300&h=300&q=80" 
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=300&h=300&q=80';"
                     alt="Dra. María Fernández" 
                     class="w-16 h-16 rounded-2xl object-cover object-top border-2 border-calma-200 shadow-sm">
                <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full" title="Especialista disponible"></span>
              </div>
              <div>
                <h3 class="text-lg font-bold text-slate-800 leading-snug">Dra. María Fernández</h3>
                <p class="text-xs font-semibold text-calma-600">Psicóloga Clínica Sanitaria</p>
                <span class="inline-block mt-1 text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md font-mono">
                  Céd. Prof. 8493021
                </span>
              </div>
            </div>

            <div class="mb-4">
              <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Enfoque:</span>
              <p class="text-xs font-medium text-slate-700 bg-arena-50 p-2.5 rounded-xl border border-slate-100">
                Terapia Cognitivo-Conductual (TCC), regulación emocional, crisis de pánico e insomnio.
              </p>
            </div>

            <div class="space-y-1.5 text-xs text-slate-600 mb-6">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-calma-500 w-4"></i>
                <span>CUTONALA &amp; En Línea</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-regular fa-clock text-calma-500 w-4"></i>
                <span>Lun a Jue: 09:00 - 18:00 hrs</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-video text-calma-500 w-4"></i>
                <span class="text-emerald-700 font-medium">Videollamada cifrada disponible</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?terapeuta=maria-fernandez" 
             class="w-full text-center bg-calma-500 hover:bg-calma-600 text-white font-bold py-2.5 rounded-xl shadow-sm transition text-sm flex items-center justify-center gap-2">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Agendar con Dra. María</span>
          </a>
        </div>

        <!-- Especialista 2: Lic. Carlos Gómez -->
        <div class="therapist-card bg-white rounded-3xl p-7 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between"
             data-especialidad="pareja"
             data-modalidad="online,presencial">
          <div>
            <div class="flex items-center gap-4 mb-5">
              <div class="relative w-16 h-16 shrink-0">
                <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=300&h=300&q=80" 
                     alt="Lic. Carlos Gómez" 
                     class="w-16 h-16 rounded-2xl object-cover object-top border-2 border-salvia-200 shadow-sm">
                <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full" title="Especialista disponible"></span>
              </div>
              <div>
                <h3 class="text-lg font-bold text-slate-800 leading-snug">Lic. Carlos Gómez</h3>
                <p class="text-xs font-semibold text-salvia-600">Psicoterapeuta de Pareja y Familia</p>
                <span class="inline-block mt-1 text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md font-mono">
                  Céd. Prof. 9382014
                </span>
              </div>
            </div>

            <div class="mb-4">
              <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Enfoque:</span>
              <p class="text-xs font-medium text-slate-700 bg-arena-50 p-2.5 rounded-xl border border-slate-100">
                Terapia Sistémica Familiar, resolución de conflictos afectivos y comunicación asertiva.
              </p>
            </div>

            <div class="space-y-1.5 text-xs text-slate-600 mb-6">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-salvia-500 w-4"></i>
                <span>CUTONALA &amp; En Línea</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-regular fa-clock text-salvia-500 w-4"></i>
                <span>Mar a Sáb: 10:00 - 19:00 hrs</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-users text-salvia-500 w-4"></i>
                <span class="text-emerald-700 font-medium">Sesiones conjuntas en línea</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?terapeuta=carlos-gomez" 
             class="w-full text-center bg-salvia-600 hover:bg-salvia-700 text-white font-bold py-2.5 rounded-xl shadow-sm transition text-sm flex items-center justify-center gap-2">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Agendar con Lic. Carlos</span>
          </a>
        </div>

        <!-- Especialista 3: Dra. Sofía Valenzuela (Psiquiatra) -->
        <div class="therapist-card bg-white rounded-3xl p-7 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between"
             data-especialidad="psiquiatria"
             data-modalidad="presencial">
          <div>
            <div class="flex items-center gap-4 mb-5">
              <div class="relative w-16 h-16 shrink-0">
                <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=300&h=300&q=80" 
                     alt="Dra. Sofía Valenzuela" 
                     class="w-16 h-16 rounded-2xl object-cover object-top border-2 border-teal-200 shadow-sm">
                <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full" title="Especialista disponible"></span>
              </div>
              <div>
                <h3 class="text-lg font-bold text-slate-800 leading-snug">Dra. Sofía Valenzuela</h3>
                <p class="text-xs font-semibold text-teal-700">Médico Especialista en Psiquiatría</p>
                <span class="inline-block mt-1 text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md font-mono">
                  Céd. Médica 5129482
                </span>
              </div>
            </div>

            <div class="mb-4">
              <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Enfoque:</span>
              <p class="text-xs font-medium text-slate-700 bg-arena-50 p-2.5 rounded-xl border border-slate-100">
                Trastornos del estado de ánimo, psicofarmacología responsable y manejo integral.
              </p>
            </div>

            <div class="space-y-1.5 text-xs text-slate-600 mb-6">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-teal-600 w-4"></i>
                <span>CUTONALA (Presencial)</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-regular fa-clock text-teal-600 w-4"></i>
                <span>Mié a Vie: 11:00 - 19:00 hrs</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-stethoscope text-teal-600 w-4"></i>
                <span>Evaluación médica inicial de 60 min</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?terapeuta=sofia-valenzuela" 
             class="w-full text-center bg-teal-700 hover:bg-teal-800 text-white font-bold py-2.5 rounded-xl shadow-sm transition text-sm flex items-center justify-center gap-2">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Agendar con Dra. Sofía</span>
          </a>
        </div>

        <!-- Especialista 4: Mtro. Alejandro Morales -->
        <div class="therapist-card bg-white rounded-3xl p-7 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between"
             data-especialidad="ansiedad"
             data-modalidad="online,presencial">
          <div>
            <div class="flex items-center gap-4 mb-5">
              <div class="relative w-16 h-16 shrink-0">
                <img src="https://images.unsplash.com/photo-1537368910025-700350fe46c7?auto=format&fit=crop&w=300&h=300&q=80" 
                     alt="Mtro. Alejandro Morales" 
                     class="w-16 h-16 rounded-2xl object-cover object-top border-2 border-calma-200 shadow-sm">
                <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full" title="Especialista disponible"></span>
              </div>
              <div>
                <h3 class="text-lg font-bold text-slate-800 leading-snug">Mtro. Alejandro Morales</h3>
                <p class="text-xs font-semibold text-calma-600">Neuropsicólogo &amp; Terapeuta ACT</p>
                <span class="inline-block mt-1 text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md font-mono">
                  Céd. Prof. 7418529
                </span>
              </div>
            </div>

            <div class="mb-4">
              <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Enfoque:</span>
              <p class="text-xs font-medium text-slate-700 bg-arena-50 p-2.5 rounded-xl border border-slate-100">
                Terapia de Aceptación y Compromiso (ACT), estrés crónico, burnout y mindfulness.
              </p>
            </div>

            <div class="space-y-1.5 text-xs text-slate-600 mb-6">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-calma-500 w-4"></i>
                <span>CUTONALA &amp; En Línea</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-regular fa-clock text-calma-500 w-4"></i>
                <span>Lun a Vie: 14:00 - 21:00 hrs</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-head-side-virus text-calma-500 w-4"></i>
                <span>Especialista en profesionales de alta exigencia</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?terapeuta=alejandro-morales" 
             class="w-full text-center bg-calma-500 hover:bg-calma-600 text-white font-bold py-2.5 rounded-xl shadow-sm transition text-sm flex items-center justify-center gap-2">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Agendar con Mtro. Alejandro</span>
          </a>
        </div>

        <!-- Especialista 5: Lic. Elena Rivas -->
        <div class="therapist-card bg-white rounded-3xl p-7 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between"
             data-especialidad="infantil"
             data-modalidad="online,presencial">
          <div>
            <div class="flex items-center gap-4 mb-5">
              <div class="relative w-16 h-16 shrink-0">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&h=300&q=80" 
                     alt="Lic. Elena Rivas" 
                     class="w-16 h-16 rounded-2xl object-cover object-top border-2 border-lavanda-200 shadow-sm">
                <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full" title="Especialista disponible"></span>
              </div>
              <div>
                <h3 class="text-lg font-bold text-slate-800 leading-snug">Lic. Elena Rivas</h3>
                <p class="text-xs font-semibold text-lavanda-600">Psicóloga Infantil y de Adolescentes</p>
                <span class="inline-block mt-1 text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md font-mono">
                  Céd. Prof. 6549821
                </span>
              </div>
            </div>

            <div class="mb-4">
              <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Enfoque:</span>
              <p class="text-xs font-medium text-slate-700 bg-arena-50 p-2.5 rounded-xl border border-slate-100">
                Terapia de juego, adaptación escolar, manejo del miedo y orientación a padres.
              </p>
            </div>

            <div class="space-y-1.5 text-xs text-slate-600 mb-6">
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-lavanda-500 w-4"></i>
                <span>CUTONALA &amp; Consultas Virtuales de Orientación</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-regular fa-clock text-lavanda-500 w-4"></i>
                <span>Lun a Vie: 09:00 - 15:00 hrs</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-puzzle-piece text-lavanda-500 w-4"></i>
                <span>Espacio adaptado para niñas, niños y jóvenes</span>
              </div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?terapeuta=elena-rivas" 
             class="w-full text-center bg-lavanda-500 hover:bg-lavanda-600 text-white font-bold py-2.5 rounded-xl shadow-sm transition text-sm flex items-center justify-center gap-2">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Agendar con Lic. Elena</span>
          </a>
        </div>

      </div>

      <!-- Mensaje cuando no hay resultados en el filtro -->
      <div id="no-therapists-msg" class="hidden text-center py-16">
        <div class="w-16 h-16 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center mx-auto text-2xl mb-4">
          <i class="fa-solid fa-user-slash"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-800 mb-1">No se encontraron especialistas con estos criterios</h3>
        <p class="text-sm text-slate-500 mb-4">Prueba seleccionando "Todas las Especialidades" o "Cualquier Modalidad".</p>
        <button id="btn-reset-filters-empty" class="bg-calma-500 text-white font-bold px-4 py-2 rounded-xl text-xs hover:bg-calma-600 transition">
          Ver todos los especialistas
        </button>
      </div>

    </div>
  </section>

@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const filterEsp = document.getElementById('filter-especialidad');
    const filterMod = document.getElementById('filter-modalidad');
    const resetBtn = document.getElementById('btn-reset-filters');
    const resetBtnEmpty = document.getElementById('btn-reset-filters-empty');
    const cards = document.querySelectorAll('.therapist-card');
    const countDisplay = document.getElementById('therapist-count');
    const emptyMsg = document.getElementById('no-therapists-msg');

    function applyFilters() {
      const selectedEsp = filterEsp.value;
      const selectedMod = filterMod.value;
      let visibleCount = 0;

      cards.forEach(card => {
        const cardEsp = card.getAttribute('data-especialidad');
        const cardMod = card.getAttribute('data-modalidad').split(',');

        const matchEsp = (selectedEsp === 'todos' || cardEsp === selectedEsp);
        const matchMod = (selectedMod === 'todos' || cardMod.includes(selectedMod));

        if (matchEsp && matchMod) {
          card.classList.remove('hidden');
          visibleCount++;
        } else {
          card.classList.add('hidden');
        }
      });

      countDisplay.textContent = visibleCount + (visibleCount === 1 ? ' especialista' : ' especialistas');

      if (visibleCount === 0) {
        emptyMsg.classList.remove('hidden');
      } else {
        emptyMsg.classList.add('hidden');
      }
    }

    function resetFilters() {
      filterEsp.value = 'todos';
      filterMod.value = 'todos';
      applyFilters();
    }

    if (filterEsp) filterEsp.addEventListener('change', applyFilters);
    if (filterMod) filterMod.addEventListener('change', applyFilters);
    if (resetBtn) resetBtn.addEventListener('click', resetFilters);
    if (resetBtnEmpty) resetBtnEmpty.addEventListener('click', resetFilters);
  });
</script>
@endpush
