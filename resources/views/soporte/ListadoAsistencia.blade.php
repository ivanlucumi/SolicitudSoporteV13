@extends('layouts.soporte')
@section('title', 'Listado Registro de Asistencia')
@section('cabecera', 'Listado de Asistencia Técnica')

@section('content')
<link rel="stylesheet" href="/js/exportTabla/css/tableexport.css">

<style>
    /* Estilos Modernos Institucionales - Listado Asistencias */
    :root {
        --primary-blue: #004182;
        --primary-dark: #003162;
        --border-color: #e2e8f0;
        --bg-light: #f8fafc;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --success-green: #10b981;
        --warning-amber: #f59e0b;
        --info-blue: #0284c7;
        --danger-red: #ef4444;
    }

    .asistencia-wrapper {
        padding: 10px 15px 35px;
    }

    /* Cabecera Principal */
    .asistencia-head-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        padding: 20px 24px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .head-title-box {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .head-logo {
        height: 55px;
        width: auto;
        object-fit: contain;
    }

    .head-title-box h1 {
        margin: 0;
        font-size: 21px;
        font-weight: 700;
        color: var(--primary-blue);
        line-height: 1.2;
    }

    .head-title-box p {
        margin: 4px 0 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    .head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    /* Tarjetas de Métricas */
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .metric-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .metric-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    }

    .metric-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .metric-info h4 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1.1;
    }

    .metric-info span {
        font-size: 11.5px;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* Tabla y Contenedor */
    .table-container-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }

    .table-toolbar {
        padding: 16px 20px;
        background: #ffffff;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .search-input-box {
        position: relative;
        min-width: 280px;
        flex: 1;
        max-width: 420px;
    }

    .search-input-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .search-input-box input {
        width: 100%;
        padding: 8px 12px 8px 36px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .search-input-box input:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(0, 65, 130, 0.15);
    }

    .table-modern {
        margin-bottom: 0;
        font-size: 13px;
    }

    .table-modern thead th {
        background-color: var(--primary-blue);
        color: #ffffff;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 14px;
        border: none;
        vertical-align: middle;
        white-space: nowrap;
    }

    .table-modern tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        border-top: 1px solid var(--border-color);
        color: var(--text-dark);
    }

    .table-modern tbody tr:hover {
        background-color: #f1f5f9;
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 9px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
    }

    .badge-success-subtle {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .badge-info-subtle {
        background-color: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .badge-warning-subtle {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .badge-sede {
        background-color: #f8fafc;
        color: var(--primary-blue);
        border: 1px solid #cbd5e1;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-maps {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        color: #004182;
        padding: 4px 9px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none !important;
        transition: all 0.2s;
    }

    .btn-maps:hover {
        background-color: #eff6ff;
        border-color: #004182;
        color: #003162;
        box-shadow: 0 2px 4px rgba(0, 65, 130, 0.1);
    }

    .btn-action-primary {
        background-color: var(--primary-blue);
        color: #ffffff !important;
        padding: 7px 14px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none !important;
        border: none;
        transition: background-color 0.2s;
    }

    .btn-action-primary:hover {
        background-color: var(--primary-dark);
    }
</style>

<div class="container-fluid asistencia-wrapper">

    <!-- CABECERA PRINCIPAL -->
    <div class="asistencia-head-card">
        <div class="head-title-box">
            <img src="/img/logoAsistencia.png" alt="Asistencia" class="head-logo" onerror="this.style.display='none'">
            <div>
                <h1>Supervisión de Asistencia Técnica</h1>
                <p>Consolidado y trazabilidad de ingresos, salidas y geolocalización del personal técnico.</p>
            </div>
        </div>
        <div class="head-actions">
            @if(auth()->user()->email == 'tecnicosoporte@disajcali.gov.co' || auth()->user()->tipo_rol == 'COORDINADOR' || (string)auth()->user()->rol === '1')
                <a href="{{ url('tecnico/soporte/asistencia/ips') }}" class="btn btn-sm btn-outline-primary" style="background: #ffffff; border: 1px solid #004182; color: #004182; padding: 7px 12px; border-radius: 8px; font-weight: 600; font-size: 12.5px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                    <i class="fa fa-shield"></i> IPs Permitidas
                </a>
            @endif
            <a href="{{ url('tecnico/soporte/asistencia') }}" class="btn-action-primary">
                <i class="fa fa-calendar-check-o"></i> Mi Registro de Asistencia
            </a>
        </div>
    </div>

    @php
        if (!isset($listado)) {
            $listado = \App\Models\AsistenciaTecnico::with('usuario')
                ->orderBy('fecha_registro', 'DESC')
                ->orderBy('hora_ingreso', 'DESC')
                ->limit(350)
                ->get();
        }
        $totalRegistros = !empty($listado) ? count($listado) : 0;
        $hoyStr = \Illuminate\Support\Carbon::today()->toDateString();
        $registrosHoy = !empty($listado) ? $listado->filter(function($a) use ($hoyStr) {
            return $a->fecha_registro == $hoyStr;
        })->count() : 0;
        $salidasCompletadas = !empty($listado) ? $listado->filter(function($a) {
            return !empty($a->hora_salida);
        })->count() : 0;
        $conGps = !empty($listado) ? $listado->filter(function($a) {
            return !empty($a->latitude) && !empty($a->longitude);
        })->count() : 0;
    @endphp

    <!-- TARJETAS DE MÉTRICAS -->
    <div class="metric-grid">
        <div class="metric-card">
            <div class="metric-icon" style="background: #eff6ff; color: #004182;">
                <i class="fa fa-list-alt"></i>
            </div>
            <div class="metric-info">
                <h4>{{ $totalRegistros }}</h4>
                <span>Total Registros (Recientes)</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon" style="background: #dcfce7; color: #16a34a;">
                <i class="fa fa-calendar-check-o"></i>
            </div>
            <div class="metric-info">
                <h4>{{ $registrosHoy }}</h4>
                <span>Asistencias Hoy</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon" style="background: #e0f2fe; color: #0284c7;">
                <i class="fa fa-sign-out"></i>
            </div>
            <div class="metric-info">
                <h4>{{ $salidasCompletadas }}</h4>
                <span>Salidas Registradas</span>
            </div>
        </div>

        <div class="metric-card">
            <div class="metric-icon" style="background: #fef2f2; color: #ef4444;">
                <i class="fa fa-map-marker"></i>
            </div>
            <div class="metric-info">
                <h4>{{ $conGps }}</h4>
                <span>Con Ubicación GPS</span>
            </div>
        </div>
    </div>

    <!-- CARD TABLA HISTORIAL -->
    <div class="table-container-card">
        <div class="table-toolbar">
            <div class="search-input-box">
                <i class="fa fa-search"></i>
                <input type="text" id="filtroAsistencia" placeholder="Filtrar por técnico, cédula, sede, fecha u observación..." autocomplete="off">
            </div>
            <div style="font-size: 12px; color: var(--text-muted); font-weight: 500;">
                Mostrando <span id="contadorVisible" style="font-weight: 700; color: var(--primary-blue);">{{ $totalRegistros }}</span> de {{ $totalRegistros }} registros
            </div>
        </div>

        <div class="table-responsive">
            <table id="table9" class="table table-striped table-hover table-modern">
                <thead>
                    <tr>
                        <th style="min-width: 220px;">TÉCNICO / USUARIO</th>
                        <th style="min-width: 170px;">SEDE</th>
                        <th style="min-width: 100px;">FECHA</th>
                        <th style="min-width: 130px;">HORA INGRESO</th>
                        <th style="min-width: 130px;">HORA SALIDA</th>
                        <th style="min-width: 100px;">DISPOSITIVO</th>
                        <th style="min-width: 150px;">UBICACIÓN GPS</th>
                        <th>OBSERVACIONES</th>
                    </tr>
                </thead>
                <tbody id="asistenciaTableBody">
                    @if(!empty($listado) && count($listado) > 0)
                        @foreach($listado as $asistencia)
                            @php
                                $usuario = $asistencia->usuario;
                                $nombreCompleto = $usuario ? trim("{$usuario->name} {$usuario->lastname}") : 'Usuario Desconocido';
                                $cedula = $usuario ? $usuario->cedula : 'S/N';
                            @endphp
                            <tr data-id="{{ $asistencia->id }}">
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; flex-shrink: 0;">
                                            <i class="fa fa-user"></i>
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; color: #0f172a;">{{ $nombreCompleto }}</div>
                                            <div style="font-size: 11px; color: var(--text-muted);">
                                                <i class="fa fa-id-card-o"></i> C.C. {{ $cedula }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-sede" title="{{ $asistencia->sede }}">
                                        <i class="fa fa-building-o"></i> {{ $asistencia->sede }}
                                    </span>
                                </td>
                                <td style="white-space: nowrap; font-weight: 500;">
                                    <i class="fa fa-calendar-o text-muted" style="margin-right: 3px;"></i>
                                    {{ \Illuminate\Support\Carbon::parse($asistencia->fecha_registro)->format('d/m/Y') }}
                                </td>
                                <td style="white-space: nowrap;">
                                    @if($asistencia->hora_ingreso)
                                        <span class="badge-status badge-success-subtle">
                                            <i class="fa fa-sign-in"></i> {{ $asistencia->hora_ingreso }}
                                        </span>
                                        @if($asistencia->ip_ingreso)
                                            <div style="font-size: 10px; color: #64748b; margin-top: 2px;">
                                                IP: <code>{{ $asistencia->ip_ingreso }}</code>
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap;">
                                    @if($asistencia->hora_salida)
                                        <span class="badge-status badge-info-subtle">
                                            <i class="fa fa-sign-out"></i> {{ $asistencia->hora_salida }}
                                        </span>
                                        @if($asistencia->ip_salida)
                                            <div style="font-size: 10px; color: #64748b; margin-top: 2px;">
                                                IP: <code>{{ $asistencia->ip_salida }}</code>
                                            </div>
                                        @endif
                                    @else
                                        <span class="badge-status badge-warning-subtle">
                                            <i class="fa fa-clock-o"></i> Pendiente
                                        </span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap;">
                                    @if($asistencia->dispositivo == 'MÓVIL' || stripos($asistencia->observaciones, '[Móvil]') !== false)
                                        <span class="badge" style="background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd; font-weight:600; padding:4px 8px; border-radius:6px;">
                                            <i class="fa fa-mobile"></i> Móvil
                                        </span>
                                    @else
                                        <span class="badge" style="background:#f1f5f9; color:#475569; border:1px solid #cbd5e1; font-weight:500; padding:4px 8px; border-radius:6px;">
                                            <i class="fa fa-desktop"></i> PC
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if(!empty($asistencia->latitude) && !empty($asistencia->longitude))
                                        <a href="https://www.google.com/maps?q={{ $asistencia->latitude }},{{ $asistencia->longitude }}&z=19" target="_blank" rel="noopener noreferrer" class="btn-maps" title="Abrir ubicación satelital exacta en Google Maps">
                                            <i class="fa fa-map-marker" style="color: #ef4444; font-size: 13px;"></i> Ver en Mapa
                                        </a>
                                        <div style="font-size: 10px; color: #64748b; margin-top: 2px; font-family: monospace;" title="Latitud y Longitud exacta">
                                            {{ number_format((float)$asistencia->latitude, 7) }}, {{ number_format((float)$asistencia->longitude, 7) }}
                                        </div>
                                    @else
                                        <span style="font-size: 11px; color: #94a3b8; display: inline-flex; align-items: center; gap: 4px;">
                                            <i class="fa fa-map-marker"></i> Sin GPS
                                        </span>
                                    @endif
                                </td>
                                <td style="font-size: 12px; color: #475569; max-width: 250px;">
                                    {{ $asistencia->observaciones ?: '-' }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                                <i class="fa fa-inbox" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                                No se encontraron registros de asistencias técnicas.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="/js/exportTabla/FileSaver.min.js"></script>
<script src="/js/exportTabla/Blob.min.js"></script>
<script src="/js/exportTabla/xls.core.min.js"></script>
<script src="/js/exportTabla/js/tableexport.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Inicializar TableExport para descargar la tabla a Excel
        if (typeof $ !== 'undefined' && $.fn && $.fn.tableExport) {
            try {
                $("#table9").tableExport({
                    formats: ["xlsx"],
                    position: 'top',
                    bootstrap: true,
                    fileName: "Historial_Asistencia_Tecnica_" + new Date().toISOString().slice(0, 10)
                });
            } catch (err) {
                console.warn("TableExport init error:", err);
            }
        }

        // Búsqueda / Filtro en tiempo real ultra rápido
        var inputFiltro = document.getElementById('filtroAsistencia');
        var tablaBody = document.getElementById('asistenciaTableBody');
        var contadorVisible = document.getElementById('contadorVisible');

        if (inputFiltro && tablaBody) {
            inputFiltro.addEventListener('keyup', function () {
                var query = this.value.toLowerCase().trim();
                var rows = tablaBody.getElementsByTagName('tr');
                var visibles = 0;

                for (var i = 0; i < rows.length; i++) {
                    var row = rows[i];
                    var text = row.textContent.toLowerCase();
                    if (text.indexOf(query) !== -1) {
                        row.style.display = '';
                        visibles++;
                    } else {
                        row.style.display = 'none';
                    }
                }

                if (contadorVisible) {
                    contadorVisible.textContent = visibles;
                }
            });
        }
    });
</script>
@endsection