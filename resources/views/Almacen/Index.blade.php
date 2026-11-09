@extends('layouts.Almacen.Almacen')

@section('title', 'Portal de Almacén - SIRIS CALI')
@section('cabecera', 'MÓDULO DE GESTIÓN Y CONTROL DE ALMACÉN')

@section('content') 

<!-- BANNER PRINCIPAL SÓLIDO AZUL (SIN DEGRADADO) -->
<div class="card-almacen-solid" style="background-color: #004182; color: #ffffff; border: none; padding: 25px 30px; margin-bottom: 25px;">
    <div class="row" style="align-items: center;">
        <div class="col-xs-12 col-md-9">
            <h2 style="margin-top: 0; margin-bottom: 8px; font-weight: 700; color: #ffffff; font-size: 24px;">
                <i class="fa fa-building-o"></i> Sistema Integrado de Almacén e Insumos
            </h2>
            <p style="margin-bottom: 0; font-size: 14.5px; color: #e0f2fe; line-height: 1.5;">
                Bienvenido al portal centralizado para el trámite de solicitudes de insumos de oficina, control de inventario de circuitos y formalización de actas de entrega para los despachos judiciales.
            </p>
        </div>
        <div class="col-xs-12 col-md-3 text-right hidden-xs hidden-sm">
            <span style="font-size: 55px; opacity: 0.85; color: #ffffff;">
                <i class="fa fa-cubes"></i>
            </span>
        </div>
    </div>
</div>

<!-- TARJETAS DE ACCESO RÁPIDO -->
<div class="row">
    <!-- Solicitudes Pendientes -->
    <div class="col-xs-12 col-sm-6 col-md-3">
        <div class="card-almacen-solid" style="border-top-color: #004182; height: 170px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h4 style="margin-top: 0; font-weight: 700; color: #004182; font-size: 15px;">
                    <i class="fa fa-inbox text-primary"></i> Solicitudes
                </h4>
                <p style="font-size: 12.5px; color: #64748b; margin-bottom: 0;">
                    Atender y tramitar insumos pendientes de entrega a despachos.
                </p>
            </div>
            <div>
                <a href="{{ route('almacen.Solicitudes') }}" class="btn-solid-blue btn-block" style="text-decoration: none; justify-content: center;">
                    <i class="fa fa-arrow-right"></i> Ver Solicitudes
                </a>
            </div>
        </div>
    </div>

    <!-- Historial de Solicitudes -->
    <div class="col-xs-12 col-sm-6 col-md-3">
        <div class="card-almacen-solid" style="border-top-color: #0284c7; height: 170px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h4 style="margin-top: 0; font-weight: 700; color: #0284c7; font-size: 15px;">
                    <i class="fa fa-history"></i> Histórico
                </h4>
                <p style="font-size: 12.5px; color: #64748b; margin-bottom: 0;">
                    Consultar requerimientos finalizados y exportar reportes Excel/CSV.
                </p>
            </div>
            <div>
                <a href="{{ route('almacen.Historial') }}" class="btn-solid-blue btn-block" style="background-color: #0284c7 !important; border-color: #0284c7 !important; text-decoration: none; justify-content: center;">
                    <i class="fa fa-arrow-right"></i> Consultar Historial
                </a>
            </div>
        </div>
    </div>

    <!-- Inventario General -->
    <div class="col-xs-12 col-sm-6 col-md-3">
        <div class="card-almacen-solid" style="border-top-color: #059669; height: 170px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h4 style="margin-top: 0; font-weight: 700; color: #059669; font-size: 15px;">
                    <i class="fa fa-cubes"></i> Inventario
                </h4>
                <p style="font-size: 12.5px; color: #64748b; margin-bottom: 0;">
                    Catálogo de elementos y administración de disponibilidad general.
                </p>
            </div>
            <div>
                @if(auth()->user()->email == "almacen@disajcali.gov.co")
                    <a href="{{ route('almacen.Elementos') }}" class="btn-solid-green btn-block" style="text-decoration: none; justify-content: center;">
                        <i class="fa fa-arrow-right"></i> Administrar
                    </a>
                @else
                    <a href="{{ route('almacen.Solicitudes') }}" class="btn-solid-green btn-block" style="text-decoration: none; justify-content: center;">
                        <i class="fa fa-arrow-right"></i> Ver Catálogo
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Préstamo de Equipos -->
    <div class="col-xs-12 col-sm-6 col-md-3">
        <div class="card-almacen-solid" style="border-top-color: #475569; height: 170px; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h4 style="margin-top: 0; font-weight: 700; color: #334155; font-size: 15px;">
                    <i class="fa fa-laptop"></i> Equipos
                </h4>
                <p style="font-size: 12.5px; color: #64748b; margin-bottom: 0;">
                    Control y seguimiento de préstamos de equipos de cómputo y periféricos.
                </p>
            </div>
            <div>
                <a href="{{ route('almacen.prestamo.equipos.index') }}" class="btn-solid-slate btn-block" style="text-decoration: none; justify-content: center;">
                    <i class="fa fa-arrow-right"></i> Préstamos
                </a>
            </div>
        </div>
    </div>
</div>

<!-- INFORMACIÓN Y AVISOS OFICIALES -->
<div class="row">
    <div class="col-xs-12 col-md-8">
        <div class="card-almacen-solid">
            <h4 class="card-title-solid">
                <i class="fa fa-bell text-primary"></i> Directrices y Procedimientos para Despachos
            </h4>
            <div style="font-size: 13.5px; color: #334155; line-height: 1.6;">
                <p>
                    <i class="fa fa-check text-primary"></i> <strong>Formalización de Entregas:</strong> Cada entrega de insumos debe contar con el respectivo número de acta o remisión antes de cerrar la solicitud para garantizar la trazabilidad contable.
                </p>
                <p>
                    <i class="fa fa-check text-primary"></i> <strong>Notificación Automática:</strong> Al tramitar y cerrar una solicitud desde el módulo, el sistema remite un correo electrónico informativo al correo oficial del despacho con el detalle de los elementos suministrados.
                </p>
                <p style="margin-bottom: 0;">
                    <i class="fa fa-check text-primary"></i> <strong>Inventario por Circuitos:</strong> Para los despachos ubicados fuera de la sede principal, las solicitudes se validan contra la existencia registrada en el inventario del circuito correspondiente.
                </p>
            </div>
        </div>
    </div>

    <div class="col-xs-12 col-md-4">
        <div class="card-almacen-solid" style="border-top-color: #0284c7;">
            <h4 class="card-title-solid" style="color: #0284c7;">
                <i class="fa fa-shield"></i> Soporte & Seguridad
            </h4>
            <p style="font-size: 13px; color: #475569; margin-bottom: 12px;">
                Para solicitudes especiales, novedades con ítems de toga o ajustes en códigos de inventario, comuníquese con el área de soporte de sistemas.
            </p>
            <div style="background: #f8fafc; border-radius: 6px; padding: 10px 14px; border: 1px solid #e2e8f0; font-size: 12.5px; color: #334155;">
                <i class="fa fa-envelope text-primary"></i> <strong>almacen@disajcali.gov.co</strong><br>
                <i class="fa fa-phone text-primary"></i> <strong>Extensión Almacén: 1234</strong>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="/js/jquery.js"></script>
<script src="/js/1configuracion.js"></script>  
<script src="/js/detenido.js"></script> 
<script src="/js/horaMilitar/combodate.js"></script> 
@endpush

@endsection