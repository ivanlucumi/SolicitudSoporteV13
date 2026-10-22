@extends('layouts.expedientes')
@section('title', 'Editar Expediente')
@section('cabecera', 'Edición de Expediente')

@section('content')

<div class="edit-page-container">
    <!-- HEADER BAR -->
    <div class="edit-header-bar">
        <div>
            <h2>
                <i class="fa fa-pencil-square-o"></i> Editar Expediente
            </h2>
            <div style="font-size: 13px; color: #cbd5e1; margin-top: 4px;">
                Radicado: <strong style="color: #ffffff;">{{ $expediente->radicado }}</strong> 
                @if($expediente->ni) | NI: <strong style="color: #ffffff;">{{ $expediente->ni }}</strong> @endif
                | Estado: 
                @if($expediente->estado == 'EN PRESTAMO')
                    <span class="badge-modern badge-modern-danger">En Préstamo</span>
                @elseif($expediente->estado == 'INACTIVO')
                    <span class="badge-modern badge-modern-muted">Inactivo / Unificado</span>
                @else
                    <span class="badge-modern badge-modern-success">Disponible</span>
                @endif
            </div>
        </div>
        <div>
            <a href="{{ route('expediente.registrar.expediente') }}" class="btn-modern btn-modern-outline" style="color: #ffffff !important; border-color: rgba(255,255,255,0.4); background: rgba(255,255,255,0.1);">
                <i class="fa fa-arrow-left"></i> Volver a Expedientes
            </a>
        </div>
    </div>

    <!-- CARD FORM -->
    <div class="edit-form-card">
        <form action="{{ route('expediente.actualizar.expediente', $expediente->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- SECCIÓN 1: IDENTIFICACIÓN DEL PROCESO -->
            <div class="modal-section-card">
                <div class="modal-section-title">
                    <i class="fa fa-balance-scale"></i> 1. Identificación del Proceso & Imputado
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group-modern">
                            <label for="nProceso">
                                Radicación <span class="req">*</span>
                                <span id="cantidad" class="pull-right" style="text-transform: none; font-weight: normal;"></span>
                            </label>
                            <input class="form-control @error('radicado') is-invalid @enderror" 
                                   placeholder="Registrar Radicación" 
                                   autocomplete="off" 
                                   id="nProceso" 
                                   type="text" 
                                   name="radicado" 
                                   value="{{ old('radicado', $expediente->radicado ?? '') }}" 
                                   required>
                            @error('radicado')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group-modern">
                            <label for="ni">NI (Número Interno) <span class="req">*</span></label>
                            <input class="form-control @error('ni') is-invalid @enderror" 
                                   placeholder="Registrar NI" 
                                   autocomplete="off" 
                                   type="number" 
                                   name="ni" 
                                   id="ni" 
                                   value="{{ old('ni', $expediente->ni ?? '') }}" 
                                   required>
                            @error('ni')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group-modern">
                            <label for="cedula_procesado">Cédula del Procesado <span class="req">*</span></label>
                            <input class="form-control @error('cedula_procesado') is-invalid @enderror" 
                                   placeholder="Cédula procesado" 
                                   autocomplete="off" 
                                   type="text" 
                                   name="cedula_procesado" 
                                   id="cedula_procesado" 
                                   value="{{ old('cedula_procesado', $expediente->cedula_procesado ?? '') }}" 
                                   required>
                            @error('cedula_procesado')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group-modern">
                            <label for="nombre_procesado">Nombre del Procesado <span class="req">*</span></label>
                            <input class="form-control @error('nombre_procesado') is-invalid @enderror" 
                                   placeholder="Nombre procesado" 
                                   type="text" 
                                   name="nombre_procesado" 
                                   id="nombre_procesado" 
                                   value="{{ old('nombre_procesado', $expediente->nombre_procesado ?? '') }}" 
                                   required>
                            @error('nombre_procesado')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group-modern">
                            <label for="delito">Delito Principal <span class="req">*</span></label>
                            <select class="form-control select2-tags @error('delito') is-invalid @enderror" style="width:100%" name="delito" id="delito" required>
                                <option value="">Seleccione o escriba Delito</option>
                                @if(!empty($expediente->delito) && !isset($delitos[$expediente->delito]))
                                    <option value="{{ $expediente->delito }}" selected>{{ $expediente->delito }}</option>
                                @endif
                                @foreach($delitos as $key => $value)
                                    <option value="{{ $key }}" @selected(old('delito', $expediente->delito) == $key)>{{ $value }}</option>
                                @endforeach
                            </select>
                            @error('delito')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group-modern">
                            <label for="tipo_expediente">Tipo de Proceso <span class="req">*</span></label>
                            <select class="form-control select2-tags @error('tipo_expediente') is-invalid @enderror" style="width:100%" name="tipo_expediente" id="tipo_expediente" required>
                                <option value="">Seleccione o escriba Tipo Proceso</option>
                                @if(!empty($expediente->tipo_expediente) && !isset($tproceso[$expediente->tipo_expediente]))
                                    <option value="{{ $expediente->tipo_expediente }}" selected>{{ $expediente->tipo_expediente }}</option>
                                @endif
                                @foreach($tproceso as $key => $value)
                                    <option value="{{ $key }}" @selected(old('tipo_expediente', $expediente->tipo_expediente) == $key)>{{ $value }}</option>
                                @endforeach
                            </select>
                            @error('tipo_expediente')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 2: UBICACIÓN Y ALMACENAMIENTO -->
            <div class="modal-section-card">
                <div class="modal-section-title">
                    <i class="fa fa-archive"></i> 2. Ubicación Física y Almacenamiento
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group-modern">
                            <label for="sede">Sede <span class="req">*</span></label>
                            <select class="form-control select2-tags @error('sede') is-invalid @enderror" style="width:100%" name="sede" id="sede" required>
                                <option value="">Seleccione o escriba Sede</option>
                                @if(!empty($expediente->sede) && !isset($sedes[$expediente->sede]))
                                    <option value="{{ $expediente->sede }}" selected>{{ $expediente->sede }}</option>
                                @endif
                                @foreach($sedes as $key => $value)
                                    <option value="{{ $key }}" @selected(old('sede', $expediente->sede) == $key)>{{ $value }}</option>
                                @endforeach
                            </select>
                            @error('sede')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group-modern">
                            <label for="almacenado_en">Tipo de Empaque <span class="req">*</span></label>
                            <select class="form-control select2-tags @error('almacenado_en') is-invalid @enderror" style="width:100%" name="almacenado_en" id="almacenado_en" required>
                                <option value="">Seleccione o escriba Tipo Empaque</option>
                                @if(!empty($expediente->almacenado_en) && !isset($empaque[$expediente->almacenado_en]))
                                    <option value="{{ $expediente->almacenado_en }}" selected>{{ $expediente->almacenado_en }}</option>
                                @endif
                                @foreach($empaque as $key => $value)
                                    <option value="{{ $key }}" @selected(old('almacenado_en', $expediente->almacenado_en) == $key)>{{ $value }}</option>
                                @endforeach
                            </select>
                            @error('almacenado_en')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-4">
                        <div class="form-group-modern">
                            <label for="no_caja">No. de Caja <span class="req">*</span></label>
                            <select class="form-control select2-tags @error('no_caja') is-invalid @enderror" style="width:100%" name="no_caja" id="no_caja" required>
                                <option value="">Seleccione o escriba No. Caja</option>
                                @if(!empty($expediente->no_caja) && !isset($cajas[$expediente->no_caja]))
                                    <option value="{{ $expediente->no_caja }}" selected>{{ $expediente->no_caja }}</option>
                                @endif
                                @foreach($cajas as $key => $value)
                                    <option value="{{ $key }}" @selected(old('no_caja', $expediente->no_caja) == $key)>{{ $value }}</option>
                                @endforeach
                            </select>
                            @error('no_caja')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-4">
                        <div class="form-group-modern">
                            <label for="cuadernos">No. Cuaderno</label>
                            <input class="form-control @error('cuadernos') is-invalid @enderror" 
                                   placeholder="Ej: 1, 2, C1, Copias" 
                                   autocomplete="off" 
                                   type="text" 
                                   name="cuadernos" 
                                   id="cuadernos" 
                                   value="{{ old('cuadernos', $expediente->cuadernos ?? '') }}">
                            @error('cuadernos')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-4">
                        <div class="form-group-modern">
                            <label for="folios">Número de Folios <span class="req">*</span></label>
                            <input class="form-control @error('folios') is-invalid @enderror" 
                                   placeholder="Cantidad folios" 
                                   autocomplete="off" 
                                   type="text" 
                                   name="folios" 
                                   id="folios" 
                                   value="{{ old('folios', $expediente->folios ?? '') }}" 
                                   required>
                            @error('folios')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 3: CONTROL DOCUMENTAL Y OBSERVACIONES -->
            <div class="modal-section-card">
                <div class="modal-section-title">
                    <i class="fa fa-calendar-check-o"></i> 3. Control Documental y Fechas
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-4">
                        <div class="form-group-modern">
                            <label for="asunto_archivo">Asunto Archivo</label>
                            <select class="form-control select2-tags @error('asunto_archivo') is-invalid @enderror" style="width:100%" name="asunto_archivo" id="asunto_archivo">
                                <option value="">Seleccione o escriba Asunto</option>
                                @if(!empty($expediente->asunto_archivo) && !isset($asuntarchivo[$expediente->asunto_archivo]))
                                    <option value="{{ $expediente->asunto_archivo }}" selected>{{ $expediente->asunto_archivo }}</option>
                                @endif
                                @foreach($asuntarchivo as $key => $value)
                                    <option value="{{ $key }}" @selected(old('asunto_archivo', $expediente->asunto_archivo) == $key)>{{ $value }}</option>
                                @endforeach
                            </select>
                            @error('asunto_archivo')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-4">
                        <div class="form-group-modern">
                            <label for="fecha_digitalizado">Fecha Digitalización</label>
                            <input class="form-control @error('fecha_digitalizado') is-invalid @enderror" 
                                   autocomplete="off" 
                                   type="date" 
                                   name="fecha_digitalizado" 
                                   id="fecha_digitalizado" 
                                   value="{{ old('fecha_digitalizado', $expediente->fecha_digitalizado ?? '') }}">
                            @error('fecha_digitalizado')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-4">
                        <div class="form-group-modern">
                            <label for="fecha_archivo">Fecha Archivo</label>
                            <input class="form-control @error('fecha_archivo') is-invalid @enderror" 
                                   autocomplete="off" 
                                   type="date" 
                                   name="fecha_archivo" 
                                   id="fecha_archivo" 
                                   value="{{ old('fecha_archivo', $expediente->fecha_archivo ?? '') }}">
                            @error('fecha_archivo')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12">
                        <div class="form-group-modern" style="margin-bottom: 0;">
                            <label for="observaciones">Observaciones Generales</label>
                            <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Observaciones o notas del expediente..." 
                                      autocomplete="off" 
                                      name="observaciones" 
                                      id="observaciones">{{ old('observaciones', $expediente->observaciones ?? '') }}</textarea>
                            @error('observaciones')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- BOTONES DE ACCIÓN -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 12px; margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--exp-border);">
                <a href="{{ route('expediente.registrar.expediente') }}" class="btn btn-default" style="font-weight: 600; border-radius: var(--exp-radius-sm); padding: 10px 20px;">
                    <i class="fa fa-times"></i> Cancelar
                </a>
                <button class="btn btn-modern btn-modern-primary" type="submit" style="padding: 11px 26px; font-size: 13px;">
                    <i class="fa fa-save"></i> Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        if (typeof initSelect2Safely === 'function') {
            initSelect2Safely($('.select2-tags'), {
                tags: true,
                width: '100%',
                placeholder: 'Seleccione o escriba una opción'
            });

            // Capturar texto escrito al cerrar o perder foco sin requerir presionar Enter
            $(document).on('select2:close', '.select2-tags', function() {
                var $select = $(this);
                var select2Data = $select.data('select2');
                if (select2Data && select2Data.dropdown) {
                    var $search = select2Data.dropdown.$search || select2Data.$dropdown.find('.select2-search__field');
                    if ($search && $search.val()) {
                        var val = $search.val().trim();
                        if (val) {
                            if ($select.find("option[value='" + val + "']").length === 0) {
                                var newOption = new Option(val, val, true, true);
                                $select.append(newOption);
                            }
                            $select.val(val).trigger('change');
                        }
                    }
                }
            });
        }

        // Antes de enviar el formulario, asegurar que cualquier texto escrito en un select2-tags sea seleccionado
        $('form').on('submit', function() {
            $(this).find('.select2-tags').each(function() {
                var $select = $(this);
                var select2Data = $select.data('select2');
                if (select2Data && select2Data.dropdown) {
                    var $search = select2Data.dropdown.$search || select2Data.$dropdown.find('.select2-search__field');
                    if ($search && $search.val()) {
                        var val = $search.val().trim();
                        if (val) {
                            if ($select.find("option[value='" + val + "']").length === 0) {
                                var newOption = new Option(val, val, true, true);
                                $select.append(newOption);
                            }
                            $select.val(val).trigger('change');
                        }
                    }
                }
            });
        });

        // Contador informativo para radicado (sin restricción forzada de 23 dígitos al editar)
        var numProceso = document.querySelector('#nProceso');
        if (numProceso) {
            numProceso.addEventListener('input', function() {
                var cantEl = document.getElementById("cantidad");
                if (cantEl) {
                    cantEl.innerHTML = '<small class="text-muted">(' + this.value.length + ' caracteres)</small>';
                }
            });
        }
    });
</script>

@endsection
