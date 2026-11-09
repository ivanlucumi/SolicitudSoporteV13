@extends('layouts.oficinajudicial')

@section('title', 'Detalle de Solicitud de Ingreso ' . $solicitud->codigo_solicitud)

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
                    <i class="fa fa-file-text-o text-primary"></i> Solicitud de Ingreso: {{ $solicitud->codigo_solicitud }}
                </h1>
                <p style="color: #64748b; margin-top: 5px; font-size: 13px;">
                    Sede: <strong style="color: #0f172a;">{{ $solicitud->sede }}</strong> 
                    &nbsp;|&nbsp; 
                    <i class="fa fa-calendar-plus-o text-primary"></i> Radicada: <strong style="color: #0284c7;">{{ $solicitud->created_at ? $solicitud->created_at->format('d/m/Y H:i') : '-' }}</strong>
                    &nbsp;|&nbsp; 
                    <i class="fa fa-calendar-check-o text-yellow"></i> Visita Programada: 
                    @if($solicitud->fecha_ingreso)
                        <strong style="color: #0f172a;">{{ $solicitud->fecha_ingreso->format('d/m/Y') }}</strong>
                    @else
                        <span class="label" style="background-color: #003f75; color: #ffffff; padding: 3px 8px; border-radius: 4px;">Por Asignar</span>
                    @endif
                </p>
            </div>
            <div class="col-md-5 text-right" style="padding-top: 10px;">
                <a href="{{ $esOficina ? route('oficinajudicial.solicitudexpedientes.oficina.control') : route('usuario.solicitudexpedientes.usuario.index') }}" class="btn btn-default" style="border-radius: 6px; font-weight: 600; margin-right: 4px;">
                    <i class="fa fa-arrow-left"></i> {{ $esOficina ? 'Volver al Control' : 'Mis Solicitudes' }}
                </a>
                <a href="{{ route('oficinajudicial.solicitudexpedientes.historico') }}" class="btn btn-info" style="border-radius: 6px; font-weight: 600; margin-right: 4px;">
                    <i class="fa fa-history"></i> Histórico
                </a>
                <a href="{{ route('oficinajudicial.solicitudexpedientes.pdf', $solicitud->id) }}" target="_blank" class="btn btn-danger" style="border-radius: 6px; font-weight: 600;">
                    <i class="fa fa-file-pdf-o"></i> Formato PDF
                </a>
            </div>
        </div>
    </section>

    <section class="content" style="padding: 0;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" style="border-radius: 6px; font-weight: 600;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="icon fa fa-check"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible" style="border-radius: 6px; font-weight: 600;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <i class="icon fa fa-ban"></i> {{ session('error') }}
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger alert-dismissible" style="border-radius: 6px;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <ul style="margin-bottom: 0;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!empty($estaFinalizada))
            <!-- AVISO DE SOLICITUD FINALIZADA Y CERRADA (AUDITORÍA E INTEGRIDAD) -->
            <div class="alert alert-success" style="border-radius: 8px; font-size: 14px; padding: 16px 20px; margin-bottom: 20px; border-left: 5px solid #16a34a; background-color: #f0fdf4; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                    <div>
                        <h4 style="margin: 0 0 5px 0; font-weight: 700; color: #166534; font-size: 16px;">
                            <i class="fa fa-lock"></i> Solicitud Cerrada y Finalizada (Auditoría e Integridad)
                        </h4>
                        <p style="margin: 0; color: #15803d; font-size: 13px;">
                            Esta solicitud cuenta con todas sus firmas digitales registradas (Entrada y Salida).
                            <strong>Por motivos de auditoría, trazabilidad y seguridad legal, todos los botones y campos de edición han sido inactivos y el registro no permite cambios ni guardar modificaciones.</strong>
                        </p>
                    </div>
                    <div style="margin-top: 8px;">
                        <span class="label label-success" style="font-size: 13px; padding: 6px 14px; border-radius: 4px;">
                            <i class="fa fa-check-circle"></i> Visita Concluida
                        </span>
                    </div>
                </div>
            </div>
        @endif

        @if($esOficina && empty($estaFinalizada))
        <!-- ENLACE DE FIRMA MÓVIL / CELULAR (EXCLUSIVO PARA PERSONAL DE OFICINA JUDICIAL / ARCHIVO MIENTRAS ESTÉ ACTIVA) -->
        <div class="box box-solid" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); background-color: #f0fdf4; border-left: 4px solid #16a34a; margin-bottom: 20px;">
            <div class="box-body" style="padding: 15px 20px;">
                <div class="row align-items-center">
                    <div class="col-md-7 col-sm-6">
                        <strong style="color: #166534; font-size: 14px;">
                            <i class="fa fa-mobile fa-lg"></i> Enlace directo para firmar en Celular o Computador:
                        </strong>
                        <input type="text" id="showLinkFirma" class="form-control" style="margin-top: 6px; font-size: 13px;" value="{{ route('oficinajudicial.solicitudexpedientes.firmar', $solicitud->token_firma ?: $solicitud->id) }}" readonly>
                    </div>
                    <div class="col-md-5 col-sm-6 text-right" style="margin-top: 24px;">
                        <button type="button" class="btn btn-default" onclick="navigator.clipboard.writeText(document.getElementById('showLinkFirma').value); alert('¡Enlace copiado al portapapeles!');">
                            <i class="fa fa-copy"></i> Copiar Enlace
                        </button>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode('Por favor realice su firma digital en: ' . route('oficinajudicial.solicitudexpedientes.firmar', $solicitud->token_firma ?: $solicitud->id)) }}" target="_blank" class="btn btn-success">
                            <i class="fa fa-whatsapp"></i> Enviar WhatsApp
                        </a>
                        <a href="{{ route('oficinajudicial.solicitudexpedientes.firmar', $solicitud->token_firma ?: $solicitud->id) }}" target="_blank" class="btn btn-primary">
                            <i class="fa fa-pencil"></i> Abrir Firma
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if($esOficina && empty($estaFinalizada) && empty($solicitud->fecha_ingreso))
            <!-- AVISO PENDIENTE DE ASIGNACIÓN DE FECHA POR OFICINA JUDICIAL -->
            <div class="alert" style="background-color: #eff6ff; border-left: 5px solid #003f75; color: #1e3a8a; border-radius: 8px; padding: 16px 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                    <div style="max-width: 75%;">
                        <h4 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #003f75;">
                            <i class="fa fa-calendar-plus-o"></i> Solicitud Pendiente de Asignación de Fecha
                        </h4>
                        <p style="margin: 0; font-size: 13px; color: #1e40af;">
                            El despacho ha radicado la solicitud. Como rol de Oficina Judicial, debe asignar la fecha autorizada en que el funcionario acudirá a la sede <strong>{{ $solicitud->sede }}</strong>.
                            Al asignar la fecha, se despachará de forma inmediata una confirmación electrónica al correo institucional del despacho (<strong>{{ $solicitud->email_usuario }}</strong>).
                        </p>
                    </div>
                    <div style="margin-top: 10px;">
                        <button type="button" class="btn btn-lg" onclick="$('#modalAsignarFecha').modal('show');" style="background-color: #003f75; color: #ffffff; font-weight: 700; border-radius: 4px; padding: 10px 22px; box-shadow: 0 4px 6px rgba(0,63,117,0.25);">
                            <i class="fa fa-calendar-check-o"></i> Asignar Fecha Ahora
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- ESTADO Y DATOS BÁSICOS -->
        <div class="box box-solid" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
            <div class="box-body" style="padding: 20px;">
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <label class="text-muted" style="font-size: 11px; text-transform: uppercase;">Estado de la Visita:</label>
                        <div>{!! $solicitud->estado_badge !!}</div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="text-muted" style="font-size: 11px; text-transform: uppercase;"><i class="fa fa-calendar-plus-o text-primary"></i> Fecha de Radicación:</label>
                        <div style="font-weight: 700; color: #0284c7; font-size: 13px;">{{ $solicitud->created_at ? $solicitud->created_at->format('d/m/Y h:i A') : '-' }}</div>
                        <small class="text-muted">Fecha en que el despacho radicó</small>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="text-muted" style="font-size: 11px; text-transform: uppercase;"><i class="fa fa-calendar-check-o text-yellow"></i> Fecha Programada Visita:</label>
                        <div style="font-weight: 700; color: #0f172a; font-size: 13px;">
                            @if($solicitud->fecha_ingreso)
                                {{ $solicitud->fecha_ingreso->format('d/m/Y') }}
                                @if($esOficina && empty($estaFinalizada))
                                    <button type="button" class="btn btn-xs btn-default" onclick="$('#modalAsignarFecha').modal('show');" title="Reprogramar fecha de visita" style="margin-left: 6px; color: #003f75; border-radius: 4px;">
                                        <i class="fa fa-pencil"></i> Cambiar
                                    </button>
                                @endif
                            @else
                                <span class="label" style="background-color: #003f75; color: #ffffff;">POR ASIGNAR</span>
                                @if($esOficina && empty($estaFinalizada))
                                    <button type="button" class="btn btn-xs btn-primary" onclick="$('#modalAsignarFecha').modal('show');" style="margin-left: 6px; background-color: #003f75; border-color: #003f75; border-radius: 4px;">
                                        <i class="fa fa-calendar-plus-o"></i> Asignar
                                    </button>
                                @endif
                            @endif
                        </div>
                        <small class="text-muted">Sede: <strong>{{ $solicitud->sede }}</strong></small>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="text-muted" style="font-size: 11px; text-transform: uppercase;">Personal Requerido:</label>
                        <div style="font-weight: 600; color: #334155;">{{ $solicitud->personal_requerido ?: '1 Funcionario' }}</div>
                    </div>
                </div>
                <hr style="margin: 15px 0;">
                <div class="row">
                    <div class="col-md-6 col-sm-6">
                        <label class="text-muted" style="font-size: 11px; text-transform: uppercase;">Juzgado / Despacho Solicitante:</label>
                        <div style="font-weight: 700; color: #1e293b;">{{ $solicitud->juzgado }}</div>
                        <small class="text-muted"><i class="fa fa-envelope-o"></i> {{ $solicitud->email_usuario }}</small>
                    </div>
                    <div class="col-md-6 col-sm-6">
                        <label class="text-muted" style="font-size: 11px; text-transform: uppercase;">Funcionario del Juzgado que Asiste:</label>
                        <div style="font-weight: 700; color: #0f172a;">{{ $solicitud->nombre_empleado }}</div>
                        <small class="text-muted"><i class="fa fa-id-card-o"></i> C.C. {{ $solicitud->cedula_empleado }}</small>
                    </div>
                </div>
            </div>
        </div>

        @if($puedeEditar)
        <!-- FORMULARIO DE ACTUALIZACIÓN DE CONTROL DE RETIRO Y SEGURIDAD (SOLO OFICINA JUDICIAL / ARCHIVO) -->
        <form action="{{ route('oficinajudicial.solicitudexpedientes.actualizarDetalle', $solicitud->id) }}" method="POST" id="formActualizarDetalle">
            @csrf
        @endif

            <!-- RELACIÓN DE EXPEDIENTES (PERMITE CAMBIAR ¿SE LLEVÓ / RETIRÓ? Y OBSERVACIONES) -->
            <div class="box box-primary" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
                <div class="box-header with-border" style="background-color: #f1f5f9; padding: 12px 18px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                    <div>
                        <h3 class="box-title" style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0;">
                            <i class="fa fa-folder-open text-primary"></i> Control de Expedientes Solicitados ({{ $solicitud->expedientes->count() }})
                        </h3>
                        <p class="text-muted" style="margin: 4px 0 0 0; font-size: 12px;">
                            @if($puedeEditar)
                                <i class="fa fa-info-circle text-info"></i> Puede cambiar el estado de <strong>¿Se Llevó / Retiró? (SI / NO)</strong> y escribir las observaciones correspondientes por cada expediente.
                            @elseif(!empty($estaFinalizada))
                                <i class="fa fa-lock text-success"></i> Visita concluida y con todas las firmas registradas. Registro cerrado para modificaciones.
                            @else
                                <i class="fa fa-info-circle text-info"></i> Relación de expedientes solicitados y su verificación de retiro efectuada por Archivo.
                            @endif
                        </p>
                    </div>
                    <div style="margin-top: 5px;">
                        @if($puedeEditar)
                            <button type="submit" class="btn btn-sm btn-primary" style="font-weight: 700; border-radius: 4px;">
                                <i class="fa fa-save"></i> Guardar Cambios
                            </button>
                        @elseif(!empty($estaFinalizada))
                            <span class="label label-success" style="font-size: 11px; padding: 5px 10px; border-radius: 4px;">
                                <i class="fa fa-lock"></i> Finalizada (Inactivo para edición)
                            </span>
                        @else
                            <span class="label label-default" style="font-size: 11px; padding: 5px 10px; border-radius: 4px;">
                                <i class="fa fa-lock"></i> Solo lectura (Usuario)
                            </span>
                        @endif
                    </div>
                </div>
                <div class="box-body no-padding table-responsive">
                    <table class="table table-bordered table-striped" style="margin-bottom: 0;">
                        <thead style="background-color: #1e293b; color: #ffffff;">
                            <tr>
                                <th style="width: 45px; text-align: center;">Item</th>
                                <th style="width: 200px;">Radicación (23 Dígitos)</th>
                                <th>Demandante(s)</th>
                                <th>Demandado(s)</th>
                                <th style="width: 100px; text-align: center;">Bodega / Caja</th>
                                <th style="width: 160px; text-align: center; background-color: #0f172a;">¿Se Llevó / Retiró?</th>
                                <th style="width: 250px;">Observaciones del Expediente</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($solicitud->expedientes as $exp)
                                <tr style="vertical-align: middle;">
                                    <td style="text-align: center; font-weight: 700;">{{ $exp->item }}</td>
                                    <td>
                                        <strong style="color: #0284c7; font-family: monospace; font-size: 13px; letter-spacing: 0.5px;">
                                            {{ $exp->radicacion }}
                                        </strong>
                                    </td>
                                    <td>{{ $exp->demandante ?: '-' }}</td>
                                    <td>{{ $exp->demandado ?: '-' }}</td>
                                    <td style="text-align: center; font-size: 11px;">
                                        B: <strong>{{ $exp->bodega ?: '-' }}</strong><br>
                                        C: <strong>{{ $exp->caja_numero ?: '-' }}</strong>
                                    </td>
                                    <td style="text-align: center;">
                                        @if($puedeEditar)
                                            <select name="expedientes[{{ $exp->id }}][entregado]" 
                                                    class="form-control input-sm select-entrega" 
                                                    onchange="cambiarColorSelect(this);"
                                                    style="font-weight: 700; border-radius: 4px; border: 2px solid {{ $exp->entregado == 'SI' ? '#16a34a' : '#dc2626' }}; color: {{ $exp->entregado == 'SI' ? '#16a34a' : '#dc2626' }}; background-color: {{ $exp->entregado == 'SI' ? '#f0fdf4' : '#fef2f2' }};">
                                                <option value="SI" {{ $exp->entregado !== 'NO' ? 'selected' : '' }} style="color: #16a34a; font-weight: 700;">SI - SE LLEVÓ</option>
                                                <option value="NO" {{ $exp->entregado === 'NO' ? 'selected' : '' }} style="color: #dc2626; font-weight: 700;">NO - NO RETIRADO</option>
                                            </select>
                                        @else
                                            @if($exp->entregado == 'SI')
                                                <span class="label label-success" style="font-size: 11px; padding: 4px 8px; border-radius: 4px; display: inline-block;">
                                                    <i class="fa fa-check"></i> SE LLEVÓ
                                                </span>
                                            @else
                                                <span class="label label-danger" style="font-size: 11px; padding: 4px 8px; border-radius: 4px; display: inline-block;">
                                                    <i class="fa fa-times"></i> NO RETIRADO
                                                </span>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if($puedeEditar)
                                            <input type="text" 
                                                   name="expedientes[{{ $exp->id }}][observaciones]" 
                                                   value="{{ $exp->observaciones }}" 
                                                   class="form-control input-sm" 
                                                   placeholder="Ej: Solo lleva este expediente / No ubicado" 
                                                   style="text-transform: uppercase;">
                                        @else
                                            @if($exp->observaciones)
                                                <span style="color: #b91c1c; font-weight: 600; font-size: 12px;">
                                                    <i class="fa fa-comment-o"></i> {{ $exp->observaciones }}
                                                </span>
                                            @else
                                                <span class="text-muted" style="font-size: 12px;">-</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted" style="padding: 20px;">No se registraron expedientes.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- CONTROL OFICINA JUDICIAL: SEGURIDAD, HORAS Y FIRMAS -->
            <div class="row">
                <!-- Columna Seguridad y Responsable OFJ -->
                <div class="col-md-5">
                    <div class="box box-info" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                        <div class="box-header with-border" style="background-color: #f1f5f9; padding: 12px 18px;">
                            <h3 class="box-title" style="font-size: 15px; font-weight: 700; color: #0f172a;">
                                <i class="fa fa-shield text-info"></i> Control de Seguridad y Responsable OFJ
                            </h3>
                        </div>
                        <div class="box-body" style="padding: 18px;">
                            @if($puedeEditar)
                                <!-- Campo Responsable OFJ -->
                                <div class="form-group" style="margin-bottom: 15px;">
                                    <label style="font-weight: 700; color: #1e293b; font-size: 13px; display: block; margin-bottom: 4px;">
                                        Responsable OFJ:
                                        @if(empty($solicitud->control_ofj_nombre))
                                            <span class="label label-warning" style="font-size: 11px; margin-left: 5px;">Pendiente asignación</span>
                                        @else
                                            <span class="label label-success" style="font-size: 11px; margin-left: 5px;">Asignado</span>
                                        @endif
                                    </label>
                                    <div class="input-group">
                                        <input type="text" 
                                               name="control_ofj_nombre" 
                                               id="control_ofj_nombre" 
                                               class="form-control" 
                                               value="{{ $solicitud->control_ofj_nombre ?: trim((auth()->user()->name ?? '') . ' ' . (auth()->user()->lastname ?? '')) }}" 
                                               placeholder="Nombre del funcionario OFJ responsable" 
                                               style="text-transform: uppercase; font-weight: 600;">
                                        <span class="input-group-btn">
                                            <button type="button" class="btn btn-default" onclick="asignarResponsableActual();" title="Asignarme como responsable actual">
                                                <i class="fa fa-user"></i> Asignarme
                                            </button>
                                        </span>
                                    </div>
                                    <small class="text-muted">Puede modificar el nombre del responsable o hacer clic en "Asignarme".</small>
                                </div>

                                <hr style="margin: 12px 0;">

                                <!-- Implementos de Seguridad (Guantes, Tapabocas, Escalera: SI o NO) -->
                                <label style="font-weight: 700; color: #1e293b; font-size: 13px; display: block; margin-bottom: 6px;">
                                    Implementos de Seguridad (Marcar SI / NO):
                                </label>
                                <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 6px; margin-bottom: 15px;">
                                    <div class="row text-center">
                                        <!-- Guantes -->
                                        <div class="col-xs-4">
                                            <span style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 6px; color: #1e293b;">Guantes:</span>
                                            <div class="btn-group" data-toggle="buttons">
                                                <label class="btn btn-xs btn-default {{ $solicitud->guantes == 'SI' ? 'active btn-success' : '' }}" id="lbl-g-si">
                                                    <input type="radio" name="guantes" value="SI" {{ $solicitud->guantes == 'SI' ? 'checked' : '' }} onchange="actualizarSeguridadUI();"> SI
                                                </label>
                                                <label class="btn btn-xs btn-default {{ $solicitud->guantes != 'SI' ? 'active btn-danger' : '' }}" id="lbl-g-no">
                                                    <input type="radio" name="guantes" value="NO" {{ $solicitud->guantes != 'SI' ? 'checked' : '' }} onchange="actualizarSeguridadUI();"> NO
                                                </label>
                                            </div>
                                        </div>
                                        <!-- Tapabocas -->
                                        <div class="col-xs-4">
                                            <span style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 6px; color: #1e293b;">Tapabocas:</span>
                                            <div class="btn-group" data-toggle="buttons">
                                                <label class="btn btn-xs btn-default {{ $solicitud->tapabocas == 'SI' ? 'active btn-success' : '' }}" id="lbl-t-si">
                                                    <input type="radio" name="tapabocas" value="SI" {{ $solicitud->tapabocas == 'SI' ? 'checked' : '' }} onchange="actualizarSeguridadUI();"> SI
                                                </label>
                                                <label class="btn btn-xs btn-default {{ $solicitud->tapabocas != 'SI' ? 'active btn-danger' : '' }}" id="lbl-t-no">
                                                    <input type="radio" name="tapabocas" value="NO" {{ $solicitud->tapabocas != 'SI' ? 'checked' : '' }} onchange="actualizarSeguridadUI();"> NO
                                                </label>
                                            </div>
                                        </div>
                                        <!-- Escalera -->
                                        <div class="col-xs-4">
                                            <span style="font-size: 12px; font-weight: 700; display: block; margin-bottom: 6px; color: #1e293b;">Escalera:</span>
                                            <div class="btn-group" data-toggle="buttons">
                                                <label class="btn btn-xs btn-default {{ $solicitud->escalera == 'SI' ? 'active btn-success' : '' }}" id="lbl-e-si">
                                                    <input type="radio" name="escalera" value="SI" {{ $solicitud->escalera == 'SI' ? 'checked' : '' }} onchange="actualizarSeguridadUI();"> SI
                                                </label>
                                                <label class="btn btn-xs btn-default {{ $solicitud->escalera != 'SI' ? 'active btn-danger' : '' }}" id="lbl-e-no">
                                                    <input type="radio" name="escalera" value="NO" {{ $solicitud->escalera != 'SI' ? 'checked' : '' }} onchange="actualizarSeguridadUI();"> NO
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- MOTIVO POR EL CUAL NO USA LOS IMPLEMENTOS DE SEGURIDAD OBSERVACIONES (RECUDRO SEGÚN MODELO) -->
                                <div id="boxMotivoImplementos" style="border: 2px solid #0f172a; border-radius: 4px; overflow: hidden; margin-bottom: 15px; background: #ffffff;">
                                    <div style="border-bottom: 1px solid #0f172a; padding: 6px 10px; text-align: center; background-color: #ffffff;">
                                        <div style="font-size: 12px; font-weight: 800; color: #000000; line-height: 1.2; text-transform: uppercase;">
                                            MOTIVO POR EL CUAL NO<br>USA LOS IMPLEMENTOS DE<br>SEGURIDAD
                                        </div>
                                        <div style="font-size: 12px; font-weight: 800; color: #000000; border-top: 1px solid #e2e8f0; margin-top: 4px; padding-top: 3px; letter-spacing: 0.5px;">
                                            OBSERVACIONES
                                        </div>
                                    </div>
                                    <div style="padding: 6px;">
                                        <textarea name="motivo_no_implementos" 
                                                  id="txt_motivo_no_implementos" 
                                                  rows="3" 
                                                  class="form-control" 
                                                  placeholder="Especifique detalladamente el motivo y observaciones..." 
                                                  style="text-transform: uppercase; border: none; box-shadow: none; font-size: 12px; resize: vertical;">{{ $solicitud->motivo_no_implementos }}</textarea>
                                    </div>
                                </div>

                                <!-- Observaciones Generales -->
                                <div class="form-group" style="margin-bottom: 15px;">
                                    <label style="font-weight: 600; font-size: 12px; color: #475569;">Observaciones Generales de la Solicitud:</label>
                                    <textarea name="observaciones" 
                                              rows="2" 
                                              class="form-control" 
                                              placeholder="Observaciones adicionales..." 
                                              style="text-transform: uppercase; font-size: 12px;">{{ $solicitud->observaciones }}</textarea>
                                </div>

                                <!-- Botón de Guardar Cambios -->
                                <div style="margin-top: 15px;">
                                    <button type="submit" class="btn btn-primary btn-block btn-lg" style="font-weight: 700; font-size: 14px; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        <i class="fa fa-save"></i> Guardar Cambios
                                    </button>
                                </div>
                            @else
                                <!-- MODO LECTURA PARA ROL USUARIO -->
                                <div style="margin-bottom: 15px;">
                                    <label class="text-muted" style="font-size: 11px; text-transform: uppercase; display: block; margin-bottom: 4px;">Funcionario Responsable OFJ:</label>
                                    <div style="font-weight: 700; color: #0f172a; font-size: 14px;">
                                        @if($solicitud->control_ofj_nombre)
                                            <i class="fa fa-user-circle text-primary"></i> {{ $solicitud->control_ofj_nombre }}
                                        @else
                                            <span class="label label-warning" style="font-size: 12px;">Pendiente asignación por Archivo</span>
                                        @endif
                                    </div>
                                </div>

                                <hr style="margin: 12px 0;">

                                <label class="text-muted" style="font-size: 11px; text-transform: uppercase; display: block; margin-bottom: 8px;">Implementos de Seguridad:</label>
                                <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 8px; margin-bottom: 15px;">
                                    <div class="row text-center">
                                        <div class="col-xs-4">
                                            <span style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 5px; color: #475569;">Guantes:</span>
                                            @if($solicitud->guantes == 'SI')
                                                <span class="label label-success" style="font-size: 11px; padding: 4px 8px;"><i class="fa fa-check"></i> SI</span>
                                            @else
                                                <span class="label label-danger" style="font-size: 11px; padding: 4px 8px;"><i class="fa fa-times"></i> NO</span>
                                            @endif
                                        </div>
                                        <div class="col-xs-4">
                                            <span style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 5px; color: #475569;">Tapabocas:</span>
                                            @if($solicitud->tapabocas == 'SI')
                                                <span class="label label-success" style="font-size: 11px; padding: 4px 8px;"><i class="fa fa-check"></i> SI</span>
                                            @else
                                                <span class="label label-danger" style="font-size: 11px; padding: 4px 8px;"><i class="fa fa-times"></i> NO</span>
                                            @endif
                                        </div>
                                        <div class="col-xs-4">
                                            <span style="font-size: 11px; font-weight: 700; display: block; margin-bottom: 5px; color: #475569;">Escalera:</span>
                                            @if($solicitud->escalera == 'SI')
                                                <span class="label label-success" style="font-size: 11px; padding: 4px 8px;"><i class="fa fa-check"></i> SI</span>
                                            @else
                                                <span class="label label-danger" style="font-size: 11px; padding: 4px 8px;"><i class="fa fa-times"></i> NO</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Recuadro de Motivo de no uso de implementos -->
                                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px; margin-bottom: 12px; background: #ffffff;">
                                    <label class="text-muted" style="font-size: 11px; text-transform: uppercase; display: block; margin-bottom: 4px;">Motivo / Observaciones Seguridad:</label>
                                    <div style="font-size: 12px; color: #1e293b; font-weight: 500;">
                                        {{ $solicitud->motivo_no_implementos ?: 'Ninguna / Utilizó implementos correspondientes' }}
                                    </div>
                                </div>

                                <!-- Observaciones Generales -->
                                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px; margin-bottom: 12px; background: #ffffff;">
                                    <label class="text-muted" style="font-size: 11px; text-transform: uppercase; display: block; margin-bottom: 4px;">Observaciones Generales:</label>
                                    <div style="font-size: 12px; color: #1e293b; font-weight: 500;">
                                        {{ $solicitud->observaciones ?: 'Sin observaciones registradas' }}
                                    </div>
                                </div>

                                @if(!empty($estaFinalizada))
                                    <div class="alert alert-success" style="font-size: 12px; margin-bottom: 0; border-radius: 6px; background-color: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                                        <i class="fa fa-lock"></i> <strong>Visita Concluida y Bloqueada:</strong> Esta solicitud cuenta con todas las firmas requeridas. No se permiten más modificaciones por auditoría.
                                    </div>
                                @else
                                    <div class="alert alert-info" style="font-size: 12px; margin-bottom: 0; border-radius: 6px; background-color: #f0f9ff; border-color: #bae6fd; color: #0369a1;">
                                        <i class="fa fa-info-circle"></i> <strong>Nota:</strong> Los implementos de seguridad, entrega física de expedientes y registro de firmas son gestionados por el personal de Oficina Judicial / Archivo.
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Columna Registro de Entrada y Salida con Firmas -->
                <div class="col-md-7">
                    <div class="box box-success" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                        <div class="box-header with-border" style="background-color: #f1f5f9; padding: 12px 18px;">
                            <h3 class="box-title" style="font-size: 15px; font-weight: 700; color: #0f172a;">
                                <i class="fa fa-pencil-square-o text-success"></i> Firmas Digitales y Tiempos de Visita
                            </h3>
                        </div>
                        <div class="box-body" style="padding: 18px;">
                            <div class="row">
                                <!-- Entrada -->
                                <div class="col-md-6 text-center">
                                    <div style="border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; background-color: #ffffff;">
                                        <h4 style="font-size: 14px; font-weight: 700; color: #16a34a; margin: 0 0 8px 0;">
                                             <i class="fa fa-sign-in"></i> Hora de Entrada: {{ $solicitud->hora_entrada ?: 'Pendiente' }}
                                        </h4>
                                        <div style="height: 120px; border: 1px dashed #cbd5e1; border-radius: 4px; display: flex; align-items: center; justify-content: center; background-color: #f8fafc;">
                                            @if($solicitud->firma_entrada)
                                                <img src="{{ $solicitud->firma_entrada }}" alt="Firma Entrada" style="max-height: 110px; max-width: 95%;">
                                            @else
                                                <span class="text-muted" style="font-size: 12px;">Sin firma de entrada</span>
                                            @endif
                                        </div>
                                        <small class="text-muted" style="display: block; margin-top: 5px;">Firma de Recibido / Ingreso</small>
                                    </div>
                                </div>

                                <!-- Salida -->
                                <div class="col-md-6 text-center">
                                    <div style="border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; background-color: #ffffff;">
                                        <h4 style="font-size: 14px; font-weight: 700; color: #0284c7; margin: 0 0 8px 0;">
                                            <i class="fa fa-sign-out"></i> Hora de Salida: {{ $solicitud->hora_salida ?: 'Pendiente' }}
                                        </h4>
                                        <div style="height: 120px; border: 1px dashed #cbd5e1; border-radius: 4px; display: flex; align-items: center; justify-content: center; background-color: #f8fafc;">
                                            @if($solicitud->firma_salida)
                                                <img src="{{ $solicitud->firma_salida }}" alt="Firma Salida" style="max-height: 110px; max-width: 95%;">
                                            @else
                                                <span class="text-muted" style="font-size: 12px;">Sin firma de salida</span>
                                            @endif
                                        </div>
                                        <small class="text-muted" style="display: block; margin-top: 5px;">Firma al Salir</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @if($puedeEditar)
        </form>
        @endif
    </section>
