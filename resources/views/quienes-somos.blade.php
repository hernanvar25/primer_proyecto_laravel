@extends('layouts.main')

@section('titulo', 'Quiénes Somos')

@section('contenido')
<div class="container mt-5 mb-5">
    <div class="bg-white p-5 shadow-sm rounded">
        
        <div class="row align-items-center mb-5">
            <div class="col-lg-7 pr-lg-5">
                <h1 class="page-title">Nuestra Historia</h1>
                <p class="lead">Costarena nació con el objetivo de proveer soluciones integrales para la construcción. Desde nuestros inicios, nos hemos comprometido a ofrecer materiales de primera calidad, acompañando el crecimiento y desarrollo estructural de la región.</p>
                
                <h3 class="mt-5 text-dark fw-bold">Nuestra Misión</h3>
                <p class="terms-text">Abastecer a profesionales de la construcción, empresas y familias con los mejores insumos del mercado, garantizando asesoramiento técnico especializado y una logística eficiente.</p>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <img src="/img/historia.jpg" alt="Historia de Costarena" class="img-fluid rounded shadow">
            </div>
        </div>

        <h2 class="mt-5 border-bottom pb-3 mb-4 text-center fw-bold" style="color: var(--costarena-dark);">Nuestro Equipo</h2>
        <div class="row text-center justify-content-center">
            
            <div class="col-md-5 mb-4">
                <div class="card shadow-sm h-100">
                    <img src="/img/carlosss.jpg" class="card-img-top team-img" alt="Carlos - Logística">
                    <div class="card-body">
                        <h4 class="fw-bold mb-1">Carlos</h4>
                        <h6 style="color: var(--costarena-primary);">Logística y Ventas</h6>
                        <p class="text-muted mt-3">Encargado de coordinar las entregas diarias y asegurar la mejor atención comercial para nuestros clientes.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-5 mb-4">
                <div class="card shadow-sm h-100">
                    <img src="/img/tecnico.jpg" class="card-img-top team-img" alt="Equipo Técnico">
                    <div class="card-body">
                        <h4 class="fw-bold mb-1">Departamento Técnico</h4>
                        <h6 style="color: var(--costarena-primary);">Infraestructura y Sistemas</h6>
                        <p class="text-muted mt-3">Especialistas responsables de mantener operativos nuestros servidores y sistemas de gestión de stock.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection