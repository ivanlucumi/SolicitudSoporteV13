@extends('layouts.oficinajudicial')

@section('title', 'Control de Ingreso - Oficina Judicial Archivo')

@push('style')
<style>
    .kpi-card {
        background: #ffffff;
        border-radius: 8px;
        padding: 14px 18px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        border-left: 4px solid #cbd5e1;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        min-height: 96px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.12);
    }
    .kpi-card.blue { border-left-color: #0284c7; }
    .kpi-card.amber { border-left-color: #f59e0b; }
    .kpi-card.emerald { border-left-color: #10b981; }
    .kpi-card.green { border-left-color: #16a34a; }
    .kpi-card.rose { border-left-color: #e11d48; }

    .signature-container {
        border: 2px dashed #94a3b8;
        border-radius: 8px;
        background-color: #ffffff;
        position: relative;
        height: 180px;
        width: 100%;
        touch-action: none;
    }
    .signature-canvas {
        width: 100%;
        height: 100%;
        display: block;
        cursor: crosshair;
    }
    .btn-toggle-check {
        font-weight: 700;
        border-radius: 4px;
        min-width: 65px;
    }

    /* Estandarización de contenedor AdminLTE para adaptarse a la pantalla */
    .box.box-danger {
        border-top: none !important;
        box-shadow: none !important;
        background: transparent !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .box.box-danger > .box-header { display: none !important; }
    .box.box-danger > .container-fluid { padding: 0 !important; }
    .content-wrapper {
        background-color: #f8fafc !important;
    }

    /* Adaptación perfecta al tamaño de pantalla sin desbordamiento */
    .responsive-container {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding: 0 5px 30px 5px;
        margin: 0;
        overflow-x: hidden;
    }
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 0;
    }
    .kpi-card {
        box-sizing: border-box;
    }
</style>
@endpush

@section('content')
<div class="responsive-container">
    <section class="content-header" style="padding: 10px 0 15px 0;">
        <div class="row align-items-center">
            <div class="col-md-7">
                @if(request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha'))
                    <h1 style="font-size: 24px; font-weight: 700; color: #003f75; margin: 0;">
                        <i class="fa fa-calendar-check-o text-warning"></i> Solicitudes Pendientes Por Asignar Fecha
                    </h1>
                    <p style="color: #64748b; margin-top: 5px; font-size: 14px;">
                        Relación de solicitudes radicadas por los despachos judiciales que esperan asignación de fecha de visita por parte de la Oficina Judicial / Archivo.
                    </p>
                @else
                    <h1 style="font-size: 24px; font-weight: 700; color: #0f172a; margin: 0;">
                        <i class="fa fa-shield text-primary"></i> Control de Ingreso y Seguridad - Archivo
                    </h1>
                    <p style="color: #64748b; margin-top: 5px; font-size: 14px;">
                        Control de acceso, implementos de seguridad, firmas digitales (PC o Celular) y retiro de expedientes.
                    </p>
                @endif
            </div>
            <div class="col-md-5 text-right" style="padding-top: 10px;">
                <a href="{{ route('oficinajudicial.solicitudexpedientes.historico') }}" class="btn btn-warning btn-lg" style="border-radius: 6px; font-weight: 700; margin-right: 8px; box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.3);">
                    <i class="fa fa-history"></i> Histórico de Expedientes
                </a>
                <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.excel', request()->query()) }}" class="btn btn-success btn-lg" style="border-radius: 6px; font-weight: 600; box-shadow: 0 4px 6px -1px rgba(22, 163, 74, 0.3);">
                    <i class="fa fa-file-excel-o"></i> Excel
                </a>
            </div>
        </div>
    </section>

    <section class="content" style="padding: 0;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" style="border-radius: 6px; border-left: 5px solid #16a34a;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-check"></i> ¡Operación Exitosa!</h4>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible" style="border-radius: 6px; border-left: 5px solid #dc2626;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-ban"></i> Error</h4>
                {{ session('error') }}
            </div>
        @endif

        <!-- TARJETAS MÉTRICAS DE HOY Y PENDIENTES DE ASIGNACIÓN -->
        <div class="row" style="margin-bottom: 20px;">
            <div class="col-md-2 col-sm-4 col-xs-6">
                <a href="{{ route('oficinajudicial.solicitudexpedientes.asignarFecha') }}" style="text-decoration: none; display: block;">
                    <div class="kpi-card" style="border-left-color: #003f75; background: {{ (request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha')) ? '#eff6ff' : '#ffffff' }}; cursor: pointer;">
                        <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #003f75;">Por Asignar Fecha</span>
                        <h3 style="font-size: 26px; font-weight: 800; color: #003f75; margin: 4px 0 0 0;">
                            {{ $stats['sin_fecha'] ?? 0 }}
                            @if(($stats['sin_fecha'] ?? 0) > 0)
                                <span class="badge" style="background-color: #d97706; font-size: 11px; vertical-align: middle; padding: 2px 7px;">Pendientes</span>
                            @endif
                        </h3>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="kpi-card blue">
                    <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b;">Total Hoy</span>
                    <h3 style="font-size: 26px; font-weight: 800; color: #0284c7; margin: 4px 0 0 0;">{{ $stats['total_hoy'] }}</h3>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="kpi-card amber">
                    <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b;">Programadas Hoy</span>
                    <h3 style="font-size: 26px; font-weight: 800; color: #f59e0b; margin: 4px 0 0 0;">{{ $stats['solicitados'] }}</h3>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="kpi-card emerald">
                    <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b;">En Sala Actualmente</span>
                    <h3 style="font-size: 26px; font-weight: 800; color: #10b981; margin: 4px 0 0 0;">{{ $stats['en_sala'] }}</h3>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="kpi-card green">
                    <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b;">Finalizados / Salida</span>
                    <h3 style="font-size: 26px; font-weight: 800; color: #16a34a; margin: 4px 0 0 0;">{{ $stats['finalizados'] }}</h3>
                </div>
            </div>
            <div class="col-md-2 col-sm-4 col-xs-6">
                <div class="kpi-card rose">
                    <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b;">No Asistieron</span>
                    <h3 style="font-size: 26px; font-weight: 800; color: #e11d48; margin: 4px 0 0 0;">{{ $stats['no_asistio'] }}</h3>
                </div>
            </div>
        </div>

        <!-- FILTROS Y BÚSQUEDA -->
        <div class="box box-default" style="border-top: 3px solid #003f75; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-bottom: 20px;">
            <div class="box-body" style="padding: 18px;">
                <form method="GET" action="{{ (request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha')) ? route('oficinajudicial.solicitudexpedientes.asignarFecha') : route('oficinajudicial.solicitudexpedientes.oficina.control') }}">
                    @if(request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha'))
                        <input type="hidden" name="sin_fecha" value="1">
                    @endif
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <label style="font-size: 12px; font-weight: 600; color: #475569;">Fecha:</label>
                            <div class="input-group">
                                <input type="date" name="fecha" class="form-control" value="{{ $fechaFiltro }}" style="border-radius: 4px 0 0 4px;">
                                <span class="input-group-btn">
                                    <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.control', ['fecha' => \Carbon\Carbon::today()->toDateString()]) }}" class="btn btn-default" title="Ver Hoy" style="font-size: 12px; font-weight: 600;">Hoy</a>
                                    <a href="{{ route('oficinajudicial.solicitudexpedientes.asignarFecha') }}" class="btn {{ (request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha')) ? 'btn-primary' : 'btn-default' }}" title="Ver Solicitudes sin fecha asignada" style="font-size: 12px; font-weight: 700; {{ (request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha')) ? 'background-color: #003f75; color: #ffffff; border-color: #003f75;' : '' }}">Sin Fecha</a>
                                    <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.control', ['ver_todos' => 1]) }}" class="btn btn-default" title="Ver Todas las fechas" style="font-size: 12px;">Todos</a>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <label style="font-size: 12px; font-weight: 600; color: #475569;">Sede:</label>
                            <select name="sede" class="form-control" style="border-radius: 4px;">
                                <option value="">-- Todas las sedes --</option>
                                @foreach($sedes as $s)
                                    <option value="{{ $s }}" {{ request('sede') == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <label style="font-size: 12px; font-weight: 600; color: #475569;">Estado:</label>
                            <select name="estado" class="form-control" style="border-radius: 4px;">
                                <option value="">-- Todos --</option>
                                <option value="SOLICITADO" {{ request('estado') == 'SOLICITADO' ? 'selected' : '' }}>SOLICITADO</option>
                                <option value="EN_SALA" {{ request('estado') == 'EN_SALA' ? 'selected' : '' }}>EN SALA / INGRESÓ</option>
                                <option value="FINALIZADO" {{ request('estado') == 'FINALIZADO' ? 'selected' : '' }}>FINALIZADO</option>
                                <option value="NO_ASISTIO" {{ request('estado') == 'NO_ASISTIO' ? 'selected' : '' }}>NO ASISTIÓ</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label style="font-size: 12px; font-weight: 600; color: #475569;">Buscar:</label>
                            <input type="text" name="buscar" class="form-control" placeholder="Juzgado, Cédula, Empleado, Radicación..." value="{{ request('buscar') }}" style="border-radius: 4px;">
                        </div>
                        <div class="col-md-2 col-sm-12 text-right" style="margin-top: 24px;">
                            <button type="submit" class="btn btn-primary" style="border-radius: 4px; font-weight: 600;">
                                <i class="fa fa-filter"></i> Filtrar
                            </button>
                            <a href="{{ (request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha')) ? route('oficinajudicial.solicitudexpedientes.asignarFecha') : route('oficinajudicial.solicitudexpedientes.oficina.control') }}" class="btn btn-default" style="border-radius: 4px;">
                                <i class="fa fa-refresh"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @php
            $pendientes = $solicitudes->filter(function($sol) {
                return in_array($sol->estado, ['SOLICITADO', 'EN_SALA']);
            })->sortBy([
                ['fecha_ingreso', 'asc'],
                ['created_at', 'asc'],
            ]);
            $realizadas = $solicitudes->filter(function($sol) {
                return in_array($sol->estado, ['FINALIZADO', 'NO_ASISTIO']);
            })->sortByDesc('fecha_ingreso');
        @endphp

        <!-- ========================================== -->
        <!-- TABLA 1: SOLICITUDES PENDIENTES / EN SALA -->
        <!-- ========================================== -->
        <div class="box box-warning" style="border-top: 3px solid {{ (request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha')) ? '#003f75' : '#f59e0b' }}; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; width: 100%; margin-bottom: 25px;">
            <div class="box-header with-border" style="background-color: #ffffff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center;">
                <h3 class="box-title" style="font-weight: 700; color: #0f172a; font-size: 16px; margin: 0;">
                    @if(request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha'))
                        <i class="fa fa-shield" style="color: #003f75;"></i> Solicitudes Pendientes de Asignar Fecha ({{ $pendientes->count() }})
                    @else
                        <i class="fa fa-clock-o text-yellow"></i> Solicitudes Pendientes / En Sala (Ordenadas Cronológicamente)
                    @endif
                </h3>
                <span class="badge" style="background-color: {{ (request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha')) ? '#003f75' : '#f59e0b' }}; font-size: 12px; padding: 5px 12px; border-radius: 12px;">
                    {{ $pendientes->count() }} Pendientes
                </span>
            </div>
            <div class="box-body no-padding table-responsive">
                <table class="table table-hover table-striped" style="margin-bottom: 0; width: 100%;">
                    <thead style="background-color: #0f172a; color: #ffffff;">
                        <tr>
                            <th style="padding: 12px 10px; font-size: 12px;">Sede / Código</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Fechas (Solicitud / Visita)</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Despacho / Juzgado</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Funcionario Visitante</th>
                            <th style="padding: 12px 10px; font-size: 12px; text-align: center;">Seguridad OFJ</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Entrada / Salida</th>
                            <th style="padding: 12px 10px; font-size: 12px; text-align: center;">Expedientes</th>
                            <th style="padding: 12px 10px; font-size: 12px; text-align: center;">Estado</th>
                            <th style="padding: 12px 10px; font-size: 12px; text-align: right;">Acciones de Control</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendientes as $sol)
                            <tr style="vertical-align: middle;">
                                <td style="padding: 12px 10px;">
                                    <span class="label" style="background-color: #334155; font-size: 11px; padding: 3px 6px; border-radius: 4px;">
                                        {{ $sol->sede }}
                                    </span><br>
                                    <strong style="color: #003f75; font-size: 13px;">{{ $sol->codigo_solicitud }}</strong>
                                </td>
                                <td style="padding: 12px 10px; white-space: nowrap;">
                                    <div style="font-size: 11px; margin-bottom: 3px;" title="Fecha en que se radicó la solicitud en el sistema">
                                        <i class="fa fa-calendar-plus-o text-primary"></i> <span class="text-muted">Rad.:</span> <strong>{{ $sol->created_at ? $sol->created_at->format('d/m/Y H:i') : '-' }}</strong>
                                    </div>
                                    @if($sol->fecha_ingreso)
                                        <div style="font-size: 12px; font-weight: 700; color: #0f172a;" title="Fecha programada para la visita a la sede">
                                            <i class="fa fa-calendar-check-o text-success"></i> <span class="text-muted" style="font-weight: 600;">Visita:</span> {{ $sol->fecha_ingreso->format('d/m/Y') }}
                                            @if(!$sol->firmasCompletadas())
                                                <button type="button" class="btn btn-xs btn-link" onclick="abrirModalAsignarFechaPorId({{ $sol->id }});" title="Modificar o reprogramar fecha" style="padding: 0 4px; color: #003f75;">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        <div style="margin-top: 3px;">
                                            <span class="label label-warning" style="background-color: #d97706; font-size: 11px; padding: 3px 6px; border-radius: 4px;">
                                                <i class="fa fa-clock-o"></i> Sin Fecha Asignada
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px;">
                                    <strong style="color: #1e293b; font-size: 13px;">{{ $sol->juzgado }}</strong><br>
                                    <small class="text-muted"><i class="fa fa-envelope-o"></i> {{ $sol->email_usuario }}</small>
                                </td>
                                <td style="padding: 12px 10px;">
                                    <strong style="color: #0f172a;">{{ $sol->nombre_empleado }}</strong><br>
                                    <small class="text-muted"><i class="fa fa-id-card-o"></i> C.C. {{ $sol->cedula_empleado }}</small>
                                </td>
                                <td style="padding: 12px 10px; text-align: center; font-size: 11px;">
                                    @if($sol->estado != 'SOLICITADO' && $sol->estado != 'NO_ASISTIO')
                                        <span title="Guantes" class="label {{ $sol->guantes == 'SI' ? 'label-success' : 'label-danger' }}">G: {{ $sol->guantes }}</span>
                                        <span title="Tapabocas" class="label {{ $sol->tapabocas == 'SI' ? 'label-success' : 'label-danger' }}">T: {{ $sol->tapabocas }}</span>
                                        <span title="Escalera" class="label {{ $sol->escalera == 'SI' ? 'label-success' : 'label-danger' }}">E: {{ $sol->escalera }}</span>
                                        @if($sol->motivo_no_implementos)
                                            <div style="margin-top: 4px; font-size: 10px; color: #dc2626;" title="{{ $sol->motivo_no_implementos }}">
                                                <i class="fa fa-exclamation-triangle"></i> Observación
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-muted">Pendiente</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px; font-size: 12px; white-space: nowrap;">
                                    @if($sol->hora_entrada)
                                        <span style="color: #16a34a; font-weight: 600;">
                                            <i class="fa fa-arrow-down"></i> Ent: {{ $sol->hora_entrada }}
                                        </span>
                                        @if($sol->firma_entrada) <i class="fa fa-pencil text-success" title="Firma de entrada capturada"></i> @endif
                                        <br>
                                    @endif
                                    @if($sol->hora_salida)
                                        <span style="color: #0284c7; font-weight: 600;">
                                            <i class="fa fa-arrow-up"></i> Sal: {{ $sol->hora_salida }}
                                        </span>
                                        @if($sol->firma_salida) <i class="fa fa-pencil text-primary" title="Firma de salida capturada"></i> @endif
                                    @elseif($sol->hora_entrada)
                                        <span class="label label-primary" style="font-size: 10px;">En Sala</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px; text-align: center;">
                                    <button type="button" class="btn btn-xs btn-default btn-ver-exp" onclick="verExpedientesModalPorId({{ $sol->id }});" style="font-weight: 700; border-radius: 4px;">
                                        <i class="fa fa-folder-open text-warning"></i> {{ $sol->expedientes->count() }} exp.
                                    </button>
                                </td>
                                <td style="padding: 12px 10px; text-align: center;">
                                    {!! $sol->estado_badge !!}
                                </td>
                                <td style="padding: 12px 10px; text-align: right; white-space: nowrap;">
                                    <script type="application/json" id="solicitud-data-{{ $sol->id }}">
                                    {!! json_encode([
                                        'id' => $sol->id,
                                        'codigo' => $sol->codigo_solicitud,
                                        'empleado' => $sol->nombre_empleado,
                                        'cedula' => $sol->cedula_empleado,
                                        'juzgado' => $sol->juzgado,
                                        'email' => $sol->email_usuario,
                                        'sede' => $sol->sede,
                                        'fecha_ingreso' => $sol->fecha_ingreso ? $sol->fecha_ingreso->toDateString() : '',
                                        'fecha_fmt' => $sol->fecha_ingreso ? $sol->fecha_ingreso->format('d/m/Y') : '',
                                        'guantes' => $sol->guantes,
                                        'tapabocas' => $sol->tapabocas,
                                        'escalera' => $sol->escalera,
                                        'motivo' => $sol->motivo_no_implementos ?? '',
                                        'url_firma' => $sol->url_firma,
                                        'hora_entrada' => $sol->hora_entrada,
                                        'expedientes' => $sol->expedientes
                                    ]) !!}
                                    </script>

                                    @if(empty($sol->fecha_ingreso) && !$sol->firmasCompletadas())
                                        <button type="button" class="btn btn-sm" onclick="abrirModalAsignarFechaPorId({{ $sol->id }});" style="background-color: #003f75; color: #ffffff; font-weight: 700; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,63,117,0.3); margin-right: 4px;">
                                            <i class="fa fa-calendar-plus-o"></i> Asignar Fecha
                                        </button>
                                    @elseif($sol->estado == 'SOLICITADO')
                                        <button type="button" class="btn btn-sm btn-default" onclick="abrirModalAsignarFechaPorId({{ $sol->id }});" title="Reprogramar fecha de asistencia" style="border-radius: 4px; color: #003f75; margin-right: 4px;">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                        <div class="btn-group" style="vertical-align: middle;">
                                            <button type="button" class="btn btn-sm btn-success btn-abrir-entrada" onclick="abrirModalEntradaPorId({{ $sol->id }});" data-id="{{ $sol->id }}" style="border-radius: 4px 0 0 4px; font-weight: 600;">
                                                <i class="fa fa-sign-in"></i> Registrar Entrada
                                            </button>
                                            <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.entrada', $sol->token_firma ?: $sol->id) }}" class="btn btn-sm btn-success" title="Registrar Entrada en pantalla completa" style="border-radius: 0 4px 4px 0; border-left: 1px solid rgba(255,255,255,0.3);">
                                                <i class="fa fa-external-link"></i>
                                            </a>
                                        </div>
                                    @elseif($sol->estado == 'EN_SALA')
                                        <div class="btn-group" style="vertical-align: middle;">
                                            <button type="button" class="btn btn-sm btn-primary btn-abrir-salida" onclick="abrirModalSalidaPorId({{ $sol->id }});" data-id="{{ $sol->id }}" style="border-radius: 4px 0 0 4px; font-weight: 600;">
                                                <i class="fa fa-sign-out"></i> Registrar Salida
                                            </button>
                                            <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.salida', $sol->token_firma ?: $sol->id) }}" class="btn btn-sm btn-primary" title="Registrar Salida en pantalla completa" style="border-radius: 0 4px 4px 0; border-left: 1px solid rgba(255,255,255,0.3);">
                                                <i class="fa fa-external-link"></i>
                                            </a>
                                        </div>
                                    @endif

                                    <a href="{{ route('oficinajudicial.solicitudexpedientes.pdf', $sol->id) }}" target="_blank" class="btn btn-sm btn-danger" title="Imprimir Formato FSP004" style="border-radius: 4px;">
                                        <i class="fa fa-print"></i> PDF
                                    </a>
                                    <a href="{{ route('oficinajudicial.solicitudexpedientes.show', $sol->id) }}" class="btn btn-sm btn-default" title="Ver Detalle" style="border-radius: 4px;">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center" style="padding: 30px; color: #94a3b8;">
                                    @if(request('sin_fecha') == '1' || request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha'))
                                        <i class="fa fa-check-circle fa-2x" style="margin-bottom: 8px; display: block; color: #16a34a;"></i>
                                        <p style="font-size: 15px; font-weight: 700; margin: 0; color: #003f75;">¡Al día! No hay solicitudes pendientes de asignar fecha.</p>
                                        <p style="font-size: 13px; color: #64748b; margin-top: 4px;">Todas las solicitudes radicadas por los despachos ya cuentan con su fecha de visita programada.</p>
                                    @else
                                        <i class="fa fa-clock-o fa-2x" style="margin-bottom: 8px; display: block; color: #f59e0b;"></i>
                                        <p style="font-size: 14px; font-weight: 600; margin: 0;">No hay solicitudes pendientes o en sala para los filtros seleccionados.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($solicitudes->hasPages())
                <div class="box-footer clearfix" style="background-color: #ffffff; border-top: 1px solid #f1f5f9; padding: 15px;">
                    <div class="pull-right">
                        {{ $solicitudes->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>

        @if(request('sin_fecha') != '1' && !request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha'))
        <!-- ========================================== -->
        <!-- SEPARADOR HR DE DIFERENCIA                -->
        <!-- ========================================== -->
        <div style="margin: 40px 0 35px 0; position: relative; text-align: center;">
            <hr style="border: 0; height: 2px; background: linear-gradient(to right, #cbd5e1, #16a34a, #cbd5e1); margin: 0;">
            <span style="position: absolute; top: -14px; left: 50%; transform: translateX(-50%); background: #f8fafc; padding: 2px 24px; font-weight: 800; font-size: 12px; color: #0f172a; text-transform: uppercase; letter-spacing: 0.8px; border: 1px solid #cbd5e1; border-radius: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.06);">
                <i class="fa fa-check-circle text-green"></i> Solicitudes Realizadas / Finalizadas
            </span>
        </div>

        <!-- ========================================== -->
        <!-- TABLA 2: SOLICITUDES REALIZADAS / FINALIZADAS -->
        <!-- ========================================== -->
        <div class="box box-success" style="border-top: 3px solid #16a34a; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; width: 100%; margin-bottom: 25px;">
            <div class="box-header with-border" style="background-color: #ffffff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center;">
                <h3 class="box-title" style="font-weight: 700; color: #0f172a; font-size: 16px; margin: 0;">
                    <i class="fa fa-check-circle text-green"></i> Solicitudes Realizadas / Atendidas
                </h3>
                <span class="badge" style="background-color: #16a34a; font-size: 12px; padding: 5px 12px; border-radius: 12px;">
                    {{ $realizadas->count() }} Realizadas
                </span>
            </div>
            <div class="box-body no-padding table-responsive">
                <table class="table table-hover table-striped" style="margin-bottom: 0; width: 100%;">
                    <thead style="background-color: #0f172a; color: #ffffff;">
                        <tr>
                            <th style="padding: 12px 10px; font-size: 12px;">Sede / Código</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Fechas (Solicitud / Visita)</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Despacho / Juzgado</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Funcionario Visitante</th>
                            <th style="padding: 12px 10px; font-size: 12px; text-align: center;">Seguridad OFJ</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Entrada / Salida</th>
                            <th style="padding: 12px 10px; font-size: 12px; text-align: center;">Expedientes</th>
                            <th style="padding: 12px 10px; font-size: 12px; text-align: center;">Estado</th>
                            <th style="padding: 12px 10px; font-size: 12px; text-align: right;">Acciones de Control</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($realizadas as $sol)
                            <tr style="vertical-align: middle;">
                                <td style="padding: 12px 10px;">
                                    <span class="label" style="background-color: #334155; font-size: 11px; padding: 3px 6px; border-radius: 4px;">
                                        {{ $sol->sede }}
                                    </span><br>
                                    <strong style="color: #0284c7; font-size: 13px;">{{ $sol->codigo_solicitud }}</strong>
                                </td>
                                <td style="padding: 12px 10px; white-space: nowrap;">
                                    <div style="font-size: 11px; margin-bottom: 3px;" title="Fecha en que se radicó la solicitud en el sistema">
                                        <i class="fa fa-calendar-plus-o text-primary"></i> <span class="text-muted">Rad.:</span> <strong>{{ $sol->created_at ? $sol->created_at->format('d/m/Y H:i') : '-' }}</strong>
                                    </div>
                                    <div style="font-size: 12px; font-weight: 700; color: #0f172a;" title="Fecha en que se realizó la visita a la sede">
                                        <i class="fa fa-calendar-check-o text-green"></i> <span class="text-muted" style="font-weight: 600;">Visita:</span> {{ $sol->fecha_ingreso ? $sol->fecha_ingreso->format('d/m/Y') : '-' }}
                                    </div>
                                </td>
                                <td style="padding: 12px 10px;">
                                    <strong style="color: #1e293b; font-size: 13px;">{{ $sol->juzgado }}</strong><br>
                                    <small class="text-muted"><i class="fa fa-envelope-o"></i> {{ $sol->email_usuario }}</small>
                                </td>
                                <td style="padding: 12px 10px;">
                                    <strong style="color: #0f172a;">{{ $sol->nombre_empleado }}</strong><br>
                                    <small class="text-muted"><i class="fa fa-id-card-o"></i> C.C. {{ $sol->cedula_empleado }}</small>
                                </td>
                                <td style="padding: 12px 10px; text-align: center; font-size: 11px;">
                                    @if($sol->estado != 'SOLICITADO' && $sol->estado != 'NO_ASISTIO')
                                        <span title="Guantes" class="label {{ $sol->guantes == 'SI' ? 'label-success' : 'label-danger' }}">G: {{ $sol->guantes }}</span>
                                        <span title="Tapabocas" class="label {{ $sol->tapabocas == 'SI' ? 'label-success' : 'label-danger' }}">T: {{ $sol->tapabocas }}</span>
                                        <span title="Escalera" class="label {{ $sol->escalera == 'SI' ? 'label-success' : 'label-danger' }}">E: {{ $sol->escalera }}</span>
                                        @if($sol->motivo_no_implementos)
                                            <div style="margin-top: 4px; font-size: 10px; color: #dc2626;" title="{{ $sol->motivo_no_implementos }}">
                                                <i class="fa fa-exclamation-triangle"></i> Observación
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-muted">No Aplica</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px; font-size: 12px; white-space: nowrap;">
                                    @if($sol->hora_entrada)
                                        <span style="color: #16a34a; font-weight: 600;">
                                            <i class="fa fa-arrow-down"></i> Ent: {{ $sol->hora_entrada }}
                                        </span>
                                        @if($sol->firma_entrada) <i class="fa fa-pencil text-success" title="Firma de entrada capturada"></i> @endif
                                        <br>
                                    @endif
                                    @if($sol->hora_salida)
                                        <span style="color: #0284c7; font-weight: 600;">
                                            <i class="fa fa-arrow-up"></i> Sal: {{ $sol->hora_salida }}
                                        </span>
                                        @if($sol->firma_salida) <i class="fa fa-pencil text-primary" title="Firma de salida capturada"></i> @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px; text-align: center;">
                                    <button type="button" class="btn btn-xs btn-default btn-ver-exp" onclick="verExpedientesModalPorId({{ $sol->id }});" style="font-weight: 700; border-radius: 4px;">
                                        <i class="fa fa-folder-open text-warning"></i> {{ $sol->expedientes->count() }} exp.
                                    </button>
                                </td>
                                <td style="padding: 12px 10px; text-align: center;">
                                    {!! $sol->estado_badge !!}
                                </td>
                                <td style="padding: 12px 10px; text-align: right; white-space: nowrap;">
                                    <script type="application/json" id="solicitud-data-{{ $sol->id }}">
                                    {!! json_encode([
                                        'id' => $sol->id,
                                        'codigo' => $sol->codigo_solicitud,
                                        'empleado' => $sol->nombre_empleado,
                                        'cedula' => $sol->cedula_empleado,
                                        'juzgado' => $sol->juzgado,
                                        'email' => $sol->email_usuario,
                                        'sede' => $sol->sede,
                                        'fecha_ingreso' => $sol->fecha_ingreso ? $sol->fecha_ingreso->toDateString() : '',
                                        'fecha_fmt' => $sol->fecha_ingreso ? $sol->fecha_ingreso->format('d/m/Y') : '',
                                        'guantes' => $sol->guantes,
                                        'tapabocas' => $sol->tapabocas,
                                        'escalera' => $sol->escalera,
                                        'motivo' => $sol->motivo_no_implementos ?? '',
                                        'url_firma' => $sol->url_firma,
                                        'hora_entrada' => $sol->hora_entrada,
                                        'expedientes' => $sol->expedientes
                                    ]) !!}
                                    </script>

                                    @if($sol->estado == 'NO_ASISTIO')
                                        <button type="button" class="btn btn-sm" onclick="abrirModalAsignarFechaPorId({{ $sol->id }});" title="Reprogramar nueva fecha de visita y notificar al despacho" style="background-color: #003f75; color: #ffffff; font-weight: 700; border-radius: 4px; margin-right: 4px;">
                                            <i class="fa fa-calendar-plus-o"></i> Reprogramar
                                        </button>
                                    @elseif($sol->estado == 'FINALIZADO')
                                        <span class="label label-success" style="font-size: 11px; padding: 5px 8px; border-radius: 4px; display: inline-block; vertical-align: middle; margin-right: 4px;" title="Visita concluida con todas sus firmas y cerrada">
                                            <i class="fa fa-lock"></i> Finalizado
                                        </span>
                                    @endif

                                    <a href="{{ route('oficinajudicial.solicitudexpedientes.pdf', $sol->id) }}" target="_blank" class="btn btn-sm btn-danger" title="Imprimir Formato FSP004" style="border-radius: 4px;">
                                        <i class="fa fa-print"></i> PDF
                                    </a>
                                    <a href="{{ route('oficinajudicial.solicitudexpedientes.show', $sol->id) }}" class="btn btn-sm btn-default" title="Ver Detalle" style="border-radius: 4px;">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center" style="padding: 30px; color: #94a3b8;">
                                    <i class="fa fa-folder-open-o fa-2x" style="margin-bottom: 8px; display: block; color: #cbd5e1;"></i>
                                    <p style="font-size: 14px; font-weight: 600; margin: 0;">No hay solicitudes realizadas o finalizadas para los filtros seleccionados.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($solicitudes->hasPages())
                <div class="box-footer clearfix" style="background-color: #ffffff; border-top: 1px solid #f1f5f9; padding: 15px;">
                    <div class="pull-right">
                        {{ $solicitudes->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
        @endif
    </section>
</div>

<!-- ============================================================== -->
<!-- MODAL 1: REGISTRAR ENTRADA + IMPLEMENTOS + EXPEDIENTES + FIRMA -->
<!-- ============================================================== -->
<div class="modal fade" id="modalEntrada" tabindex="-1" role="dialog" aria-labelledby="modalEntradaLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
            <form id="formRegistrarEntrada" method="POST" onsubmit="return guardarEntrada(event);">
                @csrf
                <div class="modal-header" style="background-color: #0f172a; color: #ffffff; padding: 15px 20px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.8;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="modalEntradaLabel" style="font-weight: 700;">
                        <i class="fa fa-sign-in text-success"></i> Control de Entrada y Seguridad - Archivo
                    </h4>
                </div>
                <div class="modal-body" style="padding: 20px; background-color: #f8fafc; max-height: calc(100vh - 200px); overflow-y: auto;">
                    <input type="hidden" id="entrada_solicitud_id" name="solicitud_id">

                    <!-- Info Resumen -->
                    <div class="alert alert-info" style="background-color: #e0f2fe; border-color: #bae6fd; color: #0369a1; border-radius: 6px; padding: 12px;">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Código:</strong> <span id="lbl_entrada_codigo"></span><br>
                                <strong>Despacho:</strong> <span id="lbl_entrada_juzgado"></span>
                            </div>
                            <div class="col-md-4">
                                <strong>Empleado Visitante:</strong> <span id="lbl_entrada_empleado"></span><br>
                                <strong>Cédula:</strong> <span id="lbl_entrada_cedula"></span>
                            </div>
                            <div class="col-md-4">
                                <strong>Responsable OFJ:</strong> <span id="lbl_entrada_ofj" style="font-weight: 700; color: #0369a1;">{{ mb_strtoupper(trim((auth()->user()->name ?? '') . ' ' . (auth()->user()->lastname ?? ''))) }}</span><br>
                                <small class="text-muted"><i class="fa fa-check-circle text-success"></i> Asignado automáticamente</small>
                            </div>
                        </div>
                    </div>

                    <!-- OPCIÓN DE ENLACE DE FIRMA MÓVIL / CELULAR -->
                    <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 10px 14px; margin-bottom: 15px;">
                        <div class="row align-items-center">
                            <div class="col-md-8 col-sm-7">
                                <strong style="color: #166534; font-size: 13px;">
                                    <i class="fa fa-mobile fa-lg"></i> Enlace para firmar en Celular o PC:
                                </strong>
                                <input type="text" id="modalLinkFirmaEntrada" class="form-control input-sm" style="margin-top: 4px;" readonly>
                            </div>
                            <div class="col-md-4 col-sm-5 text-right" style="margin-top: 18px;">
                                <button type="button" class="btn btn-default btn-sm" onclick="copiarLinkFirmaModal();" title="Copiar Link">
                                    <i class="fa fa-copy"></i> Copiar
                                </button>
                                <a id="btnWhatsappModal" href="#" target="_blank" class="btn btn-success btn-sm" title="Enviar por WhatsApp">
                                    <i class="fa fa-whatsapp"></i> WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN: IMPLEMENTOS DE SEGURIDAD (EDITABLES) -->
                    <div class="box box-solid" style="border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 15px;">
                        <div class="box-header with-border" style="background-color: #f1f5f9; padding: 10px 15px;">
                            <h4 style="margin: 0; font-size: 14px; font-weight: 700; color: #0f172a;">
                                <i class="fa fa-check-square-o text-primary"></i> Control de Implementos de Seguridad (Marcar SI / NO)
                            </h4>
                        </div>
                        <div class="box-body" style="padding: 15px;">
                            <div class="row text-center">
                                <div class="col-md-4 col-sm-4">
                                    <label style="display: block; font-weight: 700; color: #1e293b; margin-bottom: 8px;">1. Guantes <span class="text-danger">*</span>:</label>
                                    <div class="btn-group" data-toggle="buttons">
                                        <label class="btn btn-default btn-toggle-check active" id="btn-guantes-si">
                                            <input type="radio" name="guantes" value="SI" checked onchange="verificarImplementos();"> SI
                                        </label>
                                        <label class="btn btn-default btn-toggle-check" id="btn-guantes-no">
                                            <input type="radio" name="guantes" value="NO" onchange="verificarImplementos();"> NO
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4">
                                    <label style="display: block; font-weight: 700; color: #1e293b; margin-bottom: 8px;">2. Tapabocas <span class="text-danger">*</span>:</label>
                                    <div class="btn-group" data-toggle="buttons">
                                        <label class="btn btn-default btn-toggle-check active" id="btn-tapabocas-si">
                                            <input type="radio" name="tapabocas" value="SI" checked onchange="verificarImplementos();"> SI
                                        </label>
                                        <label class="btn btn-default btn-toggle-check" id="btn-tapabocas-no">
                                            <input type="radio" name="tapabocas" value="NO" onchange="verificarImplementos();"> NO
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4">
                                    <label style="display: block; font-weight: 700; color: #1e293b; margin-bottom: 8px;">3. Escalera <span class="text-danger">*</span>:</label>
                                    <div class="btn-group" data-toggle="buttons">
                                        <label class="btn btn-default btn-toggle-check active" id="btn-escalera-si">
                                            <input type="radio" name="escalera" value="SI" checked onchange="verificarImplementos();"> SI
                                        </label>
                                        <label class="btn btn-default btn-toggle-check" id="btn-escalera-no">
                                            <input type="radio" name="escalera" value="NO" onchange="verificarImplementos();"> NO
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row" id="divMotivoImplementos" style="margin-top: 15px; display: none;">
                                <div class="col-md-12">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label style="font-weight: 700; color: #b91c1c;">
                                            <i class="fa fa-exclamation-triangle"></i> Motivo por el cual no usa los implementos de seguridad / Observaciones <span class="text-danger">*</span>:
                                        </label>
                                        <textarea name="motivo_no_implementos" id="motivo_no_implementos" class="form-control" rows="2" placeholder="Especifique detalladamente el motivo..." style="text-transform: uppercase;"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN: EXPEDIENTES SOLICITADOS (MARCAR CUÁLES SE LLEVA Y OBSERVACIÓN SI SOLO LLEVA UNO) -->
                    <div class="box box-solid" style="border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 15px;">
                        <div class="box-header with-border" style="background-color: #f1f5f9; padding: 10px 15px;">
                            <h4 style="margin: 0; font-size: 14px; font-weight: 700; color: #0f172a;">
                                <i class="fa fa-folder-open text-warning"></i> Control de Retiro de Expedientes
                            </h4>
                            <small class="text-muted">Si solicitó varios expedientes y solo se lleva uno, desmarque los que no retira y escriba la observación.</small>
                        </div>
                        <div class="box-body no-padding table-responsive">
                            <table class="table table-bordered table-striped" style="margin-bottom: 0; font-size: 12px;">
                                <thead style="background-color: #334155; color: #ffffff;">
                                    <tr>
                                        <th style="width: 35px; text-align: center;">Item</th>
                                        <th style="width: 190px;">Radicación (23 Dígitos)</th>
                                        <th>Demandante / Demandado</th>
                                        <th style="width: 130px; text-align: center;">¿Se Entrega?</th>
                                        <th>Observación (Ej: Solo lleva este exp.)</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyExpedientesEntrega">
                                    <!-- Dinámico con JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- HORA DE ENTRADA Y OBSERVACIONES -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-weight: 700; color: #1e293b;">Hora de Entrada <span class="text-danger">*</span>:</label>
                                <input type="time" name="hora_entrada" id="hora_entrada" class="form-control input-lg" required style="font-weight: 700; font-size: 16px;">
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label style="font-weight: 600; color: #475569;">Observaciones Generales:</label>
                                <input type="text" name="observaciones" id="observaciones_entrada" class="form-control input-lg" placeholder="Observaciones adicionales..." style="text-transform: uppercase;">
                            </div>
                        </div>
                    </div>

                    <!-- FIRMA DIGITAL DE ENTRADA (CANVAS) -->
                    <div class="form-group" style="margin-top: 10px;">
                        <label style="font-weight: 700; color: #1e293b; display: flex; justify-content: space-between; align-items: center;">
                            <span><i class="fa fa-pencil"></i> Firma Digital del Funcionario que Ingresa <span class="text-danger">*</span>:</span>
                            <button type="button" class="btn btn-xs btn-default text-danger" onclick="limpiarFirmaEntrada();">
                                <i class="fa fa-eraser"></i> Limpiar Firma
                            </button>
                        </label>
                        <div class="signature-container" id="container-pad-entrada">
                            <canvas id="canvas-firma-entrada" class="signature-canvas"></canvas>
                        </div>
                        <small class="text-muted" style="margin-top: 4px; display: block;">
                            <i class="fa fa-info-circle"></i> Firme con el dedo en pantallas táctiles o con el mouse.
                        </small>
                        <input type="hidden" name="firma_entrada" id="firma_entrada">
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #ffffff; padding: 15px 20px;">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <button type="submit" id="btnGuardarEntrada" class="btn btn-success" style="font-weight: 700; padding: 8px 24px;">
                        <i class="fa fa-check"></i> Confirmar y Registrar Entrada
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 2: REGISTRAR SALIDA + FIRMA DIGITAL -->
<!-- ============================================================== -->
<div class="modal fade" id="modalSalida" tabindex="-1" role="dialog" aria-labelledby="modalSalidaLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
            <form id="formRegistrarSalida" method="POST" onsubmit="return guardarSalida(event);">
                @csrf
                <div class="modal-header" style="background-color: #0f172a; color: #ffffff; padding: 15px 20px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.8;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="modalSalidaLabel" style="font-weight: 700;">
                        <i class="fa fa-sign-out text-primary"></i> Registro de Salida de Archivo
                    </h4>
                </div>
                <div class="modal-body" style="padding: 20px; background-color: #f8fafc;">
                    <input type="hidden" id="salida_solicitud_id" name="solicitud_id">

                    <div class="alert alert-info" style="background-color: #e0f2fe; border-color: #bae6fd; color: #0369a1; border-radius: 6px; padding: 12px;">
                        <strong>Código:</strong> <span id="lbl_salida_codigo"></span><br>
                        <strong>Empleado:</strong> <span id="lbl_salida_empleado"></span><br>
                        <strong>Hora de Entrada Registrada:</strong> <span id="lbl_salida_hora_entrada" style="font-weight: 700; color: #16a34a;"></span>
                    </div>

                    <!-- OPCIÓN DE ENLACE DE FIRMA MÓVIL / CELULAR PARA SALIDA -->
                    <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 10px 14px; margin-bottom: 15px;">
                        <div class="row align-items-center">
                            <div class="col-xs-8">
                                <strong style="color: #166534; font-size: 12px;">
                                    <i class="fa fa-mobile fa-lg"></i> Firmar Salida en Celular o PC:
                                </strong>
                                <input type="text" id="modalLinkFirmaSalida" class="form-control input-sm" style="margin-top: 4px;" readonly>
                            </div>
                            <div class="col-xs-4 text-right" style="margin-top: 18px;">
                                <button type="button" class="btn btn-default btn-sm" onclick="copiarLinkFirmaSalida();">
                                    <i class="fa fa-copy"></i> Copiar
                                </button>
                                <a id="btnWhatsappModalSalida" href="#" target="_blank" class="btn btn-success btn-sm">
                                    <i class="fa fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label style="font-weight: 700; color: #1e293b;">Hora de Salida <span class="text-danger">*</span>:</label>
                                <input type="time" name="hora_salida" id="hora_salida" class="form-control input-lg" required style="font-weight: 700; font-size: 16px;">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="form-group">
                                <label style="font-weight: 600; color: #475569;">Observaciones de Salida:</label>
                                <input type="text" name="observaciones" id="observaciones_salida" class="form-control input-lg" placeholder="Opcional..." style="text-transform: uppercase;">
                            </div>
                        </div>
                    </div>

                    <!-- FIRMA DIGITAL DE SALIDA -->
                    <div class="form-group" style="margin-top: 10px;">
                        <label style="font-weight: 700; color: #1e293b; display: flex; justify-content: space-between; align-items: center;">
                            <span><i class="fa fa-pencil"></i> Firma Digital del Funcionario al Salir <span class="text-danger">*</span>:</span>
                            <button type="button" class="btn btn-xs btn-default text-danger" onclick="limpiarFirmaSalida();">
                                <i class="fa fa-eraser"></i> Limpiar Firma
                            </button>
                        </label>
                        <div class="signature-container" id="container-pad-salida">
                            <canvas id="canvas-firma-salida" class="signature-canvas"></canvas>
                        </div>
                        <input type="hidden" name="firma_salida" id="firma_salida">
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #ffffff; padding: 15px 20px;">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <button type="submit" id="btnGuardarSalida" class="btn btn-primary" style="font-weight: 700; padding: 8px 24px;">
                        <i class="fa fa-check"></i> Finalizar Visita y Registrar Salida
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 3: VER EXPEDIENTES SOLICITADOS -->
<!-- ============================================================== -->
<div class="modal fade" id="modalExpedientes" tabindex="-1" role="dialog" aria-labelledby="modalExpedientesLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
            <div class="modal-header" style="background-color: #0f172a; color: #ffffff; padding: 15px 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalExpedientesLabel" style="font-weight: 700;">
                    <i class="fa fa-folder-open text-warning"></i> Expedientes Solicitados: <span id="lbl_modal_exp_codigo"></span>
                </h4>
            </div>
            <div class="modal-body no-padding table-responsive" style="max-height: 450px;">
                <p style="padding: 12px 15px; margin: 0; background-color: #f8fafc; font-weight: 600; color: #475569;" id="lbl_modal_exp_juzgado"></p>
                <table class="table table-bordered table-striped" style="margin-bottom: 0;">
                    <thead style="background-color: #334155; color: #ffffff;">
                        <tr>
                            <th style="width: 40px; text-align: center;">Item</th>
                            <th>Radicación (23 Dígitos)</th>
                            <th>Demandante</th>
                            <th>Demandado</th>
                            <th style="text-align: center;">¿Se Llevó?</th>
                            <th>Observaciones Retiro</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyModalExpedientes"></tbody>
                </table>
            </div>
            <div class="modal-footer" style="background-color: #f8fafc; padding: 12px 20px;">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL 4: ASIGNAR / REPROGRAMAR FECHA DE INGRESO -->
<!-- ============================================================== -->
<div class="modal fade" id="modalAsignarFecha" tabindex="-1" role="dialog" aria-labelledby="modalAsignarFechaLabel">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            <div class="modal-header" style="background-color: #003f75; color: #ffffff; padding: 15px 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.85;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalAsignarFechaLabel" style="font-weight: 700; color: #ffffff;">
                    <i class="fa fa-calendar-check-o"></i> Asignar Fecha de Ingreso: <span id="lbl_asignar_codigo"></span>
                </h4>
            </div>
            <form id="formAsignarFecha" method="POST" onsubmit="return guardarAsignarFecha(event);">
                @csrf
                <input type="hidden" id="asignar_solicitud_id" name="solicitud_id">

                <div class="modal-body" style="padding: 20px;">
                    <!-- RESUMEN DE LA SOLICITUD -->
                    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 14px 16px; margin-bottom: 20px;">
                        <div class="row">
                            <div class="col-xs-6" style="margin-bottom: 8px;">
                                <small class="text-muted" style="display: block; font-weight: 600; text-transform: uppercase; font-size: 10px;">Despacho / Juzgado</small>
                                <strong id="lbl_asignar_juzgado" style="color: #0f172a; font-size: 13px;">-</strong>
                            </div>
                            <div class="col-xs-6" style="margin-bottom: 8px;">
                                <small class="text-muted" style="display: block; font-weight: 600; text-transform: uppercase; font-size: 10px;">Sede Archivo</small>
                                <span class="label" id="lbl_asignar_sede" style="background-color: #003f75; color: #ffffff; font-size: 11px;">-</span>
                            </div>
                            <div class="col-xs-6">
                                <small class="text-muted" style="display: block; font-weight: 600; text-transform: uppercase; font-size: 10px;">Funcionario que Asistirá</small>
                                <span id="lbl_asignar_empleado" style="font-weight: 600; color: #334155;">-</span>
                            </div>
                            <div class="col-xs-6">
                                <small class="text-muted" style="display: block; font-weight: 600; text-transform: uppercase; font-size: 10px;">Correo Destinatario</small>
                                <span id="lbl_asignar_email" style="font-size: 12px; color: #0284c7; word-break: break-all;"><i class="fa fa-envelope-o"></i> -</span>
                            </div>
                        </div>
                    </div>

                    <!-- CAMPO DE FECHA -->
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label for="asignar_fecha_ingreso" style="font-weight: 700; color: #0f172a; font-size: 13px;">
                            <i class="fa fa-calendar text-primary"></i> Fecha Asignada para la Visita <span class="text-danger">*</span>:
                        </label>
                        <input type="date" name="fecha_ingreso" id="asignar_fecha_ingreso" class="form-control input-lg" required min="{{ date('Y-m-d') }}" style="font-weight: 700; font-size: 16px; border: 2px solid #003f75; border-radius: 6px;">
                        <small class="text-muted" style="display: block; margin-top: 5px;">
                            Seleccione el día hábil en que el funcionario del juzgado podrá acudir a la sede asignada.
                        </small>
                    </div>

                    <!-- OBSERVACIONES / INSTRUCCIONES ADICIONALES -->
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label for="asignar_observaciones" style="font-weight: 600; color: #334155;">
                            Instrucciones u Observaciones para el Despacho (Opcional):
                        </label>
                        <textarea name="observaciones_programacion" id="asignar_observaciones" class="form-control" rows="3" placeholder="Ej: Presentarse en horario de 8:00 AM a 12:00 M. Preguntar por el encargado del bloque C." style="resize: vertical; text-transform: uppercase; border-radius: 6px;"></textarea>
                    </div>

                    <!-- NOTA DE CONFIRMACIÓN POR CORREO -->
                    <div style="background-color: #eff6ff; border-left: 4px solid #003f75; padding: 12px 14px; border-radius: 4px;">
                        <div style="display: flex; align-items: flex-start;">
                            <i class="fa fa-paper-plane" style="color: #003f75; font-size: 16px; margin-right: 10px; margin-top: 2px;"></i>
                            <div style="font-size: 12px; color: #1e3a8a; line-height: 1.45;">
                                <strong>Envío automático de correo:</strong> Al confirmar la fecha, se despachará de forma inmediata una confirmación electrónica al correo institucional del despacho (<span id="lbl_asignar_email_nota" style="font-weight: 700; text-decoration: underline;"></span>) indicando la fecha autorizada y los requisitos obligatorios de ingreso.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 20px;">
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="font-weight: 600; border-radius: 4px;">Cancelar</button>
                    <button type="submit" id="btnConfirmarAsignarFecha" class="btn" style="background-color: #003f75; color: #ffffff; font-weight: 700; padding: 8px 22px; border-radius: 4px; box-shadow: 0 2px 6px rgba(0,63,117,0.3);">
                        <i class="fa fa-calendar-check-o"></i> Asignar Fecha y Notificar Despacho
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    let padEntrada = null;
    let padSalida = null;

    function initSignaturePads() {
        const canvasEntrada = document.getElementById('canvas-firma-entrada');
        if (canvasEntrada) {
            function resizeEntrada() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvasEntrada.width = canvasEntrada.offsetWidth * ratio;
                canvasEntrada.height = canvasEntrada.offsetHeight * ratio;
                canvasEntrada.getContext("2d").scale(ratio, ratio);
                if (padEntrada) padEntrada.clear();
            }
            window.addEventListener("resize", resizeEntrada);
            resizeEntrada();
            padEntrada = new SignaturePad(canvasEntrada, {
                backgroundColor: 'rgba(255, 255, 255, 1)'
            });
        }

        const canvasSalida = document.getElementById('canvas-firma-salida');
        if (canvasSalida) {
            function resizeSalida() {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvasSalida.width = canvasSalida.offsetWidth * ratio;
                canvasSalida.height = canvasSalida.offsetHeight * ratio;
                canvasSalida.getContext("2d").scale(ratio, ratio);
                if (padSalida) padSalida.clear();
            }
            window.addEventListener("resize", resizeSalida);
            resizeSalida();
            padSalida = new SignaturePad(canvasSalida, {
                backgroundColor: 'rgba(255, 255, 255, 1)'
            });
        }
    }

    function limpiarFirmaEntrada() {
        if (padEntrada) padEntrada.clear();
    }

    function limpiarFirmaSalida() {
        if (padSalida) padSalida.clear();
    }

    function verificarImplementos() {
        const g = document.querySelector('input[name="guantes"]:checked')?.value || 'SI';
        const t = document.querySelector('input[name="tapabocas"]:checked')?.value || 'SI';
        const e = document.querySelector('input[name="escalera"]:checked')?.value || 'SI';

        const divMotivo = document.getElementById('divMotivoImplementos');
        const txtMotivo = document.getElementById('motivo_no_implementos');

        if (g === 'NO' || t === 'NO' || e === 'NO') {
            divMotivo.style.display = 'block';
            txtMotivo.required = true;
        } else {
            divMotivo.style.display = 'none';
            txtMotivo.required = false;
        }
    }

    function horaActual() {
        const d = new Date();
        const hh = String(d.getHours()).padStart(2, '0');
        const mm = String(d.getMinutes()).padStart(2, '0');
        return `${hh}:${mm}`;
    }

    function obtenerDatosSolicitud(id) {
        const el = document.getElementById('solicitud-data-' + id);
        if (!el) {
            console.error('Elemento solicitud-data-' + id + ' no encontrado');
            return null;
        }
        try {
            return JSON.parse(el.textContent);
        } catch (e) {
            console.error('Error al parsear datos de la solicitud ' + id, e);
            return null;
        }
    }

    function abrirModalEntradaPorId(id) {
        const d = obtenerDatosSolicitud(id);
        if (!d) {
            window.location.href = '/solicitudExpedientes/oficina/' + id + '/registrar-entrada';
            return;
        }
        abrirModalEntrada(d.id, d.codigo, d.empleado, d.cedula, d.juzgado, d.expedientes, d.guantes, d.tapabocas, d.escalera, d.motivo, d.url_firma);
    }

    function abrirModalSalidaPorId(id) {
        const d = obtenerDatosSolicitud(id);
        if (!d) {
            window.location.href = '/solicitudExpedientes/oficina/' + id + '/registrar-salida';
            return;
        }
        abrirModalSalida(d.id, d.codigo, d.empleado, d.hora_entrada, d.url_firma);
    }

    function verExpedientesModalPorId(id) {
        const d = obtenerDatosSolicitud(id);
        if (!d) return;
        verExpedientesModal(d.expedientes, d.codigo, d.juzgado);
    }

    function abrirModalEntrada(id, codigo, empleado, cedula, juzgado, expedientes, guantes, tapabocas, escalera, motivo, urlFirma) {
        document.getElementById('entrada_solicitud_id').value = id;
        document.getElementById('lbl_entrada_codigo').textContent = codigo;
        document.getElementById('lbl_entrada_empleado').textContent = empleado;
        document.getElementById('lbl_entrada_cedula').textContent = cedula;
        document.getElementById('lbl_entrada_juzgado').textContent = juzgado;
        document.getElementById('hora_entrada').value = horaActual();

        // Configurar enlace de firma móvil
        document.getElementById('modalLinkFirmaEntrada').value = urlFirma;
        const btnW = document.getElementById('btnWhatsappModal');
        if (btnW) {
            btnW.href = `https://api.whatsapp.com/send?text=${encodeURIComponent('Por favor realice su firma digital de visita en: ' + urlFirma)}`;
        }

        // Cargar implementos previos si existen
        const valG = (guantes === 'NO') ? 'NO' : 'SI';
        const valT = (tapabocas === 'NO') ? 'NO' : 'SI';
        const valE = (escalera === 'NO') ? 'NO' : 'SI';

        if (window.$) {
            $('input[name="guantes"][value="' + valG + '"]').prop('checked', true).closest('label').addClass('active btn-primary').siblings().removeClass('active btn-primary');
            $('input[name="tapabocas"][value="' + valT + '"]').prop('checked', true).closest('label').addClass('active btn-primary').siblings().removeClass('active btn-primary');
            $('input[name="escalera"][value="' + valE + '"]').prop('checked', true).closest('label').addClass('active btn-primary').siblings().removeClass('active btn-primary');
        } else {
            const radG = document.querySelector('input[name="guantes"][value="' + valG + '"]');
            if (radG) radG.checked = true;
            const radT = document.querySelector('input[name="tapabocas"][value="' + valT + '"]');
            if (radT) radT.checked = true;
            const radE = document.querySelector('input[name="escalera"][value="' + valE + '"]');
            if (radE) radE.checked = true;
        }

        document.getElementById('motivo_no_implementos').value = motivo || '';
        verificarImplementos();

        // Poblar tabla de expedientes para marcar cuáles se llevan
        const tbody = document.getElementById('tbodyExpedientesEntrega');
        tbody.innerHTML = '';
        if (expedientes && expedientes.length > 0) {
            expedientes.forEach(exp => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td style="text-align: center; font-weight: 700;">${exp.item}</td>
                    <td><strong style="color: #0284c7; font-family: monospace;">${exp.radicacion}</strong></td>
                    <td>Dte: ${exp.demandante || '-'}<br>Ddo: ${exp.demandado || '-'}</td>
                    <td style="text-align: center;">
                        <label style="cursor: pointer;">
                            <input type="checkbox" name="expedientes_entrega[${exp.id}][entregado]" value="1" ${exp.entregado !== 'NO' ? 'checked' : ''} style="transform: scale(1.3); margin-right: 5px;">
                            <span style="font-weight: 700; color: #16a34a;">LLEVA</span>
                        </label>
                    </td>
                    <td>
                        <input type="text" name="expedientes_entrega[${exp.id}][observaciones]" class="form-control input-sm" placeholder="Ej: Solo lleva este exp. / No ubicado" value="${exp.observaciones || ''}" style="text-transform: uppercase;">
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        $('#modalEntrada').modal('show');
        setTimeout(() => {
            if (padEntrada) {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                const c = document.getElementById('canvas-firma-entrada');
                c.width = c.offsetWidth * ratio;
                c.height = c.offsetHeight * ratio;
                c.getContext("2d").scale(ratio, ratio);
                padEntrada.clear();
            }
        }, 300);
    }

    function copiarLinkFirmaModal() {
        const link = document.getElementById('modalLinkFirmaEntrada');
        link.select();
        document.execCommand('copy');
        alert('¡Enlace de firma copiado! Puede enviarlo por WhatsApp o chat.');
    }

    function copiarLinkFirmaSalida() {
        const link = document.getElementById('modalLinkFirmaSalida');
        link.select();
        document.execCommand('copy');
        alert('¡Enlace copiado!');
    }

    function guardarEntrada(e) {
        e.preventDefault();

        if (!padEntrada || padEntrada.isEmpty()) {
            alert('Debe capturar la firma digital del empleado antes de registrar el ingreso.');
            return false;
        }

        const g = document.querySelector('input[name="guantes"]:checked')?.value || 'SI';
        const t = document.querySelector('input[name="tapabocas"]:checked')?.value || 'SI';
        const esc = document.querySelector('input[name="escalera"]:checked')?.value || 'SI';
        const motivo = document.getElementById('motivo_no_implementos').value.trim();

        if ((g === 'NO' || t === 'NO' || esc === 'NO') && motivo === '') {
            alert('Debe indicar el motivo por el cual no usa los implementos de seguridad requeridos.');
            document.getElementById('motivo_no_implementos').focus();
            return false;
        }

        const id = document.getElementById('entrada_solicitud_id').value;
        const firmaBase64 = padEntrada.toDataURL('image/png');
        document.getElementById('firma_entrada').value = firmaBase64;

        const btn = document.getElementById('btnGuardarEntrada');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Registrando...';

        const formData = new FormData(document.getElementById('formRegistrarEntrada'));

        fetch(`/solicitudExpedientes/oficina/${id}/registrar-entrada`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('¡Entrada registrada con éxito!');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'No fue posible registrar la entrada.'));
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-check"></i> Confirmar y Registrar Entrada';
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error de conexión al registrar la entrada.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-check"></i> Confirmar y Registrar Entrada';
        });

        return false;
    }

    function abrirModalSalida(id, codigo, empleado, horaEntrada, urlFirma) {
        document.getElementById('salida_solicitud_id').value = id;
        document.getElementById('lbl_salida_codigo').textContent = codigo;
        document.getElementById('lbl_salida_empleado').textContent = empleado;
        document.getElementById('lbl_salida_hora_entrada').textContent = horaEntrada || 'Registrada';
        document.getElementById('hora_salida').value = horaActual();

        document.getElementById('modalLinkFirmaSalida').value = urlFirma;
        document.getElementById('btnWhatsappModalSalida').href = `https://api.whatsapp.com/send?text=${encodeURIComponent('Por favor realice su firma digital de salida en: ' + urlFirma)}`;

        $('#modalSalida').modal('show');
        setTimeout(() => {
            if (padSalida) {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                const c = document.getElementById('canvas-firma-salida');
                c.width = c.offsetWidth * ratio;
                c.height = c.offsetHeight * ratio;
                c.getContext("2d").scale(ratio, ratio);
                padSalida.clear();
            }
        }, 300);
    }

    function guardarSalida(e) {
        e.preventDefault();

        if (!padSalida || padSalida.isEmpty()) {
            alert('Debe capturar la firma digital del empleado antes de finalizar la visita.');
            return false;
        }

        const id = document.getElementById('salida_solicitud_id').value;
        const firmaBase64 = padSalida.toDataURL('image/png');
        document.getElementById('firma_salida').value = firmaBase64;

        const btn = document.getElementById('btnGuardarSalida');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Finalizando...';

        const formData = new FormData(document.getElementById('formRegistrarSalida'));

        fetch(`/solicitudExpedientes/oficina/${id}/registrar-salida`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('¡Salida registrada y visita finalizada con éxito!');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'No fue posible registrar la salida.'));
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-check"></i> Finalizar Visita y Registrar Salida';
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error de conexión al registrar la salida.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-check"></i> Finalizar Visita y Registrar Salida';
        });

        return false;
    }

    function verExpedientesModal(expedientes, codigo, juzgado) {
        document.getElementById('lbl_modal_exp_codigo').textContent = codigo;
        document.getElementById('lbl_modal_exp_juzgado').textContent = 'Despacho: ' + juzgado;
        const tbody = document.getElementById('tbodyModalExpedientes');
        tbody.innerHTML = '';

        if (!expedientes || expedientes.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No hay expedientes detallados.</td></tr>';
        } else {
            expedientes.forEach(exp => {
                const tr = document.createElement('tr');
                const badgeEntrega = exp.entregado === 'SI' 
                    ? '<span class="label label-success">LLEVADO</span>' 
                    : '<span class="label label-danger">NO RETIRADO</span>';

                tr.innerHTML = `
                    <td style="text-align: center; font-weight: 700;">${exp.item}</td>
                    <td><strong style="color: #0284c7; font-family: monospace; font-size: 13px;">${exp.radicacion}</strong></td>
                    <td>${exp.demandante || '-'}</td>
                    <td>${exp.demandado || '-'}</td>
                    <td style="text-align: center;">${badgeEntrega}</td>
                    <td><span style="color: #b91c1c; font-weight: 600;">${exp.observaciones || '-'}</span></td>
                `;
                tbody.appendChild(tr);
            });
        }

        $('#modalExpedientes').modal('show');
    }

    function abrirModalAsignarFechaPorId(id) {
        const d = obtenerDatosSolicitud(id);
        if (!d) {
            console.error('No se pudieron obtener datos de la solicitud', id);
            return;
        }

        document.getElementById('asignar_solicitud_id').value = d.id;
        document.getElementById('lbl_asignar_codigo').textContent = d.codigo || ('#' + d.id);
        document.getElementById('lbl_asignar_juzgado').textContent = d.juzgado || '-';
        document.getElementById('lbl_asignar_sede').textContent = d.sede || 'ARCHIVO';
        document.getElementById('lbl_asignar_empleado').textContent = d.empleado ? `${d.empleado} (${d.cedula || ''})` : '-';
        document.getElementById('lbl_asignar_email').innerHTML = `<i class="fa fa-envelope-o"></i> ${d.email || '-'}`;
        document.getElementById('lbl_asignar_email_nota').textContent = d.email || 'correo del despacho';

        // Pre-cargar fecha si ya tenía una asignada
        const inputFecha = document.getElementById('asignar_fecha_ingreso');
        if (d.fecha_ingreso) {
            inputFecha.value = d.fecha_ingreso;
        } else {
            // Sugerir fecha actual
            const hoy = new Date();
            const yyyy = hoy.getFullYear();
            const mm = String(hoy.getMonth() + 1).padStart(2, '0');
            const dd = String(hoy.getDate()).padStart(2, '0');
            inputFecha.value = `${yyyy}-${mm}-${dd}`;
        }

        document.getElementById('asignar_observaciones').value = '';

        const btn = document.getElementById('btnConfirmarAsignarFecha');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-calendar-check-o"></i> Asignar Fecha y Notificar Despacho';

        $('#modalAsignarFecha').modal('show');
    }

    function guardarAsignarFecha(e) {
        e.preventDefault();
        const id = document.getElementById('asignar_solicitud_id').value;
        const fecha = document.getElementById('asignar_fecha_ingreso').value;

        if (!fecha) {
            alert('Por favor ingrese la fecha de ingreso para la solicitud.');
            document.getElementById('asignar_fecha_ingreso').focus();
            return false;
        }

        const btn = document.getElementById('btnConfirmarAsignarFecha');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Asignando y notificando por correo...';

        const formData = new FormData(document.getElementById('formAsignarFecha'));

        fetch(`/archivo/central/solicitud/${id}/asignar-fecha`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message || '¡Fecha asignada correctamente! Se ha enviado confirmación al correo del despacho.');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'No fue posible asignar la fecha.'));
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-calendar-check-o"></i> Asignar Fecha y Notificar Despacho';
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error de conexión al asignar la fecha. La página se recargará para verificar los cambios.');
            location.reload();
        });

        return false;
    }

    if (window.$) {
        $(document).on('click', '.btn-abrir-entrada', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            if (id) abrirModalEntradaPorId(id);
        });

        $(document).on('click', '.btn-abrir-salida', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            if (id) abrirModalSalidaPorId(id);
        });

        $(document).on('click', '.btn-abrir-asignar-fecha', function(e) {
            e.preventDefault();
            const id = $(this).data('id');
            if (id) abrirModalAsignarFechaPorId(id);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        initSignaturePads();
    });
</script>
@endpush
