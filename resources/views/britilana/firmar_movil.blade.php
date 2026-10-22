<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Firma Digital de Visita - Rama Judicial</title>
    <link rel="stylesheet" href="/adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/adminlte/bower_components/font-awesome/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Roboto', sans-serif;
            color: #0f172a;
            margin: 0;
            padding: 10px;
        }
        .sign-card {
            max-width: 650px;
            margin: 10px auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }
        .sign-header {
            background: #0f172a;
            color: #ffffff;
            padding: 16px 20px;
            text-align: center;
        }
        .signature-pad-container {
            border: 2px dashed #0284c7;
            border-radius: 8px;
            background: #ffffff;
            position: relative;
            height: 220px;
            width: 100%;
            touch-action: none;
            margin-top: 10px;
        }
        .signature-canvas {
            width: 100%;
            height: 100%;
            display: block;
        }
        .exp-badge {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 6px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="sign-card">
    <div class="sign-header">
        <h4 style="margin: 0; font-weight: 700; font-size: 17px;">
            <i class="fa fa-pencil-square-o text-info"></i> Control de Entrada / Salida - Archivo Central
        </h4>
        <small style="color: #94a3b8; font-size: 12px;">Rama Judicial - Consejo Superior de la Judicatura</small>
    </div>

    <div style="padding: 20px;">
        @if(session('success'))
            <div class="alert alert-success text-center" style="border-radius: 8px;">
                <h4><i class="fa fa-check-circle"></i> ¡Firma Registrada!</h4>
                <p>{{ session('success') }}</p>
                <small class="text-muted">Puede cerrar esta ventana en su teléfono o equipo.</small>
            </div>
        @endif

        <!-- DATOS DE LA VISITA -->
        <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; margin-bottom: 15px;">
            <div class="row">
                <div class="col-xs-6">
                    <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Código:</strong>
                    <div style="font-weight: 700; color: #0284c7;">{{ $solicitud->codigo_solicitud }}</div>
                </div>
                <div class="col-xs-6 text-right">
                    <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Sede:</strong>
                    <div><span class="label label-primary" style="font-size: 11px;">{{ $solicitud->sede }}</span></div>
                </div>
            </div>
            <hr style="margin: 8px 0; border-color: #e2e8f0;">
            <div>
                <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Juzgado:</strong>
                <div style="font-weight: 700;">{{ $solicitud->juzgado }}</div>
            </div>
            <div style="margin-top: 4px;">
                <strong style="color: #64748b; font-size: 11px; text-transform: uppercase;">Funcionario que Asiste:</strong>
                <div style="font-weight: 700; color: #0f172a;">{{ $solicitud->nombre_empleado }} (C.C. {{ $solicitud->cedula_empleado }})</div>
            </div>
        </div>

        <!-- RELACIÓN DE EXPEDIENTES -->
        <div style="margin-bottom: 15px;">
            <label style="font-size: 13px; font-weight: 700; color: #334155;">
                <i class="fa fa-folder-open text-warning"></i> Expedientes a Consultar / Retirar ({{ $solicitud->expedientes->count() }}):
            </label>
            <div style="max-height: 140px; overflow-y: auto;">
                @foreach($solicitud->expedientes as $exp)
                    <div class="exp-badge">
                        <strong style="color: #0284c7; font-family: monospace;">{{ $exp->radicacion }}</strong>
                        @if($exp->demandante || $exp->demandado)
                            <div style="font-size: 11px; color: #64748b;">
                                Dte: {{ $exp->demandante ?: '-' }} | Ddo: {{ $exp->demandado ?: '-' }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        @if(!empty($bloqueado))
            <div class="alert alert-danger" style="border-radius: 8px; font-size: 14px; padding: 15px; margin-bottom: 20px;">
                <h4 style="margin-top: 0; font-weight: 700;"><i class="fa fa-ban"></i> Firma No Disponible</h4>
                <p style="margin: 0;">{{ $motivoBloqueo ?? 'Esta solicitud no se encuentra disponible para firma.' }}</p>
            </div>

            <!-- MUESTRA DE FIRMAS EXISTENTES SI LAS HAY -->
            @if($solicitud->firma_entrada || $solicitud->firma_salida)
                <div class="row" style="margin-bottom: 15px;">
                    @if($solicitud->firma_entrada)
                        <div class="col-xs-6 text-center">
                            <div style="border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; background: #ffffff;">
                                <strong style="color: #16a34a; font-size: 12px; display: block; margin-bottom: 5px;">
                                    <i class="fa fa-check-circle"></i> Firma Entrada ({{ $solicitud->hora_entrada }})
                                </strong>
                                <img src="{{ $solicitud->firma_entrada }}" alt="Firma Entrada" style="max-height: 80px; max-width: 100%;">
                            </div>
                        </div>
                    @endif
                    @if($solicitud->firma_salida)
                        <div class="col-xs-6 text-center">
                            <div style="border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; background: #ffffff;">
                                <strong style="color: #0284c7; font-size: 12px; display: block; margin-bottom: 5px;">
                                    <i class="fa fa-check-circle"></i> Firma Salida ({{ $solicitud->hora_salida }})
                                </strong>
                                <img src="{{ $solicitud->firma_salida }}" alt="Firma Salida" style="max-height: 80px; max-width: 100%;">
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        @else
            @php
                $tipoFirma = ($solicitud->estado == 'EN_SALA' && $solicitud->firma_entrada) ? 'salida' : 'entrada';
            @endphp

            <!-- FORMULARIO DE CAPTURA DE FIRMA -->
            <form method="POST" action="{{ route('oficinajudicial.solicitudexpedientes.firmar', $solicitud->token_firma) }}" onsubmit="return validarFirmaMovil(event);">
                @csrf
                <input type="hidden" name="tipo_firma" value="{{ $tipoFirma }}">
                <input type="hidden" name="firma" id="inputFirmaMovil">

                <div class="alert alert-warning" style="background-color: #fffbeb; border-color: #fde68a; color: #92400e; border-radius: 8px; font-size: 13px;">
                    <i class="fa fa-info-circle"></i> Por favor realice su <strong>Firma Digital de {{ strtoupper($tipoFirma) }}</strong> en el recuadro blanco usando su dedo o lápiz táctil.
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <strong style="font-size: 14px; color: #0f172a;">
                        Firma de {{ ucfirst($tipoFirma) }}:
                    </strong>
                    <button type="button" class="btn btn-xs btn-default text-danger" onclick="limpiarCanvasMovil();">
                        <i class="fa fa-eraser"></i> Limpiar
                    </button>
                </div>

                <div class="signature-pad-container" id="containerMovil">
                    <canvas id="canvasMovil" class="signature-canvas"></canvas>
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" id="btnGuardarFirmaMovil" class="btn btn-success btn-lg btn-block" style="font-weight: 700; border-radius: 8px; padding: 12px; box-shadow: 0 4px 6px -1px rgba(22, 163, 74, 0.4);">
                        <i class="fa fa-check"></i> Guardar y Confirmar Firma
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    let padMovil = null;

    function resizePad() {
        const canvas = document.getElementById('canvasMovil');
        if (!canvas) return;
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        if (padMovil) padMovil.clear();
    }

    window.addEventListener("resize", resizePad);

    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('canvasMovil');
        if (canvas) {
            resizePad();
            padMovil = new SignaturePad(canvas, {
                backgroundColor: 'rgba(255, 255, 255, 1)'
            });
        }
    });

    function limpiarCanvasMovil() {
        if (padMovil) padMovil.clear();
    }

    function validarFirmaMovil(e) {
        if (!padMovil || padMovil.isEmpty()) {
            alert('Por favor realice su firma en el recuadro antes de continuar.');
            return false;
        }

        const dataUrl = padMovil.toDataURL('image/png');
        document.getElementById('inputFirmaMovil').value = dataUrl;

        const btn = document.getElementById('btnGuardarFirmaMovil');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Guardando firma...';
        return true;
    }
</script>
</body>
</html>
