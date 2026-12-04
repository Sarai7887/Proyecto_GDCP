/**
 * FILTRADO DE ARTÍCULOS / PRODUCTOS Y SERVICIOS CON JAVASCRIPT
 * Implementación con funciones explícitas, getElementById, addEventListener,
 * getElementsByClassName, classList (add / remove) y atributo data-.
 */

document.addEventListener("DOMContentLoaded", function () {

  // =========================================================================
  // 1. ENLACE A COMPONENTES MEDIANTE ById
  // =========================================================================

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
  // 2. FUNCIONES EXPLÍCITAS PARA CADA ACCIÓN
  // =========================================================================

  // Acción para el check 'Ver Todos' de Categoría 1
  function accionTodosTipo() {
    if (checkTodosTipo.checked) {
      checkIndividual.checked = false;
      checkPareja.checked = false;
      checkInfantil.checked = false;
      checkGrupal.checked = false;
    }
    filtrarArticulos();
  }

  // Acción para los checks de subcategoría de Categoría 1
  function accionSubcatTipo() {
    if (checkIndividual.checked || checkPareja.checked || checkInfantil.checked || checkGrupal.checked) {
      checkTodosTipo.checked = false;
    }
    filtrarArticulos();
  }

  // Acción para el check 'Ver Todos' de Categoría 2
  function accionTodosModalidad() {
    if (checkTodosModalidad.checked) {
      checkOnline.checked = false;
      checkPresencial.checked = false;
      checkHibrida.checked = false;
    }
    filtrarArticulos();
  }

  // Acción para los checks de subcategoría de Categoría 2
  function accionSubcatModalidad() {
    if (checkOnline.checked || checkPresencial.checked || checkHibrida.checked) {
      checkTodosModalidad.checked = false;
    }
    filtrarArticulos();
  }

  // Acción para el check 'Ver Todos' de Categoría 3
  function accionTodosEnfoque() {
    if (checkTodosEnfoque.checked) {
      checkTcc.checked = false;
      checkHumanista.checked = false;
      checkSistemica.checked = false;
    }
    filtrarArticulos();
  }

  // Acción para los checks de subcategoría de Categoría 3
  function accionSubcatEnfoque() {
    if (checkTcc.checked || checkHumanista.checked || checkSistemica.checked) {
      checkTodosEnfoque.checked = false;
    }
    filtrarArticulos();
  }

  // =========================================================================
  // 3. FUNCIÓN EXPLÍCITA PRINCIPAL DE FILTRADO
  // =========================================================================
  function filtrarArticulos() {
    // Enlace a divisiones mediante ClassName
    let productos = document.getElementsByClassName("producto-servicio");

    // Verificar si hay subcategorías seleccionadas en Categoría 1
    let hayFiltroTipo = checkIndividual.checked || checkPareja.checked || checkInfantil.checked || checkGrupal.checked;
    if (checkTodosTipo.checked) {
      hayFiltroTipo = false;
    }

    // Verificar si hay subcategorías seleccionadas en Categoría 2
    let hayFiltroModalidad = checkOnline.checked || checkPresencial.checked || checkHibrida.checked;
    if (checkTodosModalidad.checked) {
      hayFiltroModalidad = false;
    }

    // Verificar si hay subcategorías seleccionadas en Categoría 3
    let hayFiltroEnfoque = checkTcc.checked || checkHumanista.checked || checkSistemica.checked;
    if (checkTodosEnfoque.checked) {
      hayFiltroEnfoque = false;
    }

    let contadorVisibles = 0;

    // Recorrer todos los productos obtenidos mediante ClassName
    for (let i = 0; i < productos.length; i++) {
      let division = productos[i];

      // Ocultar primero todos los productos mediante classList.add
      division.classList.add("oculto");

      // Hacer uso del atributo data- y nombres de clases
      let dataTipo = division.getAttribute("data-tipo") || "";
      let dataModalidad = division.getAttribute("data-modalidad") || "";
      let dataEnfoque = division.getAttribute("data-enfoque") || "";

      // ---------------------------------------------------------------------
      // REGLA 1: INCLUSIÓN (OR) DENTRO DE LA MISMA CATEGORÍA (Tipo de Atención)
      // ---------------------------------------------------------------------
      let cumpleTipo = false;
      if (!hayFiltroTipo) {
        cumpleTipo = true; // Si no hay checks o está 'Ver Todos', cumple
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

      // ---------------------------------------------------------------------
      // REGLA 2: INCLUSIÓN (OR) DENTRO DE LA MISMA CATEGORÍA (Modalidad)
      // ---------------------------------------------------------------------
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

      // ---------------------------------------------------------------------
      // REGLA 3: INCLUSIÓN (OR) DENTRO DE LA MISMA CATEGORÍA (Enfoque)
      // ---------------------------------------------------------------------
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

      // ---------------------------------------------------------------------
      // REGLA 4: EXCLUSIÓN (AND) ENTRE CATEGORÍAS DIFERENTES
      // El producto debe cumplir con los filtros seleccionados de cada categoría
      // ---------------------------------------------------------------------
      if (cumpleTipo && cumpleModalidad && cumpleEnfoque) {
        // Mostrar el producto mediante el uso de classList.remove
        division.classList.remove("oculto");
        contadorVisibles++;
      }
    }

    // Si no hay productos visibles, mostrar aviso
    if (mensajeSinResultados) {
      if (contadorVisibles === 0) {
        mensajeSinResultados.classList.remove("oculto");
      } else {
        mensajeSinResultados.classList.add("oculto");
      }
    }
  }

  // =========================================================================
  // 4. AGREGAR EVENTOS MEDIANTE addEventListener
  // =========================================================================

  // Eventos Categoría 1
  if (checkTodosTipo) checkTodosTipo.addEventListener("change", accionTodosTipo);
  if (checkIndividual) checkIndividual.addEventListener("change", accionSubcatTipo);
  if (checkPareja) checkPareja.addEventListener("change", accionSubcatTipo);
  if (checkInfantil) checkInfantil.addEventListener("change", accionSubcatTipo);
  if (checkGrupal) checkGrupal.addEventListener("change", accionSubcatTipo);

  // Eventos Categoría 2
  if (checkTodosModalidad) checkTodosModalidad.addEventListener("change", accionTodosModalidad);
  if (checkOnline) checkOnline.addEventListener("change", accionSubcatModalidad);
  if (checkPresencial) checkPresencial.addEventListener("change", accionSubcatModalidad);
  if (checkHibrida) checkHibrida.addEventListener("change", accionSubcatModalidad);

  // Eventos Categoría 3
  if (checkTodosEnfoque) checkTodosEnfoque.addEventListener("change", accionTodosEnfoque);
  if (checkTcc) checkTcc.addEventListener("change", accionSubcatEnfoque);
  if (checkHumanista) checkHumanista.addEventListener("change", accionSubcatEnfoque);
  if (checkSistemica) checkSistemica.addEventListener("change", accionSubcatEnfoque);

});
