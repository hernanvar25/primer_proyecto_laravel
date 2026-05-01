@extends('layouts.main')

@section('titulo', 'Inicio')

@section('contenido')
    <div id="carouselCostarena" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselCostarena" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselCostarena" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselCostarena" data-bs-slide-to="2"></button>
        </div>
        
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="/img/carrusel-1.jpg" class="d-block w-100" alt="Construcción">
                <div class="carousel-caption">
                    <h2 class="display-4 fw-bold">Calidad en cada cimiento</h2>
                    <p>Los mejores materiales para obras destinadas a durar.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="/img/carrusel-2.jpg" class="d-block w-100" alt="Materiales">
                <div class="carousel-caption">
                    <h2 class="display-4 fw-bold">Stock Permanente</h2>
                    <p>Hierros y áridos con entrega inmediata en Corrientes.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="/img/carrusel-4.jpg" class="d-block w-100" alt="Logística">
                <div class="carousel-caption">
                    <h2 class="display-4 fw-bold">Logística Propia</h2>
                    <p>Llegamos a tu obra con rapidez y eficiencia.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselCostarena" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselCostarena" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="container mt-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="section-title">Bienvenidos a Costarena</h2>
                <p class="lead">Somos el corralón referente en la región, brindando soluciones integrales para la construcción.</p>
                <p>Nuestra trayectoria en Corrientes garantiza materiales de primera línea y un asesoramiento técnico especializado para cada etapa de tu proyecto.</p>
                <a href="/quienes-somos" class="btn btn-outline-dark btn-lg mt-2">Conocé nuestra historia</a>
            </div>
            <div class="col-md-6 mt-4 mt-md-0 text-center">
                <img src="/img/bienvenida.jpg" class="img-fluid rounded shadow" alt="Edificio">
            </div>
        </div>
    </div>

    <div class="container mt-5 mb-5">
        <h2 class="section-title">Nuestros Rubros</h2>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="mb-3 text-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-bricks" viewBox="0 0 16 16"><path d="M0 .5A.5.5 0 0 1 .5 0h15a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5H14v2h1.5a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5H14v2h1.5a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5H.5a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .5-.5H2v-2H.5a.5.5 0 0 1-.5-.5v-3a.5.5 0 0 1 .5-.5H2v-2H.5a.5.5 0 0 1-.5-.5v-3zM3 4v2h4.5V4H3zm5.5 0v2H13V4H8.5zM3 9v2h4.5V9H3zm5.5 0v2H13V9H8.5zM2 4h-.5v2H2V4zm0 5h-.5v2H2V9zm12.5-2H14v2h.5V7zM14 2h.5v2H14V2zm0 10h.5v2H14v-2zM2 1h5.5v2H2V1zm6.5 0H14v2H8.5V1zM2 12h5.5v2H2v-2zm6.5 0H14v2H8.5v-2zM7 4H3v2h4V4zm5 0H8v2h4V4zM7 9H3v2h4V9zm5 0H8v2h4V9z"/></svg>
                        </div>
                        <h4 class="card-title">Obra Gruesa</h4>
                        <p class="text-muted">Hierros, cemento y ladrillos certificados para bases sólidas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="mb-3 text-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-house-door" viewBox="0 0 16 16"><path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4H2.5z"/></svg>
                        </div>
                        <h4 class="card-title">Terminaciones</h4>
                        <p class="text-muted">Pisos y revestimientos de vanguardia para tu hogar.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="mb-3 text-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-tools" viewBox="0 0 16 16"><path d="M1 0 0 1l2.2 3.081a1 1 0 0 0 .815.419h.07a1 1 0 0 1 .708.293l2.675 2.675-2.617 2.654A3.003 3.003 0 0 0 0 13a3 3 0 1 0 5.878-.851l2.654-2.617.968.968-.305.914a1 1 0 0 0 .242 1.023l3.27 3.27a.997.997 0 0 0 1.414 0l1.586-1.586a.997.997 0 0 0 0-1.414l-3.27-3.27a1 1 0 0 0-1.023-.242L10.5 9.5l-.96-.96 2.68-2.643A3.005 3.005 0 0 0 16 3c0-1.657-1.343-3-3-3-.817 0-1.56.327-2.103.857L8.254 3.475 5.579.8a1 1 0 0 0-.707-.293H4.81a1 1 0 0 0-.815.419L1 0zm1.5 3.5a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1zm10 10a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1z"/></svg>
                        </div>
                        <h4 class="card-title">Herramientas</h4>
                        <p class="text-muted">Equipamiento profesional para facilitar cada tarea.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5 mb-5 pb-4">
        <div class="row align-items-center bg-white p-4 p-md-5 rounded shadow-sm">
            <div class="col-lg-5 mb-4 mb-lg-0 text-center">
                <img src="/img/faq.jpg" class="img-fluid rounded" alt="FAQ Costarena" style="object-fit: cover; max-height: 400px; width: 100%;">
            </div>
            <div class="col-lg-7">
                <h2 class="section-title">Preguntas Frecuentes</h2>
                <div class="accordion mt-4" id="faqCostarena">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                ¿Tienen servicio de acopio de materiales?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqCostarena">
                            <div class="accordion-body">
                                Sí, ofrecemos el servicio de acopio para congelar precios por un máximo de 6 meses.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                ¿Hacen envíos al interior de la provincia?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqCostarena">
                            <div class="accordion-body">
                                Entregamos sin cargo en Capital. Para el interior, despachamos vía transporte de carga.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection