@extends('layouts.ensayo1')

@section('title', 'Directorio Telefónico - Rama Judicial')

@section('content') 

<style>
:root {
    --primary: #002147;
    --primary-light: #003f75;
    --primary-soft: #eaf2ff;
    --border-color: #e2e8f0;
    --radius: 16px;
}

/* Panel principal */
.directory-panel {
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 4px 16px rgba(0, 33, 71, 0.06);
    margin-bottom: 30px;
}

/* Header Institucional - Sin degradados */
.directory-header {
    background: #002147;
    border-bottom: 3px solid #005A9C;
    color: #ffffff;
    padding: 20px 24px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.directory-header h4 {
    font-size: 20px;
    font-weight: 700;
    margin: 0;
    color: #ffffff;
    display: flex;
    align-items: center;
    gap: 10px;
}

.directory-header .dir-badge {
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.25);
    color: #ffffff;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

/* Buscador Rápido */
.search-bar-wrap {
    background: #f8fafc;
    border-bottom: 1px solid var(--border-color);
    padding: 14px 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: center;
    justify-content: space-between;
}

.search-input-box {
    position: relative;
    flex: 1;
    min-width: 260px;
    max-width: 480px;
}

.search-input-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    font-size: 14px;
}

.search-input-box input {
    width: 100%;
    padding: 8px 14px 8px 36px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    font-size: 13px;
    color: #1e293b;
    outline: none;
    transition: all 0.2s ease;
}

.search-input-box input:focus {
    border-color: #003f75;
    box-shadow: 0 0 0 3px rgba(0, 63, 117, 0.12);
}

/* Tabla Institucional */
.table {
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
}

.table thead th {
    background: #002147 !important;
    color: #ffffff !important;
    border: none !important;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.3px;
    padding: 10px 8px;
    vertical-align: middle;
    text-transform: uppercase;
}

.table tbody tr {
    transition: background-color 0.2s ease;
}

.table tbody tr:hover {
    background-color: #f1f5f9;
}

.table tbody td {
    padding: 9px 8px;
    font-size: 11px;
    vertical-align: middle;
    border-bottom: 1px solid #edf2f7;
    color: #334155;
    word-break: break-word;
}

.table-striped tbody tr:nth-of-type(odd) {
    background-color: #fafbfc;
}

.table strong {
    color: #002147;
    font-weight: 700;
}

/* Badges */
.badge-phone,
.badge-extension,
.badge-circuit {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.badge-phone {
    background: #e0f2fe;
    color: #0369a1;
    border: 1px solid #bae6fd;
}

.badge-extension {
    background: #f1f5f9;
    color: #334155;
    border: 1px solid #e2e8f0;
}

.badge-circuit {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
}

/* Acciones en celdas (copiar) */
.copy-btn {
    background: transparent;
    border: none;
    color: #64748b;
    cursor: pointer;
    padding: 2px 5px;
    border-radius: 4px;
    transition: all 0.2s;
    font-size: 11px;
}

.copy-btn:hover {
    color: #002147;
    background: #e2e8f0;
}

/* Botón volver arriba */
#backToTop {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #002147;
    color: #ffffff;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(0, 33, 71, 0.25);
    z-index: 999;
    display: none;
    transition: all 0.25s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

#backToTop:hover {
    background: #003f75;
    transform: translateY(-3px);
    color: #ffffff;
}

/* Toast flotante de copiado */
.toast-notice {
    position: fixed;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    background: #0f172a;
    color: #ffffff;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    z-index: 99999;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
}

.toast-notice.show {
    opacity: 1;
}

/* TableFilter customizations */
.fltrow th {
    background: #f1f5f9 !important;
    padding: 6px 4px !important;
    border-bottom: 2px solid #cbd5e1 !important;
}

.fltrow input, .fltrow select {
    border: 1px solid #cbd5e1 !important;
    border-radius: 6px !important;
    padding: 4px 6px !important;
    font-size: 10px !important;
    width: 100% !important;
    height: 28px !important;
    background: #ffffff !important;
    color: #1e293b !important;
}
</style>

