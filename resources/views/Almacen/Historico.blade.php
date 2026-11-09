@extends('layouts.Almacen.Almacen')

@section('title', 'Historial de Solicitudes - Almacén')
@section('cabecera', 'HISTÓRICO DE SOLICITUDES DE ALMACÉN')

@section('content') 

<link rel="stylesheet" href="{{ asset('adminlte/bower_components/select2/dist/css/select2.min.css') }}">

<style>
    .card-filtro-solid {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        border: 1px solid #cbd5e1;
        border-top: 4px solid #004182;
        padding: 18px 20px;
        margin-bottom: 20px;
    }
    .card-export-solid {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        border: 1px solid #cbd5e1;
        border-top: 4px solid #0284c7;
        padding: 18px 20px;
        margin-bottom: 20px;
    }
    .badge-contador {
        background-color: #004182;
        color: #ffffff;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 13px;
        letter-spacing: 0.3px;
    }
</style>

<div class="row">
    <!-- PANEL 1: FILTROS DE CONSULTA EN PANTALLA -->
    <div class="col-md-6 col-sm-12">
        <div class="card-filtro-solid">
            <h4 style="margin-top: 0; margin-bottom: 15px; font-weight: 700; color: #004182;">
                <i class="fa fa-filter"></i> FILTRAR HISTORIAL EN PANTALLA
            </h4>
            <form action="{{ route('almacen.Historial') }}" method="GET" id="formFiltroHistorial">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 form-group">
                        <label for="despacho"><i class="fa fa-university text-primary"></i> Despacho / Juzgado:</label>
                        <select class="form-control select2" name="despacho" id="despacho" style="width: 100%;">
                            <option value="">-- TODOS LOS DESPACHOS --</option>
                            @foreach($despachos as $key => $value)
                                <option value="{{ $key }}" @selected((string)$despacho === (string)$key)>{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xs-12 col-sm-6 form-group">
                        <label for="anio"><i class="fa fa-calendar text-primary"></i> Año:</label>
                        <select class="form-control select2" name="anio" id="anio" style="width: 100%;">
                            <option value="">-- TODOS LOS AÑOS --</option>
                            @foreach($anios as $a)
                                <option value="{{ $a }}" @selected((string)$anio === (string)$a)>{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xs-12 col-sm-6 form-group">
                        <label for="mes"><i class="fa fa-calendar-o text-primary"></i> Mes:</label>
                        <select class="form-control select2" name="mes" id="mes" style="width: 100%;">
                            <option value="">-- TODOS LOS MESES --</option>
                            @foreach($meses as $key => $value)
                                <option value="{{ $key }}" @selected((string)$mes === (string)$key)>{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row" style="margin-top: 8px;">
                    <div class="col-xs-6">
                        <button class="btn-solid-blue btn-block" type="submit" style="justify-content: center; height: 38px;">
                            <i class="fa fa-search"></i> Filtrar Registros
                        </button>
                    </div>
                    <div class="col-xs-6">
                        <a href="{{ route('almacen.Historial') }}" class="btn-solid-slate btn-block" style="text-decoration: none; justify-content: center; height: 38px;">
                            <i class="fa fa-refresh"></i> Ver Todos
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- PANEL 2: DESCARGAS EN EXCEL / CSV -->
    <div class="col-md-6 col-sm-12">
        <div class="card-export-solid">
            <h4 style="margin-top: 0; margin-bottom: 15px; font-weight: 700; color: #0284c7;">
                <i class="fa fa-file-excel-o"></i> EXPORTAR REPORTES HISTÓRICOS
            </h4>
            
            <form action="{{ route('almacen.solicitud.Historial.excel') }}" method="GET" id="formExportExcel">
                <div class="row">
                    <div class="col-xs-12 col-sm-5 form-group">
                        <label for="excel_anio"><i class="fa fa-calendar text-primary"></i> Seleccione Año:</label>
                        <select class="form-control select2" name="anio" id="excel_anio" style="width: 100%;">
                            <option value="">-- TODOS LOS AÑOS --</option>
                            @foreach($anios as $a)
                                <option value="{{ $a }}" @selected((string)$anio === (string)$a)>{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xs-12 col-sm-4 form-group">
                        <label for="excel_mes"><i class="fa fa-calendar-o text-primary"></i> Seleccione Mes:</label>
                        <select class="form-control select2" name="mes" id="excel_mes" style="width: 100%;">
                            <option value="">-- TODOS LOS MESES --</option>
                            @foreach($meses as $key => $value)
                                <option value="{{ $key }}" @selected((string)$mes === (string)$key)>{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xs-12 col-sm-3 form-group">
                        <label for="formato"><i class="fa fa-file-text-o text-primary"></i> Formato:</label>
                        <select class="form-control" name="formato" id="formato">
                            <option value="xlsx">Excel (.XLSX)</option>
                            <option value="csv">CSV (Rápido)</option>
                        </select>
                    </div>
                </div>

                <div class="row" style="margin-top: 5px;">
                    <div class="col-xs-12 col-sm-6" style="margin-bottom: 8px;">
                        <button type="submit" name="tipo_descarga" value="mes_anio" class="btn-solid-blue btn-block btn-export-trigger" style="justify-content: center; height: 38px;" title="Descarga según el mes y año seleccionados arriba">
                            <i class="fa fa-download"></i> Mes / Año
                        </button>
                    </div>
                    <div class="col-xs-12 col-sm-6" style="margin-bottom: 8px;">
                        <button type="submit" name="tipo_descarga" value="anio" class="btn-solid-blue btn-block btn-export-trigger" style="background-color: #0369a1 !important; justify-content: center; height: 38px;" onclick="$('#excel_mes').val('').trigger('change');" title="Descarga todas las solicitudes del año seleccionado">
                            <i class="fa fa-calendar-check-o"></i> Año Completo
                        </button>
                    </div>
                    <div class="col-xs-12" style="margin-top: 4px;">
                        <button type="submit" name="tipo_descarga" value="todo" class="btn-solid-green btn-block btn-export-trigger" style="justify-content: center; height: 38px;" onclick="$('#excel_anio').val('').trigger('change'); $('#excel_mes').val('').trigger('change');" title="Descarga todo el histórico completo">
                            <i class="fa fa-database"></i> Descargar Todo el Histórico Consolidado
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- INFORMACIÓN DE FILTRO Y RESUMEN -->
<div class="row" style="margin-bottom: 15px;">
    <div class="col-xs-12" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span class="badge-contador">
            <i class="fa fa-list"></i> TOTAL REGISTROS: {{ $totalRegistros ?? 0 }}
        </span>
        @if(!empty($anio))
            <span class="badge-solid badge-solid-blue">
                <i class="fa fa-calendar"></i> Año: {{ $anio }}
            </span>
        @endif
        @if(!empty($mes))
            <span class="badge-solid badge-solid-blue">
                <i class="fa fa-calendar-o"></i> Mes: {{ $meses[$mes] ?? $mes }}
            </span>
        @endif
        @if(!empty($despacho))
            <span class="badge-solid badge-solid-slate">
                <i class="fa fa-university"></i> Despacho Filtrado
            </span>
        @endif
    </div>
</div>

<!-- TABLA DE HISTÓRICO -->
<div class="table-responsive">    
    <table id="table9" class="table-modern-blue">
        <thead>
            <tr>
                <th style="width: 110px; text-align: center;">CÓDIGO</th>
                <th>DESPACHO / JUZGADO</th>
                <th style="width: 150px; text-align: center;">N° SEGUIMIENTO</th>
                <th>ELEMENTOS ENTREGADOS / SOLICITADOS</th>
                <th>OBSERVACIÓN DE CIERRE</th>
                <th style="width: 100px; text-align: center;">ACCIÓN</th>
            </tr>
        </thead>
        <tbody>
            @php $contadorFilas = 0; @endphp
            @forelse($Solicitudes as $id_despacho => $despachoGroup)
                @foreach($despachoGroup as $num_seguimiento => $solicitudes)
                    @php 
                        $contadorFilas++; 
                        $primerItem = $solicitudes->first();
                        $nombreDespacho = $primerItem->NomDespacho->nombreDespacho ?? $primerItem->despacho ?? $id_despacho;
                    @endphp
                    <tr>
                        <td style="text-align: center; vertical-align: middle; font-weight: 700;">
                            <span class="badge-solid badge-solid-slate">{{ $id_despacho }}</span>
                        </td>
                        <td style="vertical-align: middle; font-weight: 600; color: #004182;">
                            {{ $nombreDespacho }}
                            @if(!empty($primerItem->circuito))
                                <br><small class="text-muted"><i class="fa fa-map-marker"></i> Circuito: {{ $primerItem->circuito }}</small>
                            @endif
                        </td>
                        <td style="text-align: center; vertical-align: middle;">
                            <span class="badge-solid badge-solid-blue" style="letter-spacing: 0.5px;">
                                {{ $num_seguimiento }}
                            </span>
                        </td>
                        <td style="vertical-align: middle;">
                            <ul style="margin: 0; padding-left: 18px; list-style-type: square;">
                                @foreach($solicitudes as $solicitud)
                                    <li style="margin-bottom: 4px; font-size: 13px;">
                                        <strong>{{ $solicitud->elemento }}</strong> 
                                        <span class="text-muted">&mdash; Solicitado:</span> <span class="badge-solid badge-solid-slate" style="padding: 2px 7px;">{{ $solicitud->cantidad }}</span>
                                        <span class="text-muted">Entregado:</span> <span class="badge-solid badge-solid-green" style="padding: 2px 7px;">{{ $solicitud->cantidad_entregada }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td style="vertical-align: middle; font-size: 12.5px; color: #475569;">
                            {{ $primerItem->observacion_cierre ?: 'Sin observaciones' }}
                        </td>
                        <td style="text-align: center; vertical-align: middle;">
                            <a href="{{ route('generate.csv', ['num_seguimiento' => $num_seguimiento]) }}" class="btn-solid-blue btn-sm" style="text-decoration: none;" title="Descargar archivo CSV de este pedido">
                                <i class="fa fa-download"></i> CSV
                            </a>
                        </td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 35px 20px; color: #64748b;">
                        <i class="fa fa-info-circle fa-2x" style="margin-bottom: 10px; display: block; color: #94a3b8;"></i>
                        No se encontraron solicitudes registradas con los filtros seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script src="{{ asset('js/jquery.js') }}"></script>
<script src="{{ asset('adminlte/bower_components/select2/dist/js/select2.full.min.js') }}"></script>

<script>
$(document).ready(function () {
    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2').select2({ width: '100%' });
    }

    // Feedback al iniciar descarga de exportaciones
    $('.btn-export-trigger').on('click', function() {
        const toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true
        });
        toast.fire({
            icon: 'info',
            title: 'Generando reporte para descarga...'
        });
    });
});
</script>

@endsection