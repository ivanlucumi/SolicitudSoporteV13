@extends('layouts.usuarios')
@section('title', 'Solicitudes de Usuarios')
@section('cabecera', 'Solicitudes enviadas y sin resolver')

@section('content') 

<div class="usuario-card">
  <div class="usuario-card-header">
    <div style="display: flex; align-items: center; gap: 10px;">
      <i class="fa fa-list-alt" style="font-size: 18px;"></i>
      <h3 style="margin: 0; font-size: 15px; font-weight: 600; color: #ffffff !important;">Solicitudes Enviadas y Sin Resolver</h3>
    </div>
    @php
      $totalSolicitudes = ($solicitudes != 0 && !empty($solicitudes)) ? count($solicitudes) : 0;
    @endphp
    <div>
      <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700; font-size: 12px; padding: 5px 12px;">
        TOTAL: {{ $totalSolicitudes }}
      </span>
    </div>
  </div>

  <div class="usuario-card-body" style="padding: 15px;">
    <div class="table-responsive">
      <table id="table9" class="table table-bordered table-striped table-hover table-modern" style="margin-bottom: 0;">
        <thead>
          <tr>
            <th style="width: 100px;">RADICADO</th>
            <th>PRESENTÓ</th>
            <th>EDIFICIO</th>
            <th>REQUERIMIENTO</th>	
            <th>CATEGORÍA</th>
            <th>ELEMENTO</th>	
            <th>DESCRIPCIÓN</th>
            <th>TÉCNICO</th>
            <th style="width: 120px;">FECHA VISITA</th>
          </tr>
        </thead>
        <tbody class="buscar">
          @if($solicitudes != 0 && count($solicitudes) > 0)
            @foreach($solicitudes as $solicitud)
              <tr>
                <td>
                  <span class="badge-pill-solid badge-pill-primary">{{ $solicitud->radicado }}</span>
                </td>
                <td><strong>{{ $solicitud->nameE }} {{ $solicitud->lastnameE }}</strong></td>
                <td>{{ $solicitud->edificio }}</td>
                <td><span class="badge-pill-solid badge-pill-secondary">{{ $solicitud->nombreRequerimiento }}</span></td>
                <td>{{ $solicitud->descripcioncategoria }}</td>
                <td>{{ $solicitud->elementos }}</td>
                <td>{{ $solicitud->descripcion }}</td>
                <td>{{ $solicitud->name }} {{ $solicitud->lastname }}</td>
                <td>
                  @if($solicitud->fecha_visita)
                    <span class="badge-pill-solid badge-pill-warning">{{ $solicitud->fecha_visita }}</span>
                  @else
                    <span class="text-muted"><small>Por programar</small></span>
                  @endif
                </td>
              </tr>
            @endforeach	   	                
          @else
            <tr>
              <td colspan="9" class="text-center" style="padding: 30px; color: #64748b;">
                <i class="fa fa-info-circle" style="font-size: 24px; color: #004182; display: block; margin-bottom: 8px;"></i>
                No se registran solicitudes pendientes en este momento.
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