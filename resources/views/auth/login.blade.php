@extends('layouts.login_reset')

@section('title', 'Iniciar Sesión - SIRIS Cali')

<link rel="shortcut icon" href="{{ asset('img/icono.png') }}">

@section('content')
@php
use Illuminate\Support\Facades\Route;
@endphp

<meta charset="UTF-8">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css');

    :root {
        --primary-blue: #004182;
        --primary-dark: #003162;
        --primary-navy: #002147;
        --border-color: #cbd5e1;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --bg-page: #f1f5f9;
        --neu-shadow-dark: #cbd5e1;
        --neu-shadow-light: #ffffff;
        --transition: all 0.25s ease;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    html, body {
        height: 100%;
        width: 100%;
        font-family: 'Poppins', sans-serif;
        background-color: var(--bg-page) !important;
        overflow-x: hidden;
    }

    /* Anular el padding por defecto del layout login_reset */
    .ftco-section {
        padding: 0 !important;
        margin: 0 !important;
    }

    .ftco-section > .container {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .fixed-container {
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
        padding: 20px 15px;
        z-index: 9999;
        background-color: var(--bg-page);
        overflow-y: auto;
    }

    /* Tarjeta Principal Neumórfica */
    .login-box {
        width: 100%;
        max-width: 940px;
        min-height: 560px;
        background: var(--bg-page);
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.7);
        box-shadow: 14px 14px 30px var(--neu-shadow-dark), 
                    -14px -14px 30px var(--neu-shadow-light);
        display: flex;
        flex-direction: row;
        transition: var(--transition);
        margin: auto;
    }

    .login-box:hover {
        box-shadow: 16px 16px 36px var(--neu-shadow-dark), 
                    -16px -16px 36px var(--neu-shadow-light);
    }

    /* Columna Izquierda Institucional */
    .login-image {
        flex: 1;
        min-width: 42%;
        background-image: url('/img/opcion_2.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px 25px;
    }

    .login-image::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 49, 98, 0.90);
        z-index: 1;
    }

    .image-content {
        position: relative;
        z-index: 2;
        color: #ffffff;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .image-logo {
        width: 75px;
        height: 75px;
        margin-bottom: 18px;
        filter: drop-shadow(4px 4px 10px rgba(0, 0, 0, 0.35));
    }

    .image-title {
        font-size: 24px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 6px;
        color: #ffffff;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
    }

    .image-subtitle {
        font-size: 13px;
        font-weight: 500;
        color: #e0f2fe;
        margin-bottom: 20px;
        line-height: 1.4;
    }

    .image-badge {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 4px 4px 10px rgba(0, 20, 50, 0.3), inset 1px 1px 2px rgba(255, 255, 255, 0.25);
        border-radius: 20px;
        padding: 7px 18px;
        font-size: 12px;
        font-weight: 600;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .image-motto {
        margin-top: 25px;
        font-size: 12px;
        font-style: italic;
        color: #bae6fd;
        max-width: 280px;
        line-height: 1.4;
    }

    /* Columna Derecha Formulario Neumórfico */
    .login-form {
        flex: 1.35;
        padding: 40px 38px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background-color: var(--bg-page);
    }

    /* Badge Header con Extrusión Suave */
    .badge-pill-header {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: var(--bg-page);
        color: var(--primary-blue);
        border: 1px solid rgba(255, 255, 255, 0.8);
        box-shadow: 3px 3px 6px var(--neu-shadow-dark), 
                    -3px -3px 6px var(--neu-shadow-light);
        border-radius: 30px;
        padding: 6px 16px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 12px;
        align-self: flex-start;
    }

    .form-header h2 {
        font-size: 24px;
        font-weight: 700;
        color: var(--primary-dark);
        margin-bottom: 6px;
        letter-spacing: -0.01em;
    }

    .form-header p {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.4;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 18px;
        position: relative;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 6px;
    }

    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon {
        position: absolute;
        left: 15px;
        color: var(--primary-blue);
        font-size: 16px;
        pointer-events: none;
        z-index: 2;
    }

    /* Campo de Entrada Neumórfico Hendido (Inset/Recessed) */
    .form-control-modern {
        width: 100%;
        height: 48px;
        border-radius: 12px;
        border: 1px solid rgba(203, 213, 225, 0.4);
        padding: 10px 14px 10px 44px;
        font-size: 14px;
        color: var(--text-main);
        background-color: var(--bg-page);
        box-shadow: inset 4px 4px 8px var(--neu-shadow-dark), 
                    inset -4px -4px 8px var(--neu-shadow-light);
        transition: var(--transition);
        outline: none;
    }

    .form-control-modern:focus {
        border-color: var(--primary-blue);
        box-shadow: inset 4px 4px 8px #cbd5e1, 
                    inset -4px -4px 8px #ffffff, 
                    0 0 0 2px rgba(0, 65, 130, 0.2);
    }

    .form-control-modern::placeholder {
        color: #94a3b8;
    }

    /* Contenedor reCAPTCHA Neumórfico */
    .recaptcha-wrapper {
        margin: 16px 0;
        display: flex;
        justify-content: center;
        padding: 8px;
        background-color: var(--bg-page);
        border-radius: 12px;
        box-shadow: inset 2px 2px 5px var(--neu-shadow-dark), 
                    inset -2px -2px 5px var(--neu-shadow-light);
        border: 1px solid rgba(255, 255, 255, 0.7);
    }

    /* Botón Principal Neumórfico Extruido */
    .btn-submit {
        background-color: var(--primary-blue);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #ffffff;
        height: 50px;
        padding: 12px 22px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: var(--transition);
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 6px 6px 14px rgba(0, 65, 130, 0.35), 
                    -5px -5px 12px var(--neu-shadow-light);
        letter-spacing: 0.5px;
    }

    .btn-submit:hover {
        background-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 8px 8px 18px rgba(0, 65, 130, 0.45), 
                    -6px -6px 14px var(--neu-shadow-light);
    }

    .btn-submit:active {
        transform: translateY(1px);
        box-shadow: inset 3px 3px 6px rgba(0, 33, 71, 0.6), 
                    inset -3px -3px 6px rgba(255, 255, 255, 0.15);
    }

    .btn-submit:disabled {
        opacity: 0.75;
        cursor: not-allowed;
        transform: none;
    }

    /* Enlaces y Acciones Inferiores */
    .auth-actions-box {
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        border-top: 1px solid rgba(203, 213, 225, 0.5);
        padding-top: 16px;
    }

    .action-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn-link-neu {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--primary-blue);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 10px;
        background-color: var(--bg-page);
        border: 1px solid rgba(255, 255, 255, 0.8);
        box-shadow: 3px 3px 6px var(--neu-shadow-dark), 
                    -3px -3px 6px var(--neu-shadow-light);
        transition: var(--transition);
    }

    .btn-link-neu:hover {
        color: var(--primary-dark);
        box-shadow: inset 2px 2px 4px var(--neu-shadow-dark), 
                    inset -2px -2px 4px var(--neu-shadow-light);
        text-decoration: none;
    }

    .btn-portal-neu {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--text-muted);
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 8px;
        transition: var(--transition);
    }

    .btn-portal-neu:hover {
        color: var(--primary-dark);
        text-decoration: none;
    }

    /* Alerta de Error Neumórfica Hendida */
    .alert-error-box {
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12px;
        font-weight: 500;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
        box-shadow: inset 2px 2px 5px #fecaca, 
                    inset -2px -2px 5px #ffffff;
    }

    /* Responsividad */
    @media (max-width: 768px) {
        .fixed-container {
            position: relative;
            height: auto;
            min-height: 100vh;
            padding: 15px;
        }

        .login-box {
            flex-direction: column;
            max-width: 480px;
            border-radius: 20px;
        }

        .login-image {
            min-height: 180px;
            padding: 25px 20px;
        }

        .image-logo {
            width: 50px;
            height: 50px;
            margin-bottom: 10px;
        }

        .image-title {
            font-size: 20px;
        }

        .image-motto {
            display: none;
        }

        .login-form {
            padding: 30px 20px;
        }

        .action-row {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .btn-link-neu, .btn-portal-neu {
            justify-content: center;
        }
    }
</style>

<div class="fixed-container">
    <div class="login-box">
        <!-- Columna Izquierda Institucional -->
        <div class="login-image">
            <div class="image-content">
                <img src="{{ asset('img/icono.png') }}" alt="Rama Judicial" class="image-logo">
                <div class="image-title">SIRIS CALI</div>
                <div class="image-subtitle">Dirección Seccional de Administración Judicial<br>Cali &bull; Valle del Cauca</div>
                <div class="image-badge">
                    <i class="fas fa-shield-alt"></i> Portal Oficial Seguro
                </div>
                <div class="image-motto">
                    "Fortaleciendo la justicia, promoviendo el bienestar de todos"
                </div>
            </div>
        </div>

        <!-- Columna Derecha Formulario Neumórfico -->
        <div class="login-form">
            <div class="badge-pill-header">
                <i class="fas fa-user-lock"></i> Autenticación de Usuario
            </div>

            <div class="form-header">
                <h2>Iniciar Sesión</h2>
                <p>Ingrese sus credenciales autorizadas para acceder a la plataforma SIRIS Cali.</p>
            </div>

            <form id="formLogin" class="form-horizontal" method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Campo Correo Electrónico -->
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope" style="color: var(--primary-blue); margin-right: 4px;"></i>
                        Correo Electrónico Institucional:
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               placeholder="ejemplo@cendoj.ramajudicial.gov.co" 
                               class="form-control-modern @error('email') is-invalid @enderror" 
                               required 
                               autocomplete="email" 
                               inputmode="email"
                               autocapitalize="none"
                               autocorrect="off"
                               spellcheck="false"
                               autofocus>
                    </div>

                    @if ($errors->has('email'))
                        <div class="alert-error-box">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $errors->first('email') }}</span>
                        </div>
                    @endif
                </div>

                <!-- Campo Contraseña -->
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock" style="color: var(--primary-blue); margin-right: 4px;"></i>
                        Contraseña de Acceso:
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               placeholder="Ingrese su contraseña" 
                               class="form-control-modern @error('password') is-invalid @enderror" 
                               required 
                               autocomplete="current-password">
                    </div>

                    @if ($errors->has('password'))
                        <div class="alert-error-box">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $errors->first('password') }}</span>
                        </div>
                    @endif
                </div>

                <!-- Control de Seguridad (Captcha Mews) -->
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="captcha">
                        <i class="fas fa-shield-alt" style="color: var(--primary-blue); margin-right: 4px;"></i>
                        Código de Verificación de Seguridad:
                    </label>

                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 10px;">
                        <div class="captcha-img-box" style="border-radius: 12px; overflow: hidden; box-shadow: 4px 4px 10px var(--neu-shadow-dark), -4px -4px 10px var(--neu-shadow-light); display: inline-flex; border: 1px solid rgba(255, 255, 255, 0.8); background: #ffffff;">
                            <span class="captcha-img-span">
                                @if(!empty($captchaImage))
                                    <img src="{{ $captchaImage }}" alt="Código de verificación Captcha" style="display: block; width: 160px; height: 44px; object-fit: contain;">
                                @else
                                    {!! captcha_img('default') !!}
                                @endif
                            </span>
                        </div>
                        <button type="button" 
                                class="btn-reload-captcha" 
                                id="reloadCaptcha" 
                                title="Cambiar código de verificación"
                                style="background: var(--bg-page); border: 1px solid rgba(255, 255, 255, 0.8); color: var(--primary-blue); width: 44px; height: 44px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; cursor: pointer; box-shadow: 4px 4px 10px var(--neu-shadow-dark), -4px -4px 10px var(--neu-shadow-light); transition: var(--transition);">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>

                    <div class="input-wrapper">
                        <i class="fas fa-key input-icon"></i>
                        <input id="captcha" 
                               type="text" 
                               name="captcha" 
                               placeholder="Ingrese el código de la imagen" 
                               class="form-control-modern @error('captcha') is-invalid @enderror" 
                               required 
                               autocomplete="off"
                               autocapitalize="characters"
                               autocorrect="off"
                               spellcheck="false"
                               maxlength="10"
                               style="text-align: center; font-weight: 700; letter-spacing: 2px;">
                    </div>

                    @if ($errors->has('captcha'))
                        <div class="alert-error-box">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $errors->first('captcha') }}</span>
                        </div>
                    @endif
                </div>

                <!-- Botón Iniciar Sesión -->
                <div class="form-group" style="margin-top: 15px; margin-bottom: 5px;">
                    <button type="submit" id="btnSubmitLogin" class="btn-submit">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Iniciar Sesión</span>
                    </button>
                </div>

                <!-- Enlaces Inferiores -->
                <div class="auth-actions-box">
                    <div class="action-row">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="btn-link-neu">
                                <i class="fas fa-key"></i>
                                <span>¿Olvidó su contraseña?</span>
                            </a>
                        @endif

                        <a href="{{ url('/') }}" class="btn-portal-neu">
                            <i class="fas fa-home"></i>
                            <span>Ir al Portal Principal</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Manejo de BFCache (Safari iOS y Chrome Android) y Recarga de Captcha -->
