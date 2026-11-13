@extends('layouts.admin')

@section('title', 'Cuentas y Canales de Envío de Correo')
@section('cabecera', 'Gestión Multi-Cuenta de Correo (Hosting, Amazon SES y Office 365)')

@section('content')
@if(session('message'))
    <div class="alert alert-success alert-dismissible" role="alert" style="border-radius: 6px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <i class="fa fa-check-circle"></i> {{ session('message') }}
    </div>
@endif

@if(session('error_mail'))
    <div class="alert alert-danger alert-dismissible" role="alert" style="border-radius: 6px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <i class="fa fa-exclamation-circle"></i> {{ session('error_mail') }}
    </div>
@endif

<style>
    .mail-admin-card {
        background: #FFFFFF;
        border: 1px solid #DEE2E6;
        border-top: 4px solid #003F75;
        border-radius: 8px;
        padding: 22px;
        margin-bottom: 20px;
    }
    .mail-summary-box {
        background: #F5F7FA;
        border: 1px solid #CBD5E1;
        border-left: 4px solid #003F75;
        border-radius: 6px;
        padding: 15px 18px;
        margin-bottom: 18px;
    }
    .mail-provider-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 14px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .mail-status-pill {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
    }
    .mail-status-on {
        background: #DCFCE7;
        color: #166534;
        border: 1px solid #86EFAC;
    }
    .mail-status-off {
        background: #F1F5F9;
        color: #64748B;
        border: 1px solid #CBD5E1;
    }
    .mail-action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }
</style>

