@extends('layouts.admin')

@section('title', 'PROTEGER CONTRASEÑA DE DISPOSITIVO')
@section('cabecera', 'CONTRASEÑAS DE DISPOSITIVOS')

@section('content')
@include('alerts.success')
@include('alerts.request')

<style>
    .uppercase-input {
        text-transform: uppercase !important;
    }
</style>

<div class="row">
    <div class="col-md-10 col-md-offset-1">
        <div class="box box-primary" style="border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
            <div class="box-header with-border" style="padding: 15px 20px; background: #f8fafc;">
                <h3 class="box-title" style="font-weight: 600; color: #1e293b;">
                    <i class="fa fa-shield text-primary" style="margin-right: 8px;"></i>
                    REGISTRAR Y PROTEGER CONTRASEÑA DE DISPOSITIVO
                </h3>
                <div class="box-tools pull-right">
                    <a href="{{ route('contrasenas_dispositivos.index') }}" class="btn btn-default btn-sm btn-flat">
                        <i class="fa fa-arrow-left"></i> VOLVER AL LISTADO
                    </a>
                </div>
            </div>

            <form action="{{ route('contrasenas_dispositivos.store', [], false) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="box-body" style="padding: 25px 30px;">
                    <div class="alert alert-info" style="font-size: 13px; border-left: 4px solid #0284c7; margin-bottom: 25px;">
                        <i class="fa fa-lock"></i> <strong>PROTECCIÓN CRIPTOGRÁFICA:</strong> INGRESE LA CONTRASEÑA CONFIGURADA EN EL DISPOSITIVO O APLICACIÓN. SE ALMACENARÁ CON CIFRADO <strong>AES-256</strong>. TODOS LOS CAMPOS DE TEXTO SE REGISTRAN EN <strong>MAYÚSCULAS</strong>.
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
                                       value="{{ old('ciudad') }}" 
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
                                       value="{{ old('edificio') }}" 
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
                                       value="{{ old('piso') }}" 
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
                                <div style="display: flex; gap: 6px;">
                                    <select id="tipo_select" class="form-control uppercase-input" style="width: 50%;">
                                        <option value="">-- SELECCIONAR --</option>
                                        <option value="SWICHE" {{ old('tipo_dispositivo') == 'SWICHE' ? 'selected' : '' }}>SWICHE</option>
                                        <option value="SERVIDOR" {{ old('tipo_dispositivo') == 'SERVIDOR' ? 'selected' : '' }}>SERVIDOR</option>
                                        <option value="CCTV" {{ old('tipo_dispositivo') == 'CCTV' ? 'selected' : '' }}>CCTV</option>
                                        <option value="APLICACION" {{ old('tipo_dispositivo') == 'APLICACION' ? 'selected' : '' }}>APLICACION</option>
                                        <option value="OTRO">OTRO...</option>
                                    </select>
                                    <input type="text" 
                                           name="tipo_dispositivo" 
                                           id="tipo_dispositivo" 
                                           class="form-control uppercase-input" 
                                           placeholder="TIPO..." 
                                           value="{{ old('tipo_dispositivo') }}" 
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
                                       placeholder="EJ: CISCO CATALYST 2960, MIKROTIK CCR, HIKVISION NVR..." 
                                       value="{{ old('dispositivo') }}" 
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
                                       placeholder="EJ: 192.168.1.1" 
                                       value="{{ old('ip') }}">
                                @if($errors->has('ip'))
                                    <span class="help-block">{{ $errors->first('ip') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Contraseña del dispositivo -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group {{ $errors->has('password') ? 'has-error' : '' }}">
                                <label for="password" class="control-label">
                                    <i class="fa fa-key text-success"></i> CONTRASEÑA DEL DISPOSITIVO <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" 
                                           name="password" 
                                           id="password" 
                                           class="form-control" 
                                           placeholder="Escriba la contraseña tal cual (respeta mayúsculas y minúsculas)..." 
                                           required 
                                           style="font-family: Consolas, monospace; font-size: 15px; text-transform: none !important;">
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-default btn-flat" id="btnTogglePass" title="Ver / Ocultar">
                                            <i class="fa fa-eye" id="iconPass"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="help-block text-muted" style="font-size: 12px;">
                                    <i class="fa fa-lock text-primary"></i> LA CONTRASEÑA NO SE MODIFICA: SE CONSERVA TAL CUAL COMO SE INGRESA (MAYÚSCULAS/MINÚSCULAS) Y SE ENCRIPTA CON AES-256 AL GUARDAR.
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
                                <input type="file" name="foto" id="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                                <span class="help-block text-muted" style="font-size: 12px;">
                                    <i class="fa fa-info-circle"></i> PUEDE ADJUNTAR UNA FOTO DEL DISPOSITIVO FÍSICO, ETIQUETA DE SERIE O RACK (JPG, PNG, WEBP, MÁX 5MB).
                                </span>
                                @if($errors->has('foto'))
                                    <span class="help-block">{{ $errors->first('foto') }}</span>
                                @endif
                                <div id="foto-preview-box" style="display: none; margin-top: 10px;">
                                    <img id="foto-preview-img" src="" alt="VISTA PREVIA" style="max-height: 140px; border-radius: 6px; border: 1px solid #cbd5e1; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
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
                                          placeholder="EJ: USUARIO DE ACCESO (ADMIN), PUERTO (22/80/443), NOTAS TÉCNICAS...">{{ old('observaciones') }}</textarea>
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
                    <button type="submit" class="btn btn-success btn-flat" style="font-weight: 500;">
                        <i class="fa fa-lock"></i> GUARDAR Y PROTEGER CONTRASEÑA
                    </button>
                </div>
            </form>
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

    // Vista previa de imagen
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

    // Forzar mayúsculas en inputs de texto y textareas (EXCEPTO contraseña e IP)
    document.addEventListener('input', function(e) {
        if ((e.target.tagName === 'INPUT' && (e.target.type === 'text' || e.target.type === 'search')) || e.target.tagName === 'TEXTAREA') {
            if (e.target.id !== 'ip' && e.target.id !== 'password' && e.target.name !== 'password') {
                e.target.value = e.target.value.toUpperCase();
            }
        }
    });
});
</script>
@endsection
