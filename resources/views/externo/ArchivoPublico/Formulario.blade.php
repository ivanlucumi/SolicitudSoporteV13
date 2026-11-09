<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Solicitud de Audiencias Preliminares | Rama Judicial</title>
    <link rel="shortcut icon" href="{{ asset('img/icono.png') }}">

    <!-- Google Fonts & Font Awesome Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-blue: #003f75;
            --primary-blue-hover: #002d54;
            --primary-blue-active: #002240;
            --primary-blue-subtle: #f0f6fc;
            --primary-blue-border: #bfdbfe;
            --secondary-blue: #0284c7;
            --body-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --text-label: #334155;
            --border-normal: #cbd5e1;
            --border-focus: #003f75;
            --color-danger: #dc2626;
            --color-danger-subtle: #fef2f2;
            --color-success: #16a34a;
            --color-success-subtle: #f0fdf4;
            --color-warning: #d97706;
            --color-warning-subtle: #fffbeb;
            --shadow-card: 0 10px 30px -5px rgba(0, 63, 117, 0.10), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-header: 0 4px 14px rgba(0, 63, 117, 0.20);
            --shadow-input: 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow-input-focus: 0 0 0 4px rgba(0, 63, 117, 0.15);
            --shadow-btn: 0 4px 14px rgba(0, 63, 117, 0.35);
            --shadow-btn-hover: 0 6px 20px rgba(0, 63, 117, 0.45);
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
            transition: transform 0.25s ease;
        }

        .header-logo:hover {
            transform: scale(1.02);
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

        /* Main Form Card */
        .main-container {
            flex: 1 0 auto;
            max-width: 1020px;
            margin: 0 auto;
            padding: 0 16px 36px 16px;
        }

        .form-card {
            background: var(--card-bg);
            border-radius: 16px;
            border: 1px solid var(--border-normal);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            animation: cardEntrance 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transition: box-shadow 0.3s ease;
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
            letter-spacing: 0.3px;
        }

        /* Top Action / Alerts Bar */
        .top-action-bar {
            background-color: var(--primary-blue-subtle);
            border-bottom: 1px solid var(--primary-blue-border);
            padding: 18px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .notice-badge-box {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            max-width: 680px;
        }

        .badge-important {
            background-color: var(--color-danger);
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            margin-top: 2px;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.35);
        }

        .notice-text {
            font-size: 13px;
            color: var(--text-dark);
            margin: 0;
            line-height: 1.45;
        }

        .btn-consultar-estado {
            background-color: #ffffff;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 6px rgba(0, 63, 117, 0.12);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            white-space: nowrap;
        }

        .btn-consultar-estado:hover {
            background-color: var(--primary-blue);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 63, 117, 0.25);
        }

        /* Form Sections */
        .form-body {
            padding: 32px 36px;
        }

        @media (max-width: 768px) {
            .form-body {
                padding: 20px 16px;
            }
            .top-action-bar {
                padding: 16px;
            }
            .card-banner {
                padding: 18px 16px;
            }
            .card-banner h2 {
                font-size: 16px;
            }
            .card-banner h3 {
                font-size: 13px;
            }
        }

        .section-divider {
            display: flex;
            align-items: center;
            margin: 28px 0 20px 0;
            gap: 12px;
        }

        .section-divider-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--primary-blue);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 0;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-divider-line {
            flex: 1;
            height: 1.5px;
            background-color: #e2e8f0;
        }

        /* Form Group & Controls */
        .field-group {
            margin-bottom: 22px;
            position: relative;
        }

        .field-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-label);
            margin-bottom: 7px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            letter-spacing: 0.2px;
        }

        .req-star {
            color: var(--color-danger);
            font-size: 15px;
            font-weight: 900;
            margin-left: 3px;
        }

        .custom-input, .custom-select {
            width: 100%;
            padding: 12px 16px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text-dark);
            background-color: #ffffff;
            border: 1.5px solid var(--border-normal);
            border-radius: 10px;
            box-shadow: var(--shadow-input);
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            outline: none;
        }

        .custom-input::placeholder {
            color: #94a3b8;
            font-size: 13px;
        }

        .custom-input:hover, .custom-select:hover {
            border-color: #94a3b8;
            transform: translateY(-1px);
        }

        .custom-input:focus, .custom-select:focus {
            border-color: var(--primary-blue);
            background-color: #ffffff;
            box-shadow: var(--shadow-input-focus);
            transform: translateY(-1px);
        }

        /* Input Validation Feedback States */
        .custom-input.is-valid, .custom-select.is-valid {
            border-color: var(--color-success) !important;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15) !important;
        }

        .custom-input.is-invalid, .custom-select.is-invalid {
            border-color: var(--color-danger) !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15) !important;
            animation: shakeError 0.35s ease;
        }

        @keyframes shakeError {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-4px); }
            40%, 80% { transform: translateX(4px); }
        }

        .input-feedback-msg {
            font-size: 12px;
            margin-top: 5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .input-feedback-msg.error {
            color: var(--color-danger);
        }

        .input-feedback-msg.success {
            color: var(--color-success);
        }

        /* Radicado Counter Badge */
        .radicado-badge {
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .radicado-badge.pending {
            background-color: var(--color-danger-subtle);
            color: var(--color-danger);
            border: 1px solid #fecaca;
        }

        .radicado-badge.complete {
            background-color: var(--color-success-subtle);
            color: var(--color-success);
            border: 1px solid #bbf7d0;
        }

        /* Custom File Dropzone (PDF) */
        .file-upload-card {
            border: 2px dashed var(--border-normal);
            background-color: #fafbfd;
            border-radius: 12px;
            padding: 22px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }

        .file-upload-card:hover, .file-upload-card.drag-over {
            border-color: var(--primary-blue);
            background-color: var(--primary-blue-subtle);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 63, 117, 0.08);
        }

        .file-upload-card.has-file {
            border-color: var(--color-success);
            background-color: var(--color-success-subtle);
            border-style: solid;
        }

        .file-upload-card.is-invalid-file {
            border-color: var(--color-danger);
            background-color: var(--color-danger-subtle);
            border-style: solid;
        }

        .file-icon {
            font-size: 38px;
            color: var(--primary-blue);
            margin-bottom: 8px;
            transition: transform 0.25s ease;
        }

        .file-upload-card:hover .file-icon {
            transform: scale(1.1);
        }

        .file-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .file-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            margin: 0;
        }

        .file-name-preview {
            display: none;
            font-size: 13px;
            font-weight: 700;
            color: var(--color-success);
            margin-top: 8px;
            word-break: break-all;
        }

        /* Urgent Act Warning Alert */
        .warning-urgent-card {
            display: none;
            background-color: var(--color-danger-subtle);
            border: 1.5px solid #f87171;
            border-radius: 10px;
            padding: 12px 16px;
            margin-top: 10px;
            color: #991b1b;
            font-size: 13px;
            font-weight: 600;
            align-items: center;
            gap: 10px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Active Turn Court Notice Box */
        .turn-court-box {
            background-color: var(--primary-blue-subtle);
            border: 1.5px solid var(--primary-blue-border);
            border-radius: 12px;
            padding: 16px 20px;
            margin: 24px 0;
            box-shadow: 0 4px 10px rgba(0, 63, 117, 0.05);
        }

        .turn-court-title {
            font-size: 13px;
            font-weight: 800;
            color: var(--primary-blue);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .turn-court-content {
            font-size: 13px;
            color: var(--text-dark);
            line-height: 1.45;
            margin: 0;
        }

        /* Captcha Security Container */
        .captcha-security-box {
            background-color: #f8fafc;
            border: 1.5px solid var(--border-normal);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            margin: 24px 0;
        }

        .captcha-flex-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        .captcha-img-container {
            border: 2px solid var(--border-normal);
            border-radius: 8px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            display: inline-flex;
        }

        .btn-reload-captcha {
            background-color: #ffffff;
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 63, 117, 0.15);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-reload-captcha:hover {
            background-color: var(--primary-blue);
            color: #ffffff;
            transform: rotate(180deg) scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 63, 117, 0.3);
        }

        .captcha-input {
            max-width: 300px;
            margin: 0 auto;
            text-align: center;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        /* Support Help Note */
        .support-info-text {
            font-size: 13px;
            color: var(--text-muted);
            text-align: center;
            margin: 16px 0 24px 0;
            line-height: 1.5;
        }

        /* Submit Button */
        .btn-submit-form {
            background-color: var(--primary-blue);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 16px 36px;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            box-shadow: var(--shadow-btn);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            max-width: 380px;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-submit-form:hover:not(:disabled) {
            background-color: var(--primary-blue-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow-btn-hover);
            color: #ffffff;
        }

        .btn-submit-form:active:not(:disabled) {
            transform: translateY(0);
            background-color: var(--primary-blue-active);
            box-shadow: 0 2px 8px rgba(0, 63, 117, 0.3);
        }

        .btn-submit-form:disabled {
            background-color: #94a3b8;
            box-shadow: none;
            cursor: not-allowed;
            transform: none;
            opacity: 0.85;
        }

        /* Footer */
        .page-footer {
            background-color: var(--primary-blue);
            color: #ffffff;
            padding: 22px 0;
            text-align: center;
            margin-top: auto;
            box-shadow: 0 -4px 14px rgba(0, 63, 117, 0.15);
        }

        .page-footer p {
            margin: 0;
            font-size: 13px;
            font-weight: 500;
            color: #f1f5f9;
            letter-spacing: 0.3px;
        }

        /* Modal de Espera */
        .modal-processing-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.2);
            padding: 28px;
            text-align: center;
        }

        .processing-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #e2e8f0;
            border-top: 4px solid var(--primary-blue);
            border-radius: 50%;
            animation: spin 0.9s linear infinite;
            margin: 0 auto 16px auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Modal Institucional de Resultado y Validación de Correo (Hosting Compartido) */
        .modal-result-dialog {
            max-width: 680px;
        }

        .modal-result-content {
            border: 1px solid var(--border-normal);
            border-radius: 12px;
            box-shadow: 0 16px 36px rgba(0, 63, 117, 0.20);
            background-color: #ffffff;
            overflow: hidden;
        }

        .modal-result-header {
            background-color: var(--primary-blue);
            color: #ffffff;
            padding: 18px 24px;
            border-bottom: 2px solid var(--primary-blue-hover);
        }

        .modal-result-title {
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .modal-result-body {
            padding: 24px;
            background-color: #ffffff;
        }

        .radicado-hero-card {
            background-color: var(--primary-blue-subtle);
            border: 1px solid var(--primary-blue-border);
            border-radius: 10px;
            padding: 18px;
            text-align: center;
            margin-bottom: 20px;
        }

        .radicado-hero-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--primary-blue);
            margin-bottom: 6px;
        }

        .radicado-hero-value {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            font-family: 'Roboto', monospace;
            letter-spacing: 1px;
            word-break: break-all;
        }

        .tracking-code-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 12px;
            padding: 8px 14px;
            background-color: #ffffff;
            border: 1px dashed #94a3b8;
            border-radius: 6px;
            flex-wrap: wrap;
        }

        .tracking-code-label {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
        }

        .tracking-code-value {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary-blue);
            font-family: monospace;
            letter-spacing: 1px;
        }

        .btn-copy-tracking {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-copy-tracking:hover {
            background-color: #e2e8f0;
            color: #0f172a;
            border-color: #94a3b8;
        }

        .result-details-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            font-size: 13px;
        }

        .result-details-table th {
            width: 32%;
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            padding: 10px 14px;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .result-details-table td {
            background-color: #ffffff;
            color: #1e293b;
            font-weight: 500;
            padding: 10px 14px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .result-details-table tr:last-child th,
        .result-details-table tr:last-child td {
            border-bottom: none;
        }

        .email-status-box {
            border-radius: 8px;
            padding: 16px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            transition: all 0.3s ease;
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

    <!-- Contenedor Principal del Formulario -->
    <main class="main-container">
        <div class="form-card">
            
            <!-- Banner Azul Sólido -->
            <div class="card-banner">
                <h2>Centro de Servicios Judiciales para los Juzgados Penales Municipales y del Circuito de Cali</h2>
                <h3>Formulario Único para Solicitud de Audiencias del Sistema Penal Acusatorio</h3>
            </div>

            <!-- Barra Superior de Avisos y Acceso a Consulta -->
            <div class="top-action-bar">
                <div class="notice-badge-box">
                    <span class="badge-important"><i class="fa-solid fa-triangle-exclamation me-1"></i> Aviso Importante</span>
                    <p class="notice-text">
                        Las solicitudes deben presentarse de manera individual. <strong>Por cada número de radicación SPOA (23 dígitos)</strong>, deberá diligenciarse una solicitud independiente.
                    </p>
                </div>
                <div>
                    <a href="https://www.spa.disajcali.gov.co/consulta/ficha/preliminar" class="btn-consultar-estado" target="_blank" rel="noopener">
                        <i class="fa-solid fa-magnifying-glass"></i> Consultar Estado de Solicitud
                    </a>
                </div>
            </div>

            <!-- Mensajes de Sesión (Alertas Laravel) -->
            <div class="px-4 pt-3">
                @include('../alerts.request')
            </div>

            <!-- Cuerpo del Formulario -->
            <div class="form-body">
                <form id="MiFormulario" enctype="multipart/form-data" action="{{ route('publico.ficha.preliminar.save') }}" method="POST" novalidate>
                    @csrf

                    <!-- SECCIÓN 1: DATOS DEL PROCESO PENAL -->
                    <div class="section-divider">
                        <h4 class="section-divider-title"><i class="fa-solid fa-scale-balanced"></i> 1. Información del Proceso Penal</h4>
                        <div class="section-divider-line"></div>
                    </div>

                    <div class="row">
                        <!-- Radicación 23 Dígitos -->
                        <div class="col-12 col-md-6 field-group">
                            <label class="field-label" for="nProceso">
                                <span><i class="fa-solid fa-barcode text-primary me-1"></i> Número de Radicado SPOA (23 Dígitos) <span class="req-star">*</span></span>
                                <span id="cantidad" class="radicado-badge pending"><i class="fa-solid fa-circle-exclamation"></i> 0 de 23 dígitos</span>
                            </label>
                            <input 
                                class="custom-input @error('numero_radicado_proceso') is-invalid @enderror" 
                                id="nProceso" 
                                placeholder="Ej: 76001600012320260012300" 
                                autocomplete="off" 
                                type="text" 
                                inputmode="numeric" 
                                pattern="[0-9]*"
                                maxlength="23"
                                name="numero_radicado_proceso" 
                                value="{{ old('numero_radicado_proceso') }}" 
                                required>
                            @error('numero_radicado_proceso')
                                <div class="input-feedback-msg error"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                            <div id="errorRadicado" class="input-feedback-msg error" style="display:none;"></div>
                        </div>

                        <!-- Cédula Procesado -->
                        <div class="col-12 col-md-6 field-group">
                            <label class="field-label" for="cedula_procesado">
                                <span><i class="fa-solid fa-id-card text-primary me-1"></i> Cédula / Identificación del Procesado <span class="req-star">*</span></span>
                            </label>
                            <input 
                                class="custom-input @error('cedula_procesado') is-invalid @enderror" 
                                placeholder="Ingrese número de documento del procesado" 
                                autocomplete="off" 
                                type="text" 
                                name="cedula_procesado" 
                                id="cedula_procesado" 
                                value="{{ old('cedula_procesado') }}" 
                                required>
                            @error('cedula_procesado')
                                <div class="input-feedback-msg error"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                            <div id="errorCedulaProcesado" class="input-feedback-msg error" style="display:none;"></div>
                        </div>

                        <!-- Nombre Procesado -->
                        <div class="col-12 field-group">
                            <label class="field-label" for="procesado">
                                <span><i class="fa-solid fa-user-shield text-primary me-1"></i> Nombre Completo del Procesado <span class="req-star">*</span></span>
                            </label>
                            <input 
                                class="custom-input @error('procesado') is-invalid @enderror" 
                                placeholder="Nombres y apellidos completos del procesado" 
                                autocomplete="off" 
                                type="text" 
                                name="procesado" 
                                id="procesado" 
                                value="{{ old('procesado') }}" 
                                required>
                            @error('procesado')
                                <div class="input-feedback-msg error"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                            <div id="errorProcesado" class="input-feedback-msg error" style="display:none;"></div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: TIPO DE SOLICITUD Y ADJUNTO PDF -->
                    <div class="section-divider">
                        <h4 class="section-divider-title"><i class="fa-solid fa-file-lines"></i> 2. Tipo de Audiencia y Documentación</h4>
                        <div class="section-divider-line"></div>
                    </div>

                    <div class="row">
                        <!-- Tipo de Solicitud -->
                        <div class="col-12 col-md-6 field-group">
                            <label class="field-label" for="tipo_solicitud">
                                <span><i class="fa-solid fa-gavel text-primary me-1"></i> Tipo de Solicitud de Audiencia <span class="req-star">*</span></span>
                            </label>
                            <select 
                                class="custom-select @error('tipo_solicitud') is-invalid @enderror" 
                                autocomplete="off" 
                                id="tipo_solicitud" 
                                name="tipo_solicitud" 
                                required>
                                <option value="">-- Seleccione el Tipo de Solicitud --</option>
                                @foreach($tipoAudiencia as $key => $value)
                                    <option value="{{ $key }}" @selected(old('tipo_solicitud') == $key)>{{ $value }}</option>
                                @endforeach
                            </select>
                            
                            <!-- Alerta de advertencia para Actos Urgentes -->
                            <div id="alertaActosUrgentes" class="warning-urgent-card">
                                <i class="fa-solid fa-triangle-exclamation fa-lg"></i>
                                <div>
                                    <strong>Atención (Actos Urgentes):</strong> Su solicitud cuenta con término perentorio de 36 horas. Verifique que los anexos y datos radicados sean correctos.
                                </div>
                            </div>

                            @error('tipo_solicitud')
                                <div class="input-feedback-msg error"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                            <div id="errorTipoSolicitud" class="input-feedback-msg error" style="display:none;"></div>
                        </div>

                        <!-- Carga de Archivo PDF -->
                        <div class="col-12 col-md-6 field-group">
                            <label class="field-label">
                                <span><i class="fa-solid fa-file-pdf text-danger me-1"></i> Documento de Solicitud (PDF) <span class="req-star">*</span></span>
                                <span class="text-muted" style="font-size: 11px;">Máx. 17 MB</span>
                            </label>
                            
                            <!-- Dropzone Card -->
                            <div class="file-upload-card" id="dropzoneContainer" onclick="document.getElementById('file_anexo').click();">
                                <i class="fa-solid fa-cloud-arrow-up file-icon" id="fileUploadIcon"></i>
                                <div class="file-title" id="fileUploadTitle">Haga clic o arrastre el archivo PDF aquí</div>
                                <p class="file-subtitle" id="fileUploadSubtitle">Solo documentos en formato .PDF (máx. 17 Megabytes)</p>
                                <div class="file-name-preview" id="fileNamePreview">
                                    <i class="fa-solid fa-circle-check text-success me-1"></i> <span id="fileNameText"></span>
                                </div>
                            </div>

                            <input 
                                class="d-none @error('anexos') is-invalid @enderror" 
                                id="file_anexo" 
                                accept="application/pdf" 
                                type="file" 
                                name="anexos" 
                                required>

                            @error('anexos')
                                <div class="input-feedback-msg error"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                            <div id="errorArchivo" class="input-feedback-msg error" style="display:none;"></div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: DATOS DEL SOLICITANTE -->
                    <div class="section-divider">
                        <h4 class="section-divider-title"><i class="fa-solid fa-user-pen"></i> 3. Información de Quien Radica la Solicitud</h4>
                        <div class="section-divider-line"></div>
                    </div>

                    <div class="row">
                        <!-- Cédula de Quien Solicita -->
                        <div class="col-12 col-md-6 field-group">
                            <label class="field-label" for="cedula_quien_solicita">
                                <span><i class="fa-solid fa-address-card text-primary me-1"></i> Cédula de Quien Solicita <span class="req-star">*</span></span>
                            </label>
                            <input 
                                class="custom-input @error('cedula_quien_solicita') is-invalid @enderror" 
                                placeholder="Ingrese número de identificación del solicitante" 
                                autocomplete="off" 
                                type="text" 
                                inputmode="numeric"
                                name="cedula_quien_solicita" 
                                id="cedula_quien_solicita" 
                                value="{{ old('cedula_quien_solicita') }}" 
                                required>
                            @error('cedula_quien_solicita')
                                <div class="input-feedback-msg error"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                            <div id="errorCedulaSolicitante" class="input-feedback-msg error" style="display:none;"></div>
                        </div>

                        <!-- Nombre de Quien Solicita -->
                        <div class="col-12 col-md-6 field-group">
                            <label class="field-label" for="quien_solicita">
                                <span><i class="fa-solid fa-user-tie text-primary me-1"></i> Nombre de Quien Solicita <span class="req-star">*</span></span>
                            </label>
                            <input 
                                class="custom-input @error('quien_solicita') is-invalid @enderror" 
                                placeholder="Nombres y apellidos completos de quien hace la solicitud" 
                                autocomplete="off" 
                                type="text" 
                                name="quien_solicita" 
                                id="quien_solicita" 
                                value="{{ old('quien_solicita') }}" 
                                required>
                            @error('quien_solicita')
                                <div class="input-feedback-msg error"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                            <div id="errorNombreSolicitante" class="input-feedback-msg error" style="display:none;"></div>
                        </div>

                        <!-- Correo Notificación -->
                        <div class="col-12 col-md-6 field-group">
                            <label class="field-label" for="email">
                                <span><i class="fa-solid fa-envelope text-primary me-1"></i> Correo Electrónico para Notificación <span class="req-star">*</span></span>
                            </label>
                            <input 
                                class="custom-input @error('email_notificacion') is-invalid @enderror" 
                                id="email" 
                                placeholder="ejemplo@fiscalia.gov.co o usuario@dominio.com" 
                                autocomplete="off" 
                                type="email" 
                                name="email_notificacion" 
                                value="{{ old('email_notificacion') }}" 
                                required>
                            @error('email_notificacion')
                                <div class="input-feedback-msg error"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                            <div id="errorEmail" class="input-feedback-msg error" style="display:none;"></div>
                        </div>

                        <!-- Teléfono / Celular -->
                        <div class="col-12 col-md-6 field-group">
                            <label class="field-label" for="telefono">
                                <span><i class="fa-solid fa-phone text-primary me-1"></i> Celular / Teléfono de Contacto <span class="req-star">*</span></span>
                            </label>
                            <input 
                                class="custom-input @error('telefono') is-invalid @enderror" 
                                placeholder="Ej: 3001234567" 
                                autocomplete="off" 
                                type="tel" 
                                inputmode="numeric"
                                maxlength="13" 
                                name="telefono" 
                                id="telefono" 
                                value="{{ old('telefono') }}" 
                                required>
                            @error('telefono')
                                <div class="input-feedback-msg error"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                            @enderror
                            <div id="errorTelefono" class="input-feedback-msg error" style="display:none;"></div>
                        </div>
                    </div>

                    <!-- DESPACHO ACTIVO DE TURNO (Si aplica según horario) -->
                    @if(!empty($despachoActivo))
                        <div class="turn-court-box">
                            <div class="turn-court-title">
                                <i class="fa-solid fa-building-columns"></i> Despacho Judicial Asignado en Turno Actual
                            </div>
                            <p class="turn-court-content">
                                <strong>Juzgado de Turno:</strong> {{ $despachoActivo->nombreDespacho }}<br>
                                <strong>Correo Institucional de Contacto:</strong> <a href="mailto:{{ $despachoActivo->correoD }}" class="text-primary text-decoration-none fw-bold">{{ $despachoActivo->correoD }}</a>
                            </p>
                        </div>
                    @endif

                    <!-- SECCIÓN 4: VERIFICACIÓN DE SEGURIDAD (CAPTCHA MEWS) -->
                    <div class="section-divider">
                        <h4 class="section-divider-title"><i class="fa-solid fa-shield-halved"></i> 4. Control de Seguridad</h4>
                        <div class="section-divider-line"></div>
                    </div>

                    <div class="captcha-security-box">
                        <label class="field-label justify-content-center mb-2" for="captcha">
                            <span><i class="fa-solid fa-robot text-primary me-1"></i> Ingrese los caracteres que observa en la imagen <span class="req-star">*</span></span>
                        </label>
                        
                        <div class="captcha-flex-wrapper">
                            <div class="captcha-img-container">
                                <span class="captcha-img-span">{!! captcha_img() !!}</span>
                            </div>
                            <button type="button" class="btn-reload-captcha" id="reloadCaptcha" title="Cambiar código Captcha">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </button>
                        </div>

                        <input 
                            id="captcha" 
                            type="text" 
                            class="custom-input captcha-input @error('captcha') is-invalid @enderror" 
                            placeholder="CÓDIGO DE SEGURIDAD" 
                            name="captcha" 
                            maxlength="10" 
                            required 
                            autocomplete="off">

                        @error('captcha')
                            <div class="input-feedback-msg error justify-content-center mt-2"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                        @enderror
                        <div id="errorCaptcha" class="input-feedback-msg error justify-content-center mt-2" style="display:none;"></div>
                    </div>

                    <!-- Nota de Asistencia y Tiempos de Respuesta -->
                    <p class="support-info-text">
                        <i class="fa-solid fa-headset text-primary me-1"></i>
                        Señor usuario: si pasadas 36 horas hábiles no ha recibido correo electrónico informándole el número de Juzgado al cual correspondió su trámite, comuníquese a la línea <strong>(602) 898 6868 Ext. 2602</strong>.
                    </p>

                    <!-- Botón de Envío -->
                    <div class="text-center mt-4 mb-2">
                        <button id="btsubmit" class="btn-submit-form" type="submit">
                            <i class="fa-solid fa-paper-plane" id="btnIcon"></i>
                            <span id="btnText">Realizar Solicitud</span>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </main>

    <!-- Modal de Espera y Envío -->
    <div class="modal fade" id="modalEspera" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-processing-content">
                <div class="processing-spinner"></div>
                <h4 style="font-weight: 800; color: #003f75; font-size: 18px; margin-bottom: 8px;">Guardando Solicitud en Base de Datos...</h4>
                <p style="color: #64748b; font-size: 14px; margin: 0;">Por favor espere un momento mientras se registra su trámite oficial y se asigna el radicado.</p>
            </div>
        </div>
    </div>

    <!-- Modal Institucional de Resultado y Validación de Correo (Hosting Compartido) -->
    <div class="modal fade" id="modalResultadoSolicitud" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalResultadoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-result-dialog">
            <div class="modal-content modal-result-content">
                <div class="modal-result-header">
                    <h5 class="modal-result-title" id="modalResultadoLabel">
                        <i class="fa-solid fa-circle-check text-success"></i> Solicitud Radicada con Éxito en Base de Datos
                    </h5>
                </div>
                <div class="modal-result-body">
                    <!-- Tarjeta Principal del Radicado -->
                    <div class="radicado-hero-card">
                        <div class="radicado-hero-label">Número Único de Radicación (23 Dígitos)</div>
                        <div class="radicado-hero-value" id="resRadicado">-----------------------</div>
                        <div class="tracking-code-container">
                            <span class="tracking-code-label"><i class="fa-solid fa-key me-1"></i> Código de Seguimiento:</span>
                            <span class="tracking-code-value" id="resSeguimiento">------------</span>
                            <button type="button" class="btn-copy-tracking" id="btnCopiarSeguimiento" onclick="copiarSeguimiento()">
                                <i class="fa-regular fa-copy me-1"></i> Copiar
                            </button>
                        </div>
                    </div>

                    <!-- Tabla de Detalles de la Solicitud -->
                    <table class="result-details-table">
                        <tbody>
                            <tr>
                                <th><i class="fa-regular fa-calendar me-1"></i> Fecha Radicación</th>
                                <td id="resFechaSolicitud">--</td>
                            </tr>
                            <tr>
                                <th><i class="fa-solid fa-layer-group me-1"></i> Tipo de Solicitud</th>
                                <td id="resTipoSolicitud">--</td>
                            </tr>
                            <tr>
                                <th><i class="fa-solid fa-user-shield me-1"></i> Procesado</th>
                                <td id="resProcesado">--</td>
                            </tr>
                            <tr>
                                <th><i class="fa-solid fa-user me-1"></i> Solicitante</th>
                                <td id="resSolicitante">--</td>
                            </tr>
                            <tr id="rowDespachoTurno" style="display: none;">
                                <th><i class="fa-solid fa-building-columns me-1"></i> Despacho de Turno</th>
                                <td id="resDespachoTurno">--</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Caja Dinámica de Estado del Correo en Hosting Compartido -->
                    <div id="contenedorEstadoCorreo" class="email-status-box">
                        <div class="d-flex align-items-center">
                            <div class="spinner-border spinner-border-sm text-primary me-3" role="status" style="width: 1.5rem; height: 1.5rem;"></div>
                            <div>
                                <div class="fw-bold" style="color: #003f75; font-size: 14px;">Conectando con el servidor de correo institucional...</div>
                                <div class="small text-muted">Despachando notificación al correo <span id="resCorreoDestino" class="fw-semibold text-dark"></span> (Hosting compartido). Espere un instante...</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 12px 20px;">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i> Cerrar
                    </button>
                    <button type="button" class="btn btn-primary px-4" onclick="limpiarYRecargar()" style="background-color: #003f75; border-color: #003f75;">
                        <i class="fa-solid fa-plus me-1"></i> Nueva Solicitud
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Pie de Página Institucional -->
    <footer class="page-footer">
        <div class="container">
            <p>
                Consejo Superior de la Judicatura • Dirección Ejecutiva Seccional de Administración Judicial de Cali<br>
                Centro de Servicios Judiciales del Sistema Penal Acusatorio • Todos los derechos reservados.
            </p>
        </div>
    </footer>

    <!-- Scripts de Interacción y Validaciones -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const form = document.getElementById('MiFormulario');
            const btnSubmit = document.getElementById('btsubmit');
            const btnText = document.getElementById('btnText');
            const btnIcon = document.getElementById('btnIcon');
            const modalEspera = new bootstrap.Modal(document.getElementById('modalEspera'));
            const modalResultado = new bootstrap.Modal(document.getElementById('modalResultadoSolicitud'));

            // 1. Resaltar Actos Urgentes en el Select
            const tipoSolicitudSelect = document.getElementById('tipo_solicitud');
            const alertaActosUrgentes = document.getElementById('alertaActosUrgentes');
            
            const opcionActosUrgentes = tipoSolicitudSelect.querySelector('option[value="AUDIENCIA GARANTIAS ACTOS URGENTES"]');
            if (opcionActosUrgentes) {
                opcionActosUrgentes.style.fontWeight = "bold";
                opcionActosUrgentes.style.color = "#dc2626";
            }

            tipoSolicitudSelect.addEventListener('change', function () {
                if (this.value === "AUDIENCIA GARANTIAS ACTOS URGENTES") {
                    alertaActosUrgentes.style.display = "flex";
                    Swal.fire({
                        title: '¿Solicitud con término de 36 horas?',
                        text: 'Ha seleccionado AUDIENCIA GARANTÍAS ACTOS URGENTES. Asegúrese de que su solicitud cuente con término perentorio de ley.',
                        icon: 'warning',
                        confirmButtonText: 'Acepto y confirmo',
                        confirmButtonColor: '#003f75',
                        background: '#ffffff'
                    });
                } else {
                    alertaActosUrgentes.style.display = "none";
                }
                validateField(this, 'errorTipoSolicitud', 'Debe seleccionar un tipo de solicitud válido.');
            });

            // 2. Mayúsculas automáticas en inputs de texto (excepto el captcha)
            const textInputs = document.querySelectorAll('input[type="text"], input[type="search"]');
            textInputs.forEach(input => {
                if (input.id === 'captcha' || input.name === 'captcha') return;
                input.addEventListener('input', function () {
                    this.value = this.value.toUpperCase();
                });
            });

            // 3. Validación y contador del Radicado (23 dígitos numéricos)
            const nProceso = document.getElementById('nProceso');
            const badgeCantidad = document.getElementById('cantidad');
            const errorRadicado = document.getElementById('errorRadicado');

            nProceso.addEventListener('input', function () {
                // Permitir solo números
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value.length > 23) {
                    this.value = this.value.slice(0, 23);
                }

                const length = this.value.length;
                if (length === 23) {
                    badgeCantidad.className = 'radicado-badge complete';
                    badgeCantidad.innerHTML = '<i class="fa-solid fa-circle-check"></i> 23 de 23 dígitos (Completo)';
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                    errorRadicado.style.display = 'none';
                } else {
                    badgeCantidad.className = 'radicado-badge pending';
                    badgeCantidad.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i> ${length} de 23 dígitos`;
                    this.classList.remove('is-valid');
                    if (length > 0) {
                        this.classList.add('is-invalid');
                        errorRadicado.style.display = 'flex';
                        errorRadicado.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> El radicado debe tener exactamente 23 dígitos numéricos.';
                    } else {
                        this.classList.remove('is-invalid');
                        errorRadicado.style.display = 'none';
                    }
                }
            });

            // 4. Validación de Correo Electrónico
            const emailInput = document.getElementById("email");
            const errorEmail = document.getElementById("errorEmail");
            const emailRegex = /^[a-zA-Z0-9](?:[a-zA-Z0-9._%+-]{0,62}[a-zA-Z0-9])?@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)+$/;

            emailInput.addEventListener("input", function () {
                const email = this.value.trim();
                if (email === "") {
                    this.classList.remove('is-valid', 'is-invalid');
                    errorEmail.style.display = 'none';
                    return;
                }

                if (!emailRegex.test(email)) {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                    errorEmail.style.display = 'flex';
                    errorEmail.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Correo inválido. Verifique el formato (ejemplo: usuario@fiscalia.gov.co).';
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                    errorEmail.style.display = 'none';
                }
            });

            // 5. Carga de Archivo PDF (Dropzone visual y validación)
            const fileInput = document.getElementById('file_anexo');
            const dropzone = document.getElementById('dropzoneContainer');
            const fileIcon = document.getElementById('fileUploadIcon');
            const fileTitle = document.getElementById('fileUploadTitle');
            const fileSubtitle = document.getElementById('fileUploadSubtitle');
            const fileNamePreview = document.getElementById('fileNamePreview');
            const fileNameText = document.getElementById('fileNameText');
            const errorArchivo = document.getElementById('errorArchivo');

            fileInput.addEventListener('change', function () {
                handleFileSelection(this.files[0]);
            });

            // Soporte Drag and Drop
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('drag-over');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('drag-over');
                }, false);
            });

            dropzone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    handleFileSelection(files[0]);
                }
            });

            function handleFileSelection(file) {
                if (!file) {
                    resetDropzone();
                    return;
                }

                const maxBytes = 17 * 1024 * 1024; // 17 Megabytes
                const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');

                if (!isPdf) {
                    dropzone.className = 'file-upload-card is-invalid-file';
                    fileIcon.className = 'fa-solid fa-circle-xmark file-icon text-danger';
                    fileTitle.textContent = 'Formato No Permitido';
                    fileSubtitle.textContent = 'El archivo debe ser un documento PDF.';
                    fileNamePreview.style.display = 'none';
                    errorArchivo.style.display = 'flex';
                    errorArchivo.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> El archivo seleccionado no es un PDF válido.';
                    fileInput.value = '';
                    return;
                }

                if (file.size > maxBytes) {
                    dropzone.className = 'file-upload-card is-invalid-file';
                    fileIcon.className = 'fa-solid fa-file-circle-exclamation file-icon text-danger';
                    fileTitle.textContent = 'Archivo Demasiado Pesado';
                    fileSubtitle.textContent = `Tamaño: ${(file.size / (1024 * 1024)).toFixed(2)} MB (Límite máximo: 17 MB).`;
                    fileNamePreview.style.display = 'none';
                    errorArchivo.style.display = 'flex';
                    errorArchivo.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> El archivo supera el tamaño máximo permitido de 17 MB.';
                    fileInput.value = '';
                    return;
                }

                // Archivo Válido
                dropzone.className = 'file-upload-card has-file';
                fileIcon.className = 'fa-solid fa-file-pdf file-icon text-danger';
                fileTitle.textContent = 'Documento PDF Cargado Correctamente';
                fileSubtitle.textContent = `Tamaño: ${(file.size / (1024 * 1024)).toFixed(2)} MB`;
                fileNameText.textContent = file.name;
                fileNamePreview.style.display = 'block';
                errorArchivo.style.display = 'none';
            }

            function resetDropzone() {
                dropzone.className = 'file-upload-card';
                fileIcon.className = 'fa-solid fa-cloud-arrow-up file-icon';
                fileTitle.textContent = 'Haga clic o arrastre el archivo PDF aquí';
                fileSubtitle.textContent = 'Solo documentos en formato .PDF (máx. 17 Megabytes)';
                fileNamePreview.style.display = 'none';
                errorArchivo.style.display = 'none';
            }

            // 6. Recarga de Captcha con Animación
            const reloadBtn = document.getElementById('reloadCaptcha');
            if (reloadBtn) {
                reloadBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const icon = this.querySelector('i');
                    if (icon) icon.classList.add('fa-spin');

                    const img = document.querySelector('.captcha-img-span img');
                    if (img) {
                        const baseUrl = img.src.split('?')[0];
                        img.src = baseUrl + '?' + Math.random();
                    }

                    setTimeout(() => {
                        if (icon) icon.classList.remove('fa-spin');
                    }, 400);
                });
            }

            // 7. Helper de validación de campos requeridos
            function validateField(element, errorId, errorMsg) {
                const errorContainer = document.getElementById(errorId);
                if (!element.value || element.value.trim() === '') {
                    element.classList.remove('is-valid');
                    element.classList.add('is-invalid');
                    if (errorContainer) {
                        errorContainer.style.display = 'flex';
                        errorContainer.innerHTML = `<i class="fa-solid fa-circle-xmark"></i> ${errorMsg}`;
                    }
                    return false;
                } else {
                    element.classList.remove('is-invalid');
                    element.classList.add('is-valid');
                    if (errorContainer) {
                        errorContainer.style.display = 'none';
                    }
                    return true;
                }
            }

            // 8. Eventos de desenfoque (blur) para feedback inmediato
            document.getElementById('cedula_procesado').addEventListener('blur', function() {
                validateField(this, 'errorCedulaProcesado', 'La cédula del procesado es obligatoria.');
            });
            document.getElementById('procesado').addEventListener('blur', function() {
                validateField(this, 'errorProcesado', 'El nombre del procesado es obligatorio.');
            });
            document.getElementById('cedula_quien_solicita').addEventListener('blur', function() {
                validateField(this, 'errorCedulaSolicitante', 'La cédula del solicitante es obligatoria.');
            });
            document.getElementById('quien_solicita').addEventListener('blur', function() {
                validateField(this, 'errorNombreSolicitante', 'El nombre del solicitante es obligatorio.');
            });
            document.getElementById('telefono').addEventListener('blur', function() {
                validateField(this, 'errorTelefono', 'El teléfono celular de contacto es obligatorio.');
            });
            document.getElementById('captcha').addEventListener('blur', function() {
                validateField(this, 'errorCaptcha', 'Ingrese el texto de la imagen de seguridad.');
            });

            // 9. Envío Desacoplado con Fetch/AJAX (Base de Datos primero, Modal y Correo después)
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                let isValid = true;
                let firstInvalidElement = null;

                // Validar Radicado (23 dígitos)
                if (nProceso.value.trim().length !== 23) {
                    nProceso.classList.add('is-invalid');
                    errorRadicado.style.display = 'flex';
                    errorRadicado.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> El número de radicado debe tener exactamente 23 dígitos.';
                    if (!firstInvalidElement) firstInvalidElement = nProceso;
                    isValid = false;
                }

                // Validar Cédula Procesado
                const cedProc = document.getElementById('cedula_procesado');
                if (!validateField(cedProc, 'errorCedulaProcesado', 'La cédula del procesado es obligatoria.')) {
                    if (!firstInvalidElement) firstInvalidElement = cedProc;
                    isValid = false;
                }

                // Validar Nombre Procesado
                const nomProc = document.getElementById('procesado');
                if (!validateField(nomProc, 'errorProcesado', 'El nombre del procesado es obligatorio.')) {
                    if (!firstInvalidElement) firstInvalidElement = nomProc;
                    isValid = false;
                }

                // Validar Tipo Solicitud
                if (!validateField(tipoSolicitudSelect, 'errorTipoSolicitud', 'Debe seleccionar un tipo de solicitud.')) {
                    if (!firstInvalidElement) firstInvalidElement = tipoSolicitudSelect;
                    isValid = false;
                }

                // Validar Archivo PDF
                if (!fileInput.files || fileInput.files.length === 0) {
                    dropzone.className = 'file-upload-card is-invalid-file';
                    errorArchivo.style.display = 'flex';
                    errorArchivo.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Debe adjuntar el documento de la solicitud en PDF.';
                    if (!firstInvalidElement) firstInvalidElement = dropzone;
                    isValid = false;
                }

                // Validar Cédula Solicitante
                const cedSol = document.getElementById('cedula_quien_solicita');
                if (!validateField(cedSol, 'errorCedulaSolicitante', 'La cédula del solicitante es obligatoria.')) {
                    if (!firstInvalidElement) firstInvalidElement = cedSol;
                    isValid = false;
                }

                // Validar Nombre Solicitante
                const nomSol = document.getElementById('quien_solicita');
                if (!validateField(nomSol, 'errorNombreSolicitante', 'El nombre del solicitante es obligatorio.')) {
                    if (!firstInvalidElement) firstInvalidElement = nomSol;
                    isValid = false;
                }

                // Validar Correo
                if (!emailRegex.test(emailInput.value.trim())) {
                    emailInput.classList.add('is-invalid');
                    errorEmail.style.display = 'flex';
                    errorEmail.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Ingrese un correo electrónico válido para notificación.';
                    if (!firstInvalidElement) firstInvalidElement = emailInput;
                    isValid = false;
                }

                // Validar Celular
                const telInput = document.getElementById('telefono');
                if (!validateField(telInput, 'errorTelefono', 'El celular de contacto es obligatorio.')) {
                    if (!firstInvalidElement) firstInvalidElement = telInput;
                    isValid = false;
                }

                // Validar Captcha
                const captchaInput = document.getElementById('captcha');
                if (!validateField(captchaInput, 'errorCaptcha', 'Ingrese el código de seguridad de la imagen.')) {
                    if (!firstInvalidElement) firstInvalidElement = captchaInput;
                    isValid = false;
                }

                if (!isValid) {
                    if (firstInvalidElement) {
                        firstInvalidElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        if (typeof firstInvalidElement.focus === 'function') {
                            firstInvalidElement.focus();
                        }
                    }
                    Swal.fire({
                        title: 'Campos requeridos incompletos',
                        text: 'Por favor revise los campos señalados en rojo en el formulario.',
                        icon: 'error',
                        confirmButtonText: 'Revisar formulario',
                        confirmButtonColor: '#003f75',
                        background: '#ffffff'
                    });
                    return false;
                }

                // Bloquear botón y abrir modal de espera mientras se guarda en BD
                btnSubmit.disabled = true;
                btnText.textContent = 'Guardando en base de datos...';
                btnIcon.className = 'fa-solid fa-spinner fa-spin';
                modalEspera.show();

                const formData = new FormData(form);

                // Paso 1: Guardar en Base de Datos de inmediato
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(async response => {
                    const isJson = response.headers.get('content-type')?.includes('application/json');
                    const data = isJson ? await response.json() : null;

                    if (!response.ok) {
                        const errorData = data || { message: 'Error procesando la solicitud en el servidor (HTTP ' + response.status + ')' };
                        throw errorData;
                    }
                    return data;
                })
                .then(data => {
                    modalEspera.hide();

                    if (data && data.success) {
                        // Paso 2: Mostrar el modal institucional con la información registrada
                        document.getElementById('resRadicado').textContent = data.numero_radicado_proceso || '--';
                        document.getElementById('resSeguimiento').textContent = data.seguimiento || '--';
                        document.getElementById('resFechaSolicitud').textContent = data.fecha_solicitud || '--';
                        document.getElementById('resTipoSolicitud').textContent = data.tipo_solicitud || '--';
                        document.getElementById('resProcesado').textContent = (data.procesado || '') + ' (C.C. ' + (data.cedula_procesado || '') + ')';
                        document.getElementById('resSolicitante').textContent = (data.quien_solicita || '') + ' (C.C. ' + (data.cedula_quien_solicita || '') + ')';
                        document.getElementById('resCorreoDestino').textContent = data.email_notificacion || '';

                        const rowTurno = document.getElementById('rowDespachoTurno');
                        if (data.despacho_turno) {
                            document.getElementById('resDespachoTurno').textContent = data.despacho_turno;
                            rowTurno.style.display = 'table-row';
                        } else {
                            rowTurno.style.display = 'none';
                        }

                        // Reiniciar el contenedor de estado del correo al estado de inicio de envío
                        const contCorreo = document.getElementById('contenedorEstadoCorreo');
                        contCorreo.innerHTML = `
                            <div class="d-flex align-items-center">
                                <div class="spinner-border spinner-border-sm text-primary me-3" role="status" style="width: 1.5rem; height: 1.5rem;"></div>
                                <div>
                                    <div class="fw-bold" style="color: #003f75; font-size: 14px;">Conectando con el servidor de correo institucional...</div>
                                    <div class="small text-muted">Despachando notificación al correo <span class="fw-semibold text-dark">${data.email_notificacion}</span> (Hosting compartido). Espere un instante...</div>
                                </div>
                            </div>
                        `;

                        // Desplegar el modal con los datos guardados en la BD
                        modalResultado.show();

                        // Limpiar formulario y recargar captcha para evitar duplicados
                        form.reset();
                        document.getElementById('cantidad').className = 'radicado-badge pending';
                        document.getElementById('cantidad').innerHTML = '<i class="fa-solid fa-circle-exclamation"></i> 0 de 23 dígitos';
                        document.getElementById('fileNamePreview').style.display = 'none';
                        document.getElementById('dropzoneContainer').className = 'file-upload-card';
                        document.getElementById('reloadCaptcha').click();

                        // Restaurar el botón de envío
                        btnSubmit.disabled = false;
                        btnText.textContent = 'Realizar Solicitud';
                        btnIcon.className = 'fa-solid fa-paper-plane';

                        // Paso 3: Enviar el correo y validar estado (éxito / error en hosting compartido)
                        ejecutarEnvioNotificacionCorreo(data.id, data.seguimiento, data.email_notificacion, data.url_notificacion);
                    } else {
                        throw new Error(data.message || 'No fue posible registrar la solicitud en base de datos.');
                    }
                })
                .catch(err => {
                    modalEspera.hide();
                    btnSubmit.disabled = false;
                    btnText.textContent = 'Realizar Solicitud';
                    btnIcon.className = 'fa-solid fa-paper-plane';

                    if (err.errors) {
                        let errorList = '';
                        for (const [key, msgs] of Object.entries(err.errors)) {
                            errorList += `• ${msgs.join(', ')}<br>`;
                        }
                        Swal.fire({
                            title: 'Verifique los campos requeridos',
                            html: errorList,
                            icon: 'warning',
                            confirmButtonText: 'Corregir',
                            confirmButtonColor: '#003f75',
                            background: '#ffffff'
                        });
                    } else {
                        Swal.fire({
                            title: 'Error al procesar la solicitud',
                            text: err.message || 'Se produjo un problema al conectar con el servidor. Intente nuevamente.',
                            icon: 'error',
                            confirmButtonText: 'Entendido',
                            confirmButtonColor: '#dc2626',
                            background: '#ffffff'
                        });
                    }
                    document.getElementById('reloadCaptcha').click();
                });
            });

        });

        /**
         * Realiza el despacho asíncrono de correos y actualiza el modal con el resultado verificado.
         * Resiste latencias y caídas temporales típicas de hosting compartido.
         */
        function ejecutarEnvioNotificacionCorreo(fichaId, seguimiento, emailDestino, urlNotificacion) {
            const contCorreo = document.getElementById('contenedorEstadoCorreo');
            const tokenCsrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                || document.querySelector('input[name="_token"]')?.value;

            const endpoint = urlNotificacion || (`/solicitud/ficha/preliminar/${fichaId}/enviar-notificacion`);

            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': tokenCsrf
                },
                body: JSON.stringify({
                    seguimiento: seguimiento,
                    _token: tokenCsrf
                })
            })
            .then(async res => {
                const isJson = res.headers.get('content-type')?.includes('application/json');
                const data = isJson ? await res.json() : null;
                if (!res.ok) {
                    throw data || new Error('HTTP ' + res.status);
                }
                return data;
            })
            .then(data => {
                let telegramHtml = '';
                if (data.telegram) {
                    if (data.telegram.success && data.telegram.estado === 'ENVIADO') {
                        telegramHtml = `
                            <div class="mt-2 pt-2 border-top small" style="color: #15803d; border-color: rgba(22, 101, 52, 0.2) !important;">
                                <i class="fa-brands fa-telegram text-primary me-1"></i> Notificación a Telegram: <strong>Entregada con éxito</strong> (intento ${data.telegram.intentos})
                            </div>
                        `;
                    } else {
                        telegramHtml = `
                            <div class="mt-2 pt-2 border-top small" style="color: #92400e; border-color: rgba(146, 64, 14, 0.2) !important;">
                                <i class="fa-brands fa-telegram text-warning me-1"></i> Notificación a Telegram: <strong>${data.telegram.mensaje || 'En cola de reintento automático'}</strong>
                            </div>
                        `;
                    }
                }

                if (data.success && data.estado === 'ENVIADO') {
                    contCorreo.innerHTML = `
                        <div class="alert alert-success d-flex align-items-start mb-0 p-3" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; border-radius: 8px;">
                            <i class="fa-solid fa-circle-check fs-4 me-3 mt-1 text-success"></i>
                            <div class="w-100">
                                <h6 class="fw-bold mb-1" style="color: #14532d;">¡Notificación por correo enviada con éxito!</h6>
                                <p class="small mb-1">${data.message || 'El correo institucional ha sido enviado satisfactoriamente.'}</p>
                                <div class="small" style="color: #15803d;">
                                    <i class="fa-regular fa-envelope me-1"></i> Destinatario confirmado: <strong>${data.destinatario || emailDestino}</strong>
                                </div>
                                ${telegramHtml}
                            </div>
                        </div>
                    `;
                } else if (data.success && data.estado === 'PARCIAL') {
                    contCorreo.innerHTML = `
                        <div class="alert alert-warning d-flex align-items-start mb-0 p-3" style="background-color: #fffbeb; border: 1px solid #fde68a; color: #92400e; border-radius: 8px;">
                            <i class="fa-solid fa-circle-exclamation fs-4 me-3 mt-1 text-warning"></i>
                            <div class="w-100">
                                <h6 class="fw-bold mb-1" style="color: #78350f;">Envío Parcial de Notificaciones</h6>
                                <p class="small mb-1">${data.message}</p>
                                <div class="small fw-semibold mt-1" style="color: #92400e;">
                                    Los correos restantes permanecen en cola de reintento automático.
                                </div>
                                ${telegramHtml}
                            </div>
                        </div>
                    `;
                } else {
                    // Fallo comprobado en el envío del correo en hosting compartido
                    contCorreo.innerHTML = `
                        <div class="alert alert-warning d-flex align-items-start mb-0 p-3" style="background-color: #fffbeb; border: 1px solid #fde68a; color: #92400e; border-radius: 8px;">
                            <i class="fa-solid fa-triangle-exclamation fs-4 me-3 mt-1 text-warning"></i>
                            <div class="w-100">
                                <h6 class="fw-bold mb-1" style="color: #78350f;">Registro Asegurado en BD (Notificación en Cola)</h6>
                                <p class="small mb-1">${data.message || 'Su solicitud está plenamente guardada en la base de datos judicial. Debido a restricciones de tiempo o cuotas del hosting compartido, el correo quedó en cola y se reintentará automáticamente.'}</p>
                                <div class="small fw-semibold mt-1" style="color: #92400e;">
                                    <i class="fa-solid fa-shield-halved me-1"></i> Conserve su número de radicado y código de seguimiento como comprobante oficial.
                                </div>
                                ${telegramHtml}
                            </div>
                        </div>
                    `;
                }
            })
            .catch(err => {
                console.warn('Aviso de notificación por correo en hosting compartido:', err);
                contCorreo.innerHTML = `
                    <div class="alert alert-warning d-flex align-items-start mb-0 p-3" style="background-color: #fffbeb; border: 1px solid #fde68a; color: #92400e; border-radius: 8px;">
                        <i class="fa-solid fa-triangle-exclamation fs-4 me-3 mt-1 text-warning"></i>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #78350f;">Registro Asegurado en BD (Servidor de Correo Ocupado)</h6>
                            <p class="small mb-1">Su solicitud fue radicada con éxito en la base de datos judicial. La notificación por correo se reintentará automáticamente desde la cola de tareas del servidor compartido.</p>
                            <div class="small fw-semibold mt-1" style="color: #92400e;">
                                <i class="fa-solid fa-shield-halved me-1"></i> Su número de radicado y código de seguimiento son su soporte oficial de radicación.
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        /**
         * Copia el código de seguimiento al portapapeles con fallback para navegadores móviles.
         */
        window.copiarSeguimiento = function() {
            const text = document.getElementById('resSeguimiento').textContent;
            if (!text || text === '------------') return;

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(darFeedbackCopiado).catch(() => fallbackCopiar(text));
            } else {
                fallbackCopiar(text);
            }
        };

        function fallbackCopiar(text) {
            const tempInput = document.createElement('input');
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            try {
                document.execCommand('copy');
                darFeedbackCopiado();
            } catch (e) {
                alert('Código de seguimiento: ' + text);
            }
            document.body.removeChild(tempInput);
        }

        function darFeedbackCopiado() {
            const btn = document.getElementById('btnCopiarSeguimiento');
            if (btn) {
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-check text-success"></i> ¡Copiado!';
                btn.style.borderColor = '#16a34a';
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.style.borderColor = '#cbd5e1';
                }, 2200);
            }
        }

        window.limpiarYRecargar = function() {
            window.location.reload();
        };
    </script>

    <!-- Fallback si la solicitud se procesó sin JavaScript (recarga directa con sesión) -->
    @if (session('solicitud_exitosa'))
        @php $solExitosa = session('solicitud_exitosa'); @endphp
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalEl = document.getElementById('modalResultadoSolicitud');
                if (modalEl) {
                    document.getElementById('resRadicado').textContent = '{{ $solExitosa['numero_radicado_proceso'] ?? '' }}';
                    document.getElementById('resSeguimiento').textContent = '{{ $solExitosa['seguimiento'] ?? '' }}';
                    document.getElementById('resFechaSolicitud').textContent = '{{ $solExitosa['fecha_solicitud'] ?? '' }}';
                    document.getElementById('resTipoSolicitud').textContent = '{{ $solExitosa['tipo_solicitud'] ?? '' }}';
                    document.getElementById('resProcesado').textContent = '{{ $solExitosa['procesado'] ?? '' }} (C.C. {{ $solExitosa['cedula_procesado'] ?? '' }})';
                    document.getElementById('resSolicitante').textContent = '{{ $solExitosa['quien_solicita'] ?? '' }} (C.C. {{ $solExitosa['cedula_quien_solicita'] ?? '' }})';
                    document.getElementById('resCorreoDestino').textContent = '{{ $solExitosa['email_notificacion'] ?? '' }}';
                    @if (!empty($solExitosa['despacho_turno']))
                        document.getElementById('resDespachoTurno').textContent = {!! json_encode($solExitosa['despacho_turno']) !!};
                        document.getElementById('rowDespachoTurno').style.display = 'table-row';
                    @endif
                    const modalResultado = new bootstrap.Modal(modalEl);
                    modalResultado.show();

                    ejecutarEnvioNotificacionCorreo('{{ $solExitosa['id'] ?? '' }}', '{{ $solExitosa['seguimiento'] ?? '' }}', '{{ $solExitosa['email_notificacion'] ?? '' }}', '{{ $solExitosa['url_notificacion'] ?? '' }}');
                }
            });
        </script>
    @endif

    <!-- Alertas SweetAlert2 desde la Sesión de Laravel -->
    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: 'Ocurrió un error',
                    html: {!! json_encode(session('error')) !!},
                    icon: 'error',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#dc2626',
                    background: '#ffffff'
                });
            });
        </script>
    @endif

    @if (session('success') && !session('solicitud_exitosa'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: '✅ Solicitud Registrada',
                    html: {!! json_encode(session('success')) !!},
                    icon: 'success',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#003f75',
                    background: '#ffffff',
                    allowOutsideClick: false
                });
            });
        </script>
    @endif

</body>
</html>
