@php
    $expedientes = $expedientes ?? ($solicitud->expedientes ?? collect([]));
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Fecha de Ingreso - Oficina Judicial / Archivo</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 20px;
            color: #1e293b;
            line-height: 1.5;
        }
        .email-container {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }
        .email-header {
            background-color: #003f75;
            color: #ffffff;
            padding: 26px 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .email-header p {
            margin: 6px 0 0 0;
            font-size: 13px;
            color: #e0f2fe;
            font-weight: 500;
        }
        .email-body {
            padding: 30px;
        }
        .badge-solicitud {
            display: inline-block;
            background-color: #e0f2fe;
            color: #003f75;
            font-weight: 800;
            font-size: 14px;
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid #bae6fd;
            margin-bottom: 15px;
        }
        .alert-programada {
            background-color: #f8fafc;
            border-left: 5px solid #003f75;
            padding: 16px 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .datos-grid {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }
        .datos-grid td {
            padding: 7px 0;
            vertical-align: top;
            font-size: 14px;
        }
        .datos-grid td.label {
            font-weight: 700;
            color: #475569;
            width: 40%;
        }
        .datos-grid td.value {
            color: #0f172a;
            font-weight: 600;
        }
        .fecha-destacada {
            background-color: #003f75;
            color: #ffffff;
            padding: 12px 18px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 800;
            display: inline-block;
            margin-top: 5px;
        }
        .table-exp {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 13px;
        }
        .table-exp th {
            background-color: #003f75;
            color: #ffffff;
            padding: 10px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
        }
        .table-exp td {
            padding: 9px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-exp tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .protocolo-box {
            background-color: #fffbeb;
            border: 1px solid #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 14px 18px;
            border-radius: 6px;
            margin-top: 25px;
            font-size: 13px;
            color: #92400e;
        }
        .email-footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- HEADER -->
        <div class="email-header">
            <h1>Oficina Judicial / Archivo Central</h1>
            <p>Dirección Seccional de Administración Judicial de Cali</p>
        </div>

        <!-- BODY -->
        <div class="email-body">
            <div class="badge-solicitud">
                Solicitud: {{ $solicitud->codigo_solicitud }}
            </div>

            <h2 style="font-size: 18px; color: #003f75; margin: 0 0 10px 0; font-weight: 800;">
                Confirmación de Fecha de Ingreso y Asistencia
            </h2>

            <p style="margin: 0 0 15px 0; font-size: 14px; color: #334155;">
                Apreciado(a) <strong>{{ $solicitud->juzgado }}</strong>:
            </p>

            <p style="margin: 0 0 15px 0; font-size: 14px; color: #334155;">
                Le informamos que la <strong>Oficina Judicial / Archivo Central</strong> ha programado y asignado la fecha oficial de visita e ingreso para la consulta y retiro de expedientes solicitados.
            </p>

            <!-- DETALLE DE PROGRAMACIÓN -->
            <div class="alert-programada">
                <div style="font-size: 13px; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 4px;">
                    Fecha de Asistencia Asignada:
                </div>
                <div class="fecha-destacada">
                    📅 {{ \Carbon\Carbon::parse($solicitud->fecha_ingreso)->translatedFormat('l, d \d\e F \d\e Y') }} ({{ \Carbon\Carbon::parse($solicitud->fecha_ingreso)->format('d/m/Y') }})
                </div>

                <table class="datos-grid" style="margin-top: 15px;">
                    <tr>
                        <td class="label">Sede Programada:</td>
                        <td class="value">{{ $solicitud->sede }}</td>
                    </tr>
                    <tr>
                        <td class="label">Funcionario que Asiste:</td>
                        <td class="value">{{ $solicitud->nombre_empleado }} (C.C. {{ $solicitud->cedula_empleado }})</td>
                    </tr>
                    @if(!empty($solicitud->personal_requerido))
                    <tr>
                        <td class="label">Personal Requerido:</td>
                        <td class="value">{{ $solicitud->personal_requerido }}</td>
                    </tr>
                    @endif
                    @if(!empty($responsable))
                    <tr>
                        <td class="label">Asignado / Programado por:</td>
                        <td class="value">{{ $responsable }}</td>
                    </tr>
                    @endif
                    @if(!empty($observacion_fecha))
                    <tr>
                        <td class="label">Indicaciones / Observaciones:</td>
                        <td class="value" style="color: #003f75;">{{ $observacion_fecha }}</td>
                    </tr>
                    @endif
                </table>
            </div>

            <!-- EXPEDIENTES SOLICITADOS -->
            <h3 style="font-size: 15px; color: #003f75; margin: 25px 0 10px 0; font-weight: 700;">
                Expedientes a Consultar / Retirar ({{ $expedientes->count() }}):
            </h3>

            <table class="table-exp">
                <thead>
                    <tr>
                        <th style="width: 8%;">#</th>
                        <th>Radicación (23 Dígitos)</th>
                        <th>Partes (Demandante / Demandado)</th>
                        <th>Ubicación</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expedientes as $exp)
                    <tr>
                        <td>{{ $exp->item }}</td>
                        <td><strong style="color: #003f75;">{{ $exp->radicacion }}</strong></td>
                        <td>
                            @if($exp->demandante) <div><small style="color: #64748b;">Dte:</small> {{ $exp->demandante }}</div> @endif
                            @if($exp->demandado) <div><small style="color: #64748b;">Ddo:</small> {{ $exp->demandado }}</div> @endif
                            @if(!$exp->demandante && !$exp->demandado) <span style="color: #94a3b8;">-</span> @endif
                        </td>
                        <td>
                            @if($exp->bodega) <div><small style="color: #64748b;">Bodega:</small> {{ $exp->bodega }}</div> @endif
                            @if($exp->caja_numero) <div><small style="color: #64748b;">Caja:</small> {{ $exp->caja_numero }}</div> @endif
                            @if(!$exp->bodega && !$exp->caja_numero) <span style="color: #94a3b8;">-</span> @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- PROTOCOLO DE SEGURIDAD -->
            <div class="protocolo-box">
                <strong style="font-size: 13px; display: block; margin-bottom: 5px;">⚠️ Protocolo de Asistencia y Seguridad:</strong>
                <ul style="margin: 0; padding-left: 20px;">
                    <li>El funcionario debe presentar su <strong>cédula de ciudadanía física original</strong> al momento del ingreso.</li>
                    <li>Es obligatorio el uso de elementos de bioseguridad requeridos (<strong>guantes y tapabocas</strong>).</li>
                    <li>Asistir puntualmente en la fecha programada. El registro de entrada, verificación y firma digital se realizará directamente en la sede.</li>
                </ul>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="email-footer">
            <p style="margin: 0 0 5px 0;">Este es un mensaje automático generado por el Sistema Integrado <strong>SIRISCALI</strong>.</p>
            <p style="margin: 0;">Oficina Judicial / Archivo Central &copy; {{ date('Y') }} - Rama Judicial de Colombia</p>
        </div>
    </div>
</body>
</html>
