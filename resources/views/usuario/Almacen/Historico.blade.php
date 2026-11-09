@extends('layouts.usuarios')

@section('title', 'Histórico Solicitudes - Almacén')
@section('cabecera', 'HISTÓRICO DE SOLICITUDES A ALMACÉN')

@section('content') 

<div class="card-almacen-solid" style="background: #ffffff; border: 1px solid #cbd5e1; border-top: 4px solid #004182; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-bottom: 25px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
        <h4 style="margin: 0; font-weight: 700; color: #004182;">
            <i class="fa fa-history"></i> Historial de Insumos Tramitados para su Despacho
        </h4>
        <a href="{{ route('usuario.elementos.almacen') }}" class="btn btn-primary btn-sm" style="background-color: #004182; border-color: #004182; font-weight: 600; border-radius: 6px;">
            <i class="fa fa-arrow-left"></i> Volver a Pedir Elementos
        </a>
    </div>

    <div class="table-responsive">
        <table id="table9" class="table table-hover table-striped table-bordered" style="vertical-align: middle; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden;">
            <thead style="background-color: #004182; color: #ffffff;">
                <tr>
                    <th style="padding: 12px; border: none;">ELEMENTO / INSUMO</th>
                    <th style="width: 140px; text-align: center; padding: 12px; border: none;">SOLICITADO</th>
                    <th style="width: 130px; padding: 12px; border: none;">FECHA SOLICITUD</th>
                    <th style="padding: 12px; border: none;">OBSERVACIONES</th>
                    <th style="width: 140px; text-align: center; padding: 12px; border: none;">ENTREGADO</th>
                    <th style="width: 130px; padding: 12px; border: none;">FECHA RESPUESTA</th>
                </tr>
            </thead>
            @if(!empty($Solicitudes) && count($Solicitudes) > 0)
                <tbody class="buscar">
                    @foreach($Solicitudes as $solicitud)
                        <tr>
                            <td style="vertical-align: middle; font-weight: 600; color: #1e293b;">
                                {{ $solicitud->elemento }}
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                <span class="badge" style="background-color: #004182; padding: 5px 10px; font-size: 12.5px;">{{ $solicitud->cantidad }}</span>
                            </td>
                            <td style="vertical-align: middle; font-size: 13px; color: #64748b;">
                                <i class="fa fa-calendar"></i> {{ $solicitud->fecha_solicitud }}
                            </td>
                            <td style="vertical-align: middle; font-size: 13px; color: #475569;">
                                {{ $solicitud->observaciones ?: 'Sin observaciones' }}
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                @if(!is_null($solicitud->cantidad_entregada))
                                    <span class="badge" style="background-color: #059669; padding: 5px 10px; font-size: 12.5px;">{{ $solicitud->cantidad_entregada }}</span>
                                @else
                                    <span class="text-muted">Pendiente</span>
                                @endif
                            </td>
                            <td style="vertical-align: middle; font-size: 13px; color: #059669; font-weight: 600;">
                                @if($solicitud->fecha_respuesta)
                                    <i class="fa fa-check-circle"></i> {{ $solicitud->fecha_respuesta }}
                                @else
                                    <span class="text-muted">En trámite</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            @else
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 30px; color: #64748b;">
                            <i class="fa fa-inbox fa-2x" style="display: block; margin-bottom: 8px; color: #94a3b8;"></i>
                            No registra solicitudes históricas formalizadas en el sistema.
                        </td>
                    </tr>
                </tbody>
            @endif
        </table>
    </div>
</div>

@endsection
