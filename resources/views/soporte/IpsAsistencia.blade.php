@extends('layouts.soporte')
@section('title', 'IPs Permitidas para Asistencia')
@section('cabecera', 'IPs Permitidas para Asistencia Técnica')

@section('content')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --primary-blue: #004182;
        --primary-dark: #003162;
        --border-color: #e2e8f0;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --success-green: #10b981;
        --warning-amber: #f59e0b;
        --danger-red: #ef4444;
    }

    .ip-wrapper {
        padding: 10px 15px 35px;
    }

    .ip-head-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        padding: 20px 24px;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .head-title-box {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .head-icon-circle {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background: #eff6ff;
        color: var(--primary-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .head-title-box h1 {
        margin: 0;
        font-size: 21px;
        font-weight: 700;
        color: var(--primary-blue);
        line-height: 1.2;
    }

    .head-title-box p {
        margin: 4px 0 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    .badge-ip-current {
        background: var(--primary-dark);
        color: #ffffff;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 12.5px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .card-modern {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        margin-bottom: 24px;
        overflow: hidden;
    }

    .card-modern-header {
        background-color: var(--primary-blue);
        color: #ffffff;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-modern-header h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: #ffffff !important;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-modern-body {
        padding: 20px;
    }

    .form-control-modern {
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        font-size: 13px;
        padding: 8px 12px;
        width: 100%;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control-modern:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(0, 65, 130, 0.15);
        outline: none;
    }

    .table-modern thead th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 14px;
        border-bottom: 2px solid var(--border-color);
        vertical-align: middle;
    }

    .table-modern tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        border-top: 1px solid var(--border-color);
    }

    .code-ip {
        font-family: monospace;
        font-size: 13.5px;
        font-weight: 700;
        color: var(--primary-blue);
        background: #f1f5f9;
        padding: 3px 8px;
        border-radius: 4px;
        border: 1px solid #cbd5e1;
    }

    .btn-action-primary {
        background-color: var(--primary-blue);
        color: #ffffff !important;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-action-primary:hover {
        background-color: var(--primary-dark);
    }

    .info-banner {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #1e40af;
        font-size: 13px;
        line-height: 1.5;
    }
</style>

<div class="container-fluid ip-wrapper">

    <!-- CABECERA -->
    <div class="ip-head-card">
        <div class="head-title-box">
            <div class="head-icon-circle">
                <i class="fa fa-shield"></i>
            </div>
            <div>
                <h1>Configuración de Redes e IPs Permitidas</h1>
                <p>Gestión de prefijos y rangos de red autorizados para la marcación de asistencia técnica.</p>
            </div>
        </div>
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <a href="{{ url('tecnico/soporte/asistencia/listado') }}" class="btn btn-sm btn-outline-secondary" style="background: #ffffff; border: 1px solid #cbd5e1; color: #475569; padding: 7px 12px; border-radius: 8px; font-weight: 600; font-size: 12.5px; text-decoration: none;">
                <i class="fa fa-arrow-left"></i> Listado
            </a>
            <div class="badge-ip-current" title="Dirección IP pública/privada de su conexión actual">
                <i class="fa fa-wifi"></i> Tu IP Actual: <strong>{{ $currentIp }}</strong>
            </div>
        </div>
    </div>

    <!-- BANNER EXPLICATIVO -->
    <div class="info-banner">
        <i class="fa fa-info-circle" style="font-size: 20px; margin-top: 2px;"></i>
        <div>
            <strong>¿Cómo funciona la validación por IP?</strong><br>
            El sistema evalúa si la IP del técnico comienza con alguno de los <strong>prefijos autorizados</strong> (por ejemplo: <code>190.217.19.</code>, <code>190.217.24.</code>, <code>190.217.80.</code>). Cualquier usuario conectado a una de estas redes podrá marcar asistencia.<br>
            <em>Nota: Los usuarios con rol <strong>VIAJERO</strong> o <strong>COORDINADOR</strong> están exentos de la restricción de red y pueden marcar asistencia desde cualquier ubicación.</em>
        </div>
    </div>

    <div class="row">
        <!-- COLUMNA IZQUIERDA: FORMULARIO AGREGAR IP -->
        <div class="col-md-5">
            <div class="card-modern">
                <div class="card-modern-header">
                    <h3><i class="fa fa-plus-circle"></i> Registrar Nueva Red / Prefijo IP</h3>
                </div>
                <div class="card-modern-body">
                    <form id="formCrearIp" action="{{ url('tecnico/soporte/asistencia/ips/store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label style="font-weight: 600; font-size: 13px; color: #334155;">
                                * Prefijo o Rango IP:
                            </label>
                            <input type="text" 
                                   name="ip_prefijo" 
                                   id="inputPrefijo" 
                                   class="form-control-modern @error('ip_prefijo') is-invalid @enderror" 
                                   placeholder="Ej: 190.217.19. o 190.217.50." 
                                   value="{{ old('ip_prefijo') }}" 
                                   required>
                            <small style="color: #64748b; font-size: 11.5px; display: block; margin-top: 4px;">
                                Ingrese los primeros octetos terminados en punto (ej: <code>190.217.19.</code>).
                            </small>
                            @error('ip_prefijo')
                                <small class="text-danger"><strong>{{ $message }}</strong></small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label style="font-weight: 600; font-size: 13px; color: #334155;">
                                Descripción / Sede:
                            </label>
                            <input type="text" 
                                   name="descripcion" 
                                   id="inputDescripcion" 
                                   class="form-control-modern @error('descripcion') is-invalid @enderror" 
                                   placeholder="Ej: Palacio de Justicia - Sala de Red" 
                                   value="{{ old('descripcion') }}">
                        </div>

                        <div style="margin-bottom: 18px; display: flex; gap: 8px;">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="usarMiIpActual('{{ $currentIp }}')" style="font-size: 11.5px; border-radius: 6px;">
                                <i class="fa fa-magic"></i> Extraer prefijo de mi IP actual
                            </button>
                        </div>

                        <button type="submit" class="btn-action-primary" style="width: 100%; justify-content: center;">
                            <i class="fa fa-save"></i> Guardar Prefijo Autorizado
                        </button>
                    </form>
                </div>
            </div>

            <!-- PROBADOR / SIMULADOR DE IP -->
            <div class="card-modern">
                <div class="card-modern-header" style="background-color: #334155;">
                    <h3><i class="fa fa-flask"></i> Probador de Acceso por IP</h3>
                </div>
                <div class="card-modern-body">
                    <p style="font-size: 12.5px; color: #64748b; margin-bottom: 12px;">
                        Escriba cualquier dirección IP para verificar si actualmente estaría autorizada para marcar asistencia según los prefijos activos:
                    </p>
                    <div style="display: flex; gap: 8px;">
                        <input type="text" id="ipTestInput" class="form-control-modern" placeholder="Ej: 190.217.19.45" value="{{ $currentIp }}">
                        <button type="button" class="btn btn-primary" onclick="probarIp()" style="background-color: var(--primary-blue); border: none; border-radius: 8px; font-weight: 600; font-size: 12.5px; white-space: nowrap;">
                            Verificar
                        </button>
                    </div>
                    <div id="testResult" style="margin-top: 12px; display: none;"></div>
                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA: TABLA DE PREFIJOS REGISTRADOS -->
        <div class="col-md-7">
            <div class="card-modern">
                <div class="card-modern-header">
                    <h3><i class="fa fa-list"></i> Redes y Prefijos Registrados ({{ count($ips) }})</h3>
                </div>
                <div class="card-modern-body" style="padding: 0;">
                    <div class="table-responsive">
                        <table class="table table-hover table-modern" style="margin-bottom: 0;">
                            <thead>
                                <tr>
                                    <th>PREFIJO IP</th>
                                    <th>SEDE / DESCRIPCIÓN</th>
                                    <th>ESTADO</th>
                                    <th>REGISTRADO POR</th>
                                    <th style="text-align: center; width: 110px;">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($ips) > 0)
                                    @foreach($ips as $item)
                                        <tr>
                                            <td>
                                                <span class="code-ip">{{ $item->ip_prefijo }}</span>
                                            </td>
                                            <td>
                                                <div style="font-weight: 600; color: #0f172a; font-size: 13px;">{{ $item->descripcion ?: 'Red Autorizada' }}</div>
                                                <small style="color: #94a3b8; font-size: 10.5px;">ID: #{{ $item->id }}</small>
                                            </td>
                                            <td>
                                                @if($item->activo)
                                                    <span class="badge" style="background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; font-weight: 600; padding: 4px 8px; border-radius: 6px;">
                                                        <i class="fa fa-check-circle"></i> Activo
                                                    </span>
                                                @else
                                                    <span class="badge" style="background-color: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; font-weight: 600; padding: 4px 8px; border-radius: 6px;">
                                                        <i class="fa fa-ban"></i> Inactivo
                                                    </span>
                                                @endif
                                            </td>
                                            <td style="font-size: 12px; color: #64748b;">
                                                {{ $item->creado_por ?: 'Sistema' }}
                                            </td>
                                            <td style="text-align: center; white-space: nowrap;">
                                                <!-- Botón Activar / Desactivar -->
                                                <form action="{{ url('tecnico/soporte/asistencia/ips/toggle/' . $item->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirmarCambioEstado(event, this, {{ $item->activo ? 'true' : 'false' }}, '{{ $item->ip_prefijo }}');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-xs {{ $item->activo ? 'btn-warning' : 'btn-success' }}" title="{{ $item->activo ? 'Desactivar red' : 'Activar red' }}" style="padding: 4px 8px; border-radius: 4px;">
                                                        <i class="fa {{ $item->activo ? 'fa-pause' : 'fa-play' }}"></i>
                                                    </button>
                                                </form>

                                                <!-- Botón Eliminar -->
                                                <form action="{{ url('tecnico/soporte/asistencia/ips/destroy/' . $item->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirmarEliminacion(event, this, '{{ $item->ip_prefijo }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-xs btn-danger" title="Eliminar prefijo" style="padding: 4px 8px; border-radius: 4px;">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                             </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 30px; color: #94a3b8;">
                                            No hay prefijos IP configurados.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const ipsActivasJson = @json($ips->where('activo', 1)->pluck('ip_prefijo')->values());

    function usarMiIpActual(ip) {
        if (!ip) return;
        const parts = ip.split('.');
        if (parts.length >= 3) {
            const pref = parts[0] + '.' + parts[1] + '.' + parts[2] + '.';
            document.getElementById('inputPrefijo').value = pref;
            document.getElementById('inputDescripcion').value = 'Mi Ubicación Actual (' + parts[0] + '.' + parts[1] + ')';
            Swal.fire({
                icon: 'info',
                title: 'Prefijo Extraído',
                text: `Se ha cargado el prefijo [${pref}] de su IP actual.`,
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: false
            });
        } else {
            document.getElementById('inputPrefijo').value = ip;
        }
    }

    function probarIp() {
        const input = document.getElementById('ipTestInput').value.trim();
        const box = document.getElementById('testResult');
        if (!input) {
            Swal.fire({
                icon: 'warning',
                title: 'Ingrese una Dirección IP',
                text: 'Por favor escriba una IP válida en el campo para verificarla.',
                confirmButtonColor: '#004182'
            });
            return;
        }

        let match = null;
        for (let i = 0; i < ipsActivasJson.length; i++) {
            const pref = ipsActivasJson[i].trim();
            if (input.indexOf(pref) === 0) {
                match = pref;
                break;
            }
        }

        box.style.display = 'block';
        if (match) {
            box.innerHTML = `
                <div style="background: #dcfce7; border: 1px solid #86efac; border-radius: 8px; padding: 10px 14px; color: #166534; font-size: 13px;">
                    <i class="fa fa-check-circle"></i> <strong>¡IP Autorizada!</strong><br>
                    La IP <code>${input}</code> coincide con el prefijo activo <code>${match}</code>. Los técnicos podrán registrar asistencia desde esta red.
                </div>
            `;
            Swal.fire({
                icon: 'success',
                title: '¡IP Autorizada!',
                html: `La IP <b>${input}</b> coincide con el prefijo activo <b>${match}</b>.<br><br>Los técnicos podrán marcar asistencia normalmente desde esta red.`,
                confirmButtonColor: '#004182',
                confirmButtonText: 'Excelente'
            });
        } else {
            box.innerHTML = `
                <div style="background: #fee2e2; border: 1px solid #fca5a5; border-radius: 8px; padding: 10px 14px; color: #991b1b; font-size: 13px;">
                    <i class="fa fa-times-circle"></i> <strong>IP NO Autorizada</strong><br>
                    La IP <code>${input}</code> no coincide con ningún prefijo activo. Los técnicos verán el acceso bloqueado (salvo que tengan rol VIAJERO o COORDINADOR).
                </div>
            `;
            Swal.fire({
                icon: 'error',
                title: 'IP No Autorizada',
                html: `La IP <b>${input}</b> no coincide con ningún prefijo activo.<br><br>Los técnicos verán la marcación bloqueada a menos que tengan rol <b>VIAJERO</b> o <b>COORDINADOR</b>.`,
                confirmButtonColor: '#004182',
                confirmButtonText: 'Entendido'
            });
        }
    }

    function confirmarCambioEstado(e, form, estadoActual, prefijo) {
        e.preventDefault();
        const accion = estadoActual ? 'desactivar' : 'activar';
        Swal.fire({
            title: `¿${accion.charAt(0).toUpperCase() + accion.slice(1)} red?`,
            text: `¿Desea ${accion} el prefijo [${prefijo}] para la marcación de asistencias?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: `Sí, ${accion}`,
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#004182',
            cancelButtonColor: '#64748b'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }

    function confirmarEliminacion(e, form, prefijo) {
        e.preventDefault();
        Swal.fire({
            title: '¿Eliminar prefijo IP?',
            text: `Se eliminará el prefijo [${prefijo}] de la lista de redes autorizadas.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const formCrear = document.getElementById('formCrearIp');
        if (formCrear) {
            formCrear.addEventListener('submit', function(e) {
                const inputPref = document.getElementById('inputPrefijo');
                if (!inputPref || !inputPref.value.trim()) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Prefijo Requerido',
                        text: 'Por favor escriba el prefijo IP antes de guardar.',
                        confirmButtonColor: '#004182'
                    });
                }
            });
        }
    });
</script>
@endsection
