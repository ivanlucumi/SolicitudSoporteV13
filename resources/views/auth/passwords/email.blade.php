@extends('layouts.login_reset')

@section('title', 'Restablecer Contraseña - SIRIS Cali')

<link rel="shortcut icon" href="{{ asset('img/icono.png') }}">

@section('content')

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
        max-width: 920px;
        min-height: 520px;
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

    /* Columna Izquierda: Imagen Institucional con Overlay Azul Sólido */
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

    /* Columna Derecha: Formulario Neumórfico */
    .login-form {
        flex: 1.3;
        padding: 45px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background-color: var(--bg-page);
    }

    /* Badge Header con Extrusión Suave Neumórfica */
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
        margin-bottom: 15px;
        align-self: flex-start;
    }

    .form-header h2 {
        font-size: 24px;
        font-weight: 700;
        color: var(--primary-dark);
        margin-bottom: 8px;
        letter-spacing: -0.01em;
    }

    .form-header p {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.5;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 22px;
        position: relative;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 8px;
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
        height: 50px;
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
        box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.2);
    }

    .return-box {
        margin-top: 24px;
        text-align: center;
        border-top: 1px solid rgba(203, 213, 225, 0.5);
        padding-top: 18px;
    }

    /* Botón Neumórfico Suave de Retorno */
    .btn-return-login {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--primary-blue);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 10px;
        background-color: var(--bg-page);
        border: 1px solid rgba(255, 255, 255, 0.8);
        box-shadow: 4px 4px 8px var(--neu-shadow-dark), 
                    -4px -4px 8px var(--neu-shadow-light);
        transition: var(--transition);
    }

    .btn-return-login:hover {
        color: var(--primary-dark);
        box-shadow: inset 2px 2px 5px var(--neu-shadow-dark), 
                    inset -2px -2px 5px var(--neu-shadow-light);
        text-decoration: none;
        transform: none;
    }

    /* Alerta de Error Neumórfica Hendida */
    .alert-error-box {
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 8px;
        padding: 9px 13px;
        font-size: 12px;
        font-weight: 500;
        margin-top: 8px;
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
                <i class="fas fa-key"></i> Recuperación de Acceso
            </div>

            <div class="form-header">
                <h2>Restablecer Contraseña</h2>
                <p>
                    Ingrese el correo electrónico institucional o del despacho asociado a su cuenta. Le enviaremos un enlace seguro para restablecer su contraseña de acceso.
                </p>
            </div>

            <form id="formResetPassword" class="form-horizontal" method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope" style="color: var(--primary-blue); margin-right: 4px;"></i>
                        Correo Electrónico del Despacho o Usuario:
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
                               autofocus>
                    </div>

                    @error('email')
                        <div class="alert-error-box">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Control de Seguridad (Captcha Mews) -->
                <div class="form-group" style="margin-top: 15px; margin-bottom: 15px;">
                    <label for="captcha">
                        <i class="fas fa-shield-alt" style="color: var(--primary-blue); margin-right: 4px;"></i>
                        Código de Verificación de Seguridad:
                    </label>

                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 10px;">
                        <div class="captcha-img-box" style="border-radius: 12px; overflow: hidden; box-shadow: 4px 4px 10px var(--neu-shadow-dark), -4px -4px 10px var(--neu-shadow-light); display: inline-flex; border: 1px solid rgba(255, 255, 255, 0.8); background: #ffffff;">
                            <span class="captcha-img-span">{!! captcha_img('default') !!}</span>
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
                               maxlength="10"                               
                               style="text-align: center; font-weight: 700; letter-spacing: 2px;">
                    </div>

                    @error('captcha')
                        <div class="alert-error-box">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-group" style="margin-top: 15px; margin-bottom: 10px;">
                    <button type="submit" id="btnSubmitEmail" class="btn-submit">
                        <i class="fas fa-paper-plane"></i>
                        <span>Enviar Enlace de Recuperación</span>
                    </button>
                </div>

                <div class="return-box">
                    <a href="{{ route('login') }}" class="btn-return-login">
                        <i class="fas fa-arrow-left"></i>
                        <span>Retornar al Inicio de Sesión</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Recarga de Captcha vía AJAX -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var reloadBtn = document.getElementById('reloadCaptcha');
        if (reloadBtn) {
            reloadBtn.addEventListener('click', function (e) {
                e.preventDefault();
                var icon = this.querySelector('i');
                if (icon) icon.classList.add('fa-spin');

                fetch('{{ route("reload.captcha") }}')
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        var span = document.querySelector('.captcha-img-span');
                        if (span && data.captcha) {
                            span.innerHTML = data.captcha;
                        }
                    })
                    .catch(function () {
                        var img = document.querySelector('.captcha-img-span img');
                        if (img) {
                            img.src = img.src.split('?')[0] + '?' + Math.random();
                        }
                    })
                    .finally(function () {
                        setTimeout(function () {
                            if (icon) icon.classList.remove('fa-spin');
                        }, 400);
                    });
            });
        }
    });
