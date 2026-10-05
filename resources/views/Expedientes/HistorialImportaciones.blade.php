@extends('layouts.expedientes')
@section('title', 'Historial de Importaciones')
@section('cabecera', 'Historial de Importaciones')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Estado de Importaciones de Expedientes</h3>
                    <div class="box-tools pull-right">
                        <button onclick="window.location.reload();" class="btn btn-sm btn-info"><i class="fa fa-refresh"></i> Actualizar</button>
                        <a href="{{ route('expediente.registrar.expediente') }}" class="btn btn-sm btn-default">Volver a Expedientes</a>
                    </div>
                </div>
                <div class="box-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead style="background-color: #004182; color: #fff;">
                            <tr>
                                <th>#</th>
                                <th>Archivo</th>
                                <th>Usuario</th>
                                <th>Estado</th>
                                <th>Progreso</th>
                                <th>Insertados</th>
                                <th>Omitidos / Errores</th>
                                <th>Fecha</th>
                                <th>Reporte</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($importaciones as $import)
                            <tr>
                                <td>{{ $import->id }}</td>
                                <td>{{ $import->nombre_archivo }}</td>
                                <td>{{ $import->user ? $import->user->name . ' ' . $import->user->lastname : 'Sistema' }}</td>
                                <td>
                                    @if($import->estado == 'PENDIENTE')
                                        <span class="label label-warning">PENDIENTE</span>
                                    @elseif($import->estado == 'PROCESANDO')
                                        <span class="label label-info"><i class="fa fa-spinner fa-spin"></i> PROCESANDO</span>
                                    @elseif($import->estado == 'COMPLETADO')
                                        <span class="label label-success">COMPLETADO</span>
                                    @else
                                        <span class="label label-danger">ERROR</span><br>
                                        <small style="color:red">{{ $import->mensaje_error }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($import->total_filas > 0)
                                        @php
                                            $procesados = $import->insertados + $import->omitidos + $import->fallas;
                                            $porcentaje = ($procesados / $import->total_filas) * 100;
                                        @endphp
                                        <div class="progress progress-sm active" style="margin-bottom: 2px;">
                                            <div class="progress-bar progress-bar-success progress-bar-striped" role="progressbar" aria-valuenow="{{$porcentaje}}" aria-valuemin="0" aria-valuemax="100" style="width: {{$porcentaje}}%">
                                                <span class="sr-only">{{ number_format($porcentaje, 1) }}% Completado</span>
                                            </div>
                                        </div>
                                        <small>{{ $procesados }} de {{ $import->total_filas }} filas</small>
                                    @else
                                        <small>Calculando...</small>
                                    @endif
                                </td>
                                <td><span class="badge bg-green">{{ $import->insertados }}</span></td>
                                <td>
                                    <span class="badge bg-yellow" title="Duplicados">{{ $import->omitidos }}</span> / 
                                    <span class="badge bg-red" title="Fallas">{{ $import->fallas }}</span>
                                </td>
                                <td>{{ $import->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    @if($import->estado == 'COMPLETADO' && $import->ruta_reporte)
                                        <a href="{{ asset($import->ruta_reporte) }}" target="_blank" download class="btn btn-xs btn-primary"><i class="fa fa-download"></i> Descargar TXT</a>
                                    @elseif($import->estado == 'PROCESANDO')
                                        <small class="text-muted">Procesando...</small>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">No hay importaciones registradas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="box-footer clearfix">
                    {{ $importaciones->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@if($importaciones->where('estado', 'PROCESANDO')->count() > 0)
<script>
    // Recargar automáticamente cada 5 segundos si hay algo en progreso
    setTimeout(function() {
        window.location.reload();
    }, 5000);
</script>
@endif
@endsection
