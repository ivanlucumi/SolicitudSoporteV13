@extends('layouts.admin')

@section('title', 'CONTRASEÑAS DE DISPOSITIVOS')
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
    .card-custom {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        padding: 20px;
        margin-bottom: 25px;
        border-top: 3px solid #3c8dbc;
    }
    .uppercase-input {
        text-transform: uppercase !important;
    }
    .badge-ip {
        font-family: 'Consolas', 'Courier New', monospace;
        font-size: 12px;
        background-color: #1e293b;
        color: #38bdf8;
        padding: 3px 8px;
        border-radius: 4px;
        display: inline-block;
    }
    .badge-device {
        font-weight: 600;
        color: #1e3a8a;
        text-transform: uppercase;
    }
    .pass-masked {
        font-family: 'Consolas', 'Courier New', monospace;
        letter-spacing: 2px;
        color: #64748b;
        font-size: 14px;
        font-weight: bold;
    }
    .pass-revealed {
        font-family: 'Consolas', 'Courier New', monospace;
        font-weight: bold;
        color: #0f766e;
        background: #ccfbf1;
        padding: 3px 8px;
        border-radius: 4px;
        border: 1px solid #5eead4;
        display: inline-block;
        font-size: 13px;
        letter-spacing: 0;
        text-transform: none !important;
    }
    .filter-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 20px;
    }
    .thumb-device {
        width: 36px;
        height: 36px;
        object-fit: cover;
        border-radius: 4px;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        transition: transform 0.15s ease;
    }
    .thumb-device:hover {
        transform: scale(1.15);
        border-color: #3b82f6;
    }
</style>

<div class="row" style="margin-bottom: 15px;">
    <div class="col-md-8 col-sm-6">
        <h3 style="margin: 0; font-weight: 600; color: #1e293b;">
            <i class="fa fa-shield text-primary" style="margin-right: 8px;"></i>
            CONTRASEÑAS PROTEGIDAS DE DISPOSITIVOS
        </h3>
        <p class="text-muted" style="margin-top: 4px; font-size: 13px;">
            <i class="fa fa-lock text-success"></i> CONTRASEÑAS CIFRADAS EN BASE DE DATOS. HAGA CLIC EN EL <i class="fa fa-eye text-primary"></i> OJO E INGRESE SU CONTRASEÑA DE LOGIN PARA VISUALIZARLA.
        </p>
    </div>
    <div class="col-md-4 col-sm-6 text-right">
        <a href="{{ route('contrasenas_dispositivos.create') }}" class="btn btn-success btn-flat" style="border-radius: 4px; padding: 8px 16px; font-weight: 500;">
            <i class="fa fa-plus-circle"></i> REGISTRAR CONTRASEÑA DE DISPOSITIVO
        </a>
    </div>
</div>

