@extends('layouts.expedientes')
@section('title', 'Historial de Importaciones')
@section('cabecera', 'Historial de Importaciones')

@section('content')

<!-- 1. HERO HEADER -->
<div class="exp-hero-header">
    <div class="exp-hero-title">
        <h2>
            <i class="fa fa-history"></i> Historial de Importaciones Masivas
        </h2>
        <p>Monitoreo y trazabilidad en tiempo real del procesamiento de archivos Excel de expedientes.</p>
    </div>
    <div class="exp-kpi-grid">
        <div class="exp-kpi-card">
            <div class="exp-kpi-icon total">
                <i class="fa fa-file-excel-o"></i>
            </div>
            <div class="exp-kpi-info">
                <span class="exp-kpi-num">{{ $importaciones ? $importaciones->total() : 0 }}</span>
                <span class="exp-kpi-label">Archivos Procesados</span>
            </div>
        </div>
    </div>
</div>

<!-- 2. BARRA DE ACCIONES -->
<div class="exp-actions-card">
    <div class="exp-btn-group">
        <a href="{{ route('expediente.registrar.expediente') }}" class="btn-modern btn-modern-primary">
            <i class="fa fa-folder-open"></i> Volver a Expedientes
        </a>
        <button onclick="window.location.reload();" class="btn-modern btn-modern-outline">
            <i class="fa fa-refresh"></i> Actualizar Estado
        </button>
    </div>
</div>

<!-- 3. TABLA MODERNA DE IMPORTACIONES -->
<div class="exp-table-card">
    <div class="exp-table-container">
        <table id="table9" class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Archivo</th>
                    <th>Usuario</th>
                    <th>Estado</th>
                    <th>Progreso</th>
                    <th>Insertados</th>
                    <th>Omitidos / Errores</th>
                    <th>Fecha</th>
                    <th style="text-align: center;">Reporte</th>
                </tr>
            </thead>
            <tbody>
                @forelse($importaciones as $import)
                <tr>
                    <td style="font-weight: 700; color: #64748b;">{{ $import->id }}</td>
                    <td style="font-weight: 600; color: #003f75;">
                        <i class="fa fa-file-excel-o text-success"></i> {{ $import->nombre_archivo }}
                    </td>
                    <td>{{ $import->user ? $import->user->name . ' ' . $import->user->lastname : 'Sistema' }}</td>
                    <td>
                        @if($import->estado == 'PENDIENTE')
                            <span class="badge-modern badge-modern-muted">Pendiente</span>
                        @elseif($import->estado == 'PROCESANDO')
                            <span class="badge-modern badge-modern-purple"><i class="fa fa-spinner fa-spin"></i> Procesando</span>
                        @elseif($import->estado == 'COMPLETADO')
                            <span class="badge-modern badge-modern-success"><i class="fa fa-check"></i> Completado</span>
                        @else
                            <span class="badge-modern badge-modern-danger"><i class="fa fa-times"></i> Error</span><br>
                            <small class="text-danger" style="font-size: 11px;">{{ $import->mensaje_error }}</small>
                        @endif
                    </td>
                    <td style="min-width: 140px;">
                        @if($import->total_filas > 0)
                            @php
                                $procesados = $import->insertados + $import->omitidos + $import->fallas;
                                $porcentaje = ($procesados / $import->total_filas) * 100;
                            @endphp
                            <div class="progress progress-sm active" style="margin-bottom: 4px; border-radius: 4px; height: 8px; background: #e2e8f0;">
                                <div class="progress-bar progress-bar-success progress-bar-striped" role="progressbar" aria-valuenow="{{$porcentaje}}" aria-valuemin="0" aria-valuemax="100" style="width: {{$porcentaje}}%; border-radius: 4px;">
                                </div>
                            </div>
                            <small class="text-muted" style="font-size: 11px;">{{ $procesados }} de {{ $import->total_filas }} filas ({{ number_format($porcentaje, 0) }}%)</small>
                        @else
                            <small class="text-muted">Calculando...</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge-modern badge-modern-success">
                            <i class="fa fa-check"></i> {{ $import->insertados }}
                        </span>
                    </td>
                    <td>
                        <span class="badge-modern badge-modern-muted" title="Duplicados">
                            Omitidos: {{ $import->omitidos }}
                        </span>
                        @if($import->fallas > 0)
                            <span class="badge-modern badge-modern-danger" title="Fallas" style="margin-left: 4px;">
                                Fallas: {{ $import->fallas }}
                            </span>
                        @endif
                    </td>
                    <td style="font-size: 12px; color: #64748b;">
                        {{ $import->created_at->format('Y-m-d H:i') }}
                    </td>
                    <td style="text-align: center;">
                        @if($import->estado == 'COMPLETADO' && $import->ruta_reporte)
                            <a href="{{ asset($import->ruta_reporte) }}" target="_blank" download class="btn-modern btn-modern-primary" style="padding: 6px 12px; font-size: 11px;">
                                <i class="fa fa-download"></i> TXT
                            </a>
                        @elseif($import->estado == 'PROCESANDO')
                            <small class="text-muted"><i class="fa fa-spinner fa-spin"></i> Generando...</small>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 30px; color: #94a3b8;">
                        <i class="fa fa-folder-open-o" style="font-size: 30px; display: block; margin-bottom: 8px;"></i>
                        No hay importaciones registradas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($importaciones && $importaciones->hasPages())
        <div style="padding: 16px 20px; background: #ffffff; border-top: 1px solid var(--exp-border); display: flex; justify-content: center;">
            {{ $importaciones->links() }}
        </div>
    @endif
</div>

@if($importaciones->where('estado', 'PROCESANDO')->count() > 0)
<script>
    // Recargar automáticamente cada 5 segundos si hay algo en progreso
    setTimeout(function() {
        window.location.reload();
    }, 5000);
</script>
@endif

@endsection
