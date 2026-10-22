@extends('layouts.Almacen.Almacen')

@section('title', 'Historial de Solicitudes - Almacén')
@section('cabecera', 'HISTÓRICO DE SOLICITUDES DE ALMACÉN')

@section('content') 

<link rel="stylesheet" href="{{ asset('adminlte/bower_components/select2/dist/css/select2.min.css') }}">

<style>
    .card-filtro {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        border-top: 3px solid #00a65a;
        padding: 18px 20px;
        margin-bottom: 20px;
    }
    .card-export {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        border-top: 3px solid #3c8dbc;
        padding: 18px 20px;
        margin-bottom: 20px;
    }
    .badge-contador {
        background-color: #2c3e50;
        color: #ffffff;
        padding: 4px 10px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 13px;
    }
    .btn-action-export {
        font-weight: 600;
        text-transform: uppercase;
        border-radius: 4px;
        transition: all 0.2s ease;
    }
    .btn-action-export:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }
</style>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible" style="border-radius: 6px;">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h4><i class="icon fa fa-ban"></i> ¡Atención!</h4>
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible" style="border-radius: 6px;">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h4><i class="icon fa fa-check"></i> ¡Éxito!</h4>
        {{ session('success') }}
    </div>
@endif

<div class="row">
    <!-- PANEL 1: FILTROS DE CONSULTA -->
    <div class="col-md-6 col-sm-12">
        <div class="card-filtro">
            <h4 style="margin-top: 0; margin-bottom: 15px; font-weight: 600; color: #2c3e50;">
                <i class="fa fa-filter text-success"></i> FILTRAR HISTORIAL EN PANTALLA
            </h4>
            <form action="{{ route('almacen.Historial') }}" method="GET">
                <div class="row">
                    <div class="col-xs-12 col-sm-12 form-group">
                        <label for="despacho"><i class="fa fa-university"></i> Despacho / Juzgado:</label>
                        <select class="form-control select2" name="despacho" id="despacho" style="width: 100%;">
                            <option value="">-- TODOS LOS DESPACHOS --</option>
                            @foreach($despachos as $key => $value)
                                <option value="{{ $key }}" @selected((string)$despacho === (string)$key)>{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xs-12 col-sm-6 form-group">
                        <label for="anio"><i class="fa fa-calendar"></i> Año:</label>
                        <select class="form-control select2" name="anio" id="anio" style="width: 100%;">
                            <option value="">-- TODOS LOS AÑOS --</option>
                            @foreach($anios as $a)
                                <option value="{{ $a }}" @selected((string)$anio === (string)$a)>{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xs-12 col-sm-6 form-group">
                        <label for="mes"><i class="fa fa-calendar-o"></i> Mes:</label>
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
                        <button class="btn btn-success btn-block btn-action-export" type="submit">
                            <i class="fa fa-search"></i> BUSCAR REGISTROS
                        </button>
                    </div>
                    <div class="col-xs-6">
                        <a href="{{ route('almacen.Historial') }}" class="btn btn-default btn-block btn-action-export">
                            <i class="fa fa-refresh"></i> VER TODOS
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- PANEL 2: DESCARGAS EN EXCEL / CSV -->
    <div class="col-md-6 col-sm-12">
        <div class="card-export">
            <h4 style="margin-top: 0; margin-bottom: 15px; font-weight: 600; color: #2c3e50;">
                <i class="fa fa-file-excel-o text-primary"></i> DESCARGAR REPORTES EN EXCEL / CSV
            </h4>
            
            <form action="{{ route('almacen.solicitud.Historial.excel') }}" method="GET" id="formExportExcel">
                <div class="row">
                    <div class="col-xs-12 col-sm-5 form-group">
                        <label for="excel_anio"><i class="fa fa-calendar"></i> Seleccione Año:</label>
                        <select class="form-control select2" name="anio" id="excel_anio" style="width: 100%;">
                            <option value="">-- TODOS LOS AÑOS --</option>
                            @foreach($anios as $a)
                                <option value="{{ $a }}" @selected((string)$anio === (string)$a)>{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xs-12 col-sm-4 form-group">
                        <label for="excel_mes"><i class="fa fa-calendar-o"></i> Seleccione Mes:</label>
                        <select class="form-control select2" name="mes" id="excel_mes" style="width: 100%;">
                            <option value="">-- TODOS LOS MESES --</option>
                            @foreach($meses as $key => $value)
                                <option value="{{ $key }}" @selected((string)$mes === (string)$key)>{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xs-12 col-sm-3 form-group">
                        <label for="formato"><i class="fa fa-file-o"></i> Formato:</label>
                        <select class="form-control" name="formato" id="formato" style="border-radius: 4px;">
                            <option value="xlsx">Excel (.XLSX)</option>
                            <option value="csv">CSV (Rápido)</option>
                        </select>
                    </div>
                </div>

                <div class="row" style="margin-top: 5px;">
                    <div class="col-xs-12 col-sm-6" style="margin-bottom: 8px;">
                        <button type="submit" name="tipo_descarga" value="mes_anio" class="btn btn-primary btn-block btn-action-export" title="Descarga según el mes y año seleccionados arriba">
                            <i class="fa fa-download"></i> DESCARGAR POR MES / AÑO
                        </button>
                    </div>
                    <div class="col-xs-12 col-sm-6" style="margin-bottom: 8px;">
                        <button type="submit" name="tipo_descarga" value="anio" class="btn btn-info btn-block btn-action-export" onclick="$('#excel_mes').val('').trigger('change');" title="Descarga todas las solicitudes del año seleccionado">
                            <i class="fa fa-calendar-check-o"></i> DESCARGAR AÑO COMPLETO
                        </button>
                    </div>
                    <div class="col-xs-12" style="margin-top: 4px;">
                        <button type="submit" name="tipo_descarga" value="todo" class="btn btn-success btn-block btn-action-export" onclick="$('#excel_anio').val('').trigger('change'); $('#excel_mes').val('').trigger('change');" title="Descarga todo el histórico completo sin filtros">
                            <i class="fa fa-database"></i> DESCARGAR TODO EL HISTORIAL (TODOS LOS REGISTROS)
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- INFORMACIÓN DE FILTRO Y RESUMEN -->
<div class="row" style="margin-bottom: 12px;">
    <div class="col-xs-12">
        <span class="badge-contador">
            <i class="fa fa-list"></i> TOTAL REGISTROS: {{ $totalRegistros ?? 0 }}
        </span>
        @if(!empty($anio))
            <span class="label label-info" style="font-size: 12px; margin-left: 6px; padding: 4px 8px;">
                <i class="fa fa-calendar"></i> AÑO: {{ $anio }}
            </span>
        @endif
        @if(!empty($mes))
            <span class="label label-primary" style="font-size: 12px; margin-left: 6px; padding: 4px 8px;">
                <i class="fa fa-calendar-o"></i> MES: {{ $meses[$mes] ?? $mes }}
            </span>
        @endif
        @if(!empty($despacho))
            <span class="label label-default" style="font-size: 12px; margin-left: 6px; padding: 4px 8px;">
                <i class="fa fa-university"></i> DESPACHO SELECCIONADO
            </span>
        @endif
    </div>
</div>

<!-- TABLA DE HISTÓRICO -->
<div class="box box-solid" style="border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
    <div class="box-body" style="padding: 15px;">
        <div class="table-responsive">    
            <table id="table9" class="table table-hover table-striped table-bordered" style="vertical-align: middle;">
                <thead style="background-color: #2c3e50; color: #fff;">
                    <tr>
                        <th style="width: 110px; text-align: center;">CÓDIGO</th>
                        <th>DESPACHO / JUZGADO</th>
                        <th style="width: 140px; text-align: center;">N° SEGUIMIENTO</th>
                        <th>ELEMENTOS ENTREGADOS / SOLICITADOS</th>
                        <th>OBSERVACIÓN DE CIERRE</th>
                        <th style="width: 110px; text-align: center;">ACCIÓN</th>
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
                                <td style="text-align: center; vertical-align: middle; font-weight: bold;">
                                    <span class="label label-default" style="font-size: 12px;">{{ $id_despacho }}</span>
                                </td>
                                <td style="vertical-align: middle; font-weight: 600; color: #1e3a8a;">
                                    {{ $nombreDespacho }}
                                    @if($primerItem->circuito)
                                        <br><small class="text-muted"><i class="fa fa-map-marker"></i> Circuito: {{ $primerItem->circuito }}</small>
                                    @endif
                                </td>
                                <td style="text-align: center; vertical-align: middle;">
                                    <span class="label label-primary" style="font-size: 12px; letter-spacing: 0.5px;">
                                        {{ $num_seguimiento }}
                                    </span>
                                </td>
                                <td style="vertical-align: middle;">
                                    <ul style="margin: 0; padding-left: 18px;">
                                        @foreach($solicitudes as $solicitud)
                                            <li style="margin-bottom: 3px;">
                                                <strong>{{ $solicitud->elemento }}</strong> 
                                                <span class="text-muted">&mdash; Solicitado:</span> <span class="badge" style="background-color: #64748b;">{{ $solicitud->cantidad }}</span>
                                                <span class="text-muted">Entregado:</span> <span class="badge" style="background-color: #059669;">{{ $solicitud->cantidad_entregada }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td style="vertical-align: middle;">
                                    {{ $primerItem->observacion_cierre ?? 'SIN OBSERVACIÓN' }}
                                </td>
                                <td style="text-align: center; vertical-align: middle;">
                                    <a href="{{ route('generate.csv', ['num_seguimiento' => $num_seguimiento]) }}" class="btn btn-primary btn-sm btn-flat" title="Descargar CSV de este pedido">
                                        <i class="fa fa-download"></i> CSV
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="6" class="text-center" style="padding: 30px; color: #64748b;">
                                <i class="fa fa-info-circle fa-2x" style="margin-bottom: 10px; display: block; color: #94a3b8;"></i>
                                No se encontraron solicitudes registradas con los filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="{{ asset('js/jquery.js') }}"></script>
<script src="{{ asset('adminlte/bower_components/select2/dist/js/select2.full.min.js') }}"></script>

<script>
  $(function () {
    $('.select2').select2();
  });
</script>

@endsection