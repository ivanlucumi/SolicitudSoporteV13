<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Certificado de Escalafón - {{ $empleado->cedulaE }}</title>
    <style>
        @page {
            margin: 25mm 20mm 25mm 20mm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11pt;
            line-height: 1.45;
            color: #1a202c;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f2a44;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h4 {
            margin: 0;
            font-size: 11pt;
            font-weight: normal;
            color: #4a5568;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header h3 {
            margin: 2px 0;
            font-size: 13pt;
            font-weight: bold;
            color: #0f2a44;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 4px 0 0 0;
            font-size: 14pt;
            font-weight: 800;
            color: #0f2a44;
            text-transform: uppercase;
        }
        .doc-title {
            text-align: center;
            margin: 20px 0 15px 0;
            padding: 8px 12px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
        }
        .doc-title h1 {
            margin: 0;
            font-size: 13pt;
            font-weight: bold;
            color: #0f2a44;
            letter-spacing: 0.5px;
        }
        .certifica-text {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            margin: 20px 0 15px 0;
            color: #0f2a44;
            letter-spacing: 1.5px;
        }
        .intro-p {
            text-align: justify;
            margin-bottom: 15px;
            font-size: 11pt;
        }
        .funcionario-card {
            background-color: #f8fafc;
            border-left: 4px solid #0f2a44;
            padding: 10px 14px;
            margin-bottom: 18px;
        }
        .funcionario-card table {
            width: 100%;
            border-collapse: collapse;
        }
        .funcionario-card td {
            padding: 4px 6px;
            font-size: 10.5pt;
        }
        .table-section {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .table-section th, .table-section td {
            border: 1px solid #cbd5e1;
            padding: 7px 9px;
            font-size: 10pt;
            vertical-align: top;
        }
        .table-section th {
            background-color: #0f2a44;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9.5pt;
        }
        .table-section td.label-col {
            background-color: #f1f5f9;
            font-weight: bold;
            color: #334155;
            width: 32%;
        }
        .badge-status {
            display: inline-block;
            padding: 3px 8px;
            font-size: 9pt;
            font-weight: bold;
            border-radius: 3px;
            background: #dbeafe;
            color: #1e40af;
        }
        .notes-box {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 4px;
            padding: 8px 12px;
            font-size: 9.5pt;
            color: #92400e;
            margin-bottom: 20px;
        }
        .footer-legal {
            margin-top: 25px;
            font-size: 8.5pt;
            color: #64748b;
            text-align: justify;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            line-height: 1.35;
        }
        .verification-box {
            margin-top: 15px;
            padding: 10px;
            background: #f8fafc;
            border: 1px dashed #94a3b8;
            border-radius: 4px;
            font-size: 9pt;
            color: #334155;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>

    <!-- ENCABEZADO OFICIAL -->
    <div class="header">
        <h4>República de Colombia</h4>
        <h3>Rama Judicial del Poder Público</h3>
        <h2>Consejo Seccional de la Judicatura del Valle del Cauca</h2>
        <h4>Sistema Integrado de Información SIRIS • Carrera Judicial y Escalafón</h4>
    </div>

    <!-- TÍTULO -->
    <div class="doc-title">
        <h1>CERTIFICACIÓN OFICIAL DE ESCALAFÓN DE CARRERA JUDICIAL</h1>
    </div>

    <!-- CUERPO -->
    <div class="certifica-text">
        EL SUSCRITO RESPONSABLE DE LA UNIDAD DE ADMINISTRACIÓN DE CARRERA JUDICIAL
    </div>

    <p class="intro-p">
        <strong>CERTIFICA:</strong> Que verificadas las bases de datos oficiales del Consejo Seccional de la Judicatura del Valle del Cauca y el Sistema de Información SIRIS, el(la) servidor(a) judicial cuyos datos se relacionan a continuación figura con el siguiente registro de escalafón:
    </p>

    <!-- DATOS DEL FUNCIONARIO -->
    <div class="funcionario-card">
        <table>
            <tr>
                <td style="width: 20%;"><strong>Funcionario:</strong></td>
                <td style="width: 45%;"><strong>{{ strtoupper($empleado->nameE) }} {{ strtoupper($empleado->lastnameE) }}</strong></td>
                <td style="width: 15%;"><strong>Identificación:</strong></td>
                <td style="width: 20%;">C.C. {{ number_format($empleado->cedulaE, 0, '', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Género:</strong></td>
                <td>{{ strtoupper($empleado->genero ?? 'No registrado') }}</td>
                <td><strong>Estado:</strong></td>
                <td>
                    <span class="badge-status">
                        {{ strtoupper($registro->estado_actual ?? $empleado->clase_nombramiento ?? 'ACTIVO') }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <!-- DETALLE DEL ESCALAFÓN -->
    <table class="table-section">
        <thead>
            <tr>
                <th colspan="2">1. INFORMACIÓN DEL CARGO Y DESPACHO JUDICIAL</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="label-col">Despacho Judicial:</td>
                <td>
                    <strong>{{ $registro->cargo->despachoJudicial->nombreDespacho ?? $empleado->dependencia_titular ?? 'NO ESPECIFICADO' }}</strong>
                    @if(optional(optional($registro->cargo)->despachoJudicial)->codigoDespacho)
                        <br><small style="color: #64748b;">Código Despacho: {{ $registro->cargo->despachoJudicial->codigoDespacho }}</small>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label-col">Circuito / Distrito:</td>
                <td>
                    {{ optional(optional($registro->cargo)->despachoJudicial)->circuito ?? 'Valle del Cauca' }} 
                    / {{ optional(optional($registro->cargo)->despachoJudicial)->districto ?? 'Cali' }}
                </td>
            </tr>
            <tr>
                <td class="label-col">Cargo:</td>
                <td>
                    <strong>{{ $registro->cargo->nombre_cargo ?? $empleado->cargo_titular ?? 'NO REGISTRADO' }}</strong>
                    @if(optional($registro->cargo)->grado)
                        &nbsp;&nbsp;—&nbsp;&nbsp;<strong>Grado:</strong> {{ $registro->cargo->grado }}
                    @endif
                </td>
            </tr>
            @if(optional($registro->cargo)->codigo_cargo || optional($registro->cargo)->codigo_cargo_nomina)
            <tr>
                <td class="label-col">Códigos de Cargo / Nómina:</td>
                <td>
                    Código Cargo: {{ optional($registro->cargo)->codigo_cargo ?? 'N/A' }} 
                    | Código Nómina: {{ optional($registro->cargo)->codigo_cargo_nomina ?? 'N/A' }}
                </td>
            </tr>
            @endif
        </tbody>
    </table>

    <table class="table-section">
        <thead>
            <tr>
                <th colspan="2">2. ACTO ADMINISTRATIVO DE ESCALAFÓN</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="label-col">Novedad del Escalafón:</td>
                <td><strong>{{ optional($registro->escalafon)->novedad ?? 'INSCRIPCIÓN' }}</strong></td>
            </tr>
            <tr>
                <td class="label-col">Acto Administrativo:</td>
                <td>
                    {{ optional($registro->escalafon)->tipo_acto ?? 'RESOLUCIÓN' }} 
                    No. <strong>{{ optional($registro->escalafon)->numero_acto ?? 'S/N' }}</strong>
                </td>
            </tr>
            <tr>
                <td class="label-col">Fecha del Acto:</td>
                <td>
                    {{ optional(optional($registro->escalafon)->fecha_acto)->format('d/m/Y') ?? 'No registrada' }}
                </td>
            </tr>
            <tr>
                <td class="label-col">Entidad Expedidora:</td>
                <td>{{ optional($registro->escalafon)->entidad ?? 'CONSEJO SECCIONAL DE LA JUDICATURA' }}</td>
            </tr>
            @if(optional($registro->escalafon)->convocatoria)
            <tr>
                <td class="label-col">Concurso / Convocatoria:</td>
                <td>{{ $registro->escalafon->convocatoria }}</td>
            </tr>
            @endif
        </tbody>
    </table>

    <table class="table-section">
        <thead>
            <tr>
                <th colspan="2">3. VINCULACIÓN Y POSESIÓN</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="label-col">Tipo de Nombramiento:</td>
                <td><strong>{{ optional($registro->posesion)->tipo_nombramiento ?? $empleado->clase_nombramiento ?? 'PROPIEDAD' }}</strong></td>
            </tr>
            @if(optional($registro->posesion)->no_acto_adtivo)
            <tr>
                <td class="label-col">Acto de Nombramiento:</td>
                <td>
                    {{ optional($registro->posesion)->tipo_acto_adtivo ?? 'ACTO ADMINISTRATIVO' }} 
                    No. {{ optional($registro->posesion)->no_acto_adtivo }}
                    @if(optional($registro->posesion)->fecha_acto_administrativo)
                        del {{ optional($registro->posesion)->fecha_acto_administrativo->format('d/m/Y') }}
                    @endif
                </td>
            </tr>
            @endif
            <tr>
                <td class="label-col">Fecha de Posesión:</td>
                <td>
                    {{ optional(optional($registro->posesion)->fecha_posesion)->format('d/m/Y') ?? optional($empleado->fecha_posesion)->format('d/m/Y') ?? 'No registrada' }}
                </td>
            </tr>
            @if(optional($registro->licencia)->no_resolucion)
            <tr>
                <td class="label-col">Novedad / Licencia:</td>
                <td>
                    Resolución No. {{ $registro->licencia->no_resolucion }}
                    @if($registro->licencia->fecha)
                        del {{ optional($registro->licencia->fecha)->format('d/m/Y') }}
                    @endif
                    @if($registro->licencia->tiempo)
                        (Tiempo: {{ $registro->licencia->tiempo }})
                    @endif
                </td>
            </tr>
            @endif
        </tbody>
    </table>

    @if($registro->observaciones || $registro->act_csjvac || $registro->reporte_lista)
    <div class="notes-box">
        <strong>Observaciones Institucionales:</strong><br>
        @if($registro->act_csjvac)
            • Circular / ACT: {{ $registro->act_csjvac }}<br>
        @endif
        @if($registro->reporte_lista)
            • Reporte Lista: {{ $registro->reporte_lista }}<br>
        @endif
        @if($registro->observaciones)
            • {{ $registro->observaciones }}<br>
        @endif
    </div>
    @endif

    <!-- SEGURIDAD Y VERIFICACIÓN -->
    <div class="verification-box">
        <table>
            <tr>
                <td style="width: 70%;">
                    <strong>Código Único de Validación Digital (CVD):</strong><br>
                    <code style="font-size: 10pt; color: #0f2a44;">{{ $codigoVerificacion ?? sha1($empleado->cedulaE . '-' . now()->format('Ymd')) }}</code><br>
                    <small>Consulte la validez en: {{ url('/usuarios/consulta-escalafon/siris') }}</small>
                </td>
                <td style="width: 30%; text-align: right;">
                    <strong>Fecha de Expedición:</strong><br>
                    {{ now()->format('d/m/Y H:i:s') }}
                </td>
            </tr>
        </table>
    </div>

    <!-- PIE LEGAL -->
    <div class="footer-legal">
        <p style="margin: 0;">
            El presente certificado digital es expedido por el Sistema de Información SIRIS del Consejo Seccional de la Judicatura del Valle del Cauca, de conformidad con lo establecido en la Ley 527 de 1999 (validez de mensajes de datos y comercio electrónico), el Decreto 2150 de 1995 y demás normas vigentes. No requiere firma autógrafa para su plena validez jurídica.
        </p>
    </div>

</body>
</html>

