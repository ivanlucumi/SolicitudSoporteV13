@extends('layouts.soporte')
@if( auth()->user()->rol == 1)
 @section('title', 'Listado Solicitudes sin Firma')
@else
 @section('title', 'Listado Solicitudes sin Firma')
@endif

@section('cabecera', 'Listado de Soportes Pendiente Firma')

@section('content')
<link rel="stylesheet" href="/js/exportTabla/css/tableexport.css">
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@php
    $esCoordinador = $esCoordinador ?? false;
    $verTodos = $verTodos ?? false;
    $soportes = $soportes ?? collect();
@endphp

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

@keyframes pulseBadgeFirma {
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

.firma-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
    margin-bottom: 22px;
    overflow: hidden;
    animation: fadeInContainer 0.3s ease-out;
}

.firma-header-bar {
    background-color: #004182;
    color: #ffffff;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.firma-header-bar h2 {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    color: #ffffff;
    display: flex;
    align-items: center;
    gap: 10px;
}

.firma-badge-counter {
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

/* Tabla moderna plana con micro-animaciones */
.firma-table-wrapper {
    overflow-x: auto;
    border-radius: 6px;
}

.firma-table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
    width: 100%;
}

.firma-table thead th {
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

.firma-table thead th:first-child {
    border-top-left-radius: 6px;
}

.firma-table thead th:last-child {
    border-top-right-radius: 6px;
}

.firma-table tbody td, 
.firma-table tbody th {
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

.firma-table tbody tr {
    transition: background-color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
}

.firma-table tbody tr:hover {
    background-color: #f8fafc !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 65, 130, 0.06);
}

/* Badges de estado */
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

.badge-solid-firma {
    background-color: #e0e7ff;
    color: #3730a3;
    border: 1px solid #c7d2fe;
    animation: pulseBadgeFirma 2.5s infinite ease-in-out;
}

/* Botones con micro-animaciones */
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

.btn-solid-whatsapp {
    background-color: #16a34a;
    color: #ffffff !important;
    border-color: #16a34a;
}

.btn-solid-whatsapp:hover:not(:disabled) {
    background-color: #15803d;
    border-color: #15803d;
}

.btn-solid-copy {
    background-color: #475569;
    color: #ffffff !important;
    border-color: #475569;
}

.btn-solid-copy:hover:not(:disabled) {
    background-color: #334155;
    border-color: #334155;
}

.btn-solid-link {
    background-color: #004182;
    color: #ffffff !important;
    border-color: #004182;
}

.btn-solid-link:hover:not(:disabled) {
    background-color: #002d5a;
    border-color: #002d5a;
}

.btn-solid-qr {
    background-color: #0284c7;
    color: #ffffff !important;
    border-color: #0284c7;
}

.btn-solid-qr:hover:not(:disabled) {
    background-color: #0369a1;
    border-color: #0369a1;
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

.actions-container {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

/* Toast flotante */
.toast-copiado {
    position: fixed;
    bottom: 24px;
    right: 24px;
    background-color: #004182;
    color: #ffffff;
    padding: 12px 20px;
    border-radius: 8px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.2);
    font-size: 13px;
    font-weight: 600;
    z-index: 9999;
    display: none;
    align-items: center;
    gap: 8px;
}
</style>

<!-- ENCABEZADO MONOCROMÁTICO MODERNO -->
<div class="firma-card">
    <div class="firma-header-bar">
        <h2>
            <i class="fa fa-pencil-square-o"></i> 
            @if($verTodos)
                Todos los Soportes Pendientes de Firma Digital
            @else
                Mis Solicitudes Pendientes de Firma Digital
            @endif
        </h2>
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            @if($esCoordinador)
                @if($verTodos)
                    <a href="{{ route('pendiente.firma.servicio') }}" class="btn-solid btn-solid-copy" style="font-size: 11.5px; padding: 5px 12px; background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.4); color: #fff !important;">
                        <i class="fa fa-user"></i> Ver solo mis requerimientos
                    </a>
                @else
                    <a href="{{ route('pendiente.firma.servicio') }}?ver=todos" class="btn-solid btn-solid-copy" style="font-size: 11.5px; padding: 5px 12px; background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.4); color: #fff !important;">
                        <i class="fa fa-users"></i> Ver requerimientos de todos
                    </a>
                @endif
            @endif
            <div class="firma-badge-counter">
                <i class="fa fa-clock-o"></i> @if($verTodos) Total @else Mis Casos @endif: {{ count($soportes ?? []) }}
            </div>
        </div>
    </div>
</div>

<!-- BANNER INFORMATIVO -->
<div style="background: #eff6ff; border-left: 4px solid #004182; padding: 12px 18px; margin-bottom: 20px; border-radius: 0 6px 6px 0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <div style="font-size: 13px; color: #1e293b;">
        <i class="fa fa-info-circle" style="color: #004182; font-size: 16px; margin-right: 6px;"></i>
        @if($verTodos)
            <strong>Modo Coordinación:</strong> Visualizando todos los requerimientos pendientes de firma del equipo técnico.
        @else
            <strong>Mis Requerimientos:</strong> Se listan exclusivamente <strong>sus solicitudes</strong> pendientes de firma digital. Puede compartir el enlace por WhatsApp o <strong>eliminar el caso</strong> en cualquier momento utilizando el botón rojo activo.
        @endif
    </div>
    <div style="font-size: 12.5px; font-weight: 600; color: #004182;">
        <i class="fa fa-user-circle"></i> {{ auth()->user()->name }} {{ auth()->user()->lastname }}
    </div>
</div>

<!-- TABLA PRINCIPAL CON ESTILO PLANO MODERNO Y ANIMACIONES -->
<div class="firma-card">
    <div style="padding: 16px 20px;">
        <div class="firma-table-wrapper table-responsive">
            <table id="table9" class="table firma-table" style="width: 100%; margin-bottom: 0;">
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
                        <th>TÉCNICO</th>
                        <th style="min-width: 330px;">COMPARTIR FIRMA DIGITAL (WHATSAPP)</th>
                        <th style="min-width: 120px; text-align: center;">ACCIONES</th>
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
                                $esPendienteFirma = in_array($listad->estado_soporte, ['PENDIENTE', 'PENDIENTE_FIRMA']) && empty($listad->firma);

                                // URL oficial de firma digital externa pública
                                $urlFirma = url('/firma/documento/soporte/' . $listad->id . '/' . $listad->num_caso . '/' . $listad->tecnico_id . '/' . $listad->fecha_atencion);

                                // Limpieza y normalización de teléfono para WhatsApp en Colombia
                                $rawTel = preg_replace('/\D+/', '', $listad->telefono ?? '');
                                $cleanPhone = '';
                                if (strlen($rawTel) === 10 && str_starts_with($rawTel, '3')) {
                                    $cleanPhone = '57' . $rawTel;
                                } elseif (strlen($rawTel) === 12 && str_starts_with($rawTel, '57')) {
                                    $cleanPhone = $rawTel;
                                }

                                // Mensaje estructurado profesional para WhatsApp
                                $nombreUsuario = trim(($listad->nombre ?? '') . ' ' . ($listad->apellido ?? ''));
                                $textoWhatsapp = "*SISTEMA DE SOPORTE TÉCNICO - DISAJ CALI*\n\n"
                                    . "Estimado(a) *" . ($nombreUsuario ?: 'Usuario') . "*, cordial saludo.\n\n"
                                    . "Para concluir la atención técnica de su requerimiento, le compartimos el enlace para el registro de su firma digital:\n\n"
                                    . "📋 *Caso:* " . $listad->num_caso . "\n"
                                    . "🏢 *Despacho:* " . ($listad->despacho ?? 'No registra') . "\n"
                                    . "👨‍💻 *Técnico:* " . ($listad->nombre_tecnico ?: auth()->user()->name) . "\n"
                                    . "📅 *Fecha:* " . ($listad->fecha_atencion ?? $listad->fecha_solicitud) . "\n\n"
                                    . "✍️ *Por favor ingrese aquí para validar y firmar:* \n"
                                    . $urlFirma . "\n\n"
                                    . "_Consejo Superior de la Judicatura - Seccional Cali_";

                                $waUrl = "https://api.whatsapp.com/send?" . (!empty($cleanPhone) ? "phone={$cleanPhone}&" : "") . "text=" . rawurlencode($textoWhatsapp);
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
                                    <span class="badge-solid badge-solid-firma">
                                        {{ $listad->estado_soporte }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-weight: 600; color: #334155;">{{ $listad->nombre_tecnico ?: 'Sin Asignar' }}</span>
                                </td>
                                <td>
                                    <!-- ACCIONES DE COMPARTIR POR WHATSAPP Y ENLACE -->
                                    <div class="actions-container">
                                        <!-- BOTÓN WHATSAPP DIRECTO -->
                                        <a href="{{ $waUrl }}" 
                                           target="_blank" 
                                           class="btn-solid btn-solid-whatsapp" 
                                           title="Enviar enlace por WhatsApp @if(!empty($cleanPhone))(Cel: {{ $listad->telefono }})@else(Abrir selector de contacto)@endif">
                                            <i class="fa fa-whatsapp"></i> WhatsApp
                                        </a>

                                        <!-- BOTÓN COPIAR URL -->
                                        <button type="button" 
                                                class="btn-solid btn-solid-copy btn-copiar-url" 
                                                data-url="{{ $urlFirma }}" 
                                                title="Copiar enlace de firma al portapapeles">
                                            <i class="fa fa-clipboard"></i> Copiar URL
                                        </button>

                                        <!-- BOTÓN VER CÓDIGO QR PARA ESCANEAR CON CELULAR -->
                                        <button type="button" 
                                                class="btn-solid btn-solid-qr btn-ver-qr" 
                                                data-caso="{{ $listad->num_caso }}" 
                                                data-url="{{ $urlFirma }}" 
                                                title="Mostrar Código QR para escanear y firmar en sitio">
                                            <i class="fa fa-qrcode"></i> QR
                                        </button>

                                        <!-- BOTÓN ABRIR DIRECTO -->
                                        <a href="{{ $urlFirma }}" 
                                           target="_blank" 
                                           class="btn-solid btn-solid-link" 
                                           title="Abrir formulario de firma en nueva pestaña">
                                            <i class="fa fa-external-link"></i> Abrir
                                        </a>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <!-- BOTÓN ELIMINAR (Habilitado para sus requerimientos) -->
                                    @if($esCreador && $esPendienteFirma)
                                        <form action="{{ url('tecnico/soporte/eliminar/soporte/' . $listad->id) }}" 
                                              method="POST" 
                                              class="form-eliminar-soporte" 
                                              style="display: inline-block; margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" 
                                                    class="btn-solid btn-solid-danger btn-trigger-eliminar" 
                                                    data-caso="{{ $listad->num_caso }}" 
                                                    title="Eliminar este requerimiento">
                                                <i class="fa fa-trash-o"></i> Eliminar
                                            </button>
                                        </form>
                                    @elseif(!$esCreador)
                                        <button type="button" 
                                                class="btn-solid btn-solid-disabled" 
                                                disabled 
                                                title="No habilitado: Solo el técnico que creó el caso puede eliminarlo">
                                            <i class="fa fa-lock"></i> Eliminar
                                        </button>
                                    @else
                                        <button type="button" 
                                                class="btn-solid btn-solid-disabled" 
                                                disabled 
                                                title="No habilitado: El caso ya se encuentra firmado o cerrado">
                                            <i class="fa fa-ban"></i> Eliminar
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                @else
                    <tbody>
                        <tr>
                            <td colspan="11" style="text-align: center; padding: 45px 20px; color: #64748b;">
                                <i class="fa fa-check-circle-o" style="font-size: 34px; color: #16a34a; display: block; margin-bottom: 10px;"></i>
                                <strong style="font-size: 14.5px; color: #1e293b; display: block; margin-bottom: 4px;">No registra solicitudes pendientes de firma</strong>
                                Actualmente no tiene requerimientos pendientes por firma digital.
                            </td>
                        </tr>
                    </tbody>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- TOAST FLOTANTE DE NOTIFICACIÓN DE COPIADO -->
<div id="toastCopiado" class="toast-copiado">
    <i class="fa fa-check-circle" style="color: #22c55e;"></i>
    <span>¡Enlace de firma digital copiado al portapapeles con éxito!</span>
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
    // 1. Exportación a Excel
    if ($.fn.tableExport) {
        $("table").tableExport({
            formats: ["xlsx"],
            position: 'top',
            bootstrap: true,
            fileName: "Soportes_Pendientes_Firma",
        });
    }

    // 2. Funcionalidad de Copiar URL al portapapeles con feedback instantáneo
    $('.btn-copiar-url').on('click', function(e) {
        e.preventDefault();
        var urlToCopy = $(this).data('url');

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(urlToCopy).then(function() {
                mostrarToast();
            }).catch(function() {
                copiarFallback(urlToCopy);
            });
        } else {
            copiarFallback(urlToCopy);
        }
    });

    function copiarFallback(text) {
        var $temp = $("<input>");
        $("body").append($temp);
        $temp.val(text).select();
        try {
            document.execCommand("copy");
            mostrarToast();
        } catch (err) {
            alert("No se pudo copiar automáticamente. La URL es:\n" + text);
        }
        $temp.remove();
    }

    function mostrarToast() {
        var $toast = $('#toastCopiado');
        $toast.stop(true, true).fadeIn(200).delay(2500).fadeOut(300);
    }

    // 3. Visualización de Código QR interactivo para firma en sitio
    $('.btn-ver-qr').on('click', function(e) {
        e.preventDefault();
        var caso = $(this).data('caso');
        var url = $(this).data('url');
        var qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&margin=8&data=' + encodeURIComponent(url);

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '<span style="font-size: 18px; color: #004182;"><i class="fa fa-qrcode"></i> Escanear Firma Digital</span>',
                html: '<div style="text-align: center; padding: 10px 0;">' +
                      '<p style="font-size: 13px; color: #334155; margin-bottom: 14px;">El funcionario o usuario puede escanear este código con su teléfono celular para firmar el caso <strong>' + caso + '</strong>:</p>' +
                      '<img src="' + qrUrl + '" alt="QR Firma" style="border: 2px solid #e2e8f0; border-radius: 8px; padding: 6px; background: #fff; max-width: 240px; height: auto;" />' +
                      '<div style="margin-top: 14px;"><a href="' + url + '" target="_blank" style="font-size: 12px; color: #004182; font-weight: 600; text-decoration: underline;">Abrir enlace en este equipo</a></div>' +
                      '</div>',
                confirmButtonColor: '#004182',
                confirmButtonText: 'Entendido / Cerrar'
            });
        } else {
            window.open(url, '_blank');
        }
    });

    // 4. Confirmación interactiva con SweetAlert2 para eliminar soporte
    $(document).on('click', '.btn-trigger-eliminar', function(e) {
        e.preventDefault();
        var form = $(this).closest('form');
        var caso = $(this).data('caso');

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '¿Eliminar caso?',
                html: '¿Está seguro de eliminar su caso <strong>' + caso + '</strong>?<br><small style="color: #64748b;">Esta acción es irreversible y eliminará el soporte pendiente de firma.</small>',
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