<div class="container-fluid px-3 md:px-6">
    <div class="directory-panel">
        
        <!-- Header -->
        <div class="directory-header">
            <h4>
                <i class="fa fa-phone"></i> Directorio Telefónico Seccional
            </h4>
            <div class="dir-badge">
                <i class="fa fa-building"></i> {{ isset($despacho) ? count($despacho) : 0 }} Despachos registrados
            </div>
        </div>

        <!-- Buscador Rápido -->
        <div class="search-bar-wrap">
            <div class="search-input-box">
                <i class="fa fa-search"></i>
                <input type="text" id="quickDirSearch" placeholder="Búsqueda rápida por despacho, ciudad, sede..." onkeyup="quickFilterTable()">
            </div>
            <div class="text-xs text-slate-500 font-medium">
                <i class="fa fa-info-circle text-primary"></i> Utilice los filtros por columna o la búsqueda rápida para localizar su juzgado.
            </div>
        </div>

        <!-- Tabla -->
        <div class="p-0">
            <div class="table-responsive">
                <table id="table9" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th><i class="fa fa-building"></i> Despacho</th>
                            <th><i class="fa fa-map-marker"></i> Ciudad</th>
                            <th><i class="fa fa-laptop"></i> Atención Virtual</th>
                            <th><i class="fa fa-map-marker"></i> Sede</th>
                            <th><i class="fa fa-map"></i> Dirección</th>
                            <th><i class="fa fa-phone"></i> Teléfono</th>
                            <th><i class="fa fa-envelope"></i> Email</th>
                            <th><i class="fa fa-phone-square"></i> Ext.</th>
                            <th><i class="fa fa-sitemap"></i> Circuito</th>
                        </tr>
                    </thead>
                    <tbody id="directoryTableBody">
                        @if($despacho && count($despacho))
                            @foreach($despacho as $dirto)
                                <tr>
                                    <td><strong>{{ $dirto->nombreDespacho }}</strong></td>
                                    <td>{{ $dirto->ciudad }}</td>
                                    <td>
                                        @if(!empty($dirto->atencion_virtual))
                                            <a href="{{ $dirto->atencion_virtual }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-default text-primary" title="Abrir canal virtual">
                                                <i class="fa fa-external-link"></i> Enlace
                                            </a>
                                        @else
                                            <span class="text-muted text-xs">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $dirto->sede }}</td>
                                    <td>{{ $dirto->direccion }}</td>
                                    <td>
                                        @if(!empty($dirto->telefono))
                                            <span class="badge-phone">
                                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $dirto->telefono) }}" class="text-sky-700 font-semibold" style="text-decoration:none;">
                                                    {{ $dirto->telefono }}
                                                </a>
                                                <button type="button" class="copy-btn" onclick="copyToClipboardText('{{ $dirto->telefono }}', 'Teléfono')" title="Copiar teléfono">
                                                    <i class="fa fa-copy"></i>
                                                </button>
                                            </span>
                                        @else
                                            <span class="text-muted text-xs">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($dirto->correoD))
                                            <a href="mailto:{{ $dirto->correoD }}" class="text-blue-700 font-medium" style="text-decoration:none;">
                                                {{ $dirto->correoD }}
                                            </a>
                                            <button type="button" class="copy-btn" onclick="copyToClipboardText('{{ $dirto->correoD }}', 'Correo')" title="Copiar correo">
                                                <i class="fa fa-copy"></i>
                                            </button>
                                        @else
                                            <span class="text-muted text-xs">No disponible</span>
                                        @endif    
                                    </td>
                                    <td>
                                        <span class="badge-extension">
                                            {{ $dirto->extension ?: '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-circuit">
                                            {{ $dirto->circuito ?: '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">
                                    <p class="lead my-3">Actualmente esta sección no cuenta con información disponible.</p>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Botón volver arriba -->
<a href="#" id="backToTop" title="Volver arriba" aria-label="Volver arriba">
    <i class="fa fa-arrow-up"></i>
</a>

<!-- Toast de copiado -->
<div id="dirToast" class="toast-notice">
    <span id="toastMsg">Copiado al portapapeles</span>
</div>

@endsection

@push('scripts')
<script>
    window.TF_BASE_PATH = "{{ asset('tablefilter') }}/";
</script>
<script src="{{ asset('tablefilter/tablefilter.js') }}"></script>
<script src="{{ asset('js/directorio.js') }}"></script>

<script>
    // Búsqueda rápida adicional sobre la tabla sincronizada con TableFilter
    function quickFilterTable() {
        const input = document.getElementById('quickDirSearch');
        const filter = input.value.trim().toLowerCase();

        if (window.tf && typeof window.tf.setFilterValue === 'function') {
            window.tf.setFilterValue(0, filter);
            window.tf.filter();
            return;
        }

        const rows = document.querySelectorAll('#directoryTableBody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = (!filter || text.includes(filter)) ? '' : 'none';
        });
    }

    // Copiar al portapapeles con feedback
    function copyToClipboardText(text, label) {
        if (!text) return;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => showToast(label + ' copiado'));
        } else {
            const temp = document.createElement('textarea');
            temp.value = text;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            showToast(label + ' copiado');
        }
    }

    function showToast(msg) {
        const toast = document.getElementById('dirToast');
        const toastMsg = document.getElementById('toastMsg');
        if (toast && toastMsg) {
            toastMsg.textContent = msg;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 2000);
        }
    }

    // Botón volver arriba
    $(window).scroll(function() {
        if ($(this).scrollTop() > 300) {
            $('#backToTop').fadeIn();
        } else {
            $('#backToTop').fadeOut();
        }
    });

    $('#backToTop').click(function(e) {
        e.preventDefault();
        $('html, body').animate({scrollTop: 0}, 400);
    });
</script>
@endpush
