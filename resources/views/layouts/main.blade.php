<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') - Costarena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/estilos.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="/img/logo.png" alt="Logo Costarena" height="90">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Principal</a></li>
                    <li class="nav-item"><a class="nav-link" href="/quienes-somos">Quiénes Somos</a></li>
                    <li class="nav-item"><a class="nav-link" href="/comercializacion">Comercialización</a></li>
                    <li class="nav-item"><a class="nav-link" href="/catalogo">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contactos">Contactos</a></li>
                    <li class="nav-item"><a class="nav-link" href="/terminos">Términos y Condiciones</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('contenido')
    </main>

<footer class="bg-dark text-white pt-5 pb-4 mt-auto">
        <div class="container text-center text-md-start">
            <div class="row">
                <div class="col-md-4 mt-3">
                    <h5 class="text-uppercase mb-4 fw-bold" style="color: var(--costarena-primary);">Costarena</h5>
                    <p>Líderes en materiales de construcción en Corrientes.<br>Calidad y confianza para tu obra.</p>
                </div>
                
                <div class="col-md-4 mt-3">
                    <h5 class="text-uppercase mb-4 fw-bold" style="color: var(--costarena-primary);">Menú</h5>
                    <p class="mb-2"><a href="/" class="text-white text-decoration-none">Principal</a></p>
                    <p class="mb-2"><a href="/quienes-somos" class="text-white text-decoration-none">Quiénes Somos</a></p>
                    <p class="mb-2"><a href="/comercializacion" class="text-white text-decoration-none">Comercialización</a></p>
                    <p class="mb-2"><a href="/catalogo" class="text-white text-decoration-none">Catálogo</a></p>
                    <p class="mb-2"><a href="/contactos" class="text-white text-decoration-none">Contactos</a></p>
                    <p class="mb-2"><a href="/terminos" class="text-white text-decoration-none">Términos y Condiciones</a></p>
                </div>
                
                <div class="col-md-4 mt-3">
                    <h5 class="text-uppercase mb-4 fw-bold" style="color: var(--costarena-primary);">Contacto</h5>
                    <p>Av. Independencia 4500, Corrientes</p>
                    <p>ventas@costarena.com.ar</p>
                    <p>+54 379 412-3456</p>
                </div>
            </div>
            <hr class="mb-4">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p>Copyright ©2026 Todos los derechos reservados por: <strong>Costarena S.R.L.</strong></p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>