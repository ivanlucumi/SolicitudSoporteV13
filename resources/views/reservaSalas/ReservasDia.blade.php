@extends('layouts.ReservaSalas')

@section('title', 'Reservas de Hoy - Administración')

@section('cabecera')
  <span style="font-weight: 700; color: #003162;">
    <i class="fa fa-calendar-check-o" style="color: #004182; margin-right: 6px;"></i>
    RESERVAS DE SALAS PROGRAMADAS PARA HOY
  </span>
@endsection

@section('content')
@include('../alerts.success')
@include('../alerts.request')

<link rel="stylesheet" href="/js/exportTabla/css/tableexport.css">

<style>
    .table-reservas-modern {
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        overflow: hidden;
        width: 100%;
        background-color: #ffffff;
    }

    .table-reservas-modern thead th {
        background-color: #004182 !important;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 12px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        padding: 12px 14px;
        border: none !important;
        vertical-align: middle;
        text-align: center;
    }

    .table-reservas-modern tbody td,
    .table-reservas-modern tbody th {
        padding: 11px 13px;
        font-size: 13px;
        color: #334155;
        border-top: 1px solid #e2e8f0 !important;
        vertical-align: middle;
    }

    .table-reservas-modern tbody tr:hover {
        background-color: #f1f5f9;
    }

    .badge-sala {
        background-color: #004182;
        color: #ffffff;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-hora {
        background-color: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #003162;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 12px;
        display: inline-block;
    }
</style>

<div class="table-responsive" style="margin-top: 10px;">
	<table id="table9" class="table table-hover table-condensed table-reservas-modern">
	    <thead>
		    <tr>		        
		        <th>RADICACIÓN</th>
		        <th>DESPACHO</th>
		        <th>SALA</th>
		        <th>TORRE / PISO</th>
				<th>DEMANDANTE O FISCALÍA</th>
				<th>DEMANDADO O INDICIADO</th>	
				<th>HORA INICIO</th>	
				<th>HORA FIN</th>	
		    </tr>
	    </thead>
	    @if($eventos != null && count($eventos) > 0)
			<tbody class="buscar">
		    @foreach($eventos as $evento)
				<tr>					  
					<td style="font-weight: 600; color: #003162;">{{ $evento->radicacion }}</td>
					<td>{{ $evento->despacho }}</td>
					<td style="text-align: center;">
						<span class="badge-sala">{{ strtoupper($evento->sala_nombre) }}</span>
					</td>
					<td>{{ $evento->ubicacion_nombre }}</td>
					<td>{{ $evento->nombre_fiscal }}</td>
					<td><strong>{{ strtoupper($evento->nombre_indiciado) }}</strong></td>
					<td style="text-align: center;">
						<span class="badge-hora"><i class="fa fa-clock-o"></i> {{ $evento->start }}</span>
					</td>
					<td style="text-align: center;">
						<span class="badge-hora"><i class="fa fa-clock-o"></i> {{ $evento->end }}</span>
					</td>
				</tr>
			@endforeach
			</tbody>
		@else
			<tbody>
				<tr>
					<td colspan="8" style="text-align: center; padding: 30px; color: #64748b;">
						<i class="fa fa-calendar-times-o fa-2x" style="color: #94a3b8; margin-bottom: 8px; display: block;"></i>
						No se registran audiencias programadas para el día de hoy.
					</td>
				</tr>
			</tbody>
		@endif
	</table>
</div>

<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/filterSesisSS.js"></script> 

<script src="/js/exportTabla/FileSaver.min.js"></script>
<script src="/js/exportTabla/Blob.min.js"></script>
<script src="/js/exportTabla/xls.core.min.js"></script>
<script src="/js/exportTabla/js/tableexport.js"></script>

<script>
if (typeof $.fn.tableExport !== 'undefined') {
	$("table").tableExport({
		formats: ["xlsx"],
		position: 'top',
		bootstrap: true,
		fileName: "RESERVAS_DE_SALAS_DEL_DIA",
	});
}
</script>

@endsection
