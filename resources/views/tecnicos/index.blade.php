@extends('layouts.tecnicos')
@section('title', 'Solicitudes Presentadas')
@section('cabecera', 'Solicitudes sin Asignar')

@section('content') 

<div class="ticket-card" style="padding: 40px 20px; text-align: center; color: #64748b; background: #ffffff; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
  <i class="fa fa-inbox" style="font-size: 42px; color: #004182; display: block; margin-bottom: 15px;"></i>
  <h3 style="color: #004182; font-weight: 600; margin-top: 0; margin-bottom: 10px;">Panel de Solicitudes Técnicas</h3>
  <p style="font-size: 14px; max-width: 600px; margin: 0 auto 20px auto; color: #475569;">
    Consulte y gestione las solicitudes de soporte técnico, asignaciones y agendamiento de audiencias desde las opciones del menú lateral.
  </p>
  <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
    <a href="{{ route('tecnico.solicitud.porfecha') }}" class="btn-solid-primary" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
      <i class="fa fa-calendar-check-o"></i> Audiencias Virtuales Hoy
    </a>
    <a href="{{ route('tecnico.audiencias.listado.ip') }}" class="btn-solid-primary" style="background-color: #475569; border-color: #475569; display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
      <i class="fa fa-laptop"></i> Listado de IPs
    </a>
  </div>
</div>

@endsection