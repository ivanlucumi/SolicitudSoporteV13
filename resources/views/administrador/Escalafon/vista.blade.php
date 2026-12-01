@extends('layouts.admin')

@section('title', 'Gestión de Escalafón - SIRIS')
@section('cabecera', 'Módulo de Escalafón y Carrera Judicial')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .stat-card {
        border-radius: 12px;
        padding: 16px 20px;
        color: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        margin-bottom: 18px;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }
    .stat-card.bg-primary-custom { background: #0f2a44; }
    .stat-card.bg-success-custom { background: #15803d; }
    .stat-card.bg-warning-custom { background: #d97706; }
    .stat-card.bg-danger-custom { background: #b91c1c; }
    .stat-number { font-size: 26px; font-weight: 800; line-height: 1.1; margin: 4px 0; }
    .stat-label { font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; }

    .panel-filter {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 22px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    }
    .table-container {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        overflow-x: auto;
    }
    .table-escalafon th {
        background: #0f2a44;
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        vertical-align: middle;
        padding: 12px 10px;
    }
    .table-escalafon td {
        font-size: 13px;
        vertical-align: middle;
        padding: 10px 10px;
        border-bottom: 1px solid #f1f5f9;
    }
    .table-escalafon tr:hover {
        background-color: #f8fafc;
    }
    .badge-propiedad { background-color: #dcfce7; color: #166534; font-weight: 600; padding: 4px 8px; border-radius: 6px; }
    .badge-provisional { background-color: #fef3c7; color: #92400e; font-weight: 600; padding: 4px 8px; border-radius: 6px; }
    .badge-vacante { background-color: #fee2e2; color: #991b1b; font-weight: 600; padding: 4px 8px; border-radius: 6px; }
    .btn-action {
        padding: 4px 8px;
        font-size: 12px;
        border-radius: 6px;
        margin: 1px;
    }
    .modal-detail-title {
        color: #0f2a44;
        font-weight: 700;
        font-size: 18px;
    }
    .detail-label {
        font-size: 11px;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 2px;
    }
    .detail-val {
        font-size: 14px;
        color: #1e293b;
        font-weight: 600;
        margin-bottom: 10px;
    }
</style>

<div class="container-fluid" style="padding: 10px 15px;">

    {{-- ALERTAS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" style="border-radius: 8px;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" style="border-radius: 8px;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif

    {{-- BARRA DE ACCIONES SUPERIOR --}}
    <div class="row" style="margin-bottom: 15px;">
        <div class="col-md-6">
            <h3 style="margin: 0; font-weight: 800; color: #0f2a44;">
                <i class="bi bi-award-fill me-2" style="color: #0f2a44;"></i>
                Gestión Integral de Escalafón
            </h3>
            <p style="color: #64748b; margin-top: 4px; font-size: 13px;">
                Administre la información de carrera judicial, cargos, funcionarios y emisión de certificados.
            </p>
        </div>
        <div class="col-md-6 text-right">
            <div class="btn-group" role="group">
                <a href="{{ route('despachos.create.escalafon') }}" class="btn btn-primary" style="background: #0f2a44; border-color: #0f2a44; font-weight: 600; border-radius: 6px; margin-right: 5px;">
                    <i class="bi bi-plus-circle me-1"></i> Nuevo Registro Manual
                </a>
                <a href="{{ route('despachos.import.view.escalafon') }}" class="btn btn-success" style="background: #16a34a; border-color: #16a34a; font-weight: 600; border-radius: 6px; margin-right: 5px;">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> Cargar Excel (56 Col.)
                </a>
                <a href="{{ route('despachos.escalafon.plantilla') }}" class="btn btn-default" style="border-color: #cbd5e1; font-weight: 600; border-radius: 6px; margin-right: 5px;" title="Descargar plantilla Excel oficial">
                    <i class="bi bi-download me-1"></i> Plantilla
                </a>
                <a href="{{ route('admin.consulta.escalafon.form') }}" class="btn btn-info" style="background: #0284c7; border-color: #0284c7; font-weight: 600; border-radius: 6px; margin-right: 5px;">
                    <i class="bi bi-search me-1"></i> Consulta SIRIS
                </a>
                <form id="formLimpiarEscalafon" action="{{ route('despachos.escalafon.limpiar') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="button" onclick="confirmarLimpiarEscalafon()" class="btn btn-danger" style="background: #dc2626; border-color: #dc2626; font-weight: 600; border-radius: 6px;" title="Genera un backup previo y limpia los registros de escalafón">
                        <i class="bi bi-trash3-fill me-1"></i> Borrar Información
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- TARJETAS DE ESTADÍSTICAS (VERÍDICAS Y VALIDABLES CON UN CLIC) --}}
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('despachos.index.escalafon') }}" style="text-decoration: none; display: block;">
                <div class="stat-card bg-primary-custom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Total Escalafones</div>
                            <div class="stat-number">{{ number_format($totalRegistros, 0, '', '.') }}</div>
                            <small style="opacity: 0.85; font-size: 11px;">Registros según filtro actual</small>
                        </div>
                        <i class="bi bi-journal-text" style="font-size: 32px; opacity: 0.7;"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('despachos.index.escalafon', array_merge(request()->except('page'), ['tipo' => 'propiedad'])) }}" style="text-decoration: none; display: block;">
                <div class="stat-card bg-success-custom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">En Propiedad</div>
                            <div class="stat-number">{{ number_format($totalPropiedad, 0, '', '.') }}</div>
                            <small style="opacity: 0.85; font-size: 11px;">Titular activo en propiedad</small>
                        </div>
                        <i class="bi bi-person-check-fill" style="font-size: 32px; opacity: 0.7;"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('despachos.index.escalafon', array_merge(request()->except('page'), ['tipo' => 'provisionalidad'])) }}" style="text-decoration: none; display: block;">
                <div class="stat-card bg-warning-custom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">En Provisionalidad</div>
                            <div class="stat-number">{{ number_format($totalProvisional, 0, '', '.') }}</div>
                            <small style="opacity: 0.85; font-size: 11px;">Ocupado en provisionalidad</small>
                        </div>
                        <i class="bi bi-person-dash-fill" style="font-size: 32px; opacity: 0.7;"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('despachos.index.escalafon', array_merge(request()->except('page'), ['tipo' => 'vacante'])) }}" style="text-decoration: none; display: block;">
                <div class="stat-card bg-danger-custom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Vacantes</div>
                            <div class="stat-number">{{ number_format($totalVacantes, 0, '', '.') }}</div>
                            <small style="opacity: 0.85; font-size: 11px;">Estado vacante / sin ocupar</small>
                        </div>
                        <i class="bi bi-exclamation-octagon" style="font-size: 32px; opacity: 0.7;"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- FILTROS AVANZADOS POR CIUDAD, ESPECIALIDAD, DESPACHO Y CARGO --}}
    <div class="panel-filter">
        <form method="GET" action="{{ route('despachos.index.escalafon') }}" id="formFiltroEscalafon">
            <div class="row" style="margin-bottom: 12px;">
                {{-- CIUDAD / MUNICIPIO --}}
                <div class="col-md-3">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">
                        <i class="bi bi-geo-alt-fill text-primary"></i> Ciudad / Municipio
                    </label>
                    <select name="ciudad" id="selectCiudad" class="form-control" onchange="filtrarDespachosSelect()">
                        <option value="">-- Todas las Ciudades --</option>
                        @foreach($ciudades as $c)
                            <option value="{{ $c->codigoCiudad }}" {{ $ciudad == $c->codigoCiudad ? 'selected' : '' }}>
                                {{ $c->nombreCiudad }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- ESPECIALIDAD --}}
                <div class="col-md-3">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">
                        <i class="bi bi-briefcase-fill text-info"></i> Especialidad
                    </label>
                    <select name="especialidad" id="selectEspecialidad" class="form-control" onchange="filtrarDespachosSelect()">
                        <option value="">-- Todas las Especialidades --</option>
                        @foreach($especialidades as $esp)
                            <option value="{{ $esp }}" {{ strcasecmp($especialidad, $esp) === 0 ? 'selected' : '' }}>
                                {{ $esp }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- DESPACHO JUDICIAL --}}
                <div class="col-md-4">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">
                        <i class="bi bi-building text-dark"></i> Despacho Judicial
                    </label>
                    <select name="despacho" id="selectDespacho" class="form-control select2">
                        <option value="">-- Todos los Despachos --</option>
                        @foreach($despachos as $d)
                            <option value="{{ $d->codigoDespacho }}" 
                                    data-ciudad="{{ $d->codCiudad }}" 
                                    data-especialidad="{{ $d->especialidad }}"
                                    {{ $despacho == $d->codigoDespacho ? 'selected' : '' }}>
                                {{ $d->codigoDespacho }} - {{ $d->nombreDespacho }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- TIPO DE VINCULACIÓN --}}
                <div class="col-md-2">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Vinculación</label>
                    <select name="tipo" class="form-control">
                        <option value="todos" {{ $tipo == 'todos' ? 'selected' : '' }}>Todos</option>
                        <option value="propiedad" {{ $tipo == 'propiedad' ? 'selected' : '' }}>Propiedad</option>
                        <option value="provisionalidad" {{ $tipo == 'provisionalidad' ? 'selected' : '' }}>Provisional</option>
                        <option value="ambos" {{ $tipo == 'ambos' ? 'selected' : '' }}>Ambos</option>
                        <option value="vacante" {{ $tipo == 'vacante' ? 'selected' : '' }}>Vacante</option>
                    </select>
                </div>
            </div>

            <div class="row">
                {{-- CARGO JUDICIAL --}}
                <div class="col-md-3">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">
                        <i class="bi bi-person-badge"></i> Cargo Judicial
                    </label>
                    <select name="cargo" class="form-control select2">
                        <option value="">-- Todos los Cargos --</option>
                        @foreach($cargos as $crg)
                            <option value="{{ $crg }}" {{ $cargo == $crg ? 'selected' : '' }}>
                                {{ $crg }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- BÚSQUEDA RÁPIDA --}}
                <div class="col-md-5">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Búsqueda Rápida</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cédula, nombre, cargo, código o nombre de despacho..." value="{{ $search }}">
                    </div>
                </div>

                {{-- ESTADO --}}
                <div class="col-md-2">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Estado</label>
                    <select name="estado" class="form-control">
                        <option value="todos" {{ $estado == 'todos' ? 'selected' : '' }}>Todos</option>
                        <option value="ACTIVO" {{ $estado == 'ACTIVO' ? 'selected' : '' }}>Activos</option>
                        <option value="VACANTE" {{ $estado == 'VACANTE' ? 'selected' : '' }}>Vacantes</option>
                    </select>
                </div>

                {{-- BOTONES --}}
                <div class="col-md-2" style="padding-top: 24px; text-align: right;">
                    <button type="submit" class="btn btn-primary" style="background:#0f2a44; border-color:#0f2a44; font-weight:600; border-radius:6px;">
                        <i class="bi bi-funnel-fill me-1"></i> Filtrar
                    </button>
                    <a href="{{ route('despachos.index.escalafon') }}" class="btn btn-default" style="border-radius:6px; font-weight:600;">
                        <i class="bi bi-arrow-clockwise me-1"></i> Limpiar
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- TABLA DE RESULTADOS --}}
    <div class="table-container">
        <table class="table table-escalafon mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th style="width: 130px;">Código</th>
                    <th>Despacho Judicial</th>
                    <th>Cargo</th>
                    <th>Titular / Propietario</th>
                    <th>Provisional</th>
                    <th>Acto Escalafón</th>
                    <th>Posesión</th>
                    <th>Estado</th>
                    <th style="width: 170px; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registros as $r)
                <tr>
                    <td style="font-weight: 700; color: #64748b;">#{{ $r->id }}</td>

                    {{-- CÓDIGO (COLUMNA NUEVA) --}}
                    <td>
                        <span class="badge" style="background: #f1f5f9; color: #0f2a44; border: 1px solid #cbd5e1; font-family: monospace; font-size: 12px; font-weight: 700; padding: 4px 8px; border-radius: 4px; letter-spacing: 0.5px;">
                            {{ optional($r->cargo)->despacho_judicial_id ?? 'N/A' }}
                        </span>
                    </td>

                    {{-- DESPACHO JUDICIAL (MOSTRAR EL NOMBRE DEL DESPACHO) --}}
                    <td>
                        <strong style="color: #0f2a44; font-size: 13px;">
                            {{ optional(optional($r->cargo)->despachoJudicial)->nombreDespacho ?? ('Despacho ' . optional($r->cargo)->despacho_judicial_id) }}
                        </strong>
                        <div style="margin-top: 3px; display: flex; flex-wrap: wrap; gap: 4px;">
                            @php
                                $ciudadNom = optional(optional($r->cargo)->despachoJudicial)->ciudadNombre;
                            @endphp
                            @if($ciudadNom)
                                <span class="badge" style="background:#e0f2fe; color:#0369a1; font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px;">
                                    <i class="bi bi-geo-alt-fill"></i> {{ $ciudadNom }}
                                </span>
                            @endif
                            @if(optional(optional($r->cargo)->despachoJudicial)->especialidad)
                                <span class="badge" style="background:#f1f5f9; color:#334155; font-size: 10px; font-weight: 600; padding: 2px 6px; border-radius: 4px; border: 1px solid #e2e8f0;">
                                    <i class="bi bi-briefcase-fill"></i> {{ $r->cargo->despachoJudicial->especialidad }}
                                </span>
                            @endif
                            @if(optional(optional($r->cargo)->despachoJudicial)->circuito)
                                <span class="badge" style="background:#f8fafc; color:#64748b; font-size: 10px; padding: 2px 6px; border-radius: 4px; border: 1px solid #e2e8f0;">
                                    {{ $r->cargo->despachoJudicial->circuito }}
                                </span>
                            @endif
                        </div>
                    </td>

                    {{-- CARGO --}}
                    <td>
                        <strong>{{ optional($r->cargo)->nombre_cargo ?? 'SIN CARGO' }}</strong>
                        @if(optional($r->cargo)->grado)
                            <br><small class="text-muted">Grado: {{ $r->cargo->grado }}</small>
                        @endif
                    </td>

                    @php
                        $prop = $r->propietario ?? $r->propietarioPorCedula;
                        $prov = $r->provisional ?? $r->provisionalPorCedula;
                    @endphp

                    {{-- PROPIETARIO --}}
                    <td>
                        @if($prop)
                            <span class="badge-propiedad">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                {{ $prop->nameE }} {{ $prop->lastnameE }}
                            </span><br>
                            <small class="text-muted">C.C. {{ number_format($prop->cedulaE, 0, '', '.') }}</small>
                        @else
                            <span style="color: #94a3b8; font-style: italic;">Sin propietario asignado</span>
                        @endif
                    </td>

                    {{-- PROVISIONAL --}}
                    <td>
                        @if($prov)
                            <span class="badge-provisional">
                                <i class="bi bi-clock-history me-1"></i>
                                {{ $prov->nameE }} {{ $prov->lastnameE }}
                            </span><br>
                            <small class="text-muted">C.C. {{ number_format($prov->cedulaE, 0, '', '.') }}</small>
                        @else
                            <span style="color: #cbd5e1;">—</span>
                        @endif
                    </td>

                    {{-- ESCALAFÓN --}}
                    <td>
                        @if($r->escalafon)
                            <span style="font-weight: 600; color: #334155;">{{ $r->escalafon->novedad ?: 'Inscripción' }}</span><br>
                            <small class="text-muted">
                                {{ $r->escalafon->tipo_acto }} {{ $r->escalafon->numero_acto }}
                                @if($r->escalafon->fecha_acto)
                                    ({{ $r->escalafon->fecha_acto->format('d/m/Y') }})
                                @endif
                            </small>
                        @else
                            <span style="color: #cbd5e1;">Sin acto</span>
                        @endif
                    </td>

                    {{-- POSESIÓN --}}
                    <td>
                        @if($r->posesion)
                            <span style="font-size: 12px; font-weight: 600;">{{ $r->posesion->tipo_nombramiento ?: 'Propiedad' }}</span><br>
                            <small class="text-muted">
                                {{ optional($r->posesion->fecha_posesion)->format('d/m/Y') ?? 'S/F' }}
                            </small>
                        @else
                            <span style="color: #cbd5e1;">—</span>
                        @endif
                    </td>

                    {{-- ESTADO --}}
                    <td>
                        @if(stripos($r->estado_actual, 'VACANTE') !== false)
                            <span class="badge-vacante">{{ $r->estado_actual }}</span>
                        @elseif($prop)
                            <span class="badge-propiedad">{{ $r->estado_actual ?: 'PROPIEDAD' }}</span>
                        @elseif($prov)
                            <span class="badge-provisional">{{ $r->estado_actual ?: 'PROVISIONAL' }}</span>
                        @else
                            <span class="badge-vacante">VACANTE</span>
                        @endif
                    </td>

                    {{-- ACCIONES --}}
                    <td style="text-align: center;">
                        {{-- Ver Detalle Modal --}}
                        <button type="button" class="btn btn-default btn-action" title="Ver Detalle Completo"
                                onclick="mostrarDetalle(
                                    {{ json_encode($r) }},
                                    {{ json_encode($r->cargo) }},
                                    {{ json_encode(optional($r->cargo)->despachoJudicial) }},
                                    {{ json_encode(['nombreCiudad' => $ciudadNom]) }},
                                    {{ json_encode($prop) }},
                                    {{ json_encode($prov) }},
                                    {{ json_encode($r->escalafon) }},
                                    {{ json_encode($r->posesion) }},
                                    {{ json_encode($r->licencia) }}
                                )">
                            <i class="bi bi-eye-fill" style="color: #0284c7;"></i>
                        </button>

                        {{-- Descargar Certificado PDF (Únicamente para funcionarios en PROPIEDAD) --}}
                        @if($prop && $prop->cedulaE)
                        <a href="{{ route('despachos.escalafon.descargar.directo', $prop->cedulaE) }}" 
                           class="btn btn-default btn-action" title="Descargar Certificado PDF (Propiedad)" target="_blank">
                            <i class="bi bi-file-earmark-pdf-fill" style="color: #16a34a;"></i>
                        </a>
                        @endif

                        {{-- Editar --}}
                        <a href="{{ route('despachos.show.escalafon.edit', $r->id) }}" 
                           class="btn btn-default btn-action" title="Editar Registro">
                            <i class="bi bi-pencil-square" style="color: #d97706;"></i>
                        </a>

                        {{-- Eliminar --}}
                        <form action="{{ route('despachos.show.escalafon.delete.destroy', $r->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este registro de escalafón?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-default btn-action" title="Eliminar Registro">
                                <i class="bi bi-trash-fill" style="color: #dc2626;"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-5" style="color: #64748b;">
                        <i class="bi bi-inbox" style="font-size: 38px;"></i><br>
                        <strong>No se encontraron registros de escalafón con los filtros seleccionados.</strong>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINACIÓN --}}
    <div class="d-flex justify-content-between align-items-center mt-3" style="padding: 10px 0;">
        <div style="color: #64748b; font-size: 13px;">
            Mostrando registros del {{ $registros->firstItem() ?? 0 }} al {{ $registros->lastItem() ?? 0 }} de un total de {{ number_format($registros->total(), 0, '', '.') }}
        </div>
        <div>
            {{ $registros->links() }}
        </div>
    </div>

