@extends('layouts.expedientes')
@section('title', 'Editar Expediente')
@section('cabecera', 'Edición de Expediente')

@section('content')
@php
    // Helper para garantizar que cualquier valor pasado al template sea un string escalar seguro para htmlspecialchars()
    $valEscalar = function($val, $fallback = '') {
        if (is_null($val)) return $fallback;
        if (is_scalar($val)) return (string) $val;
        if (is_object($val) && !($val instanceof \__PHP_Incomplete_Class) && method_exists($val, '__toString')) return (string) $val;
        return $fallback;
    };

    // Helper robusto para normalizar colecciones, arrays o colecciones casteadas con (array) que contienen *items
    $normalizarLista = function($raw) {
        if (empty($raw)) {
            return [];
        }
        if (is_object($raw)) {
            if ($raw instanceof \__PHP_Incomplete_Class) {
                $raw = (array) $raw;
            } elseif ($raw instanceof \Illuminate\Support\Collection) {
                $raw = $raw->all();
            } elseif (method_exists($raw, 'toArray')) {
                $raw = $raw->toArray();
            } else {
                $raw = (array) $raw;
            }
        }
        if (is_array($raw)) {
            foreach ($raw as $k => $v) {
                if (is_string($k) && (str_contains($k, 'items') || $k === 'items') && is_array($v)) {
                    $raw = $v;
                    break;
                }
            }
        }
        if (!is_array($raw)) {
            return [];
        }

        $clean = [];
        foreach ($raw as $k => $v) {
            if ($k === '__PHP_Incomplete_Class_Name') {
                continue;
            }
            if (is_string($k) && str_contains($k, "\0")) {
                if (is_array($v)) {
                    foreach ($v as $subK => $subV) {
                        if (is_scalar($subV) || (is_object($subV) && !($subV instanceof \__PHP_Incomplete_Class) && method_exists($subV, '__toString'))) {
                            $clean[(string)$subK] = (string)$subV;
                        }
                    }
                }
                continue;
            }

            if (is_scalar($v) || (is_object($v) && !($v instanceof \__PHP_Incomplete_Class) && method_exists($v, '__toString'))) {
                $strKey = is_scalar($k) ? (string)$k : (string)$v;
                $clean[$strKey] = (string)$v;
            } elseif (is_array($v)) {
                $optVal = $v['nombre'] ?? $v['name'] ?? $v['descripcion'] ?? $v['valor'] ?? (isset($v[0]) && is_scalar($v[0]) ? $v[0] : null);
                $optKey = $v['id'] ?? $v['codigo'] ?? $k;
                if ($optVal !== null && is_scalar($optVal)) {
                    $clean[(string)$optKey] = (string)$optVal;
                }
            }
        }
        return $clean;
    };

    // Listas normalizadas y blindadas contra arrays o __PHP_Incomplete_Class
    $tprocesoArr = $normalizarLista($tproceso ?? []);
    $sedesArr = $normalizarLista($sedes ?? []);
    $empaqueArr = $normalizarLista($empaque ?? []);
    $asuntarchivoArr = $normalizarLista($asuntarchivo ?? []);

    // Valores escalares seguros para el formulario (evita TypeError en htmlspecialchars)
    $expId = $valEscalar($expediente->id ?? 0);
    $expRadicado = $valEscalar($expediente->radicado ?? '');
    $expNi = $valEscalar($expediente->ni ?? '');
    $expEstado = $valEscalar($expediente->estado ?? '');

    $valRadicado = $valEscalar(old('radicado', $expediente->radicado ?? ''));
    $valNi = $valEscalar(old('ni', $expediente->ni ?? ''));
    $valCedula = $valEscalar(old('cedula_procesado', $expediente->cedula_procesado ?? ''));
    $valNombre = $valEscalar(old('nombre_procesado', $expediente->nombre_procesado ?? ''));
    $valDelito = $valEscalar(old('delito', $expediente->delito ?? ''));
    $valTipo = $valEscalar(old('tipo_expediente', $expediente->tipo_expediente ?? ''));
    $valSede = $valEscalar(old('sede', $expediente->sede ?? ''));
    $valEmpaque = $valEscalar(old('almacenado_en', $expediente->almacenado_en ?? ''));
    $valCaja = $valEscalar(old('no_caja', $expediente->no_caja ?? ''));
    $valCuadernos = $valEscalar(old('cuadernos', $expediente->cuadernos ?? ''));
    $valFolios = $valEscalar(old('folios', $expediente->folios ?? ''));
    $valAsunto = $valEscalar(old('asunto_archivo', $expediente->asunto_archivo ?? ''));
    $valFechaDig = $valEscalar(old('fecha_digitalizado', $expediente->fecha_digitalizado ?? ''));
    $valFechaArch = $valEscalar(old('fecha_archivo', $expediente->fecha_archivo ?? ''));
    $valObservaciones = $valEscalar(old('observaciones', $expediente->observaciones ?? ''));
