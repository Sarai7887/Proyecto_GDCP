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

  <!-- MENÚ DE CATEGORÍAS Y SUBCATEGORÍAS PARA FILTRADO Y BÚSQUEDA -->
  <section class="py-10 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- ======================================================== -->
      <!-- BUSCADOR DE PRODUCTOS / SERVICIOS POR NOMBRE             -->
      <!-- ======================================================== -->
      <div id="division_buscador" class="mb-8 p-6 bg-arena-50 rounded-3xl border border-slate-200/80 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
          <div>
            <label for="campo_busqueda" id="label_campo_busqueda" class="text-base font-bold text-slate-800 flex items-center gap-2">
              <i class="fa-solid fa-magnifying-glass text-calma-500"></i>
              <span>Buscador de Productos y Servicios por Nombre</span>
            </label>
            <p id="texto_descripcion_busqueda" class="text-xs text-slate-500 mt-1">
              Ingresa el nombre o palabra clave de la terapia (ej. ansiedad, pareja, infantil, mindfulness, duelo, psiquiatría).
            </p>
          </div>
          <span class="text-xs font-mono bg-calma-100 text-calma-700 px-3 py-1 rounded-full w-fit">
            Búsqueda por Nombre y Clase
          </span>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
          <div class="relative flex-1">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
              <i class="fa-solid fa-search"></i>
            </span>
            <input type="text"
                   id="campo_busqueda"
                   name="busqueda"
                   placeholder="Escribe el nombre del servicio para buscar..."
                   class="w-full pl-10 pr-4 py-3 bg-white rounded-2xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-calma-500 focus:border-calma-500 text-sm shadow-sm transition">
          </div>

          <button type="button"
                  id="boton_buscar"
                  class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-calma-500 hover:bg-calma-600 text-white font-bold rounded-2xl text-sm shadow-sm transition">
            <i class="fa-solid fa-magnifying-glass"></i>
            <span>Buscar</span>
          </button>

          <button type="button"
                  id="boton_limpiar"
                  class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white hover:bg-slate-100 text-slate-700 font-bold rounded-2xl border border-slate-300 text-sm shadow-sm transition">
            <i class="fa-solid fa-rotate-left text-slate-500"></i>
            <span>Limpiar</span>
          </button>
        </div>
      </div>

      <div class="mb-6 text-center sm:text-left">
        <h2 class="text-xl font-bold text-slate-900 flex items-center justify-center sm:justify-start gap-2">
          <i class="fa-solid fa-filter text-calma-500"></i>
          <span>Filtrado de Servicios y Terapias</span>
        </h2>
        <p class="text-xs text-slate-500 mt-1">
          Selecciona las opciones deseadas. Dentro de una misma categoría se incluyen opciones (inclusión), y entre categorías distintas se aplican como filtro conjunto (exclusión).
        </p>
      </div>

      <!-- Cuadrícula con las 3 Divisiones de Categorías -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6 bg-arena-50 rounded-3xl border border-slate-200/80">
        
        <!-- ========================================== -->
        <!-- CATEGORÍA 1: Tipo de Atención (cat_tipo)   -->
        <!-- ========================================== -->
        <div id="division_categoria_tipo" class="division-categoria bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <h3 class="text-sm font-bold text-slate-800 mb-3 pb-2 border-b border-slate-100 flex items-center justify-between">
            <span class="flex items-center gap-1.5">
              <i class="fa-solid fa-users text-calma-500"></i>
              Tipo de Atención
            </span>
            <span class="text-[10px] text-slate-400 font-mono">cat_tipo</span>
          </h3>

          <div class="space-y-2.5 text-xs">
            <!-- Ver Todos -->
            <div class="flex items-center gap-2 pb-2 mb-2 border-b border-slate-100">
              <input type="checkbox" id="check_todos_tipo" checked class="rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
              <label for="check_todos_tipo" id="label_todos_tipo" class="font-bold text-calma-700 cursor-pointer select-none">
                Ver Todos
              </label>
            </div>
            <!-- Subcategoría 1 -->
            <div class="flex items-center gap-2">
              <input type="checkbox" id="check_subcat_individual" class="rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
              <label for="check_subcat_individual" id="label_subcat_individual" class="text-slate-700 cursor-pointer select-none">
                Terapia Individual
              </label>
            </div>
            <!-- Subcategoría 2 -->
            <div class="flex items-center gap-2">
              <input type="checkbox" id="check_subcat_pareja" class="rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
              <label for="check_subcat_pareja" id="label_subcat_pareja" class="text-slate-700 cursor-pointer select-none">
                Terapia de Pareja y Familia
              </label>
            </div>
            <!-- Subcategoría 3 -->
            <div class="flex items-center gap-2">
              <input type="checkbox" id="check_subcat_infantil" class="rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
              <label for="check_subcat_infantil" id="label_subcat_infantil" class="text-slate-700 cursor-pointer select-none">
                Infantil y Adolescentes
              </label>
            </div>
            <!-- Subcategoría 4 -->
            <div class="flex items-center gap-2">
              <input type="checkbox" id="check_subcat_grupal" class="rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
              <label for="check_subcat_grupal" id="label_subcat_grupal" class="text-slate-700 cursor-pointer select-none">
                Grupos y Talleres
              </label>
            </div>
          </div>
        </div>

        <!-- ============================================== -->
        <!-- CATEGORÍA 2: Modalidad (cat_modalidad)         -->
        <!-- ============================================== -->
        <div id="division_categoria_modalidad" class="division-categoria bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <h3 class="text-sm font-bold text-slate-800 mb-3 pb-2 border-b border-slate-100 flex items-center justify-between">
            <span class="flex items-center gap-1.5">
              <i class="fa-solid fa-laptop-medical text-salvia-500"></i>
              Modalidad de Consulta
            </span>
            <span class="text-[10px] text-slate-400 font-mono">cat_modalidad</span>
          </h3>

          <div class="space-y-2.5 text-xs">
            <!-- Ver Todos -->
            <div class="flex items-center gap-2 pb-2 mb-2 border-b border-slate-100">
              <input type="checkbox" id="check_todos_modalidad" checked class="rounded text-salvia-500 focus:ring-salvia-500 cursor-pointer">
              <label for="check_todos_modalidad" id="label_todos_modalidad" class="font-bold text-salvia-700 cursor-pointer select-none">
                Ver Todos
              </label>
            </div>
            <!-- Subcategoría 1 -->
            <div class="flex items-center gap-2">
              <input type="checkbox" id="check_subcat_online" class="rounded text-salvia-500 focus:ring-salvia-500 cursor-pointer">
              <label for="check_subcat_online" id="label_subcat_online" class="text-slate-700 cursor-pointer select-none">
                En Línea (Virtual)
              </label>
            </div>
            <!-- Subcategoría 2 -->
            <div class="flex items-center gap-2">
              <input type="checkbox" id="check_subcat_presencial" class="rounded text-salvia-500 focus:ring-salvia-500 cursor-pointer">
              <label for="check_subcat_presencial" id="label_subcat_presencial" class="text-slate-700 cursor-pointer select-none">
                Presencial (CUTONALA)
              </label>
            </div>
            <!-- Subcategoría 3 -->
            <div class="flex items-center gap-2">
              <input type="checkbox" id="check_subcat_hibrida" class="rounded text-salvia-500 focus:ring-salvia-500 cursor-pointer">
              <label for="check_subcat_hibrida" id="label_subcat_hibrida" class="text-slate-700 cursor-pointer select-none">
                Modalidad Híbrida / Mixta
              </label>
            </div>
          </div>
        </div>

        <!-- ============================================== -->
        <!-- CATEGORÍA 3: Enfoque Terapéutico (cat_enfoque) -->
        <!-- ============================================== -->
        <div id="division_categoria_enfoque" class="division-categoria bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <h3 class="text-sm font-bold text-slate-800 mb-3 pb-2 border-b border-slate-100 flex items-center justify-between">
            <span class="flex items-center gap-1.5">
              <i class="fa-solid fa-brain text-lavanda-500"></i>
              Enfoque Terapéutico
            </span>
            <span class="text-[10px] text-slate-400 font-mono">cat_enfoque</span>
          </h3>

          <div class="space-y-2.5 text-xs">
            <!-- Ver Todos -->
            <div class="flex items-center gap-2 pb-2 mb-2 border-b border-slate-100">
              <input type="checkbox" id="check_todos_enfoque" checked class="rounded text-lavanda-500 focus:ring-lavanda-500 cursor-pointer">
              <label for="check_todos_enfoque" id="label_todos_enfoque" class="font-bold text-lavanda-700 cursor-pointer select-none">
                Ver Todos
              </label>
            </div>
            <!-- Subcategoría 1 -->
            <div class="flex items-center gap-2">
              <input type="checkbox" id="check_subcat_tcc" class="rounded text-lavanda-500 focus:ring-lavanda-500 cursor-pointer">
              <label for="check_subcat_tcc" id="label_subcat_tcc" class="text-slate-700 cursor-pointer select-none">
                Cognitivo-Conductual (TCC)
              </label>
            </div>
            <!-- Subcategoría 2 -->
            <div class="flex items-center gap-2">
              <input type="checkbox" id="check_subcat_humanista" class="rounded text-lavanda-500 focus:ring-lavanda-500 cursor-pointer">
              <label for="check_subcat_humanista" id="label_subcat_humanista" class="text-slate-700 cursor-pointer select-none">
                Humanista y Tanatología
              </label>
            </div>
            <!-- Subcategoría 3 -->
            <div class="flex items-center gap-2">
              <input type="checkbox" id="check_subcat_sistemica" class="rounded text-lavanda-500 focus:ring-lavanda-500 cursor-pointer">
              <label for="check_subcat_sistemica" id="label_subcat_sistemica" class="text-slate-700 cursor-pointer select-none">
                Sistémica y Relacional
              </label>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- CATÁLOGO DE PRODUCTOS / SERVICIOS TERAPÉUTICOS -->
  <section class="py-16 bg-arena-50 min-h-[500px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Contenedor de la Cuadrícula -->
      <div id="contenedor_productos" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- PRODUCTO 1: Terapia Individual Ansiedad -->
        <div id="prod_1"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_individual subcat_online subcat_presencial subcat_tcc clase_ansiedad clase_estres clase_terapia_individual prod_ansiedad bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="individual"
             data-modalidad="online presencial"
             data-enfoque="tcc"
             data-nombre="terapia individual para ansiedad y estres">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-user"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 - 60 min
              </span>
            </div>
            
            <h3 id="titulo_prod_1" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Terapia Individual para Ansiedad y Estrés</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Atención personalizada para el manejo de pensamientos automáticos, regulación de crisis de pánico y reconfiguración de proyectos de vida.
            </p>

            <div class="space-y-1.5 mb-6 text-xs text-slate-600 bg-arena-50 p-3 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Individual</div>
              <div><strong class="text-slate-700">Modalidad:</strong> En Línea y Presencial (CUTONALA)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Cognitivo-Conductual (TCC)</div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=individual" 
             class="w-full text-center bg-calma-50 hover:bg-calma-500 text-calma-700 hover:text-white font-bold py-2.5 rounded-xl border border-calma-200 hover:border-calma-500 transition duration-200 text-sm">
            Agendar Terapia Individual
          </a>
        </div>

        <!-- PRODUCTO 2: Terapia Individual Humanista -->
        <div id="prod_2"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_individual subcat_online subcat_humanista clase_humanista clase_crecimiento clase_psicoterapia prod_humanista bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="individual"
             data-modalidad="online"
             data-enfoque="humanista"
             data-nombre="psicoterapia humanista y crecimiento">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-seedling"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 min
              </span>
            </div>
            
            <h3 id="titulo_prod_2" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Psicoterapia Humanista y Crecimiento</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Espacio empático centrado en la persona para fortalecer la autoestima, autoconocimiento y exploración emocional libre de juicios.
            </p>

            <div class="space-y-1.5 mb-6 text-xs text-slate-600 bg-arena-50 p-3 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Individual</div>
              <div><strong class="text-slate-700">Modalidad:</strong> En Línea (Virtual)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Humanista y Centrado en la Persona</div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=humanista" 
             class="w-full text-center bg-calma-50 hover:bg-calma-500 text-calma-700 hover:text-white font-bold py-2.5 rounded-xl border border-calma-200 hover:border-calma-500 transition duration-200 text-sm">
            Agendar Sesión Humanista
          </a>
        </div>

        <!-- PRODUCTO 3: Terapia de Pareja -->
        <div id="prod_3"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_pareja subcat_presencial subcat_sistemica clase_pareja clase_vinculo clase_afectivo prod_pareja bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="pareja"
             data-modalidad="presencial"
             data-enfoque="sistemica"
             data-nombre="terapia de pareja y vinculo afectivo">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-salvia-100 text-salvia-600 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-user-group"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                60 - 75 min
              </span>
            </div>
            
            <h3 id="titulo_prod_3" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Terapia de Pareja y Vínculo Afectivo</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Espacio neutral para abordar dinámicas de conflicto, heridas de confianza, acuerdos de convivencia y comunicación constructiva.
            </p>

            <div class="space-y-1.5 mb-6 text-xs text-slate-600 bg-arena-50 p-3 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Terapia de Pareja</div>
              <div><strong class="text-slate-700">Modalidad:</strong> Presencial (CUTONALA)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Sistémico Relacional</div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=pareja" 
             class="w-full text-center bg-salvia-50 hover:bg-salvia-600 text-salvia-700 hover:text-white font-bold py-2.5 rounded-xl border border-salvia-200 hover:border-salvia-600 transition duration-200 text-sm">
            Agendar Terapia de Pareja
          </a>
        </div>

        <!-- PRODUCTO 4: Terapia Familiar -->
        <div id="prod_4"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_pareja subcat_online subcat_hibrida subcat_sistemica clase_familiar clase_comunicacion clase_asertiva prod_familiar bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="pareja"
             data-modalidad="online hibrida"
             data-enfoque="sistemica"
             data-nombre="terapia familiar y comunicacion asertiva">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-salvia-100 text-salvia-600 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-people-roof"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                75 min
              </span>
            </div>
            
            <h3 id="titulo_prod_4" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Terapia Familiar y Comunicación Asertiva</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Intervención en la estructura y roles familiares para desarticular pautas disfuncionales y fortalecer el apoyo intergeneracional.
            </p>

            <div class="space-y-1.5 mb-6 text-xs text-slate-600 bg-arena-50 p-3 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Terapia Familiar</div>
              <div><strong class="text-slate-700">Modalidad:</strong> En Línea / Híbrida</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Sistémico Familiar</div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=familiar" 
             class="w-full text-center bg-salvia-50 hover:bg-salvia-600 text-salvia-700 hover:text-white font-bold py-2.5 rounded-xl border border-salvia-200 hover:border-salvia-600 transition duration-200 text-sm">
            Agendar Terapia Familiar
          </a>
        </div>

        <!-- PRODUCTO 5: Terapia Infantil -->
        <div id="prod_5"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_infantil subcat_presencial subcat_tcc clase_infantil clase_conducta clase_escolar prod_infantil bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="infantil"
             data-modalidad="presencial"
             data-enfoque="tcc"
             data-nombre="terapia infantil y conducta escolar">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-lavanda-100 text-lavanda-500 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-child-reaching"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 min
              </span>
            </div>
            
            <h3 id="titulo_prod_5" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Terapia Infantil y Conducta Escolar</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Ludoterapia y técnicas conductuales adaptadas para el manejo del miedo, ansiedad por separación y conducta en edad escolar.
            </p>

            <div class="space-y-1.5 mb-6 text-xs text-slate-600 bg-arena-50 p-3 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Infantil</div>
              <div><strong class="text-slate-700">Modalidad:</strong> Presencial (CUTONALA)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> TCC y Terapia de Juego</div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=infantil" 
             class="w-full text-center bg-lavanda-50 hover:bg-lavanda-500 text-lavanda-600 hover:text-white font-bold py-2.5 rounded-xl border border-lavanda-200 hover:border-lavanda-500 transition duration-200 text-sm">
            Agendar Terapia Infantil
          </a>
        </div>

        <!-- PRODUCTO 6: Orientación Adolescentes -->
        <div id="prod_6"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_infantil subcat_online subcat_humanista clase_adolescentes clase_orientacion clase_psicologica prod_adolescentes bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="infantil"
             data-modalidad="online"
             data-enfoque="humanista"
             data-nombre="orientacion psicologica para adolescentes">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-lavanda-100 text-lavanda-500 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-compass"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 min
              </span>
            </div>
            
            <h3 id="titulo_prod_6" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Orientación Psicológica para Adolescentes</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Acompañamiento en identidad, presión social, rendimiento escolar y habilidades socioemocionales para jóvenes.
            </p>

            <div class="space-y-1.5 mb-6 text-xs text-slate-600 bg-arena-50 p-3 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Adolescentes</div>
              <div><strong class="text-slate-700">Modalidad:</strong> En Línea (Virtual)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Humanista</div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=adolescentes" 
             class="w-full text-center bg-lavanda-50 hover:bg-lavanda-500 text-lavanda-600 hover:text-white font-bold py-2.5 rounded-xl border border-lavanda-200 hover:border-lavanda-500 transition duration-200 text-sm">
            Agendar para Adolescentes
          </a>
        </div>

        <!-- PRODUCTO 7: Taller Grupal Mindfulness -->
        <div id="prod_7"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_grupal subcat_online subcat_tcc clase_mindfulness clase_taller clase_estres prod_mindfulness bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="grupal"
             data-modalidad="online"
             data-enfoque="tcc"
             data-nombre="taller grupal de mindfulness y estres">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-spa"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                90 min
              </span>
            </div>
            
            <h3 id="titulo_prod_7" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Taller Grupal de Mindfulness y Estrés</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Entrenamiento vivencial en técnicas de atención plena, respiración diafragmática y prevención del burnout estudiantil y laboral.
            </p>

            <div class="space-y-1.5 mb-6 text-xs text-slate-600 bg-arena-50 p-3 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Grupal y Talleres</div>
              <div><strong class="text-slate-700">Modalidad:</strong> En Línea (Virtual)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> TCC & Mindfulness</div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=grupos" 
             class="w-full text-center bg-amber-50 hover:bg-amber-600 text-amber-800 hover:text-white font-bold py-2.5 rounded-xl border border-amber-200 hover:border-amber-600 transition duration-200 text-sm">
            Inscribirme al Taller
          </a>
        </div>

        <!-- PRODUCTO 8: Acompañamiento en Duelo -->
        <div id="prod_8"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_grupal subcat_presencial subcat_humanista clase_duelo clase_tanatologia clase_acompanamiento prod_duelo bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="grupal"
             data-modalidad="presencial"
             data-enfoque="humanista"
             data-nombre="circulo de acompañamiento en duelo">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-feather-pointed"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                90 min
              </span>
            </div>
            
            <h3 id="titulo_prod_8" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Círculo de Acompañamiento en Duelo</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Espacio grupal cálido guiado por tanatólogos para elaborar pérdidas significativas y transiciones difíciles en comunidad.
            </p>

            <div class="space-y-1.5 mb-6 text-xs text-slate-600 bg-arena-50 p-3 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Grupal / Círculo</div>
              <div><strong class="text-slate-700">Modalidad:</strong> Presencial (CUTONALA)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Tanatología y Humanista</div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=duelo" 
             class="w-full text-center bg-calma-50 hover:bg-calma-500 text-calma-700 hover:text-white font-bold py-2.5 rounded-xl border border-calma-200 hover:border-calma-500 transition duration-200 text-sm">
            Agendar en este Círculo
          </a>
        </div>

        <!-- PRODUCTO 9: Psiquiatría y Salud Integral -->
        <div id="prod_9"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_individual subcat_presencial subcat_hibrida subcat_tcc clase_psiquiatria clase_salud_integral clase_consulta prod_psiquiatria bg-white rounded-3xl p-8 shadow-sm hover:shadow-tarjeta border border-slate-200/60 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="individual"
             data-modalidad="presencial hibrida"
             data-enfoque="tcc"
             data-nombre="consulta psiquiatrica y salud integral">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="w-12 h-12 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center text-xl font-bold group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-stethoscope"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                45 - 60 min
              </span>
            </div>
            
            <h3 id="titulo_prod_9" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Consulta Psiquiátrica y Salud Integral</h3>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">
              Evaluación médica neurológica y farmacológica ética para el manejo de trastornos severos del ánimo e insomnio persistente.
            </p>

            <div class="space-y-1.5 mb-6 text-xs text-slate-600 bg-arena-50 p-3 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Individual / Médica</div>
              <div><strong class="text-slate-700">Modalidad:</strong> Presencial (CUTONALA) / Híbrida</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Biopsicosocial & TCC</div>
            </div>
          </div>

          <a href="{{ url('/citas') }}?servicio=psiquiatria" 
             class="w-full text-center bg-teal-50 hover:bg-teal-700 text-teal-800 hover:text-white font-bold py-2.5 rounded-xl border border-teal-200 hover:border-teal-700 transition duration-200 text-sm">
            Consulta Psiquiátrica
          </a>
        </div>

      </div>

      <!-- MENSAJE CUANDO NINGÚN PRODUCTO CUMPLE LOS FILTROS -->
      <div id="mensaje_sin_resultados" class="oculto text-center py-16">
        <div class="w-16 h-16 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center mx-auto text-2xl mb-4">
          <i class="fa-solid fa-filter-circle-xmark"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-800 mb-1">No se encontraron servicios con esta búsqueda o filtros</h3>
        <p class="text-sm text-slate-500 mb-4">Intenta escribiendo otra palabra o presiona "Limpiar" para restablecer la vista completa.</p>
      </div>

    </div>
  </section>

  <!-- Sección Explicativa de Corrientes Psicológicas -->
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
            Se enfoca en identificar cómo los pensamientos influyen en las emociones y las conductas. Es un modelo estructurado, práctico y con metas a corto y mediano plazo.
          </p>
        </div>

        <!-- Enfoque 2 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-salvia-600 text-white flex items-center justify-center font-bold">2</span>
            <h3 class="text-lg font-bold text-slate-800">Enfoque Humanista y Centrado en la Persona</h3>
          </div>
          <p class="text-slate-600 text-sm leading-relaxed">
            Reconoce la capacidad innata de cada ser humano para sanar y autorrealizarse. El terapeuta ofrece una aceptación incondicional y empática sin juicio.
          </p>
        </div>

        <!-- Enfoque 3 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-lavanda-500 text-white flex items-center justify-center font-bold">3</span>
            <h3 class="text-lg font-bold text-slate-800">Terapia Sistémica y Familiar</h3>
          </div>
          <p class="text-slate-600 text-sm leading-relaxed">
            Comprende que los problemas del individuo ocurren dentro de una red de relaciones familiares y sociales. Ideal para dinámicas y convivencia.
          </p>
        </div>

        <!-- Enfoque 4 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold">4</span>
            <h3 class="text-lg font-bold text-slate-800">Aceptación y Compromiso (ACT) & Mindfulness</h3>
          </div>
          <p class="text-slate-600 text-sm leading-relaxed">
            Basada en la flexibilidad psicológica: en lugar de luchar contra pensamientos dolorosos, aprendemos a aceptarlos y tomar acciones alineadas con nuestros valores.
          </p>
        </div>

      </div>

    </div>
  </section>

@endsection

@push('scripts')
  <!-- Vinculación del script JavaScript de filtrado y búsqueda requerido para la práctica -->
  <script src="{{ asset('js/filtro.js') }}"></script>
@endpush