<div class="mail-admin-card">
    <div class="row" style="margin-bottom: 18px; align-items: center;">
        <div class="col-md-7 col-xs-12">
            <h4 style="margin: 0; font-weight: 700; color: #003F75;">
                <i class="fa fa-envelope"></i> Cuentas de Correo Saliente y Canales de Envío
            </h4>
            <p style="margin: 5px 0 0; color: #667085; font-size: 13px;">
                Administre cuentas de <strong>Hosting Directo</strong> (<code>mail.disajcali.gov.co</code>), <strong>Amazon SES</strong> y <strong>Microsoft Office 365</strong>. Elija qué cuenta envía por defecto y defina respaldos automáticos si algún servidor falla.
            </p>
        </div>
        <div class="col-md-5 col-xs-12 text-right" style="margin-top: 8px;">
            <form action="{{ route('admin.cuentas_correo.sincronizar') }}" method="POST" style="display: inline-block; margin-right: 6px;">
                @csrf
                <button type="submit" class="btn btn-default" style="border-radius: 6px; font-weight: 600;">
                    <i class="fa fa-refresh"></i> Importar Perfiles (.env)
                </button>
            </form>
            <a href="{{ route('admin.cuentas_correo.create') }}" class="btn btn-primary" style="background-color: #003F75; border-color: #003F75; border-radius: 6px; font-weight: 600;">
                <i class="fa fa-plus-circle"></i> Nueva Cuenta de Correo
            </a>
        </div>
    </div>

    <div class="mail-summary-box">
        <div class="row">
            <div class="col-md-6">
                <div style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #667085;">Canal Principal Activo</div>
                @if($cuentaPrincipal)
                    <div style="margin-top: 4px; font-size: 15px; font-weight: 700; color: #1E293B;">
                        {{ $cuentaPrincipal->nombre }}
                        <span class="mail-provider-badge" style="background: {{ $cuentaPrincipal->proveedor_meta['badge_bg'] }}; color: {{ $cuentaPrincipal->proveedor_meta['badge_color'] }}; margin-left: 6px;">
                            {{ $cuentaPrincipal->proveedor_meta['short'] }}
                        </span>
                    </div>
                    <div style="font-size: 12px; color: #475569; margin-top: 3px;">
                        <strong>Remitente:</strong> {{ $cuentaPrincipal->from_address }} &bull;
                        <strong>SMTP:</strong> {{ $cuentaPrincipal->host }}:{{ $cuentaPrincipal->port }} ({{ $cuentaPrincipal->encryption ?: 'plain' }})
                    </div>
                @else
                    <div style="margin-top: 4px; color: #64748B;">
                        Usando configuración directa del archivo <code>.env</code> (<code>{{ config('mail.mailers.' . config('mail.default') . '.host', config('mail.default')) }}</code>).
                        Haga clic en <strong>Importar Perfiles (.env)</strong> para administrarlos desde aquí.
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <div style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #667085;">Cadena de Respaldo Automático (Failover)</div>
                @if($cuentasRespaldo->isNotEmpty())
                    <div style="margin-top: 6px; font-size: 12px; color: #1E293B;">
                        @foreach($cuentasRespaldo as $idx => $resp)
                            <span style="display: inline-block; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 4px; padding: 3px 8px; margin: 2px 4px 2px 0;">
                                <strong>#{{ $idx + 1 }}</strong> {{ $resp->nombre }} (<code>{{ $resp->proveedor_meta['short'] }}</code>)
                            </span>
                        @endforeach
                    </div>
                @else
                    <div style="margin-top: 6px; font-size: 12px; color: #64748B;">
                        No hay cuentas de respaldo habilitadas adicionalmente.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover" style="margin-bottom: 0;">
            <thead style="background-color: #F8FAFC; color: #003F75;">
                <tr>
                    <th style="width: 60px;">Prio.</th>
                    <th>Cuenta y Código</th>
                    <th>Canal / Servidor SMTP</th>
                    <th>Remitente (From)</th>
                    <th>Estado</th>
                    <th>Última Verificación</th>
                    <th style="min-width: 280px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cuentas as $cuenta)
                    @php $meta = $cuenta->proveedor_meta; @endphp
                    <tr>
                        <td class="text-center" style="vertical-align: middle;">
                            <span class="badge" style="background-color: #E2E8F0; color: #1E293B;">#{{ $cuenta->prioridad }}</span>
                        </td>
                        <td style="vertical-align: middle;">
                            <strong style="color: #1E293B;">{{ $cuenta->nombre }}</strong>
                            @if($cuenta->es_principal)
                                <span class="label label-primary" style="background-color: #003F75; margin-left: 4px;">PRINCIPAL</span>
                            @endif
                            @if($cuenta->es_respaldo && !$cuenta->es_principal)
                                <span class="label label-info" style="margin-left: 4px;">RESPALDO</span>
                            @endif
                            <div class="small text-muted"><code>{{ $cuenta->codigo }}</code></div>
                        </td>
                        <td style="vertical-align: middle;">
                            <span class="mail-provider-badge" style="background: {{ $meta['badge_bg'] }}; color: {{ $meta['badge_color'] }};">
                                <i class="fa {{ $meta['icon'] }}"></i> {{ $meta['short'] }}
                            </span>
                            <div class="small text-muted" style="margin-top: 4px;">
                                {{ $cuenta->host }}:{{ $cuenta->port }} ({{ strtoupper($cuenta->encryption ?: 'PLAIN') }})
                                <br>Usuario: <code>{{ $cuenta->username ?: 'AWS IAM (.env)' }}</code>
                            </div>
                        </td>
                        <td style="vertical-align: middle;">
                            <strong>{{ $cuenta->from_address }}</strong>
                            <div class="small text-muted">{{ $cuenta->from_name }}</div>
                            @if($cuenta->forzar_remitente)
                                <span class="small text-success"><i class="fa fa-lock"></i> Remitente alineado</span>
                            @endif
                        </td>
                        <td style="vertical-align: middle;">
                            <span class="mail-status-pill {{ $cuenta->activo ? 'mail-status-on' : 'mail-status-off' }}">
                                {{ $cuenta->activo ? 'ACTIVA' : 'INACTIVA' }}
                            </span>
                        </td>
                        <td style="vertical-align: middle; max-width: 240px;">
                            @if($cuenta->ultima_prueba_at)
                                <span class="label {{ $cuenta->ultima_prueba_ok ? 'label-success' : 'label-danger' }}">
                                    {{ $cuenta->ultima_prueba_ok ? 'OK' : 'FALLO' }}
                                </span>
                                <span class="small text-muted">{{ $cuenta->ultima_prueba_at->format('d/m H:i') }}</span>
                                <div class="small text-muted" style="margin-top: 3px; white-space: normal;">
                                    {{ \Illuminate\Support\Str::limit($cuenta->ultima_prueba_mensaje, 95) }}
                                </div>
                            @else
                                <span class="small text-muted">Sin probar aún</span>
                            @endif
                        </td>
                        <td style="vertical-align: middle;">
                            <div class="mail-action-group">
                                @if(!$cuenta->es_principal)
                                    <form action="{{ route('admin.cuentas_correo.principal', $cuenta->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-xs btn-success" title="Definir como canal principal de envío">
                                            <i class="fa fa-star"></i> Hacer Principal
                                        </button>
                                    </form>
                                @endif

                                <button type="button"
                                        class="btn btn-xs btn-info btn-test-smtp"
                                        data-url="{{ route('admin.cuentas_correo.probar', $cuenta->id) }}"
                                        data-nombre="{{ $cuenta->nombre }}">
                                    <i class="fa fa-plug"></i> Probar SMTP
                                </button>

                                <button type="button"
                                        class="btn btn-xs btn-primary btn-open-send-test"
                                        style="background-color: #005A9C; border-color: #005A9C;"
                                        data-url="{{ route('admin.cuentas_correo.enviar_prueba', $cuenta->id) }}"
                                        data-nombre="{{ $cuenta->nombre }}">
                                    <i class="fa fa-paper-plane"></i> Enviar Prueba
                                </button>

                                <a href="{{ route('admin.cuentas_correo.edit', $cuenta->id) }}" class="btn btn-xs btn-warning">
                                    <i class="fa fa-edit"></i> Editar
                                </a>

                                <form action="{{ route('admin.cuentas_correo.toggle', $cuenta->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-xs btn-default">
                                        <i class="fa {{ $cuenta->activo ? 'fa-pause' : 'fa-play' }}"></i>
                                        {{ $cuenta->activo ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.cuentas_correo.destroy', $cuenta->id) }}" method="POST" onsubmit="return confirm('¿Confirma eliminar la cuenta {{ addslashes($cuenta->nombre) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 28px; color: #64748B;">
                            <i class="fa fa-envelope-o fa-2x" style="margin-bottom: 8px; display: block;"></i>
                            No hay cuentas registradas en base de datos todavía. Use <strong>Importar Perfiles (.env)</strong> o cree una cuenta manualmente.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Enviar Correo de Prueba -->
<div class="modal fade" id="modalEnviarPrueba" tabindex="-1" role="dialog" aria-labelledby="modalEnviarPruebaLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
            <form id="formEnviarPrueba" method="POST" action="">
                @csrf
                <div class="modal-header" style="background-color: #003F75; color: #FFFFFF;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #FFFFFF; opacity: 0.9;"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="modalEnviarPruebaLabel">
                        <i class="fa fa-paper-plane"></i> Enviar Correo de Prueba — <span id="modalCuentaNombre"></span>
                    </h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="email_destino">Correo de Destino</label>
                        <input type="email"
                               class="form-control"
                               id="email_destino"
                               name="email_destino"
                               value="{{ auth()->user()->email ?? '' }}"
                               required
                               placeholder="destinatario@ramajudicial.gov.co">
                        <small class="text-muted">Se enviará un correo de diagnóstico directo únicamente usando esta cuenta (sin failover).</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" style="background-color: #003F75; border-color: #003F75;">
                        <i class="fa fa-paper-plane"></i> Enviar Ahora
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Resultado Diagnóstico SMTP -->
<div class="modal fade" id="modalResultadoSmtp" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
            <div class="modal-header" style="background-color: #003F75; color: #FFFFFF;">
                <button type="button" class="close" data-dismiss="modal" style="color: #FFFFFF; opacity: 0.9;"><span>&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-plug"></i> Diagnóstico SMTP — <span id="diagCuentaNombre"></span></h4>
            </div>
            <div class="modal-body" id="diagBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal" onclick="window.location.reload();">Cerrar y Actualizar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var csrfToken = '{{ csrf_token() }}';

    document.querySelectorAll('.btn-test-smtp').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var url = btn.getAttribute('data-url');
            var nombre = btn.getAttribute('data-nombre');
            var originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Probando...';

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({})
            })
            .then(function (resp) { return resp.json(); })
            .then(function (data) {
                var escapeHtml = function (str) {
                    return String(str || '').replace(/[&<>"']/g, function (m) {
                        return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[m];
                    });
                };
                document.getElementById('diagCuentaNombre').textContent = nombre;
                var boxClass = data.ok ? 'alert-success' : 'alert-danger';
                var icon = data.ok ? 'fa-check-circle' : 'fa-times-circle';
                var html = '<div class="alert ' + boxClass + '" style="margin-bottom:10px;"><i class="fa ' + icon + '"></i> ' + escapeHtml(data.message) + '</div>';
                if (data.detail) {
                    html += '<pre style="font-size:12px; white-space:pre-wrap; margin-bottom:0;">' + escapeHtml(data.detail) + '</pre>';
                }
                document.getElementById('diagBody').innerHTML = html;
                $('#modalResultadoSmtp').modal('show');
            })
            .catch(function () {
                alert('No se pudo completar la petición de diagnóstico SMTP.');
            })
            .finally(function () {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        });
    });

    document.querySelectorAll('.btn-open-send-test').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formEnviarPrueba').setAttribute('action', btn.getAttribute('data-url'));
            document.getElementById('modalCuentaNombre').textContent = btn.getAttribute('data-nombre');
            $('#modalEnviarPrueba').modal('show');
        });
    });
});
</script>
@endpush
