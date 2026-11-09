<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Resultado de Consulta | Solicitud de Audiencias Preliminares</title>
    <link rel="shortcut icon" href="{{ asset('img/icono.png') }}">

    <!-- Google Fonts & Font Awesome Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
            --primary-blue: #003f75;
            --primary-blue-hover: #002d54;
            --primary-blue-subtle: #f0f6fc;
            --primary-blue-border: #bfdbfe;
            --body-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --text-label: #334155;
            --border-normal: #cbd5e1;
            --color-danger: #dc2626;
            --color-danger-subtle: #fef2f2;
            --color-success: #16a34a;
            --color-success-subtle: #f0fdf4;
            --color-warning: #d97706;
            --color-warning-subtle: #fffbeb;
            --shadow-card: 0 10px 30px -5px rgba(0, 63, 117, 0.10), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-header: 0 4px 14px rgba(0, 63, 117, 0.20);
            --shadow-btn: 0 4px 14px rgba(0, 63, 117, 0.35);
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--body-bg);
            color: var(--text-dark);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Institutional Header */
        .institutional-header {
            background-color: #ffffff;
            border-bottom: 2px solid var(--border-normal);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            padding: 16px 0;
            margin-bottom: 24px;
        }

        .header-logo {
            max-height: 75px;
            width: auto;
            object-fit: contain;
        }

        .header-titles h1 {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header-titles h2 {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-label);
            margin: 4px 0 0 0;
        }

        .header-titles p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 2px 0 0 0;
            font-weight: 500;
        }

        /* Main Container */
        .main-container {
            flex: 1 0 auto;
            max-width: 820px;
            margin: 0 auto;
            padding: 0 16px 36px 16px;
        }

        .result-card {
            background: var(--card-bg);
            border-radius: 16px;
            border: 1px solid var(--border-normal);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            animation: cardEntrance 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-banner {
            background-color: var(--primary-blue);
            color: #ffffff;
            padding: 24px 28px;
            text-align: center;
            box-shadow: var(--shadow-header);
        }

        .card-banner h2 {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin: 0 0 6px 0;
            line-height: 1.3;
            text-transform: uppercase;
        }

        .card-banner h3 {
            font-size: 15px;
            font-weight: 600;
            margin: 0;
            color: #e2e8f0;
        }

        .result-body {
            padding: 32px 36px;
        }

        @media (max-width: 768px) {
            .result-body {
                padding: 20px 16px;
            }
        }

        /* Key Metrics Box */
        .code-highlight-box {
            background-color: var(--primary-blue-subtle);
            border: 1.5px solid var(--primary-blue-border);
            border-radius: 12px;
            padding: 18px 22px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .code-title {
            font-size: 12px;
            font-weight: 800;
            color: var(--primary-blue);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 4px;
        }

        .code-value {
            font-size: 19px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: 1px;
            font-family: monospace;
        }

        /* Detail Rows */
        .detail-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid #e2e8f0;
            gap: 16px;
            flex-wrap: wrap;
        }

        .detail-label {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-label);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            text-align: right;
            word-break: break-word;
        }

        /* Status Badges */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 800;
            padding: 5px 14px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pill.success {
            background-color: var(--color-success-subtle);
            color: var(--color-success);
            border: 1px solid #bbf7d0;
        }

        .status-pill.warning {
            background-color: var(--color-warning-subtle);
            color: var(--color-warning);
            border: 1px solid #fde68a;
        }

        .status-pill.danger {
            background-color: var(--color-danger-subtle);
            color: var(--color-danger);
            border: 1px solid #fecaca;
        }

        /* Buttons */
        .btn-back {
            background-color: var(--primary-blue);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 13px 26px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: var(--shadow-btn);
            transition: all 0.25s ease;
        }

        .btn-back:hover {
            background-color: var(--primary-blue-hover);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 63, 117, 0.4);
        }

        .btn-new-req {
            background-color: #ffffff;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            border-radius: 10px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .btn-new-req:hover {
            background-color: var(--primary-blue);
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* Empty State */
        .empty-state-box {
            text-align: center;
            padding: 48px 24px;
        }

        .empty-state-icon {
            font-size: 52px;
            color: var(--color-danger);
            margin-bottom: 16px;
        }

        .empty-state-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .empty-state-desc {
            font-size: 14px;
            color: var(--text-muted);
            max-width: 460px;
            margin: 0 auto 24px auto;
            line-height: 1.5;
        }

        /* Page Footer */
        .page-footer {
            background-color: var(--primary-blue);
            color: #ffffff;
            padding: 22px 0;
            text-align: center;
            margin-top: auto;
        }

        .page-footer p {
            margin: 0;
            font-size: 13px;
            font-weight: 500;
            color: #f1f5f9;
        }
    </style>
</head>
<body>

    <!-- Cabecera Institucional Superior -->
    <header class="institutional-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-md-4 text-center text-md-start mb-3 mb-md-0">
                    <img src="/img/logoLargo.png" alt="Rama Judicial de Colombia" class="header-logo img-fluid">
                </div>
                <div class="col-12 col-md-8 text-center text-md-end header-titles">
                    <h1>Rama Judicial del Poder Público</h1>
                    <h2>Consejo Superior de la Judicatura • Dirección Ejecutiva Seccional</h2>
                    <p><i class="fa-solid fa-location-dot me-1 text-primary"></i> Cali - Valle del Cauca • Centro de Servicios Judiciales SPOA</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenedor Principal de Resultado -->
    <main class="main-container">
        <div class="result-card">
            
            <!-- Banner Azul Sólido -->
            <div class="card-banner">
                <h2>Centro de Servicios Judiciales para los Juzgados Penales Municipales y del Circuito de Cali</h2>
                <h3>Estado Actual de la Solicitud de Audiencia Preliminar</h3>
            </div>

            <div class="result-body">
                @if(!empty($consulta))
                    <!-- Tarjeta con Códigos Principales -->
                    <div class="code-highlight-box">
                        <div>
                            <div class="code-title"><i class="fa-solid fa-key me-1"></i> Código de Seguimiento</div>
                            <div class="code-value">{{ $consulta->seguimiento }}</div>
                        </div>
                        <div class="text-md-end">
                            <div class="code-title"><i class="fa-solid fa-barcode me-1"></i> Número de Radicado SPOA</div>
                            <div class="code-value">{{ $consulta->numero_radicado_proceso }}</div>
                        </div>
                    </div>

                    <!-- Lista de Detalles de la Solicitud -->
                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fa-regular fa-calendar-check text-primary"></i> Fecha de Radicación:
                        </div>
                        <div class="detail-value">
                            {{ \Carbon\Carbon::parse($consulta->fecha_solicitud)->format('d/m/Y h:i:s A') }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fa-solid fa-envelope text-primary"></i> Correo Notificación:
                        </div>
                        <div class="detail-value">
                            {{ strtolower($consulta->email_notificacion) }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fa-solid fa-gavel text-primary"></i> Tipo de Solicitud:
                        </div>
                        <div class="detail-value fw-bold text-primary">
                            {{ $consulta->tipo_solicitud ?? 'No especificado' }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fa-solid fa-list-check text-primary"></i> Estado General:
                        </div>
                        <div class="detail-value">
                            @if(empty($consulta->acta_reparto))
                                <span class="status-pill warning">
                                    <i class="fa-solid fa-clock"></i> Recibido, en espera de reparto
                                </span>
                            @else
                                <span class="status-pill success">
                                    <i class="fa-solid fa-circle-check"></i> Con Reparto Asignado
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fa-solid fa-building-columns text-primary"></i> Despacho de Reparto:
                        </div>
                        <div class="detail-value">
                            @if(!empty($consulta->despacho_reparto))
                                <strong class="text-success">{{ $consulta->despacho_reparto }}</strong>
                            @else
                                <span class="text-muted">Sin Asignación de Reparto Aún</span>
                            @endif
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">
                            <i class="fa-solid fa-clock-rotate-left text-primary"></i> Fecha de Reparto:
                        </div>
                        <div class="detail-value">
                            @if(!empty($consulta->fecha_solucion))
                                {{ \Carbon\Carbon::parse($consulta->fecha_solucion)->format('d/m/Y h:i:s A') }}
                            @else
                                <span class="text-muted">Pendiente de Solución / Reparto</span>
                            @endif
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="d-flex align-items-center justify-content-center gap-3 mt-4 pt-2 flex-wrap">
                        <a href="{{ route('publico.ficha.preliminar.consulta') }}" class="btn-back">
                            <i class="fa-solid fa-arrow-left"></i> Realizar Otra Consulta
                        </a>
                        <a href="https://www.disajcali.gov.co/solicitud/ficha/preliminar" class="btn-new-req">
                            <i class="fa-solid fa-plus-circle"></i> Nueva Solicitud
                        </a>
                    </div>

                @else
                    <!-- Estado Vacío / Sin Resultados -->
                    <div class="empty-state-box">
                        <i class="fa-solid fa-circle-question empty-state-icon"></i>
                        <h4 class="empty-state-title">No se encontraron resultados</h4>
                        <p class="empty-state-desc">
                            No existe ninguna solicitud registrada con el número de radicado y código de seguimiento suministrados. Por favor verifique los datos e intente nuevamente.
                        </p>
                        <a href="{{ route('publico.ficha.preliminar.consulta') }}" class="btn-back">
                            <i class="fa-solid fa-arrow-left"></i> Volver al Formulario de Consulta
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </main>

    <!-- Pie de Página Institucional -->
    <footer class="page-footer">
        <div class="container">
            <p>
                Consejo Superior de la Judicatura • Dirección Ejecutiva Seccional de Administración Judicial de Cali<br>
                Centro de Servicios Judiciales del Sistema Penal Acusatorio • Todos los derechos reservados.
            </p>
        </div>
    </footer>

</body>
</html>