@endphp

<div class="edit-page-container">
    <!-- HEADER BAR -->
    <div class="edit-header-bar">
        <div>
            <h2>
                <i class="fa fa-pencil-square-o"></i> Editar Expediente
            </h2>
            <div style="font-size: 13px; color: #cbd5e1; margin-top: 4px;">
                Radicado: <strong style="color: #ffffff;">{{ $expRadicado }}</strong> 
                @if($expNi !== '')
                    | NI: <strong style="color: #ffffff;">{{ $expNi }}</strong>
                @endif
                | Estado: 
                @if($expEstado == 'EN PRESTAMO')
                    <span class="badge-modern badge-modern-danger">En Préstamo</span>
                @elseif($expEstado == 'INACTIVO')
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

    <!-- BARRA RESUMEN DE AUDITORÍA -->
    <div style="background: #ffffff; border: 1px solid var(--exp-border); border-radius: var(--exp-radius); padding: 14px 20px; margin-bottom: 20px; box-shadow: var(--exp-shadow-sm); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 14px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 36px; height: 36px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                <i class="fa fa-user-plus"></i>
            </div>
            <div>
                <small style="color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; display: block;">Creado Por</small>
                <strong style="color: #0f172a; font-size: 13px;">{{ $expediente->creado_por ?: 'Registro Histórico / Importación' }}</strong>
                @if($expediente->created_at)
                    <span style="color: #64748b; font-size: 11.5px; margin-left: 6px;">
                        <i class="fa fa-calendar"></i> {{ $expediente->created_at->format('d/m/Y H:i') }}
                    </span>
                @endif
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 36px; height: 36px; border-radius: 50%; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                <i class="fa fa-pencil-square-o"></i>
            </div>
            <div>
                <small style="color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; display: block;">Última Edición Por</small>
                @if(!empty($expediente->editado_por))
                    <strong style="color: #0f172a; font-size: 13px;">{{ $expediente->editado_por }}</strong>
                    @if($expediente->updated_at)
                        <span style="color: #64748b; font-size: 11.5px; margin-left: 6px;">
                            <i class="fa fa-clock-o"></i> {{ $expediente->updated_at->format('d/m/Y H:i') }}
                        </span>
                    @endif
                @else
                    <span style="color: #94a3b8; font-size: 13px; font-style: italic;">Sin ediciones registradas</span>
                @endif
            </div>
        </div>

        @if(!empty($expediente->unificado_por))
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 50%; background: #f3e8ff; color: #9333ea; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa fa-link"></i>
                </div>
                <div>
                    <small style="color: #64748b; font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; display: block;">Unificado Por</small>
                    <strong style="color: #0f172a; font-size: 13px;">{{ $expediente->unificado_por }}</strong>
                    @if($expediente->fecha_unificacion)
                        <span style="color: #64748b; font-size: 11.5px; margin-left: 6px;">
                            <i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($expediente->fecha_unificacion)->format('d/m/Y H:i') }}
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- CARD FORM -->
    <div class="edit-form-card">
        <form action="{{ route('expediente.actualizar.expediente', $expId) }}" method="POST">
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
                                   value="{{ $valRadicado }}" 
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
                                   value="{{ $valNi }}" 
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
                                   value="{{ $valCedula }}" 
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
                                   value="{{ $valNombre }}" 
                                   required>
                            @error('nombre_procesado')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group-modern">
                            <label for="delito">Delito Principal <span class="req">*</span></label>
                            <select class="form-control select2-ajax-delito @error('delito') is-invalid @enderror" style="width:100%" name="delito" id="delito" required>
                                @if($valDelito !== '')
                                    <option value="{{ $valDelito }}" selected>{{ $valDelito }}</option>
                                @else
                                    <option value="">Seleccione o escriba Delito</option>
                                @endif
                            </select>
                            @error('delito')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group-modern">
                            <label for="tipo_expediente">Tipo de Proceso <span class="req">*</span></label>
                            @php
                                $normStr = function($str) {
                                    $str = mb_strtoupper(trim((string)$str), 'UTF-8');
                                    return strtr($str, [
                                        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
                                        'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U'
                                    ]);
                                };
                                $normValTipo = $normStr($valTipo);
                                $listaTipoProceso = !empty($tprocesoArr) ? $tprocesoArr : [
                                    'FÍSICO'  => 'FÍSICO',
                                    'DIGITAL' => 'DIGITAL',
                                    'HIBRIDO' => 'HIBRIDO',
                                ];
                            @endphp
                            <select class="form-control select2 @error('tipo_expediente') is-invalid @enderror" style="width:100%" name="tipo_expediente" id="tipo_expediente" required>
                                <option value="">Seleccione Tipo de Proceso</option>
                                @foreach($listaTipoProceso as $key => $value)
                                    @if(is_scalar($value) && is_scalar($key))
                                        <option value="{{ (string)$key }}" @selected($normValTipo !== '' && ($valTipo === (string)$key || $normValTipo === $normStr($key)))>{{ (string)$value }}</option>
                                    @endif
                                @endforeach
                            </select>
                            @if($valTipo !== '' && !in_array($normValTipo, ['FISICO', 'DIGITAL', 'HIBRIDO']))
                                <div class="text-warning" style="font-size: 11px; margin-top: 4px;">
                                    <i class="fa fa-info-circle"></i> Valor anterior no estándar: <strong>{{ $valTipo }}</strong>. Seleccione FÍSICO, DIGITAL o HIBRIDO para actualizar.
                                </div>
                            @endif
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
                                @if($valSede !== '' && !isset($sedesArr[$valSede]))
                                    <option value="{{ $valSede }}" selected>{{ $valSede }}</option>
                                @endif
                                @foreach($sedesArr as $key => $value)
                                    @if(is_scalar($value) && is_scalar($key))
                                        <option value="{{ (string)$key }}" @selected($valSede === (string)$key)>{{ (string)$value }}</option>
                                    @endif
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
                                @if($valEmpaque !== '' && !isset($empaqueArr[$valEmpaque]))
                                    <option value="{{ $valEmpaque }}" selected>{{ $valEmpaque }}</option>
                                @endif
                                @foreach($empaqueArr as $key => $value)
                                    @if(is_scalar($value) && is_scalar($key))
                                        <option value="{{ (string)$key }}" @selected($valEmpaque === (string)$key)>{{ (string)$value }}</option>
                                    @endif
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
                            <select class="form-control select2-ajax-caja @error('no_caja') is-invalid @enderror" style="width:100%" name="no_caja" id="no_caja" required>
                                @if($valCaja !== '')
                                    <option value="{{ $valCaja }}" selected>{{ $valCaja }}</option>
                                @else
                                    <option value="">Seleccione o escriba No. Caja</option>
                                @endif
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
                                   value="{{ $valCuadernos }}">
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
                                   value="{{ $valFolios }}" 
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
                                @if($valAsunto !== '' && !isset($asuntarchivoArr[$valAsunto]))
                                    <option value="{{ $valAsunto }}" selected>{{ $valAsunto }}</option>
                                @endif
                                @foreach($asuntarchivoArr as $key => $value)
                                    @if(is_scalar($value) && is_scalar($key))
                                        <option value="{{ (string)$key }}" @selected($valAsunto === (string)$key)>{{ (string)$value }}</option>
                                    @endif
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
                                   value="{{ $valFechaDig }}">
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
                                   value="{{ $valFechaArch }}">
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
                                      id="observaciones">{{ $valObservaciones }}</textarea>
                            @error('observaciones')
                                <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 4: AUDITORÍA & HISTORIAL DE MODIFICACIONES -->
            @php
                $tieneAuditorias = $expediente->relationLoaded('auditorias') && $expediente->auditorias->isNotEmpty();
                $conteoAuditorias = $expediente->relationLoaded('auditorias') ? $expediente->auditorias->count() : 0;
            @endphp
            <div class="modal-section-card" style="margin-top: 20px;">
                <div class="modal-section-title" style="display: flex; justify-content: space-between; align-items: center;">
                    <span>
                        <i class="fa fa-history"></i> 4. Auditoría & Trazabilidad de Cambios
                    </span>
                    <span class="badge" style="background: #004182; color: #ffffff; font-weight: 600; font-size: 11px;">
                        {{ $conteoAuditorias }} registro(s)
                    </span>
                </div>

                @if($tieneAuditorias)
                    <div class="table-responsive" style="margin-top: 10px; max-height: 280px; overflow-y: auto;">
                        <table class="table table-bordered table-hover" style="font-size: 12px; margin-bottom: 0;">
                            <thead style="background: #f1f5f9; color: #1e293b;">
                                <tr>
                                    <th style="width: 140px;">Fecha / Hora</th>
                                    <th style="width: 110px;">Acción</th>
                                    <th>Usuario Responsable</th>
                                    <th>Detalle de Modificaciones</th>
                                    <th style="width: 100px;">IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expediente->auditorias as $audit)
                                    <tr>
                                        <td>
                                            <i class="fa fa-calendar-o text-muted"></i> {{ $audit->created_at?->format('d/m/Y H:i') }}
                                        </td>
                                        <td>
                                            @if($audit->accion === 'CREACION')
                                                <span class="badge-modern badge-modern-success" style="font-size: 10px; padding: 2px 6px;">CREACIÓN</span>
                                            @elseif($audit->accion === 'EDICION')
                                                <span class="badge-modern badge-modern-primary" style="font-size: 10px; padding: 2px 6px;">EDICIÓN</span>
                                            @elseif($audit->accion === 'UNIFICACION')
                                                <span class="badge-modern badge-modern-purple" style="font-size: 10px; padding: 2px 6px;">UNIFICACIÓN</span>
                                            @else
                                                <span class="badge-modern badge-modern-muted" style="font-size: 10px; padding: 2px 6px;">{{ $audit->accion }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong style="color: #0f172a;">{{ $audit->usuario_nombre ?: 'SISTEMA' }}</strong>
                                        </td>
                                        <td>
                                            @if(!empty($audit->cambios) && is_array($audit->cambios))
                                                <div style="font-size: 11px; line-height: 1.5;">
                                                    @foreach($audit->cambios as $campo => $detalle)
                                                        @php
                                                            $nomCampo = ucwords(str_replace('_', ' ', $campo));
                                                            $ant = is_array($detalle) && isset($detalle['anterior']) ? (string)$detalle['anterior'] : '';
                                                            $nue = is_array($detalle) && isset($detalle['nuevo']) ? (string)$detalle['nuevo'] : '';
                                                        @endphp
                                                        <div>
                                                            <strong style="color: #475569;">{{ $nomCampo }}:</strong>
                                                            @if($ant !== '')
                                                                <span style="color: #dc2626; text-decoration: line-through;">{{ \Illuminate\Support\Str::limit($ant, 40) }}</span> &rarr;
                                                            @endif
                                                            <span style="color: #16a34a; font-weight: 600;">{{ \Illuminate\Support\Str::limit($nue, 40) }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted" style="font-style: italic;">Sin detalle de campos</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $audit->ip ?: '-' }}</small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div style="padding: 16px; background: #f8fafc; border: 1px dashed var(--exp-border); border-radius: var(--exp-radius-sm); text-align: center; color: #64748b; font-size: 12.5px;">
                        <i class="fa fa-info-circle" style="color: #0284c7; font-size: 16px; margin-right: 4px;"></i>
                        Este expediente fue registrado originalmente por <strong>{{ $expediente->creado_por ?: 'Registro Histórico' }}</strong>
                        @if($expediente->created_at)
                            el {{ $expediente->created_at->format('d/m/Y H:i') }}
                        @endif.
                        Cualquier cambio que guarde ahora quedará registrado con detalle exacto en esta sección.
                    </div>
                @endif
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
        if ($.fn.select2) {
            // 1. Inicialización ultrarrápida de No. de Caja mediante AJAX y paginación (evita congelar el navegador)
            $('#no_caja').select2({
                tags: true,
                width: '100%',
                placeholder: 'Seleccione o escriba No. Caja',
                allowClear: false,
                delay: 200,
                ajax: {
                    url: "{{ route('expediente.ajax.cajas') }}",
                    dataType: 'json',
                    delay: 200,
                    data: function (params) {
                        return {
                            q: params.term || '',
                            page: params.page || 1
                        };
                    },
                    processResults: function (data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.results,
                            pagination: {
                                more: data.pagination.more
                            }
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0,
                language: {
                    noResults: function () {
                        return "No se encontraron cajas. Escriba el número para usarlo como nuevo valor.";
                    },
                    searching: function () {
                        return "Buscando cajas...";
                    }
                }
            });

            // 2. Inicialización ultrarrápida de Delito Principal mediante AJAX y paginación
            $('#delito').select2({
                tags: true,
                width: '100%',
                placeholder: 'Seleccione o escriba Delito',
                allowClear: false,
                delay: 200,
                ajax: {
                    url: "{{ route('expediente.ajax.delitos') }}",
                    dataType: 'json',
                    delay: 200,
                    data: function (params) {
                        return {
                            q: params.term || '',
                            page: params.page || 1
                        };
                    },
                    processResults: function (data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.results,
                            pagination: {
                                more: data.pagination.more
                            }
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0,
                language: {
                    noResults: function () {
                        return "No se encontraron delitos. Escriba el nombre para usarlo como nuevo valor.";
                    },
                    searching: function () {
                        return "Buscando delitos...";
                    }
                }
            });

            // 3. Inicializar selects livianos (sede, empaque, tipo, asunto)
            if (typeof initSelect2Safely === 'function') {
                initSelect2Safely($('.select2-tags'), {
                    tags: true,
                    width: '100%',
                    placeholder: 'Seleccione o escriba una opción'
                });
                initSelect2Safely($('#tipo_expediente'), {
                    width: '100%',
                    placeholder: 'Seleccione Tipo de Proceso'
                });
            }

            // 4. Capturar texto escrito al cerrar o perder foco sin requerir presionar Enter
            $(document).on('select2:close', '.select2-tags, .select2-ajax-caja, .select2-ajax-delito', function() {
                var $select = $(this);
                var select2Data = $select.data('select2');
                if (select2Data && select2Data.dropdown) {
                    var $search = select2Data.dropdown.$search || (select2Data.$dropdown && select2Data.$dropdown.find('.select2-search__field'));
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

        // 5. Antes de enviar el formulario, asegurar que cualquier texto escrito sea seleccionado
        $('form').on('submit', function() {
            $(this).find('.select2-tags, .select2-ajax-caja, .select2-ajax-delito').each(function() {
                var $select = $(this);
                var select2Data = $select.data('select2');
                if (select2Data && select2Data.dropdown) {
                    var $search = select2Data.dropdown.$search || (select2Data.$dropdown && select2Data.$dropdown.find('.select2-search__field'));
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

        // 6. Contador informativo para radicado (sin restricción forzada de 23 dígitos al editar)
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
