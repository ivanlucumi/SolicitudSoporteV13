@extends('layouts.usuarios')

@section('title', 'Solicitudes de Servicios')
@section('cabecera', '📑 Formulario de Solicitudes al Grupo de Soporte')

@section('content') 
<link rel="stylesheet" href="/adminlte/bower_components/select2/dist/css/select2.min.css">
<link rel="stylesheet" href="/js/exportTabla/css/tableexport.css">

<style>
/* ==========================================================================
   DISEÑO ENTERPRISE MODERNO - RAMA JUDICIAL (SIN DEGRADADOS)
   Paleta institucional: #004182, #002d5b, #ffffff, #f8fafc, #e2e8f0
   ========================================================================== */

/* Animaciones institucionales sutiles */
@keyframes fadeInDownSmooth {
    from {
        opacity: 0;
        transform: translateY(-8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulseHighlight {
    0% {
        box-shadow: 0 0 0 0 rgba(0, 65, 130, 0.35);
    }
    70% {
        box-shadow: 0 0 0 8px rgba(0, 65, 130, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(0, 65, 130, 0);
    }
}

@keyframes badgePulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

/* Tarjetas de Formatos de Descarga */
.formatos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 12px;
}

.btn-format-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 14px;
    font-size: 13px;
    font-weight: 500;
    color: #334155;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-format-card:hover {
    border-color: #004182;
    background: #f8fafc;
    color: #004182;
    box-shadow: 0 4px 10px rgba(0, 65, 130, 0.08);
    text-decoration: none;
    transform: translateY(-1px);
}

.btn-format-card .icon-format {
    width: 38px;
    height: 38px;
    border-radius: 6px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    transition: all 0.2s ease;
}

.btn-format-card:hover .icon-format {
    background: #e2e8f0;
}

.btn-format-card .format-info {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    min-width: 0;
}

.btn-format-card .format-title {
    font-weight: 600;
    font-size: 13px;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.btn-format-card .format-badge-desc {
    font-size: 11px;
    color: #64748b;
    margin-top: 2px;
}

/* Estado de Resaltado Activo (Cuando el Tipo de Solicitud lo Requiere) */
.btn-format-card.format-card-highlighted {
    border: 2px solid #004182 !important;
    background-color: #f0f7ff !important;
    color: #004182 !important;
    box-shadow: 0 4px 14px rgba(0, 65, 130, 0.16) !important;
    animation: pulseHighlight 2s infinite ease-in-out;
}

.btn-format-card.format-card-highlighted .format-title {
    color: #004182 !important;
    font-weight: 700;
}

.btn-format-card.format-card-highlighted .icon-format {
    background: #004182 !important;
    color: #ffffff !important;
}

.badge-requerido-pulse {
    display: inline-block;
    background-color: #004182;
    color: #ffffff;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 4px;
    margin-top: 4px;
    letter-spacing: 0.3px;
    text-transform: uppercase;
    animation: badgePulse 1.8s infinite ease-in-out;
}

/* Campos de Formulario Modernizados */
.form-section-modern {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 22px;
    margin-bottom: 25px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
}

.field-group-modern {
    margin-bottom: 18px;
}

.field-label-modern {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #334155;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.field-label-modern .req-star {
    color: #dc2626;
    font-size: 14px;
}

.modern-input {
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 9px 12px;
    font-size: 13.5px;
    color: #1e293b;
    background: #ffffff;
    transition: all 0.2s ease;
    box-shadow: none;
}

.modern-input:focus {
    border-color: #004182;
    box-shadow: 0 0 0 3px rgba(0, 65, 130, 0.12);
    outline: none;
}

/* =========================================================================
   CORRECCIÓN DEFINITIVA SELECT2 (EVITAR QUE SE VEA DOBLE Y ESTILIZAR AL 100%)
   ========================================================================= */
select.select2-hidden-accessible {
    border: 0 !important;
    clip: rect(0 0 0 0) !important;
    -webkit-clip-path: inset(50%) !important;
    clip-path: inset(50%) !important;
    height: 1px !important;
    overflow: hidden !important;
    padding: 0 !important;
    position: absolute !important;
    width: 1px !important;
    white-space: nowrap !important;
    display: none !important;
}

.select2-container {
    width: 100% !important;
    display: block !important;
}

.select2-container--default .select2-selection--single {
    height: 42px !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 6px !important;
    padding: 6px 14px !important;
    background-color: #ffffff !important;
    box-shadow: none !important;
    display: flex !important;
    align-items: center !important;
    transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
}

.select2-container--default.select2-container--open .select2-selection--single,
.select2-container--default .select2-selection--single:focus {
    border-color: #004182 !important;
    box-shadow: 0 0 0 3px rgba(0, 65, 130, 0.12) !important;
    outline: none !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #1e293b !important;
    font-size: 13.5px !important;
    line-height: 28px !important;
    padding-left: 0 !important;
    padding-right: 24px !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px !important;
    right: 10px !important;
    top: 1px !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow b {
    border-color: #475569 transparent transparent transparent !important;
    border-width: 6px 5px 0 5px !important;
}

.select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
    border-color: transparent transparent #004182 transparent !important;
    border-width: 0 5px 6px 5px !important;
}

.select2-dropdown {
    border: 1px solid #cbd5e1 !important;
    border-radius: 6px !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08) !important;
    z-index: 1050 !important;
    overflow: hidden !important;
}

.select2-container--default .select2-search--dropdown {
    padding: 8px !important;
}

.select2-container--default .select2-search--dropdown .select2-search__field {
    border: 1px solid #cbd5e1 !important;
    border-radius: 4px !important;
    padding: 7px 10px !important;
    font-size: 13px !important;
}

.select2-container--default .select2-search--dropdown .select2-search__field:focus {
    border-color: #004182 !important;
    outline: none !important;
}

.select2-container--default .select2-results__option {
    padding: 9px 14px !important;
    font-size: 13px !important;
    color: #334155 !important;
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #004182 !important;
    color: #ffffff !important;
}

/* Grupo de Búsqueda de Cédula */
.search-cedula-group {
    display: flex;
    align-items: stretch;
    width: 100%;
}

.search-cedula-group .modern-input {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
    border-right: none;
}

.btn-search-cedula {
    background-color: #004182;
    color: #ffffff;
    border: 1px solid #004182;
    border-top-right-radius: 6px;
    border-bottom-right-radius: 6px;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.btn-search-cedula:hover,
.btn-search-cedula:focus {
    background-color: #002d5b;
    border-color: #002d5b;
    color: #ffffff;
    outline: none;
}

/* Mensajes de Feedback de Empleado */
.feedback-box-modern {
    margin-top: 6px;
    font-size: 12px;
    animation: fadeInDownSmooth 0.25s ease-out;
}

.feedback-empleado-exito {
    background-color: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
    padding: 8px 12px;
    border-radius: 6px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
    line-height: 1.4;
}

.feedback-empleado-info {
    background-color: #f0f7ff;
    border: 1px solid #bae6fd;
    color: #0369a1;
    padding: 8px 12px;
    border-radius: 6px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
    line-height: 1.4;
}

.search-spinner-inline {
    font-size: 12px;
    color: #004182;
    margin-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Alerta Contextual según Tipo de Solicitud */
.alerta-tipo-solicitud {
    border-radius: 8px;
    padding: 14px 16px;
    margin-bottom: 18px;
    display: none;
    animation: fadeInDownSmooth 0.3s ease-out;
    border: 1px solid transparent;
}

.alerta-tipo-primary {
    background-color: #f0f7ff;
    border-color: #bae6fd;
    color: #075985;
}

.alerta-tipo-warning {
    background-color: #fffbeb;
    border-color: #fde68a;
    color: #92400e;
}

.alerta-tipo-success {
    background-color: #f0fdf4;
    border-color: #bbf7d0;
    color: #166534;
}

.alerta-tipo-solicitud .alerta-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-weight: 700;
    font-size: 13.5px;
    margin-bottom: 6px;
    gap: 10px;
}

.alerta-tipo-solicitud .alerta-body {
    font-size: 12.5px;
    line-height: 1.5;
}

.btn-alerta-download {
    background-color: #004182;
    color: #ffffff !important;
    border: 1px solid #004182;
    border-radius: 4px;
    padding: 4px 10px;
    font-size: 11.5px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 6px;
    transition: background-color 0.2s ease;
}

.btn-alerta-download:hover {
    background-color: #002d5b;
    border-color: #002d5b;
    color: #ffffff !important;
    text-decoration: none;
}

/* Cajas de Carga de Archivos Destacadas */
.upload-card-highlight {
    background: #f8fafc;
    border: 1.5px dashed #004182;
    border-radius: 8px;
    padding: 14px;
    margin-bottom: 15px;
    transition: all 0.25s ease;
    animation: fadeInDownSmooth 0.25s ease-out;
}

.upload-card-highlight:hover {
    background: #f0f7ff;
    border-color: #002d5b;
}

.upload-card-title {
    font-size: 12px;
    font-weight: 700;
    color: #004182;
    text-transform: uppercase;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Botones de Acción del Formulario */
.btn-solid-primary-modern {
    background-color: #004182;
    color: #ffffff;
    border: 1px solid #004182;
    border-radius: 6px;
    padding: 11px 20px;
    font-size: 13.5px;
    font-weight: 700;
    letter-spacing: 0.3px;
    transition: all 0.2s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
}

.btn-solid-primary-modern:hover {
    background-color: #002d5b;
    border-color: #002d5b;
    color: #ffffff;
}

.btn-outline-cancel-modern {
    background-color: #ffffff;
    color: #475569;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 11px 20px;
    font-size: 13.5px;
    font-weight: 600;
    transition: all 0.2s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    text-decoration: none;
}

.btn-outline-cancel-modern:hover {
    background-color: #f1f5f9;
    color: #1e293b;
    border-color: #94a3b8;
    text-decoration: none;
}
</style>

<div class="container-fluid" style="padding: 0;">

    {{-- Alertas dinámicas de estado --}}
    <div id="msj-error" class="alert alert-danger alert-dismissible fade in" role="alert" style="display:none">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong id="msj"></strong>
    </div> 

    <div id="msj-eliminacion" class="alert alert-success alert-dismissible fade in" role="alert" style="display:none">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <strong id="msj"></strong>
    </div>

    {{-- =========================================================================
         1. TARJETA DE FORMATOS PARA DESCARGA (CON RESALTADO DINÁMICO)
         ========================================================================= --}}
    <div class="usuario-card" style="margin-bottom: 20px;">
        <div class="usuario-card-header">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa fa-folder-open-o" style="font-size: 17px;"></i>
                <h3 style="margin: 0; font-size: 14px; font-weight: 600; color: #fff;">Formatos para Adjuntar según Requerimiento</h3>
            </div>
            <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700;">DOCUMENTACIÓN</span>
        </div>
        <div class="usuario-card-body" style="padding: 18px 18px 8px 18px;">
            <div class="formatos-grid" id="contenedorFormatosDocumentacion">
                
                {{-- Formato Firma Electrónica --}}
                <a onclick="window.open('/img/1formatos/FormatoFimaElectronica .xlsx','popup','width=800,height=600')" 
                   class="btn-format-card" 
                   id="card-formato-firma"
                   data-tipo-match="SOLICITUD FIRMA ELECTRONICA"
                   title="Descargar Formato Firma Electrónica (Excel)">
                    <div class="icon-format">
                        <i class="fa fa-file-excel-o text-success"></i>
                    </div>
                    <div class="format-info">
                        <span class="format-title">Formato Firma Electrónica</span>
                        <span class="format-badge-desc"><i class="fa fa-download"></i> Plantilla Excel (.xlsx)</span>
                        <span class="badge-requerido-pulse" style="display: none;">Requerido para este trámite</span>
                    </div>
                </a>

                {{-- Formato Solicitud VPN Remoto --}}
                <a onclick="window.open('/img/1formatos/FormulariosolicitudVPN.docx','popup','width=800,height=600')" 
                   class="btn-format-card" 
                   id="card-formato-vpn"
                   data-tipo-match="VPN (USUARIO REMOTO)"
                   title="Descargar Formato Solicitud VPN Remoto (Word)">
                    <div class="icon-format">
                        <i class="fa fa-file-word-o text-primary"></i>
                    </div>
                    <div class="format-info">
                        <span class="format-title">Formato Solicitud VPN Remoto</span>
                        <span class="format-badge-desc"><i class="fa fa-download"></i> Plantilla Word (.docx)</span>
                        <span class="badge-requerido-pulse" style="display: none;">Requerido para este trámite</span>
                    </div>
                </a>

                {{-- Formato Justicia XXI Web (TYBA) --}}
                <a onclick="window.open('/img/1formatos/SolicitudUsuariosJXXIWeb.pdf','popup','width=800,height=600')" 
                   class="btn-format-card" 
                   id="card-formato-tyba"
                   data-tipo-match="TYBA (JUSTICIA XXI WEB)"
                   title="Descargar Formato Justicia XXI Web (PDF)">
                    <div class="icon-format">
                        <i class="fa fa-file-pdf-o text-danger"></i>
                    </div>
                    <div class="format-info">
                        <span class="format-title">Formato Justicia XXI Web</span>
                        <span class="format-badge-desc"><i class="fa fa-download"></i> Formato Oficial PDF</span>
                        <span class="badge-requerido-pulse" style="display: none;">Requerido para este trámite</span>
                    </div>
                </a>

                {{-- Formato Solicitud Usuario SGDE --}}
                <a onclick="window.open('/img/1formatos/Formato Solicitud Usuario SGDE.docx','popup','width=800,height=600')" 
                   class="btn-format-card" 
                   id="card-formato-sgde"
                   data-tipo-match="CREACION USUARIO SGDE"
                   title="Descargar Formato Solicitud Usuario SGDE (Word)">
                    <div class="icon-format">
                        <i class="fa fa-file-word-o text-primary"></i>
                    </div>
                    <div class="format-info">
                        <span class="format-title">Formato Solicitud Usuario SGDE</span>
                        <span class="format-badge-desc"><i class="fa fa-download"></i> Plantilla Word (.docx)</span>
                        <span class="badge-requerido-pulse" style="display: none;">Requerido para este trámite</span>
                    </div>
                </a>

                {{-- Correcciones Justicia XXI Web --}}
                <a onclick="window.open('/img/1formatos/CorreccionesJusticiaXXIWEB.pdf','popup','width=800,height=600')" 
                   class="btn-format-card" 
                   id="card-formato-correcciones-tyba"
                   data-tipo-match="CORRECCIONES JUSTICIA XXI WEB"
                   title="Descargar Correcciones Justicia XXI Web (PDF)">
                    <div class="icon-format">
                        <i class="fa fa-file-pdf-o text-danger"></i>
                    </div>
                    <div class="format-info">
                        <span class="format-title">Correcciones Justicia XXI Web</span>
                        <span class="format-badge-desc"><i class="fa fa-download"></i> Guía Oficial PDF</span>
                    </div>
                </a>

                {{-- Formato Usuario Página Web --}}
                <a onclick="window.open('/img/1formatos/FormatoSolicitudUsuarioPagWeb.xls','popup','width=800,height=600')" 
                   class="btn-format-card" 
                   id="card-formato-web"
                   data-tipo-match="PAGINA WEB"
                   title="Descargar Formato Usuario Página Web (Excel)">
                    <div class="icon-format">
                        <i class="fa fa-file-excel-o text-success"></i>
                    </div>
                    <div class="format-info">
                        <span class="format-title">Formato Usuario Página Web</span>
                        <span class="format-badge-desc"><i class="fa fa-download"></i> Plantilla Excel (.xls)</span>
                    </div>
                </a>

            </div>
        </div>
    </div>

    {{-- =========================================================================
         2. FORMULARIO NUEVA SOLICITUD DE SERVICIO
         ========================================================================= --}}
    <div class="usuario-card" style="margin-bottom: 25px;">
        <div class="usuario-card-header">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa fa-pencil-square-o" style="font-size: 17px;"></i>
                <h3 style="margin: 0; font-size: 14px; font-weight: 600; color: #fff;">Diligenciar Solicitud de Servicio</h3>
            </div>
            <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700;">NUEVO TICKET</span>
        </div>
        <div class="usuario-card-body" style="padding: 22px;">
            <form enctype="multipart/form-data" id="almacenar_reporte_radicado" action="{{ route('usuario.store.servicio') }}" method="POST">
            @csrf
                <input type="hidden" name="id_despacho" id="id_despacho" value="{{  auth()->user()->cedula }}">
                <input type="hidden" name="despacho" id="despacho" value="{{  auth()->user()->name.' '. auth()->user()->lastname }}">

                <div class="row">
                    
                    {{-- 1. Tipo de Solicitud --}}
                    <div class="col-xs-12 col-sm-4 field-group-modern">
                        <label for="select" class="field-label-modern">
                            <i class="fa fa-list-ul text-primary"></i> Tipo de Solicitud <span class="req-star">*</span>
                        </label>
                        <select class="form-control select2 @error('tipo_solicitud') is-invalid @enderror" id="select" name="tipo_solicitud" style="width: 100%;" required>
                            <option value="">-- Seleccione tipo de Solicitud --</option>
                            @foreach($tipo_solicitud as $key => $value)
                                <option value="{{ $key }}" @selected(old('tipo_solicitud') == $key)>{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('tipo_solicitud')
                            <div class="text-danger small" style="margin-top: 4px;"><strong>{{ $message }}</strong></div>
                        @enderror 
                    </div>

                    {{-- 2. Identificación del Funcionario (Con Búsqueda y Escritura Libre) --}}
                    <div class="col-xs-12 col-sm-4 field-group-modern">
                        <label for="id_funcionario" class="field-label-modern">
                            <i class="fa fa-id-card-o text-primary"></i> Identificación del Funcionario <span class="req-star">*</span>
                        </label>
                        <div class="search-cedula-group">
                            <input class="form-control modern-input @error('id_funcionario') is-invalid @enderror" 
                                   placeholder="Ingrese No. Identificación" 
                                   type="text" 
                                   inputmode="numeric"
                                   name="id_funcionario" 
                                   id="id_funcionario" 
                                   value="{{ old('id_funcionario') }}" 
                                   autocomplete="off"
                                   required>
                            <button type="button" class="btn-search-cedula" id="btnBuscarCedula" title="Buscar funcionario por cédula">
                                <i class="fa fa-search" id="iconBuscarCedula"></i> <span class="hidden-xs">Buscar</span>
                            </button>
                        </div>
                        
                        <div id="spinnerCedula" class="search-spinner-inline" style="display: none;">
                            <i class="fa fa-spinner fa-spin"></i> Consultando censo de empleados...
                        </div>
                        
                        <div id="feedbackCedula" class="feedback-box-modern" style="display: none;"></div>

                        @error('id_funcionario')
                            <div class="text-danger small" style="margin-top: 4px;"><strong>{{ $message }}</strong></div>
                        @enderror
                    </div>

                    {{-- 3. Nombre Completo del Funcionario (Editable siempre) --}}
                    <div class="col-xs-12 col-sm-4 field-group-modern">
                        <label for="funcionario" class="field-label-modern">
                            <i class="fa fa-user-o text-primary"></i> Nombre(s) y Apellido(s) <span class="req-star">*</span>
                        </label>
                        <input class="form-control modern-input @error('funcionario') is-invalid @enderror" 
                               placeholder="Ingrese o confirme Nombre Completo" 
                               type="text" 
                               name="funcionario" 
                               id="funcionario" 
                               value="{{ old('funcionario') }}" 
                               autocomplete="off"
                               required>
                        <div id="feedbackNombreAviso" class="small text-muted" style="margin-top: 4px;">
                            <i class="fa fa-pencil"></i> Puede buscar por cédula o escribir el nombre directamente.
                        </div>
                        @error('funcionario')
                            <div class="text-danger small" style="margin-top: 4px;"><strong>{{ $message }}</strong></div>
                        @enderror
                    </div>

                </div>

                {{-- =========================================================================
                     ALERTA DINÁMICA CONTEXTUAL SEGÚN EL TIPO DE SOLICITUD
                     ========================================================================= --}}
                <div id="alertaRequerimientoTipo" class="alerta-tipo-solicitud">
                    <div class="alerta-header">
                        <span id="alertaTitulo"><i class="fa fa-info-circle me-1"></i> Información del Requerimiento</span>
                        <span id="alertaBadgeTipo" class="badge-pill-solid badge-pill-primary">AVISO</span>
                    </div>
                    <div class="alerta-body" id="alertaMensaje"></div>
                    <div id="alertaBotoneraDescarga" style="margin-top: 8px; display: none;"></div>
                </div>

                {{-- Archivos Adjuntos Dinámicos --}}
                <div class="row">
                    
                    {{-- Campo de Formato Adjunto --}}
                    <div class="col-xs-12 col-md-6 field-group-modern" style="display:none" id="anexos">
                        <div class="upload-card-highlight">
                            <div class="upload-card-title">
                                <i class="fa fa-paperclip text-primary"></i> Formato Adjunto Requerido <span class="req-star">*</span>
                            </div>
                            <input class="form-control modern-input @error('anexos') is-invalid @enderror" id="file_anexo" type="file" name="anexos" accept=".pdf,.doc,.docx,.xls,.xlsx">
                            <div class="small text-muted" style="margin-top: 5px;">
                                <i class="fa fa-info-circle"></i> Formatos admitidos: PDF, Word (.docx) o Excel (.xlsx). Tamaño máx: 15MB.
                            </div>
                            @error('anexos')
                                <div class="text-danger small" style="margin-top: 4px;"><strong>{{ $message }}</strong></div>
                            @enderror
                        </div>
                    </div>

                    {{-- Campo de Acta de Posesión / Nombramiento --}}
                    <div class="col-xs-12 col-md-6 field-group-modern" style="display:none" id="acta">
                        <div class="upload-card-highlight" style="border-color: #d97706; background-color: #fffdf5;">
                            <div class="upload-card-title" style="color: #92400e;">
                                <i class="fa fa-file-text-o text-warning"></i> Resolución o Acta de Posesión / Nombramiento <span class="req-star">*</span>
                            </div>
                            <input class="form-control modern-input @error('acta_nombramiento') is-invalid @enderror" id="file_acta" type="file" name="acta_nombramiento" accept=".pdf">
                            <div class="small text-muted" style="margin-top: 5px;">
                                <i class="fa fa-info-circle"></i> Adjunte el documento en formato PDF escaneado legible.
                            </div>
                            @error('acta_nombramiento')
                                <div class="text-danger small" style="margin-top: 4px;"><strong>{{ $message }}</strong></div>
                            @enderror
                        </div>
                    </div>

                </div>

                {{-- Descripción del Requerimiento --}}
                <div class="field-group-modern">
                    <label for="solicitud" class="field-label-modern">
                        <i class="fa fa-align-left text-primary"></i> Descripción Detallada del Requerimiento <span class="req-star">*</span>
                    </label>
                    <textarea class="form-control modern-input @error('solicitud') is-invalid @enderror" 
                              rows="4" 
                              placeholder="Describa de manera clara y detallada la solicitud de soporte..." 
                              name="solicitud" 
                              id="solicitud" 
                              required>{{ old('solicitud') }}</textarea>
                    @error('solicitud')
                        <div class="text-danger small" style="margin-top: 4px;"><strong>{{ $message }}</strong></div>
                    @enderror
                </div>

                {{-- Botonera de Acción --}}
                <div class="row" style="margin-top: 15px;">
                    <div class="col-xs-12 col-sm-6 form-group">
                        <button class="btn-solid-primary-modern" type="submit" id="btnGuardarSolicitud">
                            <i class="fa fa-paper-plane"></i> Guardar y Radicar Solicitud
                        </button>
                    </div>
                    <div class="col-xs-12 col-sm-6 form-group">
                        <a href="{!! url('/usuarios')!!}" class="btn-outline-cancel-modern">
                            <i class="fa fa-times"></i> Cancelar y Volver
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- =========================================================================
         3. HISTORIAL DE SOLICITUDES AL GRUPO DE SOPORTE
         ========================================================================= --}}
    @if($solicitudes != null)
    <div class="usuario-card">
        <div class="usuario-card-header">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa fa-history" style="font-size: 17px;"></i>
                <h3 style="margin: 0; font-size: 14px; font-weight: 600; color: #fff;">Historial de Solicitudes al Grupo de Soporte</h3>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <button onclick="location.reload()" class="btn btn-xs" style="background: rgba(255,255,255,0.2); color: #fff; border: none; padding: 5px 12px; border-radius: 4px; font-weight: 600;">
                    <i class="fa fa-refresh"></i> Actualizar
                </button>
                <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700;">
                    TOTAL: {{ count($solicitudes) }}
                </span>
            </div>
        </div>

        <div class="usuario-card-body" style="padding: 15px;">
            <div class="table-responsive">
                <table id="table9" class="table table-bordered table-striped table-hover table-modern" style="margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th style="width: 140px;">PRESENTÓ</th>
                            <th style="width: 150px;">TIPO SOLICITUD</th>
                            <th>SOLICITUD</th>
                            <th style="width: 110px;">ESTADO</th>
                            <th>SOLUCIÓN</th>
                            <th style="width: 70px; text-align: center;">ACCIÓN</th>
                        </tr>
                    </thead>  
                    <tbody>
                        @foreach($solicitudes as $radicado)
                            <tr data-id="{!!$radicado->id!!}">
                                <td><strong>{{$radicado->funcionario}}</strong></td>
                                <td><span class="badge-pill-solid badge-pill-primary">{{$radicado->tipo_solicitud}}</span></td>
                                <td>{!!$radicado->solicitud!!}</td>
                                <td>
                                    <span class="badge-pill-solid badge-pill-{{$radicado->estado=='PENDIENTE'?'warning':'success'}}">
                                        {{$radicado->estado}}
                                    </span>
                                    @if($radicado->fecha_solucion)
                                        <br><small class="text-muted" style="font-size: 11px;">{{$radicado->fecha_solucion}}</small>
                                    @endif
                                </td>
                                <td>
                                    <div style="max-height: 180px; overflow-y: auto; font-size: 13px;">
                                        {!! preg_replace('/<img(.*?)style="(.*?)"(.*?)>/i', 
                                            '<img$1style="$2 max-width:100%; height:auto;"$3>', 
                                            $radicado->respuesta) !!}
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($radicado->respuesta == null)
                                        <a class="eliminarRegistro badge-pill-solid badge-pill-danger" style="cursor: pointer; padding: 6px 10px;" title="Eliminar solicitud">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- Formulario oculto para eliminación vía AJAX --}}
    <form id="form-delete-Registro" action="{{ route('usuario.delete.servicio',':REGISTRO_ID') }}" method="POST">
    @csrf
    @method('DELETE')
    </form>
</div>

@push('scripts')
<script src="/tablefilter/tablefilter.js"></script>

<script>
$(document).ready(function() {

    // =========================================================================
    // 1. BÚSQUEDA DE EMPLEADO POR CÉDULA CON PERMISIÓN DE ESCRITURA LIBRE
    // =========================================================================
    const inputCedula = $('#id_funcionario');
    const inputNombre = $('#funcionario');
    const btnBuscar = $('#btnBuscarCedula');
    const spinner = $('#spinnerCedula');
    const feedbackBox = $('#feedbackCedula');
    let lastSearchedCedula = '';
    let debounceTimer = null;

    function consultarEmpleadoPorCedula(cedula) {
        cedula = (cedula || '').toString().trim();
        if (!cedula || cedula.length < 3) {
            feedbackBox.hide().empty();
            return;
        }

        if (cedula === lastSearchedCedula) {
            return;
        }
        lastSearchedCedula = cedula;

        spinner.show();
        btnBuscar.prop('disabled', true);
        $('#iconBuscarCedula').removeClass('fa-search').addClass('fa-spinner fa-spin');

        // Petición a la ruta de consulta de empleado
        $.ajax({
            url: '/usuarios/consulta/cedula/corte/' + encodeURIComponent(cedula),
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .done(function(response) {
            // Caso A: Empleado encontrado en la base de datos
            if (response && (response.nameE || response.cedulaE)) {
                const nombreCompleto = $.trim((response.nameE || '') + ' ' + (response.lastnameE || ''));
                inputNombre.val(nombreCompleto);

                const cargo = response.cargo_titular || response.cargo || 'Funcionario Judicial';
                const dependencia = response.dependencia_titular || response.cod_despacho || '';

                feedbackBox.html(`
                    <div class="feedback-empleado-exito">
                        <i class="fa fa-check-circle fa-lg text-success" style="margin-top: 2px;"></i>
                        <div>
                            <strong>✓ Funcionario registrado:</strong> ${nombreCompleto}<br>
                            <small class="text-muted"><i class="fa fa-briefcase"></i> ${cargo} ${dependencia ? ' • <i class="fa fa-building-o"></i> ' + dependencia : ''}</small>
                        </div>
                    </div>
                `).fadeIn(200);

            } else {
                // Caso B: Cédula no encontrada - Permitir escribir nombre manualmente ("donde no exista deje escribir")
                feedbackBox.html(`
                    <div class="feedback-empleado-info">
                        <i class="fa fa-info-circle fa-lg text-primary" style="margin-top: 2px;"></i>
                        <div>
                            <strong>Cédula no encontrada en el censo:</strong> No se encontró registro previo. Puede escribir el nombre y apellidos completos directamente a continuación.
                        </div>
                    </div>
                `).fadeIn(200);

                // No bloquear ni deshabilitar el campo de nombre
                if (!$.trim(inputNombre.val())) {
                    inputNombre.focus();
                }
            }
        })
        .fail(function(xhr) {
            // En caso de error de red, igualmente permitir escribir
            feedbackBox.html(`
                <div class="feedback-empleado-info">
                    <i class="fa fa-info-circle fa-lg text-primary" style="margin-top: 2px;"></i>
                    <div>
                        <strong>Consulta no disponible temporalmente:</strong> Ingrese el nombre completo del funcionario manualmente.
                    </div>
                </div>
            `).fadeIn(200);
        })
        .always(function() {
            spinner.hide();
            btnBuscar.prop('disabled', false);
            $('#iconBuscarCedula').removeClass('fa-spinner fa-spin').addClass('fa-search');
        });
    }

    // Evento al presionar botón de búsqueda
    btnBuscar.on('click', function(e) {
        e.preventDefault();
        consultarEmpleadoPorCedula(inputCedula.val());
    });

    // Evento al presionar Enter en el input de cédula
    inputCedula.on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            consultarEmpleadoPorCedula(this.value);
        }
    });

    // Búsqueda automática con debounce al escribir (si tiene 5 o más caracteres)
    inputCedula.on('input', function() {
        clearTimeout(debounceTimer);
        const val = $.trim(this.value);
        if (val.length === 0) {
            feedbackBox.hide().empty();
            lastSearchedCedula = '';
            return;
        }
        if (val.length >= 6) {
            debounceTimer = setTimeout(function() {
                consultarEmpleadoPorCedula(val);
            }, 600);
        }
    });

    // Búsqueda al salir del campo (blur)
    inputCedula.on('blur', function() {
        const val = $.trim(this.value);
        if (val.length >= 3 && val !== lastSearchedCedula) {
            consultarEmpleadoPorCedula(val);
        }
    });


    // =========================================================================
    // 2. ALERTAS Y RESALTADO DE FORMATOS SEGÚN EL TIPO DE SOLICITUD
    // =========================================================================
    const selectTipo = $('#select');
    const cajaAlerta = $('#alertaRequerimientoTipo');
    const alertaTitulo = $('#alertaTitulo');
    const alertaBadge = $('#alertaBadgeTipo');
    const alertaMensaje = $('#alertaMensaje');
    const alertaBotonera = $('#alertaBotoneraDescarga');
    
    const anexosDiv = $('#anexos');
    const actaDiv = $('#acta');
    const fileAnexo = $('#file_anexo');
    const fileActa = $('#file_acta');
    const textareaSolicitud = $('#solicitud');

    function actualizarInterfazPorTipo(tipo) {
        tipo = (tipo || '').toString().trim();

        // 1. Limpiar estado de resaltado de todas las tarjetas superiores
        $('.btn-format-card').removeClass('format-card-highlighted');
        $('.badge-requerido-pulse').hide();

        // 2. Restablecer campos de archivos y columnas
        anexosDiv.removeClass('col-md-12').addClass('col-md-6').hide();
        actaDiv.removeClass('col-md-12').addClass('col-md-6').hide();
        fileAnexo.removeAttr('required');
        fileActa.removeAttr('required');
        cajaAlerta.hide().removeClass('alerta-tipo-primary alerta-tipo-warning alerta-tipo-success');
        alertaBotonera.hide().empty();

        if (!tipo) {
            return;
        }

        // =====================================================================
        // CASO 1: VPN USUARIO REMOTO
        // =====================================================================
        if (tipo.indexOf('VPN') !== -1) {
            // Resaltar tarjeta superior
            const cardVPN = $('#card-formato-vpn');
            cardVPN.addClass('format-card-highlighted');
            cardVPN.find('.badge-requerido-pulse').show();

            // Configurar alerta destacada
            cajaAlerta.addClass('alerta-tipo-primary').show();
            alertaTitulo.html('<i class="fa fa-laptop me-1"></i> Formato Requerido: Formato Solicitud VPN Remoto');
            alertaBadge.text('FORMATO OBLIGATORIO').removeClass().addClass('badge-pill-solid badge-pill-primary');
            alertaMensaje.html('Para tramitar la conexión remota debe adjuntar obligatoriamente el <strong>Formato Solicitud VPN Remoto</strong> debidamente diligenciado y con las autorizaciones correspondientes.');
            
            alertaBotonera.html(`
                <a onclick="window.open('/img/1formatos/FormulariosolicitudVPN.docx','popup','width=800,height=600')" class="btn-alerta-download">
                    <i class="fa fa-download"></i> Descargar Formato Solicitud VPN Remoto (Word)
                </a>
            `).show();

            // Mostrar campo de archivo anexo en ancho completo
            anexosDiv.removeClass('col-md-6').addClass('col-md-12').slideDown(250);
            fileAnexo.attr('required', true);
            textareaSolicitud.attr('placeholder', 'Indique justificación del uso de VPN, correo institucional y teléfono de contacto...');
        }

        // =====================================================================
        // CASO 2: SOLICITUD FIRMA ELECTRONICA
        // =====================================================================
        else if (tipo.indexOf('FIRMA ELECTRONICA') !== -1) {
            // Resaltar tarjeta superior
            const cardFirma = $('#card-formato-firma');
            cardFirma.addClass('format-card-highlighted');
            cardFirma.find('.badge-requerido-pulse').show();

            // Configurar alerta destacada
            cajaAlerta.addClass('alerta-tipo-primary').show();
            alertaTitulo.html('<i class="fa fa-pencil-square-o me-1"></i> Formato Requerido: Formato Firma Electrónica');
            alertaBadge.text('FORMATO + ACTA').removeClass().addClass('badge-pill-solid badge-pill-primary');
            alertaMensaje.html('Para la expedición de Firma Electrónica debe adjuntar el <strong>Formato Firma Electrónica</strong> en Excel debidamente diligenciado y el <strong>Acta de Nombramiento o Posesión</strong> en formato PDF.');

            alertaBotonera.html(`
                <a onclick="window.open('/img/1formatos/FormatoFimaElectronica .xlsx','popup','width=800,height=600')" class="btn-alerta-download">
                    <i class="fa fa-download"></i> Descargar Formato Firma Electrónica (Excel)
                </a>
            `).show();

            // Mostrar ambos campos (cada uno ocupa la mitad)
            anexosDiv.removeClass('col-md-12').addClass('col-md-6').slideDown(250);
            actaDiv.removeClass('col-md-12').addClass('col-md-6').slideDown(250);
            fileAnexo.attr('required', true);
            fileActa.attr('required', true);
            textareaSolicitud.attr('placeholder', 'Indique cargo del titular, despacho y justificación de la firma electrónica...');
        }

        // =====================================================================
        // CASO 3: TYBA (JUSTICIA XXI WEB)
        // =====================================================================
        else if (tipo.indexOf('TYBA') !== -1 || tipo.indexOf('JUSTICIA XXI WEB') !== -1) {
            // Resaltar tarjeta superior
            const cardTyba = $('#card-formato-tyba');
            cardTyba.addClass('format-card-highlighted');
            cardTyba.find('.badge-requerido-pulse').show();

            // Configurar alerta destacada
            cajaAlerta.addClass('alerta-tipo-primary').show();
            alertaTitulo.html('<i class="fa fa-gavel me-1"></i> Formato Requerido: Formato Justicia XXI Web');
            alertaBadge.text('FORMATO TYBA').removeClass().addClass('badge-pill-solid badge-pill-primary');
            alertaMensaje.html('Para trámites y creación de usuario en el aplicativo Justicia XXI Web (TYBA) debe adjuntar el <strong>Formato Justicia XXI Web</strong> oficial debidamente diligenciado.');

            alertaBotonera.html(`
                <a onclick="window.open('/img/1formatos/SolicitudUsuariosJXXIWeb.pdf','popup','width=800,height=600')" class="btn-alerta-download">
                    <i class="fa fa-download"></i> Descargar Formato Justicia XXI Web (PDF)
                </a>
                <a onclick="window.open('/img/1formatos/CorreccionesJusticiaXXIWEB.pdf','popup','width=800,height=600')" class="btn-alerta-download" style="background-color: #475569; border-color: #475569; margin-left: 5px;">
                    <i class="fa fa-book"></i> Guía de Correcciones
                </a>
            `).show();

            anexosDiv.removeClass('col-md-6').addClass('col-md-12').slideDown(250);
            fileAnexo.attr('required', true);
            textareaSolicitud.attr('placeholder', 'Indique si es creación, asignación de rol o cambio en Justicia XXI Web...');
        }

        // =====================================================================
        // CASO 4: CREACION USUARIO SGDE
        // =====================================================================
        else if (tipo.indexOf('CREACION USUARIO SGDE') !== -1) {
            // Resaltar tarjeta superior
            const cardSgde = $('#card-formato-sgde');
            cardSgde.addClass('format-card-highlighted');
            cardSgde.find('.badge-requerido-pulse').show();

            // Configurar alerta destacada
            cajaAlerta.addClass('alerta-tipo-primary').show();
            alertaTitulo.html('<i class="fa fa-file-text-o me-1"></i> Formato Requerido: Formato Solicitud Usuario SGDE');
            alertaBadge.text('FORMATO SGDE').removeClass().addClass('badge-pill-solid badge-pill-primary');
            alertaMensaje.html('Para la creación de usuario en el Sistema de Gestión de Documentos Electrónicos (SGDE) debe adjuntar el <strong>Formato Solicitud Usuario SGDE</strong> debidamente diligenciado.');

            alertaBotonera.html(`
                <a onclick="window.open('/img/1formatos/Formato Solicitud Usuario SGDE.docx','popup','width=800,height=600')" class="btn-alerta-download">
                    <i class="fa fa-download"></i> Descargar Formato Solicitud Usuario SGDE (Word)
                </a>
            `).show();

            anexosDiv.removeClass('col-md-6').addClass('col-md-12').slideDown(250);
            fileAnexo.attr('required', true);
            textareaSolicitud.attr('placeholder', 'Indique los permisos y dependencias a asociar en el SGDE...');
        }

        // =====================================================================
        // CASO 5: CREACION USUARIO DOMINIO (Solo 1 archivo: Resolución o Acta)
        // =====================================================================
        else if (tipo === 'CREACION USUARIO DOMINIO') {
            cajaAlerta.addClass('alerta-tipo-warning').show();
            alertaTitulo.html('<i class="fa fa-file-text-o text-warning me-1"></i> Documento Requerido: Resolución o Acta de Posesión / Nombramiento');
            alertaBadge.text('UN SOLO DOCUMENTO').removeClass().addClass('badge-pill-solid badge-pill-warning');
            alertaMensaje.html('<strong>Atención:</strong> Para la creación de usuario de dominio debe adjuntar <strong>un solo documento (Resolución de Nombramiento o Acta de Posesión)</strong> debidamente legalizado en formato PDF.');

            // Ocultar campo de anexos (no son 2 documentos, es solo uno)
            anexosDiv.hide();
            fileAnexo.removeAttr('required');

            // Mostrar ÚNICAMENTE el campo de Resolución o Acta de Posesión / Nombramiento en ancho completo
            actaDiv.removeClass('col-md-6').addClass('col-md-12').slideDown(250);
            fileActa.attr('required', true);
            textareaSolicitud.attr('placeholder', 'Indique nombre completo, cédula, cargo y despacho del nuevo funcionario para el usuario de red...');
        }

        // =====================================================================
        // CASO 6: SOPORTE USUARIO DOMINIO (Desbloqueo / Restablecimiento)
        // =====================================================================
        else if (tipo.indexOf('SOPORTE USUARIO DOMINIO') !== -1) {
            cajaAlerta.addClass('alerta-tipo-primary').show();
            alertaTitulo.html('<i class="fa fa-unlock-alt me-1"></i> Soporte Usuario Dominio (Desbloqueo y Restablecimiento)');
            alertaBadge.text('DESBLOQUEO / CLAVE').removeClass().addClass('badge-pill-solid badge-pill-primary');
            alertaMensaje.html('<strong>Soporte de Cuenta de Red:</strong> Esta opción es para <strong>desbloqueo de cuenta, restablecimiento de contraseña</strong> o sincronización de clave de acceso al dominio institucional de la Rama Judicial.');

            // En soporte de clave no es obligatorio adjuntar archivo
            anexosDiv.removeClass('col-md-6').addClass('col-md-12').slideDown(250);
            fileAnexo.removeAttr('required');
            textareaSolicitud.attr('placeholder', 'Indique el usuario de red a desbloquear o restablecer clave (ej: jperezm), número de teléfono celular de contacto y despacho...');
        }

        // =====================================================================
        // CASO 7: CREACION CORREO ELECTRONICO (Solo 1 archivo: Resolución o Acta)
        // =====================================================================
        else if (tipo.indexOf('CORREO ELECTRONICO') !== -1) {
            cajaAlerta.addClass('alerta-tipo-warning').show();
            alertaTitulo.html('<i class="fa fa-envelope-o me-1"></i> Documento Requerido: Resolución o Acta de Posesión / Nombramiento');
            alertaBadge.text('UN SOLO DOCUMENTO').removeClass().addClass('badge-pill-solid badge-pill-warning');
            alertaMensaje.html('Para la creación de correo institucional (@cendoj.ramajudicial.gov.co) debe adjuntar la <strong>Resolución de Nombramiento o Acta de Posesión</strong> en formato PDF.');

            anexosDiv.hide();
            fileAnexo.removeAttr('required');

            actaDiv.removeClass('col-md-6').addClass('col-md-12').slideDown(250);
            fileActa.attr('required', true);
            textareaSolicitud.attr('placeholder', 'Indique nombres, apellidos, cédula y cargo para la creación de cuenta de correo...');
        }

        // =====================================================================
        // CASO 8: BANCO AGRARIO
        // =====================================================================
        else if (tipo.indexOf('BANCO AGRARIO') !== -1) {
            cajaAlerta.addClass('alerta-tipo-success').show();
            alertaTitulo.html('<i class="fa fa-university me-1"></i> Requerimiento Banco Agrario');
            alertaBadge.text('DATOS REQUERIDOS').removeClass().addClass('badge-pill-solid badge-pill-success');
            alertaMensaje.html('<strong>Información requerida:</strong> Es indispensable indicar en la descripción la <strong>Cédula del solicitante</strong> y la acción exacta a realizar sobre el portal Banco Agrario.');

            anexosDiv.slideDown(250);
            fileAnexo.removeAttr('required');
            textareaSolicitud.attr('placeholder', 'Indique Cédula del solicitante, cuenta o juzgado y acción requerida en Banco Agrario...');
        }

        // Otros requerimientos estándar
        else {
            anexosDiv.slideDown(250);
            fileAnexo.removeAttr('required');
            textareaSolicitud.attr('placeholder', 'Describa claramente el requerimiento solicitado...');
        }
    }

    // Inicializar o sincronizar Select2 con ancho al 100%
    if ($.fn.select2) {
        selectTipo.select2({
            placeholder: "-- Seleccione tipo de Solicitud --",
            width: '100%'
        });
    }

    // Escuchar cambios en el selector (soporta Select2 y cambio nativo)
    selectTipo.on('change select2:select', function() {
        actualizarInterfazPorTipo($(this).val());
    });

    // Ejecutar al cargar la página si ya hay un valor seleccionado (por ejemplo en validación old())
    if (selectTipo.val()) {
        actualizarInterfazPorTipo(selectTipo.val());
    }


    // =========================================================================
    // 3. ELIMINACIÓN DE REGISTROS VÍA AJAX
    // =========================================================================
    $('.eliminarRegistro').click(function(e) {       
        e.preventDefault();
        let fila = $(this).closest('tr');
        let id = fila.data('id');
        let form = $('#form-delete-Registro');
        let url = form.attr('action').replace(':REGISTRO_ID', id);
        let data = form.serialize();

        if (confirm('¿Está seguro de que desea eliminar este ticket de requerimiento?')) {
            fila.fadeOut(300, function() {
                $(this).remove();
            });
            $.post(url, data, function(result) {
                $("#msj-eliminacion").html("<strong>" + (result || 'Requerimiento eliminado exitosamente.') + "</strong>").fadeIn(200);
            }).fail(function() {
                alert('No fue posible eliminar el registro en este momento.');
                location.reload();
            });
        }
    });

});
</script>

{{-- Exportar tabla a Excel --}}
<script src="/js/exportTabla/FileSaver.min.js"></script>
<script src="/js/exportTabla/Blob.min.js"></script>
<script src="/js/exportTabla/xls.core.min.js"></script>
<script src="/js/exportTabla/js/tableexport.js"></script>
<script>
if (typeof $.fn.tableExport !== 'undefined') {
    $("table").tableExport({
        formats: ["xlsx"],
        position: 'top',
        bootstrap: true,
        fileName: "Solicitudes_Grupo_Soporte",
    });
}
</script>
@endpush

@endsection
