@extends('layouts.main')

@section('titulo', 'Términos y Condiciones')

@section('contenido')
<div class="container mt-5 mb-5 pb-4 flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card terms-card shadow-sm p-4 p-md-5">
                
                <div class="text-center mb-4">
                    <h1 class="page-title">Términos y Condiciones de Uso</h1>
                    <p class="text-muted">Última actualización: Abril de 2026</p>
                </div>
                
                <div class="terms-content">
                    <h4 class="section-heading">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle section-icon" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/><path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/></svg>
                        1. Aceptación de los Términos
                    </h4>
                    <p class="terms-text">Al acceder al sitio web de Costarena, el usuario acepta cumplir con los términos y condiciones aquí descritos, así como con todas las leyes y regulaciones aplicables en la provincia de Corrientes y la República Argentina. Si no está de acuerdo con alguno de estos términos, le rogamos que no utilice nuestros servicios web.</p>

                    <h4 class="section-heading">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-shield-lock section-icon" viewBox="0 0 16 16"><path d="M5.338 1.59a59.768 59.768 0 0 0-2.834.856 1.527 1.527 0 0 0-1.011 1.444V6.23c0 3.86 2.059 7.42 5.066 9.176G8 15.405c2.955-1.722 5.066-5.228 5.066-9.176V3.89c0-.687-.45-1.28-1.011-1.444a59.767 59.767 0 0 0-2.834-.856C8.216 1.34 8.01 1.3 8 1.3c-.01 0-.216.04-.422.091zM8 0c-.236 0-.52.05-.831.14a61.1 61.1 0 0 1-2.946.88 2.52 2.52 0 0 0-1.66 2.375v2.838c0 4.29 2.36 8.35 6.007 10.327L8 16l.43-.24c3.647-1.977 6.007-6.038 6.007-10.327V3.895c0-1.127-.75-2.115-1.83-2.43a61.1 61.1 0 0 1-2.946-.88C8.52 .05 8.236 0 8 0z"/><path d="M8 7.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/><path d="M6.5 7h3v3.5a1.5 1.5 0 0 1-3 0V7z"/></svg>
                        2. Propiedad de los Contenidos
                    </h4>
                    <p class="terms-text">Todo el material visual, descripciones de productos, código fuente y logotipos son propiedad intelectual exclusiva de Costarena S.R.L. Queda terminantemente prohibida su reproducción, distribución o modificación sin autorización previa y por escrito de la gerencia.</p>

                    <h4 class="section-heading">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle section-icon" viewBox="0 0 16 16"><path d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.146.146 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.163.163 0 0 1-.054.06.116.116 0 0 1-.066.017H1.146a.115.115 0 0 1-.066-.017.163.163 0 0 1-.054-.06.176.176 0 0 1 .002-.183L7.884 2.073a.147.147 0 0 1 .054-.057zm1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566z"/><path d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995z"/></svg>
                        3. Limitación de Responsabilidad
                    </h4>
                    <p class="terms-text">Costarena se reserva el derecho de actualizar precios, disponibilidad y stock de materiales sin previo aviso. Las imágenes exhibidas en el catálogo son de carácter ilustrativo y las especificaciones técnicas pueden variar ligeramente del producto real entregado en obra, dependiendo de las partidas del fabricante.</p>

                    <h4 class="section-heading">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-award section-icon" viewBox="0 0 16 16"><path d="M9.669.864 8 0 6.331.864l-1.858.282-.842 1.68-1.337 1.32L2.6 6l-.306 1.854 1.337 1.32.842 1.68 1.858.282L8 12l1.669-.864 1.858-.282.842-1.68 1.337-1.32L13.4 6l.306-1.854-1.337-1.32-.842-1.68L9.669.864zm1.196 1.193.684 1.365 1.086 1.072L12.387 6l.248 1.506-1.086 1.072-.684 1.365-1.51.229L8 10.874l-1.355-.702-1.51-.229-.684-1.365-1.086-1.072L3.614 6l-.25-1.506 1.087-1.072.684-1.365 1.51-.229L8 1.126l1.356.702 1.509.229z"/><path d="M4 11.794V16l4-1 4 1v-4.206l-2.018.306L8 13.126 6.018 12.1 4 11.794z"/></svg>
                        4. Soporte y Garantía
                    </h4>
                    <p class="terms-text">Para reclamos sobre la calidad de los materiales, roturas o fallas de fábrica, el cliente debe presentar la factura de compra original en nuestra sucursal dentro del plazo de garantía establecido por la ley. No se aceptarán devoluciones de áridos sueltos ni de bolsas de cemento o cal que hayan sido expuestas a la intemperie por parte del cliente.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection