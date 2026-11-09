@extends('layouts.Almacen.Almacen')

@section('title', 'Solicitudes Pendientes - Almacén')
@section('cabecera', 'SOLICITUDES PENDIENTES DE ALMACÉN')

@section('content') 

<style>
/* Resaltado vibrante en amarillo para pedidos y solicitudes internas de almacén */
.table-modern-blue tbody tr.fila-solicitud-almacen-amarilla,
.table-modern-blue tbody tr.fila-solicitud-almacen-amarilla > td {
    background-color: #fef08a !important;
    color: #451a03 !important;
}

.table-modern-blue tbody tr.fila-solicitud-almacen-amarilla:hover,
.table-modern-blue tbody tr.fila-solicitud-almacen-amarilla:hover > td {
    background-color: #fde047 !important;
}

.table-modern-blue tbody tr.fila-solicitud-almacen-amarilla > td:first-child {
    border-left: 6px solid #ca8a04 !important;
}

.badge-almacen-amarillo-etiqueta {
    background: #ca8a04;
    color: #ffffff;
    font-weight: 800;
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 4px;
    display: inline-block;
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}
</style>

@php
    $totalPendientes = !empty($Solicitudes) ? count($Solicitudes) : 0;
    $misSolicitudes = !empty($Solicitudes) ? $Solicitudes->where('id_quien_atendio', auth()->id())->count() : 0;
    $disponibles = !empty($Solicitudes) ? $Solicitudes->whereNull('id_quien_atendio')->count() : 0;
    $enTramiteOtros = $totalPendientes - $misSolicitudes - $disponibles;
    $solicitudesAlmacen = !empty($Solicitudes) ? $Solicitudes->filter(function($s) {
        $desp = strtoupper($s->despacho ?? '');
        $seg = strtoupper($s->num_seguimiento ?? '');
        return str_contains($desp, 'ALMACÉN') || 
               str_contains($desp, 'ALMACEN') || 
               str_starts_with($seg, 'GAS-') ||
               str_contains($desp, 'PEDIDO INTERNO') ||
               str_contains($desp, 'GASTO INTERNO');
    })->count() : 0;
@endphp

<!-- BANNER CIRCUITO ACTIVO -->
<div style="background: #ffffff; border: 1px solid #cbd5e1; border-left: 5px solid #004182; border-radius: 8px; padding: 12px 18px; margin-bottom: 15px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div style="width: 40px; height: 40px; border-radius: 8px; background: #e0f2fe; color: #004182; display: flex; align-items: center; justify-content: center; font-size: 18px;">
            <i class="fa fa-map-marker"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                Circuito Territorial Asignado
            </div>
            <div style="font-size: 16px; font-weight: 800; color: #004182;">
                {{ auth()->user()->circuito_almacen ?: 'TODOS' }}
            </div>
        </div>
    </div>
    <div>
        <span class="badge-solid badge-solid-blue" style="font-size: 12px; padding: 6px 14px;">
            <i class="fa fa-shield"></i> Filtrado Estricto Activo: Solo Visualiza y Toma Circuito {{ auth()->user()->circuito_almacen ?: 'GENERAL' }}
        </span>
    </div>
</div>

<!-- FILA DE ESTADÍSTICAS RÁPIDAS -->
<div class="row" style="margin-bottom: 15px;">
    <div class="col-xs-6 col-md-3">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #004182; border-radius: 6px; padding: 10px 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700;">Total Pendientes</div>
            <div style="font-size: 20px; font-weight: 700; color: #004182;">{{ $totalPendientes }}</div>
        </div>
    </div>
    <div class="col-xs-6 col-md-3">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #059669; border-radius: 6px; padding: 10px 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700;">En Mi Bandeja</div>
            <div style="font-size: 20px; font-weight: 700; color: #059669;">{{ $misSolicitudes }}</div>
        </div>
    </div>
    <div class="col-xs-6 col-md-3">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #0284c7; border-radius: 6px; padding: 10px 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700;">Disponibles para Tomar</div>
            <div style="font-size: 20px; font-weight: 700; color: #0284c7;">{{ $disponibles }}</div>
        </div>
    </div>
    <div class="col-xs-6 col-md-3">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 4px solid #d97706; border-radius: 6px; padding: 10px 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700;">En Trámite por Otros</div>
            <div style="font-size: 20px; font-weight: 700; color: #d97706;">{{ $enTramiteOtros }}</div>
        </div>
    </div>
</div>

@if($solicitudesAlmacen > 0)
    <div style="background: #fef9c3; border: 1px solid #eab308; border-left: 5px solid #ca8a04; border-radius: 6px; padding: 10px 16px; margin-bottom: 15px; color: #78350f; font-size: 13px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
        <div>
            <i class="fa fa-info-circle text-warning" style="font-size: 16px;"></i> <strong>Aviso de Almacén:</strong> Hay <b>{{ $solicitudesAlmacen }}</b> pedido(s) propio(s) de almacén en este circuito resaltado(s) en <b>color amarillo</b> para ser gestionado(s) y tramitado(s).
        </div>
        <span class="badge" style="background-color: #ca8a04; color: #ffffff; font-weight: 700; padding: 4px 10px; font-size: 12px;">
            <i class="fa fa-shopping-cart"></i> {{ $solicitudesAlmacen }} en amarillo
        </span>
    </div>
@endif

<div class="row">
    <!-- PANEL 1: BUSCADOR POR DESPACHO -->
    <div class="col-xs-12 col-md-7">
        <div class="card-almacen-solid">
            <h4 class="card-title-solid">
                <i class="fa fa-search text-primary"></i> Filtrar Solicitudes por Despacho
            </h4>
            <form action="{{ route('almacen.Solicitudes') }}" method="POST" id="formBuscarDespacho">
                @csrf
                <div class="row">
                    <div class="col-xs-12 col-sm-8 form-group">
                        <label for="despacho"><i class="fa fa-university"></i> Despacho / Juzgado:</label>
                        <select class="form-control select2 @error('despacho') is-invalid @enderror" autocomplete="off" name="despacho" id="despacho">
                            <option value="">-- Seleccione un Despacho --</option>
                            @foreach($despachos as $key => $value)
                                <option value="{{ $key }}" @selected(old('despacho', $despacho) == $key)>{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('despacho')
                            <div class="text-danger" style="font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-xs-12 col-sm-4 form-group" style="padding-top: 24px;">
                        <button class="btn-solid-blue btn-block" type="submit" id="btnBuscarDespacho" style="height: 38px;">
                            <i class="fa fa-search"></i> Buscar
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12">
                        <a href="{!! route('almacen.Solicitudes')!!}" class="btn-solid-slate btn-sm" style="text-decoration: none;">
                            <i class="fa fa-list"></i> Ver Todas las Solicitudes
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- PANEL 2: DESCARGAS Y ACCIONES RÁPIDAS -->
    <div class="col-xs-12 col-md-5">
        <div class="card-almacen-solid">
            <h4 class="card-title-solid">
                <i class="fa fa-download text-primary"></i> Exportación & Reportes
            </h4>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 15px;">
                Descargue en tiempo real el archivo de consolidación con todos los despachos y solicitudes pendientes del circuito.
            </p>
            <a href="{!! route('almacen.solicitudelemento.excel')!!}" class="btn-solid-green btn-block" id="btnDescargarTodoExcel" style="text-decoration: none; justify-content: center; height: 38px;">
                <i class="fa fa-file-excel-o"></i> Descargar Consolidado Excel
            </a>
        </div>
    </div>
</div>

<!-- FORMULARIO DE CIERRE RÁPIDO (SI APLICA) -->
<div class="row" id="containerSeguimientoForm" style="display: none; margin-bottom: 20px;">
    <div class="col-xs-12 col-md-8 col-md-offset-2">
        <div class="card-almacen-solid" style="border-top-color: #059669;">
            <h4 class="card-title-solid" id="formTitle" style="color: #059669;">
                <i class="fa fa-check-square-o"></i> Formulario de Cierre de Solicitud
            </h4>
            <form action="{{ route('almacen.Elementos.Notificacion') }}" method="POST" id="formCierreSolicitudRapido">
                @csrf
                <input type="hidden" name="despacho" id="despachoHidden">

                <div class="form-group">
                    <label for="seguimiento"><i class="fa fa-barcode"></i> N° de Salida o Acta de Entrega <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="seguimiento" name="seguimiento" required autocomplete="off" placeholder="Ej: SAL-2026-0012">
                </div>

                <div class="form-group">
                    <label for="observaciones"><i class="fa fa-comment-o"></i> Observaciones de Entrega <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="3" required placeholder="Detalle observaciones sobre los insumos entregados..."></textarea>
                </div>

                <div class="text-right">
                    <button type="button" class="btn-solid-slate btn-sm" onclick="$('#containerSeguimientoForm').slideUp();" style="margin-right: 8px;">
                        <i class="fa fa-times"></i> Cancelar
                    </button>
                    <button class="btn-solid-green btn-sm" type="submit" id="btnConfirmarCierre">
                        <i class="fa fa-check"></i> Cerrar Solicitud y Notificar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- TABLA DE SOLICITUDES PENDIENTES -->
<div class="table-responsive" style="margin-top: 10px;">
    <table id="table9" class="table-modern-blue">
        <thead>
            <tr>
                <th style="width: 170px; text-align: center;">ACCIONES</th>
                <th style="width: 140px; text-align: center;">ESTADO</th>
                <th style="width: 100px; text-align: center;">CÓDIGO</th>
                <th style="width: 110px;">FECHA</th>
                <th>DESPACHO / JUZGADO</th>
                <th style="width: 80px; text-align: center;">ITEMS</th>
                <th style="width: 80px; text-align: center;">CANTIDAD</th>
                <th>OBSERVACIONES</th>
            </tr>
        </thead>
        @if(!empty($Solicitudes) && count($Solicitudes) > 0)
            <tbody class="buscar">
                @foreach($Solicitudes as $solicitud)
                    @php
                        $esAtendidoPorMi = ($solicitud->id_quien_atendio == auth()->id());
                        $sinAtender = ($solicitud->id_quien_atendio == null);
                        $urlTomar = url('almacen/solicitud/tomar/' . $solicitud->num_seguimiento);
                        $urlTramitar = url('almacen/solicitud/despacho/' . $solicitud->num_seguimiento);
                        $urlLiberar = url('almacen/solicitud/liberar/' . $solicitud->num_seguimiento);
                        $nombreDespacho = $solicitud->NomDespacho?->nombreDespacho ?? ($solicitud->despacho ?: 'Despacho No Identificado');
                        $circuitoFila = $solicitud->circuito ?: (auth()->user()->circuito_almacen ?: 'CALI');
                        $esSolicitudAlmacen = (
                            str_contains(strtoupper($solicitud->despacho ?? ''), 'ALMACÉN') || 
                            str_contains(strtoupper($solicitud->despacho ?? ''), 'ALMACEN') || 
                            str_starts_with(strtoupper($solicitud->num_seguimiento ?? ''), 'GAS-') ||
                            str_contains(strtoupper($solicitud->despacho ?? ''), 'PEDIDO INTERNO') ||
                            str_contains(strtoupper($solicitud->despacho ?? ''), 'GASTO INTERNO')
                        );
                    @endphp
                    <tr class="{{ $esSolicitudAlmacen ? 'fila-solicitud-almacen-amarilla' : '' }}" style="@if($esSolicitudAlmacen) background-color: #fef08a !important; border-left: 6px solid #ca8a04; @elseif($esAtendidoPorMi) background-color: #f0fdf4; @elseif(!$sinAtender) background-color: #fff7ed; @endif">
                        <!-- COLUMNA ACCIONES: BOTÓN Y LINK PARA TOMAR, TRAMITAR O LIBERAR -->
                        <td style="text-align: center; vertical-align: middle;">
                            @if(!empty($solicitud->num_seguimiento))
                                @if($sinAtender) 
                                    <!-- SOLICITUD DISPONIBLE: BOTÓN Y ENLACE PARA TOMAR -->
                                    <div class="btn-group" role="group" style="display: inline-flex; gap: 4px;">
                                        <button type="button" 
                                                class="btn-solid-blue btn-sm btn-tomar" 
                                                data-seguimiento="{{ $solicitud->num_seguimiento }}" 
                                                data-despacho="{{ $nombreDespacho }}" 
                                                data-circuito="{{ $circuitoFila }}"
                                                data-url-tomar="{{ $urlTomar }}" 
                                                data-url-tramitar="{{ $urlTomar }}?tramitar=1" 
                                                title="Tomar y asignar esta solicitud a mi usuario">
                                            <i class="fa fa-hand-paper-o"></i> Tomar
                                        </button>
                                        <a href="{{ $urlTomar }}?tramitar=1" 
                                           class="btn-solid-slate btn-sm btn-link-tomar" 
                                           data-seguimiento="{{ $solicitud->num_seguimiento }}" 
                                           data-circuito="{{ $circuitoFila }}"
                                           title="Enlace directo: Tomar y tramitar de inmediato" 
                                           style="text-decoration: none; padding: 6px 10px;">
                                            <i class="fa fa-external-link"></i>
                                        </a>
                                    </div>
                                @elseif($esAtendidoPorMi)
                                    <!-- SOLICITUD TOMADA POR MÍ: TRAMITAR O LIBERAR -->
                                    <div class="btn-group" role="group" style="display: inline-flex; gap: 4px;">
                                        <a class="btn-solid-green btn-sm" 
                                           href="{{ $urlTramitar }}" 
                                           style="text-decoration: none;" 
                                           title="Continuar tramitando la solicitud">
                                            <i class="fa fa-pencil-square-o"></i> Tramitar
                                        </a>
                                        <button type="button" 
                                                class="btn-solid-danger btn-sm btn-liberar" 
                                                data-seguimiento="{{ $solicitud->num_seguimiento }}" 
                                                data-url-liberar="{{ $urlLiberar }}" 
                                                title="Liberar solicitud para que otro funcionario pueda tomarla"
                                                style="padding: 6px 10px;">
                                            <i class="fa fa-unlock"></i>
                                        </button>
                                    </div>
                                @else
                                    <!-- SOLICITUD EN TRÁMITE POR OTRO FUNCIONARIO -->
                                    <div style="display: inline-flex; align-items: center; gap: 4px;">
                                        <button class="btn-solid-slate btn-sm" disabled title="Atendido por: {{ $solicitud->quien_atendio ?: 'Otro funcionario' }}" style="opacity: 0.7; cursor: not-allowed;">
                                            <i class="fa fa-lock"></i> En Trámite
                                        </button>
                                        @if(auth()->user()->email == 'almacen@disajcali.gov.co' || (auth()->user()->id_rol ?? null) == 1)
                                            <button type="button" 
                                                    class="btn-solid-danger btn-sm btn-liberar" 
                                                    data-seguimiento="{{ $solicitud->num_seguimiento }}" 
                                                    data-url-liberar="{{ $urlLiberar }}" 
                                                    title="Admin: Liberar requerimiento asignado a otro funcionario"
                                                    style="padding: 6px 10px;">
                                                <i class="fa fa-unlock"></i>
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            @else
                                <span class="badge-solid badge-solid-slate">Sin N°</span>
                            @endif
                        </td>

                        <!-- COLUMNA ESTADO / ATENCIÓN -->
                        <td style="text-align: center; vertical-align: middle;">
                            @if($esSolicitudAlmacen)
                                <div style="margin-bottom: 4px;">
                                    <span class="badge" style="background-color: #d97706; color: #ffffff; font-size: 10.5px; font-weight: 800; padding: 2px 7px; border-radius: 4px;">
                                        <i class="fa fa-cubes"></i> Gasto Almacén
                                    </span>
                                </div>
                            @endif
                            @if($esAtendidoPorMi)
                                <span class="badge-solid badge-solid-green" style="font-size: 11px;">
                                    <i class="fa fa-check-circle"></i> En mi bandeja
                                </span>
                            @elseif($sinAtender)
                                <span class="badge-solid badge-solid-blue" style="font-size: 11px;">
                                    <i class="fa fa-clock-o"></i> Disponible
                                </span>
                            @else
                                <span class="badge-solid badge-solid-amber" style="font-size: 11px;" title="Atendido por {{ $solicitud->quien_atendio }}">
                                    <i class="fa fa-user"></i> {{ \Illuminate\Support\Str::limit($solicitud->quien_atendio ?: 'En trámite', 18) }}
                                </span>
                            @endif
                        </td>

                        <!-- CÓDIGO Y SEGUIMIENTO -->
                        <td style="text-align: center; vertical-align: middle; font-weight: 700;">
                            <span class="badge-solid badge-solid-slate">{{ $solicitud->id_despacho }}</span>
                            @if(!empty($solicitud->num_seguimiento))
                                <br><small class="text-muted" style="font-size: 11px; @if($esSolicitudAlmacen) color: #92400e !important; font-weight: 700; @endif">Seg: {{ $solicitud->num_seguimiento }}</small>
                            @endif
                        </td>

                        <!-- FECHA -->
                        <td style="vertical-align: middle;">
                            <small style="color: #64748b;"><i class="fa fa-calendar"></i> {{ $solicitud->fecha_solicitud }}</small>
                        </td>

                        <!-- DESPACHO Y CIRCUITO -->
                        <td style="vertical-align: middle;">
                            @if($esSolicitudAlmacen)
                                <div style="margin-bottom: 4px;">
                                    <span class="badge" style="background-color: #b45309; color: #ffffff; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 3px;">
                                        <i class="fa fa-shopping-cart"></i> PEDIDO INTERNO ALMACÉN
                                    </span>
                                </div>
                            @endif
                            <div style="font-weight: 700; color: #004182; font-size: 13.5px;">
                                {{ $nombreDespacho }}
                            </div>
                            @if(!empty($solicitud->circuito))
                                <div style="margin-top: 4px;">
                                    <span class="badge-solid badge-solid-slate" style="font-size: 10.5px; padding: 2px 8px; border: 1px solid #cbd5e1;">
                                        <i class="fa fa-map-marker text-primary"></i> Circuito: <b>{{ $solicitud->circuito }}</b>
                                    </span>
                                </div>
                            @endif
                        </td>

                        <!-- ITEMS -->
                        <td style="text-align: center; vertical-align: middle;">
                            <span class="badge-solid badge-solid-slate">{{ $solicitud->total_elementos }}</span>
                        </td>

                        <!-- CANTIDAD TOTAL -->
                        <td style="text-align: center; vertical-align: middle; font-weight: 700; color: #004182;">
                            {{ $solicitud->total_cantidad }}
                        </td>

                        <!-- OBSERVACIONES -->
                        <td style="vertical-align: middle; font-size: 12.5px; color: #475569;">
                            {{ $solicitud->observaciones_combinadas ?: 'Sin observaciones registradas' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        @else
            <tbody>
                <tr>
                    <td colspan="8" class="text-center" style="padding: 35px 20px; color: #64748b;">
                        <i class="fa fa-inbox fa-3x" style="display: block; margin-bottom: 10px; color: #94a3b8;"></i>
                        <strong>No hay solicitudes pendientes por atender en el circuito {{ auth()->user()->circuito_almacen ?: 'asignado' }}.</strong>
                    </td>
                </tr>
            </tbody>
        @endif
    </table>
</div>

<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/Almacen4.js"></script> 

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Inicialización de Select2 si está disponible
    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2').select2({ width: '100%' });
    }

    // 2. Validación de búsqueda de despacho con SweetAlert
    $('#formBuscarDespacho').on('submit', function(e) {
        var despacho = $('#despacho').val();
        if (!despacho) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Seleccione un Despacho',
                text: 'Por favor elija un despacho de la lista para realizar el filtro.',
                confirmButtonColor: '#004182'
            });
        }
    });

    // 3. Confirmación antes de descargar todo el Excel
    $('#btnDescargarTodoExcel').on('click', function(e) {
        const toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        toast.fire({
            icon: 'info',
            title: 'Generando archivo Excel consolidado...'
        });
    });

    // 4. ACCIÓN: TOMAR SOLICITUD CON SWEETALERT INTERACTIVO
    $(document).on('click', '.btn-tomar', function(e) {
        e.preventDefault();
        const btn = $(this);
        const numSeguimiento = btn.data('seguimiento');
        const despacho = btn.data('despacho');
        const circuito = btn.data('circuito') || 'No Definido';
        const urlTomar = btn.data('url-tomar');
        const urlTramitar = btn.data('url-tramitar');

        Swal.fire({
            title: '¿Desea tomar esta solicitud?',
            html: `<div style="text-align: left; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px 16px; margin-bottom: 12px;">
                    <div style="font-size: 13.5px; color: #1e293b; margin-bottom: 4px;">
                        <b>N° Seguimiento:</b> <span class="badge-solid badge-solid-blue">${numSeguimiento}</span>
                    </div>
                    <div style="font-size: 13.5px; color: #1e293b; margin-bottom: 4px;">
                        <b>Despacho:</b> ${despacho}
                    </div>
                    <div style="font-size: 13.5px; color: #1e293b;">
                        <b>Circuito:</b> <span class="badge-solid badge-solid-slate"><i class="fa fa-map-marker"></i> ${circuito}</span>
                    </div>
                   </div>
                   <p style="font-size: 13px; color: #004182; background: #f0f7ff; padding: 10px; border-radius: 6px; border: 1px solid #bae6fd; margin-bottom: 0;">
                    <i class="fa fa-info-circle"></i> Al tomarla, quedará asignada a su usuario en su circuito territorial para que ningún otro funcionario la tramite simultáneamente.
                   </p>`,
            icon: 'question',
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonColor: '#004182',
            denyButtonColor: '#059669',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa fa-pencil-square-o"></i> Tomar y Tramitar Ahora',
            denyButtonText: '<i class="fa fa-inbox"></i> Solo Asignar a mi Bandeja',
            cancelButtonText: '<i class="fa fa-times"></i> Cancelar',
            reverseButtons: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Tomar y tramitar ahora (abre resolver)
                Swal.fire({
                    title: 'Asignando requerimiento...',
                    text: 'Redirigiendo a la pantalla de tramitación...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                window.location.href = urlTramitar;
            } else if (result.isDenied) {
                // Solo tomar a la bandeja
                Swal.fire({
                    title: 'Tomando solicitud...',
                    text: 'Guardando asignación en su bandeja...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                window.location.href = urlTomar;
            }
        });
    });

    // 5. ACCIÓN: ENLACE DIRECTO PARA TOMAR Y TRAMITAR
    $(document).on('click', '.btn-link-tomar', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        const numSeguimiento = $(this).data('seguimiento');
        const circuito = $(this).data('circuito') || 'No Definido';

        Swal.fire({
            title: 'Tomar y Tramitar Solicitud',
            html: `¿Desea tomar la solicitud <b>N° ${numSeguimiento}</b> del circuito <b>${circuito}</b> y acceder directamente a tramitarla?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#004182',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa fa-check"></i> Sí, Tomar y Tramitar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Tomando solicitud...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                window.location.href = href;
            }
        });
    });

    // 6. ACCIÓN: LIBERAR SOLICITUD
    $(document).on('click', '.btn-liberar', function(e) {
        e.preventDefault();
        const btn = $(this);
        const numSeguimiento = btn.data('seguimiento');
        const urlLiberar = btn.data('url-liberar');

        Swal.fire({
            title: '¿Liberar esta Solicitud?',
            html: `¿Está seguro de devolver la solicitud <b>N° ${numSeguimiento}</b> al listado general?<br><br>
                   <div style="font-size: 13px; color: #b91c1c; background: #fef2f2; padding: 10px; border-radius: 6px; border: 1px solid #fecaca;">
                    <i class="fa fa-exclamation-triangle"></i> La solicitud quedará disponible nuevamente para que cualquier otro funcionario de almacén pueda tomarla.
                   </div>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa fa-unlock"></i> Sí, Liberar Solicitud',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Liberando solicitud...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                window.location.href = urlLiberar;
            }
        });
    });

    // 7. Validación y confirmación del formulario de cierre rápido con SweetAlert
    $('#formCierreSolicitudRapido').on('submit', function(e) {
        e.preventDefault();
        var form = this;
        var salida = $('#seguimiento').val().trim();
        var observaciones = $('#observaciones').val().trim();

        if (!salida) {
            Swal.fire({
                icon: 'warning',
                title: 'Campo Requerido',
                text: 'Debe ingresar el número de salida o acta de entrega.',
                confirmButtonColor: '#004182'
            });
            $('#seguimiento').focus();
            return false;
        }

        if (!observaciones) {
            Swal.fire({
                icon: 'warning',
                title: 'Campo Requerido',
                text: 'Debe detallar las observaciones correspondientes al cierre.',
                confirmButtonColor: '#004182'
            });
            $('#observaciones').focus();
            return false;
        }

        Swal.fire({
            title: '¿Confirmar cierre de solicitud?',
            text: 'Se registrará el número de salida "' + salida + '" y se notificará al despacho.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa fa-check"></i> Sí, confirmar y cerrar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

@endsection