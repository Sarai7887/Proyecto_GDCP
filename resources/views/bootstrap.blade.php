    <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica Laravel + Bootstrap</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <!-- 1. NAVBAR RESPONSIVE -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Proyecto GDCP - Laravel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tarjetas">Tarjetas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#formulario">Formulario</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="container my-5">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold">Integración de Bootstrap en Laravel</h1>
            <p class="lead text-muted">Evidencia de componentes estilizados y diseño responsivo.</p>
        </div>

        <!-- 2. TARJETAS + 3. DISEÑO RESPONSIVE (GRID) -->
        <div class="row g-4 mb-5" id="tarjetas">
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="badge bg-success mb-2">Vite + Laravel</span>
                        <h5 class="card-title">Compilación Rápida</h5>
                        <p class="card-text">Integración directa de hojas de estilo mediante la directiva <code>@@vite</code> en Blade.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="badge bg-info text-dark mb-2">Grid System</span>
                        <h5 class="card-title">Diseño Responsivo</h5>
                        <p class="card-text">Las columnas se apilan en móviles y se distribuyen en 3 bloques en escritorio.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">Componentes</span>
                        <h5 class="card-title">UI Bootstrap 5</h5>
                        <p class="card-text">Uso de tarjetas, barra de navegación colapsable y formularios estilizados.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. FORMULARIO -->
        <div class="row justify-content-center" id="formulario">
            <div class="col-12 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-3">Formulario de Prueba</h4>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Nombre completo</label>
                                <input type="text" class="form-control" placeholder="Escribe tu nombre">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" placeholder="correo@ejemplo.com">
                            </div>
                            <button type="button" class="btn btn-primary w-100">Enviar Registro</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>