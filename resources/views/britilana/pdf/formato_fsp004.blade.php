<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formato FSP004 (V03) - Control de Entrada de Expedientes</title>
    <style>
        @page {
            margin: 12mm 10mm 12mm 10mm;
            size: letter landscape;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7.5pt;
            color: #000000;
            line-height: 1.15;
            margin: 0;
            padding: 0;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        th, td {
            border: 1px solid #000000;
            padding: 2px 3px;
            vertical-align: middle;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        .header-table {
            border: 1px solid #000000;
            margin-bottom: 5px;
        }
        .header-table td {
            border: none;
            padding: 3px 5px;
        }
        .header-title {
            font-size: 8pt;
            font-weight: bold;
            line-height: 1.15;
            text-align: center;
        }
        .formato-title {
            font-size: 9pt;
            font-weight: bold;
            text-align: center;
            background-color: #ffffff;
            border-top: 1px solid #000000;
            border-bottom: 1px solid #000000;
            padding: 3px;
            margin: 3px 0 5px 0;
        }

        .meta-table {
            margin-bottom: 6px;
        }
        .meta-table td {
            font-size: 7.5pt;
            padding: 3px 5px;
        }
        .sede-box {
            font-size: 7.5pt;
            font-weight: bold;
            background-color: #f9f9f9;
            text-align: center;
            padding: 3px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 6px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000000;
            padding: 2px 2px;
            word-wrap: break-word;
            overflow: hidden;
        }
        .data-table th {
            font-size: 6.5pt;
            padding: 3px 1px;
            text-transform: uppercase;
            line-height: 1.1;
        }
        .data-table td {
            font-size: 6.5pt;
            line-height: 1.15;
        }

        .signature-img {
            max-height: 28px;
            max-width: 60px;
            display: block;
            margin: 0 auto;
        }
        .footer-note {
            font-size: 6pt;
            color: #555555;
            margin-top: 4px;
        }
    </style>
</head>
<body>

    <!-- ENCABEZADO INSTITUCIONAL RAMA JUDICIAL -->
    <table class="header-table">
        <tr>
            <td style="width: 25%; text-align: left; vertical-align: middle;">
                @php
                    $logoPath = public_path('img/logoLargo.png');
                    if (!file_exists($logoPath)) {
                        $logoPath = public_path('logoLargo.png');
                    }
                    if (!file_exists($logoPath)) {
                        $logoPath = public_path('img/rmj.jpg');
                    }
                    if (!file_exists($logoPath)) {
                        $logoPath = public_path('img/logo rama pdf.png');
                    }
                @endphp
                @if(file_exists($logoPath))
                    <img src="{{ $logoPath }}" style="max-height: 44px; max-width: 175px; height: auto; width: auto; display: block;" alt="Rama Judicial">
                @else
                    <strong>RAMA JUDICIAL</strong>
                @endif
            </td>
            <td style="width: 58%; vertical-align: middle;" class="text-center">
                <div class="header-title">
                    CONSEJO SUPERIOR DE LA JUDICATURA<br>
                    CONSEJO SECCIONAL DE LA JUDICATURA DEL VALLE DEL CAUCA<br>
                    COMITÉ SECCIONAL DE ARCHIVO JUDICIAL - DISTRITO JUDICIAL DE CALI<br>
                    OFICINA JUDICIAL DE CALI - ARCHIVO CENTRAL
                </div>
            </td>
            <td style="width: 17%; text-align: right; vertical-align: middle; font-size: 7pt;">
                <strong>CÓDIGO:</strong><br>{{ $solicitud->codigo_solicitud }}<br>
                <strong>ESTADO:</strong><br>{{ $solicitud->estado }}
            </td>
        </tr>
    </table>

    <!-- TÍTULO PRINCIPAL FORMATO FSP004 (V03) -->
    <div class="formato-title">
        Formato FSP004 (V03) DEL PROTOCOLO DE SEGURIDAD: CONTROL DE <span style="font-size: 10.5pt;">ENTRADA</span> de expedientes
    </div>

    <!-- METADATOS Y UBICACIÓN -->
    <table class="meta-table">
        <tr>
            <td style="width: 52%;">
                <strong>EMPLEADO RESPONSABLE OFICINA JUDICIAL:</strong> 
                {{ $solicitud->control_ofj_nombre ?: 'OFICINA JUDICIAL - ARCHIVO CENTRAL' }}
            </td>
            <td style="width: 24%;">
                <strong>FECHA:</strong> 
                {{ $solicitud->fecha_ingreso ? $solicitud->fecha_ingreso->format('Y-m-d') : date('Y-m-d') }}
            </td>
            <td style="width: 24%;">
                <strong>PERSONAL REQUERIDO:</strong> 
                {{ $solicitud->personal_requerido ?: '1 FUNCIONARIO' }}
            </td>
        </tr>
        <tr>
            <td colspan="3" class="sede-box">
                SEDE: &nbsp;&nbsp;&nbsp;&nbsp;
                <strong>[{!! $solicitud->sede == 'PALACIO DE JUSTICIA' ? 'X' : '&nbsp;&nbsp;' !!}] 1. PALACIO DE JUSTICIA</strong>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <strong>[{!! $solicitud->sede == 'BRITILANA BODEGA' ? 'X' : '&nbsp;&nbsp;' !!}] 2. BRITILANA BODEGA</strong>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <strong>[{!! $solicitud->sede == 'BRITILANA EDIFICIO' ? 'X' : '&nbsp;&nbsp;' !!}] 3. BRITILANA EDIFICIO</strong>
            </td>
        </tr>
    </table>

    <!-- TABLA 1: CONTROL DE ENTRADA DE EXPEDIENTES -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 22px;">ITEM</th>
                <th style="width: 105px;">JUZGADO</th>
                <th style="width: 130px;">RADICACION (23 DÍGITOS)</th>
                <th style="width: 95px;">DEMANDADO (S)</th>
                <th style="width: 95px;">DEMANDANTE (S)</th>
                <th style="width: 45px;">BODEGA</th>
                <th style="width: 45px;">CAJA #</th>
                <th style="width: 55px;">FECHA ARCHIVO</th>
                <th style="width: 95px;">EMPLEADO DEL JUZGADO</th>
                <th style="width: 75px;">FIRMA RECIBIDO</th>
                <th style="width: 40px;">HORA ENT.</th>
                <th style="width: 40px;">HORA SAL.</th>
            </tr>
        </thead>
        <tbody>
            @foreach($solicitud->expedientes as $exp)
                <tr>
                    <td class="text-center text-bold">{{ $exp->item }}</td>
                    <td class="uppercase">{{ $solicitud->juzgado }}</td>
                    <td class="text-center text-bold" style="font-family: monospace; font-size: 6.5pt;">
                        {{ $exp->radicacion }}
                        @if($exp->entregado == 'NO')
                            <br><span style="color: #b91c1c; font-size: 5.5pt;">[NO RETIRADO{{ $exp->observaciones ? ': ' . $exp->observaciones : '' }}]</span>
                        @elseif($exp->observaciones)
                            <br><span style="color: #15803d; font-size: 5.5pt;">[{{ $exp->observaciones }}]</span>
                        @endif
                    </td>
                    <td class="uppercase">{{ $exp->demandado ?: '-' }}</td>
                    <td class="uppercase">{{ $exp->demandante ?: '-' }}</td>
                    <td class="text-center uppercase">{{ $exp->bodega ?: '-' }}</td>
                    <td class="text-center">{{ $exp->caja_numero ?: '-' }}</td>
                    <td class="text-center">{{ $exp->fecha_archivo ? $exp->fecha_archivo->format('Y-m-d') : '-' }}</td>
                    <td class="uppercase text-bold">{{ $solicitud->nombre_empleado }}<br><small style="font-weight: normal; font-size: 6pt;">C.C. {{ $solicitud->cedula_empleado }}</small></td>
                    <td class="text-center">
                        @if($solicitud->firma_entrada)
                            <img src="{{ $solicitud->firma_entrada }}" class="signature-img" alt="Firma">
                        @else
                            <br><small style="color: #888; font-size: 6pt;">(Sin firma)</small>
                        @endif
                    </td>
                    <td class="text-center text-bold">{{ $solicitud->hora_entrada ?: '-' }}</td>
                    <td class="text-center text-bold">{{ $solicitud->hora_salida ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- TABLA 2: REGISTRO ENTRADA DE PERSONAL CON IMPLEMENTOS DE SEGURIDAD -->
    <div style="font-size: 7.5pt; font-weight: bold; margin-top: 8px; margin-bottom: 3px; text-transform: uppercase;">
        REGISTRO ENTRADA DE PERSONAL AL ARCHIVO CENTRAL - CONTROL DE IMPLEMENTOS DE SEGURIDAD Y FIRMAS
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th rowspan="3" style="width: 22px;">ITEM</th>
                <th rowspan="3" style="width: 52px;">FECHA</th>
                <th rowspan="3" style="width: 105px;">DESPACHO</th>
                <th rowspan="3" style="width: 105px;">NOMBRE EMPLEADO</th>
                <th rowspan="3" style="width: 95px;">CONTROL OFJ</th>
                <th colspan="6" style="width: 108px;">IMPLEMENTOS DE SEGURIDAD</th>
                <th rowspan="3" style="width: 130px;">MOTIVO NO IMPLEMENTOS / OBSERVACIONES</th>
                <th rowspan="3" style="width: 40px;">HORA ENT.</th>
                <th rowspan="3" style="width: 65px;">FIRMA ENTRADA</th>
                <th rowspan="3" style="width: 40px;">HORA SAL.</th>
                <th rowspan="3" style="width: 65px;">FIRMA SALIDA</th>
            </tr>
            <tr>
                <th colspan="2" style="font-size: 5.5pt; padding: 2px 1px;">GUANTES</th>
                <th colspan="2" style="font-size: 5.5pt; padding: 2px 1px;">TAPABOCA</th>
                <th colspan="2" style="font-size: 5.5pt; padding: 2px 1px;">ESCALERA</th>
            </tr>
            <tr>
                <th style="font-size: 5.5pt; width: 18px; padding: 1px;">SI</th>
                <th style="font-size: 5.5pt; width: 18px; padding: 1px;">NO</th>
                <th style="font-size: 5.5pt; width: 18px; padding: 1px;">SI</th>
                <th style="font-size: 5.5pt; width: 18px; padding: 1px;">NO</th>
                <th style="font-size: 5.5pt; width: 18px; padding: 1px;">SI</th>
                <th style="font-size: 5.5pt; width: 18px; padding: 1px;">NO</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center text-bold">1</td>
                <td class="text-center">{{ $solicitud->fecha_ingreso ? $solicitud->fecha_ingreso->format('Y-m-d') : '-' }}</td>
                <td class="uppercase" style="font-size: 6.5pt; line-height: 1.1;">{{ $solicitud->juzgado }}</td>
                <td class="uppercase text-bold" style="font-size: 6.5pt; line-height: 1.1;">{{ $solicitud->nombre_empleado }}<br><small style="font-weight: normal; font-size: 6pt;">C.C. {{ $solicitud->cedula_empleado }}</small></td>
                <td class="uppercase" style="font-size: 6.5pt; line-height: 1.1;">{{ $solicitud->control_ofj_nombre ?: 'OFICINA JUDICIAL' }}</td>
                
                <!-- Guantes -->
                <td class="text-center text-bold" style="font-size: 8pt; vertical-align: middle;">{!! $solicitud->guantes == 'SI' ? 'X' : '' !!}</td>
                <td class="text-center text-bold" style="font-size: 8pt; vertical-align: middle;">{!! $solicitud->guantes == 'NO' ? 'X' : '' !!}</td>

                <!-- Tapabocas -->
                <td class="text-center text-bold" style="font-size: 8pt; vertical-align: middle;">{!! $solicitud->tapabocas == 'SI' ? 'X' : '' !!}</td>
                <td class="text-center text-bold" style="font-size: 8pt; vertical-align: middle;">{!! $solicitud->tapabocas == 'NO' ? 'X' : '' !!}</td>

                <!-- Escalera -->
                <td class="text-center text-bold" style="font-size: 8pt; vertical-align: middle;">{!! $solicitud->escalera == 'SI' ? 'X' : '' !!}</td>
                <td class="text-center text-bold" style="font-size: 8pt; vertical-align: middle;">{!! $solicitud->escalera == 'NO' ? 'X' : '' !!}</td>

                <!-- Motivo / Observaciones -->
                <td style="font-size: 6pt; line-height: 1.15; word-wrap: break-word;">
                    @if($solicitud->motivo_no_implementos)
                        <strong>Motivo:</strong> {{ $solicitud->motivo_no_implementos }}<br>
                    @endif
                    @if($solicitud->observaciones)
                        <strong>Obs:</strong> {{ $solicitud->observaciones }}
                    @endif
                    @if(!$solicitud->motivo_no_implementos && !$solicitud->observaciones)
                        -
                    @endif
                </td>

                <!-- Entrada -->
                <td class="text-center text-bold" style="font-size: 7pt;">{{ $solicitud->hora_entrada ?: '-' }}</td>
                <td class="text-center" style="vertical-align: middle;">
                    @if($solicitud->firma_entrada)
                        <img src="{{ $solicitud->firma_entrada }}" class="signature-img" alt="Firma Entrada">
                    @else
                        <small style="color: #888; font-size: 6pt;">(Sin firma)</small>
                    @endif
                </td>

                <!-- Salida -->
                <td class="text-center text-bold" style="font-size: 7pt;">{{ $solicitud->hora_salida ?: '-' }}</td>
                <td class="text-center" style="vertical-align: middle;">
                    @if($solicitud->firma_salida)
                        <img src="{{ $solicitud->firma_salida }}" class="signature-img" alt="Firma Salida">
                    @else
                        <small style="color: #888; font-size: 6pt;">(Sin firma)</small>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer-note text-right">
        Documento generado automáticamente por el Sistema SIRIS CALI - Rama Judicial | Fecha de impresión: {{ date('Y-m-d H:i:s') }}
    </div>

</body>
</html>
