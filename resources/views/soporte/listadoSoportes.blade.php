@extends('layouts.soporte')
@if( auth()->user()->rol == 1)
 @section('title', 'Listado de Soportes Admin')
@else
 @section('title', 'Listado de Soportes Técnico')
@endif

@section('cabecera', 'Listado de Soportes Pendientes')

@section('content')
<link rel="stylesheet" href="/js/exportTabla/css/tableexport.css">
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* ==========================================================================
   ESTILO MODERNO MONOCROMÁTICO INSTITUCIONAL - SIN DEGRADADOS Y CON ANIMACIONES
   ========================================================================== */
@keyframes fadeInContainer {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulseBadgePending {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}

.soporte-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
    margin-bottom: 22px;
    overflow: hidden;
    animation: fadeInContainer 0.3s ease-out;
}

.soporte-header-bar {
    background-color: #004182;
    color: #ffffff;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.soporte-header-bar h2 {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    color: #ffffff;
    display: flex;
    align-items: center;
    gap: 10px;
}

.soporte-badge-counter {
    background-color: #ffffff;
    color: #004182;
    padding: 5px 14px;
    border-radius: 9999px;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.soporte-filter-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 16px 20px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    animation: fadeInContainer 0.35s ease-out;
}

/* Tabla moderna plana con micro-animaciones */
.soporte-table-wrapper {
    overflow-x: auto;
    border-radius: 6px;
}

.soporte-table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
    width: 100%;
}

.soporte-table thead th {
    background-color: #004182 !important;
    color: #ffffff !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    border: none !important;
    padding: 13px 12px !important;
    vertical-align: middle !important;
    white-space: nowrap;
}

.soporte-table thead th:first-child {
    border-top-left-radius: 6px;
}

.soporte-table thead th:last-child {
    border-top-right-radius: 6px;
}

.soporte-table tbody td, 
.soporte-table tbody th {
    vertical-align: middle !important;
    font-size: 12px !important;
    padding: 11px 12px !important;
    border-bottom: 1px solid #f1f5f9 !important;
    border-top: none !important;
    border-left: none !important;
    border-right: none !important;
    font-weight: normal !important;
    color: #1e293b !important;
}

.soporte-table tbody tr {
    transition: background-color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
}

.soporte-table tbody tr:hover {
    background-color: #f8fafc !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 65, 130, 0.06);
}

/* Badges de estado planos */
.badge-solid {
    display: inline-block;
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 9999px;
    text-transform: uppercase;
    line-height: 1.2;
    white-space: nowrap;
}

.badge-solid-pending {
    background-color: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
    animation: pulseBadgePending 2.5s infinite ease-in-out;
}

.badge-solid-firma {
    background-color: #e0e7ff;
    color: #3730a3;
    border: 1px solid #c7d2fe;
}

