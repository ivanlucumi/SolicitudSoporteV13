@extends('layouts.app')

@section('title', 'Actualización Obligatoria de Contraseña')

@section('content')
<style>
    /* Ajustes generales del contenedor */
    #app {
        margin-top: 25px !important;
        margin-bottom: 35px !important;
    }
    body {
        background-color: #f1f5f9 !important;
        font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif !important;
    }
    .btn-submit-pass:hover {
        background-color: #002d59 !important;
        border-color: #002040 !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 65, 130, 0.35) !important;
    }
    .btn-cancel-logout:hover {
        color: #dc2626 !important;
        text-decoration: underline !important;
    }
</style>

<div class="container" style="max-width: 1060px; width: 95%; margin: 15px auto 40px auto;">
    <div class="panel panel-default" style="border: 1px solid #cbd5e1; border-radius: 12px; box-shadow: 0 10px 30px rgba(0, 65, 130, 0.12); overflow: hidden; background: #ffffff;">
        
        <!-- Encabezado Institucional Sólido (Azul Corporativo #004182) -->
        <div style="background-color: #004182; color: #ffffff; padding: 22px 28px; border-bottom: 3px solid #003162;">
            <div class="row" style="margin: 0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 52px; height: 52px; background-color: #003162; border: 2px solid rgba(255,255,255,0.25); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: #ffffff; flex-shrink: 0;">
                        <i class="fa fa-shield" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h2 style="margin: 0; font-size: 22px; font-weight: 700; color: #ffffff; letter-spacing: 0.5px;">
                            Actualización Obligatoria de Contraseña
                        </h2>
                        <div style="font-size: 13.5px; color: #d0e1f3; margin-top: 4px;">
                            Sistema de Gestión & Soporte TIC &bull; Control de Seguridad Institucional
                        </div>
                    </div>
                </div>

                <div style="margin-top: 10px; background-color: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.25); border-radius: 20px; padding: 6px 16px; font-size: 13px; color: #ffffff;">
                    <i class="fa fa-user-circle-o"></i> <strong>{{ auth()->user()->name }} {{ auth()->user()->lastname }}</strong> &bull; {{ auth()->user()->email }}
                </div>
            </div>
        </div>

        <!-- Cuerpo del Módulo (2 Columnas Espaciosas con Bootstrap 3) -->
        <div class="panel-body" style="padding: 35px 30px; background-color: #ffffff;">
            <div class="row" style="margin: 0;">
                
                <!-- Columna Izquierda: Imagen e Instrucciones de Seguridad (5 Columnas) -->
                <div class="col-xs-12 col-md-5" style="border-right: 1px solid #e2e8f0; padding-right: 28px; padding-bottom: 20px;">
                    
                    <!-- Imagen Institucional Proporcionada -->
                    <div style="text-align: center; margin-bottom: 22px;">
                        <img src="/img/csjCambioPass.png" alt="Consejo Superior de la Judicatura" style="max-width: 250px; width: 100%; height: auto; display: inline-block; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.06));">
                    </div>

                    <!-- Badge de Estado -->
                    <div style="text-align: center; margin-bottom: 20px;">
                        <span class="label" style="background-color: #004182; font-size: 12px; padding: 7px 15px; border-radius: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; display: inline-block;">
                            <i class="fa fa-lock" style="margin-right: 5px;"></i> Acceso Restringido Temporalmente
                        </span>
                    </div>

                    <!-- Caja de Directrices Obligatorias -->
                    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 20px; margin-bottom: 18px;">
                        <h4 style="margin-top: 0; color: #003162; font-size: 15px; font-weight: 700; margin-bottom: 12px;">
                            <i class="fa fa-info-circle" style="color: #004182;"></i> Requisitos Obligatorios de la Contraseña:
                        </h4>
                        <ul style="padding-left: 18px; margin-bottom: 0; color: #334155; font-size: 13.5px; line-height: 1.6;">
                            <li style="margin-bottom: 8px;">
                                <strong>Longitud:</strong> Mínimo <strong>10 caracteres</strong> obligatorios.
                            </li>
                            <li style="margin-bottom: 8px;">
                                <strong>Mayúsculas:</strong> Al menos una letra mayúscula (<code>A - Z</code>).
                            </li>
                            <li style="margin-bottom: 8px;">
                                <strong>Minúsculas:</strong> Al menos una letra minúscula (<code>a - z</code>).
                            </li>
                            <li style="margin-bottom: 8px;">
                                <strong>Números:</strong> Al menos un número (<code>0 - 9</code>).
                            </li>
                            <li style="margin-bottom: 8px;">
                                <strong>Carácter especial:</strong> Al menos un símbolo (ej. <code>@, #, $, %, *, _, -, .</code>).
                            </li>
                            <li style="margin-bottom: 8px;">
                                <strong>Clave diferente:</strong> No puede ser idéntica a la contraseña actual.
                            </li>
                            <li>
                                <strong>Confidencialidad:</strong> Su clave es estrictamente personal e intransferible.
                            </li>
                        </ul>
                    </div>

                    <!-- Nota Informativa -->
                    <div style="font-size: 12.5px; color: #64748b; text-align: center; line-height: 1.45;">
                        <i class="fa fa-shield" style="color: #004182;"></i> Al cumplir todos los requisitos, se habilitará automáticamente el acceso completo al sistema.
                    </div>
                </div>

                <!-- Columna Derecha: Formulario de Cambio de Contraseña (7 Columnas) -->
                <div class="col-xs-12 col-md-7" style="padding-left: 32px;">
                    
                    <div style="margin-bottom: 22px;">
                        <h3 style="margin-top: 0; color: #003162; font-size: 22px; font-weight: 700; margin-bottom: 6px;">
                            Configura tus Nuevas Credenciales
                        </h3>
                        <p style="color: #64748b; font-size: 14px; margin-bottom: 0;">
                            Ingresa tu contraseña actual y define tu nueva contraseña segura que cumpla con los requisitos.
                        </p>
                    </div>

                    <!-- Mensajes de Alerta -->
                    @if (session('error'))
                        <div class="alert alert-danger" style="border-radius: 8px; font-size: 14px; background-color: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 16px; margin-bottom: 22px;">
                            <i class="fa fa-exclamation-triangle" style="margin-right: 6px; font-size: 16px;"></i>
                            <strong>Error:</strong> {{ session('error') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success" style="border-radius: 8px; font-size: 14px; background-color: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 14px 16px; margin-bottom: 22px;">
                            <i class="fa fa-check-circle" style="margin-right: 6px; font-size: 16px;"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div id="clientValidationAlert" class="alert alert-warning" style="display: none; border-radius: 8px; font-size: 13.5px; background-color: #fffbeb; border: 1px solid #fef3c7; color: #92400e; padding: 12px 16px; margin-bottom: 20px;">
                        <i class="fa fa-exclamation-circle" style="margin-right: 6px; font-size: 15px;"></i>
                        <span id="clientValidationText"></span>
                    </div>

                    <form id="passwordForm" action="{{ route('changePassword') }}" method="POST">
                        @csrf

                        <!-- Campo 1: Contraseña Actual -->
                        <div class="form-group{{ $errors->has('current-password') ? ' has-error' : '' }}" style="margin-bottom: 22px;">
                            <label for="current-password" style="font-weight: 600; font-size: 14px; color: #1e293b; display: block; margin-bottom: 8px;">
                                Contraseña Actual o Temporal <span style="color: #dc2626;">*</span>
                            </label>
                            <div class="input-group" style="width: 100%;">
                                <span class="input-group-addon" style="background-color: #f8fafc; border-color: #cbd5e1; color: #004182; min-width: 44px; font-size: 15px;">
                                    <i class="fa fa-key"></i>
                                </span>
                                <input id="current-password" 
                                       type="password" 
                                       class="form-control" 
                                       name="current-password" 
                                       required 
                                       autocomplete="current-password" 
                                       placeholder="Ingresa tu contraseña actual (ej. 123456)"
                                       style="height: 48px; border-color: #cbd5e1; font-size: 15px; box-shadow: none;">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" 
                                            type="button" 
                                            onclick="togglePassVisibility('current-password', this)"
                                            style="height: 48px; border-color: #cbd5e1; color: #64748b; background-color: #f8fafc;"
                                            title="Mostrar / Ocultar">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </span>
                            </div>
                            @if ($errors->has('current-password'))
                                <span class="help-block" style="color: #dc2626; font-size: 13px; font-weight: 500; margin-top: 6px;">
                                    <i class="fa fa-times-circle"></i> {{ $errors->first('current-password') }}
                                </span>
                            @else
                                <small style="color: #64748b; font-size: 12.5px; display: block; margin-top: 5px;">
                                    <i class="fa fa-shield"></i> Ingresa la clave que tienes registrada o la provisional asignada.
                                </small>
                            @endif
                        </div>

                        <!-- Campo 2: Nueva Contraseña -->
                        <div class="form-group{{ $errors->has('new-password') ? ' has-error' : '' }}" style="margin-bottom: 22px;">
                            <label for="new-password" style="font-weight: 600; font-size: 14px; color: #1e293b; display: block; margin-bottom: 8px;">
                                Nueva Contraseña (Mínimo 10 caracteres) <span style="color: #dc2626;">*</span>
                            </label>
                            <div class="input-group" style="width: 100%;">
                                <span class="input-group-addon" style="background-color: #f8fafc; border-color: #cbd5e1; color: #004182; min-width: 44px; font-size: 15px;">
                                    <i class="fa fa-lock"></i>
                                </span>
                                <input id="new-password" 
                                       type="password" 
                                       class="form-control" 
                                       name="new-password" 
                                       required 
                                       autocomplete="new-password" 
                                       placeholder="Mín. 10 caracteres (Mayús, minús, núm, especial)"
                                       style="height: 48px; border-color: #cbd5e1; font-size: 15px; box-shadow: none;">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" 
                                            type="button" 
                                            onclick="togglePassVisibility('new-password', this)"
                                            style="height: 48px; border-color: #cbd5e1; color: #64748b; background-color: #f8fafc;"
                                            title="Mostrar / Ocultar">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </span>
                            </div>
                            @if ($errors->has('new-password'))
                                <span class="help-block" style="color: #dc2626; font-size: 13px; font-weight: 500; margin-top: 6px;">
                                    <i class="fa fa-times-circle"></i> {{ $errors->first('new-password') }}
                                </span>
                            @endif
                        </div>

                        <!-- Campo 3: Confirmar Nueva Contraseña -->
                        <div class="form-group" style="margin-bottom: 22px;">
                            <label for="new-password-confirm" style="font-weight: 600; font-size: 14px; color: #1e293b; display: block; margin-bottom: 8px;">
                                Confirmar Nueva Contraseña <span style="color: #dc2626;">*</span>
                            </label>
                            <div class="input-group" style="width: 100%;">
                                <span class="input-group-addon" style="background-color: #f8fafc; border-color: #cbd5e1; color: #004182; min-width: 44px; font-size: 15px;">
                                    <i class="fa fa-check-square-o"></i>
                                </span>
                                <input id="new-password-confirm" 
                                       type="password" 
                                       class="form-control" 
                                       name="new-password_confirmation" 
                                       required 
                                       autocomplete="new-password" 
                                       placeholder="Repite exactamente la nueva contraseña"
                                       style="height: 48px; border-color: #cbd5e1; font-size: 15px; box-shadow: none;">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" 
                                            type="button" 
                                            onclick="togglePassVisibility('new-password-confirm', this)"
                                            style="height: 48px; border-color: #cbd5e1; color: #64748b; background-color: #f8fafc;"
                                            title="Mostrar / Ocultar">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </span>
                            </div>
                        </div>

                        <!-- Caja con Requisitos en Tiempo Real -->
                        <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; margin-bottom: 24px;">
                            <div style="font-size: 12px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px;">
                                <i class="fa fa-sliders"></i> Comprobación de Requisitos en Tiempo Real:
                            </div>
                            
                            <div id="rule-length" style="font-size: 13px; color: #64748b; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-circle-o" style="width: 15px;"></i>
                                <span>Longitud mínima de <strong>10 caracteres</strong></span>
                            </div>
                            
                            <div id="rule-upper" style="font-size: 13px; color: #64748b; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-circle-o" style="width: 15px;"></i>
                                <span>Al menos una letra <strong>mayúscula (A-Z)</strong></span>
                            </div>

                            <div id="rule-lower" style="font-size: 13px; color: #64748b; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-circle-o" style="width: 15px;"></i>
                                <span>Al menos una letra <strong>minúscula (a-z)</strong></span>
                            </div>

                            <div id="rule-number" style="font-size: 13px; color: #64748b; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-circle-o" style="width: 15px;"></i>
                                <span>Al menos un <strong>número (0-9)</strong></span>
                            </div>

                            <div id="rule-special" style="font-size: 13px; color: #64748b; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-circle-o" style="width: 15px;"></i>
                                <span>Al menos un <strong>carácter especial (@, #, $, %, *, _, -, .)</strong></span>
                            </div>

                            <div id="rule-match" style="font-size: 13px; color: #64748b; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-circle-o" style="width: 15px;"></i>
                                <span>Las contraseñas nuevas coinciden exactamente</span>
                            </div>

                            <div id="rule-diff" style="font-size: 13px; color: #64748b; display: flex; align-items: center; gap: 8px;">
                                <i class="fa fa-circle-o" style="width: 15px;"></i>
                                <span>La nueva contraseña es diferente a la contraseña actual</span>
                            </div>
                        </div>

                        <!-- Botón de Envío Prominente -->
                        <button type="submit" 
                                id="btnSubmitPass" 
                                class="btn btn-primary btn-block btn-submit-pass" 
                                style="height: 52px; background-color: #004182; border-color: #003162; color: #ffffff; font-size: 15px; font-weight: 700; letter-spacing: 0.5px; border-radius: 8px; box-shadow: 0 4px 14px rgba(0,65,130,0.25); display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; transition: all 0.2s ease;">
                            <i class="fa fa-check-circle" style="font-size: 17px;"></i> ACTUALIZAR CONTRASEÑA Y CONTINUAR
                        </button>
                    </form>

                    <!-- Enlace Cancelar / Cerrar Sesión -->
                    <div style="text-align: center; margin-top: 18px;">
                        <a href="{{ route('logout') }}" 
                           class="btn-cancel-logout"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           style="color: #64748b; font-size: 14px; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa fa-sign-out"></i> Cancelar y Cerrar Sesión
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Función para alternar visibilidad de contraseña
    function togglePassVisibility(inputId, btn) {
        var input = document.getElementById(inputId);
        var icon = btn.querySelector('i');
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fa fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fa fa-eye';
        }
    }

    // Validación interactiva en tiempo real y política de seguridad
    (function() {
        var currentPassInput = document.getElementById('current-password');
        var newPassInput = document.getElementById('new-password');
        var confirmPassInput = document.getElementById('new-password-confirm');

        var ruleLength = document.getElementById('rule-length');
        var ruleUpper = document.getElementById('rule-upper');
        var ruleLower = document.getElementById('rule-lower');
        var ruleNumber = document.getElementById('rule-number');
        var ruleSpecial = document.getElementById('rule-special');
        var ruleMatch = document.getElementById('rule-match');
        var ruleDiff = document.getElementById('rule-diff');

        var alertBox = document.getElementById('clientValidationAlert');
        var alertText = document.getElementById('clientValidationText');
        var form = document.getElementById('passwordForm');
        var btnSubmit = document.getElementById('btnSubmitPass');

        function setStatus(el, isValid, isPartial) {
            if (!el) return;
            var icon = el.querySelector('i');
            if (isValid) {
                el.style.color = '#166534';
                el.style.fontWeight = '600';
                icon.className = 'fa fa-check-circle';
                icon.style.color = '#16a34a';
            } else if (isPartial) {
                el.style.color = '#991b1b';
                el.style.fontWeight = 'normal';
                icon.className = 'fa fa-times-circle';
                icon.style.color = '#dc2626';
            } else {
                el.style.color = '#64748b';
                el.style.fontWeight = 'normal';
                icon.className = 'fa fa-circle-o';
                icon.style.color = '#94a3b8';
            }
        }

        function validatePasswordState() {
            var currentVal = currentPassInput ? currentPassInput.value : '';
            var newVal = newPassInput ? newPassInput.value : '';
            var confirmVal = confirmPassInput ? confirmPassInput.value : '';

            var hasLength = newVal.length >= 10;
            var hasUpper = /[A-Z]/.test(newVal);
            var hasLower = /[a-z]/.test(newVal);
            var hasNumber = /[0-9]/.test(newVal);
            var hasSpecial = /[^A-Za-z0-9]/.test(newVal);
            var hasMatch = newVal.length > 0 && newVal === confirmVal;
            var hasDiff = newVal.length > 0 && currentVal.length > 0 && newVal !== currentVal;

            // 1. Longitud mínima de 10 caracteres
            if (hasLength) {
                setStatus(ruleLength, true, false);
            } else if (newVal.length > 0) {
                setStatus(ruleLength, false, true);
            } else {
                setStatus(ruleLength, false, false);
            }

            // 2. Mayúscula
            if (hasUpper) {
                setStatus(ruleUpper, true, false);
            } else if (newVal.length > 0) {
                setStatus(ruleUpper, false, true);
            } else {
                setStatus(ruleUpper, false, false);
            }

            // 3. Minúscula
            if (hasLower) {
                setStatus(ruleLower, true, false);
            } else if (newVal.length > 0) {
                setStatus(ruleLower, false, true);
            } else {
                setStatus(ruleLower, false, false);
            }

            // 4. Número
            if (hasNumber) {
                setStatus(ruleNumber, true, false);
            } else if (newVal.length > 0) {
                setStatus(ruleNumber, false, true);
            } else {
                setStatus(ruleNumber, false, false);
            }

            // 5. Carácter Especial
            if (hasSpecial) {
                setStatus(ruleSpecial, true, false);
            } else if (newVal.length > 0) {
                setStatus(ruleSpecial, false, true);
            } else {
                setStatus(ruleSpecial, false, false);
            }

            // 6. Coincidencia entre nueva y confirmación
            if (hasMatch) {
                setStatus(ruleMatch, true, false);
            } else if (confirmVal.length > 0) {
                setStatus(ruleMatch, false, true);
            } else {
                setStatus(ruleMatch, false, false);
            }

            // 7. Diferente de la contraseña actual
            if (hasDiff) {
                setStatus(ruleDiff, true, false);
            } else if (newVal.length > 0 && currentVal.length > 0 && newVal === currentVal) {
                setStatus(ruleDiff, false, true);
            } else {
                setStatus(ruleDiff, false, false);
            }

            return {
                allValid: hasLength && hasUpper && hasLower && hasNumber && hasSpecial && hasMatch && (currentVal.length === 0 || hasDiff),
                hasLength: hasLength,
                hasUpper: hasUpper,
                hasLower: hasLower,
                hasNumber: hasNumber,
                hasSpecial: hasSpecial,
                hasMatch: hasMatch,
                hasDiff: hasDiff
            };
        }

        if (newPassInput) newPassInput.addEventListener('input', validatePasswordState);
        if (confirmPassInput) confirmPassInput.addEventListener('input', validatePasswordState);
        if (currentPassInput) currentPassInput.addEventListener('input', validatePasswordState);

        if (form && btnSubmit) {
            form.addEventListener('submit', function(e) {
                var state = validatePasswordState();

                if (!state.hasLength) {
                    e.preventDefault();
                    showAlert('La nueva contraseña debe tener al menos 10 caracteres.');
                    newPassInput.focus();
                    return;
                }
                if (!state.hasUpper) {
                    e.preventDefault();
                    showAlert('La nueva contraseña debe incluir al menos una letra mayúscula (A-Z).');
                    newPassInput.focus();
                    return;
                }
                if (!state.hasLower) {
                    e.preventDefault();
                    showAlert('La nueva contraseña debe incluir al menos una letra minúscula (a-z).');
                    newPassInput.focus();
                    return;
                }
                if (!state.hasNumber) {
                    e.preventDefault();
                    showAlert('La nueva contraseña debe incluir al menos un número (0-9).');
                    newPassInput.focus();
                    return;
                }
                if (!state.hasSpecial) {
                    e.preventDefault();
                    showAlert('La nueva contraseña debe incluir al menos un carácter especial (ej. @, #, $, %, *, _, -, .).');
                    newPassInput.focus();
                    return;
                }
                if (!state.hasMatch) {
                    e.preventDefault();
                    showAlert('Las contraseñas ingresadas no coinciden. Por favor verifique.');
                    confirmPassInput.focus();
                    return;
                }

                if (alertBox) alertBox.style.display = 'none';
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<i class="fa fa-spinner fa-spin"></i> PROCESANDO ACTUALIZACIÓN...';
            });
        }

        function showAlert(msg) {
            if (alertBox && alertText) {
                alertText.textContent = msg;
                alertBox.style.display = 'block';
                alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                alert(msg);
            }
        }
    })();
</script>
@endsection
