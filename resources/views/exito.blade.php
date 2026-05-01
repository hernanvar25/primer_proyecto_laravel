<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensaje Enviado - Costarena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --costarena-primary: #f39c12; 
            --costarena-dark: #2c3e50;
        }
        body { background-color: #f4f4f4; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { border-bottom: 3px solid var(--costarena-primary); }
        .success-card { border: none; border-radius: 12px; border-top: 5px solid #28a745; }
        .success-icon { color: #28a745; width: 80px; height: 80px; margin-bottom: 20px; }
        footer a:hover { color: var(--costarena-primary) !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="/img/logo.png" alt="Logo Costarena" height="70">
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Principal</a></li>
                    <li class="nav-item"><a class="nav-link" href="/quienes-somos">Quiénes Somos</a></li>
                    <li class="nav-item"><a class="nav-link" href="/comercializacion">Comercialización</a></li>
                    <li class="nav-item"><a class="nav-link" href="/catalogo">Catálogo</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/contactos">Contactos</a></li>
                    <li class="nav-item"><a class="nav-link" href="/terminos">Términos y Condiciones</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5 pb-4">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="card success-card shadow-sm p-5">
                    
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-check-circle-fill success-icon mx-auto" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                    </svg>

                    <h1 class="fw-bold mb-4" style="color: var(--costarena-dark);">¡Consulta Enviada con Éxito!</h1>
                    
                    <p class="lead text-muted">
                        Hola <strong style="color: var(--costarena-dark);">{{ $nombre }}</strong>, qué bueno recibir tu mensaje. Un miembro del equipo de ventas se pondrá en contacto con vos al correo: <strong style="color: var(--costarena-primary);">{{ $email }}</strong>. ¡Muchas gracias por elegir a Costarena!
                    </p>

                    <div class="mt-5">
                        <a href="/" class="btn btn-outline-dark btn-lg me-2">Volver al Inicio</a>
                        <a href="/catalogo" class="btn btn-dark btn-lg" style="background-color: var(--costarena-dark);">Ver Catálogo</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white pt-5 pb-4 mt-auto">
        <div class="container text-center">
            <p>Copyright ©2026 Todos los derechos reservados por: <strong style="color: var(--costarena-primary);">Costarena S.R.L.</strong></p>
        </div>
    </footer>

</body>
</html>