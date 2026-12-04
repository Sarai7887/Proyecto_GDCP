/**
 * FILTRADO, BÚSQUEDA Y TRANSICIONES / ANIMACIONES DEL MOUSE CON JAVASCRIPT
 * 
 * Cumplimiento de requerimientos de la actividad:
 * 1. Funciones explícitas para las acciones del mouseover y mouseout (y eventos mouse adicionales).
 * 2. Enlace a componentes mediante ById.
 * 3. Agregar eventos mediante addEventListener.
 * 4. Enlace a divisiones mediante ClassName.
 * 5. Uso de classList.remove y classList.add en las divisiones para clases de Tailwind.
 * 6. Por lo menos 3 efectos, transiciones y animaciones diferentes aplicables a más de un evento:
 *    - Efecto 1: Elevación vertical (-translate-y-2) y halo de sombra (shadow-xl) en categorías.
 *    - Efecto 2: Rotación dinámica (rotate-12) y escalado (scale-125) en iconos de servicios.
 *    - Efecto 3: Animación de pulso continuo (animate-pulse) y anillo de enfoque (ring-4) en el buscador.
 *    - Efecto 4: Traslación elástica (-translate-y-1) y presión de click (scale-95) en botones CTA.
 * 7. Búsqueda por nombre de producto y filtrado por categorías/subcategorías.
 * 8. Sin uso de base de datos.
 */

