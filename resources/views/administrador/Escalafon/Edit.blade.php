@extends('layouts.admin')

@section('title', 'Editar Registro de Escalafón - SIRIS')
@section('cabecera', 'Editar Registro de Escalafón')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .form-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        padding: 24px;
        margin-bottom: 25px;
    }
    .section-header {
        border-bottom: 2px solid #0f2a44;
        padding-bottom: 8px;
        margin-bottom: 18px;
        color: #0f2a44;
        font-weight: 800;
        font-size: 16px;
    }
    .form-label-custom {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 4px;
    }
    .required {
        color: #dc2626;
    }
</style>

<div class="container-fluid" style="padding: 10px 15px;">

    {{-- ALERTAS DE ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger" style="border-radius: 8px;">
            <strong>Por favor corrija los siguientes errores:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success" style="border-radius: 8px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 style="margin: 0; font-weight: 800; color: #0f2a44;">
                <i class="bi bi-pencil-square me-2"></i> Editar Registro de Escalafón #{{ $registro->id }}
            </h3>
            <p style="color: #64748b; font-size: 13px; margin-top: 4px;">
                Modifique los datos del despacho, cargo, funcionario titular, provisional o actos administrativos asociados.
            </p>
        </div>
        <div>
            @php
                $cedulaDescarga = optional($registro->propietario)->cedulaE ?: optional($registro->provisional)->cedulaE;
            @endphp
            @if($cedulaDescarga)
            <a href="{{ route('despachos.escalafon.descargar.directo', $cedulaDescarga) }}" class="btn btn-success" style="font-weight: 600; border-radius: 6px; margin-right: 5px;" target="_blank">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Certificado PDF
            </a>
            @endif
            <a href="{{ route('despachos.index.escalafon') }}" class="btn btn-default" style="font-weight: 600; border-radius: 6px;">
                <i class="bi bi-arrow-left me-1"></i> Volver al Listado
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('despachos.show.escalafon.update', $registro->id) }}" autocomplete="off">
        @csrf

        {{-- SECCIÓN 1: DESPACHO Y CARGO --}}
        <div class="form-card">
            <div class="section-header">
                <i class="bi bi-building me-1"></i> 1. Despacho Judicial y Cargo
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Despacho Judicial <span class="required">*</span></label>
                    <select name="codigo_despacho" class="form-control select2" required>
                        @foreach($despachos as $d)
                            <option value="{{ $d->codigoDespacho }}" 
                                {{ old('codigo_despacho', optional($registro->cargo)->despacho_judicial_id) == $d->codigoDespacho ? 'selected' : '' }}>
                                {{ $d->codigoDespacho }} - {{ $d->nombreDespacho }}
                                @if(optional($d->ciudad)->nombreCiudad || $d->especialidad)
                                    ({{ optional($d->ciudad)->nombreCiudad ?? '' }}{{ optional($d->ciudad)->nombreCiudad && $d->especialidad ? ' • ' : '' }}{{ $d->especialidad ?? '' }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Nombre del Cargo <span class="required">*</span></label>
                    <input type="text" name="nombre_cargo" class="form-control" 
                           value="{{ old('nombre_cargo', optional($registro->cargo)->nombre_cargo) }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Grado del Cargo</label>
                    <input type="text" name="grado_cargo" class="form-control" 
                           value="{{ old('grado_cargo', optional($registro->cargo)->grado) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Código Cargo</label>
                    <input type="text" name="codigo_cargo" class="form-control" 
                           value="{{ old('codigo_cargo', optional($registro->cargo)->codigo_cargo) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Código Cargo Nómina</label>
                    <input type="text" name="codigo_cargo_nomina" class="form-control" 
                           value="{{ old('codigo_cargo_nomina', optional($registro->cargo)->codigo_cargo_nomina) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Estado Actual</label>
                    <input type="text" name="estado_actual" class="form-control" 
                           value="{{ old('estado_actual', $registro->estado_actual) }}">
                </div>
            </div>
        </div>

        {{-- SECCIÓN 2: FUNCIONARIOS ASIGNADOS --}}
        <div class="form-card">
            <div class="section-header">
                <i class="bi bi-people-fill me-1"></i> 2. Funcionarios Asignados (Titular y Provisional)
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Funcionario Titular / En Propiedad</label>
                    <select name="propietario_id" class="form-control select2">
                        <option value="">-- Sin Funcionario Titular (Vacante) --</option>
                        @foreach($empleados as $emp)
                            <option value="{{ $emp->id }}" 
                                {{ old('propietario_id', $registro->persona_propietario_id) == $emp->id ? 'selected' : '' }}>
                                {{ $emp->lastnameE }} {{ $emp->nameE }} (C.C. {{ $emp->cedulaE }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Funcionario en Provisionalidad</label>
                    <select name="provisional_id" class="form-control select2">
                        <option value="">-- Sin Funcionario Provisional --</option>
                        @foreach($empleados as $emp)
                            <option value="{{ $emp->id }}" 
                                {{ old('provisional_id', $registro->persona_provisional_id) == $emp->id ? 'selected' : '' }}>
                                {{ $emp->lastnameE }} {{ $emp->nameE }} (C.C. {{ $emp->cedulaE }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Fecha Posesión Provisional</label>
                    <input type="date" name="fecha_posesion_prov" class="form-control" 
                           value="{{ old('fecha_posesion_prov', optional($registro->fecha_posesion_provisional)->format('Y-m-d')) }}">
                </div>
            </div>
        </div>

        {{-- SECCIÓN 3: ACTO DE ESCALAFÓN --}}
        <div class="form-card">
            <div class="section-header">
                <i class="bi bi-file-earmark-check me-1"></i> 3. Acto Administrativo de Escalafón
            </div>
            <div class="row">
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Novedad del Escalafón</label>
                    <input type="text" name="novedad_esc" class="form-control" 
                           value="{{ old('novedad_esc', optional($registro->escalafon)->novedad) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Tipo de Acto</label>
                    <input type="text" name="tipo_acto_esc" class="form-control" 
                           value="{{ old('tipo_acto_esc', optional($registro->escalafon)->tipo_acto) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Número del Acto</label>
                    <input type="text" name="no_esc" class="form-control" 
                           value="{{ old('no_esc', optional($registro->escalafon)->numero_acto) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Fecha del Acto</label>
                    <input type="date" name="fecha_esc" class="form-control" 
                           value="{{ old('fecha_esc', optional(optional($registro->escalafon)->fecha_acto)->format('Y-m-d')) }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Entidad Expedidora</label>
                    <input type="text" name="entidad_esc" class="form-control" 
                           value="{{ old('entidad_esc', optional($registro->escalafon)->entidad) }}">
                </div>
            </div>
        </div>

        {{-- SECCIÓN 4: POSESIÓN --}}
        <div class="form-card">
            <div class="section-header">
                <i class="bi bi-award me-1"></i> 4. Posesión y Nombramiento
            </div>
            <div class="row">
                <div class="col-md-4 form-group">
                    <label class="form-label-custom">Tipo de Nombramiento</label>
                    <input type="text" name="tipo_nombramiento" class="form-control" 
                           value="{{ old('tipo_nombramiento', optional($registro->posesion)->tipo_nombramiento) }}">
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label-custom">No. Acto Administrativo</label>
                    <input type="text" name="no_acto_posesion" class="form-control" 
                           value="{{ old('no_acto_posesion', optional($registro->posesion)->no_acto_adtivo) }}">
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label-custom">Fecha de Posesión</label>
                    <input type="date" name="fecha_posesion" class="form-control" 
                           value="{{ old('fecha_posesion', optional(optional($registro->posesion)->fecha_posesion)->format('Y-m-d')) }}">
                </div>
            </div>
        </div>

        {{-- SECCIÓN 5: OBSERVACIONES --}}
        <div class="form-card">
            <div class="section-header">
                <i class="bi bi-chat-left-text me-1"></i> 5. Observaciones y Circulares
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">ACT / Circular CSJVAC</label>
                    <input type="text" name="act_csjvac" class="form-control" 
                           value="{{ old('act_csjvac', $registro->act_csjvac) }}">
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Reporte Lista</label>
                    <input type="text" name="reporte_lista" class="form-control" 
                           value="{{ old('reporte_lista', $registro->reporte_lista) }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="3">{{ old('observaciones', $registro->observaciones) }}</textarea>
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Comentarios</label>
                    <textarea name="comentarios" class="form-control" rows="3">{{ old('comentarios', $registro->comentarios) }}</textarea>
                </div>
            </div>
        </div>

        {{-- BOTONES --}}
        <div class="d-flex justify-content-end gap-3 mb-5" style="padding-bottom: 30px;">
            <a href="{{ route('despachos.index.escalafon') }}" class="btn btn-default" style="font-weight: 600; padding: 10px 24px; border-radius: 6px; margin-right: 10px;">
                Cancelar
            </a>
            <button type="submit" class="btn btn-primary" style="background: #0f2a44; border-color: #0f2a44; font-weight: 700; padding: 10px 32px; border-radius: 6px;">
                <i class="bi bi-check-circle-fill me-1"></i> Actualizar Registro de Escalafón
            </button>
        </div>

    </form>
</div>
@endsection
