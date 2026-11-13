@extends('layouts.login_reset')

@section('title', 'Iniciar Sesión - SIRIS Cali')

<link rel="shortcut icon" href="{{ asset('img/icono.png') }}">

@section('content')
@php
use Illuminate\Support\Facades\Route;
$isResetActive = session('status') || session('success_swal') || session('error_swal') || old('_source') === 'reset';
@endphp

<meta charset="UTF-8">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css');

    :root {
        --brand-primary: #004182;
        --brand-primary-hover: #002d5b;
        --brand-navy: #001b3a;
        --brand-blue-soft: #eff6ff;
        --brand-blue-border: #bfdbfe;
        --bg-page: #f8fafc;
        --bg-card: #ffffff;
        --border-main: #e2e8f0;
        --border-focus: #004182;
        --text-heading: #0f172a;
        --text-body: #334155;
        --text-muted: #64748b;
        --color-error: #dc2626;
        --bg-error: #fef2f2;
        --border-error: #fecaca;
        --color-success: #16a34a;
        --bg-success: #f0fdf4;
        --border-success: #bbf7d0;
        --transition-base: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        --transition-slide: transform 0.38s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    html, body {
        height: 100%;
        width: 100%;
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background-color: var(--bg-page) !important;
        color: var(--text-body);
        overflow-x: hidden;
    }

    /* Anulación de márgenes por defecto del layout login_reset */
    .ftco-section {
        padding: 0 !important;
        margin: 0 !important;
    }

    .ftco-section > .container {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    /* Contenedor Fijo Centrado 2026 */
    .auth-viewport {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100vw;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px 16px;
        z-index: 9999;
        background-color: var(--bg-page);
        overflow-y: auto;
    }

    /* Tarjeta Principal Institucional (Sin Degradados) */
    .auth-card {
        width: 100%;
        max-width: 980px;
        min-height: 590px;
        background-color: var(--bg-card);
        border-radius: 20px;
        border: 1px solid var(--border-main);
        box-shadow: 0 20px 45px -15px rgba(0, 33, 71, 0.12), 0 0 1px 1px rgba(0, 33, 71, 0.05);
        display: flex;
        flex-direction: row;
        overflow: hidden;
        margin: auto;
        position: relative;
    }

    /* Columna Lateral Izquierda Institucional */
    .auth-sidebar {
        flex: 1;
        min-width: 42%;
        background-color: var(--brand-primary);
        background-image: url('/img/Palacio1.JPG');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-blend-mode: multiply;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 42px 34px;
        color: #ffffff;
    }

    /* Overlay institucional sólido */
    .auth-sidebar::before {
        content: '';
        position: absolute;
        inset: 0;
        background-color: rgba(0, 49, 98, 0.92);
        z-index: 1;
    }

    .auth-sidebar-content {
        position: relative;
        z-index: 2;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .sidebar-top {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .sidebar-brand-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #ffffff;
        margin-bottom: 22px;
    }

    .sidebar-logo {
        width: 82px;
        height: 82px;
        margin-bottom: 16px;
        filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.35));
    }

    .sidebar-title {
        font-size: 26px;
        font-weight: 700;
        letter-spacing: 1px;
        color: #ffffff;
        margin-bottom: 6px;
    }

    .sidebar-subtitle {
        font-size: 13px;
        font-weight: 500;
        color: #e0f2fe;
        line-height: 1.45;
        margin-bottom: 8px;
    }

    .sidebar-seccional {
        font-size: 12px;
        color: #bae6fd;
        font-weight: 400;
    }

    .sidebar-middle {
        margin: 28px 0;
        padding: 16px;
        background-color: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        text-align: center;
    }

    .sidebar-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #38bdf8;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .sidebar-middle p {
        font-size: 12px;
        color: #e2e8f0;
        line-height: 1.4;
    }

    .sidebar-bottom {
        text-align: center;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        padding-top: 16px;
    }

    .sidebar-motto {
        font-size: 11.5px;
        font-style: italic;
        color: #bae6fd;
        line-height: 1.4;
    }

    /* Columna Derecha de Formularios */
    .auth-main {
        flex: 1.35;
        background-color: var(--bg-card);
        padding: 38px 42px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
    }

    /* Segmented Control 2026 para Alternar entre Login y Recuperar */
    .auth-switcher {
        display: flex;
        background-color: #f1f5f9;
        border: 1px solid var(--border-main);
        border-radius: 12px;
        padding: 4px;
        margin-bottom: 24px;
        position: relative;
    }

    .auth-switcher-btn {
        flex: 1;
        padding: 9px 14px;
        border: none;
        border-radius: 9px;
        background-color: transparent;
        color: var(--text-muted);
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: var(--transition-base);
        outline: none;
        text-decoration: none;
    }

    .auth-switcher-btn:hover {
        color: var(--text-heading);
    }

    .auth-switcher-btn.active {
        background-color: var(--brand-primary);
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(0, 65, 130, 0.25);
    }

    .auth-switcher-btn:focus-visible {
        outline: 2px solid var(--brand-primary);
        outline-offset: 1px;
    }

    /* Viewport de Paneles Deslizables */
    .auth-slider-viewport {
        position: relative;
        width: 100%;
        min-height: 400px;
        overflow: hidden;
        transition: height 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .auth-pane {
        width: 100%;
        display: none;
        opacity: 0;
        transform: translateX(35px);
        transition: var(--transition-slide);
    }

    .auth-pane.active {
        display: block;
        opacity: 1;
        transform: translateX(0);
    }

    .auth-pane.slide-out-left {
        transform: translateX(-35px);
        opacity: 0;
    }

    .auth-pane.slide-out-right {
        transform: translateX(35px);
        opacity: 0;
    }

    /* Encabezados de Formulario */
    .pane-header {
        margin-bottom: 20px;
    }

    .pane-header h2 {
        font-size: 23px;
        font-weight: 700;
        color: var(--text-heading);
        margin-bottom: 6px;
        letter-spacing: -0.015em;
    }

    .pane-header p {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.45;
    }

    /* Grupos y Campos de Entrada */
    .form-group-modern {
        margin-bottom: 18px;
        position: relative;
    }

    .form-group-modern label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text-body);
        margin-bottom: 6px;
        letter-spacing: 0.2px;
    }

    .input-box {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-box-icon {
        position: absolute;
        left: 14px;
        color: var(--brand-primary);
        font-size: 15px;
        pointer-events: none;
        z-index: 2;
    }

    .form-control-2026 {
        width: 100%;
        height: 48px;
        background-color: #ffffff;
        border: 1.5px solid var(--border-main);
        border-radius: 11px;
        padding: 10px 42px 10px 42px;
        font-size: 13.5px;
        font-family: inherit;
        color: var(--text-heading);
        transition: var(--transition-base);
        outline: none;
    }

    .form-control-2026:focus {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 3px rgba(0, 65, 130, 0.12);
        background-color: #ffffff;
    }

    .form-control-2026.is-invalid {
        border-color: var(--color-error);
        background-color: #fffafa;
    }

    .form-control-2026::placeholder {
        color: #94a3b8;
        font-size: 13px;
    }

    /* Botón Mostrar/Ocultar Contraseña */
    .btn-toggle-pwd {
        position: absolute;
        right: 12px;
        background: transparent;
        border: none;
        color: var(--text-muted);
        font-size: 15px;
        cursor: pointer;
        padding: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: var(--transition-base);
        z-index: 2;
    }

    .btn-toggle-pwd:hover {
        color: var(--brand-primary);
        background-color: #f1f5f9;
    }

    /* Caja de Captcha Mews 2026 */
    .captcha-card {
        background-color: #f8fafc;
        border: 1px solid var(--border-main);
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 18px;
    }

    .captcha-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }

    .captcha-display {
        background-color: #ffffff;
        border: 1.5px solid var(--border-main);
        border-radius: 10px;
        padding: 3px 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        flex: 1;
        overflow: hidden;
    }

    .captcha-display img {
        display: block;
        width: 160px;
        max-width: 100%;
        height: 38px;
        object-fit: contain;
    }

    .btn-reload-captcha-2026 {
        background-color: #ffffff;
        border: 1.5px solid var(--border-main);
        color: var(--brand-primary);
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        cursor: pointer;
        transition: var(--transition-base);
        flex-shrink: 0;
    }

    .btn-reload-captcha-2026:hover {
        background-color: var(--brand-blue-soft);
        border-color: var(--brand-blue-border);
        color: var(--brand-primary-hover);
    }

    .input-captcha-2026 {
        text-align: center;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: none;
        padding: 10px 14px !important;
    }

    /* Mensajes de Error en Línea */
    .form-error-inline {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--color-error);
        font-size: 11.5px;
        font-weight: 500;
        margin-top: 5px;
    }

    /* Callout Informativo para Recuperación */
    .info-callout {
        background-color: var(--brand-blue-soft);
        border: 1px solid var(--brand-blue-border);
        border-radius: 10px;
        padding: 10px 14px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 18px;
    }

    .info-callout i {
        color: var(--brand-primary);
        font-size: 16px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .info-callout p {
        font-size: 12px;
        color: var(--brand-primary-hover);
        line-height: 1.45;
        margin: 0;
    }

    /* Fila de Acciones / Recordar / Olvido */
    .login-options-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .remember-check {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        user-select: none;
    }

    .remember-check input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--brand-primary);
        cursor: pointer;
    }

    .remember-check span {
        font-size: 12.5px;
        color: var(--text-body);
        font-weight: 500;
    }

    .btn-forgot-trigger {
        background: none;
        border: none;
        color: var(--brand-primary);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        padding: 0;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: var(--transition-base);
    }

    .btn-forgot-trigger:hover {
        color: var(--brand-primary-hover);
        text-decoration: underline;
    }

    /* Botón Principal de Envío (Sin Degradados) */
    .btn-auth-primary {
        width: 100%;
        height: 48px;
        background-color: var(--brand-primary);
        border: 1px solid var(--brand-primary);
        color: #ffffff;
        border-radius: 11px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.3px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: var(--transition-base);
        box-shadow: 0 4px 12px rgba(0, 65, 130, 0.2);
    }

    .btn-auth-primary:hover {
        background-color: var(--brand-primary-hover);
        border-color: var(--brand-primary-hover);
        box-shadow: 0 6px 16px rgba(0, 65, 130, 0.3);
        transform: translateY(-1px);
    }

    .btn-auth-primary:active {
        transform: translateY(0);
        box-shadow: 0 2px 6px rgba(0, 65, 130, 0.2);
    }

    .btn-auth-primary:disabled {
        opacity: 0.75;
        cursor: not-allowed;
        transform: none;
    }

    /* Botón Secundario de Retorno */
    .btn-auth-secondary {
        width: 100%;
        height: 44px;
        background-color: #ffffff;
        border: 1.5px solid var(--border-main);
        color: var(--text-body);
        border-radius: 11px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: var(--transition-base);
        margin-top: 12px;
    }

    .btn-auth-secondary:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
        color: var(--text-heading);
    }

    /* Pie de Página de la Tarjeta */
    .auth-footer {
        margin-top: 22px;
        padding-top: 16px;
        border-top: 1px solid var(--border-main);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .link-portal {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--text-muted);
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        transition: var(--transition-base);
    }

    .link-portal:hover {
        color: var(--brand-primary);
        text-decoration: none;
    }

    .security-notice {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 500;
    }

    /* Responsividad Móvil */
    @media (max-width: 860px) {
        .auth-viewport {
            position: relative;
            height: auto;
            min-height: 100vh;
            padding: 16px 12px;
        }

        .auth-card {
            flex-direction: column;
            max-width: 480px;
            border-radius: 16px;
            min-height: auto;
        }

        .auth-sidebar {
            min-height: auto;
            padding: 28px 22px;
        }

        .sidebar-logo {
            width: 58px;
            height: 58px;
            margin-bottom: 10px;
        }

        .sidebar-title {
            font-size: 21px;
        }

        .sidebar-middle,
        .sidebar-bottom {
            display: none;
        }

        .auth-main {
            padding: 28px 20px;
        }

        .auth-slider-viewport {
            min-height: auto;
        }

        .auth-footer {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
    }
</style>

<div class="auth-viewport">
    <div class="auth-card">
        <!-- Columna Izquierda Institucional (Solid Blue Overlay) -->
        <aside class="auth-sidebar" aria-label="Información institucional de la entidad">
            <div class="auth-sidebar-content">
                <div class="sidebar-top">
                    <div class="sidebar-brand-pill">
                        <i class="fas fa-landmark"></i> Rama Judicial de Colombia
                    </div>
                    <img src="{{ asset('img/icono.png') }}" alt="Escudo Rama Judicial" class="sidebar-logo">
                    <div class="sidebar-title">SIRIS CALI</div>
                    <div class="sidebar-subtitle">Sistema Integrado de Radicación e Información de Solicitudes</div>
                    <div class="sidebar-seccional">Dirección Seccional de Administración Judicial • Cali</div>
                </div>

                <div class="sidebar-middle">
                    <div class="sidebar-badge">
                        <i class="fas fa-shield-alt"></i> Portal Oficial Seguro
                    </div>
                    <p>Acceso autenticado y restringido para servidores judiciales, despachos y usuarios autorizados.</p>
                </div>

                <div class="sidebar-bottom">
                    <div class="sidebar-motto">
                        "Fortaleciendo la justicia, promoviendo el bienestar de todos"
                    </div>
                </div>
            </div>
        </aside>

        <!-- Columna Derecha Formularios Interactivos con Transición 2026 -->
        <main class="auth-main">
            <!-- Selector de Modo (Pills) -->
            <div class="auth-switcher" role="tablist" aria-label="Cambio de formulario">
                <button type="button" 
                        class="auth-switcher-btn {{ !$isResetActive ? 'active' : '' }}" 
                        id="tabLogin" 
                        role="tab" 
                        aria-selected="{{ !$isResetActive ? 'true' : 'false' }}" 
                        aria-controls="paneLogin">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Iniciar Sesión</span>
                </button>
                <button type="button" 
                        class="auth-switcher-btn {{ $isResetActive ? 'active' : '' }}" 
                        id="tabReset" 
                        role="tab" 
                        aria-selected="{{ $isResetActive ? 'true' : 'false' }}" 
                        aria-controls="paneReset">
                    <i class="fas fa-key"></i>
                    <span>Recuperar Contraseña</span>
                </button>
            </div>

            <!-- Contenedor Deslizable de Formularios -->
            <div class="auth-slider-viewport" id="authSliderViewport">
                
                <!-- PANE 1: FORMULARIO DE INICIO DE SESIÓN -->
                <div class="auth-pane {{ !$isResetActive ? 'active' : '' }}" id="paneLogin" role="tabpanel" aria-labelledby="tabLogin">
                    <div class="pane-header">
                        <h2>Iniciar Sesión</h2>
                        <p>Ingrese sus credenciales autorizadas para acceder a la plataforma SIRIS Cali.</p>
                    </div>

                    <form id="formLogin" method="POST" action="{{ route('login', [], false) }}" novalidate>
                        @csrf

                        <!-- Correo Electrónico -->
                        <div class="form-group-modern">
                            <label for="email">
                                Correo Electrónico Institucional:
                            </label>
                            <div class="input-box">
                                <i class="fas fa-envelope input-box-icon"></i>
                                <input id="email" 
                                       type="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="ejemplo@cendoj.ramajudicial.gov.co" 
                                       class="form-control-2026 @if(!$isResetActive && $errors->has('email')) is-invalid @endif" 
                                       required 
                                       autocomplete="email" 
                                       inputmode="email"
                                       autocapitalize="none"
                                       autocorrect="off"
                                       spellcheck="false"
                                       @if(!$isResetActive) autofocus @endif>
                            </div>

                            @if (!$isResetActive && $errors->has('email'))
                                <div class="form-error-inline">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $errors->first('email') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Contraseña -->
                        <div class="form-group-modern">
                            <label for="password">
                                Contraseña de Acceso:
                            </label>
                            <div class="input-box">
                                <i class="fas fa-lock input-box-icon"></i>
                                <input id="password" 
                                       type="password" 
                                       name="password" 
                                       placeholder="Ingrese su contraseña" 
                                       class="form-control-2026 @if(!$isResetActive && $errors->has('password')) is-invalid @endif" 
                                       required 
                                       autocomplete="current-password">
                                <button type="button" 
                                        class="btn-toggle-pwd" 
                                        id="togglePassword" 
                                        title="Mostrar u ocultar contraseña" 
                                        aria-label="Mostrar contraseña">
                                    <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>

                            @if (!$isResetActive && $errors->has('password'))
                                <div class="form-error-inline">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $errors->first('password') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Captcha Mews Seguro -->
                        <div class="captcha-card">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: var(--text-body); margin-bottom: 8px;">
                                <i class="fas fa-shield-alt" style="color: var(--brand-primary); margin-right: 4px;"></i>
                                Código de Verificación de Seguridad:
                            </label>

                            <div class="captcha-row">
                                <div class="captcha-display" title="Código captcha">
                                    <span class="captcha-img-span">
                                        @if(!empty($captchaImage))
                                            <img src="{{ $captchaImage }}" alt="Código de verificación Captcha">
                                        @else
                                            {!! captcha_img('default') !!}
                                        @endif
                                    </span>
                                </div>
                                <button type="button" 
                                        class="btn-reload-captcha-2026 btn-reload-trigger" 
                                        id="reloadCaptcha" 
                                        title="Generar nuevo código de verificación"
                                        aria-label="Actualizar código captcha">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>

                            <input id="captcha" 
                                   type="text" 
                                   name="captcha" 
                                   placeholder="Digite el código aquí" 
                                   class="form-control-2026 input-captcha-2026 @if(!$isResetActive && $errors->has('captcha')) is-invalid @endif" 
                                   required 
                                   autocomplete="off"
                                   autocapitalize="none"
                                   autocorrect="off"
                                   spellcheck="false"
                                   maxlength="10">

                            @if (!$isResetActive && $errors->has('captcha'))
                                <div class="form-error-inline">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $errors->first('captcha') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Fila de Opciones: Recordar Sesión & Olvido -->
                        <div class="login-options-row">
                            <label class="remember-check" for="remember">
                                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <span>Recordar mi sesión</span>
                            </label>

                            <button type="button" class="btn-forgot-trigger" id="btnForgotTrigger">
                                <i class="fas fa-key"></i>
                                <span>¿Olvidó su contraseña?</span>
                            </button>
                        </div>

                        <!-- Botón Iniciar Sesión -->
                        <button type="submit" id="btnSubmitLogin" class="btn-auth-primary">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Iniciar Sesión</span>
                        </button>
                    </form>
                </div>

                <!-- PANE 2: FORMULARIO DE RECUPERACIÓN DE CONTRASEÑA -->
                <div class="auth-pane {{ $isResetActive ? 'active' : '' }}" id="paneReset" role="tabpanel" aria-labelledby="tabReset">
                    <div class="pane-header">
                        <h2>Restablecer Contraseña</h2>
                        <p>Ingrese su correo electrónico institucional. Le enviaremos un enlace seguro para restablecer su clave.</p>
                    </div>

                    <div class="info-callout">
                        <i class="fas fa-info-circle"></i>
                        <p>Si la cuenta se encuentra registrada y activa, se enviará de inmediato un enlace seguro con vigencia temporal a su buzón institucional.</p>
                    </div>

                    <form id="formResetPassword" method="POST" action="{{ route('password.email', [], false) }}" novalidate>
                        @csrf
                        <input type="hidden" name="_source" value="reset">

                        <!-- Correo Electrónico para Recuperación -->
                        <div class="form-group-modern">
                            <label for="reset_email">
                                Correo Electrónico Institucional:
                            </label>
                            <div class="input-box">
                                <i class="fas fa-envelope input-box-icon"></i>
                                <input id="reset_email" 
                                       type="email" 
                                       name="email" 
                                       value="{{ $isResetActive ? old('email') : '' }}" 
                                       placeholder="ejemplo@cendoj.ramajudicial.gov.co" 
                                       class="form-control-2026 @if($isResetActive && $errors->has('email')) is-invalid @endif" 
                                       required 
                                       autocomplete="email" 
                                       inputmode="email"
                                       autocapitalize="none"
                                       autocorrect="off"
                                       spellcheck="false"
                                       @if($isResetActive) autofocus @endif>
                            </div>

                            @if ($isResetActive && $errors->has('email'))
                                <div class="form-error-inline">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $errors->first('email') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Captcha Mews Sincronizado -->
                        <div class="captcha-card">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: var(--text-body); margin-bottom: 8px;">
                                <i class="fas fa-shield-alt" style="color: var(--brand-primary); margin-right: 4px;"></i>
                                Código de Verificación de Seguridad:
                            </label>

                            <div class="captcha-row">
                                <div class="captcha-display" title="Código captcha">
                                    <span class="captcha-img-span">
                                        @if(!empty($captchaImage))
                                            <img src="{{ $captchaImage }}" alt="Código de verificación Captcha">
                                        @else
                                            {!! captcha_img('default') !!}
                                        @endif
                                    </span>
                                </div>
                                <button type="button" 
                                        class="btn-reload-captcha-2026 btn-reload-trigger" 
                                        id="reloadCaptchaReset" 
                                        title="Generar nuevo código de verificación"
                                        aria-label="Actualizar código captcha">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>

                            <input id="reset_captcha" 
                                   type="text" 
                                   name="captcha" 
                                   placeholder="Digite el código aquí" 
                                   class="form-control-2026 input-captcha-2026 @if($isResetActive && $errors->has('captcha')) is-invalid @endif" 
                                   required 
                                   autocomplete="off"
                                   autocapitalize="none"
                                   autocorrect="off"
                                   spellcheck="false"
                                   maxlength="10">

                            @if ($isResetActive && $errors->has('captcha'))
                                <div class="form-error-inline">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>{{ $errors->first('captcha') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Botón Enviar Enlace -->
                        <button type="submit" id="btnSubmitReset" class="btn-auth-primary">
                            <i class="fas fa-paper-plane"></i>
                            <span>Enviar Enlace de Recuperación</span>
                        </button>

                        <!-- Botón Retorno a Login -->
                        <button type="button" class="btn-auth-secondary" id="btnBackToLogin">
                            <i class="fas fa-arrow-left"></i>
                            <span>Regresar al Inicio de Sesión</span>
                        </button>
                    </form>
                </div>

            </div>

            <!-- Pie de Tarjeta Institucional -->
            <footer class="auth-footer">
                <a href="{{ url('/') }}" class="link-portal">
                    <i class="fas fa-home"></i>
                    <span>Ir al Portal Principal</span>
                </a>
                <div class="security-notice">
                    <i class="fas fa-lock" style="color: var(--brand-primary);"></i>
                    <span>Conexión Segura SSL/TLS</span>
                </div>
            </footer>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    (function () {
        'use strict';

        // Elementos de la interfaz
        var tabLogin = document.getElementById('tabLogin');
        var tabReset = document.getElementById('tabReset');
        var paneLogin = document.getElementById('paneLogin');
        var paneReset = document.getElementById('paneReset');
        var btnForgotTrigger = document.getElementById('btnForgotTrigger');
        var btnBackToLogin = document.getElementById('btnBackToLogin');
        var togglePassword = document.getElementById('togglePassword');
        var passwordInput = document.getElementById('password');
        var togglePasswordIcon = document.getElementById('togglePasswordIcon');
        var formLogin = document.getElementById('formLogin');
        var btnSubmitLogin = document.getElementById('btnSubmitLogin');
        var formResetPassword = document.getElementById('formResetPassword');
        var btnSubmitReset = document.getElementById('btnSubmitReset');
        var reloadButtons = document.querySelectorAll('.btn-reload-trigger');

        var isAnimating = false;

        /**
         * Transición fluida 2026 entre paneles con efectos de deslizamiento y fade
         */
        function switchPane(targetPane, updateHistory) {
            if (isAnimating) return;
            var isGoingToReset = (targetPane === 'reset');
            var currentPane = isGoingToReset ? paneLogin : paneReset;
            var nextPane = isGoingToReset ? paneReset : paneLogin;

            if (nextPane.classList.contains('active')) return;

            isAnimating = true;

            // 1. Actualizar pestañas superiores (Pills)
            if (isGoingToReset) {
                tabLogin.classList.remove('active');
                tabLogin.setAttribute('aria-selected', 'false');
                tabReset.classList.add('active');
                tabReset.setAttribute('aria-selected', 'true');
            } else {
                tabReset.classList.remove('active');
                tabReset.setAttribute('aria-selected', 'false');
                tabLogin.classList.add('active');
                tabLogin.setAttribute('aria-selected', 'true');
            }

            // 2. Transición y efectos de salida del panel actual
            currentPane.classList.add(isGoingToReset ? 'slide-out-left' : 'slide-out-right');
            currentPane.style.opacity = '0';

            setTimeout(function () {
                currentPane.classList.remove('active', 'slide-out-left', 'slide-out-right');
                currentPane.style.display = 'none';
                currentPane.style.opacity = '';

                // 3. Preparar e introducir el siguiente panel
                nextPane.style.display = 'block';
                nextPane.style.transform = isGoingToReset ? 'translateX(35px)' : 'translateX(-35px)';
                nextPane.style.opacity = '0';

                // Forzar reflujo del navegador para animación limpia
                void nextPane.offsetWidth;

                nextPane.classList.add('active');
                nextPane.style.transform = 'translateX(0)';
                nextPane.style.opacity = '1';

                setTimeout(function () {
                    nextPane.style.transform = '';
                    nextPane.style.opacity = '';
                    isAnimating = false;

                    // Enfoque accesible en el primer campo
                    if (isGoingToReset) {
                        var resetEmail = document.getElementById('reset_email');
                        if (resetEmail) resetEmail.focus();
                    } else {
                        var loginEmail = document.getElementById('email');
                        if (loginEmail) loginEmail.focus();
                    }
                }, 380);
            }, 250);

            // 4. Actualizar Hash en la URL de manera limpia sin recargar
            if (updateHistory !== false && window.history && window.history.replaceState) {
                var newHash = isGoingToReset ? '#recuperar' : '#login';
                window.history.replaceState(null, document.title, window.location.pathname + window.location.search + newHash);
            }
        }

        // Eventos de botones para alternar formularios
        if (tabLogin) {
            tabLogin.addEventListener('click', function () { switchPane('login'); });
        }
        if (tabReset) {
            tabReset.addEventListener('click', function () { switchPane('reset'); });
        }
        if (btnForgotTrigger) {
            btnForgotTrigger.addEventListener('click', function () { switchPane('reset'); });
        }
        if (btnBackToLogin) {
            btnBackToLogin.addEventListener('click', function () { switchPane('login'); });
        }

        // Manejo de historial / Hash de navegación directa (#recuperar o #login)
        window.addEventListener('hashchange', function () {
            var hash = window.location.hash.toLowerCase();
            if (hash === '#recuperar' || hash === '#reset' || hash === '#password') {
                switchPane('reset', false);
            } else if (hash === '#login') {
                switchPane('login', false);
            }
        });

        // Verificación inicial del Hash al cargar la página
        if (window.location.hash) {
            var initialHash = window.location.hash.toLowerCase();
            if (initialHash === '#recuperar' || initialHash === '#reset' || initialHash === '#password') {
                if (!paneReset.classList.contains('active')) {
                    switchPane('reset', false);
                }
            }
        }

        // Mostrar / Ocultar Contraseña con botón ojo
        if (togglePassword && passwordInput && togglePasswordIcon) {
            togglePassword.addEventListener('click', function () {
                var isPassword = passwordInput.getAttribute('type') === 'password';
                if (isPassword) {
                    passwordInput.setAttribute('type', 'text');
                    togglePasswordIcon.classList.remove('fa-eye');
                    togglePasswordIcon.classList.add('fa-eye-slash');
                    togglePassword.setAttribute('aria-label', 'Ocultar contraseña');
                } else {
                    passwordInput.setAttribute('type', 'password');
                    togglePasswordIcon.classList.remove('fa-eye-slash');
                    togglePasswordIcon.classList.add('fa-eye');
                    togglePassword.setAttribute('aria-label', 'Mostrar contraseña');
                }
            });
        }

        /**
         * Recarga sincronizada de Captcha Mews para ambos formularios
         */
        reloadButtons.forEach(function (button) {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                var icons = document.querySelectorAll('.btn-reload-trigger i');
                icons.forEach(function (icon) { icon.classList.add('fa-spin'); });

                fetch('{{ route("reload.captcha", [], false) }}', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data && data.captcha) {
                        var spans = document.querySelectorAll('.captcha-img-span');
                        spans.forEach(function (span) {
                            if (data.captcha.indexOf('<img') !== -1) {
                                span.innerHTML = data.captcha;
                            } else {
                                span.innerHTML = '<img src="' + data.captcha + '" alt="Código de verificación Captcha">';
                            }
                        });

                        // Limpiar campos de captcha activos
                        var c1 = document.getElementById('captcha');
                        var c2 = document.getElementById('reset_captcha');
                        if (c1) c1.value = '';
                        if (c2) c2.value = '';
                    }
                })
                .catch(function () {
                    var spans = document.querySelectorAll('.captcha-img-span img');
                    spans.forEach(function (img) {
                        img.src = '{{ captcha_src("default") }}?' + Math.random();
                    });
                })
                .finally(function () {
                    setTimeout(function () {
                        icons.forEach(function (icon) { icon.classList.remove('fa-spin'); });
                    }, 350);
                });
            });
        });

        // Prevención de doble envío y feedback visual en Login
        if (formLogin && btnSubmitLogin) {
            formLogin.addEventListener('submit', function (e) {
                if (btnSubmitLogin.dataset.submitting === 'true') {
                    e.preventDefault();
                    return false;
                }
                btnSubmitLogin.dataset.submitting = 'true';
                btnSubmitLogin.disabled = true;
                btnSubmitLogin.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Verificando credenciales...</span>';

                // Temporizador de seguridad de 12s para restablecer botón si hay demora en red
                setTimeout(function () {
                    btnSubmitLogin.disabled = false;
                    btnSubmitLogin.dataset.submitting = 'false';
                    btnSubmitLogin.innerHTML = '<i class="fas fa-sign-in-alt"></i> <span>Iniciar Sesión</span>';
                }, 12000);
            });
        }

        // Prevención de doble envío y feedback en Recuperar Contraseña
        if (formResetPassword && btnSubmitReset) {
            formResetPassword.addEventListener('submit', function () {
                btnSubmitReset.disabled = true;
                btnSubmitReset.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Enviando enlace seguro...</span>';

                Swal.fire({
                    title: 'Procesando solicitud...',
                    text: 'Enviando el enlace de recuperación a su buzón institucional. Por favor espere.',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: function () {
                        Swal.showLoading();
                    }
                });

                setTimeout(function () {
                    btnSubmitReset.disabled = false;
                    btnSubmitReset.innerHTML = '<i class="fas fa-paper-plane"></i> <span>Enviar Enlace de Recuperación</span>';
                }, 14000);
            });
        }

        // Manejo de BFCache (Safari iOS y Chrome Android)
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            } else {
                if (btnSubmitLogin) {
                    btnSubmitLogin.disabled = false;
                    btnSubmitLogin.dataset.submitting = 'false';
                    btnSubmitLogin.innerHTML = '<i class="fas fa-sign-in-alt"></i> <span>Iniciar Sesión</span>';
                }
                if (btnSubmitReset) {
                    btnSubmitReset.disabled = false;
                    btnSubmitReset.innerHTML = '<i class="fas fa-paper-plane"></i> <span>Enviar Enlace de Recuperación</span>';
                }
            }
        });

    })();
