@extends('layouts.usuarios')
@section('title', 'Solicitudes de Usuarios')
@section('cabecera', 'Audiencias Virtuales Agendadas')

@section('content') 

<div class="usuario-card" style="margin-bottom: 20px;">
  <div class="usuario-card-body" style="padding: 16px;">
    <div class="row" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 15px;">
      
      <div class="col-xs-12 col-sm-4">
        <a href="{!! url('/usuarios/audiencias')!!}" class="btn-solid-primary" style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
          <i class="fa fa-calendar-check-o"></i> Audiencias Hoy
        </a>
      </div>
      
      <div class="col-xs-12 col-sm-8 text-right">
        <form action="{{ route('solicitud.filtro') }}" method="POST" class="form-inline" style="display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap; justify-content: flex-end;">
          @csrf
          <div class="form-group" style="margin-bottom: 0;">
            <input class="form-control @error('fecha') is-invalid @enderror" placeholder="Buscar por fecha" autocomplete="off" type="date" name="fecha" id="fecha" value="{{ old('fecha') }}" style="width: auto;">
          </div>
          <div class="form-group" style="margin-bottom: 0;">
            <input class="form-control @error('radicado') is-invalid @enderror" placeholder="Buscar por radicado" autocomplete="off" type="number" name="radicado" id="radicado" value="{{ old('radicado') }}" style="width: 180px;">
          </div>
          <button class="btn btn-solid-primary" type="submit" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa fa-search"></i> Buscar
          </button>
        </form>
      </div>

    </div>
  </div>
</div>

<div class="usuario-card">
  <div class="usuario-card-header">
    <div style="display: flex; align-items: center; gap: 10px;">
      <i class="fa fa-calendar" style="font-size: 18px;"></i>
      <h3 style="margin: 0; font-size: 15px; font-weight: 600; color: #ffffff !important;">Listado de Audiencias Virtuales</h3>
    </div>
    @php
      $totalAudiencias = ($solicitudesAudiencia != null) ? count($solicitudesAudiencia) : 0;
    @endphp
    <div>
      <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700; font-size: 12px; padding: 5px 12px;">
        TOTAL: {{ $totalAudiencias }}
      </span>
    </div>
  </div>

  <div class="usuario-card-body" style="padding: 15px;">
    <div class="table-responsive">
      <table id="table9" class="table table-bordered table-striped table-hover table-modern" style="margin-bottom: 0;">
        <thead>
          <tr>
            <th style="width: 110px;">FECHA</th>
            <th style="width: 100px;">HORA INICIO</th>
            <th>NÚMERO RADICADO</th>	
            <th>DECLARANTE O INDICIADO</th>
            <th style="width: 90px;">ID</th>	
            <th>URL</th>
            <th style="width: 90px; text-align: center;">INICIAR</th>
            <th style="width: 90px; text-align: center;">ACCIÓN</th>
          </tr>
        </thead>
        <tbody class="buscar">
          @if($solicitudesAudiencia != null && count($solicitudesAudiencia) > 0)
            @foreach($solicitudesAudiencia as $solicitud)
              <tr>
                <td>
                  <span class="badge-pill-solid badge-pill-secondary">{{ $solicitud->fecha_prgramada }}</span>
                </td>
                <td><strong>{{ $solicitud->hora_inicio }}</strong></td>
                <td>
                  <span class="badge-pill-solid badge-pill-primary">{{ $solicitud->numero_radicado_proceso }}</span>
                </td>
                <td>{{ $solicitud->declarante_indiciado }}</td>
                <td><code>{{ $solicitud->id_conexion }}</code></td>
                <td style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                  @if($solicitud->enlace)
                    <a href="{{ $solicitud->enlace }}" target="_blank" title="{{ $solicitud->enlace }}" style="color: #004182;">
                      {{ $solicitud->enlace }}
                    </a>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td style="text-align: center;">
                  @if($solicitud->enlace != null)
                    <a class="badge-pill-solid badge-pill-success" href="{!! $solicitud->enlace !!}" target="_blank" style="text-decoration: none; padding: 6px 12px;">
                      <i class="fa fa-play" style="margin-right: 4px;"></i> Iniciar
                    </a>
                  @else
                    <span class="text-muted"><small>Pendiente</small></span>
                  @endif
                </td>
                <td style="text-align: center;">
                  @if($solicitud->enlace == null)
                    <form action="{{ route('solicitud.audiencia.eliminar', $solicitud->id) }}" method="POST" onsubmit="return confirm('¿Está seguro de eliminar esta solicitud de audiencia?');">
                      @csrf
                      @method('DELETE')
                      <button class="badge-pill-solid badge-pill-danger" style="border: none; cursor: pointer; padding: 6px 12px;" title="Eliminar Solicitud" type="submit">
                        <i class="fa fa-trash"></i> Eliminar
                      </button>
                    </form>
                  @else
                    <span class="badge-pill-solid badge-pill-secondary">Asignada</span>
                  @endif
                </td>
              </tr>
            @endforeach	  
          @else
            <tr>
              <td colspan="8" class="text-center" style="padding: 30px; color: #64748b;">
                <i class="fa fa-info-circle" style="font-size: 24px; color: #004182; display: block; margin-bottom: 8px;"></i>
                No se encontraron audiencias programadas con los criterios seleccionados.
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
<script src="/js/indexUsuarios.js"></script>         

@endsection