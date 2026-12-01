@extends('layouts.login_reset')

@section('title', 'Establecer Nueva Contraseña - SIRIS Cali')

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
        z-index: 100;
        background-color: var(--bg-page);
        overflow-y: auto;
    }

    .swal2-container {
        z-index: 20000 !important;
    }

    /* Tarjeta Principal Neumórfica */
    .login-box {
        width: 100%;
        max-width: 940px;
        min-height: 540px;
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
        min-width: 40%;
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

    /* Columna Derecha Formulario Neumórfico */
    .login-form {
        flex: 1.35;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background-color: var(--bg-page);
    }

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
        font-size: 22px;
        font-weight: 700;
        color: var(--primary-dark);
        margin-bottom: 6px;
        letter-spacing: -0.01em;
    }

    .form-header p {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.4;
        margin-bottom: 16px;
    }

    .form-group {
        margin-bottom: 16px;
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
        font-size: 15px;
        pointer-events: none;
        z-index: 2;
    }

    /* Input Neumórfico Hendido (Inset) */
    .form-control-modern {
        width: 100%;
        height: 46px;
        border-radius: 12px;
        border: 1px solid rgba(203, 213, 225, 0.4);
        padding: 10px 14px 10px 42px;
        font-size: 13.5px;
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

    /* Caja de Requisitos Neumórfica Hendida */
    .password-rules-card {
        background-color: var(--bg-page);
        border: 1px solid rgba(255, 255, 255, 0.8);
        box-shadow: inset 3px 3px 6px var(--neu-shadow-dark), 
                    inset -3px -3px 6px var(--neu-shadow-light);
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 16px;
        font-size: 11.5px;
        color: var(--text-muted);
    }

    .password-rules-card strong {
        color: var(--primary-dark);
        display: block;
        margin-bottom: 5px;
    }

    .password-rules-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 4px 12px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .password-rules-list li {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .password-rules-list li i {
        color: #059669;
        font-size: 11px;
    }

    /* Botón Guardar Neumórfico Extruido */
    .btn-submit {
        background-color: var(--primary-blue);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #ffffff;
        height: 48px;
        padding: 10px 22px;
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
        margin-top: 18px;
        text-align: center;
        border-top: 1px solid rgba(203, 213, 225, 0.5);
        padding-top: 14px;
    }

    .btn-return-login {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--primary-blue);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        padding: 8px 16px;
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
    }

    .alert-error-box {
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 11.5px;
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
            min-height: 160px;
            padding: 20px;
        }

        .login-form {
            padding: 25px 20px;
        }

        .password-rules-list {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="fixed-container">
    <div class="login-box">
        <!-- Columna Izquierda -->
        <div class="login-image">
            <div class="image-content">
                <img src="{{ asset('img/icono.png') }}" alt="Rama Judicial" class="image-logo">
                <div class="image-title">SIRIS CALI</div>
                <div class="image-subtitle">Dirección Seccional de Administración Judicial<br>Cali &bull; Valle del Cauca</div>
                <div class="image-badge">
                    <i class="fas fa-lock"></i> Seguridad Institucional
                </div>
            </div>
        </div>

        <!-- Columna Derecha Neumórfica -->
        <div class="login-form">
            <div class="badge-pill-header">
                <i class="fas fa-key"></i> Actualizar Credenciales
            </div>

            <div class="form-header">
                <h2>Definir Nueva Contraseña</h2>
                <p>Ingrese su nueva contraseña de acceso cumpliendo con las directivas de seguridad institucional.</p>
            </div>

            <form id="formUpdatePassword" method="POST" action="{{ route('password.update', [], false) }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Correo Electrónico -->
                <div class="form-group">
                    <label for="email">Correo Electrónico:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               value="{{ $email ?? old('email') }}" 
                               class="form-control-modern @error('email') is-invalid @enderror" 
                               required 
                               autocomplete="email" 
                               readonly>
                    </div>
                    @error('email')
                        <div class="alert-error-box">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Nueva Contraseña -->
                <div class="form-group">
                    <label for="password">Nueva Contraseña:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               class="form-control-modern @error('password') is-invalid @enderror" 
                               required 
                               autocomplete="new-password" 
                               placeholder="Mínimo 10 caracteres" 
                               autofocus>
                    </div>
                    @error('password')
                        <div class="alert-error-box">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Confirmar Nueva Contraseña -->
                <div class="form-group">
                    <label for="password-confirm">Confirmar Nueva Contraseña:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-shield-alt input-icon"></i>
                        <input id="password-confirm" 
                               type="password" 
                               name="password_confirmation" 
                               class="form-control-modern" 
                               required 
                               autocomplete="new-password" 
                               placeholder="Repita la nueva contraseña">
                    </div>
                </div>

                <!-- Requisitos de Contraseña Neumórficos -->
                <div class="password-rules-card">
                    <strong>Requisitos de Seguridad Obligatorios:</strong>
                    <ul class="password-rules-list">
                        <li><i class="fas fa-check-circle"></i> Mínimo 10 caracteres</li>
                        <li><i class="fas fa-check-circle"></i> Al menos 1 mayúscula (A-Z)</li>
                        <li><i class="fas fa-check-circle"></i> Al menos 1 minúscula (a-z)</li>
                        <li><i class="fas fa-check-circle"></i> Al menos 1 número (0-9)</li>
                        <li style="grid-column: span 2;"><i class="fas fa-check-circle"></i> Al menos 1 carácter especial (@, $, !, %, *, #, ?, &, _, -, .)</li>
                    </ul>
                </div>

                <!-- Botón Guardar Neumórfico -->
                <div class="form-group" style="margin-top: 10px; margin-bottom: 5px;">
                    <button type="submit" id="btnSubmitReset" class="btn-submit">
                        <i class="fas fa-save"></i>
                        <span>Actualizar Contraseña y Acceder</span>
                    </button>
                </div>

                <div class="return-box">
                    <a href="{{ route('login') }}" class="btn-return-login">
                        <i class="fas fa-arrow-left"></i>
                        <span>Volver al Inicio de Sesión</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('formUpdatePassword');
        var btn = document.getElementById('btnSubmitReset');

        if (form && btn) {
            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Actualizando contraseña...</span>';

                Swal.fire({
                    title: 'Actualizando credenciales...',
                    text: 'Validando y asegurando su nueva contraseña. Por favor espere.',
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

@if(session('status'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                title: 'Información',
                text: "{{ session('status') }}",
                icon: 'info',
                confirmButtonColor: '#004182'
            });
        });
    </script>
@endif

@if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Verifique los requisitos',
                text: "{{ $errors->first() }}",
                confirmButtonText: 'Corregir',
                confirmButtonColor: '#004182'
            });
        });
    </script>
@endif

@endsection