<script>
    // Recuperación de página desde BFCache (navegación móvil hacia atrás/adelante)
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            // Recargar para obtener tokens CSRF y Captcha frescos
            window.location.reload();
        } else {
            var btn = document.getElementById('btnSubmitLogin');
            if (btn) {
                btn.disabled = false;
                btn.dataset.submitting = 'false';
                btn.innerHTML = '<i class="fas fa-sign-in-alt"></i> <span>Iniciar Sesión</span>';
            }
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        // 1. Recarga asincrónica de Captcha
        var reloadBtn = document.getElementById('reloadCaptcha');
        if (reloadBtn) {
            reloadBtn.addEventListener('click', function (e) {
                e.preventDefault();
                var icon = this.querySelector('i');
                if (icon) icon.classList.add('fa-spin');

                fetch('{{ route("reload.captcha") }}', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    var span = document.querySelector('.captcha-img-span');
                    if (span && data.captcha) {
                        span.innerHTML = '<img src="' + data.captcha + '" alt="Código de verificación Captcha" style="display: block; width: 160px; height: 44px; object-fit: contain;">';
                    }
                    var captchaInput = document.getElementById('captcha');
                    if (captchaInput) {
                        captchaInput.value = '';
                        captchaInput.focus();
                    }
                })
                .catch(function () {
                    var img = document.querySelector('.captcha-img-span img');
                    if (img) {
                        img.src = '{{ captcha_src("default") }}?' + Math.random();
                    }
                })
                .finally(function () {
                    setTimeout(function () {
                        if (icon) icon.classList.remove('fa-spin');
                    }, 350);
                });
            });
        }

        // 2. Control de envío con prevención de doble pulsación y protección anti-bloqueo móvil
        var form = document.getElementById('formLogin');
        var btn = document.getElementById('btnSubmitLogin');

        if (form && btn) {
            form.addEventListener('submit', function (e) {
                if (btn.dataset.submitting === 'true') {
                    e.preventDefault();
                    return false;
                }
                btn.dataset.submitting = 'true';
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Verificando credenciales...</span>';

                // Temporizador de seguridad: si la conexión móvil falla o tarda demasiado, rehabilitar botón
                setTimeout(function () {
                    btn.disabled = false;
                    btn.dataset.submitting = 'false';
                    btn.innerHTML = '<i class="fas fa-sign-in-alt"></i> <span>Iniciar Sesión</span>';
                }, 12000);
            });
        }
    });
</script>

@if(session('status'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: "{{ session('status') }}",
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

@endsection