@extends('layouts.admin')

@section('title', 'Crear Notificación Pop-up')
@section('cabecera', 'Nueva Notificación Pop-up (Ruta Raíz)')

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
        display: none;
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
                <i class="fa fa-plus-circle text-primary"></i> Configurar Notificación Emergente (Pop-up)
            </h4>
            <p style="margin: 4px 0 0; color: #64748b; font-size: 13px;">
                Complete los campos para mostrar el aviso a todos los usuarios que entren a la página de inicio.
            </p>
        </div>
        <div class="col-sm-4 text-right">
            <a href="{{ route('admin.popups.index') }}" class="btn btn-default" style="font-weight: 600; border-radius: 4px;">
                <i class="fa fa-arrow-left"></i> Volver al Listado
            </a>
        </div>
    </div>

    <form action="{{ route('admin.popups.store') }}" method="POST" enctype="multipart/form-data" id="formPopup">
        @csrf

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
                           value="{{ old('titulo') }}" 
                           placeholder="Ej: Mantenimiento programado de servidores / Circular No. 014">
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
                              placeholder="Escriba aquí los detalles del aviso, fechas, destinatarios, instrucciones o alcance...">{{ old('contenido') }}</textarea>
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
                                   value="{{ old('url_enlace') }}" 
                                   placeholder="https://ejemplo.gov.co/formulario">
                            <div class="helper-text">Si se define, aparecerá un botón hacia esta página web externa o interna.</div>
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
                                   value="{{ old('url_texto_boton', 'Más Información') }}" 
                                   placeholder="Ej: Ingresar Aquí">
                            <div class="helper-text">Etiqueta del botón (predeterminado: Más Información).</div>
                        </div>
                    </div>
                </div>

                <div class="well well-sm" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; margin-top: 10px;">
                    <h5 style="margin-top: 0; font-weight: 700; color: #1e293b;">
                        <i class="fa fa-sliders text-primary"></i> Configuración de Publicación y Frecuencia
                    </h5>
                    
                    <div class="checkbox" style="margin-bottom: 10px;">
                        <label style="font-weight: 600; color: #0f172a;">
                            <input type="checkbox" name="activo" value="1" {{ old('activo', '1') == '1' ? 'checked' : '' }}>
                            <strong class="text-success">Activar inmediatamente este pop-up en la ruta raíz (<code>/</code>)</strong>
                        </label>
                        <div class="helper-text" style="margin-left: 20px;">
                            Al activar este pop-up, se desactivará cualquier otro pop-up activo para garantizar que solo uno se muestre.
                        </div>
                    </div>

                    <div class="checkbox">
                        <label style="font-weight: 600; color: #0f172a;">
                            <input type="checkbox" name="mostrar_una_vez" value="1" {{ old('mostrar_una_vez', '1') == '1' ? 'checked' : '' }}>
                            <strong>Mostrar solo 1 vez por navegador (Recomendado para no incomodar)</strong>
                        </label>
                        <div class="helper-text" style="margin-left: 20px;">
                            Guarda una marca local en el navegador del usuario para no volver a abrir el pop-up una vez que lo cierre, hasta que se publique uno nuevo.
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
                    <div class="helper-text">Formatos: JPG, PNG, WEBP, GIF. Máximo 5 MB.</div>

                    <div class="file-preview-box" id="boxPreviewImagen">
                        <i class="fa fa-image fa-2x" style="color: #94a3b8; display: block; margin-bottom: 5px;" id="iconPreviewImagen"></i>
                        <span style="color: #64748b; font-size: 12px;" id="textPreviewImagen">Vista previa de la imagen seleccionada</span>
                        <img id="imgPreview" class="preview-img" alt="Vista previa">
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
                    <div class="helper-text">Formatos: PDF, Word, Excel. Máximo 15 MB.</div>

                    <div class="file-preview-box" id="boxPreviewDoc" style="text-align: left; padding: 12px 15px;">
                        <div style="font-size: 13px; color: #64748b;" id="textPreviewDoc">
                            <i class="fa fa-paperclip"></i> Ningún archivo seleccionado.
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
                    <i class="fa fa-check-circle"></i> Guardar y Publicar Notificación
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
                icon.style.display = 'none';
                text.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '';
            preview.style.display = 'none';
            icon.style.display = 'block';
            text.textContent = 'Vista previa de la imagen seleccionada';
        }
    }

    function previewDocumento(input) {
        const file = input.files[0];
        const text = document.getElementById('textPreviewDoc');
        if (file) {
            text.innerHTML = '<strong class="text-success"><i class="fa fa-check"></i> ' + file.name + '</strong> (' + (file.size / 1024).toFixed(1) + ' KB)';
        } else {
            text.innerHTML = '<i class="fa fa-paperclip"></i> Ningún archivo seleccionado.';
        }
    }
</script>
@endsection

