@extends('layouts.usuarios')

@section('title', 'Registro de Ingreso a Britilana / Archivo')

@section('content')
<div class="content-wrapper" style="min-height: 850px; background-color: #f8fafc; padding: 20px;">
    <section class="content-header" style="padding-bottom: 15px;">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 style="font-size: 24px; font-weight: 700; color: #1e293b; margin: 0;">
                    <i class="fa fa-archive text-primary"></i> Solicitudes de Ingreso a Britilana y Archivo Central
                </h1>
                <p style="color: #64748b; margin-top: 5px; font-size: 14px;">
                    Gestione y consulte sus solicitudes de visita y retiro/consulta de expedientes en las sedes de Archivo.
                </p>
            </div>
            <div class="col-md-6 text-right" style="padding-top: 10px;">
                <a href="{{ route('usuario.solicitudexpedientes.historico') }}" class="btn btn-info btn-lg" style="border-radius: 6px; font-weight: 600; margin-right: 6px;">
                    <i class="fa fa-history"></i> Histórico de Expedientes
                </a>
                <a href="{{ route('usuario.solicitudexpedientes.usuario.create') }}" class="btn btn-primary btn-lg" style="box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.4); border-radius: 6px; font-weight: 600;">
                    <i class="fa fa-plus-circle"></i> Nueva Solicitud de Ingreso
                </a>
            </div>
        </div>
    </section>

    <section class="content" style="padding: 0;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" style="border-radius: 6px; border-left: 5px solid #16a34a;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-check"></i> ¡Éxito!</h4>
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

        <!-- Card Filtros -->
        <div class="box box-default" style="border-top: 3px solid #3b82f6; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-bottom: 20px;">
            <div class="box-body" style="padding: 18px;">
                <form method="GET" action="{{ route('usuario.solicitudexpedientes.usuario.index') }}" class="form-inline">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Buscar:</label>
                            <input type="text" name="buscar" class="form-control" style="width: 100%; border-radius: 4px;" 
                                   placeholder="Radicación, Empleado, Código..." value="{{ request('buscar') }}">
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Estado:</label>
                            <select name="estado" class="form-control" style="width: 100%; border-radius: 4px;">
                                <option value="">-- Todos los estados --</option>
                                <option value="SOLICITADO" {{ request('estado') == 'SOLICITADO' ? 'selected' : '' }}>SOLICITADO</option>
                                <option value="EN_SALA" {{ request('estado') == 'EN_SALA' ? 'selected' : '' }}>EN SALA / INGRESÓ</option>
                                <option value="FINALIZADO" {{ request('estado') == 'FINALIZADO' ? 'selected' : '' }}>FINALIZADO</option>
                                <option value="NO_ASISTIO" {{ request('estado') == 'NO_ASISTIO' ? 'selected' : '' }}>NO ASISTIÓ</option>
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Desde:</label>
                            <input type="date" name="fecha_desde" class="form-control" style="width: 100%; border-radius: 4px;" value="{{ request('fecha_desde') }}">
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Hasta:</label>
                            <input type="date" name="fecha_hasta" class="form-control" style="width: 100%; border-radius: 4px;" value="{{ request('fecha_hasta') }}">
                        </div>
                        <div class="col-md-3 col-sm-12 text-right" style="margin-top: 22px;">
                            <button type="submit" class="btn btn-primary" style="border-radius: 4px; font-weight: 600;">
                                <i class="fa fa-filter"></i> Filtrar
                            </button>
                            <a href="{{ route('usuario.solicitudexpedientes.usuario.index') }}" class="btn btn-default" style="border-radius: 4px;">
                                <i class="fa fa-refresh"></i> Limpiar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla de Solicitudes -->
        <div class="box box-solid" style="border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden;">
            <div class="box-body no-padding table-responsive">
                <table class="table table-hover table-striped" style="margin-bottom: 0;">
                    <thead style="background-color: #0f172a; color: #ffffff;">
                        <tr>
                            <th style="padding: 12px 15px; font-size: 13px;">Código</th>
                            <th style="padding: 12px 15px; font-size: 13px;">Sede de Ingreso</th>
                            <th style="padding: 12px 15px; font-size: 13px;">Fecha Programada</th>
                            <th style="padding: 12px 15px; font-size: 13px;">Empleado que Ingresa</th>
                            <th style="padding: 12px 15px; font-size: 13px; text-align: center;">Expedientes</th>
                            <th style="padding: 12px 15px; font-size: 13px;">Estado</th>
                            <th style="padding: 12px 15px; font-size: 13px;">Entrada / Salida</th>
                            <th style="padding: 12px 15px; font-size: 13px; text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($solicitudes as $sol)
                            <tr style="vertical-align: middle;">
                                <td style="padding: 14px 15px;">
                                    <strong style="color: #0284c7;">{{ $sol->codigo_solicitud }}</strong><br>
                                    <small style="color: #64748b;">Creado: {{ $sol->created_at->format('d/m/Y H:i') }}</small>
                                </td>
                                <td style="padding: 14px 15px;">
                                    <span class="label label-info" style="font-size: 12px; background-color: #334155; padding: 4px 8px; border-radius: 4px;">
                                        <i class="fa fa-map-marker"></i> {{ $sol->sede }}
                                    </span>
                                </td>
                                <td style="padding: 14px 15px; font-weight: 600;">
                                    @if($sol->fecha_ingreso)
                                        <div style="color: #0f172a;"><i class="fa fa-calendar-check-o text-success"></i> {{ $sol->fecha_ingreso->format('d/m/Y') }}</div>
                                        <small class="text-muted" style="font-size: 11px;">Programada</small>
                                    @else
                                        <span class="label label-warning" style="font-size: 11px; padding: 4px 8px; border-radius: 4px; background-color: #d97706;" title="La Oficina Judicial asignará la fecha y le enviará la confirmación al correo del despacho">
                                            <i class="fa fa-clock-o"></i> Por asignar por Archivo
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 14px 15px;">
                                    <strong>{{ $sol->nombre_empleado }}</strong><br>
                                    <small class="text-muted">C.C. {{ $sol->cedula_empleado }}</small>
                                </td>
                                <td style="padding: 14px 15px; text-align: center;">
                                    <span class="badge" style="background-color: #475569; font-size: 13px; padding: 5px 10px;">
                                        {{ $sol->expedientes->count() }}
                                    </span>
                                </td>
                                <td style="padding: 14px 15px;">
                                    {!! $sol->estado_badge !!}
                                </td>
                                <td style="padding: 14px 15px; font-size: 12px;">
                                    @if($sol->hora_entrada)
                                        <span class="text-success"><i class="fa fa-clock-o"></i> Ent: {{ $sol->hora_entrada }}</span><br>
                                    @endif
                                    @if($sol->hora_salida)
                                        <span class="text-primary"><i class="fa fa-clock-o"></i> Sal: {{ $sol->hora_salida }}</span>
                                    @elseif(!$sol->hora_entrada)
                                        <span class="text-muted">Pendiente registro</span>
                                    @endif
                                </td>
                                <td style="padding: 14px 15px; text-align: right; white-space: nowrap;">
                                    <a href="{{ route('usuario.solicitudexpedientes.show', $sol->id) }}" class="btn btn-sm btn-info" title="Ver Detalle" style="border-radius: 4px;">
                                        <i class="fa fa-eye"></i> Detalle
                                    </a>
                                    <a href="{{ route('usuario.solicitudexpedientes.pdf', $sol->id) }}" target="_blank" class="btn btn-sm btn-danger" title="Descargar Formato FSP004" style="border-radius: 4px;">
                                        <i class="fa fa-file-pdf-o"></i> PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center" style="padding: 40px; color: #94a3b8;">
                                    <i class="fa fa-inbox fa-3x" style="margin-bottom: 15px; display: block; color: #cbd5e1;"></i>
                                    <p style="font-size: 16px; font-weight: 500;">No se encontraron solicitudes de ingreso registradas.</p>
                                    <a href="{{ route('usuario.solicitudexpedientes.usuario.create') }}" class="btn btn-primary" style="margin-top: 10px; border-radius: 4px;">
                                        <i class="fa fa-plus"></i> Registrar la primera solicitud
                                    </a>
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
    </section>
</div>
@endsection
