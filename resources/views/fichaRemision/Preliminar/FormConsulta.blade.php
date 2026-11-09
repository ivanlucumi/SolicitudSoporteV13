<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Consulta de Estado | Solicitud de Audiencias Preliminares</title>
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
            max-width: 820px;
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
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .notice-badge-box {
            display: flex;
            align-items: center;
            gap: 12px;
            max-width: 520px;
        }

        .badge-info-clean {
            background-color: var(--primary-blue);
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            padding: 5px 10px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .notice-text {
            font-size: 13px;
            color: var(--text-dark);
            margin: 0;
            line-height: 1.45;
        }

        .btn-radicar-solicitud {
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

        .btn-radicar-solicitud:hover {
            background-color: var(--primary-blue);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 63, 117, 0.25);
        }

        /* Form Body */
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
            margin: 20px 0 24px 0;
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
            margin-bottom: 24px;
            position: relative;
        }

        .field-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-label);
            margin-bottom: 8px;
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

        .custom-input {
            width: 100%;
            padding: 13px 16px;
            font-size: 15px;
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
            font-size: 14px;
        }

        .custom-input:hover {
            border-color: #94a3b8;
            transform: translateY(-1px);
        }

        .custom-input:focus {
            border-color: var(--primary-blue);
            background-color: #ffffff;
            box-shadow: var(--shadow-input-focus);
            transform: translateY(-1px);
        }

        /* Validation Feedback States */
        .custom-input.is-valid {
            border-color: var(--color-success) !important;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15) !important;
        }

        .custom-input.is-invalid {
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
            margin-top: 6px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .input-feedback-msg.error {
            color: var(--color-danger);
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

        /* Captcha Security Container */
        .captcha-security-box {
            background-color: #f8fafc;
            border: 1.5px solid var(--border-normal);
            border-radius: 12px;
            padding: 22px;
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
            max-width: 360px;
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

    <!-- Contenedor Principal de Consulta -->
    <main class="main-container">
        <div class="form-card">
            
            <!-- Banner Azul Sólido -->
            <div class="card-banner">
                <h2>Centro de Servicios Judiciales para los Juzgados Penales Municipales y del Circuito de Cali</h2>
                <h3>Consulta de Estado de Solicitudes de Audiencias Preliminares</h3>
            </div>

            <!-- Barra Superior de Avisos y Enlace al Formulario de Radicación -->
            <div class="top-action-bar">
                <div class="notice-badge-box">
                    <span class="badge-info-clean"><i class="fa-solid fa-circle-info me-1"></i> Consulta en Línea</span>
                    <p class="notice-text">
                        Ingrese el <strong>número de radicado SPOA (23 dígitos)</strong> y el <strong>código de seguimiento</strong> asignado a su solicitud.
                    </p>
                </div>
                <div>
                    <a href="https://www.disajcali.gov.co/solicitud/ficha/preliminar" class="btn-radicar-solicitud">
                        <i class="fa-solid fa-file-circle-plus"></i> Radicar Nueva Solicitud
                    </a>
                </div>
            </div>

            <!-- Mensajes de Sesión (Alertas Laravel) -->
            <div class="px-4 pt-3">
                @include('alerts.flash-message')
                @include('../alerts.success')
                @include('../alerts.request')
            </div>

            <!-- Cuerpo del Formulario -->
            <div class="form-body">
                <form id="MiFormulario" action="{{ route('publico.ficha.preliminar.consulta.resultado') }}" method="POST" novalidate>
                    @csrf

                    <div class="section-divider">
                        <h4 class="section-divider-title"><i class="fa-solid fa-magnifying-glass"></i> Criterios de Búsqueda</h4>
                        <div class="section-divider-line"></div>
                    </div>

                    <!-- Campo Radicado (23 Dígitos) -->
                    <div class="field-group">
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

                    <!-- Campo Número de Seguimiento -->
                    <div class="field-group">
                        <label class="field-label" for="num_seguimiento">
                            <span><i class="fa-solid fa-key text-primary me-1"></i> Código Único de Seguimiento <span class="req-star">*</span></span>
                        </label>
                        <input 
                            class="custom-input @error('num_seguimiento') is-invalid @enderror" 
                            placeholder="Ingrese el código suministrado al radicar (Ej: 9X3B7K2P4Q)" 
                            autocomplete="off" 
                            type="text" 
                            name="num_seguimiento" 
                            id="num_seguimiento" 
                            value="{{ old('num_seguimiento') }}" 
                            required>
                        @error('num_seguimiento')
                            <div class="input-feedback-msg error"><i class="fa-solid fa-circle-xmark"></i> {{ $message }}</div>
                        @enderror
                        <div id="errorSeguimiento" class="input-feedback-msg error" style="display:none;"></div>
                    </div>

                    <!-- Control de Seguridad Captcha (Mews) -->
                    <div class="captcha-security-box">
                        <label class="field-label justify-content-center mb-2" for="captcha">
                            <span><i class="fa-solid fa-shield-halved text-primary me-1"></i> Ingrese los caracteres de la imagen de seguridad <span class="req-star">*</span></span>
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

                    <!-- Nota de Asistencia -->
                    <p class="support-info-text">
                        <i class="fa-solid fa-headset text-primary me-1"></i>
                        Si su solicitud fue radicada hace más de 36 horas hábiles y no registra asignación de Juzgado, comuníquese a la línea <strong>(602) 898 6868 Ext. 2602</strong>.
                    </p>

                    <!-- Botón de Envío -->
                    <div class="text-center mt-4 mb-2">
                        <button id="btsubmit" class="btn-submit-form" type="submit">
                            <i class="fa-solid fa-magnifying-glass" id="btnIcon"></i>
                            <span id="btnText">Consultar Estado</span>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </main>

    <!-- Modal de Espera -->
    <div class="modal fade" id="modalEspera" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-processing-content">
                <div class="processing-spinner"></div>
                <h4 style="font-weight: 800; color: #003f75; font-size: 18px; margin-bottom: 8px;">Consultando Estado...</h4>
                <p style="color: #64748b; font-size: 14px; margin: 0;">Buscando la información de su solicitud en la base de datos oficial.</p>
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

            // 1. Mayúsculas automáticas en inputs de texto (excepto el captcha)
            const textInputs = document.querySelectorAll('input[type="text"]');
            textInputs.forEach(input => {
                if (input.id === 'captcha' || input.name === 'captcha') return;
                input.addEventListener('input', function () {
                    this.value = this.value.toUpperCase();
                });
            });

            // 2. Validación y contador del Radicado (23 dígitos numéricos)
            const nProceso = document.getElementById('nProceso');
            const badgeCantidad = document.getElementById('cantidad');
            const errorRadicado = document.getElementById('errorRadicado');

            nProceso.addEventListener('input', function () {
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

            // 3. Recarga de Captcha con Animación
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

            // 4. Helper de validación de campos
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

            document.getElementById('num_seguimiento').addEventListener('blur', function() {
                validateField(this, 'errorSeguimiento', 'El código de seguimiento es obligatorio.');
            });

            document.getElementById('captcha').addEventListener('blur', function() {
                validateField(this, 'errorCaptcha', 'Ingrese el código de seguridad de la imagen.');
            });

            // 5. Validación General antes del Envío
            form.addEventListener('submit', function (e) {
                let isValid = true;
                let firstInvalidElement = null;

                // Validar Radicado (23 dígitos)
                if (nProceso.value.trim().length !== 23) {
                    nProceso.classList.add('is-invalid');
                    errorRadicado.style.display = 'flex';
                    errorRadicado.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> El radicado debe tener exactamente 23 dígitos numéricos.';
                    if (!firstInvalidElement) firstInvalidElement = nProceso;
                    isValid = false;
                }

                // Validar Seguimiento
                const segInput = document.getElementById('num_seguimiento');
                if (!validateField(segInput, 'errorSeguimiento', 'El código de seguimiento es obligatorio.')) {
                    if (!firstInvalidElement) firstInvalidElement = segInput;
                    isValid = false;
                }

                // Validar Captcha
                const captchaInput = document.getElementById('captcha');
                if (!validateField(captchaInput, 'errorCaptcha', 'Ingrese el código de seguridad de la imagen.')) {
                    if (!firstInvalidElement) firstInvalidElement = captchaInput;
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    if (firstInvalidElement) {
                        firstInvalidElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        if (typeof firstInvalidElement.focus === 'function') {
                            firstInvalidElement.focus();
                        }
                    }
                    Swal.fire({
                        title: 'Campos incompletos',
                        text: 'Por favor complete correctamente los campos señalados en rojo.',
                        icon: 'error',
                        confirmButtonText: 'Entendido',
                        confirmButtonColor: '#003f75',
                        background: '#ffffff'
                    });
                    return false;
                }

                // Deshabilitar botón y mostrar modal de espera
                btnSubmit.disabled = true;
                btnText.textContent = 'Consultando estado...';
                btnIcon.className = 'fa-solid fa-spinner fa-spin';
                modalEspera.show();
            });

        });
    </script>

</body>
</html>
