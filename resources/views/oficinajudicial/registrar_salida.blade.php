@extends('layouts.oficinajudicial')

@section('title', 'Registrar Salida de Archivo - Solicitud ' . $solicitud->codigo_solicitud)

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
                    <i class="fa fa-sign-out text-primary"></i> Registrar Salida de Archivo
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
        <form action="{{ route('oficinajudicial.solicitudexpedientes.oficina.salida', $solicitud->token_firma ?: $solicitud->id) }}" method="POST" id="formSalidaDirecta" onsubmit="return validarSalidaDirecta(event);">
            @csrf

            <!-- DATOS RESUMEN -->
            <div class="box box-solid" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); margin-bottom: 20px;">
                <div class="box-body" style="padding: 20px;">
                    <div class="row">
                        <div class="col-md-3">
                            <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Funcionario Visitante:</strong>
                            <div style="font-weight: 700; color: #0f172a;">{{ $solicitud->nombre_empleado }}</div>
                            <small class="text-muted">C.C. {{ $solicitud->cedula_empleado }}</small>
                        </div>
                        <div class="col-md-3">
                            <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Despacho:</strong>
                            <div style="font-weight: 700; color: #1e293b;">{{ $solicitud->juzgado }}</div>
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
                            <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Hora de Entrada:</strong>
                            <div style="font-weight: 700; color: #16a34a; font-size: 15px;">
                                <i class="fa fa-clock-o"></i> {{ $solicitud->hora_entrada ?: 'Registrada' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- HORA DE SALIDA, OBSERVACIONES Y FIRMA -->
            <div class="row">
                <div class="col-md-5">
                    <div class="box box-solid" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                        <div class="box-body" style="padding: 18px;">
                            <div class="form-group">
                                <label style="font-weight: 700; color: #1e293b;">Hora de Salida <span class="text-danger">*</span>:</label>
                                <input type="time" name="hora_salida" id="hora_salida" class="form-control input-lg" value="{{ old('hora_salida', $solicitud->hora_salida ?: date('H:i')) }}" required style="font-weight: 700; font-size: 16px;">
                            </div>
                            <div class="form-group">
                                <label style="font-weight: 600; color: #475569;">Observaciones de Salida:</label>
                                <textarea name="observaciones" class="form-control" rows="3" placeholder="Opcional..." style="text-transform: uppercase;">{{ old('observaciones') }}</textarea>
                            </div>

                            <!-- LINK PARA FIRMA EN CELULAR -->
                            <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 12px; margin-top: 15px;">
                                <strong style="color: #166534; font-size: 12px; display: block; margin-bottom: 5px;">
                                    <i class="fa fa-mobile-phone fa-lg"></i> Firmar en Celular o PC:
                                </strong>
                                <div class="input-group">
                                    <input type="text" id="linkFirmaMovilSalida" class="form-control input-sm" value="{{ route('oficinajudicial.solicitudexpedientes.firmar', $solicitud->token_firma ?: $solicitud->id) }}" readonly>
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-default btn-sm" onclick="copiarLinkFirmaSalida();">
                                            <i class="fa fa-copy"></i> Copiar
                                        </button>
                                        <a href="https://api.whatsapp.com/send?text={{ urlencode('Por favor realice su firma digital de salida en: ' . route('oficinajudicial.solicitudexpedientes.firmar', $solicitud->token_firma ?: $solicitud->id)) }}" target="_blank" class="btn btn-success btn-sm">
                                            <i class="fa fa-whatsapp"></i>
                                        </a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="box box-primary" style="border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                        <div class="box-header with-border" style="background-color: #f1f5f9; padding: 12px 18px; display: flex; justify-content: space-between; align-items: center;">
                            <h3 class="box-title" style="font-size: 15px; font-weight: 700; color: #0f172a; margin: 0;">
                                <i class="fa fa-pencil text-primary"></i> Firma Digital del Funcionario al Salir <span class="text-danger">*</span>
                            </h3>
                            <button type="button" class="btn btn-xs btn-default text-danger" onclick="limpiarCanvasSalida();">
                                <i class="fa fa-eraser"></i> Limpiar Firma
                            </button>
                        </div>
                        <div class="box-body" style="padding: 18px;">
                            <div style="border: 2px dashed #94a3b8; border-radius: 8px; background: #ffffff; height: 180px; position: relative;">
                                <canvas id="canvasSalidaDirecta" style="width: 100%; height: 100%; display: block; cursor: crosshair;"></canvas>
                            </div>
                            <input type="hidden" name="firma_salida" id="firma_salida_input" value="{{ $solicitud->firma_salida }}">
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
                    <button type="submit" id="btnSubmitSalida" class="btn btn-primary btn-lg" style="border-radius: 6px; font-weight: 700; padding: 12px 30px; box-shadow: 0 4px 6px -1px rgba(2, 132, 199, 0.4);">
                        <i class="fa fa-check"></i> Finalizar Visita y Registrar Salida
                    </button>
                </div>
            </div>
        </form>
    </section>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    let padSalidaDirecto = null;

    function resizePadSalidaDirecto() {
        const canvas = document.getElementById('canvasSalidaDirecta');
        if (!canvas) return;
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        if (padSalidaDirecto) padSalidaDirecto.clear();
    }

    window.addEventListener("resize", resizePadSalidaDirecto);

    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('canvasSalidaDirecta');
        if (canvas) {
            resizePadSalidaDirecto();
            padSalidaDirecto = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 1)'
            });

            @if($solicitud->firma_salida)
                padSalidaDirecto.fromDataURL('{{ $solicitud->firma_salida }}');
            @endif
        }
    });

    function limpiarCanvasSalida() {
        if (padSalidaDirecto) padSalidaDirecto.clear();
        document.getElementById('firma_salida_input').value = '';
    }

    function copiarLinkFirmaSalida() {
        const link = document.getElementById('linkFirmaMovilSalida');
        link.select();
        document.execCommand('copy');
        alert('¡Enlace de firma copiado!');
    }

    function validarSalidaDirecta(e) {
        if (!padSalidaDirecto || padSalidaDirecto.isEmpty()) {
            const valPrevio = document.getElementById('firma_salida_input').value;
            if (!valPrevio) {
                alert('Debe capturar la firma digital del empleado antes de finalizar la visita.');
                return false;
            }
        } else {
            document.getElementById('firma_salida_input').value = padSalidaDirecto.toDataURL('image/png');
        }

        const btn = document.getElementById('btnSubmitSalida');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Finalizando visita...';
        return true;
    }
</script>
@endpush
@endsection