</div>

<script>
    function cambiarColorSelect(sel) {
        if (sel.value === 'SI') {
            sel.style.borderColor = '#16a34a';
            sel.style.color = '#16a34a';
            sel.style.backgroundColor = '#f0fdf4';
        } else {
            sel.style.borderColor = '#dc2626';
            sel.style.color = '#dc2626';
            sel.style.backgroundColor = '#fef2f2';
        }
    }

    function asignarResponsableActual() {
        const miNombre = "{{ trim((auth()->user()->name ?? '') . ' ' . (auth()->user()->lastname ?? '')) }}";
        const input = document.getElementById('control_ofj_nombre');
        if (input) {
            input.value = miNombre ? miNombre.toUpperCase() : 'OFICINA JUDICIAL';
        }
    }

    function actualizarSeguridadUI() {
        const g = document.querySelector('input[name="guantes"]:checked')?.value || 'NO';
        const t = document.querySelector('input[name="tapabocas"]:checked')?.value || 'NO';
        const e = document.querySelector('input[name="escalera"]:checked')?.value || 'NO';

        if (window.$) {
            $('#lbl-g-si').toggleClass('btn-success active', g === 'SI').toggleClass('btn-default', g !== 'SI');
            $('#lbl-g-no').toggleClass('btn-danger active', g === 'NO').toggleClass('btn-default', g !== 'NO');

            $('#lbl-t-si').toggleClass('btn-success active', t === 'SI').toggleClass('btn-default', t !== 'SI');
            $('#lbl-t-no').toggleClass('btn-danger active', t === 'NO').toggleClass('btn-default', t !== 'NO');

            $('#lbl-e-si').toggleClass('btn-success active', e === 'SI').toggleClass('btn-default', e !== 'SI');
            $('#lbl-e-no').toggleClass('btn-danger active', e === 'NO').toggleClass('btn-default', e !== 'NO');
        }
    }