.badge-solid-closed {
    background-color: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

/* Botones con estilo plano y micro-animaciones */
.btn-solid {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 6px;
    border: 1px solid transparent;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    white-space: nowrap;
    line-height: 1.3;
}

.btn-solid:hover:not(:disabled) {
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
}

.btn-solid:active:not(:disabled) {
    transform: translateY(0);
    box-shadow: none;
}

.btn-solid-primary {
    background-color: #004182;
    color: #ffffff !important;
    border-color: #004182;
}

.btn-solid-primary:hover:not(:disabled) {
    background-color: #002d5a;
    border-color: #002d5a;
}

.btn-solid-danger {
    background-color: #dc2626;
    color: #ffffff !important;
    border-color: #dc2626;
}

.btn-solid-danger:hover:not(:disabled) {
    background-color: #b91c1c;
    border-color: #b91c1c;
}

.btn-solid-warning {
    background-color: #d97706;
    color: #ffffff !important;
    border-color: #d97706;
}

.btn-solid-warning:hover:not(:disabled) {
    background-color: #b45309;
    border-color: #b45309;
}

.btn-solid-success {
    background-color: #16a34a;
    color: #ffffff !important;
    border-color: #16a34a;
}

.btn-solid-success:hover:not(:disabled) {
    background-color: #15803d;
    border-color: #15803d;
}

/* Botón deshabilitado cuando no es el técnico creador */
.btn-solid-disabled, 
.btn-solid:disabled {
    background-color: #e2e8f0 !important;
    color: #94a3b8 !important;
    border-color: #cbd5e1 !important;
    cursor: not-allowed !important;
    opacity: 0.75;
    transform: none !important;
    box-shadow: none !important;
    pointer-events: auto !important;
}

.acciones-flex {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: center;
}
</style>

<!-- ENCABEZADO MODERNO MONOCROMÁTICO -->
<div class="soporte-card">
    <div class="soporte-header-bar">
        <h2>
            <i class="fa fa-list-alt"></i> 
            @if($verTodos ?? false)
                Listado General de Soportes Técnicos
            @else
                Mis Soportes y Requerimientos Asignados
            @endif
        </h2>
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            @if($esCoordinador ?? false)
                @if($verTodos ?? false)
                    <a href="{{ route('listado.soportes.servicio') }}" class="btn-solid" style="font-size: 11.5px; padding: 5px 12px; background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.4); color: #fff !important;">
                        <i class="fa fa-user"></i> Ver solo mis requerimientos
                    </a>
                @else
                    <a href="{{ route('listado.soportes.servicio') }}?ver=todos" class="btn-solid" style="font-size: 11.5px; padding: 5px 12px; background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.4); color: #fff !important;">
                        <i class="fa fa-users"></i> Ver requerimientos de todos
                    </a>
                @endif
            @endif
            <div class="soporte-badge-counter">
                <i class="fa fa-folder-open-o"></i> @if($verTodos ?? false) Total Activos @else Mis Casos @endif: {{ count($soportes ?? []) }}
            </div>
        </div>
    </div>
</div>

<!-- BANNER INFORMATIVO -->
<div style="background: #eff6ff; border-left: 4px solid #004182; padding: 12px 18px; margin-bottom: 20px; border-radius: 0 6px 6px 0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <div style="font-size: 13px; color: #1e293b;">
        <i class="fa fa-check-circle" style="color: #004182; font-size: 15px; margin-right: 6px;"></i>
        @if($verTodos ?? false)
            <strong>Modo Coordinación:</strong> Visualizando todos los soportes técnicos del sistema.
        @else
            <strong>Mis Requerimientos:</strong> Se listan exclusivamente <strong>sus requerimientos</strong> asignados. Puede tramitarlos o <strong>eliminarlos</strong> cuando lo requiera usando el botón rojo <strong>Eliminar</strong>.
        @endif
    </div>
    <div style="font-size: 12.5px; font-weight: 600; color: #004182;">
        <i class="fa fa-user-circle"></i> {{ auth()->user()->name }} {{ auth()->user()->lastname }}
    </div>
</div>

<!-- TARJETA DE REENVÍO RÁPIDO DE CORREO -->
<div class="soporte-filter-card">
    <form action="{{ route('tecnico.siniestro.reenviar.correo') }}" method="POST" style="margin-bottom: 0;">
        @csrf
        <div class="row" style="display: flex; align-items: flex-end; flex-wrap: wrap; gap: 12px;">
            <div class="col-xs-12 col-sm-6 col-md-4" style="margin-bottom: 0;">
                <label for="num_caso" style="font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block;">
                    <i class="fa fa-envelope-o"></i> Reenviar Correo de Caso:
                </label>
                <div class="input-group" style="width: 100%;">
                    <input class="form-control @error('num_caso') is-invalid @enderror" 
                           placeholder="Ej: ON-12345 o número de caso" 
                           autocomplete="off" 
                           type="text" 
                           name="num_caso" 
                           id="num_caso" 
                           value="{{ old('num_caso') }}" 
                           style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; box-shadow: none;">
                </div>
                @error('num_caso')
                    <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-xs-12 col-sm-4 col-md-3" style="margin-bottom: 0;">
                <button class="btn-solid btn-solid-success" type="submit" style="height: 38px; padding: 0 18px;">
                    <i class="fa fa-paper-plane-o"></i> Reenviar Correo
                </button>
            </div>
        </div>
    </form>
</div>

<!-- TABLA DE SOPORTES CON ESTILO PLANO MODERNO Y ANIMACIONES -->
<div class="soporte-card">
    <div style="padding: 16px 20px;">
        <div class="soporte-table-wrapper table-responsive">
            <table id="table9" class="table soporte-table" style="width: 100%; margin-bottom: 0;">
                <thead>
                    <tr>
                        <th style="min-width: 110px;">NUM CASO</th>
                        <th style="min-width: 130px;">FECHA HORA</th>
                        <th>MEDIO</th>
                        <th>SECCIONAL</th>
                        <th>DESPACHO</th>
                        <th>USUARIO</th>
                        <th>FALLA</th>
                        <th>ESTADO</th>
                        <th>TÉCNICO ASIGNADO</th>
                        <th style="min-width: 170px; text-align: center;">ACCIONES</th>
                        <th style="min-width: 190px;">REASIGNAR</th>
                        @if(auth()->user()->email == "jbolivarr@disajcali.gov.co")
                            <th style="text-align: center;">EDITAR</th>
                        @endif
                    </tr>
                </thead>

                @if(!empty($soportes) && count($soportes) > 0)
                    <tbody class="buscar">
                        @foreach($soportes as $listad)
                            @php
                                // Validación de creador / dueño del caso
                                $esCreador = ((int)$listad->tecnico_id === (int)auth()->user()->id || 
                                              (!empty($listad->nombre_tecnico) && stripos($listad->nombre_tecnico, auth()->user()->name) !== false) || 
                                              auth()->user()->tipo_rol === 'COORDINADOR' || 
                                              (string)auth()->user()->rol === '1' ||
                                              auth()->user()->email === 'tecnicosoporte@disajcali.gov.co');
                                $esEliminable = ($listad->estado_soporte !== 'CERRADO' && empty($listad->firma));
                            @endphp
                            <tr>
                                <th scope="row" style="font-weight: 700; color: #004182;">
                                    {{ $listad->num_caso }}
                                </th>
                                <td>
                                    <small style="color: #64748b;"><i class="fa fa-calendar"></i> {{ $listad->fecha_solicitud }}</small><br>
                                    <small style="color: #64748b;"><i class="fa fa-clock-o"></i> {{ $listad->hora_solicitud }}</small>
                                </td>
                                <td>{{ $listad->medio_solicitud }}</td>
                                <td>{{ $listad->seccional }}</td>
                                <td>{{ $listad->despacho }}</td>
                                <td>
                                    <strong>{{ $listad->nombre }} {{ $listad->apellido }}</strong>
                                    @if(!empty($listad->telefono))
                                        <br><small class="text-muted"><i class="fa fa-phone"></i> {{ $listad->telefono }}</small>
                                    @endif
                                </td>
                                <td style="max-width: 220px;">
                                    <div style="max-height: 70px; overflow-y: auto; font-size: 11px; line-height: 1.4;">
                                        {{ $listad->falla_reportada }}
                                    </div>
                                </td>
                                <td>
                                    @if($listad->estado_soporte == 'PENDIENTE')
                                        <span class="badge-solid badge-solid-pending">Pendiente</span>
                                    @elseif($listad->estado_soporte == 'PENDIENTE_FIRMA')
                                        <span class="badge-solid badge-solid-firma">Pendiente Firma</span>
                                    @elseif($listad->estado_soporte == 'CERRADO')
                                        <span class="badge-solid badge-solid-closed">Cerrado</span>
                                    @else
                                        <span class="badge-solid" style="background:#f1f5f9; color:#475569;">{{ $listad->estado_soporte }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-weight: 600; color: #334155;">{{ $listad->nombre_tecnico ?: 'Sin Asignar' }}</span>
                                </td>
                                <td style="text-align: center;">
                                    <div class="acciones-flex">
                                        <!-- BOTÓN TRAMITAR -->
                                        <a href="{{ route('tramitar.soporte.servicio', $listad->id) }}" 
                                           class="btn-solid btn-solid-primary" 
                                           target="_blank" 
                                           title="Tramitar Soporte">
                                            <i class="fa fa-pencil"></i> Tramitar
                                        </a>

                                        <!-- BOTÓN ELIMINAR (Habilitado para sus requerimientos) -->
                                        @if($esCreador && $esEliminable)
                                            <form action="{{ url('tecnico/soporte/eliminar/soporte/' . $listad->id) }}" 
                                                  method="POST" 
                                                  class="form-eliminar-soporte" 
                                                  style="display: inline-block; margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        class="btn-solid btn-solid-danger btn-trigger-eliminar" 
                                                        data-caso="{{ $listad->num_caso }}" 
                                                        title="Eliminar requerimiento {{ $listad->num_caso }}">
                                                    <i class="fa fa-trash-o"></i> Eliminar
                                                </button>
                                            </form>
                                        @elseif(!$esCreador)
                                            <!-- Deshabilitado si no es su caso -->
                                            <button type="button" 
                                                    class="btn-solid btn-solid-disabled" 
                                                    disabled 
                                                    title="No habilitado: Solo el técnico que creó el caso puede eliminarlo">
                                                <i class="fa fa-lock"></i> Eliminar
                                            </button>
                                        @else
                                            <!-- Deshabilitado si ya fue firmado o cerrado -->
                                            <button type="button" 
                                                    class="btn-solid btn-solid-disabled" 
                                                    disabled 
                                                    title="No habilitado: El caso ya se encuentra firmado o cerrado">
                                                <i class="fa fa-ban"></i> Eliminar
                                            </button>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <form action="{{ route('asignar.tecnico.equipo', $listad->id) }}" method="POST" style="margin: 0; display: flex; gap: 6px; align-items: center;">
                                        @csrf
                                        @method('PUT')          
                                        <select id="tecnico_{{ $listad->id }}" 
                                                class="form-control" 
                                                style="height: 32px; font-size: 11px; padding: 4px 8px; border-radius: 4px; border: 1px solid #cbd5e1; max-width: 150px;" 
                                                name="tecnico">
                                            <option value="">Seleccione Técnico</option>
                                            @foreach($tecnicos as $key => $value)
                                                <option value="{{ $key }}" @selected(old('tecnico', $listad->tecnico_id) == $key)>{{ $value }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn-solid btn-solid-warning" type="submit" style="padding: 5px 10px; font-size: 11px;" title="Guardar reasignación">
                                            <i class="fa fa-save"></i>
                                        </button>                        
                                    </form>
                                </td>
                                @if(auth()->user()->email == "jbolivarr@disajcali.gov.co")
                                    <td style="text-align: center;">
                                        <a href="{{ route('tecnico.soporte.editar.registro.ip', $listad->id) }}" 
                                           class="btn-solid btn-solid-primary" 
                                           style="padding: 5px 9px;" 
                                           title="Editar Registro">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                @else
                    <tbody>
                        <tr>
                            <td colspan="{{ auth()->user()->email == 'jbolivarr@disajcali.gov.co' ? 12 : 11 }}" style="text-align: center; padding: 45px 20px; color: #64748b;">
                                <i class="fa fa-check-circle-o" style="font-size: 34px; color: #16a34a; display: block; margin-bottom: 10px;"></i>
                                <strong style="font-size: 14.5px; color: #1e293b; display: block; margin-bottom: 4px;">No registra solicitudes de soporte pendientes</strong>
                                Actualmente no tiene requerimientos pendientes asignados a su usuario.
                            </td>
                        </tr>
                    </tbody>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- SCRIPTS EXISTENTES Y DE CONFIRMACIÓN -->
<script src="/bower_components/select2/dist/js/select2.full.min.js"></script>
<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/registroIp.js"></script>

<script src="/js/exportTabla/jquery-1.12.4.min.j"></script>
<script src="/js/exportTabla/FileSaver.min.js"></script>
<script src="/js/exportTabla/Blob.min.js"></script>
<script src="/js/exportTabla/xls.core.min.js"></script>
<script src="/js/exportTabla/js/tableexport.js"></script>

<script>
$(document).ready(function() {
    // Exportación de tabla
    if ($.fn.tableExport) {
        $("table").tableExport({
            formats: ["xlsx"],
            position: 'top',
            bootstrap: true,
            fileName: "Listado_Soportes_Tecnicos",
        });
    }

    // Confirmación interactiva con SweetAlert2 para eliminar soporte
    $(document).on('click', '.btn-trigger-eliminar', function(e) {
        e.preventDefault();
        var form = $(this).closest('form');
        var caso = $(this).data('caso');

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '¿Eliminar caso?',
                html: '¿Está seguro de eliminar su caso <strong>' + caso + '</strong>?<br><small style="color: #64748b;">Esta acción es irreversible y eliminará el soporte pendiente.</small>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fa fa-trash-o"></i> Sí, eliminar caso',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        } else {
            if (confirm('¿Está seguro de eliminar su caso ' + caso + '? Esta acción es irreversible.')) {
                form.submit();
            }
        }
    });
});
</script>

@endsection
