@extends('layouts.oficinajudicial')

@section('title', 'Registrar Entrada y Seguridad - Solicitud ' . $solicitud->codigo_solicitud)

@section('content')
<style>
    /* Reset de contenedor AdminLTE para ancho fluido 100% */
    .box.box-danger {
        border-top: none !important;
        box-shadow: none !important;
        background: transparent !important;
        padding: 0 !important;
        margin-bottom: 0 !important;
    }
    .ofj-container {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        padding: 15px 20px;
        background-color: #f8fafc;
        min-height: 850px;
    }
</style>

<div class="ofj-container">
    <section class="content-header" style="padding: 0 0 15px 0;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 style="font-size: 24px; font-weight: 700; color: #0f172a; margin: 0;">
                    <i class="fa fa-sign-in text-success"></i> Registrar Entrada y Control de Seguridad
                </h1>
                <p style="color: #64748b; margin-top: 5px; font-size: 14px;">
                    Solicitud: <strong>{{ $solicitud->codigo_solicitud }}</strong> | Sede: <strong>{{ $solicitud->sede }}</strong>
                </p>
            </div>
            <div class="col-md-4 text-right" style="padding-top: 10px;">
                <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.control') }}" class="btn btn-default" style="border-radius: 6px; font-weight: 600;">
                    <i class="fa fa-arrow-left"></i> Volver a Control de Ingreso
                </a>
            </div>
        </div>
    </section>

    <section class="content" style="padding: 0;">
        @if(session('error'))
            <div class="alert alert-danger" style="border-radius: 6px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('oficinajudicial.solicitudexpedientes.oficina.entrada', $solicitud->token_firma ?: $solicitud->id) }}" method="POST" id="formEntradaDirecta" onsubmit="return validarEntradaDirecta(event);">
            @csrf

            <!-- RESUMEN DE LA VISITA -->
            <div class="box box-solid" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
                <div class="box-body" style="padding: 20px;">
                    <div class="row">
                        <div class="col-md-3">
                            <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Despacho / Juzgado:</strong>
                            <div style="font-weight: 700; color: #1e293b;">{{ $solicitud->juzgado }}</div>
                            <small class="text-muted">{{ $solicitud->email_usuario }}</small>
                        </div>
                        <div class="col-md-3">
                            <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Funcionario que Ingresa:</strong>
                            <div style="font-weight: 700; color: #0f172a;">{{ $solicitud->nombre_empleado }}</div>
                            <small class="text-muted">C.C. {{ $solicitud->cedula_empleado }}</small>
                        </div>
                        <div class="col-md-3">
                            <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Fechas (Solicitud / Visita):</strong>
                            <div style="font-size: 12px; color: #475569; margin-top: 2px;">
                                <i class="fa fa-calendar-plus-o text-primary"></i> Rad.: <strong>{{ $solicitud->created_at ? $solicitud->created_at->format('d/m/Y H:i') : '-' }}</strong>
                            </div>
                            <div style="font-size: 12px; font-weight: 700; color: #0284c7; margin-top: 2px;">
                                <i class="fa fa-calendar-check-o text-yellow"></i> Visita: {{ $solicitud->fecha_ingreso ? $solicitud->fecha_ingreso->format('d/m/Y') : '-' }}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Responsable Oficina Judicial:</strong>
                            <div style="font-weight: 700; color: #166534;">{{ mb_strtoupper(trim((auth()->user()->name ?? '') . ' ' . (auth()->user()->lastname ?? ''))) }}</div>
                            <small class="text-success"><i class="fa fa-check-circle"></i> Asignado automáticamente</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- IMPLEMENTOS DE SEGURIDAD (EDITABLES) -->
            <div class="box box-info" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
                <div class="box-header with-border" style="background-color: #f1f5f9; padding: 12px 18px;">
                    <h3 class="box-title" style="font-size: 15px; font-weight: 700; color: #0f172a;">
                        <i class="fa fa-shield text-info"></i> Control de Implementos de Seguridad (Marcar SI / NO)
                    </h3>
                </div>
                <div class="box-body" style="padding: 20px;">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px;">1. Guantes <span class="text-danger">*</span>:</label>
                            <label class="radio-inline" style="font-weight: 700; font-size: 14px;">
                                <input type="radio" name="guantes" value="SI" {{ old('guantes', $solicitud->guantes ?: 'SI') == 'SI' ? 'checked' : '' }} onchange="checkImpl();"> SI
                            </label>
                            <label class="radio-inline" style="font-weight: 700; font-size: 14px; margin-left: 20px;">
                                <input type="radio" name="guantes" value="NO" {{ old('guantes', $solicitud->guantes) == 'NO' ? 'checked' : '' }} onchange="checkImpl();"> NO
                            </label>
                        </div>
                        <div class="col-md-4">
                            <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px;">2. Tapabocas <span class="text-danger">*</span>:</label>
                            <label class="radio-inline" style="font-weight: 700; font-size: 14px;">
                                <input type="radio" name="tapabocas" value="SI" {{ old('tapabocas', $solicitud->tapabocas ?: 'SI') == 'SI' ? 'checked' : '' }} onchange="checkImpl();"> SI
                            </label>
                            <label class="radio-inline" style="font-weight: 700; font-size: 14px; margin-left: 20px;">
                                <input type="radio" name="tapabocas" value="NO" {{ old('tapabocas', $solicitud->tapabocas) == 'NO' ? 'checked' : '' }} onchange="checkImpl();"> NO
                            </label>
                        </div>
                        <div class="col-md-4">
                            <label style="display: block; font-weight: 700; font-size: 14px; margin-bottom: 8px;">3. Escalera <span class="text-danger">*</span>:</label>
                            <label class="radio-inline" style="font-weight: 700; font-size: 14px;">
                                <input type="radio" name="escalera" value="SI" {{ old('escalera', $solicitud->escalera ?: 'SI') == 'SI' ? 'checked' : '' }} onchange="checkImpl();"> SI
                            </label>
                            <label class="radio-inline" style="font-weight: 700; font-size: 14px; margin-left: 20px;">
                                <input type="radio" name="escalera" value="NO" {{ old('escalera', $solicitud->escalera) == 'NO' ? 'checked' : '' }} onchange="checkImpl();"> NO
                            </label>
                        </div>
                    </div>

                    <div class="row" id="rowMotivo" style="margin-top: 15px; display: none;">
                        <div class="col-md-12">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label style="font-weight: 700; color: #b91c1c;">
                                    <i class="fa fa-exclamation-triangle"></i> Motivo por el cual no usa los implementos de seguridad / Observaciones <span class="text-danger">*</span>:
                                </label>
                                <textarea name="motivo_no_implementos" id="motivo_no_implementos" class="form-control" rows="2" placeholder="Especifique el motivo..." style="text-transform: uppercase;">{{ old('motivo_no_implementos', $solicitud->motivo_no_implementos) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RELACIÓN DE EXPEDIENTES Y CONTROL DE ENTREGA INDIVIDUAL -->
            <div class="box box-primary" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
                <div class="box-header with-border" style="background-color: #f1f5f9; padding: 12px 18px;">
                    <h3 class="box-title" style="font-size: 15px; font-weight: 700; color: #0f172a;">
                        <i class="fa fa-folder-open text-primary"></i> Expedientes Solicitados - Control de Retiro
                    </h3>
                    <p style="color: #64748b; font-size: 12px; margin: 3px 0 0 0;">
                        Si el funcionario solicitó varios expedientes y solo retira uno o algunos, marque cuáles se entregan y especifique la observación correspondiente.
                    </p>
                </div>
                <div class="box-body no-padding table-responsive">
                    <table class="table table-bordered table-striped" style="margin-bottom: 0;">
                        <thead style="background-color: #1e293b; color: #ffffff;">
                            <tr>
                                <th style="width: 40px; text-align: center;">Item</th>
                                <th style="min-width: 200px;">Radicación (23 Dígitos)</th>
                                <th>Demandante / Demandado</th>
                                <th style="width: 90px; text-align: center;">Bodega / Caja</th>
                                <th style="width: 140px; text-align: center;">¿Se Entrega / Lleva?</th>
                                <th style="min-width: 250px;">Observación del Expediente</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($solicitud->expedientes as $exp)
                                <tr style="vertical-align: middle;">
                                    <td style="text-align: center; font-weight: 700;">{{ $exp->item }}</td>
                                    <td>
                                        <strong style="color: #0284c7; font-family: monospace; font-size: 13px;">{{ $exp->radicacion }}</strong>
                                    </td>
                                    <td style="font-size: 12px; text-transform: uppercase;">
                                        <strong>Dte:</strong> {{ $exp->demandante ?: '-' }}<br>
                                        <strong>Ddo:</strong> {{ $exp->demandado ?: '-' }}
                                    </td>
                                    <td style="text-align: center; font-size: 11px;">
                                        B: <strong>{{ $exp->bodega ?: '-' }}</strong><br>
                                        C: <strong>{{ $exp->caja_numero ?: '-' }}</strong>
                                    </td>
                                    <td style="text-align: center;">
                                        <label style="cursor: pointer; font-size: 13px;">
                                            <input type="checkbox" name="expedientes_entrega[{{ $exp->id }}][entregado]" value="1" {{ old("expedientes_entrega.{$exp->id}.entregado", $exp->entregado ?: 'SI') == 'SI' ? 'checked' : '' }} style="transform: scale(1.3); margin-right: 6px;">
                                            <span style="font-weight: 700; color: #16a34a;">SI SE ENTREGA</span>
                                        </label>
                                    </td>
                                    <td>
                                        <input type="text" name="expedientes_entrega[{{ $exp->id }}][observaciones]" class="form-control input-sm" placeholder="Ej: Solo lleva este expediente / No ubicado..." value="{{ old("expedientes_entrega.{$exp->id}.observaciones", $exp->observaciones) }}" style="text-transform: uppercase;">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- HORA DE ENTRADA, OBSERVACIONES Y FIRMA -->
            <div class="row">
                <div class="col-md-5">
                    <div class="box box-solid" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                        <div class="box-body" style="padding: 18px;">
                            <div class="form-group">
                                <label style="font-weight: 700; color: #1e293b;">Hora de Entrada <span class="text-danger">*</span>:</label>
                                <input type="time" name="hora_entrada" id="hora_entrada" class="form-control input-lg" value="{{ old('hora_entrada', $solicitud->hora_entrada ?: date('H:i')) }}" required style="font-weight: 700; font-size: 16px;">
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #475569;">Observaciones Generales de la Visita:</label>
                                <textarea name="observaciones" class="form-control" rows="3" placeholder="Observaciones generales..." style="text-transform: uppercase;">{{ old('observaciones', $solicitud->observaciones) }}</textarea>
                            </div>

                            <!-- BOTÓN FIRMA MÓVIL POR LINK -->
                            <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 12px; margin-top: 15px;">
                                <strong style="color: #166534; font-size: 12px; display: block; margin-bottom: 5px;">
                                    <i class="fa fa-mobile-phone fa-lg"></i> ¿Desea que el funcionario firme en su propio celular o PC?
                                </strong>
                                <div class="input-group">
                                    <input type="text" id="linkFirmaMovil" class="form-control input-sm" value="{{ route('oficinajudicial.solicitudexpedientes.firmar', $solicitud->token_firma ?: $solicitud->id) }}" readonly>
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-default btn-sm" onclick="copiarLinkFirma();" title="Copiar Enlace">
                                            <i class="fa fa-copy"></i> Copiar
                                        </button>
                                        <a href="https://api.whatsapp.com/send?text={{ urlencode('Por favor realice su firma digital de visita en el siguiente enlace: ' . route('oficinajudicial.solicitudexpedientes.firmar', $solicitud->token_firma ?: $solicitud->id)) }}" target="_blank" class="btn btn-success btn-sm" title="Enviar por WhatsApp">
                                            <i class="fa fa-whatsapp"></i>
                                        </a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Canvas de Firma Digital en Pantalla -->
                <div class="col-md-7">
                    <div class="box box-success" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                        <div class="box-header with-border" style="background-color: #f1f5f9; padding: 12px 18px; display: flex; justify-content: space-between; align-items: center;">
                            <h3 class="box-title" style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">
                                <i class="fa fa-pencil text-success"></i> Firma Digital del Funcionario que Ingresa <span class="text-danger">*</span>
                            </h3>
                            <button type="button" class="btn btn-xs btn-default text-danger" onclick="limpiarCanvasEntrada();">
                                <i class="fa fa-eraser"></i> Limpiar Firma
                            </button>
                        </div>
                        <div class="box-body" style="padding: 18px;">
                            <div style="border: 2px dashed #94a3b8; border-radius: 8px; background: #ffffff; height: 180px; position: relative;">
                                <canvas id="canvasEntradaDirecta" style="width: 100%; height: 100%; display: block; cursor: crosshair;"></canvas>
                            </div>
                            <input type="hidden" name="firma_entrada" id="firma_entrada_input" value="{{ $solicitud->firma_entrada }}">
                            <small class="text-muted" style="display: block; margin-top: 6px;">
                                <i class="fa fa-info-circle"></i> Firme directamente con el dedo, lápiz táctil o mouse.
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BOTONES -->
            <div class="row" style="margin-bottom: 30px;">
                <div class="col-md-12 text-right">
                    <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.control') }}" class="btn btn-default btn-lg" style="margin-right: 10px; border-radius: 6px;">
                        Cancelar
                    </a>
                    <button type="submit" id="btnSubmitEntrada" class="btn btn-success btn-lg" style="border-radius: 6px; font-weight: 700; padding: 12px 30px; box-shadow: 0 4px 6px -1px rgba(22, 163, 74, 0.4);">
                        <i class="fa fa-check"></i> Registrar Entrada de Personal
                    </button>
                </div>
            </div>
        </form>
    </section>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    let padDirecto = null;

    function checkImpl() {
        const g = document.querySelector('input[name="guantes"]:checked')?.value || 'SI';
        const t = document.querySelector('input[name="tapabocas"]:checked')?.value || 'SI';
        const e = document.querySelector('input[name="escalera"]:checked')?.value || 'SI';

        const row = document.getElementById('rowMotivo');
        const txt = document.getElementById('motivo_no_implementos');

        if (g === 'NO' || t === 'NO' || e === 'NO') {
            row.style.display = 'block';
            txt.required = true;
        } else {
            row.style.display = 'none';
            txt.required = false;
        }
    }

    function resizePadDirecto() {
        const canvas = document.getElementById('canvasEntradaDirecta');
        if (!canvas) return;
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        if (padDirecto) padDirecto.clear();
    }

    window.addEventListener("resize", resizePadDirecto);

    document.addEventListener('DOMContentLoaded', function() {
        checkImpl();
        const canvas = document.getElementById('canvasEntradaDirecta');
        if (canvas) {
            resizePadDirecto();
            padDirecto = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 1)'
            });

            @if($solicitud->firma_entrada)
                padDirecto.fromDataURL('{{ $solicitud->firma_entrada }}');
            @endif
        }
    });

    function limpiarCanvasEntrada() {
        if (padDirecto) padDirecto.clear();
        document.getElementById('firma_entrada_input').value = '';
    }

    function copiarLinkFirma() {
        const link = document.getElementById('linkFirmaMovil');
        link.select();
        document.execCommand('copy');
        alert('¡Enlace de firma copiado al portapapeles! Puede pegarlo y enviarlo por WhatsApp o chat al funcionario.');
    }

    function validarEntradaDirecta(e) {
        if (!padDirecto || padDirecto.isEmpty()) {
            const valPrevio = document.getElementById('firma_entrada_input').value;
            if (!valPrevio) {
                alert('Debe capturar la firma digital del empleado antes de registrar el ingreso.');
                return false;
            }
        } else {
            document.getElementById('firma_entrada_input').value = padDirecto.toDataURL('image/png');
        }

        const g = document.querySelector('input[name="guantes"]:checked')?.value || 'SI';
        const t = document.querySelector('input[name="tapabocas"]:checked')?.value || 'SI';
        const esc = document.querySelector('input[name="escalera"]:checked')?.value || 'SI';
        const motivo = document.getElementById('motivo_no_implementos').value.trim();

        if ((g === 'NO' || t === 'NO' || esc === 'NO') && motivo === '') {
            alert('Debe especificar el motivo por el cual no usa los implementos de seguridad requeridos.');
            document.getElementById('motivo_no_implementos').focus();
            return false;
        }

        const btn = document.getElementById('btnSubmitEntrada');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Guardando Entrada...';
        return true;
    }
</script>
@endpush
@endsection
