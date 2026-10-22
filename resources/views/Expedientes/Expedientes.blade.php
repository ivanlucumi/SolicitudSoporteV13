@extends('layouts.expedientes')
<!--ponerle titulo a la paginga-->
@section('title', 'Reportes de Expedientes')
@section('cabecera', 'Expedientes')



@section('content')

@if(session()->has('import_errors'))
    <div class="alert alert-danger alert-dismissible" style="margin-top:10px; margin-bottom: 20px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <strong><i class="fa fa-warning"></i> Reporte de Fallos en Importación:</strong>
        <ul style="margin-top: 10px;">
            @foreach(session('import_errors') as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- HERO HEADER CON KPIs -->
<div class="exp-hero-header">
    <div class="exp-hero-title">
        <h2><i class="fa fa-archive"></i> Gestión y Control de Expedientes</h2>
        <p>Administración documental, unificación, asignación de empaques y seguimiento de préstamos</p>
    </div>
    <div class="exp-kpi-grid">
        <div class="exp-kpi-card">
            <div class="exp-kpi-icon total"><i class="fa fa-folder-open"></i></div>
            <div class="exp-kpi-info">
                <span class="exp-kpi-num">{{ number_format($nume_expe) }}</span>
                <span class="exp-kpi-label">Total Expedientes</span>
            </div>
        </div>
        <a href="{{ route('expediente.pestamo') }}" class="exp-kpi-card" style="text-decoration:none;" title="Ver módulo de préstamos">
            <div class="exp-kpi-icon prestamo"><i class="fa fa-exchange"></i></div>
            <div class="exp-kpi-info">
                <span class="exp-kpi-num"><i class="fa fa-arrow-circle-right" style="font-size:16px;"></i></span>
                <span class="exp-kpi-label">Ir a Préstamos</span>
            </div>
        </a>
    </div>
</div>

<!-- BARRA DE ACCIONES MODERNAS -->
<div class="exp-actions-card">
    <div class="exp-btn-group">
        <button type="button" class="btn-modern btn-modern-success" data-toggle="modal" data-target="#ModalExpediente">
            <i class="fa fa-plus-circle"></i> Nuevo Expediente
        </button>
        <button type="button" class="btn-modern btn-modern-primary" data-toggle="modal" data-target="#ModalImportarExcel">
            <i class="fa fa-file-excel-o"></i> Importar Excel
        </button>
        <a href="{{ route('expediente.descargar.plantilla') }}" class="btn-modern btn-modern-info" title="Descargar Plantilla CSV">
            <i class="fa fa-download"></i> Plantilla CSV
        </a>
        <button type="button" id="btnAbrirUnificar" class="btn-modern btn-modern-purple" disabled title="Seleccione al menos 2 expedientes para unificar">
            <i class="fa fa-object-group"></i> Unificar (<span id="countSeleccionados">0</span>)
        </button>
    </div>
    <div>
        <a href="{!! route('expediente.registrar.expediente')!!}" class="btn-modern btn-modern-outline" title="Restablecer filtros y ver todos">
            <i class="fa fa-refresh"></i> Ver Todo
        </a>
    </div>
</div>

<!-- BUSCADOR MODERNO Y RESPONSIVO -->
<div class="exp-search-box">
    <div class="exp-search-header">
        <h4><i class="fa fa-search"></i> Filtros de Búsqueda Rápida</h4>
        <small class="text-muted">Ingrese uno o varios criterios de consulta</small>
    </div>
    <div class="exp-search-body">
        <form action="{{ route('expediente.registrar.expediente') }}" method="GET">
            <div class="exp-search-grid">
                <div class="exp-search-field">
                    <label for="radicado"><i class="fa fa-barcode"></i> Radicado</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-hashtag"></i></span>
                        <input class="form-control @error('radicado') is-invalid @enderror" placeholder="Buscar radicación" autocomplete="off" type="text" name="radicado" id="radicado" value="{{ old('radicado', request('radicado')) }}">
                    </div>
                </div>
                <div class="exp-search-field">
                    <label for="ni"><i class="fa fa-tag"></i> NI</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-id-card-o"></i></span>
                        <input class="form-control @error('ni') is-invalid @enderror" placeholder="Buscar NI" autocomplete="off" type="text" name="ni" id="ni" value="{{ old('ni', request('ni')) }}">
                    </div>
                </div>
                <div class="exp-search-field">
                    <label for="nombre_procesado"><i class="fa fa-user"></i> Nombre Procesado</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user-o"></i></span>
                        <input class="form-control @error('nombre_procesado') is-invalid @enderror" placeholder="Nombre procesado" autocomplete="off" type="text" name="nombre_procesado" id="nombre_procesado" value="{{ old('nombre_procesado', request('nombre_procesado')) }}">
                    </div>
                </div>
                <div class="exp-search-field">
                    <label for="cedula_procesado"><i class="fa fa-vcard"></i> Cédula</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-id-badge"></i></span>
                        <input class="form-control @error('cedula_procesado') is-invalid @enderror" placeholder="No. identificación" autocomplete="off" type="text" name="cedula_procesado" id="cedula_procesado" value="{{ old('cedula_procesado', request('cedula_procesado')) }}">
                    </div>
                </div>
                <div class="exp-search-field">
                    <label for="filtro_sede"><i class="fa fa-building-o"></i> Sede</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-map-marker"></i></span>
                        <select class="form-control" name="sede" id="filtro_sede" style="height:38px;">
                            <option value="">Todas las Sedes</option>
                            @if(isset($sedes))
                                @foreach($sedes as $k => $v)
                                    <option value="{{ $k }}" {{ ((string)request('sede') === (string)$k || (string)old('sede') === (string)$k) ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            @endif
                            @if(request('sede') && (!isset($sedes) || !isset($sedes[request('sede')])))
                                <option value="{{ request('sede') }}" selected>{{ request('sede') }}</option>
                            @endif
                        </select>
                    </div>
                </div>
                <div class="exp-search-field">
                    <label for="no_caja"><i class="fa fa-archive"></i> No. Caja</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-inbox"></i></span>
                        <input class="form-control @error('no_caja') is-invalid @enderror" placeholder="Buscar No. Caja" autocomplete="off" type="text" name="no_caja" id="no_caja" value="{{ old('no_caja', request('no_caja')) }}">
                    </div>
                </div>
                <div class="exp-search-actions">
                    <button class="btn-modern btn-modern-primary" style="height:38px;" type="submit">
                        <i class="fa fa-search"></i> Buscar
                    </button>
                    @if(request()->anyFilled(['radicado', 'ni', 'nombre_procesado', 'cedula_procesado', 'no_caja', 'sede']))
                        <a href="{{ route('expediente.registrar.expediente') }}" class="btn-modern btn-modern-outline" style="height:38px;" title="Limpiar Filtros">
                            <i class="fa fa-times"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<!-- CONTENEDOR MODERNO DE LA TABLA -->
<div class="exp-table-card">
    <div class="exp-table-container">
        <table id="table9" class="table">
            <thead>
                <tr>
                    <th style="width: 35px; text-align: center; vertical-align: middle;">
                        <input type="checkbox" id="checkAllExpedientes" title="Seleccionar todos los visibles">
                    </th>
                    <th>RADICACI&Oacute;N</th>
                    <th>NI</th>
                    <th>PROCESADO</th>
                    <th>DELITO</th>
                    <th>SEDE</th>
                    <th>EMPAQUE</th>
                    <th>No. CAJA</th>
                    <th>CUADERNOS</th>
                    <th>FOLIOS</th>
                    <th>TIPO EXPE</th>
                    <th>FECHA DIG</th>
                    <th>FECHA & ASUNTO ARC</th>
                    <th>OBSERVACIONES</th>
                    <th>ESTADO</th>
                    <th style="text-align: center;">PRESTAR</th>
                    <th style="text-align: center;">EDITAR</th>
                </tr>
            </thead>

            @if($expedientes != null)
                @foreach($expedientes as $expediente)
                    @php
                        $esInactivo = ($expediente->estado === 'INACTIVO' || !empty($expediente->expediente_padre_id));
                        $esPadre = ($expediente->expedientesUnificados && $expediente->expedientesUnificados->count() > 0);
                    @endphp
                    <tbody data-id="{!!$expediente->id!!}" class="buscar">
                        <tr class="{{ $esInactivo ? 'fila-inactiva-unificada' : '' }}" 
                            style="{{ $expediente->estado == 'EN PRESTAMO' ? 'color: #b91c1c;' : '' }}">
                            
                            <td style="text-align: center; vertical-align: middle;">
                                @if(!$esInactivo)
                                    <input type="checkbox" class="check-expediente" 
                                           value="{{ $expediente->id }}"
                                           data-id="{{ $expediente->id }}"
                                           data-radicado="{{ $expediente->radicado }}"
                                           data-procesado="{{ $expediente->nombre_procesado }}"
                                           data-cedula="{{ $expediente->cedula_procesado }}"
                                           data-sede="{{ $expediente->sede }}"
                                           data-empaque="{{ $expediente->almacenado_en }}"
                                           data-caja="{{ $expediente->no_caja }}"
                                           data-delito="{{ $expediente->delito }}">
                                @else
                                    <span title="Expediente ya inactivo / unificado" style="color: #94a3b8;"><i class="fa fa-lock"></i></span>
                                @endif
                            </td>

                            <th scope="row"> 
                                <strong style="color: #0f172a;">{{$expediente->radicado}}</strong>
                                @if($expediente->expedientePadre)
                                    <br>
                                    <span class="badge-modern badge-modern-muted" style="margin-top: 4px;" title="Unificado en Radicado {{ $expediente->expedientePadre->radicado }}">
                                        <i class="fa fa-link"></i> Unificado en: {{ $expediente->expedientePadre->radicado }}
                                    </span>
                                @elseif($esPadre)
                                    <br>
                                    <span class="badge-modern badge-modern-purple" style="margin-top: 4px;" title="Expediente Principal con unificados">
                                        <i class="fa fa-folder-open"></i> Principal ({{ $expediente->expedientesUnificados->count() }} unif.)
                                    </span>
                                @endif
                            </th>
                            <th scope="row"> {{$expediente->ni}} </th>
                            <th scope="row">
                                <span style="font-weight: 700; color: #1e293b;">{{$expediente->nombre_procesado}}</span><br>
                                <small class="text-muted"><i class="fa fa-id-card-o"></i> {{$expediente->cedula_procesado}}</small>
                            </th>
                            <th scope="row"> {{$expediente->delito}} </th>
                            <th scope="row"> {{$expediente->sede}} </th>
                            <th scope="row"> {{$expediente->almacenado_en}} </th>
                            <th scope="row"> <span class="label label-default" style="background:#e2e8f0; color:#334155; font-weight:700;">{{$expediente->no_caja}}</span> </th>
                            <th scope="row"> {{$expediente->cuadernos}}</th>
                            <th scope="row"> {{$expediente->folios}} </th>
                            <th scope="row"> {{$expediente->tipo_expediente}} </th>
                            <th scope="row"> {{$expediente->fecha_digitalizado}} </th>
                            <th scope="row"> 
                                @if($expediente->fecha_archivo)
                                    <small><i class="fa fa-calendar"></i> {{$expediente->fecha_archivo}}</small><br>
                                @endif
                                <span style="font-weight:600;">{{$expediente->asunto_archivo}}</span>
                            </th>
                            <th scope="row" style="max-width: 200px;">
                                <div style="max-height: 80px; overflow-y: auto; font-size: 11px;">
                                    {{$expediente->observaciones}}
                                </div>
                            </th>
                            <th scope="row"> 
                                @if($expediente->estado == "EN PRESTAMO" && $expediente->prestamoActivo)
                                    <span class="badge-modern badge-modern-danger"><i class="fa fa-clock-o"></i> EN PRÉSTAMO</span><br>
                                    <small style="color: #64748b; font-size: 10px; display:inline-block; margin-top:3px;">
                                        <strong>A:</strong> {{$expediente->prestamoActivo->prestado_a_nombre}}<br>
                                        <strong>Fecha:</strong> {{ \Carbon\Carbon::parse($expediente->prestamoActivo->prestado_a_fecha)->format('Y-m-d') }}
                                    </small>
                                @elseif($esInactivo)
                                    <span class="badge-modern badge-modern-muted"><i class="fa fa-lock"></i> INACTIVO</span>
                                    @if($expediente->expedientePadre)
                                        <br><small class="text-muted" style="font-size: 10px;"><i class="fa fa-link"></i> Unificado</small>
                                    @endif
                                @else
                                    <span class="badge-modern badge-modern-success"><i class="fa fa-check-circle"></i> {{$expediente->estado}}</span>
                                @endif
                            </th>
                            <th scope="row" style="text-align: center;">
                                @if($esInactivo)
                                    <span class="btn-action-round btn-action-disabled" title="No disponible: Expediente Inactivo / Unificado">
                                        <i class="fa fa-ban text-danger"></i>
                                    </span>
                                @elseif($expediente->estado != "EN PRESTAMO")
                                    <a class="btn-action-round btn-action-prestamo expedientes_entregar" id="{{ $expediente->id }}"
                                       data-toggle="modal" href="#modal-entregar" data-product_id="{{$expediente->id}}"
                                       data-expediente="{{$expediente->radicado}}"
                                       data-procesado="{{$expediente->id}}"
                                       title="Prestar Expediente">
                                        <i class="fa fa-exchange"></i>
                                    </a>
                                @else
                                    <span class="btn-action-round btn-action-disabled" title="Actualmente en Préstamo">
                                        <i class="fa fa-exchange text-danger"></i>
                                    </span>
                                @endif
                            </th>
                            <th scope="row" style="text-align: center;">
                                <a href="{{ route('expediente.editar.expediente', $expediente->id) }}" class="btn-action-round btn-action-editar" title="Editar Datos del Expediente">
                                    <i class="fa fa-pencil"></i>
                                </a>
                            </th>
                        </tr>
                    </tbody>
                @endforeach
            @endif

        </table>
    </div>
    @if(method_exists($expedientes, 'hasPages') && $expedientes->hasPages())
        <div style="padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; background: #ffffff; border-top: 1px solid var(--exp-border, #e2e8f0); flex-wrap: wrap; gap: 10px;">
            <div class="text-muted" style="font-size: 13px;">
                Mostrando <b>{{ $expedientes->firstItem() }}</b> a <b>{{ $expedientes->lastItem() }}</b> de <b>{{ number_format($expedientes->total()) }}</b> expedientes
            </div>
            <div>
                {!! $expedientes->links() !!}
            </div>
        </div>
    @endif
</div>

<!-- MODAL IMPORTAR EXCEL (MODERNO) -->
<div class="modal fade modal-modern" id="ModalImportarExcel" tabindex="-1" role="dialog" aria-labelledby="ModalImportarExcelLabel">
  <div class="modal-dialog" role="document" style="max-width: 550px;">
    <div class="modal-content">
      <form id="formImportarExcel" action="{{ route('expediente.importar.excel') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h4 class="modal-title" id="ModalImportarExcelLabel">
            <i class="fa fa-file-excel-o"></i> Importar Expedientes desde Excel
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body">
          <p class="text-muted" style="margin-bottom: 16px;">
            Seleccione un archivo de Excel (<code>.xlsx</code>, <code>.xls</code>) o <code>.csv</code> estructurado con la plantilla oficial.
          </p>
          <div class="form-group-modern">
            <label for="archivo_excel">Archivo de Expedientes <span class="req">*</span></label>
            <input type="file" class="form-control" name="archivo_excel" id="archivo_excel" accept=".xlsx, .xls, .csv" required style="padding:6px 12px; height:auto;">
          </div>
          <div class="alert alert-info" style="border-radius: var(--exp-radius-sm); margin-top: 15px; margin-bottom: 0;">
            <i class="fa fa-info-circle"></i> Si el archivo contiene radicados con sedes existentes, el sistema sincronizará o permitirá el registro sin interrumpir el proceso.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: var(--exp-radius-sm); font-weight: 600;">Cancelar</button>
          <button type="submit" id="btnSubmitImport" class="btn btn-primary" style="background-color: #003f75; border: none; border-radius: var(--exp-radius-sm); font-weight: 700; padding: 8px 20px;">
            <i class="fa fa-upload"></i> Subir e Importar
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var formImport = document.getElementById('formImportarExcel');
    if(formImport) {
        formImport.addEventListener('submit', function() {
            var btnSubmit = document.getElementById('btnSubmitImport');
            if(btnSubmit) {
                setTimeout(function() {
                    btnSubmit.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Procesando...';
                    btnSubmit.disabled = true;
                }, 10);
            }
        });
    }
});
</script>

@include('Expedientes.ModalExpedientes')

@include('Expedientes.ModalConsultaExpediente')

@include('Expedientes.Modaleliminar')

@include('Expedientes.ModalUnificar')


<!--CONSULTA INGRESO -->
<form id="form-reporte-incidente" action="{{ route('reporte.incidente',':ID_ID') }}" method="POST">
    @csrf
</form>

<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/filterPrestamoIndex.js"></script>


<script>
$('a.expedientes_entregar').click(function () {
    let id = $(this).attr('id');
    var token = $('#token').val();
    console.log(id)

    $.ajax({
              headers: {'X-CSRF-TOKEN': token},
              url: '/registro/expedientes/consultar/expediente/libre/'+id,
              type: 'GET',
              datatype: 'json',
              data: $('#form').serialize(),
                success:function(data){
                console.log(data);
                $('#form-almacenar-detenido #id').val(data[0].id);
                $('#form-almacenar-detenido #radicado').val(data[0].radicado);
                $('#form-almacenar-detenido #ni').val(data[0].ni);
                $('#form-almacenar-detenido #nombre_procesado').val(data[0].nombre_procesado);
                $('#form-almacenar-detenido #cedula_procesado').val(data[0].cedula_procesado);
                $('#form-almacenar-detenido #sede').val(data[0].sede);
                $('#exampleModal').modal('show');
              },

               error: function() {
                alert("No se encuentra informacion del expediente");
              }
            })
});

$(document).ready(function() {
    //ACEPTAR SOLO NUMERO EN INPUTS
    var numProceso = document.querySelector('#nProceso');
    if (numProceso) {
        numProceso.addEventListener('keypress', validaNumericos);
        numProceso.addEventListener('input', function() {
            var maxLength = 23;
            if (this.value.length > 23)
                this.value = this.value.slice(0, 23);
            var cantEl = document.getElementById("cantidad");
            if (cantEl) {
                if (this.value.length === 23) {
                    cantEl.innerHTML = '<strong> <span style="color: green;">' + maxLength + ' dígitos</span></strong>';
                } else {
                    cantEl.innerHTML = '<strong> <span style="color: red;">' + this.value.length + ' de ' + maxLength + ' dígitos</span></strong>';
                }
            }
        });
    }

    function validaNumericos(e) {
        var key = window.event ? e.which : e.keyCode;
        if (key < 48 || key > 57) {
            e.preventDefault();
        }
    }

    $('.cambiar-tipo').click(function () {
        var id = $(this).data('id');
        var expediente = $(this).data('expediente');
        var id_2 = $(this).data('procesado');
        document.getElementById("expediente").innerHTML=expediente;
        document.getElementById("id_expediente").value =($(this).data('id'));
        $('#modal-eliminar-radicado').modal('show');
    });

    // ==========================================
    // UNIFICACIÓN DE EXPEDIENTES
    // ==========================================
    var selectedExpedientes = new Map();

    function actualizarBotonUnificar() {
        var count = selectedExpedientes.size;
        $('#countSeleccionados').text(count);
        var btn = $('#btnAbrirUnificar');
        if (count >= 2) {
            btn.prop('disabled', false).removeClass('btn-default').addClass('btn-primary').attr('title', 'Unificar los ' + count + ' expedientes seleccionados');
        } else {
            btn.prop('disabled', true).removeClass('btn-primary').addClass('btn-default').attr('title', 'Seleccione al menos 2 expedientes para unificar');
        }
    }

    $(document).on('change', '.check-expediente', function() {
        var id = $(this).val();
        if ($(this).is(':checked')) {
            selectedExpedientes.set(id, {
                id: id,
                radicado: $(this).data('radicado'),
                procesado: $(this).data('procesado'),
                cedula: $(this).data('cedula'),
                sede: $(this).data('sede'),
                empaque: $(this).data('empaque'),
                caja: $(this).data('caja'),
                delito: $(this).data('delito')
            });
        } else {
            selectedExpedientes.delete(id);
        }
        actualizarBotonUnificar();
    });

    $('#checkAllExpedientes').on('change', function() {
        var isChecked = $(this).is(':checked');
        $('.check-expediente:visible').each(function() {
            $(this).prop('checked', isChecked).trigger('change');
        });
    });

    function setSelect2Val(selector, val) {
        if (!val) return;
        var $el = $(selector);
        if ($el.find("option[value='" + val + "']").length === 0) {
            var newOption = new Option(val, val, true, true);
            $el.append(newOption);
        }
        $el.val(val).trigger('change');
    }

    function setUbicacionDestino(sede, empaque, caja) {
        setSelect2Val('#unif_sede', sede);
        setSelect2Val('#unif_almacenado_en', empaque);
        setSelect2Val('#unif_no_caja', caja);
    }

    $('#btnAbrirUnificar').on('click', function() {
        if (selectedExpedientes.size < 2) {
            alert('Debe seleccionar al menos 2 expedientes para unificar.');
            return;
        }

        var tbody = $('#tbodyUnificarSeleccionados');
        tbody.empty();
        var first = true;

        selectedExpedientes.forEach(function(exp, id) {
            var checkedAttr = first ? 'checked' : '';
            var rowClass = first ? 'info' : '';
            var row = '<tr data-id="' + exp.id + '" class="' + rowClass + '">' +
                '<td style="text-align: center; vertical-align: middle;">' +
                    '<input type="radio" name="expediente_principal_id" value="' + exp.id + '" ' + checkedAttr + ' class="radio-principal">' +
                    '<input type="hidden" name="expedientes_secundarios[]" value="' + exp.id + '">' +
                '</td>' +
                '<td style="vertical-align: middle;"><strong>' + (exp.radicado || '') + '</strong></td>' +
                '<td style="vertical-align: middle;">' + (exp.procesado || '') + '<br><small class="text-muted">' + (exp.cedula || '') + '</small></td>' +
                '<td style="vertical-align: middle;">' + (exp.sede || '') + '</td>' +
                '<td style="vertical-align: middle;">' + (exp.empaque || '') + '</td>' +
                '<td style="vertical-align: middle;">' + (exp.caja || '') + '</td>' +
            '</tr>';
            tbody.append(row);

            if (first) {
                setUbicacionDestino(exp.sede, exp.empaque, exp.caja);
                first = false;
            }
        });

        $('#ModalUnificar').modal('show');
    });

    $(document).on('change', '.radio-principal', function() {
        var id = $(this).val();
        var exp = selectedExpedientes.get(id);
        if (exp) {
            setUbicacionDestino(exp.sede, exp.empaque, exp.caja);
            $('#tbodyUnificarSeleccionados tr').removeClass('info');
            $(this).closest('tr').addClass('info');
        }
    });

    $('#ModalUnificar').on('shown.bs.modal', function () {
        $('#unif_sede, #unif_almacenado_en, #unif_no_caja').trigger('change');
    });

    $('#formUnificarExpedientes').on('submit', function(e) {
        var principalId = $('input[name="expediente_principal_id"]:checked').val();
        if (!principalId) {
            e.preventDefault();
            alert('Debe seleccionar cuál de los expedientes será el PRINCIPAL.');
            return false;
        }

        var principalData = selectedExpedientes.get(principalId);
        var principalRadicado = principalData ? principalData.radicado : principalId;
        var countSecundarios = selectedExpedientes.size - 1;

        var mensaje = '¿Confirma que desea unificar estos ' + selectedExpedientes.size + ' expedientes?\n\n' +
                      '• Expediente Principal: ' + principalRadicado + '\n' +
                      '• Expedientes Secundarios que quedarán INACTIVOS: ' + countSecundarios + '\n\n' +
                      'Esta acción marcará los expedientes secundarios como INACTIVOS y no se podrán prestar.';

        if (!confirm(mensaje)) {
            e.preventDefault();
            return false;
        }

        var btn = $('#btnConfirmarUnificar');
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Procesando Unificación...');
    });
});
</script>

@endsection
