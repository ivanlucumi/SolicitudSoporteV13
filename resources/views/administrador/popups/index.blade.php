@extends('layouts.admin')

@section('title', 'Notificaciones Pop-up Raíz')
@section('cabecera', 'Gestión de Notificaciones Pop-up (Ruta Raíz)')

@section('content')
@include('alerts.success')
@include('alerts.request')

@if(session('message'))
    <div class="alert alert-success alert-dismissible" role="alert" style="border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <i class="fa fa-check-circle"></i> {{ session('message') }}
    </div>
@endif

<style>
    .card-popup-admin {
        background: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        padding: 22px;
        margin-bottom: 25px;
        border-top: 4px solid #004182;
    }
    .status-pill {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .status-pill-active {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }
    .status-pill-inactive {
        background-color: #f1f5f9;
        color: #64748b;
        border: 1px solid #cbd5e1;
    }
    .popup-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }
    .btn-action-custom {
        margin: 2px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 12px;
    }
    .banner-active-box {
        background: #f8fafc;
        border-left: 4px solid #28a745;
        padding: 14px 18px;
        border-radius: 4px;
        margin-bottom: 20px;
    }
</style>

<div class="card-popup-admin">
    <div class="row" style="margin-bottom: 20px; align-items: center;">
        <div class="col-md-7 col-xs-12">
            <h4 style="margin: 0; font-weight: 700; color: #004182;">
                <i class="fa fa-bullhorn text-warning"></i> Notificaciones y Pop-ups de Inicio
            </h4>
            <p style="margin: 5px 0 0; color: #64748b; font-size: 13px;">
                Permite emitir comunicados, alertas, directrices con imagen, documento y enlace directo a todos los visitantes que ingresen a la página principal (<code>/</code>).
            </p>
        </div>
        <div class="col-md-5 col-xs-12 text-right">
            <a href="{{ route('admin.popups.create') }}" class="btn btn-primary" style="background-color: #004182; border-color: #004182; font-weight: 600; border-radius: 6px; padding: 8px 16px;">
                <i class="fa fa-plus-circle"></i> Nueva Notificación Pop-up
            </a>
        </div>
    </div>

    @if($popupActivo)
        <div class="banner-active-box">
            <div class="row">
                <div class="col-sm-9">
                    <span class="status-pill status-pill-active" style="margin-bottom: 6px;">
                        <i class="fa fa-dot-circle-o"></i> POP-UP ACTIVO ACTUALMENTE EN RUTA RAÍZ
                    </span>
                    <h5 style="margin: 6px 0 4px; font-weight: 700; color: #1e293b;">
                        {{ $popupActivo->titulo }}
                    </h5>
                    <p style="margin: 0; color: #475569; font-size: 13px;">
                        {{ \Illuminate\Support\Str::limit($popupActivo->contenido, 140) }}
                    </p>
                    <div style="margin-top: 8px; font-size: 12px; color: #64748b;">
                        @if($popupActivo->imagen)
                            <span style="margin-right: 15px;"><i class="fa fa-picture-o text-primary"></i> Con Imagen</span>
                        @endif
                        @if($popupActivo->documento)
                            <span style="margin-right: 15px;"><i class="fa fa-file-pdf-o text-danger"></i> Adjunto: {{ $popupActivo->documento_nombre_original ?? 'Documento' }}</span>
                        @endif
                        @if($popupActivo->url_enlace)
                            <span style="margin-right: 15px;"><i class="fa fa-external-link text-info"></i> Enlace: {{ $popupActivo->url_enlace }}</span>
                        @endif
                        <span><i class="fa fa-clock-o"></i> Frecuencia: {{ $popupActivo->mostrar_una_vez ? '1 vez por navegador (con cookie/almacenamiento)' : 'En cada visita' }}</span>
                    </div>
                </div>
                <div class="col-sm-4 text-right" style="padding-top: 15px;">
                    <form action="{{ route('admin.popups.reenviar', $popupActivo->id) }}" method="POST" style="display: inline-block; margin-right: 5px;" onsubmit="return confirm('¿Desea reenviar este comunicado a TODOS los usuarios en todas las rutas? Se mostrará nuevamente aunque ya lo hayan cerrado.');">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm" style="font-weight: 700; border-radius: 4px; background-color: #004182; border-color: #004182; color: #ffffff;" title="Reenviar a todos">
                            <i class="fa fa-paper-plane"></i> Reenviar (#{{ $popupActivo->version_envio ?? 1 }})
                        </button>
                    </form>
                    <form action="{{ route('admin.popups.toggle', $popupActivo->id) }}" method="POST" style="display: inline-block; margin-right: 5px;">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-sm" style="font-weight: 600; border-radius: 4px;">
                            <i class="fa fa-power-off"></i> Desactivar
                        </button>
                    </form>
                    <a href="{{ route('admin.popups.edit', $popupActivo->id) }}" class="btn btn-default btn-sm" style="font-weight: 600; border-radius: 4px;">
                        <i class="fa fa-pencil"></i> Editar
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info" style="border-radius: 4px; background-color: #f0f9ff; border-color: #bae6fd; color: #0369a1;">
            <i class="fa fa-info-circle"></i> <strong>No hay ningún pop-up activo en este momento.</strong> La página principal no desplegará ningún aviso emergente. Puede crear uno nuevo o activar alguno del historial a continuación.
        </div>
    @endif

    <div class="table-responsive" style="margin-top: 15px;">
        <table class="table table-bordered table-hover" style="vertical-align: middle;">
            <thead style="background-color: #f1f5f9; color: #1e293b; font-size: 13px;">
                <tr>
                    <th style="width: 50px; text-align: center;">ID</th>
                    <th style="width: 75px; text-align: center;">Imagen</th>
                    <th>Título & Contenido</th>
                    <th style="width: 140px; text-align: center;">Archivos / Links</th>
                    <th style="width: 120px; text-align: center;">Estado</th>
                    <th style="width: 150px; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody style="font-size: 13px;">
                @forelse($popups as $p)
                    <tr style="{{ $p->activo ? 'background-color: #f0fdf4;' : '' }}">
                        <td style="text-align: center; font-weight: 600; color: #64748b;">
                            {{ $p->id }}
                        </td>
                        <td style="text-align: center;">
                            @if($p->imagen && $p->url_imagen)
                                <a href="{{ $p->url_imagen }}" target="_blank" title="Ver imagen completa">
                                    <img src="{{ $p->url_imagen }}" alt="Thumb" class="popup-thumb">
                                </a>
                            @else
                                <div style="width: 60px; height: 60px; background: #f1f5f9; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; color: #94a3b8; border: 1px solid #e2e8f0;">
                                    <i class="fa fa-file-text-o fa-2x"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong style="color: #0f172a; font-size: 14px;">{{ $p->titulo }}</strong>
                            <div style="color: #475569; margin-top: 4px;">
                                {{ \Illuminate\Support\Str::limit($p->contenido, 180) }}
                            </div>
                            <div style="margin-top: 6px; font-size: 11px; color: #94a3b8;">
                                <i class="fa fa-calendar"></i> Creado: {{ $p->created_at ? $p->created_at->format('d/m/Y H:i') : 'N/A' }}
                                &nbsp;|&nbsp;
                                <i class="fa fa-refresh"></i> {{ $p->mostrar_una_vez ? '1 vez por usuario' : 'Siempre visible' }}
                            </div>
                        </td>
                        <td style="text-align: center;">
                            @if($p->documento && $p->url_documento)
                                <a href="{{ $p->url_documento }}" target="_blank" class="btn btn-default btn-xs" style="margin-bottom: 4px; display: block; border-color: #cbd5e1;" title="{{ $p->documento_nombre_original }}">
                                    <i class="fa fa-download text-danger"></i> Adjunto
                                </a>
                            @endif
                            @if($p->url_enlace)
                                <a href="{{ $p->url_enlace }}" target="_blank" class="btn btn-default btn-xs" style="display: block; border-color: #cbd5e1;" title="{{ $p->url_enlace }}">
                                    <i class="fa fa-link text-info"></i> {{ $p->url_texto_boton ?: 'Enlace' }}
                                </a>
                            @endif
                            @if(!$p->documento && !$p->url_enlace)
                                <span style="color: #94a3b8; font-size: 12px;">Sin adjuntos</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if($p->activo)
                                <span class="status-pill status-pill-active">ACTIVO</span>
                            @else
                                <span class="status-pill status-pill-inactive">INACTIVO</span>
                            @endif
                            <form action="{{ route('admin.popups.toggle', $p->id) }}" method="POST" style="margin-top: 6px;">
                                @csrf
                                <button type="submit" class="btn btn-xs {{ $p->activo ? 'btn-default text-danger' : 'btn-success' }}" style="font-weight: 600;">
                                    <i class="fa {{ $p->activo ? 'fa-stop-circle' : 'fa-play-circle' }}"></i>
                                    {{ $p->activo ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('admin.popups.reenviar', $p->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Reenviar esta notificación a todos los usuarios en todas las rutas? Se incrementará el número de envío a #{{ ($p->version_envio ?? 1) + 1 }}.');">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-xs btn-action-custom" title="Reenviar a todos los usuarios">
                                    <i class="fa fa-paper-plane"></i> Reenviar (#{{ $p->version_envio ?? 1 }})
                                </button>
                            </form>
                            <a href="{{ route('admin.popups.edit', $p->id) }}" class="btn btn-info btn-xs btn-action-custom" title="Editar">
                                <i class="fa fa-pencil"></i> Editar
                            </a>
                            <form action="{{ route('admin.popups.destroy', $p->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Está seguro de eliminar esta notificación pop-up?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs btn-action-custom" title="Eliminar">
                                    <i class="fa fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 30px; color: #64748b;">
                            <i class="fa fa-bell-slash-o fa-3x" style="color: #cbd5e1; margin-bottom: 10px; display: block;"></i>
                            No hay notificaciones pop-up registradas. Haga clic en <strong>"Nueva Notificación Pop-up"</strong> para crear la primera.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="row" style="margin-top: 15px;">
        <div class="col-sm-12 text-center">
            {{ $popups->links() }}
        </div>
    </div>
</div>
@endsection

