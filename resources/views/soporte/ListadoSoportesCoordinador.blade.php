@extends('layouts.soporte')

@section('title', 'Listado de Soportes')
@section('cabecera', 'Listado General de Soportes')

@section('content') 
<link rel="stylesheet" href="/js/exportTabla/css/tableexport.css">

<style>
  .coordinador-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    margin-bottom: 24px;
    overflow: hidden;
  }
  .coordinador-card-header {
    background-color: #004182;
    color: #ffffff;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .coordinador-card-header h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #ffffff !important;
  }
  .coordinador-card-body {
    padding: 15px;
    background: #ffffff;
  }
  .table-coordinador {
    width: 100% !important;
    border-collapse: separate;
    border-spacing: 0;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    overflow: hidden;
    font-size: 13px;
  }
  .table-coordinador thead th {
    background-color: #004182 !important;
    color: #ffffff !important;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.5px;
    padding: 12px 14px;
    border: none !important;
    vertical-align: middle;
  }
  .table-coordinador tbody td {
    padding: 12px 14px;
    border-top: 1px solid #f1f5f9;
    color: #334155;
    vertical-align: middle;
  }
  .table-coordinador tbody tr:hover {
    background-color: #f8fafc;
  }
</style>

<div class="coordinador-card">
  <div class="coordinador-card-header">
    <div style="display: flex; align-items: center; gap: 8px;">
      <i class="fa fa-list-alt" style="font-size: 18px;"></i>
      <h3>Soportes Atendidos y Registrados</h3>
    </div>
    @php
      $totalCasos = isset($soportes) ? count($soportes) : 0;
    @endphp
    <div>
      <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700; font-size: 12px; padding: 5px 12px;">
        TOTAL CASOS: {{ $totalCasos }}
      </span>
    </div>
  </div>

  <div class="coordinador-card-body">
    <div class="table-responsive">
      <table id="table9" class="table table-bordered table-striped table-hover table-coordinador">
        <thead>
          <tr>
            <th style="width: 120px;">NÚMERO CASO</th>
            <th style="width: 130px;">FECHA HORA</th>
            <th style="width: 90px;">MEDIO</th>
            <th>SECCIONAL</th>
            <th>DESPACHO</th>
            <th>USUARIO</th>
            <th>FALLA REPORTADA</th>
            <th style="width: 110px; text-align: center;">ESTADO</th>
            <th>TÉCNICO</th>
          </tr>
        </thead>
        <tbody class="buscar">
          @if(isset($soportes) && count($soportes) > 0)
            @foreach($soportes as $listad)
              <tr>
                <td>
                  <span class="badge-pill-solid badge-pill-primary">{{ $listad->num_caso }}</span>
                </td>
                <td><small>{{ $listad->fecha_solicitud }} {{ $listad->hora_solicitud }}</small></td>
                <td><span class="badge-pill-solid badge-pill-secondary">{{ $listad->medio_solicitud }}</span></td>
                <td>{{ $listad->seccional }}</td>
                <td><strong>{{ $listad->despacho }}</strong></td>
                <td>{{ $listad->nombre }} {{ $listad->apellido }}</td>
                <td>{{ $listad->falla_reportada }}</td>
                <td style="text-align: center;">
                  @if($listad->estado_soporte == 'CERRADO')
                    <span class="badge-pill-solid badge-pill-success">CERRADO</span>
                  @elseif($listad->estado_soporte == 'PENDIENTE_FIRMA')
                    <span class="badge-pill-solid badge-pill-warning">PENDIENTE FIRMA</span>
                  @else
                    <span class="badge-pill-solid badge-pill-primary">{{ $listad->estado_soporte }}</span>
                  @endif
                </td>
                <td>{{ $listad->nombre_tecnico }}</td>
              </tr>
            @endforeach	   	                
          @else
            <tr>
              <td colspan="9" class="text-center" style="padding: 30px; color: #64748b;">
                <i class="fa fa-info-circle" style="font-size: 24px; color: #004182; display: block; margin-bottom: 8px;"></i>
                No se registran soportes en este momento.
              </td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/registroSoportes.js"></script> 

<script src="/js/exportTabla/FileSaver.min.js"></script>
<script src="/js/exportTabla/Blob.min.js"></script>
<script src="/js/exportTabla/xls.core.min.js"></script>
<script src="/js/exportTabla/js/tableexport.js"></script>

<script>
$("table").tableExport({
	formats: ["xlsx"],
	position: 'top',
	bootstrap: true,
	fileName: "Listado_Soportes_Coordinador",
});
</script>
  
@endsection