</script>

@if($esOficina && empty($estaFinalizada))
<!-- ============================================================== -->
<!-- MODAL: ASIGNAR / REPROGRAMAR FECHA DE INGRESO -->
<!-- ============================================================== -->
<div class="modal fade" id="modalAsignarFecha" tabindex="-1" role="dialog" aria-labelledby="modalAsignarFechaLabel">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            <div class="modal-header" style="background-color: #003f75; color: #ffffff; padding: 15px 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.85;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalAsignarFechaLabel" style="font-weight: 700; color: #ffffff;">
                    <i class="fa fa-calendar-check-o"></i> Asignar Fecha de Ingreso: {{ $solicitud->codigo_solicitud }}
                </h4>
            </div>
            <form id="formAsignarFechaShow" action="{{ route('oficinajudicial.solicitudexpedientes.guardarFecha', $solicitud->id) }}" method="POST" onsubmit="document.getElementById('btnSubmitAsignarShow').disabled=true; document.getElementById('btnSubmitAsignarShow').innerHTML='<i class=\'fa fa-spinner fa-spin\'></i> Asignando y Notificando...';">
                @csrf
                <div class="modal-body" style="padding: 20px;">
                    <!-- RESUMEN -->
                    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 14px 16px; margin-bottom: 20px;">
                        <div class="row">
                            <div class="col-xs-6" style="margin-bottom: 8px;">
                                <small class="text-muted" style="display: block; font-weight: 600; text-transform: uppercase; font-size: 10px;">Despacho / Juzgado</small>
                                <strong style="color: #0f172a; font-size: 13px;">{{ $solicitud->juzgado }}</strong>
                            </div>
                            <div class="col-xs-6" style="margin-bottom: 8px;">
                                <small class="text-muted" style="display: block; font-weight: 600; text-transform: uppercase; font-size: 10px;">Sede Archivo</small>
                                <span class="label" style="background-color: #003f75; color: #ffffff; font-size: 11px;">{{ $solicitud->sede }}</span>
                            </div>
                            <div class="col-xs-6">
                                <small class="text-muted" style="display: block; font-weight: 600; text-transform: uppercase; font-size: 10px;">Funcionario</small>
                                <span style="font-weight: 600; color: #334155;">{{ $solicitud->nombre_empleado }} ({{ $solicitud->cedula_empleado }})</span>
                            </div>
                            <div class="col-xs-6">
                                <small class="text-muted" style="display: block; font-weight: 600; text-transform: uppercase; font-size: 10px;">Correo Despacho</small>
                                <span style="font-size: 12px; color: #0284c7;"><i class="fa fa-envelope-o"></i> {{ $solicitud->email_usuario }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- FECHA -->
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label for="fecha_ingreso_show" style="font-weight: 700; color: #0f172a; font-size: 13px;">
                            <i class="fa fa-calendar text-primary"></i> Fecha Asignada para la Visita <span class="text-danger">*</span>:
                        </label>
                        <input type="date" name="fecha_ingreso" id="fecha_ingreso_show" class="form-control input-lg" required min="{{ date('Y-m-d') }}" value="{{ $solicitud->fecha_ingreso ? $solicitud->fecha_ingreso->toDateString() : date('Y-m-d') }}" style="font-weight: 700; font-size: 16px; border: 2px solid #003f75; border-radius: 6px;">
                        <small class="text-muted" style="display: block; margin-top: 5px;">
                            Seleccione el día hábil en que el funcionario del juzgado podrá acudir a la sede asignada.
                        </small>
                    </div>

                    <!-- OBSERVACIONES -->
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label for="observaciones_programacion_show" style="font-weight: 600; color: #334155;">
                            Instrucciones u Observaciones para el Despacho (Opcional):
                        </label>
                        <textarea name="observaciones_programacion" id="observaciones_programacion_show" class="form-control" rows="3" placeholder="Ej: Presentarse en horario de 8:00 AM a 12:00 M. Preguntar por el encargado del bloque C." style="resize: vertical; text-transform: uppercase; border-radius: 6px;"></textarea>
                    </div>

                    <div style="background-color: #eff6ff; border-left: 4px solid #003f75; padding: 12px 14px; border-radius: 4px;">
                        <div style="display: flex; align-items: flex-start;">
                            <i class="fa fa-paper-plane" style="color: #003f75; font-size: 16px; margin-right: 10px; margin-top: 2px;"></i>
                            <div style="font-size: 12px; color: #1e3a8a; line-height: 1.45;">
                                <strong>Envío automático de correo:</strong> Al confirmar la fecha, se enviará de inmediato una confirmación electrónica a <u>{{ $solicitud->email_usuario }}</u> con la fecha autorizada y los requisitos obligatorios de ingreso.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 20px;">
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="font-weight: 600; border-radius: 4px;">Cancelar</button>
                    <button type="submit" id="btnSubmitAsignarShow" class="btn" style="background-color: #003f75; color: #ffffff; font-weight: 700; padding: 8px 22px; border-radius: 4px; box-shadow: 0 2px 6px rgba(0,63,117,0.3);">
                        <i class="fa fa-calendar-check-o"></i> Asignar Fecha y Notificar Despacho
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
