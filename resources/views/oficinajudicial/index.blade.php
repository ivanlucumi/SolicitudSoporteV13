@extends('layouts.oficinajudicial')

@section('title', 'Oficina Judicial - Panel de Control y Archivo')
@section('cabecera', 'Oficina Judicial / Archivo Central')

@push('style')
<style>
    .ofj-hero {
        background: linear-gradient(135deg, #1e40af 0%, #0369a1 50%, #0284c7 100%);
        color: #ffffff;
        border-radius: 12px;
        padding: 24px 28px;
        margin-bottom: 25px;
        box-shadow: 0 10px 25px -5px rgba(2, 132, 199, 0.35);
        position: relative;
        overflow: hidden;
    }
    .ofj-hero::after {
        content: '\f19c';
        font-family: FontAwesome;
        position: absolute;
        right: 25px;
        bottom: -20px;
        font-size: 160px;
        color: rgba(255, 255, 255, 0.05);
        pointer-events: none;
    }
    .ofj-hero h2 {
        margin: 0 0 8px 0;
        font-weight: 800;
        font-size: 26px;
        letter-spacing: -0.5px;
    }
    .ofj-hero p {
        margin: 0;
        font-size: 14px;
        color: #cbd5e1;
    }
    .ofj-hero .badge-rol {
        display: inline-block;
        background: rgba(14, 165, 233, 0.25);
        border: 1px solid rgba(14, 165, 233, 0.5);
        color: #38bdf8;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-left: 8px;
        text-transform: uppercase;
    }
    .kpi-box {
        background: #ffffff;
        border-radius: 10px;
        padding: 18px 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.06);
        border: 1px solid #e2e8f0;
        border-top: 4px solid #cbd5e1;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .kpi-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px -2px rgba(0,0,0,0.1);
    }
    .kpi-box.primary { border-top-color: #0284c7; }
    .kpi-box.warning { border-top-color: #f59e0b; }
    .kpi-box.success { border-top-color: #10b981; }
    .kpi-box.danger  { border-top-color: #ef4444; }
    .kpi-box.info    { border-top-color: #6366f1; }

    .kpi-content .kpi-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .kpi-content .kpi-value {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1;
    }
    .kpi-icon {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .kpi-icon.primary { background: #e0f2fe; color: #0284c7; }
    .kpi-icon.warning { background: #fef3c7; color: #d97706; }
    .kpi-icon.success { background: #dcfce7; color: #16a34a; }
    .kpi-icon.danger  { background: #fee2e2; color: #dc2626; }
    .kpi-icon.info    { background: #e0e7ff; color: #4f46e5; }

    .action-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        padding: 24px;
        margin-bottom: 25px;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 240px;
    }
    .action-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -4px rgba(0,0,0,0.12);
        border-color: #93c5fd;
    }
    .action-card .card-icon {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
    }
    .action-card.card-blue .card-icon { background: #e0f2fe; color: #0284c7; }
    .action-card.card-green .card-icon { background: #dcfce7; color: #16a34a; }
    .action-card.card-amber .card-icon { background: #fef3c7; color: #d97706; }
    .action-card.card-purple .card-icon { background: #ede9fe; color: #7c3aed; }

    .action-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 8px 0;
    }
    .action-card p {
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 18px;
    }
    .badge-tag {
        display: inline-block;
        font-size: 10px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 4px;
        background: #f1f5f9;
        color: #475569;
        margin-right: 4px;
        margin-bottom: 8px;
    }
    .section-title {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .section-title i {
        color: #0284c7;
    }
    .table-custom {
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.06);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    .table-custom thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        padding: 12px 14px;
    }
    .table-custom tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        font-size: 13px;
        border-top: 1px solid #f1f5f9;
    }

    /* Resetear contenedor de AdminLTE para adaptarse a la pantalla */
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

    .ofj-container {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding: 0 5px 30px 5px;
        margin: 0;
        overflow-x: hidden;
    }
</style>
@endpush

@section('content')
<div class="ofj-container">

    <!-- ALERTA DE SESIÓN SI EXISTE -->
    @if(session('message-error'))
        <div class="alert alert-danger alert-dismissible" style="border-radius: 8px;">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h4><i class="icon fa fa-ban"></i> Aviso</h4>
            {{ session('message-error') }}
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" style="border-radius: 8px;">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h4><i class="icon fa fa-check"></i> Éxito</h4>
            {{ session('success') }}
        </div>
    @endif

    <!-- BANNER DE BIENVENIDA -->
    <div class="ofj-hero">
        <div class="row" style="position: relative; z-index: 2;">
            <div class="col-md-7 col-sm-12">
                <h2>
                    <i class="fa fa-university text-aqua"></i> Módulo Central de Oficina Judicial
                    <span class="badge-rol"><i class="fa fa-shield"></i> Rol 29 • Archivo Central</span>
                </h2>
                <p style="color: #e0f2fe; margin-top: 5px; font-size: 14px;">
                    Bienvenido(a), <strong>{{ auth()->user()->name }} {{ auth()->user()->lastname }}</strong>. 
                    Panel independiente para el control de acceso, registro biométrico/firma, supervisión de Elementos de Protección Personal (EPP) y auditoría de expedientes solicitados por despachos judiciales.
                </p>
                <div style="margin-top: 14px; font-size: 12px; color: #bae6fd;">
                    <span><i class="fa fa-calendar"></i> {{ ucfirst(\Carbon\Carbon::today()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY')) }}</span>
                    <span style="margin-left: 15px;"><i class="fa fa-clock-o"></i> <span id="relojVivo">{{ \Carbon\Carbon::now()->format('h:i:s A') }}</span></span>
                    <span style="margin-left: 15px;"><i class="fa fa-envelope"></i> {{ auth()->user()->email }}</span>
                </div>
            </div>
            <div class="col-md-5 col-sm-12 text-right" style="margin-top: 12px;">
                <div style="display: flex; gap: 8px; justify-content: flex-end; flex-wrap: wrap;">
                    <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.control') }}" class="btn btn-success" style="border-radius: 6px; font-weight: 700; padding: 10px 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.15);">
                        <i class="fa fa-shield"></i> Control de Entrada en Sala
                    </a>
                    <a href="{{ route('oficinajudicial.solicitudexpedientes.historico') }}" class="btn btn-primary" style="border-radius: 6px; font-weight: 700; padding: 10px 16px; background-color: #0369a1; border-color: #0284c7; box-shadow: 0 4px 6px rgba(0,0,0,0.15);">
                        <i class="fa fa-history"></i> Histórico de Expedientes
                    </a>
                    <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.excel') }}" class="btn btn-default" style="border-radius: 6px; font-weight: 700; padding: 10px 14px; background: #ffffff; color: #0f172a;" title="Descargar Reporte Oficial Consolidado">
                        <i class="fa fa-file-excel-o text-green"></i> Excel
                    </a>
                    <a href="{{ route('oficinajudicial.solicitudexpedientes.usuario.create') }}" class="btn btn-default" style="border-radius: 6px; font-weight: 700; padding: 10px 14px; background: #ffffff; color: #0f172a;" title="Nueva Solicitud Especial">
                        <i class="fa fa-plus text-primary"></i> Nueva Solicitud
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- TARJETAS DE INDICADORES (KPIS) -->
    <div class="row">
        <div class="col-lg-3 col-sm-6">
            <div class="kpi-box primary">
                <div class="kpi-content">
                    <div class="kpi-label">Programadas Hoy</div>
                    <div class="kpi-value">{{ $totalHoy }}</div>
                </div>
                <div class="kpi-icon primary">
                    <i class="fa fa-calendar-check-o"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="kpi-box warning">
                <div class="kpi-content">
                    <div class="kpi-label">Pendientes / En Espera</div>
                    <div class="kpi-value">{{ $pendientesHoy }}</div>
                </div>
                <div class="kpi-icon warning">
                    <i class="fa fa-clock-o"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6">
            <div class="kpi-box info">
                <div class="kpi-content">
                    <div class="kpi-label">En Sala Ahora</div>
                    <div class="kpi-value">{{ $enSalaHoy }}</div>
                </div>
                <div class="kpi-icon info">
                    <i class="fa fa-sign-in"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6">
            <div class="kpi-box success">
                <div class="kpi-content">
                    <div class="kpi-label">Finalizadas Hoy</div>
                    <div class="kpi-value">{{ $finalizadosHoy }}</div>
                </div>
                <div class="kpi-icon success">
                    <i class="fa fa-check-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6">
            <div class="kpi-box danger">
                <div class="kpi-content">
                    <div class="kpi-label">No Asistió</div>
                    <div class="kpi-value">{{ $noAsistioHoy }}</div>
                </div>
                <div class="kpi-icon danger">
                    <i class="fa fa-times-circle"></i>
                </div>
            </div>
        </div>
    </div>


    <!-- TABLA DE SOLICITUDES PROGRAMADAS PARA HOY -->
    <div class="row" style="margin-top: 10px;">
        <div class="col-md-12">
            <div class="table-custom">
                <div style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #ffffff;">
                    <div>
                        <h4 style="margin: 0; font-weight: 700; color: #0f172a; font-size: 16px;">
                            <i class="fa fa-calendar-check-o text-green"></i> Solicitudes Programadas para Hoy ({{ \Carbon\Carbon::today()->format('d/m/Y') }})
                        </h4>
                        <span style="font-size: 12px; color: #64748b;">Listado de visitas agendadas para el día de hoy con sus estados en tiempo real</span>
                    </div>
                    <div>
                        <span class="badge" style="background-color: #0284c7; padding: 6px 12px; font-size: 12px;">{{ $solicitudesHoy->count() }} Solicitudes</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover" style="margin-bottom: 0;">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Fechas (Radicación / Visita)</th>
                                <th>Despacho / Juzgado</th>
                                <th>Funcionario Asistente</th>
                                <th>Cédula</th>
                                <th>Hora Ingreso</th>
                                <th>Sede</th>
                                <th>Expedientes</th>
                                <th>Elementos EPP</th>
                                <th>Estado</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($solicitudesHoy as $sol)
                                <tr>
                                    <td>
                                        <strong style="color: #0284c7; font-size: 13px;">{{ $sol->codigo_solicitud }}</strong>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <div style="font-size: 11px; margin-bottom: 2px;" title="Fecha en que se radicó la solicitud en el sistema">
                                            <i class="fa fa-calendar-plus-o text-primary"></i> <span class="text-muted">Rad.:</span> <strong>{{ $sol->created_at ? $sol->created_at->format('d/m/Y H:i') : '-' }}</strong>
                                        </div>
                                        <div style="font-size: 11px; color: #0f172a;" title="Fecha programada de visita">
                                            <i class="fa fa-calendar-check-o text-green"></i> <span class="text-muted" style="font-weight: 600;">Visita:</span> <strong>{{ $sol->fecha_ingreso ? $sol->fecha_ingreso->format('d/m/Y') : '-' }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #1e293b;">{{ $sol->juzgado }}</div>
                                        <small class="text-muted">{{ $sol->email_usuario }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $sol->nombre_empleado }}</strong>
                                    </td>
                                    <td>{{ $sol->cedula_empleado }}</td>
                                    <td>
                                        <span class="label label-default" style="font-size: 11px;"><i class="fa fa-clock-o"></i> {{ $sol->hora_entrada ?: 'Sin ingreso' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge" style="background-color: #64748b; font-size: 10px;">{{ $sol->sede }}</span>
                                    </td>
                                    <td>
                                        <span class="badge" style="background-color: #0284c7; font-size: 11px;">
                                            <i class="fa fa-folder"></i> {{ $sol->expedientes->count() }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="label label-{{ $sol->guantes === 'SI' ? 'success' : 'default' }}" title="Guantes">G: {{ $sol->guantes }}</span>
                                        <span class="label label-{{ $sol->tapabocas === 'SI' ? 'success' : 'default' }}" title="Tapabocas">T: {{ $sol->tapabocas }}</span>
                                        <span class="label label-{{ $sol->escalera === 'SI' ? 'success' : 'default' }}" title="Escalera">E: {{ $sol->escalera }}</span>
                                    </td>
                                    <td>
                                        {!! $sol->estado_badge !!}
                                    </td>
                                    <td class="text-right">
                                        <div class="btn-group">
                                            <a href="{{ route('oficinajudicial.solicitudexpedientes.show', $sol->id) }}" class="btn btn-sm btn-info" title="Ver Detalle y Gestionar" style="border-radius: 4px; margin-right: 4px;">
                                                <i class="fa fa-eye"></i> Detalle
                                            </a>
                                            <a href="{{ route('oficinajudicial.solicitudexpedientes.pdf', $sol->id) }}" target="_blank" class="btn btn-sm btn-danger" title="Descargar Formato FSP004" style="border-radius: 4px;">
                                                <i class="fa fa-file-pdf-o"></i> PDF
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center" style="padding: 40px 20px;">
                                        <div style="font-size: 40px; color: #cbd5e1; margin-bottom: 10px;">
                                            <i class="fa fa-folder-open-o"></i>
                                        </div>
                                        <h4 style="font-weight: 700; color: #475569; margin-bottom: 6px;">No hay solicitudes programadas para hoy</h4>
                                        <p style="color: #94a3b8; font-size: 13px; max-width: 500px; margin: 0 auto;">
                                            En este momento no existen solicitudes agendadas para la fecha actual. Puede consultar el histórico general de expedientes o revisar fechas anteriores en el control de sala.
                                        </p>
                                        <div style="margin-top: 15px;">
                                            <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.control', ['ver_todos' => 1]) }}" class="btn btn-default" style="border-radius: 6px; font-weight: 600;">
                                                <i class="fa fa-list"></i> Ver Todas las Fechas en Control
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if(isset($pendientesGlobales) && $pendientesGlobales->count() > 0)
    <!-- SOLICITUDES PENDIENTES POR ATENDER (ORDENADAS POR FECHAS) -->
    <div class="row" style="margin-top: 25px;">
        <div class="col-md-12">
            <div class="table-custom" style="border-top: 3px solid #f59e0b;">
                <div style="padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #ffffff;">
                    <div>
                        <h4 style="margin: 0; font-weight: 700; color: #0f172a; font-size: 16px;">
                            <i class="fa fa-clock-o text-yellow"></i> Solicitudes Pendientes de Atención (Ordenadas Cronológicamente)
                        </h4>
                        <span style="font-size: 12px; color: #64748b;">Trámites en espera o en sala ordenados por fecha más próxima de atención</span>
                    </div>
                    <div>
                        <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.control', ['ver_todos' => 1]) }}" class="btn btn-xs btn-warning" style="font-weight: 700; border-radius: 4px;">
                            Ir a Control de Ingreso <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover" style="margin-bottom: 0;">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Fechas (Radicación / Visita)</th>
                                <th>Sede</th>
                                <th>Despacho / Juzgado</th>
                                <th>Funcionario Asistente</th>
                                <th>Expedientes</th>
                                <th>Responsable OFJ</th>
                                <th>Estado</th>
                                <th class="text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendientesGlobales as $pen)
                                <tr>
                                    <td>
                                        <strong style="color: #0284c7; font-size: 13px;">{{ $pen->codigo_solicitud }}</strong>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <div style="font-size: 11px; margin-bottom: 2px;" title="Fecha en que se radicó la solicitud">
                                            <i class="fa fa-calendar-plus-o text-primary"></i> <span class="text-muted">Rad.:</span> <strong>{{ $pen->created_at ? $pen->created_at->format('d/m/Y H:i') : '-' }}</strong>
                                        </div>
                                        <div style="font-size: 11px; color: #0f172a;" title="Fecha programada de visita">
                                            <i class="fa fa-calendar-check-o text-yellow"></i> <span class="text-muted" style="font-weight: 600;">Visita:</span> <strong>{{ $pen->fecha_ingreso ? $pen->fecha_ingreso->format('d/m/Y') : '-' }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="label" style="background-color: #334155; font-size: 10px;">{{ $pen->sede }}</span>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #1e293b;">{{ $pen->juzgado }}</div>
                                        <small class="text-muted">{{ $pen->email_usuario }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $pen->nombre_empleado }}</strong><br>
                                        <small class="text-muted">C.C. {{ $pen->cedula_empleado }}</small>
                                    </td>
                                    <td>
                                        <span class="badge" style="background-color: #0284c7; font-size: 11px;">
                                            <i class="fa fa-folder"></i> {{ $pen->expedientes->count() }}
                                        </span>
                                    </td>
                                    <td>
                                        <small>{{ $pen->control_ofj_nombre ?: 'Sin asignar' }}</small>
                                    </td>
                                    <td>
                                        {!! $pen->estado_badge !!}
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('oficinajudicial.solicitudexpedientes.show', $pen->id) }}" class="btn btn-sm btn-info" style="border-radius: 4px;">
                                            <i class="fa fa-eye"></i> Gestionar
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ÚLTIMAS SOLICITUDES REGISTRADAS -->
    <div class="row" style="margin-top: 25px; margin-bottom: 30px;">
        <div class="col-md-12">
            <div class="table-custom">
                <div style="padding: 14px 20px; border-bottom: 1px solid #e2e8f0; background: #ffffff; display: flex; justify-content: space-between; align-items: center;">
                    <h5 style="margin: 0; font-weight: 700; color: #1e293b;">
                        <i class="fa fa-clock-o text-aqua"></i> Actividad Reciente de Solicitudes
                    </h5>
                    <a href="{{ route('oficinajudicial.solicitudexpedientes.historico') }}" class="btn btn-xs btn-default" style="font-weight: 600;">
                        Ver Histórico Completo <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" style="margin-bottom: 0;">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Fecha Radicación</th>
                                <th>Fecha Visita</th>
                                <th>Despacho / Juzgado</th>
                                <th>Funcionario</th>
                                <th>Cédula</th>
                                <th>Expedientes</th>
                                <th>Responsable OFJ</th>
                                <th>Estado</th>
                                <th class="text-right">Detalle</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ultimasSolicitudes as $ult)
                                <tr>
                                    <td><strong style="color: #0284c7;">{{ $ult->codigo_solicitud }}</strong></td>
                                    <td style="white-space: nowrap;">
                                        <i class="fa fa-calendar-plus-o text-primary"></i> {{ $ult->created_at ? $ult->created_at->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <strong><i class="fa fa-calendar text-yellow"></i> {{ $ult->fecha_ingreso ? \Carbon\Carbon::parse($ult->fecha_ingreso)->format('d/m/Y') : '-' }}</strong>
                                    </td>
                                    <td>{{ $ult->juzgado }}</td>
                                    <td>{{ $ult->nombre_empleado }}</td>
                                    <td>{{ $ult->cedula_empleado }}</td>
                                    <td><span class="badge" style="background-color: #64748b;">{{ $ult->expedientes->count() }}</span></td>
                                    <td>
                                        <small>{{ $ult->control_ofj_nombre ?: 'Sin asignar' }}</small>
                                    </td>
                                    <td>{!! $ult->estado_badge !!}</td>
                                    <td class="text-right">
                                        <a href="{{ route('oficinajudicial.solicitudexpedientes.show', $ult->id) }}" class="btn btn-xs btn-info" title="Ver Solicitud">
                                            <i class="fa fa-eye"></i> Ver
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted" style="padding: 20px;">
                                        No hay registros recientes.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Actualizador de reloj en tiempo real
    setInterval(function() {
        var now = new Date();
        var hours = now.getHours();
        var minutes = now.getMinutes();
        var seconds = now.getSeconds();
        var ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12;
        minutes = minutes < 10 ? '0' + minutes : minutes;
        seconds = seconds < 10 ? '0' + seconds : seconds;
        var strTime = hours + ':' + minutes + ':' + seconds + ' ' + ampm;
        var el = document.getElementById('relojVivo');
        if (el) el.innerText = strTime;
    }, 1000);
</script>
@endpush
