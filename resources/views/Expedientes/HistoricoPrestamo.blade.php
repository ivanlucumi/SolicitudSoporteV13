@extends('layouts.expedientes')
@section('title', 'Histórico de Expedientes en Préstamo')
@section('cabecera', 'Histórico de Préstamos')

@section('content')

<!-- 1. HERO HEADER -->
<div class="exp-hero-header">
    <div class="exp-hero-title">
        <h2>
            <i class="fa fa-history"></i> Historial y Trazabilidad de Préstamos
        </h2>
        <p>Registro histórico completo de expedientes prestados, fechas de entrega y confirmación de devoluciones.</p>
    </div>
    <div class="exp-kpi-grid">
        <div class="exp-kpi-card">
            <div class="exp-kpi-icon total">
                <i class="fa fa-list-alt"></i>
            </div>
            <div class="exp-kpi-info">
                <span class="exp-kpi-num">{{ $prestamos ? $prestamos->total() : 0 }}</span>
                <span class="exp-kpi-label">Registros Históricos</span>
            </div>
        </div>
    </div>
</div>

<!-- 2. BARRA DE ACCIONES -->
<div class="exp-actions-card">
    <div class="exp-btn-group">
        <a href="{{ route('expediente.registrar.expediente') }}" class="btn-modern btn-modern-primary">
            <i class="fa fa-folder-open"></i> Gestión de Expedientes
        </a>
        <a href="{{ route('expediente.pestamo') }}" class="btn-modern btn-modern-outline">
            <i class="fa fa-book"></i> Expedientes Actualmente en Préstamo
        </a>
    </div>
    <div>
        <a href="{{ route('expediente.historial.prestamo.excel', ['radicado' => request('radicado'), 'nombre' => request('nombre'), 'fecha_inicio' => request('fecha_inicio'), 'fecha_fin' => request('fecha_fin')]) }}" class="btn-modern btn-modern-success">
            <i class="fa fa-file-excel-o"></i> Exportar a Excel
        </a>
    </div>
</div>

<!-- 3. PANEL DE BÚSQUEDA Y FILTROS -->
<div class="exp-search-box">
    <div class="exp-search-header">
        <h4><i class="fa fa-filter"></i> Filtros de Búsqueda Histórica</h4>
    </div>
    <div class="exp-search-body">
        <form action="{{ route('expediente.historial.prestamo') }}" method="GET">
            <div class="exp-search-grid">
                <div class="exp-search-field">
                    <label for="radicado">Radicado / NI</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-barcode"></i></span>
                        <input class="form-control @error('radicado') is-invalid @enderror" 
                               placeholder="Radicado o NI..." 
                               autocomplete="off" 
                               type="text" 
                               name="radicado" 
                               id="radicado" 
                               value="{{ request('radicado') }}">
                    </div>
                </div>
                <div class="exp-search-field">
                    <label for="nombre">Demandante / Demandado</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user"></i></span>
                        <input class="form-control" 
                               placeholder="Nombre o identificación..." 
                               autocomplete="off" 
                               type="text" 
                               name="nombre" 
                               id="nombre" 
                               value="{{ request('nombre') }}">
                    </div>
                </div>
                <div class="exp-search-field">
                    <label for="fecha_inicio">Desde</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        <input class="form-control" 
                               type="date" 
                               name="fecha_inicio" 
                               id="fecha_inicio" 
                               value="{{ request('fecha_inicio') }}">
                    </div>
                </div>
                <div class="exp-search-field">
                    <label for="fecha_fin">Hasta</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        <input class="form-control" 
                               type="date" 
                               name="fecha_fin" 
                               id="fecha_fin" 
                               value="{{ request('fecha_fin') }}">
                    </div>
                </div>
                <div class="exp-search-actions">
                    <button class="btn-modern btn-modern-primary" type="submit">
                        <i class="fa fa-search"></i> Filtrar
                    </button>
                    @if(request()->hasAny(['radicado', 'nombre', 'fecha_inicio', 'fecha_fin']))
                        <a href="{{ route('expediente.historial.prestamo') }}" class="btn-modern btn-modern-outline" title="Limpiar filtros">
                            <i class="fa fa-times"></i> Limpiar
                        </a>
                    @endif
                </div>
            </div>
        </form>
        @error('radicado')
            <div class="alert alert-danger" style="margin-top: 12px; margin-bottom: 0;">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- 4. TABLA HISTÓRICA -->
<div class="exp-table-card">
    <div class="exp-table-container">
        <table id="table9" class="table table-hover">
            <thead>
                <tr>
                    <th>Radicación</th>
                    <th>NI</th>
                    <th>Procesado</th>
                    <th>Delito</th>
                    <th>Sede</th>
                    <th>Prestó A</th>
                    <th>Fecha Préstamo / Despacho</th>
                    <th>Observaciones</th>
                    <th>Quien Presta</th>
                    <th>Fecha Devolución</th>
                    <th>Registró Devolución</th>
                </tr>
            </thead>
            @if($prestamos != null)
                @foreach($prestamos as $prestamo)
                    <tbody data-id="{!!$prestamo->id!!}" class="buscar">
                        <tr>
                            <td style="font-weight: 700; color: #003f75;">
                                {{ $prestamo->Expediente->radicado ?? 'N/A' }}
                            </td>
                            <td>
                                {{ $prestamo->Expediente->ni ?? 'N/A' }}
                            </td>
                            <td>
                                <strong style="color: #1e293b;">{{ $prestamo->Expediente->nombre_procesado ?? 'N/A' }}</strong>
                                @if(!empty($prestamo->Expediente->cedula_procesado))
                                    <br><small class="text-muted"><i class="fa fa-id-card-o"></i> CC: {{ $prestamo->Expediente->cedula_procesado }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge-modern badge-modern-muted">
                                    {{ $prestamo->Expediente->delito ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-modern badge-modern-purple">
                                    <i class="fa fa-map-marker"></i> {{ $prestamo->Expediente->sede ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ $prestamo->prestado_a_nombre }}</strong>
                            </td>
                            <td>
                                <i class="fa fa-calendar-o text-muted"></i> {{ $prestamo->prestado_a_fecha }}<br>
                                <small class="text-muted"><i class="fa fa-university"></i> {{ $prestamo->prestado_a_despacho }}</small>
                            </td>
                            <td style="max-width: 220px; font-size: 11px;">
                                {{ $prestamo->observaciones ?? '-' }}
                            </td>
                            <td style="font-size: 11px;">
                                {{ $prestamo->quien_presta }}
                            </td>
                            <td>
                                @if($prestamo->fecha_devolucion)
                                    <span class="badge-modern badge-modern-success">
                                        <i class="fa fa-check"></i> {{ $prestamo->fecha_devolucion }}
                                    </span>
                                @else
                                    <span class="badge-modern badge-modern-danger">
                                        <i class="fa fa-clock-o"></i> Pendiente
                                    </span>
                                @endif
                            </td>
                            <td style="font-size: 11px;">
                                {{ $prestamo->quien_devuelve ?? '-' }}
                            </td>
                        </tr>
                    </tbody>
                @endforeach
            @endif
        </table>
    </div>
    @if($prestamos && $prestamos->hasPages())
        <div style="padding: 16px 20px; background: #ffffff; border-top: 1px solid var(--exp-border); display: flex; justify-content: center;">
            {{ $prestamos->links() }}
        </div>
    @endif
</div>

<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/filterPrestamoHistorico.js"></script>

@endsection
