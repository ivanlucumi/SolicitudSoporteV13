@extends('layouts.admin')

@section('title', 'Nuevo Registro de Escalafón - SIRIS')
@section('cabecera', 'Crear Registro de Escalafón y Funcionario')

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

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 style="margin: 0; font-weight: 800; color: #0f2a44;">
                <i class="bi bi-file-earmark-plus-fill me-2"></i> Nuevo Registro de Escalafón
            </h3>
            <p style="color: #64748b; font-size: 13px; margin-top: 4px;">
                Permite asociar o crear funcionarios en un cargo, despacho judicial y registrar sus actos administrativos.
            </p>
        </div>
        <div>
            <a href="{{ route('despachos.index.escalafon') }}" class="btn btn-default" style="font-weight: 600; border-radius: 6px;">
                <i class="bi bi-arrow-left me-1"></i> Volver al Listado
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('despachos.store.escalafon') }}" autocomplete="off">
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
                        <option value="">-- Seleccione un Juzgado / Despacho --</option>
                        @foreach($despachos as $d)
                            <option value="{{ $d->codigoDespacho }}" {{ old('codigo_despacho') == $d->codigoDespacho ? 'selected' : '' }}>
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
                    <input type="text" name="nombre_cargo" class="form-control" list="listaCargos" 
                           placeholder="Ej. JUEZ DE CIRCUITO, OFICIAL MAYOR..." value="{{ old('nombre_cargo') }}" required>
                    <datalist id="listaCargos">
                        @foreach($cargosExistentes as $c)
                            <option value="{{ $c }}">
                        @endforeach
                    </datalist>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Grado del Cargo</label>
                    <input type="text" name="grado_cargo" class="form-control" placeholder="Ej. 0, NOM, 11..." value="{{ old('grado_cargo') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Código de Cargo</label>
                    <input type="text" name="codigo_cargo" class="form-control" placeholder="Código de cargo" value="{{ old('codigo_cargo') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Código Nómina</label>
                    <input type="text" name="codigo_cargo_nomina" class="form-control" placeholder="Código nómina" value="{{ old('codigo_cargo_nomina') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Estado Actual del Cargo</label>
                    <select name="estado_actual" class="form-control">
                        <option value="PROPIEDAD" {{ old('estado_actual') == 'PROPIEDAD' ? 'selected' : '' }}>PROPIEDAD</option>
                        <option value="PROVISIONAL" {{ old('estado_actual') == 'PROVISIONAL' ? 'selected' : '' }}>PROVISIONAL</option>
                        <option value="VACANTE" {{ old('estado_actual') == 'VACANTE' ? 'selected' : '' }}>VACANTE</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- SECCIÓN 2: PROPIETARIO / TITULAR --}}
        <div class="form-card">
            <div class="section-header">
                <i class="bi bi-person-badge-fill me-1"></i> 2. Funcionario Titular / En Propiedad
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label-custom">Modalidad:</label><br>
                    <label class="radio-inline">
                        <input type="radio" name="tipo_registro_prop" value="existente" id="optPropExistente" checked onchange="togglePropMode()">
                        Seleccionar Funcionario Existente
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="tipo_registro_prop" value="nuevo" id="optPropNuevo" onchange="togglePropMode()">
                        Registrar Nuevo Funcionario
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="tipo_registro_prop" value="ninguno" id="optPropNinguno" onchange="togglePropMode()">
                        Sin Propietario (Cargo Vacante)
                    </label>
                </div>
            </div>

            {{-- Bloque Existente --}}
            <div id="bloquePropExistente" class="row">
                <div class="col-md-12 form-group">
                    <label class="form-label-custom">Buscar Funcionario Existente</label>
                    <select name="propietario_id" class="form-control select2" style="width:100%;">
                        <option value="">-- Seleccionar Funcionario --</option>
                        @foreach($empleados as $emp)
                            <option value="{{ $emp->id }}" {{ old('propietario_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->lastnameE }} {{ $emp->nameE }} — C.C. {{ $emp->cedulaE }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Bloque Nuevo --}}
            <div id="bloquePropNuevo" class="row" style="display: none;">
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Cédula Titular <span class="required">*</span></label>
                    <input type="number" name="cedula_prop" class="form-control" placeholder="Número de cédula" value="{{ old('cedula_prop') }}">
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label-custom">Nombres Titular <span class="required">*</span></label>
                    <input type="text" name="nombres_prop" class="form-control" placeholder="Nombres completos" value="{{ old('nombres_prop') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Apellidos Titular <span class="required">*</span></label>
                    <input type="text" name="apellidos_prop" class="form-control" placeholder="Apellidos completos" value="{{ old('apellidos_prop') }}">
                </div>
                <div class="col-md-2 form-group">
                    <label class="form-label-custom">Género</label>
                    <select name="genero_prop" class="form-control">
                        <option value="HOMBRE">HOMBRE</option>
                        <option value="MUJER">MUJER</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- SECCIÓN 3: PROVISIONAL --}}
        <div class="form-card">
            <div class="section-header">
                <i class="bi bi-clock-history me-1"></i> 3. Funcionario en Provisionalidad (Opcional)
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label-custom">Modalidad:</label><br>
                    <label class="radio-inline">
                        <input type="radio" name="tipo_registro_prov" value="ninguno" id="optProvNinguno" checked onchange="toggleProvMode()">
                        Sin Funcionario Provisional
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="tipo_registro_prov" value="existente" id="optProvExistente" onchange="toggleProvMode()">
                        Seleccionar Funcionario Existente
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="tipo_registro_prov" value="nuevo" id="optProvNuevo" onchange="toggleProvMode()">
                        Registrar Nuevo Funcionario
                    </label>
                </div>
            </div>

            {{-- Bloque Existente --}}
            <div id="bloqueProvExistente" class="row" style="display: none;">
                <div class="col-md-8 form-group">
                    <label class="form-label-custom">Buscar Funcionario Provisional</label>
                    <select name="provisional_id" class="form-control select2" style="width:100%;">
                        <option value="">-- Seleccionar Funcionario --</option>
                        @foreach($empleados as $emp)
                            <option value="{{ $emp->id }}" {{ old('provisional_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->lastnameE }} {{ $emp->nameE }} — C.C. {{ $emp->cedulaE }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label-custom">Fecha Posesión Provisional</label>
                    <input type="date" name="fecha_posesion_prov" class="form-control" value="{{ old('fecha_posesion_prov') }}">
                </div>
            </div>

            {{-- Bloque Nuevo --}}
            <div id="bloqueProvNuevo" class="row" style="display: none;">
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Cédula Provisional <span class="required">*</span></label>
                    <input type="number" name="cedula_prov" class="form-control" placeholder="Número de cédula" value="{{ old('cedula_prov') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Nombres <span class="required">*</span></label>
                    <input type="text" name="nombres_prov" class="form-control" placeholder="Nombres" value="{{ old('nombres_prov') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Apellidos <span class="required">*</span></label>
                    <input type="text" name="apellidos_prov" class="form-control" placeholder="Apellidos" value="{{ old('apellidos_prov') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Fecha Posesión Provisional</label>
                    <input type="date" name="fecha_posesion_prov" class="form-control" value="{{ old('fecha_posesion_prov') }}">
                </div>
            </div>
        </div>

        {{-- SECCIÓN 4: ACTO ADMINISTRATIVO DE ESCALAFÓN --}}
        <div class="form-card">
            <div class="section-header">
                <i class="bi bi-file-earmark-check me-1"></i> 4. Acto Administrativo de Escalafón
            </div>
            <div class="row">
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Novedad del Escalafón</label>
                    <input type="text" name="novedad_esc" class="form-control" placeholder="INSCRIPCIÓN, ASCENSO..." value="{{ old('novedad_esc', 'INSCRIPCIÓN') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Tipo de Acto</label>
                    <input type="text" name="tipo_acto_esc" class="form-control" placeholder="RESOLUCIÓN, ACUERDO..." value="{{ old('tipo_acto_esc', 'RESOLUCIÓN') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">No. de Acto</label>
                    <input type="text" name="no_esc" class="form-control" placeholder="Ej. CSJVAR23-123" value="{{ old('no_esc') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Fecha del Acto</label>
                    <input type="date" name="fecha_esc" class="form-control" value="{{ old('fecha_esc') }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Entidad Expedidora</label>
                    <input type="text" name="entidad_esc" class="form-control" placeholder="CONSEJO SECCIONAL DE LA JUDICATURA" value="{{ old('entidad_esc', 'CONSEJO SECCIONAL DE LA JUDICATURA') }}">
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Convocatoria / Concurso</label>
                    <input type="text" name="convocatoria_esc" class="form-control" placeholder="No. de Convocatoria si aplica" value="{{ old('convocatoria_esc') }}">
                </div>
            </div>
        </div>

        {{-- SECCIÓN 5: POSESIÓN Y LICENCIA --}}
        <div class="form-card">
            <div class="section-header">
                <i class="bi bi-award me-1"></i> 5. Posesión y Licencias
            </div>
            <div class="row">
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Tipo Nombramiento</label>
                    <select name="tipo_nombramiento" class="form-control">
                        <option value="PROPIEDAD">PROPIEDAD</option>
                        <option value="PROVISIONALIDAD">PROVISIONALIDAD</option>
                    </select>
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Acto Nombramiento</label>
                    <input type="text" name="no_acto_posesion" class="form-control" placeholder="No. Acto Nombramiento" value="{{ old('no_acto_posesion') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Fecha Acto Nombramiento</label>
                    <input type="date" name="fecha_acto_posesion" class="form-control" value="{{ old('fecha_acto_posesion') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label class="form-label-custom">Fecha de Posesión</label>
                    <input type="date" name="fecha_posesion" class="form-control" value="{{ old('fecha_posesion') }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 form-group">
                    <label class="form-label-custom">No. Resolución Licencia</label>
                    <input type="text" name="no_resolucion_lic" class="form-control" placeholder="Si tiene licencia activa" value="{{ old('no_resolucion_lic') }}">
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label-custom">Fecha Licencia</label>
                    <input type="date" name="fecha_lic" class="form-control" value="{{ old('fecha_lic') }}">
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label-custom">Tiempo Licencia</label>
                    <input type="text" name="tiempo_lic" class="form-control" placeholder="Ej. 6 MESES" value="{{ old('tiempo_lic') }}">
                </div>
            </div>
        </div>

        {{-- SECCIÓN 6: OBSERVACIONES --}}
        <div class="form-card">
            <div class="section-header">
                <i class="bi bi-chat-left-text me-1"></i> 6. Observaciones y Circulares
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">ACT / Circular CSJVAC</label>
                    <input type="text" name="act_csjvac" class="form-control" placeholder="Referencia circular o acuerdo" value="{{ old('act_csjvac') }}">
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Reporte Lista</label>
                    <input type="text" name="reporte_lista" class="form-control" placeholder="Información de lista de elegibles" value="{{ old('reporte_lista') }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="3" placeholder="Observaciones institucionales...">{{ old('observaciones') }}</textarea>
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label-custom">Comentarios Adicionales</label>
                    <textarea name="comentarios" class="form-control" rows="3" placeholder="Comentarios complementarios...">{{ old('comentarios') }}</textarea>
                </div>
            </div>
        </div>

        {{-- BOTONES DE ENVÍO --}}
        <div class="d-flex justify-content-end gap-3 mb-5" style="padding-bottom: 30px;">
            <a href="{{ route('despachos.index.escalafon') }}" class="btn btn-default" style="font-weight: 600; padding: 10px 24px; border-radius: 6px; margin-right: 10px;">
                Cancelar
            </a>
            <button type="submit" class="btn btn-primary" style="background: #0f2a44; border-color: #0f2a44; font-weight: 700; padding: 10px 32px; border-radius: 6px;">
                <i class="bi bi-check-circle-fill me-1"></i> Guardar Registro de Escalafón
            </button>
        </div>
    </form>

</div>

<script>
function togglePropMode() {
    let exist = document.getElementById('optPropExistente').checked;
    let nuevo = document.getElementById('optPropNuevo').checked;
    
    document.getElementById('bloquePropExistente').style.display = exist ? 'block' : 'none';
    document.getElementById('bloquePropNuevo').style.display = nuevo ? 'block' : 'none';
}

function toggleProvMode() {
    let exist = document.getElementById('optProvExistente').checked;
    let nuevo = document.getElementById('optProvNuevo').checked;

    document.getElementById('bloqueProvExistente').style.display = exist ? 'block' : 'none';
    document.getElementById('bloqueProvNuevo').style.display = nuevo ? 'block' : 'none';
}
</script>
@endsection

