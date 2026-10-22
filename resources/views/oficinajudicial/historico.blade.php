@extends('layouts.oficinajudicial')

@section('title', $esOficina ? 'Histórico General de Expedientes' : 'Mi Histórico de Expedientes')

@push('style')
<style>
    /* Resetear contenedor de AdminLTE para adaptarse al 100% sin desbordarse */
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
    <section class="content-header" style="padding: 10px 0 15px 0;">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1 style="font-size: 24px; font-weight: 700; color: #0f172a; margin: 0;">
                    <i class="fa fa-history text-primary"></i> {{ $esOficina ? 'Histórico General de Expedientes Retirados / Consultados' : 'Mi Histórico de Expedientes Solicitados' }}
                </h1>
                <p style="color: #64748b; margin-top: 5px; font-size: 14px;">
                    {{ $esOficina ? 'Consulte el historial de expedientes solicitados por todos los despachos, cuáles se llevaron efectivamente y sus observaciones.' : 'Consulte el historial de los expedientes solicitados por su despacho, si fueron retirados y sus respectivas observaciones.' }}
                </p>
            </div>
            <div class="col-md-5 text-right" style="padding-top: 10px;">
                @if($esOficina)
                    <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.control') }}" class="btn btn-default" style="border-radius: 6px; font-weight: 600;">
                        <i class="fa fa-shield"></i> Volver a Control de Entrada
                    </a>
                @else
                    <a href="{{ route('usuario.solicitudexpedientes.usuario.index') }}" class="btn btn-default" style="border-radius: 6px; font-weight: 600; margin-right: 5px;">
                        <i class="fa fa-arrow-left"></i> Volver a Mis Solicitudes
                    </a>
                    <a href="{{ route('oficinajudicial.solicitudexpedientes.usuario.create') }}" class="btn btn-primary" style="border-radius: 6px; font-weight: 600;">
                        <i class="fa fa-plus-circle"></i> Nueva Solicitud
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section class="content" style="padding: 0;">
        <!-- FILTROS DE BÚSQUEDA EXCLUSIVOS PARA EXPEDIENTES -->
        <div class="box box-default" style="border-top: 3px solid #0284c7; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-bottom: 20px;">
            <div class="box-header with-border" style="background-color: #f8fafc; padding: 12px 18px;">
                <h3 class="box-title" style="font-size: 14px; font-weight: 700; color: #334155;">
                    <i class="fa fa-search"></i> Búsqueda por Radicado, Demandante y Demandado
                </h3>
            </div>
            <div class="box-body" style="padding: 18px;">
                <form method="GET" action="{{ route('oficinajudicial.solicitudexpedientes.historico') }}">
                    <div class="row">
                        <!-- Radicación -->
                        <div class="col-md-3 col-sm-6">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Número de Radicación (23 Dígitos):</label>
                            <input type="text" name="radicacion" class="form-control" placeholder="Ej: 76001..." value="{{ request('radicacion') }}" style="font-family: monospace; border-radius: 4px;">
                        </div>
                        <!-- Demandante -->
                        <div class="col-md-3 col-sm-6">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Demandante:</label>
                            <input type="text" name="demandante" class="form-control" placeholder="Nombre o parte del demandante..." value="{{ request('demandante') }}" style="border-radius: 4px; text-transform: uppercase;">
                        </div>
                        <!-- Demandado -->
                        <div class="col-md-3 col-sm-6">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Demandado:</label>
                            <input type="text" name="demandado" class="form-control" placeholder="Nombre o parte del demandado..." value="{{ request('demandado') }}" style="border-radius: 4px; text-transform: uppercase;">
                        </div>
                        <!-- ¿Se llevó/retiró? -->
                        <div class="col-md-3 col-sm-6">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Estado de Entrega:</label>
                            <select name="entregado" class="form-control" style="border-radius: 4px;">
                                <option value="">-- Todos los estados --</option>
                                <option value="SI" {{ request('entregado') == 'SI' ? 'selected' : '' }}>LLEVADO / RETIRADO (SI)</option>
                                <option value="NO" {{ request('entregado') == 'NO' ? 'selected' : '' }}>NO RETIRADO / EN CAJA (NO)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 15px;">
                        <!-- Sede -->
                        <div class="{{ $esOficina ? 'col-md-3' : 'col-md-3' }} col-sm-6">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Sede:</label>
                            <select name="sede" class="form-control" style="border-radius: 4px;">
                                <option value="">-- Todas las sedes --</option>
                                @foreach($sedes as $s)
                                    <option value="{{ $s }}" {{ request('sede') == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($esOficina)
                        <!-- Juzgado (solo para rol de oficina/britilana) -->
                        <div class="col-md-3 col-sm-6">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Juzgado / Despacho:</label>
                            <input type="text" name="juzgado" class="form-control" placeholder="Juzgado solicitante..." value="{{ request('juzgado') }}" style="border-radius: 4px; text-transform: uppercase;">
                        </div>
                        @endif
                        <!-- Fechas -->
                        <div class="{{ $esOficina ? 'col-md-2' : 'col-md-3' }} col-sm-6">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Desde:</label>
                            <input type="date" name="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}" style="border-radius: 4px;">
                        </div>
                        <div class="{{ $esOficina ? 'col-md-2' : 'col-md-3' }} col-sm-6">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Hasta:</label>
                            <input type="date" name="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}" style="border-radius: 4px;">
                        </div>
                        <div class="{{ $esOficina ? 'col-md-2' : 'col-md-3' }} col-sm-12 text-right" style="margin-top: 24px;">
                            <button type="submit" class="btn btn-primary" style="border-radius: 4px; font-weight: 600;">
                                <i class="fa fa-search"></i> Buscar
                            </button>
                            <a href="{{ route('oficinajudicial.solicitudexpedientes.historico') }}" class="btn btn-default" style="border-radius: 4px;">
                                <i class="fa fa-refresh"></i> Limpiar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABLA HISTORIAL DE EXPEDIENTES -->
        <div class="box box-solid" style="border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden;">
            <div class="box-body no-padding table-responsive">
                <table class="table table-hover table-striped" style="margin-bottom: 0;">
                    <thead style="background-color: #0f172a; color: #ffffff;">
                        <tr>
                            <th style="padding: 12px 10px; font-size: 12px;">Radicación (23 Dígitos)</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Demandante</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Demandado</th>
                            <th style="padding: 12px 10px; font-size: 12px; text-align: center;">¿Se Llevó?</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Observaciones del Retiro</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Despacho y Empleado</th>
                            <th style="padding: 12px 10px; font-size: 12px;">Sede y Fechas</th>
                            <th style="padding: 12px 10px; font-size: 12px; text-align: right;">Visita</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expedientes as $exp)
                            <tr style="vertical-align: middle;">
                                <td style="padding: 12px 10px;">
                                    <strong style="color: #0284c7; font-family: monospace; font-size: 13px; letter-spacing: 0.5px;">
                                        {{ $exp->radicacion }}
                                    </strong>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                        Bodega: <strong>{{ $exp->bodega ?: '-' }}</strong> | Caja: <strong>{{ $exp->caja_numero ?: '-' }}</strong>
                                    </div>
                                </td>
                                <td style="padding: 12px 10px; font-size: 12px; text-transform: uppercase;">
                                    {{ $exp->demandante ?: '-' }}
                                </td>
                                <td style="padding: 12px 10px; font-size: 12px; text-transform: uppercase;">
                                    {{ $exp->demandado ?: '-' }}
                                </td>
                                <td style="padding: 12px 10px; text-align: center;">
                                    @if($exp->entregado == 'SI')
                                        <span class="label label-success" style="font-size: 11px; padding: 4px 8px; border-radius: 4px; background-color: #16a34a;">
                                            <i class="fa fa-check"></i> LLEVADO / RETIRADO
                                        </span>
                                    @else
                                        <span class="label label-danger" style="font-size: 11px; padding: 4px 8px; border-radius: 4px; background-color: #dc2626;">
                                            <i class="fa fa-times"></i> NO RETIRADO
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px; font-size: 12px;">
                                    @if($exp->observaciones)
                                        <span style="color: #b91c1c; font-weight: 600;">
                                            <i class="fa fa-comment-o"></i> {{ $exp->observaciones }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px; font-size: 12px;">
                                    @if($exp->solicitud)
                                        <strong>{{ $exp->solicitud->juzgado }}</strong><br>
                                        <small class="text-muted"><i class="fa fa-user"></i> {{ $exp->solicitud->nombre_empleado }} (C.C. {{ $exp->solicitud->cedula_empleado }})</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px; font-size: 12px;">
                                    @if($exp->solicitud)
                                        <span class="label" style="background-color: #334155; font-size: 10px;">{{ $exp->solicitud->sede }}</span>
                                        <div style="font-size: 11px; color: #475569; margin-top: 3px;">
                                            <i class="fa fa-calendar-plus-o text-primary"></i> Rad.: {{ $exp->solicitud->created_at ? $exp->solicitud->created_at->format('d/m/Y') : '-' }}
                                        </div>
                                        <div style="font-size: 11px; font-weight: 700; color: #0f172a;">
                                            <i class="fa fa-calendar-check-o text-yellow"></i> Visita: {{ $exp->solicitud->fecha_ingreso ? $exp->solicitud->fecha_ingreso->format('d/m/Y') : '-' }}
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 10px; text-align: right; white-space: nowrap;">
                                    @if($exp->solicitud)
                                        <a href="{{ route('oficinajudicial.solicitudexpedientes.show', $exp->solicitud->id) }}" class="btn btn-xs btn-default" title="Ver Solicitud Completa">
                                            <i class="fa fa-eye"></i> Detalle
                                        </a>
                                        <a href="{{ route('oficinajudicial.solicitudexpedientes.pdf', $exp->solicitud->id) }}" target="_blank" class="btn btn-xs btn-danger" title="Descargar PDF">
                                            <i class="fa fa-file-pdf-o"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center" style="padding: 40px; color: #94a3b8;">
                                    <i class="fa fa-folder-open-o fa-3x" style="margin-bottom: 15px; display: block; color: #cbd5e1;"></i>
                                    <p style="font-size: 16px; font-weight: 500;">No se encontraron expedientes con los criterios de búsqueda especificados.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($expedientes->hasPages())
                <div class="box-footer clearfix" style="background-color: #ffffff; border-top: 1px solid #f1f5f9; padding: 15px;">
                    <div class="pull-right">
                        {{ $expedientes->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
