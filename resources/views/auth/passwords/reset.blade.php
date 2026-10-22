@extends('layouts.login_reset')

@section('title', __('Restablecer Contraseña'))

<link rel="shortcut icon" href="{{ asset('img/icono.png') }}">

@section('content')

<meta charset="UTF-8">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css');

    :root {
        --primary-color: #002147;
        --primary-hover: #003366;
        --secondary-color: #f8f9fa;
        --text-color: #333;
        --light-gray: #e9ecef;
        --transition: all 0.3s ease;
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
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        overflow: auto;
    }

    .fixed-container {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        z-index: 1;
    }

    .login-box {
        width: 100%;
        max-width: 900px;
        min-height: 520px;
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        display: flex;
        transition: var(--transition);
    }

    .login-box:hover {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .login-image {
        flex: 1;
        min-width: 40%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
    }

    .login-image::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, rgba(0, 33, 71, 0.4), rgba(0, 33, 71, 0.4));
    }

    .login-form {
        flex: 1;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 60%;
    }

    .login-logo {
        text-align: center;
        margin-bottom: 25px;
    }

    .login-logo h3 {
        color: white;
        background-color: var(--primary-color);
        padding: 12px 28px;
        border-radius: 50px;
        display: inline-block;
        font-weight: 600;
        letter-spacing: 1px;
        box-shadow: 0 4px 15px rgba(0, 33, 71, 0.3);
        font-size: clamp(1.3rem, 1.8vw, 1.7rem);
    }

    .form-group {
        margin-bottom: 18px;
        position: relative;
    }

    .form-control {
        width: 100%;
        height: 48px;
        border-radius: 8px;
        border: 1px solid var(--light-gray);
        padding: 10px 15px 10px 45px;
        font-size: 14px;
        transition: var(--transition);
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 33, 71, 0.15);
        outline: none;
    }

    .input-icon {
        position: absolute;
        left: 15px;
        top: 70%;
        transform: translateY(-50%);
        color: var(--primary-color);
        font-size: 16px;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: 500;
        color: var(--text-color);
        font-size: 13px;
    }

    .btn-submit {
        background-color: var(--primary-color);
        border: none;
        color: white;
        padding: 14px;
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: var(--transition);
        width: 100%;
        font-size: 15px;
        margin-top: 10px;
    }

    .btn-submit:hover {
        background-color: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 33, 71, 0.3);
    }

    .error-message {
        color: #dc3545;
        font-size: 13px;
        margin-top: 4px;
        display: block;
    }

    .return-login {
        text-align: center;
        margin-top: 15px;
    }

    .return-login a {
        color: #64748b;
        text-decoration: none;
        font-size: 13px;
        transition: var(--transition);
    }

    .return-login a:hover {
        color: var(--primary-color);
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .fixed-container {
            padding: 10px;
            position: relative;
            height: auto;
            min-height: 100vh;
        }

        .login-box {
            flex-direction: column;
            min-height: auto;
        }

        .login-image {
            min-height: 160px;
            width: 100%;
        }

        .login-form {
            padding: 25px 20px;
        }
    }
</style>

<div class="fixed-container">
    <div class="login-box">
        <div class="login-image" style="background-image: url(/img/opcion_2.jpg);"></div>
        
        <div class="login-form">
            <div class="login-logo">
                <a href="{{ url('/login') }}" style="text-decoration: none;">
                    <h3>{{ __('SIRISCALI') }}</h3>
                </a>
            </div>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Correo electrónico -->
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ $email ?? old('email') }}" required autofocus autocomplete="email">
                    @error('email')
                        <span class="error-message">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Nueva contraseña -->
                <div class="form-group">
                    <label for="password">Nueva Contraseña</label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="new-password" placeholder="Mínimo 6 caracteres">
                    @error('password')
                        <span class="error-message">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Confirmar nueva contraseña -->
                <div class="form-group">
                    <label for="password-confirm">Confirmar Nueva Contraseña</label>
                    <div class="input-icon">
                        <i class="fas fa-lock-open"></i>
                    </div>
                    <input id="password-confirm" type="password" class="form-control" 
                           name="password_confirmation" required autocomplete="new-password" placeholder="Repite la contraseña">
                </div>

                <!-- Botón guardar -->
                <div class="form-group">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-check-circle" style="margin-right: 6px;"></i> {{ __('Restablecer Contraseña') }}
                    </button>
                </div>

                <div class="return-login">
                    <a href="{{ route('login') }}">
                        <i class="fas fa-arrow-left"></i> Retornar al inicio de sesión
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('status'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                title: 'Información',
                text: "{{ session('status') }}",
                icon: 'info',
                confirmButtonColor: '#002147'
            });
        });
    </script>
@endif

@endsection
