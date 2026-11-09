@extends('layouts.tecnicos')
@section('title', 'Solicitudes')
@section('cabecera', 'Solicitudes de Usuarios')

@section('content') 
@include('alerts.success')
@include('alerts.request')

<style>
  .ticket-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    margin-bottom: 24px;
    overflow: hidden;
  }
  .ticket-card-header {
    background-color: #004182;
    color: #ffffff;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .ticket-card-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #ffffff !important;
    letter-spacing: 0.3px;
  }
  .ticket-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 15px;
    padding: 20px;
    background: #ffffff;
  }
  .ticket-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 12px 14px;
  }
  .ticket-item-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: #64748b;
    margin-bottom: 4px;
    letter-spacing: 0.5px;
  }
  .ticket-item-value {
    font-size: 14px;
    font-weight: 600;
    color: #1e293b;
    word-break: break-word;
  }
  .ticket-desc-box {
    padding: 0 20px 20px 20px;
  }
  .ticket-desc-inner {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 14px 16px;
  }
  .ticket-footer {
    padding: 14px 20px;
    background: #ffffff;
    border-top: 1px solid #f1f5f9;
    display: flex;
    justify-content: flex-end;
  }
</style>

@if(isset($solicitudes) && count($solicitudes) > 0)
  @foreach($solicitudes as $solicitud)
  <div class="ticket-card">
    <div class="ticket-card-header">
      <div style="display: flex; align-items: center; gap: 8px;">
        <i class="fa fa-university" style="font-size: 18px;"></i>
        <h3>DESPACHO: {{ strtoupper($solicitud->usuario) }}</h3>
      </div>
      <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700;">
        SOLICITUD ACTIVA
      </span>
    </div>

    <div class="ticket-info-grid">
      <div class="ticket-item">
        <div class="ticket-item-label">Solicitó</div>
        <div class="ticket-item-value">{{ strtoupper($solicitud->nombre) }} {{ strtoupper($solicitud->apellido) }}</div>
      </div>
      <div class="ticket-item">
        <div class="ticket-item-label">Edificio Sede</div>
        <div class="ticket-item-value">{{ strtoupper($solicitud->edificio) }}</div>
      </div>
      <div class="ticket-item">
        <div class="ticket-item-label">Requerimiento</div>
        <div class="ticket-item-value" style="color: #004182;">{{ strtoupper($solicitud->nombrerequerimiento) }}</div>
      </div>
      <div class="ticket-item">
        <div class="ticket-item-label">Categoría</div>
        <div class="ticket-item-value">{{ strtoupper($solicitud->categoria) }}</div>
      </div>
      <div class="ticket-item">
        <div class="ticket-item-label">Elemento</div>
        <div class="ticket-item-value">{{ strtoupper($solicitud->nombreelemento) }}</div>
      </div>
    </div>

    <div class="ticket-desc-box">
      <div class="ticket-desc-inner">
        <div class="ticket-item-label">Descripción de la Falla o Solicitud</div>
        <div class="ticket-item-value" style="font-weight: 400; margin-top: 4px; line-height: 1.5;">
          {{ strtoupper($solicitud->descripcion) }}
        </div>
      </div>
    </div>

    <div class="ticket-footer">
      <a href="{!! url('/administrador/categorias/create')!!}" class="btn-solid-primary" style="display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
        <i class="fa fa-calendar"></i> Asignar Visita Técnica
      </a>
    </div>
  </div>
  @endforeach
@else
  <div class="ticket-card" style="padding: 40px; text-align: center; color: #64748b;">
    <i class="fa fa-check-circle" style="font-size: 36px; color: #004182; display: block; margin-bottom: 12px;"></i>
    <h4 style="color: #1e293b; font-weight: 600;">No hay solicitudes pendientes de asignación</h4>
    <p>Todas las solicitudes han sido tramitadas o no se registran peticiones en este momento.</p>
  </div>
@endif

@endsection