document.addEventListener("DOMContentLoaded", function () {

  // =========================================================================
  // 1. ENLACE A COMPONENTES MEDIANTE ById
  // =========================================================================

  // Enlace a divisiones de productos individuales mediante ById
  let prod1 = document.getElementById("prod_1");
  let prod2 = document.getElementById("prod_2");
  let prod3 = document.getElementById("prod_3");
  let prod4 = document.getElementById("prod_4");
  let prod5 = document.getElementById("prod_5");
  let prod6 = document.getElementById("prod_6");
  let prod7 = document.getElementById("prod_7");
  let prod8 = document.getElementById("prod_8");
  let prod9 = document.getElementById("prod_9");

  // Enlace a divisiones de categorías mediante ById
  let divCategoriaTipo = document.getElementById("division_categoria_tipo");
  let divCategoriaModalidad = document.getElementById("division_categoria_modalidad");
  let divCategoriaEnfoque = document.getElementById("division_categoria_enfoque");

  // Enlace a componentes del Buscador por Nombre mediante ById
  let divisionBuscador = document.getElementById("division_buscador");
  let campoBusqueda = document.getElementById("campo_busqueda");
  let botonBuscar = document.getElementById("boton_buscar");
  let botonLimpiar = document.getElementById("boton_limpiar");

  // Buscador inline expandible en la barra de filtros
  let divisionBuscadorInline = document.getElementById("division_buscador_inline");
  let campoBusquedaInline = document.getElementById("campo_busqueda_inline");
  let botonCerrarBusqueda = document.getElementById("boton_cerrar_busqueda");

  // Categoría 1: Tipo de Atención / Servicio
  let checkTodosTipo = document.getElementById("check_todos_tipo");
  let checkIndividual = document.getElementById("check_subcat_individual");
  let checkPareja = document.getElementById("check_subcat_pareja");
  let checkInfantil = document.getElementById("check_subcat_infantil");
  let checkGrupal = document.getElementById("check_subcat_grupal");

  // Categoría 2: Modalidad de Consulta
  let checkTodosModalidad = document.getElementById("check_todos_modalidad");
  let checkOnline = document.getElementById("check_subcat_online");
  let checkPresencial = document.getElementById("check_subcat_presencial");
  let checkHibrida = document.getElementById("check_subcat_hibrida");

  // Categoría 3: Enfoque Terapéutico
  let checkTodosEnfoque = document.getElementById("check_todos_enfoque");
  let checkTcc = document.getElementById("check_subcat_tcc");
  let checkHumanista = document.getElementById("check_subcat_humanista");
  let checkSistemica = document.getElementById("check_subcat_sistemica");

  // Mensaje cuando ningún producto coincide
  let mensajeSinResultados = document.getElementById("mensaje_sin_resultados");

  // =========================================================================
  // 2. ENLACE A DIVISIONES MEDIANTE ClassName
  // =========================================================================
  let productosServicios = document.getElementsByClassName("producto-servicio");
  let divisionesCategorias = document.getElementsByClassName("division-categoria");
  let iconosServicios = document.getElementsByClassName("icono-servicio");
  let botonesServicios = document.getElementsByClassName("boton-servicio");

  // =========================================================================
  // 3. FUNCIONES EXPLÍCITAS: EFECTOS, TRANSICIONES Y ANIMACIONES CON EL MOUSE
  // =========================================================================

  // -------------------------------------------------------------------------
  // EFECTO 0: RESALTE Y ESCALA 5% EN LA TARJETA DEL PRODUCTO
  // -------------------------------------------------------------------------
  function accionMouseOverTarjeta(evento) {
    let division = evento.currentTarget || this;
    division.style.transform = "scale(1.05)";
    division.style.zIndex = "20";
    division.classList.remove("border-slate-200");
    division.classList.add("border-calma-500");
    division.classList.remove("shadow-sm");
    division.classList.add("shadow-2xl");
    division.classList.add("rounded-3xl");
  }

  function accionMouseOutTarjeta(evento) {
    let division = evento.currentTarget || this;
    division.style.transform = "scale(1)";
    division.style.zIndex = "1";
    division.classList.remove("border-calma-500");
    division.classList.add("border-slate-200");
    division.classList.remove("shadow-2xl");
    division.classList.add("shadow-sm");
  }

  // -------------------------------------------------------------------------
  // EFECTO 1: TRANSICIÓN DE ELEVACIÓN VERTICAL (-translate-y-2) Y SOMBRA EN CATEGORÍAS
  // -------------------------------------------------------------------------
  function accionMouseOverCategoria(evento) {
    let division = evento.currentTarget || this;
    division.classList.add("-translate-y-2");
    division.classList.add("shadow-xl");
    division.classList.add("border-calma-400");
    division.classList.add("bg-calma-50");
    division.classList.remove("shadow-sm");
    division.classList.remove("border-slate-200");
    division.classList.remove("bg-white");
  }

  function accionMouseOutCategoria(evento) {
    let division = evento.currentTarget || this;
    division.classList.remove("-translate-y-2");
    division.classList.remove("shadow-xl");
    division.classList.remove("border-calma-400");
    division.classList.remove("bg-calma-50");
    division.classList.add("shadow-sm");
    division.classList.add("border-slate-200");
    division.classList.add("bg-white");
  }

  // -------------------------------------------------------------------------
  // EFECTO 2: TRANSICIÓN DE ROTACIÓN ANGULAR (rotate-12) Y ESCALADO (scale-125) EN ICONOS
  // -------------------------------------------------------------------------
  function accionMouseOverIcono(evento) {
    let icono = evento.currentTarget || this;
    icono.classList.add("rotate-12");
    icono.classList.add("scale-125");
    icono.classList.add("bg-calma-500");
    icono.classList.add("text-white");
    icono.classList.add("shadow-md");
  }

  function accionMouseOutIcono(evento) {
    let icono = evento.currentTarget || this;
    icono.classList.remove("rotate-12");
    icono.classList.remove("scale-125");
    icono.classList.remove("bg-calma-500");
    icono.classList.remove("text-white");
    icono.classList.remove("shadow-md");
  }

  // -------------------------------------------------------------------------
  // EFECTO 3: ANIMACIÓN DE PULSO CONTINUO (animate-pulse) Y ANILLO DE ENFOQUE (ring-4)
  // -------------------------------------------------------------------------
  function accionMouseOverBuscador() {
    if (divisionBuscador) {
      divisionBuscador.classList.add("ring-4");
      divisionBuscador.classList.add("ring-calma-200");
      divisionBuscador.classList.add("shadow-xl");
      divisionBuscador.classList.add("border-calma-400");
    }
    if (botonBuscar) {
      botonBuscar.classList.add("animate-pulse");
    }
  }

  function accionMouseOutBuscador() {
    if (divisionBuscador) {
      divisionBuscador.classList.remove("ring-4");
      divisionBuscador.classList.remove("ring-calma-200");
      divisionBuscador.classList.remove("shadow-xl");
      divisionBuscador.classList.remove("border-calma-400");
    }
    if (botonBuscar) {
      botonBuscar.classList.remove("animate-pulse");
    }
  }

  // -------------------------------------------------------------------------
  // EFECTO 4: TRASLACIÓN (-translate-y-1) Y PRESIÓN ELÁSTICA (scale-95) EN BOTONES CTA
  // Aplica a mouseover, mouseout, mousedown y mouseup
  // -------------------------------------------------------------------------
  function accionMouseOverBoton(evento) {
    let boton = evento.currentTarget || this;
    boton.classList.add("-translate-y-1");
    boton.classList.add("shadow-lg");
    boton.classList.add("bg-calma-600");
    boton.classList.add("text-white");
  }

  function accionMouseOutBoton(evento) {
    let boton = evento.currentTarget || this;
    boton.classList.remove("-translate-y-1");
    boton.classList.remove("shadow-lg");
    boton.classList.remove("bg-calma-600");
    boton.classList.remove("text-white");
  }

  function accionMouseDownBoton(evento) {
    let boton = evento.currentTarget || this;
    boton.classList.add("scale-95");
  }

  function accionMouseUpBoton(evento) {
    let boton = evento.currentTarget || this;
    boton.classList.remove("scale-95");
  }

  // =========================================================================
  // 4. AGREGAR EVENTOS MEDIANTE addEventListener
  // =========================================================================

  // A. Eventos a las tarjetas de productos
  for (let i = 0; i < productosServicios.length; i++) {
    let division = productosServicios[i];
    division.addEventListener("mouseover", accionMouseOverTarjeta);
    division.addEventListener("mouseout", accionMouseOutTarjeta);

    // Permitir que dar click en cualquier parte del recuadro lleve a la cita
    let botonEnlace = division.querySelector("a.boton-servicio");
    if (botonEnlace) {
      division.style.cursor = "pointer";
      division.addEventListener("click", function (e) {
        if (e.target !== botonEnlace && !botonEnlace.contains(e.target)) {
          window.location.href = botonEnlace.href;
        }
      });
    }
  }

  // =========================================================================
  // 4A. DROPDOWN TOGGLE HANDLERS (Menú Minimalista de Filtros)
  // =========================================================================

  function accionToggleDropdown(triggerId, dropdownId, chevronId, labelId) {
    let trigger = document.getElementById(triggerId);
    let dropdown = document.getElementById(dropdownId);
    let chevron = document.getElementById(chevronId);
    let label = document.getElementById(labelId);
    if (!trigger || !dropdown) return;

    // Al hacer click en el botón trigger, mostrar/ocultar el dropdown
    trigger.addEventListener("click", function () {
      // Cerrar los otros dropdowns primero
      let todosDropdowns = document.getElementsByClassName("dropdown-menu-flotante");
      for (let d = 0; d < todosDropdowns.length; d++) {
        if (todosDropdowns[d] !== dropdown) {
          todosDropdowns[d].classList.add("hidden");
        }
      }
      // Resetear chevrones de los otros dropdowns
      let chevronEnf = document.getElementById("chevron_enfoque");
      let chevronTip = document.getElementById("chevron_tipo");
      let chevronMod = document.getElementById("chevron_modalidad");
      if (chevronEnf && chevronId !== "chevron_enfoque") chevronEnf.classList.remove("rotate-180");
      if (chevronTip && chevronId !== "chevron_tipo") chevronTip.classList.remove("rotate-180");
      if (chevronMod && chevronId !== "chevron_modalidad") chevronMod.classList.remove("rotate-180");

      // Toggle del dropdown actual
      let estaOculto = dropdown.classList.contains("hidden");
      if (estaOculto) {
        dropdown.classList.remove("hidden");
        if (chevron) chevron.classList.add("rotate-180");
      } else {
        dropdown.classList.add("hidden");
        if (chevron) chevron.classList.remove("rotate-180");
      }
    });

    // Actualizar la etiqueta del botón cuando cambian los checkboxes
    let checkboxes = dropdown.querySelectorAll("input[type='checkbox']");
    for (let j = 0; j < checkboxes.length; j++) {
      checkboxes[j].addEventListener("change", function () {
        let seleccionados = [];
        for (let k = 0; k < checkboxes.length; k++) {
          if (checkboxes[k].checked && checkboxes[k].id.indexOf("check_todos") === -1) {
            let textoLabel = checkboxes[k].nextElementSibling;
            if (textoLabel) {
              seleccionados.push(textoLabel.textContent.trim());
            }
          }
        }
        if (label) {
          if (seleccionados.length === 0) {
            if (labelId === "label_display_enfoque") {
              label.textContent = "Todos los motivos";
            } else if (labelId === "label_display_tipo") {
              label.textContent = "Todos los tipos";
            } else if (labelId === "label_display_modalidad") {
              label.textContent = "En Línea / Presencial";
            }
          } else {
            label.textContent = seleccionados[0];
          }
        }
      });
    }
  }

  // Inicializar los 3 dropdowns del menú minimalista
  accionToggleDropdown("trigger_enfoque", "division_categoria_enfoque", "chevron_enfoque", "label_display_enfoque");
  accionToggleDropdown("trigger_tipo", "division_categoria_tipo", "chevron_tipo", "label_display_tipo");
  accionToggleDropdown("trigger_modalidad", "division_categoria_modalidad", "chevron_modalidad", "label_display_modalidad");

  // Cerrar dropdowns al hacer click fuera de la barra de filtros
  document.addEventListener("click", function (e) {
    let barraFiltros = document.querySelector(".rounded-3xl");
    if (barraFiltros && !barraFiltros.contains(e.target)) {
      let todosDropdowns = document.getElementsByClassName("dropdown-menu-flotante");
      for (let i = 0; i < todosDropdowns.length; i++) {
        todosDropdowns[i].classList.add("hidden");
      }
      let chevronEnf = document.getElementById("chevron_enfoque");
      let chevronTip = document.getElementById("chevron_tipo");
      let chevronMod = document.getElementById("chevron_modalidad");
      if (chevronEnf) chevronEnf.classList.remove("rotate-180");
      if (chevronTip) chevronTip.classList.remove("rotate-180");
      if (chevronMod) chevronMod.classList.remove("rotate-180");
    }
  });

  // B. Eventos a las divisiones de categorías
  for (let i = 0; i < divisionesCategorias.length; i++) {
    let divCat = divisionesCategorias[i];
    divCat.addEventListener("mouseover", accionMouseOverCategoria);
    divCat.addEventListener("mouseout", accionMouseOutCategoria);
  }

  // C. Eventos a los iconos de los servicios
  for (let i = 0; i < iconosServicios.length; i++) {
    let icono = iconosServicios[i];
    icono.addEventListener("mouseover", accionMouseOverIcono);
    icono.addEventListener("mouseout", accionMouseOutIcono);
  }

  // D. Eventos a la división del buscador
  if (divisionBuscador) {
    divisionBuscador.addEventListener("mouseover", accionMouseOverBuscador);
    divisionBuscador.addEventListener("mouseout", accionMouseOutBuscador);
  }

  // E. Eventos a los botones de servicio (mouseover, mouseout, mousedown, mouseup)
  for (let i = 0; i < botonesServicios.length; i++) {
    let boton = botonesServicios[i];
    boton.addEventListener("mouseover", accionMouseOverBoton);
    boton.addEventListener("mouseout", accionMouseOutBoton);
    boton.addEventListener("mousedown", accionMouseDownBoton);
    boton.addEventListener("mouseup", accionMouseUpBoton);
  }

  // =========================================================================
  // 5. FUNCIONES EXPLÍCITAS PARA BÚSQUEDA Y FILTRADO
  // =========================================================================

  function accionBuscarProducto() {
    if (divisionBuscadorInline && divisionBuscadorInline.classList.contains("hidden")) {
      divisionBuscadorInline.classList.remove("hidden");
      if (campoBusquedaInline) {
        campoBusquedaInline.focus();
      }
    } else {
      filtrarArticulos();
    }
  }

  function accionLimpiarBusqueda() {
    if (campoBusqueda) {
      campoBusqueda.value = "";
    }
    if (campoBusquedaInline) {
      campoBusquedaInline.value = "";
    }
    if (divisionBuscadorInline) {
      divisionBuscadorInline.classList.add("hidden");
    }
    // Restablecer checkboxes de Categoría 1
    if (checkTodosTipo) checkTodosTipo.checked = true;
    if (checkIndividual) checkIndividual.checked = false;
    if (checkPareja) checkPareja.checked = false;
    if (checkInfantil) checkInfantil.checked = false;
    if (checkGrupal) checkGrupal.checked = false;

    // Restablecer checkboxes de Categoría 2
    if (checkTodosModalidad) checkTodosModalidad.checked = true;
    if (checkOnline) checkOnline.checked = false;
    if (checkPresencial) checkPresencial.checked = false;
    if (checkHibrida) checkHibrida.checked = false;

    // Restablecer checkboxes de Categoría 3
    if (checkTodosEnfoque) checkTodosEnfoque.checked = true;
    if (checkTcc) checkTcc.checked = false;
    if (checkHumanista) checkHumanista.checked = false;
    if (checkSistemica) checkSistemica.checked = false;

    // Restablecer labels de los dropdowns
    let labelEnfoque = document.getElementById("label_display_enfoque");
    let labelTipo = document.getElementById("label_display_tipo");
    let labelModalidad = document.getElementById("label_display_modalidad");
    if (labelEnfoque) labelEnfoque.textContent = "Todos los motivos";
    if (labelTipo) labelTipo.textContent = "Todos los tipos";
    if (labelModalidad) labelModalidad.textContent = "En Línea / Presencial";

    filtrarArticulos();
  }

  function accionTodosTipo() {
    if (checkTodosTipo && checkTodosTipo.checked) {
      if (checkIndividual) checkIndividual.checked = false;
      if (checkPareja) checkPareja.checked = false;
      if (checkInfantil) checkInfantil.checked = false;
      if (checkGrupal) checkGrupal.checked = false;
    }
    filtrarArticulos();
  }

  function accionSubcatTipo() {
    if (checkIndividual.checked || checkPareja.checked || checkInfantil.checked || checkGrupal.checked) {
      if (checkTodosTipo) checkTodosTipo.checked = false;
    }
    filtrarArticulos();
  }

  function accionTodosModalidad() {
    if (checkTodosModalidad && checkTodosModalidad.checked) {
      if (checkOnline) checkOnline.checked = false;
      if (checkPresencial) checkPresencial.checked = false;
      if (checkHibrida) checkHibrida.checked = false;
    }
    filtrarArticulos();
  }

  function accionSubcatModalidad() {
    if (checkOnline.checked || checkPresencial.checked || checkHibrida.checked) {
      if (checkTodosModalidad) checkTodosModalidad.checked = false;
    }
    filtrarArticulos();
  }

  function accionTodosEnfoque() {
    if (checkTodosEnfoque && checkTodosEnfoque.checked) {
      if (checkTcc) checkTcc.checked = false;
      if (checkHumanista) checkHumanista.checked = false;
      if (checkSistemica) checkSistemica.checked = false;
    }
    filtrarArticulos();
  }

  function accionSubcatEnfoque() {
    if (checkTcc.checked || checkHumanista.checked || checkSistemica.checked) {
      if (checkTodosEnfoque) checkTodosEnfoque.checked = false;
    }
    filtrarArticulos();
  }

  // =========================================================================
  // 6. FUNCIÓN EXPLÍCITA PRINCIPAL DE FILTRADO Y BÚSQUEDA
  // =========================================================================
  function filtrarArticulos() {
    let productos = document.getElementsByClassName("producto-servicio");

    let textoBusqueda = "";
    if (campoBusquedaInline && campoBusquedaInline.value.trim() !== "") {
      textoBusqueda = campoBusquedaInline.value.toLowerCase().trim();
    } else if (campoBusqueda) {
      textoBusqueda = campoBusqueda.value.toLowerCase().trim();
    }

    let hayFiltroTipo = false;
    if (checkIndividual && (checkIndividual.checked || checkPareja.checked || checkInfantil.checked || checkGrupal.checked)) {
      hayFiltroTipo = true;
    }
    if (checkTodosTipo && checkTodosTipo.checked) {
      hayFiltroTipo = false;
    }

    let hayFiltroModalidad = false;
    if (checkOnline && (checkOnline.checked || checkPresencial.checked || checkHibrida.checked)) {
      hayFiltroModalidad = true;
    }
    if (checkTodosModalidad && checkTodosModalidad.checked) {
      hayFiltroModalidad = false;
    }

    let hayFiltroEnfoque = false;
    if (checkTcc && (checkTcc.checked || checkHumanista.checked || checkSistemica.checked)) {
      hayFiltroEnfoque = true;
    }
    if (checkTodosEnfoque && checkTodosEnfoque.checked) {
      hayFiltroEnfoque = false;
    }

    let contadorVisibles = 0;

    for (let i = 0; i < productos.length; i++) {
      let division = productos[i];

      division.classList.add("oculto");

      let dataTipo = division.getAttribute("data-tipo") || "";
      let dataModalidad = division.getAttribute("data-modalidad") || "";
      let dataEnfoque = division.getAttribute("data-enfoque") || "";
      let dataNombre = division.getAttribute("data-nombre") || "";
      let clasesDivision = division.className.toLowerCase();

      let cumpleNombre = true;
      if (textoBusqueda !== "") {
        if (clasesDivision.indexOf(textoBusqueda) !== -1 || dataNombre.indexOf(textoBusqueda) !== -1) {
          cumpleNombre = true;
        } else {
          cumpleNombre = false;
        }
      }

      let cumpleTipo = false;
      if (!hayFiltroTipo) {
        cumpleTipo = true;
      } else {
        if (checkIndividual.checked && (division.classList.contains("subcat_individual") || dataTipo.indexOf("individual") !== -1)) {
          cumpleTipo = true;
        }
        if (checkPareja.checked && (division.classList.contains("subcat_pareja") || dataTipo.indexOf("pareja") !== -1)) {
          cumpleTipo = true;
        }
        if (checkInfantil.checked && (division.classList.contains("subcat_infantil") || dataTipo.indexOf("infantil") !== -1)) {
          cumpleTipo = true;
        }
        if (checkGrupal.checked && (division.classList.contains("subcat_grupal") || dataTipo.indexOf("grupal") !== -1)) {
          cumpleTipo = true;
        }
      }

      let cumpleModalidad = false;
      if (!hayFiltroModalidad) {
        cumpleModalidad = true;
      } else {
        if (checkOnline.checked && (division.classList.contains("subcat_online") || dataModalidad.indexOf("online") !== -1)) {
          cumpleModalidad = true;
        }
        if (checkPresencial.checked && (division.classList.contains("subcat_presencial") || dataModalidad.indexOf("presencial") !== -1)) {
          cumpleModalidad = true;
        }
        if (checkHibrida.checked && (division.classList.contains("subcat_hibrida") || dataModalidad.indexOf("hibrida") !== -1)) {
          cumpleModalidad = true;
        }
      }

      let cumpleEnfoque = false;
      if (!hayFiltroEnfoque) {
        cumpleEnfoque = true;
      } else {
        if (checkTcc.checked && (division.classList.contains("subcat_tcc") || dataEnfoque.indexOf("tcc") !== -1)) {
          cumpleEnfoque = true;
        }
        if (checkHumanista.checked && (division.classList.contains("subcat_humanista") || dataEnfoque.indexOf("humanista") !== -1)) {
          cumpleEnfoque = true;
        }
        if (checkSistemica.checked && (division.classList.contains("subcat_sistemica") || dataEnfoque.indexOf("sistemica") !== -1)) {
          cumpleEnfoque = true;
        }
      }

      if (cumpleTipo && cumpleModalidad && cumpleEnfoque && cumpleNombre) {
        division.classList.remove("oculto");
        contadorVisibles++;
      }
    }

    if (mensajeSinResultados) {
      if (contadorVisibles === 0) {
        mensajeSinResultados.classList.remove("oculto");
      } else {
        mensajeSinResultados.classList.add("oculto");
      }
    }

    let contadorServicios = document.getElementById("contador_servicios");
    if (contadorServicios) {
      contadorServicios.textContent = contadorVisibles;
    }
  }

  // =========================================================================
  // 7. EVENTOS DE BUSCADOR Y FILTROS
  // =========================================================================

  if (campoBusqueda) {
    campoBusqueda.addEventListener("keyup", function () {
      if (campoBusquedaInline) campoBusquedaInline.value = campoBusqueda.value;
      filtrarArticulos();
    });
    campoBusqueda.addEventListener("input", function () {
      if (campoBusquedaInline) campoBusquedaInline.value = campoBusqueda.value;
      filtrarArticulos();
    });
  }
  if (campoBusquedaInline) {
    campoBusquedaInline.addEventListener("keyup", function () {
      if (campoBusqueda) campoBusqueda.value = campoBusquedaInline.value;
      filtrarArticulos();
    });
    campoBusquedaInline.addEventListener("input", function () {
      if (campoBusqueda) campoBusqueda.value = campoBusquedaInline.value;
      filtrarArticulos();
    });
  }
  if (botonCerrarBusqueda) {
    botonCerrarBusqueda.addEventListener("click", function () {
      if (campoBusquedaInline) campoBusquedaInline.value = "";
      if (campoBusqueda) campoBusqueda.value = "";
      if (divisionBuscadorInline) divisionBuscadorInline.classList.add("hidden");
      filtrarArticulos();
    });
  }
  if (botonBuscar) {
    botonBuscar.addEventListener("click", accionBuscarProducto);
  }
  if (botonLimpiar) {
    botonLimpiar.addEventListener("click", accionLimpiarBusqueda);
  }

  if (checkTodosTipo) checkTodosTipo.addEventListener("change", accionTodosTipo);
  if (checkIndividual) checkIndividual.addEventListener("change", accionSubcatTipo);
  if (checkPareja) checkPareja.addEventListener("change", accionSubcatTipo);
  if (checkInfantil) checkInfantil.addEventListener("change", accionSubcatTipo);
  if (checkGrupal) checkGrupal.addEventListener("change", accionSubcatTipo);

  if (checkTodosModalidad) checkTodosModalidad.addEventListener("change", accionTodosModalidad);
  if (checkOnline) checkOnline.addEventListener("change", accionSubcatModalidad);
  if (checkPresencial) checkPresencial.addEventListener("change", accionSubcatModalidad);
  if (checkHibrida) checkHibrida.addEventListener("change", accionSubcatModalidad);

  if (checkTodosEnfoque) checkTodosEnfoque.addEventListener("change", accionTodosEnfoque);
  if (checkTcc) checkTcc.addEventListener("change", accionSubcatEnfoque);
  if (checkHumanista) checkHumanista.addEventListener("change", accionSubcatEnfoque);
  if (checkSistemica) checkSistemica.addEventListener("change", accionSubcatEnfoque);

});
