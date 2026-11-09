@extends('layouts.soporte')
@section('title', 'Registro de Asistencia Técnica')
@section('cabecera', 'Registro de Asistencia')

@section('content')
<link rel="stylesheet" href="/js/exportTabla/css/tableexport.css">
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@php
    $isValidIp = $isValidIp ?? false;
    $puedeMarcar = $puedeMarcar ?? false;
    $tipoRol = $tipoRol ?? '';
    $ip = $ip ?? request()->ip();
    $asistenciaHoy = $asistenciaHoy ?? null;
    $sedesTecnicos = $sedesTecnicos ?? [];
    $mi_asistencia = $mi_asistencia ?? collect();
    $validIps = $validIps ?? [];
@endphp

<style>
    /* Estilos Modernos Institucionales - Módulo Asistencia */
    :root {
        --primary-blue: #004182;
        --primary-dark: #003162;
        --border-color: #e2e8f0;
        --bg-light: #f8fafc;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --success-green: #10b981;
        --warning-amber: #f59e0b;
        --danger-red: #ef4444;
    }

    .asistencia-container {
        padding: 10px 15px 30px;
    }

    .asistencia-header-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        padding: 20px 24px;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .asistencia-title-box {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .asistencia-logo {
        height: 60px;
        width: auto;
        object-fit: contain;
    }

    .asistencia-title-box h1 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: var(--primary-blue);
        line-height: 1.2;
    }

    .asistencia-title-box p {
        margin: 4px 0 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    /* Reloj Digital en Vivo */
    .digital-clock-card {
        background: var(--primary-dark);
        color: #ffffff;
        padding: 10px 18px;
        border-radius: 10px;
        text-align: right;
        min-width: 220px;
        box-shadow: 0 2px 6px rgba(0, 49, 98, 0.3);
    }

    .clock-time {
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 1px;
        font-family: 'Courier New', Courier, monospace;
        color: #38bdf8;
    }

    .clock-date {
        font-size: 11.5px;
        color: #cbd5e1;
        text-transform: capitalize;
    }

    /* Tarjetas de Acción */
    .action-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    @media (min-width: 992px) {
        .action-grid {
            grid-template-columns: 1.2fr 0.8fr;
        }
    }

    .main-action-card, .info-side-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        padding: 24px;
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        font-weight: 700;
        color: var(--primary-blue);
        border-bottom: 2px solid var(--border-color);
        padding-bottom: 12px;
        margin-bottom: 20px;
    }

    .card-heading i {
        font-size: 18px;
    }

    .form-control-modern {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 10px 14px;
        font-size: 13.5px;
        width: 100%;
        transition: all 0.2s ease;
        background: #fdfdfd;
    }

    .form-control-modern:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(0, 65, 130, 0.15);
        outline: none;
    }

    .btn-asistencia-ingreso {
        background-color: var(--primary-blue);
        color: #ffffff;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.5px;
        width: 100%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-asistencia-ingreso:hover:not(:disabled) {
        background-color: var(--primary-dark);
        box-shadow: 0 4px 10px rgba(0, 49, 98, 0.25);
    }

    .btn-asistencia-salida {
        background-color: #ef4444;
        color: #ffffff;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        width: 100%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-asistencia-salida:hover:not(:disabled) {
        background-color: #dc2626;
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.25);
    }

    .btn-asistencia-salida:disabled, .btn-asistencia-ingreso:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* Insignias de Geolocalización y Conectividad */
    .status-panel {
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 18px;
    }

    .info-badge-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px dashed #e2e8f0;
        font-size: 13px;
    }

    .info-badge-item:last-child {
        border-bottom: none;
    }

    .geo-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
    }

    .geo-pill.pending {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .geo-pill.success {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .geo-pill.warning {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
    }

    .geo-pill.info {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    /* Tarjeta resumen del día */
    .today-summary-card {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 15px;
    }

    .today-summary-title {
        color: #15803d;
        font-weight: 700;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 8px;
    }

    /* Tabla Historial */
    .history-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        padding: 20px;
    }

    .table-asistencia {
        margin-bottom: 0;
        font-size: 13px;
    }

    .table-asistencia thead th {
        background: var(--primary-blue);
        color: #ffffff;
        border: none;
        padding: 12px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
    }

    .table-asistencia tbody td {
        padding: 12px;
        vertical-align: middle;
        border-top: 1px solid var(--border-color);
    }

    .badge-time {
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 600;
        padding: 3px 7px;
        border-radius: 4px;
    }

    .badge-time.in {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .badge-time.out {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .btn-maps-link {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11.5px;
        font-weight: 600;
        color: #0284c7;
        background: #e0f2fe;
        padding: 3px 8px;
        border-radius: 4px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-maps-link:hover {
        background: #bae6fd;
        color: #0369a1;
        text-decoration: none;
    }
</style>

<div class="asistencia-container">
    <!-- Header Principal -->
    <div class="asistencia-header-card">
        <div class="asistencia-title-box">
            <img src="/img/icono.png" class="asistencia-logo" alt="Rama Judicial">
            <div>
                <h1>Registro de Asistencia Técnica</h1>
                <p>Dirección Seccional de Administración Judicial de Cali &bull; Área de Soporte Onsite</p>
            </div>
        </div>

        <!-- Reloj en Tiempo Real -->
        <div class="digital-clock-card">
            <div id="liveClock" class="clock-time">--:--:-- --</div>
            <div id="liveDate" class="clock-date">Cargando fecha...</div>
        </div>
    </div>

    <!-- ESTADO DE CONECTIVIDAD E IP -->
    @if(!$isValidIp)
        <div class="alert alert-info" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 14px 20px; margin-bottom: 22px; color: #166534; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);">
            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <i class="fa fa-info-circle" style="font-size: 20px; color: #15803d;"></i>
                <div style="font-size: 13.5px;">
                    Conexión detectada desde la IP <strong><code>{{ $ip }}</code></strong>. Su asistencia se registrará con fecha, hora, dirección IP, tipo de dispositivo y coordenadas GPS.
                </div>
            </div>
        </div>
    @endif

    <!-- Sección de Acciones: Registro de Ingreso / Salida y Estado GPS -->
    <div class="action-grid">
        <!-- Columna Izquierda: Formulario de Ingreso -->
        <div class="main-action-card">
            <div class="card-heading">
                <i class="fa fa-sign-in"></i>
                <span>1. Registro de Ingreso Laboral</span>
            </div>

            @if(empty($asistenciaHoy))
                <form id="asistenciaForm" action="{{ url('tecnico/soporte/asistencia/ingreso') }}" method="POST">
                    @csrf
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                    <input type="hidden" name="gps_accuracy" id="gps_accuracy">
                    <input type="hidden" name="dispositivo" class="dispositivo-hidden-field" value="ESCRITORIO">

                    <div class="form-group mb-3">
                        <label for="sede"><i class="fa fa-building-o text-primary"></i> * Sede de Trabajo:</label>
                        <select class="form-control-modern @error('sede') is-invalid @enderror" id="sede" name="sede" required>
                            <option value="">-- Seleccione Sede de Trabajo --</option>
                            @foreach($sedesTecnicos + ['OTRO' => 'OTRO (Especificar)'] as $key => $value)
                                <option value="{{ $key }}" @selected(old('sede') == $key)>{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('sede')
                            <small class="text-danger"><strong>{{ $message }}</strong></small>
                        @enderror
                    </div>

                    <div class="form-group mb-3" id="otherSedeContainer" style="display: none;">
                        <label for="other_sede"><i class="fa fa-pencil text-primary"></i> * Especifique Otra Sede:</label>
                        <input class="form-control-modern @error('other_sede') is-invalid @enderror" 
                               type="text" 
                               name="other_sede" 
                               id="other_sede" 
                               placeholder="Ingrese el nombre o despacho de la sede" 
                               value="{{ old('other_sede') }}">
                        @error('other_sede')
                            <small class="text-danger"><strong>{{ $message }}</strong></small>
                        @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label for="observaciones"><i class="fa fa-commenting-o text-primary"></i> Observaciones (Opcional):</label>
                        <input class="form-control-modern @error('observaciones') is-invalid @enderror" 
                               type="text" 
                               name="observaciones" 
                               id="observaciones" 
                               placeholder="Observaciones de ingreso, novedades o actividades del día" 
                               value="{{ old('observaciones') }}">
                        @error('observaciones')
                            <small class="text-danger"><strong>{{ $message }}</strong></small>
                        @enderror
                    </div>

                    <button type="submit" id="btnSubmitIngreso" class="btn-asistencia-ingreso">
                        <i class="fa fa-check-circle"></i>
                        <span>REGISTRAR INGRESO AHORA</span>
                    </button>
                </form>
            @else
                <!-- Si ya registró ingreso -->
                <div class="today-summary-card">
                    <div class="today-summary-title">
                        <i class="fa fa-check-circle"></i>
                        <span>Ingreso Registrado con Éxito para Hoy</span>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; margin-top: 8px;">
                        <div><strong>Sede:</strong> {{ $asistenciaHoy->sede }}</div>
                        <div><strong>Hora de Ingreso:</strong> <span class="badge-time in">{{ $asistenciaHoy->hora_ingreso }}</span></div>
                        <div><strong>Fecha:</strong> {{ $asistenciaHoy->fecha_registro }}</div>
                        <div><strong>IP Ingreso:</strong> {{ $asistenciaHoy->ip_ingreso }}</div>
                        @if($asistenciaHoy->dispositivo)
                            <div><strong>Dispositivo:</strong> <span class="badge" style="background:#e0f2fe; color:#0369a1;"><i class="fa {{ $asistenciaHoy->dispositivo == 'MÓVIL' ? 'fa-mobile' : 'fa-desktop' }}"></i> {{ $asistenciaHoy->dispositivo }}</span></div>
                        @endif
                    </div>
                    @if($asistenciaHoy->latitude && $asistenciaHoy->longitude)
                        <div style="margin-top: 10px;">
                            <strong>Ubicación GPS Satelital:</strong>
                            <a href="https://www.google.com/maps?q={{ $asistenciaHoy->latitude }},{{ $asistenciaHoy->longitude }}&z=19" 
                               target="_blank" 
                               class="btn-maps-link"
                               title="Abrir ubicación satelital de alta precisión en Google Maps">
                                <i class="fa fa-map-marker text-danger"></i> Ver en Google Maps ({{ number_format((float)$asistenciaHoy->latitude, 7) }}, {{ number_format((float)$asistenciaHoy->longitude, 7) }})
                            </a>
                        </div>
                    @endif
                    @if($asistenciaHoy->observaciones)
                        <div style="margin-top: 8px; font-style: italic; color: #475569;">
                            <strong>Observaciones:</strong> {{ $asistenciaHoy->observaciones }}
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Columna Derecha: Salida y Estado de Ubicación -->
        <div class="info-side-card">
            <div class="card-heading">
                <i class="fa fa-map-marker"></i>
                <span>2. Conectividad, Dispositivo y Salida</span>
            </div>

            <!-- Panel de Estado Conectividad, Dispositivo & GPS -->
            <div class="status-panel">
                <div class="info-badge-item">
                    <span class="badge-label"><i class="fa fa-wifi text-muted"></i> Su Dirección IP:</span>
                    <span style="font-weight: 700; color: #1e293b;">
                        {{ $ip }}
                        @if($isValidIp)
                            <span class="badge" style="background: #dcfce7; color: #166534; font-size: 10.5px; margin-left: 4px;">Autorizada</span>
                        @else
                            <span class="badge" style="background: #fee2e2; color: #991b1b; font-size: 10.5px; margin-left: 4px;">Externa</span>
                        @endif
                    </span>
                </div>

                <div class="info-badge-item">
                    <span class="badge-label"><i class="fa fa-user-circle text-muted"></i> Estado de Permiso:</span>
                    @if($isValidIp)
                        <span class="badge" style="background: #dcfce7; color: #15803d; font-size: 11px;">
                            <i class="fa fa-check"></i> Red Judicial Autorizada
                        </span>
                    @else
                        <span class="badge" style="background: #e0f2fe; color: #0369a1; font-size: 11px;">
                            <i class="fa fa-globe"></i> Conexión Externa / Red Móvil
                        </span>
                    @endif
                </div>

                <div class="info-badge-item">
                    <span class="badge-label"><i class="fa fa-desktop text-muted" id="deviceIcon"></i> Dispositivo:</span>
                    <span id="deviceStatusBadge" class="geo-pill info" style="background: #f1f5f9; color: #334155;">
                        Detectando dispositivo...
                    </span>
                </div>

                <div class="info-badge-item" style="flex-wrap: wrap; gap: 6px;">
                    <span class="badge-label"><i class="fa fa-crosshairs text-muted"></i> Ubicación GPS:</span>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span id="geoStatusBadge" class="geo-pill pending">
                            <i class="fa fa-spinner fa-spin"></i> Sincronizando satélites GPS...
                        </span>
                        <button type="button" onclick="recalibrarGps()" class="btn btn-xs" style="font-size: 11px; padding: 3px 8px; border-radius: 6px; background: #ffffff; border: 1px solid #004182; color: #004182; font-weight: 600; cursor: pointer;" title="Forzar lectura satelital inmediata">
                            <i class="fa fa-refresh"></i> Recalibrar GPS
                        </button>
                    </div>
                </div>
            </div>

            <!-- Botón / Estado de Salida -->
            <div style="margin-top: 20px;">
                <label style="font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 8px; display: block;">
                    <i class="fa fa-sign-out text-danger"></i> Cierre de Jornada (Salida):
                </label>

                @if(!empty($asistenciaHoy) && empty($asistenciaHoy->hora_salida))
                    <form id="salidaForm" action="{{ url('tecnico/soporte/asistencia/salida') }}" method="POST">
                        @csrf
                        <input type="hidden" name="latitude" id="latitude_salida">
                        <input type="hidden" name="longitude" id="longitude_salida">
                        <input type="hidden" name="gps_accuracy" id="gps_accuracy_salida">
                        <input type="hidden" name="dispositivo" class="dispositivo-hidden-field" value="ESCRITORIO">
                        <button type="submit" id="btnSubmitSalida" class="btn-asistencia-salida">
                            <i class="fa fa-sign-out"></i>
                            <span>REGISTRAR SALIDA AHORA</span>
                        </button>
                    </form>
                @elseif(!empty($asistenciaHoy) && !empty($asistenciaHoy->hora_salida))
                    <div style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; text-align: center; color: #334155;">
                        <i class="fa fa-check-square-o text-success" style="font-size: 20px;"></i>
                        <div style="font-weight: 700; margin-top: 4px;">Jornada del día finalizada</div>
                        <div style="font-size: 12.5px; color: #64748b;">
                            Salida registrada a las: <span class="badge-time out">{{ $asistenciaHoy->hora_salida }}</span>
                        </div>
                    </div>
                @else
                    <button type="button" class="btn-asistencia-salida" onclick="alertaSalidaSinIngreso()" style="opacity: 0.85; cursor: pointer;" title="Haga clic para más información">
                        <i class="fa fa-lock"></i>
                        <span>REGISTRAR SALIDA (Pendiente Ingreso)</span>
                    </button>
                    <small style="color: #64748b; display: block; margin-top: 6px; text-align: center;">
                        Primero debe registrar su ingreso hoy para poder registrar la salida.
                    </small>
                @endif
            </div>
        </div>
    </div>

    <!-- Historial de Asistencia -->
    <div class="history-card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 16px;">
            <div class="card-heading" style="border-bottom: none; margin-bottom: 0; padding-bottom: 0;">
                <i class="fa fa-history"></i>
                <span>Mi Historial de Asistencias (Últimos 15 días)</span>
            </div>
            <span style="font-size: 12.5px; color: #64748b;">Total registros recientes: <strong>{{ count($mi_asistencia) }}</strong></span>
        </div>

        <div class="table-responsive">
            <table id="tableAsistencia" class="table table-bordered table-striped table-asistencia">
                <thead>
                    <tr> 
                        <th>Sede</th>
                        <th>Fecha</th>
                        <th>Dispositivo</th>
                        <th>Hora Ingreso</th>
                        <th>Hora Salida</th>
                        <th>Ubicación GPS</th>
                        <th>IP Ingreso</th>
                        <th>Observaciones</th>
                    </tr>
                </thead> 
                <tbody>
                    @forelse($mi_asistencia as $asistencia)
                        <tr>
                            <td><strong>{{ $asistencia->sede }}</strong></td>
                            <td>{{ $asistencia->fecha_registro }}</td>
                            <td>
                                @if($asistencia->dispositivo == 'MÓVIL' || stripos($asistencia->observaciones, '[Móvil]') !== false)
                                    <span class="badge" style="background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd; font-weight:600;">
                                        <i class="fa fa-mobile"></i> Móvil
                                    </span>
                                @else
                                    <span class="badge" style="background:#f1f5f9; color:#475569; border:1px solid #cbd5e1; font-weight:500;">
                                        <i class="fa fa-desktop"></i> PC
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-time in">
                                    <i class="fa fa-clock-o"></i> {{ $asistencia->hora_ingreso ?? '--:--' }}
                                </span>
                            </td>
                            <td>
                                @if($asistencia->hora_salida)
                                    <span class="badge-time out">
                                        <i class="fa fa-clock-o"></i> {{ $asistencia->hora_salida }}
                                    </span>
                                @else
                                    <span style="color: #94a3b8; font-style: italic; font-size: 11.5px;">Sin registrar</span>
                                @endif
                            </td>
                            <td>
                                @if($asistencia->latitude && $asistencia->longitude)
                                    <a href="https://www.google.com/maps?q={{ $asistencia->latitude }},{{ $asistencia->longitude }}&z=19" 
                                       target="_blank" 
                                       class="btn-maps-link" 
                                       title="Ver ubicación satelital exacta (Lat: {{ $asistencia->latitude }}, Lng: {{ $asistencia->longitude }})">
                                        <i class="fa fa-map-marker text-danger"></i> Ver Mapa
                                    </a>
                                @else
                                    <span style="color: #94a3b8; font-size: 11.5px;">No registrada</span>
                                @endif
                            </td>
                            <td><small style="color: #64748b;">{{ $asistencia->ip_ingreso ?? 'N/D' }}</small></td>
                            <td><small>{{ $asistencia->observaciones ?: 'Sin observaciones' }}</small></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center" style="padding: 25px; color: #64748b;">
                                <i class="fa fa-info-circle" style="font-size: 18px; margin-bottom: 6px;"></i>
                                <p style="margin: 0;">No se registran asistencias recientes en los últimos días.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Scripts de Exportación -->
<script src="/js/exportTabla/FileSaver.min.js"></script>
<script src="/js/exportTabla/Blob.min.js"></script>
<script src="/js/exportTabla/xls.core.min.js"></script>
<script src="/js/exportTabla/js/tableexport.js"></script>

<script>
    // Reloj Digital en Tiempo Real
    function updateClock() {
        const now = new Date();
        const optionsTime = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
        const optionsDate = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        
        const clockEl = document.getElementById('liveClock');
        const dateEl = document.getElementById('liveDate');
        
        if (clockEl) clockEl.innerText = now.toLocaleTimeString('es-CO', optionsTime);
        if (dateEl) dateEl.innerText = now.toLocaleDateString('es-CO', optionsDate);
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Detección de Dispositivo Móvil
    const isMobileDevice = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || (window.innerWidth <= 768);

    function initDeviceDetection() {
        const badgeDev = document.getElementById('deviceStatusBadge');
        const iconDev = document.getElementById('deviceIcon');
        const fieldsDisp = document.querySelectorAll('.dispositivo-hidden-field');

        if (isMobileDevice) {
            fieldsDisp.forEach(f => f.value = 'MÓVIL');
            if (badgeDev) {
                badgeDev.className = 'geo-pill info';
                badgeDev.style.background = '#e0f2fe';
                badgeDev.style.color = '#0369a1';
                badgeDev.innerHTML = '<i class="fa fa-mobile"></i> Móvil (GPS Obligatorio)';
            }
            if (iconDev) {
                iconDev.className = 'fa fa-mobile text-primary';
            }
        } else {
            fieldsDisp.forEach(f => f.value = 'ESCRITORIO');
            if (badgeDev) {
                badgeDev.className = 'geo-pill info';
                badgeDev.style.background = '#f1f5f9';
                badgeDev.style.color = '#475569';
                badgeDev.innerHTML = '<i class="fa fa-desktop"></i> Computador de Escritorio';
            }
        }
    }

    // Captura Automática de Geolocalización GPS de Alta Precisión
    let gpsCoords = { latitude: null, longitude: null, accuracy: null };
    let gpsWatchId = null;
    let bestAccuracy = null;

    function applyGpsCoordinates(lat, lng, accuracy) {
        gpsCoords.latitude = lat;
        gpsCoords.longitude = lng;
        gpsCoords.accuracy = accuracy;

        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const accInput = document.getElementById('gps_accuracy');
        const latSalida = document.getElementById('latitude_salida');
        const lngSalida = document.getElementById('longitude_salida');
        const accSalida = document.getElementById('gps_accuracy_salida');
        const badge = document.getElementById('geoStatusBadge');

        // Formatear con precisión exacta de 7 decimales (~1 centímetro)
        const latExacta = typeof lat === 'number' ? lat.toFixed(7) : lat;
        const lngExacta = typeof lng === 'number' ? lng.toFixed(7) : lng;
        const accMetros = accuracy ? Math.round(accuracy) : null;

        if (latInput) latInput.value = latExacta;
        if (lngInput) lngInput.value = lngExacta;
        if (accInput && accMetros) accInput.value = `±${accMetros}m`;

        if (latSalida) latSalida.value = latExacta;
        if (lngSalida) lngSalida.value = lngExacta;
        if (accSalida && accMetros) accSalida.value = `±${accMetros}m`;

        if (badge) {
            let nivelPrecision = 'Calibrando';
            let colorClase = 'info';
            let icono = 'fa-crosshairs';

            if (accMetros !== null) {
                if (accMetros <= 15) {
                    nivelPrecision = `Excelente (±${accMetros} m)`;
                    colorClase = 'success';
                    icono = 'fa-check-circle';
                } else if (accMetros <= 40) {
                    nivelPrecision = `Buena (±${accMetros} m)`;
                    colorClase = 'success';
                    icono = 'fa-map-marker';
                } else {
                    nivelPrecision = `Aproximada (±${accMetros} m)`;
                    colorClase = 'warning';
                    icono = 'fa-bullseye';
                }
            }

            badge.className = `geo-pill ${colorClase}`;
            badge.innerHTML = `<i class="fa ${icono}"></i> GPS: ${latExacta}, ${lngExacta} &bull; ${nivelPrecision}`;
            badge.title = `Lat: ${latExacta}, Lng: ${lngExacta}, Margen de error: ±${accMetros || 'N/A'} metros`;
        }
    }

    function initGeolocation(callbackSuccess, callbackError) {
        const badge = document.getElementById('geoStatusBadge');

        if (!navigator.geolocation) {
            if (badge) {
                badge.className = 'geo-pill warning';
                badge.innerHTML = '<i class="fa fa-exclamation-triangle"></i> GPS no compatible';
            }
            if (callbackError) callbackError('No compatible');
            return;
        }

        if (badge && !gpsCoords.latitude) {
            badge.className = 'geo-pill pending';
            badge.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sincronizando satélites GPS en tiempo real...';
        }

        const geoOptions = {
            enableHighAccuracy: true,
            timeout: 20000,
            maximumAge: 0 // Sin caché: fuerza lectura directa del sensor GPS
        };

        // 1. Obtener lectura inicial inmediata
        navigator.geolocation.getCurrentPosition(
            function (pos) {
                bestAccuracy = pos.coords.accuracy;
                applyGpsCoordinates(pos.coords.latitude, pos.coords.longitude, pos.coords.accuracy);
                if (callbackSuccess) callbackSuccess(pos.coords);
            },
            function (err) {
                console.warn('Aviso de geolocalización:', err.message);
                if (badge && !gpsCoords.latitude) {
                    badge.className = 'geo-pill warning';
                    let motivo = err.code === 1 ? 'Permiso denegado por el usuario' : 'Buscando señal de satélites GPS...';
                    badge.innerHTML = `<i class="fa fa-info-circle"></i> ${motivo}`;
                }
                if (callbackError) callbackError(err);
            },
            geoOptions
        );

        // 2. watchPosition para refinamiento continuo por satélites
        if (gpsWatchId) {
            navigator.geolocation.clearWatch(gpsWatchId);
        }

        gpsWatchId = navigator.geolocation.watchPosition(
            function (pos) {
                if (bestAccuracy === null || pos.coords.accuracy <= bestAccuracy || !gpsCoords.latitude) {
                    bestAccuracy = pos.coords.accuracy;
                    applyGpsCoordinates(pos.coords.latitude, pos.coords.longitude, pos.coords.accuracy);
                }
            },
            function (err) {
                console.warn('watchPosition GPS:', err.message);
            },
            geoOptions
        );
    }

    function recalibrarGps() {
        bestAccuracy = null;
        initGeolocation(function (coords) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'success',
                    title: 'GPS Calibrado con Éxito',
                    html: `<b>Latitud:</b> ${coords.latitude.toFixed(7)}<br><b>Longitud:</b> ${coords.longitude.toFixed(7)}<br><b>Precisión:</b> ±${Math.round(coords.accuracy)} metros`,
                    timer: 2500,
                    showConfirmButton: false
                });
            }
        });
    }

    // Inicializar al cargar el DOM
    document.addEventListener('DOMContentLoaded', function () {
        initDeviceDetection();
        initGeolocation();

        // Inicializar exportación si jQuery y tableExport están disponibles
        if (window.jQuery && jQuery().tableExport) {
            try {
                $("#tableAsistencia").tableExport({
                    formats: ["xlsx"],
                    position: 'top',
                    bootstrap: true,
                    fileName: "Mi_Asistencia_Tecnica",
                });
            } catch (e) {
                console.warn("TableExport init:", e);
            }
        }

        // Control dinámico de otra sede
        const selectSede = document.getElementById('sede');
        const otherContainer = document.getElementById('otherSedeContainer');
        const otherInput = document.getElementById('other_sede');

        if (selectSede && otherContainer) {
            selectSede.addEventListener('change', function () {
                if (this.value === 'OTRO') {
                    otherContainer.style.display = 'block';
                    if (otherInput) otherInput.required = true;
                } else {
                    otherContainer.style.display = 'none';
                    if (otherInput) {
                        otherInput.required = false;
                        otherInput.value = '';
                    }
                }
            });
            if (selectSede.value === 'OTRO') {
                otherContainer.style.display = 'block';
            }
        }

        // Manejo del formulario de Ingreso con Validación Móvil y SweetAlert
        const formIngreso = document.getElementById('asistenciaForm');
        if (formIngreso) {
            formIngreso.addEventListener('submit', function (e) {
                const sedeVal = document.getElementById('sede').value;
                if (!sedeVal) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Sede requerida',
                        text: 'Por favor seleccione la sede donde prestará soporte hoy.',
                        confirmButtonColor: '#004182'
                    });
                    return;
                }

                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');

                // Si es dispositivo móvil, es OBLIGATORIO capturar datos de ubicación
                if (isMobileDevice && (!latInput.value || !lngInput.value)) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Ubicación GPS Requerida',
                        text: 'Al marcar desde un dispositivo móvil es obligatorio registrar los datos de ubicación GPS. Por favor activa la ubicación de tu celular y permite el acceso.',
                        confirmButtonColor: '#004182',
                        confirmButtonText: '<i class="fa fa-crosshairs"></i> Activar y Reintentar',
                        showCancelButton: true,
                        cancelButtonText: 'Cancelar'
                    }).then((res) => {
                        if (res.isConfirmed) {
                            initGeolocation(function () {
                                formIngreso.submit();
                            }, function () {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'No se obtuvo GPS',
                                    text: 'Por favor concede los permisos de ubicación en tu navegador para continuar con la marcación móvil.',
                                    confirmButtonColor: '#004182'
                                });
                            });
                        }
                    });
                    return;
                }

                const btn = document.getElementById('btnSubmitIngreso');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Registrando ingreso...';
                }
            });
        }

        // Manejo del formulario de Salida con confirmación SweetAlert y Validación Móvil
        const formSalida = document.getElementById('salidaForm');
        if (formSalida) {
            formSalida.addEventListener('submit', function (e) {
                e.preventDefault();
                const latSalida = document.getElementById('latitude_salida');
                const lngSalida = document.getElementById('longitude_salida');

                if (isMobileDevice && (!latSalida.value || !lngSalida.value)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Ubicación GPS Requerida',
                        text: 'Al marcar la salida desde un dispositivo móvil es obligatorio registrar la ubicación GPS.',
                        confirmButtonColor: '#004182',
                        confirmButtonText: '<i class="fa fa-crosshairs"></i> Capturar GPS',
                        showCancelButton: true,
                        cancelButtonText: 'Cancelar'
                    }).then((res) => {
                        if (res.isConfirmed) {
                            initGeolocation(function () {
                                procesarEnvioSalida();
                            });
                        }
                    });
                    return;
                }

                procesarEnvioSalida();

                function procesarEnvioSalida() {
                    Swal.fire({
                        title: '¿Registrar Salida?',
                        text: 'Se registrará la hora de culminación de su jornada laboral de hoy.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fa fa-sign-out"></i> Sí, registrar salida',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const btn = document.getElementById('btnSubmitSalida');
                            if (btn) {
                                btn.disabled = true;
                                btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Registrando salida...';
                            }
                            formSalida.submit();
                        }
                    });
                }
            });
        }
    });
    // Funciones SweetAlert para alertas interactivas
    function alertaRedNoAutorizada() {
        Swal.fire({
            icon: 'warning',
            title: 'Acceso Restringido por Red IP',
            html: `Su dirección IP actual es <b>{{ $ip }}</b>.<br><br>Para registrar asistencia debe conectarse a una de las redes autorizadas de las sedes judiciales de Cali o contar con rol <b>VIAJERO</b> o <b>COORDINADOR</b>.<br><br><small style="color: #64748b;">Si requiere autorización de esta red, contacte al administrador en <b>tecnicosoporte@disajcali.gov.co</b>.</small>`,
            confirmButtonColor: '#004182',
            confirmButtonText: 'Entendido'
        });
    }

    function alertaSalidaSinIngreso() {
        Swal.fire({
            icon: 'info',
            title: 'Ingreso del Día Pendiente',
            text: 'Primero debe registrar su ingreso de hoy para poder marcar la salida laboral.',
            confirmButtonColor: '#004182',
            confirmButtonText: 'Entendido'
        });
    }
</script>

@endsection
