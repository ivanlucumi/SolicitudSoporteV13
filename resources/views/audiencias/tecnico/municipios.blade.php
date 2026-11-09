@extends('layouts.tecnicos')
@section('title', 'Solicitud Audiencia Municipios')
@section('cabecera', 'Solicitud de Audiencia Municipios')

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
  .alert-reserva-info {
    background-color: #f0f7ff;
    border-left: 4px solid #004182;
    padding: 12px 18px;
    border-radius: 4px;
    margin-bottom: 18px;
    color: #1e3a8a;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
  }
</style>

<div class="alert-reserva-info">
  <i class="fa fa-info-circle" style="font-size: 18px; color: #004182;"></i>
  <div>
    <strong>Estado de Reservas:</strong> Actualmente tiene <strong>{{$conteReservasTecnico}}</strong> reserva(s). 
    @if($conteReservasTecnico >= 2)
      <span class="text-danger" style="font-weight: bold;">(Límite alcanzado: no podrá reservar más hasta que asigne las actuales).</span>
    @else
      <span class="text-muted">(Máximo permitido: 2 reservas simultáneas).</span>
    @endif
  </div>
</div>

<div class="audiencias-card" style="margin-bottom: 20px;">
  <div class="audiencias-card-body" style="padding: 16px;">
    <div class="row" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 15px;">
      
      <div class="col-xs-12 col-sm-3">
        <a href="{!! url('tecnicos/mcipios')!!}" class="btn-solid-primary" style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
          <i class="fa fa-refresh"></i> Audiencias Municipios
        </a>
      </div>
      
      <div class="col-xs-12 col-sm-9 text-right">
        <form action="{{ route('tecnico.solicitud.mcipios') }}" method="POST" class="form-inline" style="display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap; justify-content: flex-end;">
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
      <i class="fa fa-map-marker" style="font-size: 18px;"></i>
      <h3>Solicitudes de Audiencias Municipios</h3>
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
      <table id="table9" class="table table-hover table-bordered table-modern" style="width: 100%; margin-bottom: 0;">
        <thead>
          <tr>
            <th>EMAIL</th>
            <th>NOMBRE ENTIDAD</th>
            <th style="width: 110px;">FECHA PROGRAMADA</th>
            <th style="width: 75px;">INICIO</th>
            <th>CIUDAD</th>					     
            <th>RADICADO</th>
            <th style="width: 95px;">F. SOLICITUD</th>
            <th style="width: 70px; text-align: center;">PRIVADA</th>
            <th>DECLARANTE O INDICIADO</th>	
            <th>TELÉFONO</th>
            <th style="width: 100px;">ID CONEXIÓN</th>					     
            <th style="width: 160px;">URL CONEXIÓN</th>	
            <th style="width: 110px; text-align: center;">RESERVA / ACCIÓN</th>
            <th>CÁRCEL</th>
            <th>ENTIDAD</th>
          </tr>
        </thead>
      
        @if(isset($solicitudes) && count($solicitudes) > 0)
          @foreach($solicitudes as $solicitud)
          <tbody data-id="{!!$solicitud->id!!}" class="buscar">
            <tr 
              @if($solicitud->quien_asigno == auth()->user()->id)
                style="background-color: #e8f5e9; border-left: 4px solid #2e7d32;"
              @elseif($solicitud->quien_asigno == null)                 
                style="background-color: #ffffff;"
              @else
                style="background-color: #ffebee; border-left: 4px solid #c62828;"
              @endif>
              
              <td><small>{{$solicitud->email}}</small></td>									
              <td><strong>{{$solicitud->nombre_entidad}}</strong></td>
              <td><span class="badge-pill-solid badge-pill-secondary">{{$solicitud->fecha_prgramada}}</span></td>
              <td>{{$solicitud->hora_inicio}}</td>									
              <td>{{$solicitud->ciudad_destino}}</td>					
              <td><span class="badge-pill-solid badge-pill-primary">{{$solicitud->numero_radicado_proceso}}</span></td>
              <td><small>{{$solicitud->fecha_solicitud}}</small></td>
              <td style="text-align: center;">
                @if($solicitud->audiencia_privada == 1)
                  <span class="badge-pill-solid badge-pill-warning">SI</span>
                @else
                  <span class="badge-pill-solid badge-pill-secondary">NO</span>
                @endif
              </td>
              <td>{{$solicitud->declarante_indiciado}}</td>	
              <td>{{$solicitud->telefono}}</td>

              <form action="{{ route('tecnico.almacenar.solicitud.municipio',$solicitud->id) }}" method="POST">
                @csrf
                @method('PUT')          
                <td>
                  <input type="hidden" name="id_r" value="{{$solicitud->id}}">
                  <input type="text" class="form-control input-sm" id="inputId{{$solicitud->id}}" name="id_conexion" required  
                    @if($solicitud->quien_asigno != auth()->user()->id)
                      disabled="disabled"
                    @endif>
                </td>              
                <td>
                  <input type="text" class="form-control input-sm" id="inputUrl{{$solicitud->id}}" name="url_conexion" required
                    @if($solicitud->quien_asigno != auth()->user()->id)
                      disabled="disabled"
                    @endif>
                </td>      
                <td style="text-align: center;">
                  @if($solicitud->quien_asigno == auth()->user()->id)
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                      <button class="btn btn-sm btn-solid-primary" type="submit" style="font-size: 11px;">
                        <i class="fa fa-save"></i> Guardar
                      </button>                        
              </form>
                      
                      <form action="{{ route('tecnico.soltar.estado.solicitud.municipio',$solicitud->id) }}" method="POST">
                        @csrf
                        @method('PUT')          
                        <button class="btn btn-sm btn-warning" type="submit" style="font-size: 11px;">
                          <i class="fa fa-unlock"></i> Soltar
                        </button>                        
                      </form>
                    </div>
                  @elseif($solicitud->quien_asigno == null)
                    </form>
                    @if($conteReservasTecnico <= 1)
                      <button class="btn btn-sm btn-solid-primary boton-asignar-tecnico-audienciaV" style="width: 100%;">
                        <i class="fa fa-check"></i> Reservar
                      </button>
                    @else
                      <span class="badge-pill-solid badge-pill-danger" style="display: block; font-size: 10px;">Límite alcanzado</span>
                    @endif
                  @else
                    </form>
                    <span class="badge-pill-solid badge-pill-secondary" style="font-size: 10px;">En uso</span>
                  @endif
                </td>  
                <td>
                  @if($solicitud->Detenidos)
                    @foreach($solicitud->Detenidos as $detenido)
                      <small><strong>{{$detenido->ciudad}}:</strong> {{$detenido->nombre_estalecimiento}}</small><br>
                    @endforeach
                  @endif
                </td>
                <td>{{$solicitud->entidad_destino}}</td>
            </tr>	                
          </tbody>
          @endforeach
        @else
          <tbody>
            <tr>
              <td colspan="15" class="text-center" style="padding: 30px; color: #64748b;">
                <i class="fa fa-info-circle" style="font-size: 24px; color: #004182; display: block; margin-bottom: 8px;"></i>
                Actualmente esta sección no cuenta con información disponible para los filtros aplicados.
              </td>
            </tr>
          </tbody>
        @endif
      </table>
    </div>
  </div>
</div>

<form id="form-verificar-disponibilidad" action="{{ route('tecnico.verificar.estado.solicitud',':ESTADO_ID') }}" method="POST">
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