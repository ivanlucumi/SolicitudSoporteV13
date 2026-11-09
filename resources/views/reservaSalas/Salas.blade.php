@extends('layouts.ReservaSalas')

@section('title', 'Salas Disponibles - Administración')

@section('cabecera')
  <span style="font-weight: 700; color: #003162;">
    <i class="fa fa-building" style="color: #004182; margin-right: 6px;"></i>
    SALAS DISPONIBLES &bull; {{ $edificio->nombre_edificio ?? '' }} ({{ $ubicacion->ubicacion_nombre ?? '' }})
  </span>
@endsection

@section('content')

@push('scripts')
<link rel="stylesheet" href="/fullcalendar/fullcalendar/dist/fullcalendar.css">
@endpush

<style>
    .sala-wrapper {
        margin-bottom: 25px;
    }

    .sala-card-modern {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-top: 4px solid #004182;
        border-radius: 10px;
        padding: 22px 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 2px 8px rgba(0, 65, 130, 0.06);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-top-color 0.25s ease;
        text-decoration: none !important;
        position: relative;
        overflow: hidden;
    }

    .sala-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 24px rgba(0, 65, 130, 0.16);
        border-top-color: #002d59;
    }

    .sala-card-icon {
        width: 44px;
        height: 44px;
        background-color: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #004182;
        margin-bottom: 12px;
    }

    .sala-card-title {
        font-size: 17px;
        font-weight: 700;
        color: #003162;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .sala-badge-active {
        display: inline-block;
        background-color: #059669;
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.4px;
        padding: 3px 10px;
        border-radius: 12px;
        margin-bottom: 15px;
    }

    .sala-badge-inactive {
        display: inline-block;
        background-color: #dc2626;
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.4px;
        padding: 3px 10px;
        border-radius: 12px;
        margin-bottom: 15px;
    }

    .sala-stats-row {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 13px;
        color: #475569;
    }

    .sala-stats-badge {
        background-color: #004182;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 12px;
    }

    .sala-action-btn {
        background-color: #004182;
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        padding: 9px 14px;
        border-radius: 6px;
        display: block;
        transition: background-color 0.2s ease;
    }

    .sala-card-modern:hover .sala-action-btn {
        background-color: #002d59;
    }
</style>

<div class="container-fluid" style="padding: 10px 0;">
    <div class="row">
        @forelse($salas as $sala)
            @php
                $visible = !( auth()->user()->id != 2040 && $sala->id == 139);
            @endphp
            @if($visible)
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 sala-wrapper">
                    <a href="{{ route('reservas.salas', $sala->id) }}" class="sala-card-modern">
                        <div>
                            <div class="sala-card-icon">
                                <i class="fa fa-television" aria-hidden="true"></i>
                            </div>

                            <div class="sala-card-title">{{ $sala->sala_nombre }}</div>

                            @if($sala->estado == 0)
                                <div><span class="sala-badge-inactive" title="En esta Sala No Se Puede Realizar Reservas"><i class="fa fa-lock"></i> SALA INACTIVA</span></div>
                            @else
                                <div><span class="sala-badge-active"><i class="fa fa-check-circle"></i> SALA DISPONIBLE</span></div>
                            @endif

                            <div class="sala-stats-row">
                                <span><i class="fa fa-calendar-o"></i> Reservas futuras:</span>
                                <span class="sala-stats-badge">{{ $sala->total_reservas ?? 0 }}</span>
                            </div>
                        </div>

                        <div class="sala-action-btn">
                            Gestionar Sala &nbsp;<i class="fa fa-arrow-right"></i>
                        </div>
                    </a>
                </div>
            @endif
        @empty
            <div class="col-xs-12">
                <div class="alert alert-info" style="background-color: #e0f2fe; border: 1px solid #bae6fd; color: #0369a1; border-radius: 8px;">
                    <i class="fa fa-info-circle fa-lg"></i> No se encontraron salas configuradas para esta ubicación.
                </div>
            </div>
        @endforelse
    </div>
</div>

@endsection
