/**
 * FILTRADO Y BÚSQUEDA DE PRODUCTOS / SERVICIOS CON JAVASCRIPT
 * 
 * Implementación básica y explícita:
 * 1. Funciones explícitas para cada acción.
 * 2. Enlace a componentes mediante ById.
 * 3. Agregar eventos mediante addEventListener.
 * 4. Enlace a divisiones mediante ClassName.
 * 5. Ocultar y mostrar mediante el uso de display / clase CSS (.oculto).
 * 6. Búsqueda por nombre de producto y coincidencia con nombres de clases.
 * 7. Atributos data- para almacenar propiedades.
 * 8. Sin uso de base de datos.
 */

document.addEventListener("DOMContentLoaded", function () {

  // =========================================================================
  // 1. ENLACE A COMPONENTES MEDIANTE ById
  // =========================================================================

  // Componentes del Buscador por Nombre -2
  let campoBusqueda = document.getElementById("campo_busqueda");
  let botonBuscar = document.getElementById("boton_buscar");
  let botonLimpiar = document.getElementById("boton_limpiar");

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

  // Función explícita para la acción del buscador por nombre *
  function accionBuscarProducto() {
    filtrarArticulos();
  }

  // Función explícita para limpiar el buscador y restablecer los filtros *
  function accionLimpiarBusqueda() {
    if (campoBusqueda) {
      campoBusqueda.value = "";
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

    filtrarArticulos();
  }

  // Acción para el check 'Ver Todos' de Categoría 1
  function accionTodosTipo() {
    if (checkTodosTipo && checkTodosTipo.checked) {
      if (checkIndividual) checkIndividual.checked = false;
      if (checkPareja) checkPareja.checked = false;
      if (checkInfantil) checkInfantil.checked = false;
      if (checkGrupal) checkGrupal.checked = false;
    }
    filtrarArticulos();
  }

  // Acción para los checks de subcategoría de Categoría 1
  function accionSubcatTipo() {
    if (checkIndividual.checked || checkPareja.checked || checkInfantil.checked || checkGrupal.checked) {
      if (checkTodosTipo) checkTodosTipo.checked = false;
    }
    filtrarArticulos();
  }

  // Acción para el check 'Ver Todos' de Categoría 2
  function accionTodosModalidad() {
    if (checkTodosModalidad && checkTodosModalidad.checked) {
      if (checkOnline) checkOnline.checked = false;
      if (checkPresencial) checkPresencial.checked = false;
      if (checkHibrida) checkHibrida.checked = false;
    }
    filtrarArticulos();
  }

  // Acción para los checks de subcategoría de Categoría 2
  function accionSubcatModalidad() {
    if (checkOnline.checked || checkPresencial.checked || checkHibrida.checked) {
      if (checkTodosModalidad) checkTodosModalidad.checked = false;
    }
    filtrarArticulos();
  }

  // Acción para el check 'Ver Todos' de Categoría 3
  function accionTodosEnfoque() {
    if (checkTodosEnfoque && checkTodosEnfoque.checked) {
      if (checkTcc) checkTcc.checked = false;
      if (checkHumanista) checkHumanista.checked = false;
      if (checkSistemica) checkSistemica.checked = false;
    }
    filtrarArticulos();
  }

  // Acción para los checks de subcategoría de Categoría 3
  function accionSubcatEnfoque() {
    if (checkTcc.checked || checkHumanista.checked || checkSistemica.checked) {
      if (checkTodosEnfoque) checkTodosEnfoque.checked = false;
    }
    filtrarArticulos();
  }

  // =========================================================================
  // 3. FUNCIÓN EXPLÍCITA PRINCIPAL DE FILTRADO Y BÚSQUEDA
  // =========================================================================
  function filtrarArticulos() {
    // Enlace a divisiones mediante ClassName -4
    let productos = document.getElementsByClassName("producto-servicio");

    // Texto de búsqueda ingresado por el usuario
    let textoBusqueda = "";
    if (campoBusqueda) {
      textoBusqueda = campoBusqueda.value.toLowerCase().trim();
    }

    // Verificar si hay subcategorías seleccionadas en Categoría 1
    let hayFiltroTipo = false;
    if (checkIndividual && (checkIndividual.checked || checkPareja.checked || checkInfantil.checked || checkGrupal.checked)) {
      hayFiltroTipo = true;
    }
    if (checkTodosTipo && checkTodosTipo.checked) {
      hayFiltroTipo = false;
    }

    // Verificar si hay subcategorías seleccionadas en Categoría 2
    let hayFiltroModalidad = false;
    if (checkOnline && (checkOnline.checked || checkPresencial.checked || checkHibrida.checked)) {
      hayFiltroModalidad = true;
    }
    if (checkTodosModalidad && checkTodosModalidad.checked) {
      hayFiltroModalidad = false;
    }

    // Verificar si hay subcategorías seleccionadas en Categoría 3
    let hayFiltroEnfoque = false;
    if (checkTcc && (checkTcc.checked || checkHumanista.checked || checkSistemica.checked)) {
      hayFiltroEnfoque = true;
    }
    if (checkTodosEnfoque && checkTodosEnfoque.checked) {
      hayFiltroEnfoque = false;
    }

    let contadorVisibles = 0;

    // Recorrer todos los productos obtenidos mediante ClassName
    for (let i = 0; i < productos.length; i++) {
      let division = productos[i];

      // Ocultar primero todos los productos mediante classList.add -5
      division.classList.add("oculto");

      // Hacer uso del atributo data- y nombres de clases agregados a la división
      let dataTipo = division.getAttribute("data-tipo") || "";
      let dataModalidad = division.getAttribute("data-modalidad") || "";
      let dataEnfoque = division.getAttribute("data-enfoque") || "";
      let dataNombre = division.getAttribute("data-nombre") || "";
      let clasesDivision = division.className.toLowerCase();

      // ---------------------------------------------------------------------
      // REGLA: BÚSQUEDA POR NOMBRE DE PRODUCTO Y CLASE
      // ---------------------------------------------------------------------
      let cumpleNombre = true;
      if (textoBusqueda !== "") {
        // Verifica si el texto buscado coincide con la clase o con el nombre
        if (clasesDivision.indexOf(textoBusqueda) !== -1 || dataNombre.indexOf(textoBusqueda) !== -1) {
          cumpleNombre = true;
        } else {
          cumpleNombre = false;
        }
      }

      // ---------------------------------------------------------------------
      // REGLA 1: INCLUSIÓN (OR) DENTRO DE LA MISMA CATEGORÍA (Tipo de Atención)
      // ---------------------------------------------------------------------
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
      // REGLA 4: EXCLUSIÓN (AND) ENTRE CATEGORÍAS DIFERENTES Y NOMBRE
      // El producto debe cumplir con los filtros seleccionados de cada categoría
      // y coincidir con el nombre buscado si existe texto en el buscador.
      // ---------------------------------------------------------------------
      if (cumpleTipo && cumpleModalidad && cumpleEnfoque && cumpleNombre) {
        // Mostrar el producto mediante el uso de classList.remove -5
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

  // Eventos del Buscador por Nombre - 3
  if (campoBusqueda) {
    campoBusqueda.addEventListener("keyup", accionBuscarProducto);
    campoBusqueda.addEventListener("input", accionBuscarProducto);
  }
  if (botonBuscar) {
    botonBuscar.addEventListener("click", accionBuscarProducto);
  }
  if (botonLimpiar) {
    botonLimpiar.addEventListener("click", accionLimpiarBusqueda);
  }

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
