@extends('layouts.tecnicos')
@section('title', 'Solicitud Audiencia')
@section('cabecera', 'Audiencias Virtuales Agendadas')

@section('content') 

<style>
  .audiencias-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    margin-bottom: 24px;
    overflow: hidden;
  }
  .audiencias-card-header {
    background-color: #004182;
    color: #ffffff;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .audiencias-card-header h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #ffffff !important;
  }
  .audiencias-card-body {
    padding: 15px;
    background: #ffffff;
  }
</style>

<div class="audiencias-card" style="margin-bottom: 20px;">
  <div class="audiencias-card-body" style="padding: 16px;">
    <div class="row" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 15px;">
      
      <div class="col-xs-12 col-sm-3">
        <a href="{!! url('tecnicos')!!}" class="btn-solid-primary" style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
          <i class="fa fa-calendar-check-o"></i> Audiencias Hoy
        </a>
      </div>
      
      <div class="col-xs-12 col-sm-9 text-right">
        <form action="{{ route('tecnico.solicitud.porfecha') }}" method="POST" class="form-inline" style="display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap; justify-content: flex-end;">
          @csrf
          <div class="form-group" style="margin-bottom: 0;">
            <input class="form-control @error('fecha') is-invalid @enderror" placeholder="Buscar por fecha" autocomplete="off" type="date" name="fecha" id="fecha" value="{{ old('fecha') }}" style="width: auto;">
          </div>
          <div class="form-group" style="margin-bottom: 0;">
            <input class="form-control @error('email') is-invalid @enderror" placeholder="Buscar por Email" autocomplete="off" type="email" name="email" id="email" value="{{ old('email') }}" style="width: 180px;">
          </div>
          <div class="form-group" style="margin-bottom: 0;">
            <input class="form-control @error('radicado') is-invalid @enderror" placeholder="Buscar por radicado" autocomplete="off" type="number" name="radicado" id="radicado" value="{{ old('radicado') }}" style="width: 160px;">
          </div>
          <button class="btn btn-solid-primary" type="submit" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa fa-search"></i> Buscar
          </button>
        </form>
      </div>

    </div>
  </div>
</div>

<div class="audiencias-card">
  <div class="audiencias-card-header">
    <div style="display: flex; align-items: center; gap: 8px;">
      <i class="fa fa-calendar" style="font-size: 18px;"></i>
      <h3>Listado de Audiencias Agendadas</h3>
    </div>
    @php
      $totalSolicitudes = isset($solicitudes) ? count($solicitudes) : 0;
    @endphp
    <div>
      <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700; font-size: 12px; padding: 5px 12px;">
        TOTAL: {{ $totalSolicitudes }}
      </span>
    </div>
  </div>

  <div class="audiencias-card-body">
    <div class="table-responsive">
      <table id="table9" class="table table-bordered table-striped table-hover table-modern" style="margin-bottom: 0;">
        <thead>
          <tr>
            <th>EMAIL</th>
            <th>NOMBRE ENTIDAD</th>
            <th style="width: 110px;">FECHA PROGRAMADA</th>
            <th style="width: 80px;">INICIO</th>
            <th style="width: 80px;">FIN</th>
            <th>CIUDAD</th>
            <th>ENTIDAD</th>					     
            <th>RADICADO</th>
            <th style="width: 100px;">F. SOLICITUD</th>
            <th style="width: 70px; text-align: center;">PRIVADA</th>
            <th>DECLARANTE O INDICIADO</th>	
            <th>TELÉFONO</th>					     
            <th style="width: 80px;">ID</th>					     
            <th>URL</th>	
            <th style="width: 80px; text-align: center;">ACCIÓN</th>				     
          </tr>
        </thead>
        @if(isset($solicitudes) && count($solicitudes) > 0)
          @foreach($solicitudes as $solicitud)
          <tbody data-id="{!!$solicitud->id!!}" class="buscar">
            <tr>
              <td><small>{{ $solicitud->email }}</small></td>									
              <td><strong>{{ $solicitud->nombre_entidad }}</strong></td>
              <td><span class="badge-pill-solid badge-pill-secondary">{{ $solicitud->fecha_prgramada }}</span></td>
              <td>{{ $solicitud->hora_inicio }}</td>									
              <td>{{ $solicitud->hora_fin }}</td>									
              <td>{{ $solicitud->ciudad_destino }}</td>
              <td>{{ $solicitud->entidad_destino }}</td>					
              <td><span class="badge-pill-solid badge-pill-primary">{{ $solicitud->numero_radicado_proceso }}</span></td>
              <td><small>{{ $solicitud->fecha_solicitud }}</small></td>
              <td style="text-align: center;">
                @if($solicitud->audiencia_privada == 1)
                  <span class="badge-pill-solid badge-pill-warning">SI</span>
                @else
                  <span class="badge-pill-solid badge-pill-secondary">NO</span>
                @endif
              </td>
              <td>{{ $solicitud->declarante_indiciado }}</td>	
              <td>{{ $solicitud->telefono }}</td>
              <td><code>{{ $solicitud->id_conexion }}</code></td>	
              <td style="max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                @if($solicitud->enlace)
                  <a href="{{ $solicitud->enlace }}" target="_blank" style="color: #004182;" title="{{ $solicitud->enlace }}">
                    {{ $solicitud->enlace }}
                  </a>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>	
              <td style="text-align: center;">
                <span class="badge-pill-solid badge-pill-success">AGENDADA</span>
              </td>	
            </tr>
          </tbody>
          @endforeach
        @else
          <tbody>
            <tr>
              <td colspan="15" class="text-center" style="padding: 30px; color: #64748b;">
                <i class="fa fa-info-circle" style="font-size: 24px; color: #004182; display: block; margin-bottom: 8px;"></i>
                Actualmente esta sección no cuenta con audiencias programadas para los criterios seleccionados.
              </td>
            </tr>
          </tbody>
        @endif
      </table>
    </div>
  </div>
</div>

<form id="form-verificar-disponibilidad" action="{{ route('tecnico.verificar.estado.solicitud',':VERIFICAR_ID') }}" method="POST">
    @csrf
</form>

<form id="form-visualizar-solicitud" action="{{ route('tecnico.solicitud.show',':SOLICITUD_ID') }}" method="POST">
    @csrf
</form>

<div class="container-fluid">
    @include('audiencias.tecnico.modal.modal_revisar_solicitud',['solicitudAudiencia'=> $solicitudAudiencia,
             'url'=> 'virtual.audiencia.confirmar', 'method'=>'POST'])   
</div>
   
@push('scripts')
<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/audiencias/filtroaudiencias.js"></script>  
<script src="/js/audiencias/tecnico.js"></script>  
@endpush

@endsection