@extends('layouts.Almacen.Almacen')

@section('title', 'Historial de Mis Gastos - Almacén')
@section('cabecera', 'HISTORIAL DE GASTOS Y PEDIDOS DE ALMACÉN')

@section('content')

<div class="card-almacen-solid" style="margin-bottom: 20px;">
    <div class="row" style="align-items: center;">
        <div class="col-xs-12 col-md-8">
            <h3 style="margin-top: 0; margin-bottom: 6px; font-weight: 700; color: #004182; font-size: 19px;">
                <i class="fa fa-archive"></i> Historial de Requerimientos y Gastos Propios
            </h3>
            <p style="margin-bottom: 0; font-size: 13.5px; color: #475569;">
                Registro histórico consolidado de todas las solicitudes de insumos y consumos internos formalizados por la oficina de almacén.
            </p>
        </div>
        <div class="col-xs-12 col-md-4 text-right">
            <a href="{{ route('almacen.gasto.index') }}" class="btn-solid-blue" style="text-decoration: none;">
                <i class="fa fa-plus-circle"></i> Nuevo Pedido / Gasto
            </a>
        </div>
    </div>
</div>

<div class="card-almacen-solid">
    <div class="table-responsive">
        <table class="table-modern-blue" id="tableHistoricoGastos">
            <thead>
                <tr>
                    <th style="width: 140px; text-align: center;">N° SEGUIMIENTO</th>
                    <th style="width: 110px;">FECHA</th>
                    <th style="width: 130px; text-align: center;">CIRCUITO</th>
                    <th>ELEMENTOS / ÍTEMS</th>
                    <th style="width: 100px; text-align: center;">CANT. TOTAL</th>
                    <th style="width: 120px; text-align: center;">ESTADO</th>
                    <th>OBSERVACIÓN / LEGALIZACIÓN</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($solicitudes) && count($solicitudes) > 0)
                    @foreach($solicitudes as $numSeguimiento => $grupo)
                        @php
                            $primero = $grupo->first();
                            $cantTotal = $grupo->sum('cantidad');
                            $cantEntregada = $grupo->sum('cantidad_entregada');
                            $esFinalizado = !empty($primero->fecha_respuesta);
                        @endphp
                        <tr>
                            <td style="text-align: center; vertical-align: middle;">
                                <span class="badge-solid badge-solid-blue">{{ $numSeguimiento ?: 'S/N' }}</span>
                            </td>
                            <td style="vertical-align: middle; font-size: 12.5px; color: #64748b;">
                                <i class="fa fa-calendar"></i> {{ $primero->fecha_solicitud }}
                                @if(!empty($primero->fecha_respuesta))
                                    <br><small style="color: #004182; font-weight: 600;"><i class="fa fa-check-circle"></i> Respuesta: {{ $primero->fecha_respuesta }}</small>
                                @endif
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                <span class="badge-solid badge-solid-slate">{{ $primero->circuito ?: 'CALI' }}</span>
                            </td>
                            <td style="vertical-align: middle;">
                                <ul style="padding-left: 18px; margin-bottom: 0; font-size: 13px;">
                                    @foreach($grupo as $item)
                                        <li>
                                            <strong>{{ $item->elemento }}</strong> (Cant: {{ $item->cantidad }}
                                            @if($item->cantidad_entregada !== null)
                                                | Entregado: <span class="text-success font-weight-bold">{{ $item->cantidad_entregada }}</span>
                                            @endif)
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td style="text-align: center; vertical-align: middle; font-size: 13.5px; font-weight: 700; color: #004182;">
                                {{ $cantTotal }}
                                @if($cantEntregada !== null && $cantEntregada > 0)
                                    <br><span style="color: #059669; font-size: 12px; font-weight: 600;">Ent: {{ $cantEntregada }}</span>
                                @endif
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                @if($esFinalizado)
                                    <span class="badge-solid badge-solid-green">
                                        <i class="fa fa-check-circle"></i> Legalizado
                                    </span>
                                @else
                                    <span class="badge-solid badge-solid-amber">
                                        <i class="fa fa-clock-o"></i> En Trámite
                                    </span>
                                @endif
                            </td>
                            <td style="vertical-align: middle; font-size: 12.5px; color: #475569;">
                                @if($primero->observacion_cierre)
                                    <strong>Cierre:</strong> {{ $primero->observacion_cierre }}<br>
                                @endif
                                <small class="text-muted">Autorizó: {{ $primero->nombre }} {{ $primero->apellido }} (C.C. {{ $primero->cedula }})</small>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 35px; color: #64748b;">
                            <i class="fa fa-inbox fa-3x" style="display: block; margin-bottom: 10px; color: #cbd5e1;"></i>
                            No se han registrado solicitudes o gastos internos de almacén hasta el momento.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    if ($('#tableHistoricoGastos tbody tr td').length > 1) {
        $('#tableHistoricoGastos').DataTable({
            "order": [[1, "desc"]],
            "language": {
                "lengthMenu": "Mostrar _MENU_ registros por página",
                "zeroRecords": "No se encontraron resultados",
                "info": "Mostrando página _PAGE_ de _PAGES_",
                "infoEmpty": "No hay registros disponibles",
                "infoFiltered": "(filtrado de _MAX_ registros totales)",
                "search": "Buscar:",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            }
        });
    }
});
</script>
@endpush

@endsection
