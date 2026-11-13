@extends('layouts.admin')

@section('title', 'EDITAR CONTRASEÑA DE DISPOSITIVO')
@section('cabecera', 'CONTRASEÑAS DE DISPOSITIVOS')

@section('content')
@include('alerts.success')
@include('alerts.request')
@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade in" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
        <strong><i class="fa fa-exclamation-triangle"></i> Aviso:</strong> {{ session('warning') }}
    </div>
@endif

<style>
    .uppercase-input {
        text-transform: uppercase !important;
    }
</style>

<div class="row">
    <div class="col-md-10 col-md-offset-1">
        <div class="box box-warning" style="border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
            <div class="box-header with-border" style="padding: 15px 20px; background: #f8fafc;">
                <h3 class="box-title" style="font-weight: 600; color: #1e293b;">
                    <i class="fa fa-pencil-square-o text-warning" style="margin-right: 8px;"></i>
                    MODIFICAR DATOS Y CONTRASEÑA DEL DISPOSITIVO
                </h3>
                <div class="box-tools pull-right">
                    <a href="{{ route('contrasenas_dispositivos.index') }}" class="btn btn-default btn-sm btn-flat">
                        <i class="fa fa-arrow-left"></i> VOLVER AL LISTADO
                    </a>
                </div>
            </div>

            <form action="{{ route('contrasenas_dispositivos.update', $registro->id, false) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                @csrf
                @method('PUT')
                <div class="box-body" style="padding: 25px 30px;">
                    <div class="alert alert-warning" style="font-size: 13px; border-left: 4px solid #eab308; margin-bottom: 25px;">
                        <i class="fa fa-info-circle"></i> SI <strong>NO DESEA CAMBIAR LA CONTRASEÑA DEL DISPOSITIVO</strong>, DEJE EL CAMPO DE CONTRASEÑA VACÍO Y SE CONSERVARÁ LA CONTRASEÑA PROTEGIDA EXISTENTE. SI EL DISPOSITIVO CAMBIÓ DE CONTRASEÑA, ESCRÍBALA AQUÍ PARA ACTUALIZARLA DE FORMA ENCRIPTADA.
                    </div>

                    <div class="row">
                        <!-- Ciudad -->
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group {{ $errors->has('ciudad') ? 'has-error' : '' }}">
                                <label for="ciudad" class="control-label">
                                    <i class="fa fa-map-marker text-danger"></i> CIUDAD <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="ciudad" 
                                       id="ciudad" 
                                       list="lista-ciudades" 
                                       class="form-control uppercase-input" 
                                       placeholder="SELECCIONE O ESCRIBA LA CIUDAD..." 
                                       value="{{ old('ciudad', mb_strtoupper($registro->ciudad, 'UTF-8')) }}" 
                                       oninput="this.value = this.value.toUpperCase()"
                                       required>
                                <datalist id="lista-ciudades">
                                    @foreach($ciudades as $c)
                                        <option value="{{ mb_strtoupper($c->nombreCiudad, 'UTF-8') }}"></option>
                                    @endforeach
                                </datalist>
                                @if($errors->has('ciudad'))
                                    <span class="help-block">{{ $errors->first('ciudad') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Edificio -->
                        <div class="col-md-5 col-sm-6">
                            <div class="form-group {{ $errors->has('edificio') ? 'has-error' : '' }}">
                                <label for="edificio" class="control-label">
                                    <i class="fa fa-building text-info"></i> EDIFICIO / SEDE <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="edificio" 
                                       id="edificio" 
                                       list="lista-edificios" 
                                       class="form-control uppercase-input" 
                                       placeholder="SELECCIONE O ESCRIBA EL EDIFICIO O SEDE..." 
                                       value="{{ old('edificio', mb_strtoupper($registro->edificio, 'UTF-8')) }}" 
                                       oninput="this.value = this.value.toUpperCase()"
                                       required>
                                <datalist id="lista-edificios">
                                    @foreach($edificios as $e)
                                        <option value="{{ mb_strtoupper($e->nombre_edificio, 'UTF-8') }}"></option>
                                    @endforeach
                                </datalist>
                                @if($errors->has('edificio'))
                                    <span class="help-block">{{ $errors->first('edificio') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Piso -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group {{ $errors->has('piso') ? 'has-error' : '' }}">
                                <label for="piso" class="control-label">
                                    <i class="fa fa-level-up text-muted"></i> PISO / NIVEL <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="piso" 
                                       id="piso" 
                                       class="form-control uppercase-input" 
                                       placeholder="EJ: PISO 1, SÓTANO, ETC." 
                                       value="{{ old('piso', mb_strtoupper($registro->piso, 'UTF-8')) }}" 
                                       oninput="this.value = this.value.toUpperCase()"
                                       required>
                                @if($errors->has('piso'))
                                    <span class="help-block">{{ $errors->first('piso') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Tipo de Dispositivo -->
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group {{ $errors->has('tipo_dispositivo') ? 'has-error' : '' }}">
                                <label for="tipo_dispositivo" class="control-label">
                                    <i class="fa fa-tags text-primary"></i> TIPO DE DISPOSITIVO <span class="text-danger">*</span>
                                </label>
                                @php
                                    $currTipo = old('tipo_dispositivo', mb_strtoupper($registro->tipo_dispositivo ?? '', 'UTF-8'));
                                    $esEstandar = in_array($currTipo, ['SWICHE', 'SERVIDOR', 'CCTV', 'APLICACION']);
                                @endphp
                                <div style="display: flex; gap: 6px;">
                                    <select id="tipo_select" class="form-control uppercase-input" style="width: 50%;">
                                        <option value="">-- SELECCIONAR --</option>
                                        <option value="SWICHE" {{ $currTipo == 'SWICHE' ? 'selected' : '' }}>SWICHE</option>
                                        <option value="SERVIDOR" {{ $currTipo == 'SERVIDOR' ? 'selected' : '' }}>SERVIDOR</option>
                                        <option value="CCTV" {{ $currTipo == 'CCTV' ? 'selected' : '' }}>CCTV</option>
                                        <option value="APLICACION" {{ $currTipo == 'APLICACION' ? 'selected' : '' }}>APLICACION</option>
                                        <option value="OTRO" {{ !$esEstandar && $currTipo != '' ? 'selected' : '' }}>OTRO...</option>
                                    </select>
                                    <input type="text" 
                                           name="tipo_dispositivo" 
                                           id="tipo_dispositivo" 
                                           class="form-control uppercase-input" 
                                           placeholder="TIPO..." 
                                           value="{{ $currTipo }}" 
                                           oninput="this.value = this.value.toUpperCase()" 
                                           style="width: 50%;"
                                           required>
                                </div>
                                @if($errors->has('tipo_dispositivo'))
                                    <span class="help-block">{{ $errors->first('tipo_dispositivo') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Dispositivo -->
                        <div class="col-md-5 col-sm-6">
                            <div class="form-group {{ $errors->has('dispositivo') ? 'has-error' : '' }}">
                                <label for="dispositivo" class="control-label">
                                    <i class="fa fa-hdd-o text-primary"></i> DISPOSITIVO / NOMBRE <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="dispositivo" 
                                       id="dispositivo" 
                                       class="form-control uppercase-input" 
                                       placeholder="EJ: SWITCH CISCO 2960, ROUTER MIKROTIK, ETC." 
                                       value="{{ old('dispositivo', mb_strtoupper($registro->dispositivo, 'UTF-8')) }}" 
                                       oninput="this.value = this.value.toUpperCase()"
                                       required>
                                @if($errors->has('dispositivo'))
                                    <span class="help-block">{{ $errors->first('dispositivo') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- IP -->
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group {{ $errors->has('ip') ? 'has-error' : '' }}">
                                <label for="ip" class="control-label">
                                    <i class="fa fa-sitemap text-warning"></i> DIRECCIÓN IP (OPCIONAL)
                                </label>
                                <input type="text" 
                                       name="ip" 
                                       id="ip" 
                                       class="form-control" 
                                       placeholder="EJ: 192.168.1.1 O 10.20.5.1" 
                                       value="{{ old('ip', $registro->ip) }}">
                                @if($errors->has('ip'))
                                    <span class="help-block">{{ $errors->first('ip') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Contraseña -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group {{ $errors->has('password') ? 'has-error' : '' }}">
                                <label for="password" class="control-label">
                                    <i class="fa fa-key text-success"></i> NUEVA CONTRASEÑA DEL DISPOSITIVO (OPCIONAL)
                                </label>
                                <div class="input-group">
                                    <input type="password" 
                                           name="password" 
                                           id="password" 
                                           class="form-control" 
                                           placeholder="Dejar vacío para conservar la contraseña protegida actual..." 
                                           style="font-family: Consolas, monospace; font-size: 15px; text-transform: none !important;">
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-default btn-flat" id="btnTogglePass" title="Ver / Ocultar">
                                            <i class="fa fa-eye" id="iconPass"></i>
                                        </button>
                                        <button type="button" class="btn btn-warning btn-flat" id="btnVerActual" title="Consultar contraseña actual ingresando clave de login">
                                            <i class="fa fa-eye"></i> VER CONTRASEÑA ACTUAL
                                        </button>
                                    </span>
                                </div>
                                <span class="help-block text-muted" style="font-size: 12px;">
                                    <i class="fa fa-lock text-success"></i> LA CONTRASEÑA SE CONSERVA TAL CUAL COMO SE INGRESA (RESPETANDO MAYÚSCULAS Y MINÚSCULAS) Y SE PROTEGE CON CIFRADO AES-256.
                                </span>
                                @if($errors->has('password'))
                                    <span class="help-block">{{ $errors->first('password') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Foto del Dispositivo (Filesystem) -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group {{ $errors->has('foto') ? 'has-error' : '' }}">
                                <label for="foto" class="control-label">
                                    <i class="fa fa-camera text-primary"></i> FOTO DEL DISPOSITIVO (OPCIONAL)
                                </label>

                                @if($registro->foto && $registro->foto_url)
                                    <div style="background: #f1f5f9; padding: 12px; border-radius: 6px; margin-bottom: 12px; display: inline-block;">
                                        <label style="font-size: 12px; color: #475569; display: block; margin-bottom: 6px;">FOTO ACTUAL:</label>
                                        <a href="{{ $registro->foto_url }}" target="_blank" title="Clic para ampliar">
                                            <img src="{{ $registro->foto_url }}" alt="FOTO ACTUAL" style="max-height: 120px; border-radius: 4px; border: 1px solid #cbd5e1; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        </a>
                                        <div style="margin-top: 8px;">
                                            <label style="font-weight: normal; font-size: 13px; color: #dc2626; cursor: pointer;">
                                                <input type="checkbox" name="eliminar_foto" value="1"> <i class="fa fa-trash"></i> MARCAR PARA ELIMINAR FOTO ACTUAL
                                            </label>
                                        </div>
                                    </div>
                                    <br>
                                @endif

                                <input type="file" name="foto" id="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                                <span class="help-block text-muted" style="font-size: 12px;">
                                    <i class="fa fa-info-circle"></i> SELECCIONE UNA IMAGEN SOLO SI DESEA {{ $registro->foto ? 'REEMPLAZAR LA FOTO EXISTENTE' : 'AGREGAR UNA FOTO DEL DISPOSITIVO' }} (JPG, PNG, WEBP, MÁX 5MB).
                                </span>
                                @if($errors->has('foto'))
                                    <span class="help-block">{{ $errors->first('foto') }}</span>
                                @endif
                                <div id="foto-preview-box" style="display: none; margin-top: 10px;">
                                    <img id="foto-preview-img" src="" alt="VISTA PREVIA NUEVA" style="max-height: 140px; border-radius: 6px; border: 1px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Observaciones -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group {{ $errors->has('observaciones') ? 'has-error' : '' }}">
                                <label for="observaciones" class="control-label">
                                    <i class="fa fa-commenting-o text-muted"></i> OBSERVACIONES (OPCIONAL)
                                </label>
                                <textarea name="observaciones" 
                                          id="observaciones" 
                                          rows="3" 
                                          class="form-control uppercase-input" 
                                          oninput="this.value = this.value.toUpperCase()"
                                          placeholder="EJ: USUARIO DE ACCESO: ADMIN, NOTAS TÉCNICAS...">{{ old('observaciones', mb_strtoupper($registro->observaciones, 'UTF-8')) }}</textarea>
                                @if($errors->has('observaciones'))
                                    <span class="help-block">{{ $errors->first('observaciones') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="box-footer" style="background: #f8fafc; padding: 15px 30px; border-top: 1px solid #e2e8f0; text-align: right;">
                    <a href="{{ route('contrasenas_dispositivos.index') }}" class="btn btn-default btn-flat" style="margin-right: 10px;">
                        <i class="fa fa-times"></i> CANCELAR
                    </a>
                    <button type="submit" class="btn btn-warning btn-flat" style="font-weight: 500;">
                        <i class="fa fa-save"></i> GUARDAR CAMBIOS
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para Revelar Contraseña con Login desde Edit -->
<div class="modal fade" id="modalRevelarPasswordEdit" tabindex="-1" role="dialog" aria-labelledby="modalRevelarEditLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
            <div class="modal-header" style="background-color: #1e293b; color: #fff; padding: 15px 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalRevelarEditLabel" style="font-weight: 600;">
                    <i class="fa fa-shield text-warning" style="margin-right: 6px;"></i> AUTENTICACIÓN DE ADMINISTRADOR
                </h4>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <p class="text-muted" style="font-size: 13px;">
                    INGRESE SU CONTRASEÑA DE LOGIN PARA VERIFICAR Y DESENCRIPTAR LA CONTRASEÑA ACTUAL DE <strong>{{ mb_strtoupper($registro->dispositivo, 'UTF-8') }}</strong>:
                </p>

                <div class="form-group">
                    <label for="edit_login_password">CONTRASEÑA DE LOGIN:</label>
                    <input type="password" class="form-control" id="edit_login_password" placeholder="Su contraseña de inicio de sesión..." style="text-transform: none !important;">
                    <span class="help-block text-danger" id="edit_error_pass" style="display: none; font-weight: bold;"></span>
                </div>

                <div id="edit_resultado_box" style="display: none; background: #0f172a; color: #38bdf8; font-family: monospace; font-size: 17px; padding: 12px; border-radius: 6px; text-align: center; margin-top: 10px; text-transform: none !important;">
                </div>
            </div>
            <div class="modal-footer" style="background: #f8fafc;">
                <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">CERRAR</button>
                <button type="button" class="btn btn-primary btn-flat" id="btnConfirmarRevelarEdit">
                    <i class="fa fa-unlock"></i> DESBLOQUEAR
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var passInput = document.getElementById('password');
    var btnToggle = document.getElementById('btnTogglePass');
    var iconPass = document.getElementById('iconPass');
    var tipoSelect = document.getElementById('tipo_select');
    var tipoInput = document.getElementById('tipo_dispositivo');

    // Sincronizar select de tipo con input
    tipoSelect.addEventListener('change', function() {
        if (this.value === 'OTRO') {
            tipoInput.value = '';
            tipoInput.focus();
        } else if (this.value) {
            tipoInput.value = this.value;
        }
    });

    // Si el usuario escribe manualmente en tipo, actualizar select si coincide
    tipoInput.addEventListener('input', function() {
        var val = this.value.toUpperCase();
        var found = false;
        for (var i = 0; i < tipoSelect.options.length; i++) {
            if (tipoSelect.options[i].value === val) {
                tipoSelect.selectedIndex = i;
                found = true;
                break;
            }
        }
        if (!found && val) {
            tipoSelect.value = 'OTRO';
        }
    });

    btnToggle.addEventListener('click', function() {
        if (passInput.type === 'password') {
            passInput.type = 'text';
            iconPass.classList.remove('fa-eye');
            iconPass.classList.add('fa-eye-slash');
        } else {
            passInput.type = 'password';
            iconPass.classList.remove('fa-eye-slash');
            iconPass.classList.add('fa-eye');
        }
    });

    // Vista previa de nueva foto
    var fotoInput = document.getElementById('foto');
    var previewBox = document.getElementById('foto-preview-box');
    var previewImg = document.getElementById('foto-preview-img');

    fotoInput.addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(evt) {
                previewImg.src = evt.target.result;
                previewBox.style.display = 'block';
            };
            reader.readAsDataURL(e.target.files[0]);
        } else {
            previewBox.style.display = 'none';
            previewImg.src = '';
        }
    });

    // Forzar mayúsculas en inputs de texto y textareas (EXCEPTO contraseñas e IP)
    document.addEventListener('input', function(e) {
        if ((e.target.tagName === 'INPUT' && (e.target.type === 'text' || e.target.type === 'search')) || e.target.tagName === 'TEXTAREA') {
            if (e.target.id !== 'ip' && e.target.id !== 'password' && e.target.id !== 'edit_login_password' && e.target.name !== 'password') {
                e.target.value = e.target.value.toUpperCase();
            }
        }
    });

    // Revelar actual en edit
    document.getElementById('btnVerActual').addEventListener('click', function() {
        document.getElementById('edit_login_password').value = '';
        document.getElementById('edit_error_pass').style.display = 'none';
        document.getElementById('edit_resultado_box').style.display = 'none';
        $('#modalRevelarPasswordEdit').modal('show');
        setTimeout(function() {
            document.getElementById('edit_login_password').focus();
        }, 500);
    });

    document.getElementById('edit_login_password').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('btnConfirmarRevelarEdit').click();
        }
    });

    document.getElementById('btnConfirmarRevelarEdit').addEventListener('click', function() {
        var loginPass = document.getElementById('edit_login_password').value.trim();
        var err = document.getElementById('edit_error_pass');
        var resBox = document.getElementById('edit_resultado_box');

        if (!loginPass) {
            err.textContent = 'INGRESE SU CONTRASEÑA DE LOGIN.';
            err.style.display = 'block';
            return;
        }

        err.style.display = 'none';

        fetch("{{ route('contrasenas_dispositivos.revelar', $registro->id, false) }}", {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ login_password: loginPass })
        })
        .then(function(res) {
            return res.text().then(function(raw) {
                var data = {};
                try {
                    data = raw ? JSON.parse(raw) : {};
                } catch (err) {
                    data = {};
                }
                return { status: res.status, data: data };
            });
        })
        .then(function(response) {
            if (response.status === 200 && response.data.success) {
                resBox.textContent = response.data.password;
                resBox.style.display = 'block';
            } else {
                var msg = (response.data && response.data.message) ? response.data.message : 'CONTRASEÑA INCORRECTA.';
                if (response.status === 419) {
                    msg = 'SU SESIÓN DE SEGURIDAD EXPIRÓ. RECARGUE LA PÁGINA E INTENTE NUEVAMENTE.';
                } else if (response.status === 429) {
                    msg = 'DEMASIADOS INTENTOS SEGUIDOS. ESPERE UN MINUTO E INTENTE DE NUEVO.';
                }
                err.textContent = msg;
                err.style.display = 'block';
            }
        })
        .catch(function() {
            err.textContent = 'ERROR AL COMUNICARSE CON EL SERVIDOR.';
            err.style.display = 'block';
        });
    });
});
</script>
@endsection
