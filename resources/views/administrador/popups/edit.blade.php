@extends('layouts.admin')

@section('title', 'Editar Notificación Pop-up')
@section('cabecera', 'Editar Notificación Pop-up (Ruta Raíz)')

@section('content')
@include('alerts.request')

<style>
    .card-popup-form {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        padding: 24px;
        margin-bottom: 25px;
        border-top: 4px solid #004182;
    }
    .form-group label {
        font-weight: 700;
        color: #1e293b;
        font-size: 13px;
        margin-bottom: 6px;
    }
    .form-control {
        border-radius: 4px;
        border: 1px solid #cbd5e1;
        box-shadow: none;
    }
    .form-control:focus {
        border-color: #004182;
        box-shadow: 0 0 0 1px #004182;
    }
    .file-preview-box {
        border: 2px dashed #cbd5e1;
        border-radius: 6px;
        padding: 15px;
        text-align: center;
        background: #f8fafc;
        margin-top: 8px;
    }
    .preview-img {
        max-width: 100%;
        max-height: 220px;
        border-radius: 4px;
        display: block;
        margin: 10px auto 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .helper-text {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }
</style>

<div class="card-popup-form">
    <div class="row" style="margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
        <div class="col-sm-8">
            <h4 style="margin: 0; font-weight: 700; color: #004182;">
                <i class="fa fa-pencil-square-o text-warning"></i> Modificar Notificación Pop-up #{{ $popup->id }}
            </h4>
            <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">
                Actualice los contenidos o cambie los archivos adjuntos según se requiera.
            </p>
        </div>
        <div class="col-sm-4 text-right">
            <a href="{{ route('admin.popups.index') }}" class="btn btn-default" style="font-weight: 600; border-radius: 4px;">
                <i class="fa fa-arrow-left"></i> Volver al Listado
            </a>
        </div>
    </div>

    <form action="{{ route('admin.popups.update', $popup->id) }}" method="POST" enctype="multipart/form-data" id="formPopupEdit">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- Columna Izquierda: Información de Texto --}}
            <div class="col-md-7">
                <div class="form-group">
                    <label for="titulo">
                        Título del Comunicado o Notificación <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           name="titulo" 
                           id="titulo" 
                           class="form-control" 
                           maxlength="200"
                           required 
                           value="{{ old('titulo', $popup->titulo) }}" 
                           placeholder="Ej: Mantenimiento programado de servidores">
                    <div class="helper-text">Título visible en la cabecera del pop-up. Máximo 200 caracteres.</div>
                </div>

                <div class="form-group">
                    <label for="contenido">
                        Contenido o Mensaje Descriptivo
                    </label>
                    <textarea name="contenido" 
                              id="contenido" 
                              rows="6" 
                              class="form-control" 
                              maxlength="5000"
                              placeholder="Escriba aquí los detalles del aviso...">{{ old('contenido', $popup->contenido) }}</textarea>
                    <div class="helper-text">Texto explicativo principal. Admite saltos de línea.</div>
                </div>

                <div class="row">
                    <div class="col-md-7">
                        <div class="form-group">
                            <label for="url_enlace">
                                <i class="fa fa-link text-info"></i> Enlace Web / URL de Acción (Opcional)
                            </label>
                            <input type="url" 
                                   name="url_enlace" 
                                   id="url_enlace" 
                                   class="form-control" 
                                   value="{{ old('url_enlace', $popup->url_enlace) }}" 
                                   placeholder="https://ejemplo.gov.co/formulario">
                            <div class="helper-text">Si se define, aparecerá un botón hacia esta página web.</div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="url_texto_boton">
                                Texto del Botón de Enlace
                            </label>
                            <input type="text" 
                                   name="url_texto_boton" 
                                   id="url_texto_boton" 
                                   class="form-control" 
                                   maxlength="80"
                                   value="{{ old('url_texto_boton', $popup->url_texto_boton) }}" 
                                   placeholder="Ej: Ingresar Aquí">
                            <div class="helper-text">Etiqueta del botón.</div>
                        </div>
                    </div>
                </div>

                <div class="well well-sm" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; margin-top: 10px;">
                    <h5 style="margin-top: 0; font-weight: 700; color: #1e293b;">
                        <i class="fa fa-sliders text-primary"></i> Configuración de Publicación y Frecuencia
                    </h5>
                    
                    <div class="checkbox" style="margin-bottom: 10px;">
                        <label style="font-weight: 600; color: #0f172a;">
                            <input type="checkbox" name="activo" value="1" {{ old('activo', $popup->activo ? '1' : '0') == '1' ? 'checked' : '' }}>
                            <strong class="text-success">Activar este pop-up en la ruta raíz (<code>/</code>)</strong>
                        </label>
                        <div class="helper-text" style="margin-left: 20px;">
                            Al activarlo, se desactiva cualquier otro pop-up activo automáticamente.
                        </div>
                    </div>

                    <div class="checkbox">
                        <label style="font-weight: 600; color: #0f172a;">
                            <input type="checkbox" name="mostrar_una_vez" value="1" {{ old('mostrar_una_vez', $popup->mostrar_una_vez ? '1' : '0') == '1' ? 'checked' : '' }}>
                            <strong>Mostrar solo 1 vez por navegador (Recomendado para no incomodar)</strong>
                        </label>
                        <div class="helper-text" style="margin-left: 20px;">
                            Evita volver a abrir el modal a usuarios que ya lo cerraron en este navegador.
                        </div>
                    </div>

                    <div class="checkbox" style="margin-top: 12px; padding-top: 10px; border-top: 1px dashed #cbd5e1;">
                        <label style="font-weight: 700; color: #b45309;">
                            <input type="checkbox" name="reenviar_a_todos" value="1">
                            <i class="fa fa-paper-plane"></i> Reenviar como nuevo envío a todos los usuarios (Re-notificar en todas las rutas)
                        </label>
                        <div class="helper-text" style="margin-left: 20px;">
                            Envío actual: <strong>#{{ $popup->version_envio ?? 1 }}</strong>. Al marcar esta opción se incrementará el número de envío y se volverá a desplegar a todos los usuarios, incluso a quienes ya lo habían visto y cerrado.
                        </div>
                    </div>
                </div>
            </div>

            {{-- Columna Derecha: Multimedia & Archivos --}}
            <div class="col-md-5">
                <div class="form-group">
                    <label for="imagen">
                        <i class="fa fa-picture-o text-primary"></i> Imagen del Pop-up (Opcional)
                    </label>
                    <input type="file" 
                           name="imagen" 
                           id="imagen" 
                           class="form-control" 
                           accept="image/jpeg,image/png,image/webp,image/gif"
                           onchange="previewImagen(this)">
                    <div class="helper-text">Suba un archivo solo si desea reemplazar la imagen actual. Máximo 5 MB.</div>

                    <div class="file-preview-box" id="boxPreviewImagen">
                        @if($popup->imagen && $popup->url_imagen)
                            <span style="color: #1e293b; font-size: 12px; font-weight: 600; display: block;" id="textPreviewImagen">
                                Imagen actual:
                            </span>
                            <img id="imgPreview" class="preview-img" src="{{ $popup->url_imagen }}" alt="Imagen actual">
                            <a href="{{ $popup->url_imagen }}" target="_blank" class="btn btn-default btn-xs" style="margin-top: 8px;">
                                <i class="fa fa-external-link"></i> Abrir en tamaño real
                            </a>
                            <i class="fa fa-image fa-2x" style="color: #94a3b8; display: none; margin-bottom: 5px;" id="iconPreviewImagen"></i>
                        @else
                            <i class="fa fa-image fa-2x" style="color: #94a3b8; display: block; margin-bottom: 5px;" id="iconPreviewImagen"></i>
                            <span style="color: #64748b; font-size: 12px;" id="textPreviewImagen">Sin imagen actualmente cargada</span>
                            <img id="imgPreview" class="preview-img" style="display: none;" alt="Vista previa">
                        @endif
                    </div>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <label for="documento">
                        <i class="fa fa-file-pdf-o text-danger"></i> Documento Adjunto (Opcional)
                    </label>
                    <input type="file" 
                           name="documento" 
                           id="documento" 
                           class="form-control" 
                           accept=".pdf,.doc,.docx,.xls,.xlsx"
                           onchange="previewDocumento(this)">
                    <div class="helper-text">Suba un archivo solo si desea reemplazar el documento actual. Máximo 15 MB.</div>

                    <div class="file-preview-box" id="boxPreviewDoc" style="text-align: left; padding: 12px 15px;">
                        <div style="font-size: 13px; color: #64748b;" id="textPreviewDoc">
                            @if($popup->documento && $popup->url_documento)
                                <strong class="text-primary"><i class="fa fa-file-text-o"></i> Documento actual:</strong> {{ $popup->documento_nombre_original ?? $popup->documento }}
                                <a href="{{ $popup->url_documento }}" target="_blank" class="btn btn-default btn-xs" style="margin-left: 8px;">
                                    <i class="fa fa-download"></i> Descargar
                                </a>
                            @else
                                <i class="fa fa-paperclip"></i> Sin documento adjunto.
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top: 25px; border-top: 1px solid #e2e8f0; padding-top: 20px;">
            <div class="col-sm-12 text-right">
                <a href="{{ route('admin.popups.index') }}" class="btn btn-default" style="font-weight: 600; border-radius: 4px; margin-right: 8px;">
                    Cancelar
                </a>
                <button type="submit" class="btn btn-success" style="font-weight: 700; border-radius: 4px; padding: 8px 24px; background-color: #004182; border-color: #004182;">
                    <i class="fa fa-check-circle"></i> Guardar Cambios
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    function previewImagen(input) {
        const file = input.files[0];
        const preview = document.getElementById('imgPreview');
        const icon = document.getElementById('iconPreviewImagen');
        const text = document.getElementById('textPreviewImagen');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (icon) icon.style.display = 'none';
                text.textContent = 'Nueva imagen seleccionada: ' + file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            };
            reader.readAsDataURL(file);
        }
    }

    function previewDocumento(input) {
        const file = input.files[0];
        const text = document.getElementById('textPreviewDoc');
        if (file) {
            text.innerHTML = '<strong class="text-success"><i class="fa fa-check"></i> Nuevo archivo: ' + file.name + '</strong> (' + (file.size / 1024).toFixed(1) + ' KB)';
        }
    }
</script>
@endsection