</div>

{{-- MODAL DE DETALLES DEL REGISTRO COMPLETO --}}
<div class="modal fade" id="modalDetalleRegistro" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header" style="background: #0f2a44; color: white;">
                <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 0.9;">&times;</button>
                <h4 class="modal-title" id="modalTitulo">
                    <i class="bi bi-info-circle me-1"></i> Detalle de Escalafón #<span id="modalId"></span>
                </h4>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <div class="row">
                    <div class="col-md-6">
                        <h5 style="color:#0f2a44; font-weight:800; border-bottom: 2px solid #e2e8f0; padding-bottom: 6px;">
                            <i class="bi bi-building"></i> Despacho y Cargo
                        </h5>
                        <div class="detail-label">Despacho Judicial:</div>
                        <div class="detail-val" id="mdDespacho"></div>

                        <div class="detail-label">Código Despacho:</div>
                        <div class="detail-val" id="mdCodDespacho"></div>

                        <div class="detail-label">Ciudad / Municipio:</div>
                        <div class="detail-val" id="mdCiudad"></div>

                        <div class="detail-label">Especialidad:</div>
                        <div class="detail-val" id="mdEspecialidad"></div>

                        <div class="detail-label">Cargo Judicial:</div>
                        <div class="detail-val" id="mdCargo"></div>

                        <div class="detail-label">Grado / Códigos:</div>
                        <div class="detail-val" id="mdGrado"></div>
                    </div>

                    <div class="col-md-6">
                        <h5 style="color:#0f2a44; font-weight:800; border-bottom: 2px solid #e2e8f0; padding-bottom: 6px;">
                            <i class="bi bi-people"></i> Personal Asignado
                        </h5>
                        <div class="detail-label">Titular / Propietario:</div>
                        <div class="detail-val" id="mdPropietario"></div>

                        <div class="detail-label">Provisional:</div>
                        <div class="detail-val" id="mdProvisional"></div>

                        <div class="detail-label">Fecha Posesión Provisional:</div>
                        <div class="detail-val" id="mdFechaPosProv"></div>

                        <div class="detail-label">Estado Actual:</div>
                        <div class="detail-val" id="mdEstadoActual"></div>
                    </div>
                </div>

                <hr style="margin: 15px 0;">

                <div class="row">
                    <div class="col-md-6">
                        <h5 style="color:#0f2a44; font-weight:800; border-bottom: 2px solid #e2e8f0; padding-bottom: 6px;">
                            <i class="bi bi-file-text"></i> Acto de Escalafón
                        </h5>
                        <div class="detail-label">Novedad:</div>
                        <div class="detail-val" id="mdNovedad"></div>

                        <div class="detail-label">Acto Administrativo:</div>
                        <div class="detail-val" id="mdActo"></div>

                        <div class="detail-label">Entidad:</div>
                        <div class="detail-val" id="mdEntidad"></div>
                    </div>

                    <div class="col-md-6">
                        <h5 style="color:#0f2a44; font-weight:800; border-bottom: 2px solid #e2e8f0; padding-bottom: 6px;">
                            <i class="bi bi-check-circle"></i> Posesión y Licencia
                        </h5>
                        <div class="detail-label">Nombramiento / Posesión:</div>
                        <div class="detail-val" id="mdPosesion"></div>

                        <div class="detail-label">Licencia / Novedad:</div>
                        <div class="detail-val" id="mdLicencia"></div>

                        <div class="detail-label">Reporte Lista:</div>
                        <div class="detail-val" id="mdReporteLista"></div>
                    </div>
                </div>

                <div class="row" style="margin-top: 10px;">
                    <div class="col-md-12">
                        <div class="detail-label">Observaciones / Comentarios:</div>
                        <div class="detail-val" id="mdObservaciones" style="background:#f8fafc; padding: 10px; border-radius: 6px; border: 1px solid #e2e8f0;"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="background: #f8fafc;">
                <span id="mdBtnCertificado"></span>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarLimpiarEscalafon() {
    if (confirm('¿Está seguro de borrar toda la información de escalafón? Antes de eliminar los datos se generará automáticamente un backup completo en la carpeta backups/escalafon.')) {
        document.getElementById('formLimpiarEscalafon').submit();
    }
}

function mostrarDetalle(reg, cargo, desp, ciudad, prop, prov, esc, pos, lic) {
    document.getElementById('modalId').innerText = reg.id;
    
    // Despacho
    let nombreDesp = desp ? desp.nombreDespacho : (cargo ? ('Despacho ' + cargo.despacho_judicial_id) : 'No especificado');
    document.getElementById('mdDespacho').innerText = nombreDesp;
    document.getElementById('mdCodDespacho').innerText = (desp ? desp.codigoDespacho : (cargo ? cargo.despacho_judicial_id : 'N/A'));
    document.getElementById('mdCiudad').innerText = ciudad ? ciudad.nombreCiudad : (desp && desp.codCiudad ? ('Cód. ' + desp.codCiudad) : 'N/A');
    document.getElementById('mdEspecialidad').innerText = (desp && desp.especialidad ? desp.especialidad : 'N/A') + (desp && desp.circuito ? ' • Circuito: ' + desp.circuito : '');
    
    // Cargo
    document.getElementById('mdCargo').innerText = cargo ? cargo.nombre_cargo : 'Sin cargo';
    document.getElementById('mdGrado').innerText = 'Grado: ' + (cargo && cargo.grado ? cargo.grado : 'N/A') + ' | Cod. Cargo: ' + (cargo && cargo.codigo_cargo ? cargo.codigo_cargo : 'N/A') + ' | Cod. Nómina: ' + (cargo && cargo.codigo_cargo_nomina ? cargo.codigo_cargo_nomina : 'N/A');

    // Personal
    document.getElementById('mdPropietario').innerHTML = prop ? ('<strong>' + prop.nameE + ' ' + prop.lastnameE + '</strong><br><small>C.C. ' + prop.cedulaE + '</small>') : '<span class="text-muted">Ninguno</span>';
    document.getElementById('mdProvisional').innerHTML = prov ? ('<strong>' + prov.nameE + ' ' + prov.lastnameE + '</strong><br><small>C.C. ' + prov.cedulaE + '</small>') : '<span class="text-muted">Ninguno</span>';
    document.getElementById('mdFechaPosProv').innerText = reg.fecha_posesion_provisional ? reg.fecha_posesion_provisional.substring(0, 10) : 'N/A';
    document.getElementById('mdEstadoActual').innerText = reg.estado_actual || 'ACTIVO';

    // Escalafón
    document.getElementById('mdNovedad').innerText = esc ? (esc.novedad || 'Inscripción') : 'N/A';
    document.getElementById('mdActo').innerText = esc ? ((esc.tipo_acto || 'Acto') + ' No. ' + (esc.numero_acto || 'S/N') + (esc.fecha_acto ? ' del ' + esc.fecha_acto.substring(0, 10) : '')) : 'N/A';
    document.getElementById('mdEntidad').innerText = esc ? (esc.entidad || 'Consejo Seccional de la Judicatura') : 'N/A';

    // Posesión & Licencia
    document.getElementById('mdPosesion').innerText = pos ? ((pos.tipo_nombramiento || 'Nombramiento') + ' | Posesión: ' + (pos.fecha_posesion ? pos.fecha_posesion.substring(0, 10) : 'S/F')) : 'N/A';
    document.getElementById('mdLicencia').innerText = lic ? ('Resolución No. ' + (lic.no_resolucion || 'S/N') + ' | Tiempo: ' + (lic.tiempo || 'N/A')) : 'Ninguna';
    document.getElementById('mdReporteLista').innerText = reg.reporte_lista || 'Ninguno';

    // Observaciones
    let obs = reg.observaciones || '';
    if (reg.comentarios) {
        obs += (obs ? ' | ' : '') + reg.comentarios;
    }
    document.getElementById('mdObservaciones').innerText = obs || 'Sin observaciones registradas.';

    // Botón descargar certificado
    // Botón descargar certificado (solo si es funcionario en propiedad)
    if (prop && prop.cedulaE) {
        document.getElementById('mdBtnCertificado').innerHTML = '<a href="{{ url("/despachos/escalafon/descargar-directo") }}/' + prop.cedulaE + '" class="btn btn-success" target="_blank"><i class="bi bi-file-earmark-pdf-fill me-1"></i> Descargar Certificado (PDF)</a>';
    } else if (prov && prov.cedulaE) {
        document.getElementById('mdBtnCertificado').innerHTML = '<span class="text-muted" style="font-size:12px; font-weight:600;"><i class="bi bi-info-circle me-1 text-warning"></i> La certificación de escalafón no aplica para cargos en provisionalidad</span>';
    } else {
        document.getElementById('mdBtnCertificado').innerHTML = '';
    }

    $('#modalDetalleRegistro').modal('show');
}

/**
 * Filtrado dinámico del selector de Despachos según Ciudad y Especialidad seleccionadas
 */
function filtrarDespachosSelect() {
    var ciudadSel = $('#selectCiudad').val();
    var espSel = $('#selectEspecialidad').val();
    var currentDespacho = $('#selectDespacho').val();

    $('#selectDespacho option').each(function() {
        var opt = $(this);
        if (opt.val() === '') {
            opt.show();
            return;
        }
        var optCiudad = (opt.attr('data-ciudad') || '').trim();
        var optEsp = (opt.attr('data-especialidad') || '').trim();

        var matchCiudad = !ciudadSel || optCiudad === ciudadSel;
        var matchEsp = !espSel || optEsp.toLowerCase() === espSel.toLowerCase();

        if (matchCiudad && matchEsp) {
            opt.show();
            opt.removeAttr('disabled');
        } else {
            opt.hide();
            opt.attr('disabled', 'disabled');
        }
    });

    if (currentDespacho && $('#selectDespacho option[value="' + currentDespacho + '"]:disabled').length > 0) {
        $('#selectDespacho').val('');
    }
}

$(document).ready(function() {
    filtrarDespachosSelect();
});
</script>
@endsection
