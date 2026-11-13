@php
    $isEdit = isset($cuenta) && $cuenta->exists;
    $proveedorActual = old('proveedor', $cuenta->proveedor ?? 'hosting');
@endphp

<style>
    .mail-form-section {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 6px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .mail-form-section h5 {
        margin: 0 0 14px;
        color: #003F75;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1px solid #E2E8F0;
        padding-bottom: 8px;
    }
    .preset-card-btn {
        display: block;
        width: 100%;
        text-align: left;
        background: #FFFFFF;
        border: 2px solid #CBD5E1;
        border-radius: 6px;
        padding: 12px 14px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .preset-card-btn:hover {
        border-color: #005A9C;
        background: #F0F7FF;
    }
    .preset-card-btn.is-selected {
        border-color: #003F75;
        background: #EFF6FF;
    }
    .preset-card-btn strong {
        display: block;
        color: #1E293B;
        font-size: 13px;
    }
    .preset-card-btn span {
        display: block;
        color: #64748B;
        font-size: 11px;
        margin-top: 3px;
    }
</style>

@if ($errors->any())
    <div class="alert alert-danger" style="border-radius: 6px;">
        <strong><i class="fa fa-exclamation-triangle"></i> Por favor corrija los siguientes campos:</strong>
        <ul style="margin: 8px 0 0 18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mail-form-section">
    <h5><i class="fa fa-exchange"></i> 1. Canal / Proveedor de Envío</h5>
    <input type="hidden" name="proveedor" id="inputProveedor" value="{{ $proveedorActual }}">

    <div class="row">
        @foreach($catalogoProveedores as $clave => $meta)
            <div class="col-md-3 col-sm-6">
                <button type="button"
                        class="preset-card-btn {{ $proveedorActual === $clave ? 'is-selected' : '' }}"
                        data-proveedor="{{ $clave }}"
                        data-host="{{ $meta['default_host'] }}"
                        data-port="{{ $meta['default_port'] }}"
                        data-encryption="{{ $meta['default_encryption'] }}">
                    <strong>
                        <i class="fa {{ $meta['icon'] }}" style="color: {{ $meta['badge_color'] }};"></i>
                        {{ $meta['short'] }}
                    </strong>
                    <span>{{ \Illuminate\Support\Str::limit($meta['descripcion'], 72) }}</span>
                </button>
            </div>
        @endforeach
    </div>

    <div class="row" style="margin-top: 8px;">
        <div class="col-md-6">
            <div class="form-group">
                <label for="nombre">Nombre Descriptivo de la Cuenta <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control"
                       id="nombre"
                       name="nombre"
                       value="{{ old('nombre', $cuenta->nombre) }}"
                       placeholder="Ej: Hosting Directo - informacion@disajcali.gov.co"
                       required
                       maxlength="120">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="codigo">Identificador Técnico (Slug Mailer)</label>
                <input type="text"
                       class="form-control"
                       id="codigo"
                       name="codigo"
                       value="{{ old('codigo', $cuenta->codigo) }}"
                       placeholder="Se genera automáticamente (ej: hosting_informacion)"
                       maxlength="60"
                       pattern="[a-z0-9_]+">
                <small class="text-muted">Solo minúsculas, números y guion bajo. Permite invocar esta cuenta por código.</small>
            </div>
        </div>
    </div>
</div>

<div class="mail-form-section">
    <h5><i class="fa fa-server"></i> 2. Servidor SMTP y Credenciales</h5>

    <div class="row">
        <div class="col-md-5">
            <div class="form-group">
                <label for="host">Servidor SMTP (Host) <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control"
                       id="host"
                       name="host"
                       value="{{ old('host', $cuenta->host) }}"
                       placeholder="mail.disajcali.gov.co / smtp.office365.com"
                       required
                       maxlength="190">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="port">Puerto SMTP <span class="text-danger">*</span></label>
                <input type="number"
                       class="form-control"
                       id="port"
                       name="port"
                       value="{{ old('port', $cuenta->port ?? 587) }}"
                       min="1"
                       max="65535"
                       required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="encryption">Cifrado de Transporte</label>
                @php $encVal = old('encryption', $cuenta->encryption); @endphp
                <select class="form-control" id="encryption" name="encryption">
                    <option value="tls" {{ $encVal === 'tls' ? 'selected' : '' }}>TLS / STARTTLS (Puerto 587 - SES / Office 365)</option>
                    <option value="ssl" {{ $encVal === 'ssl' ? 'selected' : '' }}>SSL Implícito (Puerto 465 - Hosting cPanel)</option>
                    <option value="" {{ empty($encVal) ? 'selected' : '' }}>Sin cifrado (Solo redes locales)</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="username">Usuario SMTP / Cuenta de Acceso</label>
                <input type="text"
                       class="form-control"
                       id="username"
                       name="username"
                       value="{{ old('username', $cuenta->username) }}"
                       placeholder="correo@dominio.gov.co o Access Key AKIA..."
                       maxlength="190"
                       autocomplete="off">
                <small class="text-muted">En Hosting u Office 365 use el correo completo. En Amazon SES use el usuario IAM (<code>AKIA...</code>).</small>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="password">
                    Contraseña SMTP
                    @if($isEdit && $cuenta->tiene_credenciales)
                        <span class="label label-success" style="margin-left: 6px;">Cifrada guardada</span>
                    @endif
                </label>
                <input type="password"
                       class="form-control"
                       id="password"
                       name="password"
                       value=""
                       placeholder="{{ $isEdit ? 'Dejar vacío para conservar la contraseña actual cifrada' : 'Ingrese la contraseña SMTP o de aplicación' }}"
                       maxlength="500"
                       autocomplete="new-password">
            </div>
        </div>
    </div>

    <div id="bloqueAwsSes" style="{{ $proveedorActual === 'amazon_ses' ? '' : 'display:none;' }} background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 6px; padding: 14px; margin-top: 8px;">
        <div style="font-weight: 700; color: #92400E; margin-bottom: 10px; font-size: 13px;">
            <i class="fa fa-key"></i> Parámetros opcionales AWS SES (Derivación automática SigV4)
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="aws_region">Región AWS</label>
                    <input type="text"
                           class="form-control"
                           id="aws_region"
                           name="aws_region"
                           value="{{ old('aws_region', $cuenta->aws_region ?? 'us-east-2') }}"
                           placeholder="us-east-2"
                           maxlength="40">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="aws_access_key">AWS Access Key ID (opcional)</label>
                    <input type="text"
                           class="form-control"
                           id="aws_access_key"
                           name="aws_access_key"
                           value="{{ old('aws_access_key', $cuenta->aws_access_key) }}"
                           placeholder="Usa .env si se deja vacío"
                           maxlength="120"
                           autocomplete="off">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="aws_secret_key">AWS Secret Access Key (opcional)</label>
                    <input type="password"
                           class="form-control"
                           id="aws_secret_key"
                           name="aws_secret_key"
                           value=""
                           placeholder="{{ $isEdit ? 'Dejar vacío para conservar clave actual' : 'Para derivar SMTP SigV4 automáticamente' }}"
                           maxlength="500"
                           autocomplete="new-password">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mail-form-section">
    <h5><i class="fa fa-paper-plane"></i> 3. Remitente Saliente y Reglas de Enrutamiento</h5>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="from_address">Correo Remitente (From) <span class="text-danger">*</span></label>
                <input type="email"
                       class="form-control"
                       id="from_address"
                       name="from_address"
                       value="{{ old('from_address', $cuenta->from_address) }}"
                       placeholder="informacion@disajcali.gov.co"
                       required
                       maxlength="190">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="from_name">Nombre Visible del Remitente <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control"
                       id="from_name"
                       name="from_name"
                       value="{{ old('from_name', $cuenta->from_name ?: config('mail.from.name', 'SIRISCALI')) }}"
                       placeholder="SIRISCALI"
                       required
                       maxlength="150">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="reply_to_address">Correo de Respuesta (Reply-To opcional)</label>
                <input type="email"
                       class="form-control"
                       id="reply_to_address"
                       name="reply_to_address"
                       value="{{ old('reply_to_address', $cuenta->reply_to_address) }}"
                       placeholder="Opcional"
                       maxlength="190">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label for="prioridad">Prioridad de Respaldo</label>
                <input type="number"
                       class="form-control"
                       id="prioridad"
                       name="prioridad"
                       value="{{ old('prioridad', $cuenta->prioridad ?? 10) }}"
                       min="1"
                       max="999"
                       required>
                <small class="text-muted">Menor número = se intenta primero si falla la principal.</small>
            </div>
        </div>
        <div class="col-md-9" style="padding-top: 22px;">
            <label class="checkbox-inline" style="margin-right: 16px; font-weight: 600;">
                <input type="checkbox" name="forzar_remitente" value="1" {{ old('forzar_remitente', $cuenta->forzar_remitente ?? true) ? 'checked' : '' }}>
                Alinear remitente (Forzar From de esta cuenta)
            </label>
            <label class="checkbox-inline" style="margin-right: 16px; font-weight: 600;">
                <input type="checkbox" name="activo" value="1" {{ old('activo', $cuenta->activo ?? true) ? 'checked' : '' }}>
                Cuenta activa
            </label>
            <label class="checkbox-inline" style="margin-right: 16px; font-weight: 600; color: #003F75;">
                <input type="checkbox" name="es_principal" value="1" {{ old('es_principal', $cuenta->es_principal ?? false) ? 'checked' : '' }}>
                Usar como Principal por defecto
            </label>
            <label class="checkbox-inline" style="font-weight: 600; color: #166534;">
                <input type="checkbox" name="es_respaldo" value="1" {{ old('es_respaldo', $cuenta->es_respaldo ?? true) ? 'checked' : '' }}>
                Habilitar en respaldo automático (Failover)
            </label>
        </div>
    </div>
</div>

<div class="text-right">
    <a href="{{ route('admin.cuentas_correo.index') }}" class="btn btn-default" style="border-radius: 6px; margin-right: 8px;">
        <i class="fa fa-arrow-left"></i> Volver al listado
    </a>
    <button type="submit" class="btn btn-primary" style="background-color: #003F75; border-color: #003F75; font-weight: 600; border-radius: 6px; padding: 8px 22px;">
        <i class="fa fa-save"></i> {{ $isEdit ? 'Guardar Cambios' : 'Registrar Cuenta de Correo' }}
    </button>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var presetBtns = document.querySelectorAll('.preset-card-btn');
    var inputProveedor = document.getElementById('inputProveedor');
    var inputHost = document.getElementById('host');
    var inputPort = document.getElementById('port');
    var selectEncryption = document.getElementById('encryption');
    var bloqueAws = document.getElementById('bloqueAwsSes');
    var isNewRecord = {{ $isEdit ? 'false' : 'true' }};

    presetBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            presetBtns.forEach(function (b) { b.classList.remove('is-selected'); });
            btn.classList.add('is-selected');

            var prov = btn.getAttribute('data-proveedor');
            inputProveedor.value = prov;

            if (bloqueAws) {
                bloqueAws.style.display = prov === 'amazon_ses' ? 'block' : 'none';
            }

            if (isNewRecord || confirm('¿Desea aplicar el servidor, puerto y cifrado recomendados para ' + prov + '?')) {
                var defHost = btn.getAttribute('data-host');
                var defPort = btn.getAttribute('data-port');
                var defEnc = btn.getAttribute('data-encryption');

                if (defHost) {
                    inputHost.value = defHost;
                }
                if (defPort) {
                    inputPort.value = defPort;
                }
                selectEncryption.value = defEnc || '';
            }
        });
    });
});
</script>
@endpush
