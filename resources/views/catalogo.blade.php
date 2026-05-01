@extends('layouts.main')

@section('titulo', 'Catálogo')

@section('contenido')
<div class="container mt-5 mb-5 pb-4">
    <div class="text-center mb-5">
        <h1 class="page-title">Catálogo de Productos</h1>
        <p class="lead text-muted">Nuestra selección de materiales de primera calidad para tu obra.</p>
    </div>
    
    <div class="row justify-content-center">
        
        <div class="col-md-4 mb-4">
            <div class="card product-card shadow-sm h-100">
                <img src="/img/cemento.png" class="product-img" alt="Cemento Loma Negra">
                <div class="card-body text-center d-flex flex-column">
                    <h4 class="card-title fw-bold">Cemento Loma Negra</h4>
                    <p class="card-text text-muted flex-grow-1">Bolsa de 50kg. Calidad superior, ideal para hormigón, contrapisos y mampostería en general.</p>
                    <div class="mt-3">
                        <span class="price-tag">$8.500</span>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-4 text-center">
                    <a href="/contactos" class="btn btn-outline-dark w-100" style="border-color: var(--costarena-dark);">Consultar Stock</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card product-card shadow-sm h-100">
                <img src="/img/ladrillos.jpg" class="product-img" alt="Ladrillo Hueco 18x18x33">
                <div class="card-body text-center d-flex flex-column">
                    <h4 class="card-title fw-bold">Ladrillo Hueco 18x18x33</h4>
                    <p class="card-text text-muted flex-grow-1">Pallet de 144 unidades. Cerámica de primera calidad, excelente aislación térmica para cerramientos.</p>
                    <div class="mt-3">
                        <span class="price-tag">$1450 <span class="fs-6 text-muted fw-normal">c/u</span></span>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-4 text-center">
                    <a href="/contactos" class="btn btn-outline-dark w-100" style="border-color: var(--costarena-dark);">Consultar Stock</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card product-card shadow-sm h-100">
                <img src="/img/hierro.jpg" class="product-img" alt="Hierro Aletado 8mm">
                <div class="card-body text-center d-flex flex-column">
                    <h4 class="card-title fw-bold">Hierro Aletado 8mm</h4>
                    <p class="card-text text-muted flex-grow-1">Barra de 12 metros de longitud. Acero de alta resistencia, certificado bajo normas IRAM para vigas y columnas.</p>
                    <div class="mt-3">
                        <span class="price-tag">$6.200</span>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-4 text-center">
                    <a href="/contactos" class="btn btn-outline-dark w-100" style="border-color: var(--costarena-dark);">Consultar Stock</a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection