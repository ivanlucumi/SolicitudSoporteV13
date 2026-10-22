@extends('layouts.expedientes')
@section('title', 'Expedientes En Préstamo')
@section('cabecera', 'Expedientes en Préstamo')

@section('content')

<!-- 1. HERO HEADER -->
<div class="exp-hero-header">
    <div class="exp-hero-title">
        <h2>
            <i class="fa fa-hand-holding-box fa-book"></i> Expedientes en Préstamo
        </h2>
        <p>Control de expedientes entregados en calidad de préstamo y registro oportuno de devoluciones.</p>
    </div>
    <div class="exp-kpi-grid">
        <div class="exp-kpi-card">
            <div class="exp-kpi-icon prestamo">
                <i class="fa fa-share-square-o"></i>
            </div>
            <div class="exp-kpi-info">
                <span class="exp-kpi-num">{{ $prestamos ? count($prestamos) : 0 }}</span>
                <span class="exp-kpi-label">Actualmente en Préstamo</span>
            </div>
        </div>
    </div>
</div>

<!-- 2. BARRA DE ACCIONES -->
<div class="exp-actions-card">
    <div class="exp-btn-group">
        <a href="{{ route('expediente.registrar.expediente') }}" class="btn-modern btn-modern-primary">
            <i class="fa fa-folder-open"></i> Ir a Gestión de Expedientes
        </a>
        <a href="{{ route('expediente.historial.prestamo') }}" class="btn-modern btn-modern-outline">
            <i class="fa fa-history"></i> Ver Historial de Devoluciones
        </a>
    </div>
</div>

<!-- 3. PANEL DE BÚSQUEDA Y FILTROS -->
<div class="exp-search-box">
    <div class="exp-search-header">
        <h4><i class="fa fa-search"></i> Búsqueda de Expedientes en Préstamo</h4>
    </div>
    <div class="exp-search-body">
        <form action="{{ route('expediente.pestamo') }}" method="GET">
            <div class="exp-search-grid">
                <div class="exp-search-field">
                    <label for="radicado">Radicado / NI</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-barcode"></i></span>
                        <input class="form-control @error('radicado') is-invalid @enderror" 
                               placeholder="Buscar radicación o NI..." 
                               autocomplete="off" 
                               type="text" 
                               name="radicado" 
                               id="radicado" 
                               value="{{ request('radicado') }}">
                    </div>
                </div>
                <div class="exp-search-field">
                    <label for="nombre">Demandante / Demandado / Funcionario</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user"></i></span>
                        <input class="form-control" 
                               placeholder="Nombre o identificación..." 
                               autocomplete="off" 
                               type="text" 
                               name="nombre" 
                               id="nombre" 
                               value="{{ request('nombre') }}">
                    </div>
                </div>
                <div class="exp-search-actions">
                    <button class="btn-modern btn-modern-primary" type="submit">
                        <i class="fa fa-search"></i> Filtrar
                    </button>
                    @if(request()->hasAny(['radicado', 'nombre']))
                        <a href="{{ route('expediente.pestamo') }}" class="btn-modern btn-modern-outline" title="Limpiar filtros">
                            <i class="fa fa-times"></i> Limpiar
                        </a>
                    @endif
                </div>
            </div>
        </form>
        @error('radicado')
            <div class="alert alert-danger" style="margin-top: 12px; margin-bottom: 0;">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- 4. TABLA DE EXPEDIENTES EN PRÉSTAMO -->
<div class="exp-table-card">
    <div class="exp-table-container">
        <table id="table9" class="table table-hover">
            <thead>
                <tr>
                    <th>Radicación</th>
                    <th>NI</th>
                    <th>Procesado</th>
                    <th>Delito</th>
                    <th>Sede</th>
                    <th>Prestó A (Funcionario)</th>
                    <th>Fecha Préstamo / Despacho</th>
                    <th>Fecha Esperada</th>
                    <th>Observaciones</th>
                    <th>Quien Presta</th>
                    <th style="text-align: center;">Acción</th>
                </tr>
            </thead>
            @if($prestamos != null)
                @foreach($prestamos as $solicitud)
                    <tbody data-id="{!!$solicitud->id!!}" class="buscar">
                        @php
                            $isOverdue = $solicitud->fecha_esperada_devolucion && \Carbon\Carbon::parse($solicitud->fecha_esperada_devolucion)->isPast();
                        @endphp
                        <tr>
                            <td style="font-weight: 700; color: #003f75;">
                                {{ $solicitud->Expediente->radicado ?? 'N/A' }}
                            </td>
                            <td>
                                {{ $solicitud->Expediente->ni ?? 'N/A' }}
                            </td>
                            <td>
                                <strong style="color: #1e293b;">{{ $solicitud->Expediente->nombre_procesado ?? 'N/A' }}</strong>
                                @if(!empty($solicitud->Expediente->cedula_procesado))
                                    <br><small class="text-muted"><i class="fa fa-id-card-o"></i> CC: {{ $solicitud->Expediente->cedula_procesado }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge-modern badge-modern-muted">
                                    {{ $solicitud->Expediente->delito ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-modern badge-modern-purple">
                                    <i class="fa fa-map-marker"></i> {{ $solicitud->Expediente->sede ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ $solicitud->prestado_a_nombre }}</strong>
                            </td>
                            <td>
                                <i class="fa fa-calendar-o text-muted"></i> {{ $solicitud->prestado_a_fecha }}<br>
                                <small class="text-muted"><i class="fa fa-university"></i> {{ $solicitud->prestado_a_despacho }}</small>
                            </td>
                            <td>
                                @if($solicitud->fecha_esperada_devolucion)
                                    @if($isOverdue)
                                        <span class="badge-modern badge-modern-danger" title="Fecha límite vencida">
                                            <i class="fa fa-clock-o"></i> {{ $solicitud->fecha_esperada_devolucion }} (Vencido)
                                        </span>
                                    @else
                                        <span class="badge-modern badge-modern-purple">
                                            <i class="fa fa-calendar-check-o"></i> {{ $solicitud->fecha_esperada_devolucion }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td style="max-width: 220px; font-size: 11px;">
                                {{ $solicitud->observaciones ?? '-' }}
                            </td>
                            <td style="font-size: 11px;">
                                {{ $solicitud->quien_presta }}
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                <a class="btn-action-round btn-action-prestamo expedientes_entregar" 
                                   id="{{ $solicitud->id }}"
                                   href="javascript:void(0)" 
                                   data-product_id="{{ $solicitud->id }}"
                                   data-expediente="{{ $solicitud->Expediente->radicado ?? '' }}"
                                   data-procesado="{{ $solicitud->Expediente->nombre_procesado ?? '' }}"
                                   title="Registrar devolución de expediente">
                                    <i class="fa fa-exchange"></i>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                @endforeach
            @endif
        </table>
    </div>
</div>

@include('Expedientes.ModalDevolverExpediente')
@include('Expedientes.ModalRealizarPrestamo')

<!-- CONSULTA INGRESO -->
<form id="form-reporte-incidente" action="{{ route('reporte.incidente',':ID_ID') }}" method="POST">
    @csrf
</form>

<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/filterPrestamo.js"></script>

<script>
$('a.expedientes_entregar').click(function (e) {
    e.preventDefault();
    let id = $(this).attr('id') || $(this).data('product_id');
    var token = $('meta[name="csrf-token"]').attr('content') || $('#token').val();

    // Limpiar campos antes de la consulta
    $('#modal_devolver_expediente #id_expediente').val(id);
    $('#modal_devolver_expediente #id_prestamo').val(id);
    $('#modal_devolver_expediente #observaciones').val('');
    $('#modal_devolver_expediente #box_obs_previas').hide();
    $('#modal_devolver_expediente #txt_obs_previas').text('');

    $.ajax({
        headers: {'X-CSRF-TOKEN': token},
        url: '/registro/expedientes/consultar/expediente/' + id,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data && data.length > 0) {
                var item = data[0];
                var procesado = (item.expediente && item.expediente.nombre_procesado)
                    ? ((item.expediente.cedula_procesado ? item.expediente.cedula_procesado + ' - ' : '') + item.expediente.nombre_procesado)
                    : 'N/A';
                var radicado = (item.expediente && item.expediente.radicado) ? item.expediente.radicado : 'N/A';
                var prestadoA = (item.prestado_a_nombre || '') + (item.prestado_a_cedula ? ' (' + item.prestado_a_cedula + ')' : '');

                $('#modal_devolver_expediente #id_expediente').val(item.id || id);
                $('#modal_devolver_expediente #id_prestamo').val(item.id || id);
                $('#modal_devolver_expediente #expediente').val(radicado);
                $('#modal_devolver_expediente #procesado').val(procesado);
                $('#modal_devolver_expediente #prestado_a_despacho').val(item.prestado_a_despacho || 'N/A');
                $('#modal_devolver_expediente #prestado_a_cedula').val(prestadoA || 'N/A');

                if (item.observaciones && item.observaciones.trim() !== '') {
                    $('#modal_devolver_expediente #txt_obs_previas').text(item.observaciones);
                    $('#modal_devolver_expediente #box_obs_previas').show();
                }

                $('#modal_devolver_expediente').modal('show');
            } else {
                alert("No se encuentra información del expediente seleccionado.");
            }
        },
        error: function() {
            alert("No se pudo consultar la información del expediente. Intente nuevamente.");
        }
    });
});
</script>

@endsection
