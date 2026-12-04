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

  <!-- MENÚ DE CATEGORÍAS Y SUBCATEGORÍAS PARA FILTRADO Y BÚSQUEDA (Diseño Minimalista) -->
  <section class="py-8 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- 1. BARRA MINIMALISTA FLOTANTE CON SEGMENTOS (Estilo Doctoralia / Selia / Airbnb) -->
      <div class="relative bg-white rounded-3xl md:rounded-full border border-slate-200/90 shadow-md p-2 md:p-2.5 transition-all duration-300 hover:shadow-lg">
        
        <div class="flex flex-col md:flex-row md:items-center divide-y md:divide-y-0 md:divide-x divide-slate-100">
          
          <!-- SEGMENTO 1: Motivo de Consulta / Enfoque (cat_enfoque) -->
          <div class="relative flex-1 group">
            <button type="button" 
                    id="trigger_enfoque" 
                    class="w-full text-left px-5 py-3 rounded-2xl md:rounded-full hover:bg-slate-50 transition-colors flex items-center justify-between cursor-pointer focus:outline-none">
              <div>
                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Motivo de consulta</span>
                <span id="label_display_enfoque" class="block text-sm sm:text-base font-bold text-slate-800 truncate">Todos los motivos</span>
              </div>
              <i id="chevron_enfoque" class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-200 ml-2"></i>
            </button>

            <!-- Dropdown Flotante Categoria 3: Enfoque / Motivo -->
            <div id="division_categoria_enfoque" 
                 class="division-categoria dropdown-menu-flotante hidden absolute top-full left-0 mt-3 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-100 p-4 z-50">
              <div class="flex items-center justify-between pb-2.5 mb-2.5 border-b border-slate-100">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Selecciona tu motivo o enfoque</span>
                <span class="text-xs text-slate-400 font-mono">cat_enfoque</span>
              </div>
              
              <div class="space-y-1.5 text-sm sm:text-base">
                <!-- Ver Todos -->
                <label for="check_todos_enfoque" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-lavanda-50/60 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_todos_enfoque" checked class="w-4 h-4 rounded text-lavanda-500 focus:ring-lavanda-500 cursor-pointer">
                  <span id="label_todos_enfoque" class="font-bold text-lavanda-700">Ver Todos los Enfoques</span>
                </label>
                <!-- Subcat 1 -->
                <label for="check_subcat_tcc" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_subcat_tcc" class="w-4 h-4 rounded text-lavanda-500 focus:ring-lavanda-500 cursor-pointer">
                  <span id="label_subcat_tcc" class="text-slate-700">Cognitivo-Conductual (TCC / Ansiedad)</span>
                </label>
                <!-- Subcat 2 -->
                <label for="check_subcat_humanista" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_subcat_humanista" class="w-4 h-4 rounded text-lavanda-500 focus:ring-lavanda-500 cursor-pointer">
                  <span id="label_subcat_humanista" class="text-slate-700">Humanista y Tanatología (Duelo)</span>
                </label>
                <!-- Subcat 3 -->
                <label for="check_subcat_sistemica" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_subcat_sistemica" class="w-4 h-4 rounded text-lavanda-500 focus:ring-lavanda-500 cursor-pointer">
                  <span id="label_subcat_sistemica" class="text-slate-700">Sistémica y Relacional (Vínculos)</span>
                </label>
              </div>
            </div>
          </div>

          <!-- SEGMENTO 2: Tipo de Cita / Atención (cat_tipo) -->
          <div class="relative flex-1 group">
            <button type="button" 
                    id="trigger_tipo" 
                    class="w-full text-left px-5 py-3 rounded-2xl md:rounded-full hover:bg-slate-50 transition-colors flex items-center justify-between cursor-pointer focus:outline-none">
              <div>
                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Tipo de cita</span>
                <span id="label_display_tipo" class="block text-sm sm:text-base font-bold text-slate-800 truncate">Todos los tipos</span>
              </div>
              <i id="chevron_tipo" class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-200 ml-2"></i>
            </button>

            <!-- Dropdown Flotante Categoria 1: Tipo de cita -->
            <div id="division_categoria_tipo" 
                 class="division-categoria dropdown-menu-flotante hidden absolute top-full left-0 md:left-2 mt-3 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-100 p-4 z-50">
              <div class="flex items-center justify-between pb-2.5 mb-2.5 border-b border-slate-100">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Selecciona tu tipo de cita</span>
                <span class="text-xs text-slate-400 font-mono">cat_tipo</span>
              </div>
              
              <div class="space-y-1.5 text-sm sm:text-base">
                <!-- Ver Todos -->
                <label for="check_todos_tipo" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-calma-50/60 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_todos_tipo" checked class="w-4 h-4 rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
                  <span id="label_todos_tipo" class="font-bold text-calma-700">Ver Todos los Tipos</span>
                </label>
                <!-- Subcat 1 -->
                <label for="check_subcat_individual" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_subcat_individual" class="w-4 h-4 rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
                  <span id="label_subcat_individual" class="text-slate-700">Cita individual (Terapia)</span>
                </label>
                <!-- Subcat 2 -->
                <label for="check_subcat_pareja" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_subcat_pareja" class="w-4 h-4 rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
                  <span id="label_subcat_pareja" class="text-slate-700">Cita de pareja y familia</span>
                </label>
                <!-- Subcat 3 -->
                <label for="check_subcat_infantil" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_subcat_infantil" class="w-4 h-4 rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
                  <span id="label_subcat_infantil" class="text-slate-700">Cita infantil y adolescentes</span>
                </label>
                <!-- Subcat 4 -->
                <label for="check_subcat_grupal" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_subcat_grupal" class="w-4 h-4 rounded text-calma-500 focus:ring-calma-500 cursor-pointer">
                  <span id="label_subcat_grupal" class="text-slate-700">Grupos y talleres</span>
                </label>
              </div>
            </div>
          </div>

          <!-- SEGMENTO 3: Modalidad de Consulta (cat_modalidad) -->
          <div class="relative flex-1 group">
            <button type="button" 
                    id="trigger_modalidad" 
                    class="w-full text-left px-5 py-3 rounded-2xl md:rounded-full hover:bg-slate-50 transition-colors flex items-center justify-between cursor-pointer focus:outline-none">
              <div>
                <span class="block text-xs font-bold text-slate-500 uppercase tracking-wider">¿Cuándo / Modalidad?</span>
                <span id="label_display_modalidad" class="block text-sm sm:text-base font-bold text-slate-800 truncate">En Línea / Presencial</span>
              </div>
              <i id="chevron_modalidad" class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-200 ml-2"></i>
            </button>

            <!-- Dropdown Flotante Categoria 2: Modalidad -->
            <div id="division_categoria_modalidad" 
                 class="division-categoria dropdown-menu-flotante hidden absolute top-full left-0 md:right-0 md:left-auto mt-3 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-100 p-4 z-50">
              <div class="flex items-center justify-between pb-2.5 mb-2.5 border-b border-slate-100">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Selecciona la modalidad</span>
                <span class="text-xs text-slate-400 font-mono">cat_modalidad</span>
              </div>
              
              <div class="space-y-1.5 text-sm sm:text-base">
                <!-- Ver Todos -->
                <label for="check_todos_modalidad" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-salvia-50/60 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_todos_modalidad" checked class="w-4 h-4 rounded text-salvia-500 focus:ring-salvia-500 cursor-pointer">
                  <span id="label_todos_modalidad" class="font-bold text-salvia-700">Ver Todas las Modalidades</span>
                </label>
                <!-- Subcat 1 -->
                <label for="check_subcat_online" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_subcat_online" class="w-4 h-4 rounded text-salvia-500 focus:ring-salvia-500 cursor-pointer">
                  <span id="label_subcat_online" class="text-slate-700">En Línea (Videollamada Virtual)</span>
                </label>
                <!-- Subcat 2 -->
                <label for="check_subcat_presencial" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_subcat_presencial" class="w-4 h-4 rounded text-salvia-500 focus:ring-salvia-500 cursor-pointer">
                  <span id="label_subcat_presencial" class="text-slate-700">Presencial (Sede CUTONALA)</span>
                </label>
                <!-- Subcat 3 -->
                <label for="check_subcat_hibrida" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 cursor-pointer transition select-none">
                  <input type="checkbox" id="check_subcat_hibrida" class="w-4 h-4 rounded text-salvia-500 focus:ring-salvia-500 cursor-pointer">
                  <span id="label_subcat_hibrida" class="text-slate-700">Modalidad Híbrida / Mixta</span>
                </label>
              </div>
            </div>
          </div>

          <!-- BOTONES DE ACCIÓN: Botón Buscar Circular + Botón Filtros -->
          <div class="flex items-center justify-end gap-2 p-2 shrink-0">
            <!-- Campo de búsqueda expandible (oculto por defecto) -->
            <div id="division_buscador_inline" class="hidden relative">
              <input type="text"
                     id="campo_busqueda_inline"
                     placeholder="Escribe una palabra clave..."
                     class="w-56 sm:w-64 pl-4 pr-10 py-2.5 bg-white rounded-full border border-calma-300 shadow-sm focus:ring-2 focus:ring-calma-500 focus:outline-none text-base sm:text-sm text-slate-800 placeholder-slate-400 transition-all duration-300">
              <button type="button" id="boton_cerrar_busqueda" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer" title="Cerrar búsqueda">
                <i class="fa-solid fa-xmark text-sm"></i>
              </button>
            </div>

            <button type="button" 
                    id="boton_buscar" 
                    class="w-12 h-12 rounded-full bg-calma-500 hover:bg-calma-600 text-white flex items-center justify-center shadow-md transition-all duration-300 hover:scale-105 cursor-pointer"
                    title="Buscar por palabra clave">
              <i class="fa-solid fa-magnifying-glass text-base"></i>
            </button>

            <button type="button" 
                    id="boton_limpiar" 
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-calma-600 hover:text-calma-700 hover:bg-calma-50/70 text-sm font-semibold transition-all duration-200 cursor-pointer"
                    title="Restablecer todos los filtros">
                <i class="fa-solid fa-rotate-left text-xs"></i>
               <span>Limpiar filtros</span>
            </button>
          </div>

        </div>

      </div>

      <!-- 2. ENCABEZADO DE RESULTADOS -->
      <div class="mt-10 mb-6">
        
        <!-- Contador de Resultados Dinámico -->
        <div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Encontramos <span id="contador_servicios" class="text-calma-600">9</span> servicios y terapias para ti
          </h2>
          <p class="text-xs text-slate-500 mt-1">
            Filtra por motivo, tipo de cita o modalidad, o busca directamente por palabra clave.
          </p>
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
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_individual subcat_online subcat_presencial subcat_tcc clase_ansiedad clase_estres clase_terapia_individual prod_ansiedad bg-white rounded-3xl p-8 shadow-sm border border-slate-200 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="individual"
             data-modalidad="online presencial"
             data-enfoque="tcc"
             data-nombre="terapia individual para ansiedad y estres">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span id="icono_prod_1" class="icono-servicio w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl font-bold transition-all duration-500">
                <i class="fa-solid fa-user"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 - 60 min
              </span>
            </div>
            
            <h3 id="titulo_prod_1" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Terapia Individual para Ansiedad y Estrés</h3>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-4">
              Atención personalizada para el manejo de pensamientos automáticos, regulación de crisis de pánico y reconfiguración de proyectos de vida.
            </p>

            <div class="space-y-2 mb-6 text-sm text-slate-600 leading-relaxed bg-arena-50 p-4 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Individual</div>
              <div><strong class="text-slate-700">Modalidad:</strong> En Línea y Presencial (CUTONALA)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Cognitivo-Conductual (TCC)</div>
            </div>
          </div>

          <a href="{{ url('/contacto') }}" 
             id="btn_servicio_1"
             class="boton-servicio w-full text-center bg-calma-50 text-calma-700 font-bold py-3 rounded-xl border border-calma-200 transition-all duration-300 text-sm sm:text-base block cursor-pointer select-none">
            Consultar Terapia Individual
          </a>
        </div>

        <!-- PRODUCTO 2: Terapia Individual Humanista -->
        <div id="prod_2"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_individual subcat_online subcat_humanista clase_humanista clase_crecimiento clase_psicoterapia prod_humanista bg-white rounded-3xl p-8 shadow-sm border border-slate-200 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="individual"
             data-modalidad="online"
             data-enfoque="humanista"
             data-nombre="psicoterapia humanista y crecimiento">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span id="icono_prod_2" class="icono-servicio w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl font-bold transition-all duration-500">
                <i class="fa-solid fa-seedling"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 min
              </span>
            </div>
            
            <h3 id="titulo_prod_2" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Psicoterapia Humanista y Crecimiento</h3>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-4">
              Espacio empático centrado en la persona para fortalecer la autoestima, autoconocimiento y exploración emocional libre de juicios.
            </p>

            <div class="space-y-2 mb-6 text-sm text-slate-600 leading-relaxed bg-arena-50 p-4 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Individual</div>
              <div><strong class="text-slate-700">Modalidad:</strong> En Línea (Virtual)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Humanista y Centrado en la Persona</div>
            </div>
          </div>

          <a href="{{ url('/contacto') }}" 
             id="btn_servicio_2"
             class="boton-servicio w-full text-center bg-calma-50 text-calma-700 font-bold py-3 rounded-xl border border-calma-200 transition-all duration-300 text-sm sm:text-base block cursor-pointer select-none">
            Consultar Sesión Humanista
          </a>
        </div>

        <!-- PRODUCTO 3: Terapia de Pareja -->
        <div id="prod_3"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_pareja subcat_presencial subcat_sistemica clase_pareja clase_vinculo clase_afectivo prod_pareja bg-white rounded-3xl p-8 shadow-sm border border-slate-200 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="pareja"
             data-modalidad="presencial"
             data-enfoque="sistemica"
             data-nombre="terapia de pareja y vinculo afectivo">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span id="icono_prod_3" class="icono-servicio w-12 h-12 rounded-2xl bg-salvia-100 text-salvia-600 flex items-center justify-center text-xl font-bold transition-all duration-500">
                <i class="fa-solid fa-user-group"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                60 - 75 min
              </span>
            </div>
            
            <h3 id="titulo_prod_3" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Terapia de Pareja y Vínculo Afectivo</h3>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-4">
              Espacio neutral para abordar dinámicas de conflicto, heridas de confianza, acuerdos de convivencia y comunicación constructiva.
            </p>

            <div class="space-y-2 mb-6 text-sm text-slate-600 leading-relaxed bg-arena-50 p-4 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Terapia de Pareja</div>
              <div><strong class="text-slate-700">Modalidad:</strong> Presencial (CUTONALA)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Sistémico Relacional</div>
            </div>
          </div>

          <a href="{{ url('/contacto') }}" 
             id="btn_servicio_3"
             class="boton-servicio w-full text-center bg-salvia-50 text-salvia-700 font-bold py-3 rounded-xl border border-salvia-200 transition-all duration-300 text-sm sm:text-base block cursor-pointer select-none">
            Consultar Terapia de Pareja
          </a>
        </div>

        <!-- PRODUCTO 4: Terapia Familiar -->
        <div id="prod_4"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_pareja subcat_online subcat_hibrida subcat_sistemica clase_familiar clase_comunicacion clase_asertiva prod_familiar bg-white rounded-3xl p-8 shadow-sm border border-slate-200 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="pareja"
             data-modalidad="online hibrida"
             data-enfoque="sistemica"
             data-nombre="terapia familiar y comunicacion asertiva">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span id="icono_prod_4" class="icono-servicio w-12 h-12 rounded-2xl bg-salvia-100 text-salvia-600 flex items-center justify-center text-xl font-bold transition-all duration-500">
                <i class="fa-solid fa-people-roof"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                75 min
              </span>
            </div>
            
            <h3 id="titulo_prod_4" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Terapia Familiar y Comunicación Asertiva</h3>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-4">
              Intervención en la estructura y roles familiares para desarticular pautas disfuncionales y fortalecer el apoyo intergeneracional.
            </p>

            <div class="space-y-2 mb-6 text-sm text-slate-600 leading-relaxed bg-arena-50 p-4 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Terapia Familiar</div>
              <div><strong class="text-slate-700">Modalidad:</strong> En Línea / Híbrida</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Sistémico Familiar</div>
            </div>
          </div>

          <a href="{{ url('/contacto') }}" 
             id="btn_servicio_4"
             class="boton-servicio w-full text-center bg-salvia-50 text-salvia-700 font-bold py-3 rounded-xl border border-salvia-200 transition-all duration-300 text-sm sm:text-base block cursor-pointer select-none">
            Consultar Terapia Familiar
          </a>
        </div>

        <!-- PRODUCTO 5: Terapia Infantil -->
        <div id="prod_5"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_infantil subcat_presencial subcat_tcc clase_infantil clase_conducta clase_escolar prod_infantil bg-white rounded-3xl p-8 shadow-sm border border-slate-200 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="infantil"
             data-modalidad="presencial"
             data-enfoque="tcc"
             data-nombre="terapia infantil y conducta escolar">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span id="icono_prod_5" class="icono-servicio w-12 h-12 rounded-2xl bg-lavanda-100 text-lavanda-500 flex items-center justify-center text-xl font-bold transition-all duration-500">
                <i class="fa-solid fa-child-reaching"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 min
              </span>
            </div>
            
            <h3 id="titulo_prod_5" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Terapia Infantil y Conducta Escolar</h3>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-4">
              Ludoterapia y técnicas conductuales adaptadas para el manejo del miedo, ansiedad por separación y conducta en edad escolar.
            </p>

            <div class="space-y-2 mb-6 text-sm text-slate-600 leading-relaxed bg-arena-50 p-4 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Infantil</div>
              <div><strong class="text-slate-700">Modalidad:</strong> Presencial (CUTONALA)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> TCC y Terapia de Juego</div>
            </div>
          </div>

          <a href="{{ url('/contacto') }}" 
             id="btn_servicio_5"
             class="boton-servicio w-full text-center bg-lavanda-50 text-lavanda-600 font-bold py-3 rounded-xl border border-lavanda-200 transition-all duration-300 text-sm sm:text-base block cursor-pointer select-none">
            Consultar Terapia Infantil
          </a>
        </div>

        <!-- PRODUCTO 6: Orientación Adolescentes -->
        <div id="prod_6"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_infantil subcat_online subcat_humanista clase_adolescentes clase_orientacion clase_psicologica prod_adolescentes bg-white rounded-3xl p-8 shadow-sm border border-slate-200 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="infantil"
             data-modalidad="online"
             data-enfoque="humanista"
             data-nombre="orientacion psicologica para adolescentes">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span id="icono_prod_6" class="icono-servicio w-12 h-12 rounded-2xl bg-lavanda-100 text-lavanda-500 flex items-center justify-center text-xl font-bold transition-all duration-500">
                <i class="fa-solid fa-compass"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                50 min
              </span>
            </div>
            
            <h3 id="titulo_prod_6" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Orientación Psicológica para Adolescentes</h3>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-4">
              Acompañamiento en identidad, presión social, rendimiento escolar y habilidades socioemocionales para jóvenes.
            </p>

            <div class="space-y-2 mb-6 text-sm text-slate-600 leading-relaxed bg-arena-50 p-4 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Adolescentes</div>
              <div><strong class="text-slate-700">Modalidad:</strong> En Línea (Virtual)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Humanista</div>
            </div>
          </div>

          <a href="{{ url('/contacto') }}" 
             id="btn_servicio_6"
             class="boton-servicio w-full text-center bg-lavanda-50 text-lavanda-600 font-bold py-3 rounded-xl border border-lavanda-200 transition-all duration-300 text-sm sm:text-base block cursor-pointer select-none">
            Consultar para Adolescentes
          </a>
        </div>

        <!-- PRODUCTO 7: Taller Grupal Mindfulness -->
        <div id="prod_7"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_grupal subcat_online subcat_tcc clase_mindfulness clase_taller clase_estres prod_mindfulness bg-white rounded-3xl p-8 shadow-sm border border-slate-200 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="grupal"
             data-modalidad="online"
             data-enfoque="tcc"
             data-nombre="taller grupal de mindfulness y estres">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span id="icono_prod_7" class="icono-servicio w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl font-bold transition-all duration-500">
                <i class="fa-solid fa-spa"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                90 min
              </span>
            </div>
            
            <h3 id="titulo_prod_7" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Taller Grupal de Mindfulness y Estrés</h3>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-4">
              Entrenamiento vivencial en técnicas de atención plena, respiración diafragmática y prevención del burnout estudiantil y laboral.
            </p>

            <div class="space-y-2 mb-6 text-sm text-slate-600 leading-relaxed bg-arena-50 p-4 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Grupal y Talleres</div>
              <div><strong class="text-slate-700">Modalidad:</strong> En Línea (Virtual)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> TCC & Mindfulness</div>
            </div>
          </div>

          <a href="{{ url('/contacto') }}" 
             id="btn_servicio_7"
             class="boton-servicio w-full text-center bg-amber-50 text-amber-800 font-bold py-3 rounded-xl border border-amber-200 transition-all duration-300 text-sm sm:text-base block cursor-pointer select-none">
            Informes del Taller
          </a>
        </div>

        <!-- PRODUCTO 8: Acompañamiento en Duelo -->
        <div id="prod_8"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_grupal subcat_presencial subcat_humanista clase_duelo clase_tanatologia clase_acompanamiento prod_duelo bg-white rounded-3xl p-8 shadow-sm border border-slate-200 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="grupal"
             data-modalidad="presencial"
             data-enfoque="humanista"
             data-nombre="circulo de acompañamiento en duelo">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span id="icono_prod_8" class="icono-servicio w-12 h-12 rounded-2xl bg-calma-100 text-calma-600 flex items-center justify-center text-xl font-bold transition-all duration-500">
                <i class="fa-solid fa-feather-pointed"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                90 min
              </span>
            </div>
            
            <h3 id="titulo_prod_8" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Círculo de Acompañamiento en Duelo</h3>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-4">
              Espacio grupal cálido guiado por tanatólogos para elaborar pérdidas significativas y transiciones difíciles en comunidad.
            </p>

            <div class="space-y-2 mb-6 text-sm text-slate-600 leading-relaxed bg-arena-50 p-4 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Grupal / Círculo</div>
              <div><strong class="text-slate-700">Modalidad:</strong> Presencial (CUTONALA)</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Tanatología y Humanista</div>
            </div>
          </div>

          <a href="{{ url('/contacto') }}" 
             id="btn_servicio_8"
             class="boton-servicio w-full text-center bg-calma-50 text-calma-700 font-bold py-3 rounded-xl border border-calma-200 transition-all duration-300 text-sm sm:text-base block cursor-pointer select-none">
            Informes del Círculo
          </a>
        </div>

        <!-- PRODUCTO 9: Psiquiatría y Salud Integral -->
        <div id="prod_9"
             class="producto-servicio cat_tipo cat_modalidad cat_enfoque subcat_individual subcat_presencial subcat_hibrida subcat_tcc clase_psiquiatria clase_salud_integral clase_consulta prod_psiquiatria bg-white rounded-3xl p-8 shadow-sm border border-slate-200 transition-all duration-300 flex flex-col justify-between group"
             data-tipo="individual"
             data-modalidad="presencial hibrida"
             data-enfoque="tcc"
             data-nombre="consulta psiquiatrica y salud integral">
          <div>
            <div class="flex items-center justify-between mb-4">
              <span id="icono_prod_9" class="icono-servicio w-12 h-12 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center text-xl font-bold transition-all duration-500">
                <i class="fa-solid fa-stethoscope"></i>
              </span>
              <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                45 - 60 min
              </span>
            </div>
            
            <h3 id="titulo_prod_9" class="nombre-producto text-xl font-bold text-slate-800 mb-2">Consulta Psiquiátrica y Salud Integral</h3>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-4">
              Evaluación médica neurológica y farmacológica ética para el manejo de trastornos severos del ánimo e insomnio persistente.
            </p>

            <div class="space-y-2 mb-6 text-sm text-slate-600 leading-relaxed bg-arena-50 p-4 rounded-2xl border border-slate-100">
              <div><strong class="text-slate-700">Tipo:</strong> Individual / Médica</div>
              <div><strong class="text-slate-700">Modalidad:</strong> Presencial (CUTONALA) / Híbrida</div>
              <div><strong class="text-slate-700">Enfoque:</strong> Biopsicosocial & TCC</div>
            </div>
          </div>

          <a href="{{ url('/contacto') }}" 
             id="btn_servicio_9"
             class="boton-servicio w-full text-center bg-teal-50 text-teal-800 font-bold py-3 rounded-xl border border-teal-200 transition-all duration-300 text-sm sm:text-base block cursor-pointer select-none">
            Informes Psiquiatría
          </a>
        </div>

      </div>

      <!-- MENSAJE CUANDO NINGÚN PRODUCTO CUMPLE LOS FILTROS -->
      <div id="mensaje_sin_resultados" class="oculto text-center py-16">
        <div class="w-16 h-16 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center mx-auto text-2xl mb-4">
          <i class="fa-solid fa-filter-circle-xmark"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-800 mb-1">No se encontraron servicios con esta búsqueda o filtros</h3>
        <p class="text-base text-slate-500 mb-4">Intenta escribiendo otra palabra o presiona "Filtros" para restablecer la vista completa.</p>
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
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-3 mb-3">
          ¿En qué corrientes psicológicas trabajamos?
        </h2>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
          Conocer el enfoque te ayuda a entender cómo será tu proceso. Todas nuestras corrientes cuentan con respaldo de eficacia terapéutica.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Enfoque 1 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-calma-500 text-white flex items-center justify-center font-bold shrink-0">1</span>
            <h3 class="text-lg sm:text-xl font-bold text-slate-800">Terapia Cognitivo-Conductual (TCC)</h3>
          </div>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Se enfoca en identificar cómo los pensamientos influyen en las emociones y las conductas. Es un modelo estructurado, práctico y con metas a corto y mediano plazo.
          </p>
        </div>

        <!-- Enfoque 2 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-salvia-600 text-white flex items-center justify-center font-bold shrink-0">2</span>
            <h3 class="text-lg sm:text-xl font-bold text-slate-800">Enfoque Humanista y Centrado en la Persona</h3>
          </div>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Reconoce la capacidad innata de cada ser humano para sanar y autorrealizarse. El terapeuta ofrece una aceptación incondicional y empática sin juicio.
          </p>
        </div>

        <!-- Enfoque 3 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-lavanda-500 text-white flex items-center justify-center font-bold shrink-0">3</span>
            <h3 class="text-lg sm:text-xl font-bold text-slate-800">Terapia Sistémica y Familiar</h3>
          </div>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Comprende que los problemas del individuo ocurren dentro de una red de relaciones familiares y sociales. Ideal para dinámicas y convivencia.
          </p>
        </div>

        <!-- Enfoque 4 -->
        <div class="p-6 sm:p-8 rounded-2xl bg-arena-50 border border-slate-200">
          <div class="flex items-center gap-3 mb-3">
            <span class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold shrink-0">4</span>
            <h3 class="text-lg sm:text-xl font-bold text-slate-800">Aceptación y Compromiso (ACT) & Mindfulness</h3>
          </div>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Basada en la flexibilidad psicológica: en lugar de luchar contra pensamientos dolorosos, aprendemos a aceptarlos y tomar acciones alineadas con nuestros valores.
          </p>
        </div>

      </div>

    </div>
  </section>

@endsection

@push('scripts')
  <!-- Vinculación del script JavaScript de filtrado, búsqueda, transiciones y eventos del mouse -->
  <script src="{{ asset('js/filtro.js') }}"></script>
@endpush