</script>

<!-- SweetAlert al Enviar Formulario (Progreso) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('formResetPassword');
        var btn = document.getElementById('btnSubmitEmail');

        if (form && btn) {
            form.addEventListener('submit', function () {
                if (!form.checkValidity()) {
                    return;
                }

                setTimeout(function () {
                    btn.disabled = true;
                }, 50);

                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Enviando enlace seguro...</span>';

                Swal.fire({
                    title: 'Enviando enlace...',
                    text: 'Procesando la solicitud de recuperación. Por favor espere unos instantes.',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            });
        }
    });
</script>

<!-- SweetAlert de Éxito al Enviar Correo -->
@if(session('success_swal') || session('status'))
    <script>
        (function() {
            function showSuccessAlert() {
                Swal.fire({
                    icon: 'success',
                    title: '¡Correo Enviado con Éxito!',
                    html: `
                        <div style="font-size: 14.5px; color: #1e293b; line-height: 1.6; text-align: center; padding: 5px 0;">
                            <p style="margin-bottom: 12px; font-weight: 600; color: #004182;">
                                {{ session('success_swal') ?? session('status') }}
                            </p>
                            <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 12px 14px; font-size: 13.5px; color: #166534; display: flex; align-items: center; justify-content: center; gap: 8px; text-align: left;">
                                <i class="fas fa-check-circle" style="color: #16a34a; font-size: 18px; flex-shrink: 0;"></i>
                                <span>Hemos enviado las instrucciones para restablecer su contraseña. Por favor revise su bandeja de entrada o la carpeta de correo no deseado (spam).</span>
                            </div>
                        </div>
                    `,
                    confirmButtonText: '<i class="fas fa-sign-in-alt" style="margin-right: 6px;"></i> Ir al Inicio de Sesión',
                    confirmButtonColor: '#004182',
                    showCancelButton: true,
                    cancelButtonText: 'Permanecer aquí',
                    cancelButtonColor: '#64748b',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('login') }}";
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', showSuccessAlert);
            } else {
                showSuccessAlert();
            }
        })();
    </script>
@endif

<!-- SweetAlert de Advertencia / Rate Limit -->
@if(session('error_swal'))
    <script>
        (function() {
            function showRateLimitAlert() {
                Swal.fire({
                    icon: 'warning',
                    title: 'Límite de Intentos Excedido',
                    text: "{{ session('error_swal') }}",
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#004182'
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', showRateLimitAlert);
            } else {
                showRateLimitAlert();
            }
        })();
    </script>
@endif

<!-- SweetAlert de Error de Validación -->
@if($errors->any())
    <script>
        (function() {
            function showErrorAlert() {
                Swal.fire({
                    icon: 'error',
                    title: 'No se pudo enviar el enlace',
                    text: "{{ $errors->first() }}",
                    confirmButtonText: 'Verificar datos',
                    confirmButtonColor: '#004182'
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', showErrorAlert);
            } else {
                showErrorAlert();
            }
        })();
    </script>
@endif

@endsection