</script>

<!-- Notificaciones SweetAlert2 para Resultados de Autenticación y Recuperación -->
@if(session('success_swal') || session('status'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: '¡Correo Enviado con Éxito!',
                html: `
                    <div style="font-size: 14px; color: #1e293b; line-height: 1.6; text-align: center; padding: 5px 0;">
                        <p style="margin-bottom: 12px; font-weight: 600; color: #004182;">
                            {{ session('success_swal') ?? session('status') }}
                        </p>
                        <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 12px 14px; font-size: 13px; color: #166534; display: flex; align-items: center; justify-content: center; gap: 8px; text-align: left;">
                            <i class="fas fa-check-circle" style="color: #16a34a; font-size: 18px; flex-shrink: 0;"></i>
                            <span>Hemos enviado las instrucciones para restablecer su contraseña. Revise su bandeja de entrada o la carpeta de spam.</span>
                        </div>
                    </div>
                `,
                confirmButtonText: '<i class="fas fa-sign-in-alt" style="margin-right: 6px;"></i> Iniciar Sesión',
                confirmButtonColor: '#004182',
                showCancelButton: true,
                cancelButtonText: 'Permanecer aquí',
                cancelButtonColor: '#64748b'
            }).then(function (result) {
                if (result.isConfirmed) {
                    var tabLogin = document.getElementById('tabLogin');
                    if (tabLogin) tabLogin.click();
                }
            });
        });
    </script>
@endif

@if(session('error_swal'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'warning',
                title: 'Límite de Intentos Excedido',
                text: "{{ session('error_swal') }}",
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#004182'
            });
        });
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Acceso Denegado',
                text: "{{ session('error') }}",
                confirmButtonColor: '#004182'
            });
        });
    </script>
@endif

@if(session('warning') || session('message'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'warning',
                title: 'Sesión Finalizada por Inactividad',
                text: {!! json_encode(session('warning') ?? session('message')) !!},
                confirmButtonText: '<i class="fas fa-sign-in-alt" style="margin-right: 6px;"></i> Iniciar Sesión',
                confirmButtonColor: '#004182'
            });
        });
    </script>
@endif

@endsection