<!-- Filtros de búsqueda -->
<div class="filter-box">
    <form method="GET" action="{{ route('contrasenas_dispositivos.index') }}" class="form-horizontal">
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <label for="buscar" class="control-label" style="text-align: left; display: block; margin-bottom: 4px;">BUSCAR</label>
                <input type="text" 
                       name="buscar" 
                       id="buscar" 
                       class="form-control input-sm uppercase-input" 
                       placeholder="DISPOSITIVO, IP, PISO..." 
                       value="{{ request('buscar') }}" 
                       oninput="this.value = this.value.toUpperCase()">
            </div>
            <div class="col-md-2 col-sm-6">
                <label for="tipo_dispositivo" class="control-label" style="text-align: left; display: block; margin-bottom: 4px;">TIPO</label>
                <select name="tipo_dispositivo" id="tipo_dispositivo" class="form-control input-sm select2">
                    <option value="">-- TODOS --</option>
                    @foreach($tiposDispositivos as $t)
                        <option value="{{ $t }}" {{ request('tipo_dispositivo') == $t ? 'selected' : '' }}>
                            {{ $t }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label for="ciudad" class="control-label" style="text-align: left; display: block; margin-bottom: 4px;">CIUDAD</label>
                <select name="ciudad" id="ciudad" class="form-control input-sm select2">
                    <option value="">-- TODAS LAS CIUDADES --</option>
                    @foreach($ciudades as $c)
                        <option value="{{ mb_strtoupper($c->nombreCiudad, 'UTF-8') }}" {{ request('ciudad') == $c->nombreCiudad || request('ciudad') == mb_strtoupper($c->nombreCiudad, 'UTF-8') ? 'selected' : '' }}>
                            {{ mb_strtoupper($c->nombreCiudad, 'UTF-8') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label for="edificio" class="control-label" style="text-align: left; display: block; margin-bottom: 4px;">EDIFICIO</label>
                <select name="edificio" id="edificio" class="form-control input-sm select2">
                    <option value="">-- TODOS LOS EDIFICIOS --</option>
                    @foreach($edificios as $e)
                        <option value="{{ mb_strtoupper($e->nombre_edificio, 'UTF-8') }}" {{ request('edificio') == $e->nombre_edificio || request('edificio') == mb_strtoupper($e->nombre_edificio, 'UTF-8') ? 'selected' : '' }}>
                            {{ mb_strtoupper($e->nombre_edificio, 'UTF-8') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6" style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary btn-sm btn-flat">
                    <i class="fa fa-search"></i> FILTRAR
                </button>
                @if(request()->hasAny(['buscar', 'tipo_dispositivo', 'ciudad', 'edificio']))
                    <a href="{{ route('contrasenas_dispositivos.index') }}" class="btn btn-default btn-sm btn-flat" title="Limpiar filtros">
                        <i class="fa fa-times"></i> LIMPIAR
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Tabla de registros -->
<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-hover table-striped table-bordered" style="vertical-align: middle;">
            <thead style="background-color: #2c3e50; color: #fff;">
                <tr>
                    <th style="width: 35px; text-align: center;">#</th>
                    <th style="width: 45px; text-align: center;">FOTO</th>
                    <th>CIUDAD</th>
                    <th>EDIFICIO</th>
                    <th>PISO</th>
                    <th>TIPO</th>
                    <th>DISPOSITIVO</th>
                    <th>DIRECCIÓN IP</th>
                    <th style="min-width: 190px;">CONTRASEÑA</th>
                    <th>OBSERVACIONES</th>
                    <th style="width: 100px; text-align: center;">ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registros as $item)
                    <tr id="row-{{ $item->id }}">
                        <td style="text-align: center; vertical-align: middle; color: #7f8c8d;">
                            {{ $loop->iteration + ($registros->currentPage() - 1) * $registros->perPage() }}
                        </td>
                        <!-- Foto del Dispositivo (Filesystem) -->
                        <td style="text-align: center; vertical-align: middle;">
                            @if($item->foto && $item->foto_url)
                                <img src="{{ $item->foto_url }}" 
                                     alt="FOTO" 
                                     class="thumb-device btn-ver-foto" 
                                     data-src="{{ $item->foto_url }}" 
                                     data-title="{{ mb_strtoupper($item->dispositivo, 'UTF-8') }} - {{ mb_strtoupper($item->ciudad, 'UTF-8') }}" 
                                     title="VER FOTO DEL DISPOSITIVO">
                            @else
                                <span class="text-muted" title="SIN FOTO"><i class="fa fa-camera-slash" style="opacity: 0.4;"></i></span>
                            @endif
                        </td>
                        <td style="vertical-align: middle; text-transform: uppercase;">
                            <span class="label label-info" style="font-size: 11px; padding: 3px 6px;">
                                <i class="fa fa-map-marker"></i> {{ mb_strtoupper($item->ciudad, 'UTF-8') }}
                            </span>
                        </td>
                        <td style="vertical-align: middle; text-transform: uppercase;">
                            <i class="fa fa-building-o text-muted"></i> {{ mb_strtoupper($item->edificio, 'UTF-8') }}
                        </td>
                        <td style="vertical-align: middle; text-transform: uppercase;">
                            <i class="fa fa-level-up text-muted"></i> {{ mb_strtoupper($item->piso, 'UTF-8') }}
                        </td>
                        <!-- Tipo de Dispositivo -->
                        <td style="vertical-align: middle; text-transform: uppercase;">
                            @php
                                $tipo = mb_strtoupper($item->tipo_dispositivo ?? 'OTRO', 'UTF-8');
                                $badgeClass = match($tipo) {
                                    'SWICHE' => 'label-primary',
                                    'SERVIDOR' => 'label-danger',
                                    'CCTV' => 'label-warning',
                                    'APLICACION' => 'label-success',
                                    default => 'label-default'
                                };
                                $icono = match($tipo) {
                                    'SWICHE' => 'fa-sitemap',
                                    'SERVIDOR' => 'fa-server',
                                    'CCTV' => 'fa-video-camera',
                                    'APLICACION' => 'fa-window-maximize',
                                    default => 'fa-hdd-o'
                                };
                            @endphp
                            <span class="label {{ $badgeClass }}" style="font-size: 11px; padding: 4px 7px;">
                                <i class="fa {{ $icono }}"></i> {{ $tipo }}
                            </span>
                        </td>
                        <td style="vertical-align: middle; text-transform: uppercase;">
                            <span class="badge-device">
                                {{ mb_strtoupper($item->dispositivo, 'UTF-8') }}
                            </span>
                        </td>
                        <td style="vertical-align: middle;">
                            @if($item->ip)
                                <span class="badge-ip">
                                    <i class="fa fa-sitemap" style="font-size: 10px;"></i> {{ $item->ip }}
                                </span>
                            @else
                                <span class="text-muted" style="font-size: 12px; font-style: italic;">SIN IP</span>
                            @endif
                        </td>
                        <!-- Contraseña con botón de ojo para verla -->
                        <td style="vertical-align: middle;" id="pass-td-{{ $item->id }}">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span class="pass-masked" id="pass-txt-{{ $item->id }}" data-status="masked">••••••••••••</span>
                                <button type="button" 
                                        class="btn btn-default btn-xs btn-ojo-pass" 
                                        data-id="{{ $item->id }}" 
                                        data-dispositivo="{{ mb_strtoupper($item->dispositivo, 'UTF-8') }}" 
                                        data-ip="{{ $item->ip ?? 'SIN IP' }}"
                                        title="VER / OCULTAR CONTRASEÑA"
                                        style="border-radius: 4px; padding: 3px 8px; border-color: #cbd5e1;">
                                    <i class="fa fa-eye text-primary" id="icon-ojo-{{ $item->id }}"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-default btn-xs btn-copiar-pass" 
                                        id="btn-copiar-{{ $item->id }}" 
                                        data-id="{{ $item->id }}"
                                        title="COPIAR CONTRASEÑA" 
                                        style="display: none; border-radius: 4px; padding: 3px 7px; border-color: #cbd5e1;">
                                    <i class="fa fa-copy text-success"></i>
                                </button>
                            </div>
                        </td>
                        <td style="vertical-align: middle; text-transform: uppercase;">
                            @if($item->observaciones)
                                <span title="{{ mb_strtoupper($item->observaciones, 'UTF-8') }}" style="cursor: help;">
                                    {{ mb_strtoupper(\Illuminate\Support\Str::limit($item->observaciones, 30), 'UTF-8') }}
                                </span>
                            @else
                                <span class="text-muted" style="font-style: italic; font-size: 12px;">SIN OBSERVACIONES</span>
                            @endif
                        </td>
                        <td style="text-align: center; vertical-align: middle;">
                            <div class="btn-group" role="group">
                                <a href="{{ route('contrasenas_dispositivos.edit', $item->id) }}" class="btn btn-sm btn-primary" title="EDITAR" style="border-radius: 3px 0 0 3px;">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger btn-delete" 
                                        data-id="{{ $item->id }}" 
                                        data-dispositivo="{{ mb_strtoupper($item->dispositivo, 'UTF-8') }}"
                                        data-ciudad="{{ mb_strtoupper($item->ciudad, 'UTF-8') }}"
                                        title="ELIMINAR" style="border-radius: 0 3px 3px 0;">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center" style="padding: 30px; color: #7f8c8d;">
                            <i class="fa fa-info-circle fa-2x" style="margin-bottom: 10px; display: block; color: #94a3b8;"></i>
                            NO HAY CONTRASEÑAS DE DISPOSITIVOS REGISTRADAS CON LOS FILTROS SELECCIONADOS.
                            <br><br>
                            <a href="{{ route('contrasenas_dispositivos.create') }}" class="btn btn-sm btn-success">
                                <i class="fa fa-plus-circle"></i> REGISTRAR PRIMERA CONTRASEÑA
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="row">
        <div class="col-md-6 text-muted" style="padding-top: 15px; font-size: 13px;">
            MOSTRANDO <strong>{{ $registros->firstItem() ?? 0 }}</strong> A <strong>{{ $registros->lastItem() ?? 0 }}</strong> DE <strong>{{ $registros->total() }}</strong> DISPOSITIVOS
        </div>
        <div class="col-md-6 text-right">
            {{ $registros->links() }}
        </div>
    </div>
</div>

<!-- Modal para Ver Foto en Tamaño Grande -->
<div class="modal fade" id="modalFotoDispositivo" tabindex="-1" role="dialog" aria-labelledby="modalFotoTitle">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
            <div class="modal-header" style="background-color: #1e293b; color: #fff; padding: 12px 18px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalFotoTitle" style="font-weight: 600; font-size: 15px;">
                    <i class="fa fa-camera text-primary"></i> FOTO DEL DISPOSITIVO
                </h4>
            </div>
            <div class="modal-body text-center" style="padding: 15px; background: #0f172a;">
                <img id="modalFotoImg" src="" alt="FOTO DISPOSITIVO" style="max-width: 100%; max-height: 500px; border-radius: 4px; box-shadow: 0 4px 15px rgba(0,0,0,0.4);">
            </div>
            <div class="modal-footer" style="padding: 10px 18px; background: #f8fafc;">
                <a id="modalFotoDescarga" href="" target="_blank" class="btn btn-primary btn-sm btn-flat">
                    <i class="fa fa-external-link"></i> ABRIR EN PESTAÑA NUEVA
                </a>
                <button type="button" class="btn btn-default btn-sm btn-flat" data-dismiss="modal">CERRAR</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Confirmar Contraseña del Login -->
<div class="modal fade" id="modalConfirmarLogin" tabindex="-1" role="dialog" aria-labelledby="modalConfirmarLoginLabel" data-backdrop="static">
    <div class="modal-dialog modal-sm" role="document" style="max-width: 380px;">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden; box-shadow: 0 5px 25px rgba(0,0,0,0.3);">
            <div class="modal-header" style="background-color: #1e293b; color: #fff; padding: 12px 18px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalConfirmarLoginLabel" style="font-weight: 600; font-size: 15px;">
                    <i class="fa fa-shield text-warning" style="margin-right: 6px;"></i> CONFIRMAR CONTRASEÑA
                </h4>
            </div>
            <form id="formConfirmarLogin" method="POST" action="" autocomplete="off">
                @csrf
                <input type="hidden" id="login_target_id" value="">
                
                <div class="modal-body" style="padding: 18px;">
                    <p style="font-size: 13px; color: #475569; margin-bottom: 12px;">
                        PARA VISUALIZAR LA CONTRASEÑA DE <strong id="login_modal_disp_name" class="text-primary"></strong>, CONFIRME SU CONTRASEÑA DE LOGIN:
                    </p>

                    <div class="form-group" style="margin-bottom: 8px;">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-lock text-muted"></i></span>
                            <input type="password" 
                                   class="form-control" 
                                   id="input_login_pass" 
                                   placeholder="Contraseña del login..." 
                                   required 
                                   autofocus
                                   style="text-transform: none !important;">
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button" id="btnToggleLoginPass" title="Ver / Ocultar">
                                    <i class="fa fa-eye" id="iconLoginEye"></i>
                                </button>
                            </span>
                        </div>
                        <span class="help-block text-danger" id="login_pass_error" style="display: none; font-size: 12px; font-weight: bold; margin-top: 5px;"></span>
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 10px 18px;">
                    <button type="button" class="btn btn-default btn-sm btn-flat" data-dismiss="modal">CANCELAR</button>
                    <button type="submit" class="btn btn-primary btn-sm btn-flat" id="btnConfirmarSubmit">
                        <span id="btnSubmitText"><i class="fa fa-unlock"></i> DESBLOQUEAR</span>
                        <span id="btnSubmitSpinner" style="display: none;"><i class="fa fa-spinner fa-spin"></i> VERIFICANDO...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para Confirmar Eliminación -->
<div class="modal fade" id="modalEliminarRegistro" tabindex="-1" role="dialog" aria-labelledby="modalEliminarLabel">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
            <div class="modal-header" style="background-color: #dc2626; color: #fff; padding: 12px 15px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalEliminarLabel" style="font-weight: 600; font-size: 15px;">
                    <i class="fa fa-exclamation-triangle"></i> CONFIRMAR ELIMINACIÓN
                </h4>
            </div>
            <form id="formEliminar" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-body" style="padding: 15px;">
                    <p style="margin: 0; font-size: 13px; color: #374151;">
                        ¿ESTÁ SEGURO DE ELIMINAR EL REGISTRO DE CONTRASEÑA PARA:
                        <br><strong id="delete-device-name" class="text-danger" style="display: block; margin-top: 6px;"></strong>
                        <small id="delete-device-city" class="text-muted"></small>
                    </p>
                </div>
                <div class="modal-footer" style="padding: 10px 15px; background: #f9fafb;">
                    <button type="button" class="btn btn-default btn-sm btn-flat" data-dismiss="modal">CANCELAR</button>
                    <button type="submit" class="btn btn-danger btn-sm btn-flat">
                        <i class="fa fa-trash"></i> ELIMINAR
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var revealedPasswords = {}; // Caché local en memoria para contraseñas ya desbloqueadas en esta página
    var modalLogin = $('#modalConfirmarLogin');
    var inputLoginPass = document.getElementById('input_login_pass');
    var errorSpan = document.getElementById('login_pass_error');
    var btnSubmit = document.getElementById('btnConfirmarSubmit');
    var activeTargetId = null;

    // Ver foto ampliada
    $(document).on('click', '.btn-ver-foto', function() {
        var src = $(this).data('src');
        var title = $(this).data('title');
        document.getElementById('modalFotoImg').src = src;
        document.getElementById('modalFotoTitle').innerHTML = '<i class="fa fa-camera text-primary"></i> ' + title;
        document.getElementById('modalFotoDescarga').href = src;
        $('#modalFotoDispositivo').modal('show');
    });

    // Toggle para ver lo que se escribe en el input de la contraseña del login
    document.getElementById('btnToggleLoginPass').addEventListener('click', function() {
        var icon = document.getElementById('iconLoginEye');
        if (inputLoginPass.type === 'password') {
            inputLoginPass.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            inputLoginPass.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });

    // Clic en el botón del OJO en la tabla
    $(document).on('click', '.btn-ojo-pass', function() {
        var id = $(this).data('id');
        var dispositivo = $(this).data('dispositivo');
        var txtElement = document.getElementById('pass-txt-' + id);
        var iconElement = document.getElementById('icon-ojo-' + id);
        var copyBtn = document.getElementById('btn-copiar-' + id);

        // Si ya está descifrada en memoria
        if (revealedPasswords[id]) {
            var currentStatus = txtElement.getAttribute('data-status');
            if (currentStatus === 'revealed') {
                // Ocultar de nuevo
                txtElement.textContent = '••••••••••••';
                txtElement.className = 'pass-masked';
                txtElement.setAttribute('data-status', 'masked');
                iconElement.classList.remove('fa-eye-slash');
                iconElement.classList.add('fa-eye');
                iconElement.classList.remove('text-warning');
                iconElement.classList.add('text-primary');
                if (copyBtn) copyBtn.style.display = 'none';
            } else {
                // Volver a mostrar
                txtElement.textContent = revealedPasswords[id];
                txtElement.className = 'pass-revealed';
                txtElement.setAttribute('data-status', 'revealed');
                iconElement.classList.remove('fa-eye');
                iconElement.classList.add('fa-eye-slash');
                iconElement.classList.remove('text-primary');
                iconElement.classList.add('text-warning');
                if (copyBtn) copyBtn.style.display = 'inline-block';
            }
            return;
        }

        // Si no está descifrada, solicitar contraseña del login
        activeTargetId = id;
        document.getElementById('login_target_id').value = id;
        document.getElementById('formConfirmarLogin').action = "/administrador/contrasenas-dispositivos/" + id + "/revelar";
        document.getElementById('login_modal_disp_name').textContent = dispositivo;
        inputLoginPass.value = '';
        inputLoginPass.type = 'password';
        document.getElementById('iconLoginEye').classList.remove('fa-eye-slash');
        document.getElementById('iconLoginEye').classList.add('fa-eye');
        errorSpan.style.display = 'none';
        errorSpan.textContent = '';

        modalLogin.modal('show');
        setTimeout(function() {
            inputLoginPass.focus();
        }, 500);
    });

    // Enviar verificación de contraseña de login
    document.getElementById('formConfirmarLogin').addEventListener('submit', function(e) {
        e.preventDefault();
        var pass = inputLoginPass.value.trim();
        if (!pass) {
            errorSpan.textContent = 'INGRESE SU CONTRASEÑA DE LOGIN.';
            errorSpan.style.display = 'block';
            return;
        }

        errorSpan.style.display = 'none';
        document.getElementById('btnSubmitText').style.display = 'none';
        document.getElementById('btnSubmitSpinner').style.display = 'inline-block';
        btnSubmit.disabled = true;

        var url = "/administrador/contrasenas-dispositivos/" + activeTargetId + "/revelar";

        fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ login_password: pass })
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
            document.getElementById('btnSubmitText').style.display = 'inline-block';
            document.getElementById('btnSubmitSpinner').style.display = 'none';
            btnSubmit.disabled = false;

            if (response.status === 200 && response.data.success) {
                // Guardar en memoria
                revealedPasswords[activeTargetId] = response.data.password;

                // Revelar directamente en la tabla
                var txtElement = document.getElementById('pass-txt-' + activeTargetId);
                var iconElement = document.getElementById('icon-ojo-' + activeTargetId);
                var copyBtn = document.getElementById('btn-copiar-' + activeTargetId);

                if (txtElement) {
                    txtElement.textContent = response.data.password;
                    txtElement.className = 'pass-revealed';
                    txtElement.setAttribute('data-status', 'revealed');
                }
                if (iconElement) {
                    iconElement.classList.remove('fa-eye');
                    iconElement.classList.add('fa-eye-slash');
                    iconElement.classList.remove('text-primary');
                    iconElement.classList.add('text-warning');
                }
                if (copyBtn) {
                    copyBtn.style.display = 'inline-block';
                }

                modalLogin.modal('hide');
            } else {
                var msg = (response.data && response.data.message) ? response.data.message : 'CONTRASEÑA INCORRECTA.';
                if (response.status === 419) {
                    msg = 'SU SESIÓN DE SEGURIDAD EXPIRÓ. RECARGUE LA PÁGINA E INTENTE NUEVAMENTE.';
                } else if (response.status === 429) {
                    msg = 'DEMASIADOS INTENTOS SEGUIDOS. ESPERE UN MINUTO E INTENTE DE NUEVO.';
                }
                errorSpan.textContent = msg;
                errorSpan.style.display = 'block';
                inputLoginPass.select();
            }
        })
        .catch(function() {
            document.getElementById('btnSubmitText').style.display = 'inline-block';
            document.getElementById('btnSubmitSpinner').style.display = 'none';
            btnSubmit.disabled = false;
            errorSpan.textContent = 'ERROR AL COMUNICARSE CON EL SERVIDOR.';
            errorSpan.style.display = 'block';
        });
    });

    // Copiar al portapapeles desde el botón de la fila
    $(document).on('click', '.btn-copiar-pass', function() {
        var id = $(this).data('id');
        var pass = revealedPasswords[id];
        var btn = $(this);
        if (!pass) return;

        navigator.clipboard.writeText(pass).then(function() {
            btn.html('<i class="fa fa-check text-primary"></i>');
            setTimeout(function() {
                btn.html('<i class="fa fa-copy text-success"></i>');
            }, 2000);
        });
    });

    // Confirmación de eliminación
    $(document).on('click', '.btn-delete', function() {
        var id = $(this).data('id');
        var dispositivo = $(this).data('dispositivo');
        var ciudad = $(this).data('ciudad');

        var form = document.getElementById('formEliminar');
        form.action = "/administrador/contrasenas-dispositivos/" + id;

        document.getElementById('delete-device-name').textContent = dispositivo;
        document.getElementById('delete-device-city').textContent = 'UBICACIÓN: ' + ciudad;

        $('#modalEliminarRegistro').modal('show');
    });

    // Forzar mayúsculas en inputs de texto (EXCEPTO contraseñas e IP)
    document.addEventListener('input', function(e) {
        if (e.target.tagName === 'INPUT' && (e.target.type === 'text' || e.target.type === 'search')) {
            if (e.target.id !== 'ip' && e.target.id !== 'input_login_pass' && e.target.name !== 'password') {
                e.target.value = e.target.value.toUpperCase();
            }
        }
    });
});
</script>
@endsection
