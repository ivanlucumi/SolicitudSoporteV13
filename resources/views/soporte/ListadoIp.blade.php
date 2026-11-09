@extends('layouts.soporte')
@if( auth()->user()->rol == 1)	
 @section('title', 'Listado de IPS admin')
@else
 @section('title', 'Listado de IP tecnico')
@endif
<!--ponerle titulo a la paginga-->

@section('cabecera', 'IP Usadas')

@section('content') 
<link rel="stylesheet" href="/js/exportTabla/css/tableexport.css">

<style>
  .coordinador-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    margin-bottom: 24px;
    overflow: hidden;
  }
  .coordinador-card-header {
    background-color: #004182;
    color: #ffffff;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .coordinador-card-header h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    color: #ffffff !important;
  }
  .coordinador-card-body {
    padding: 20px;
    background: #ffffff;
  }
  .form-control-modern {
    height: 38px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    font-size: 13px;
    padding: 6px 12px;
    width: 100%;
  }
</style>

<div class="container-fluid" style="padding-left: 0; padding-right: 0;">
    
    <!-- CARD: REGISTRO DE NUEVA IP -->
    <div class="coordinador-card">
        <div class="coordinador-card-header">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa fa-plus-circle" style="font-size: 18px;"></i>
                <h3>Registrar Nueva Asignación de IP</h3>
            </div>
            <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700; font-size: 11px;">MÓDULO TÉCNICO</span>
        </div>
        <div class="coordinador-card-body">
            <form action="{{ route('tecnico.soporte.registro_ip.save') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
                        <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Municipio:</label>
                        <select class="form-control select2 @error('municipio') is-invalid @enderror" name="municipio" id="municipio" style="width: 100%;">
                            <option value="">Seleccione Municipio</option>
                            @foreach($municipios as $key => $value)
                                <option value="{{ $key }}" @selected(old('municipio') == $key)>{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('municipio')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
                        <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Sede:</label>
                        <select class="form-control select2 @error('sede') is-invalid @enderror" name="sede" id="sede" style="width: 100%;">
                            <option value="">Seleccione Sede</option>
                            @foreach($sedes as $key => $value)
                                <option value="{{ $key }}" @selected(old('sede') == $key)>{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('sede')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
                        <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Despacho:</label>
                        <select class="form-control select2" name="despacho" required style="width: 100%;">
                            <option value="">Seleccione Despacho</option>
                            <option value="OTRO">OTRO</option>
                            @foreach($despachos as $despacho)
                                <option value="{{$despacho->nombreDespacho}}">{{$despacho->nombreDespacho}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
                        <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Oficina:</label>
                        <input class="form-control form-control-modern @error('oficina') is-invalid @enderror" placeholder="Ej: Sala 1, Juzgado 3" autocomplete="off" type="text" name="oficina" id="oficina" value="{{ old('oficina') }}">
                        @error('oficina')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
                        <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Tipo de Equipo:</label>
                        <select class="form-control select2 @error('tipo_equipo') is-invalid @enderror" name="tipo_equipo" id="tipo_equipo" style="width: 100%;">
                            <option value="">Seleccione Tipo Equipo</option>
                            @foreach($equipos as $key => $value)
                                <option value="{{ $key }}" @selected(old('tipo_equipo') == $key)>{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('tipo_equipo')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
                        <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Dirección IP:</label>
                        <input class="form-control form-control-modern @error('ip') is-invalid @enderror" placeholder="Ej: 192.168.1.100" autocomplete="off" id="ip" type="text" name="ip" value="{{ old('ip') }}">
                        @error('ip')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 col-sm-6" style="margin-bottom: 15px;">
                        <label style="font-size: 12px; font-weight: 600; color: #475569; display: block;">Nombre de Equipo:</label>
                        <input class="form-control form-control-modern @error('nombre_equipo') is-invalid @enderror" placeholder="Ej: PC-SALA-01" autocomplete="off" type="text" name="nombre_equipo" id="nombre_equipo" value="{{ old('nombre_equipo') }}">
                        @error('nombre_equipo')
                            <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 col-sm-6" style="margin-bottom: 15px; display: flex; align-items: flex-end;">
                        <button class="btn btn-solid-primary" type="submit" style="width: 100%; height: 38px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fa fa-save"></i> Registrar IP
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- CARD: FILTROS Y CONSULTAS -->
    <div class="coordinador-card" style="margin-bottom: 24px;">
        <div class="coordinador-card-header">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa fa-search" style="font-size: 18px;"></i>
                <h3>Consultar Direcciones IP Registradas</h3>
            </div>
        </div>
        <div class="coordinador-card-body">
            <div class="row">
                <div class="col-md-7 col-xs-12" style="border-right: 1px solid #e2e8f0; padding-right: 25px; margin-bottom: 15px;">
                    <form action="{{ route('tecnico.soporte.listado') }}" method="POST">
                        @csrf
                        <label style="font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 8px; display: block;">
                            <i class="fa fa-map-marker" style="color: #004182;"></i> Filtrar por Ubicación:
                        </label>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 140px;">
                                <select class="form-control select2 @error('municipio') is-invalid @enderror" name="municipio" id="municipio_consulta" style="width: 100%;">
                                    <option value="">Seleccione Municipio</option>
                                    @foreach($municipios as $key => $value)
                                        <option value="{{ $key }}" @selected(old('municipio') == $key)>{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div style="flex: 1; min-width: 140px;">
                                <select class="form-control select2 @error('sede') is-invalid @enderror" name="sede" id="sede_consulta" style="width: 100%;">
                                    <option value="">Seleccione Sede</option>
                                    @foreach($sedes as $key => $value)
                                        <option value="{{ $key }}" @selected(old('sede') == $key)>{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="hidden" name="ip" id="ip" value="{{ '' }}">
                            <button class="btn btn-solid-primary" type="submit" style="display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa fa-filter"></i> Consultar
                            </button>
                        </div>
                    </form>
                </div>

                <div class="col-md-5 col-xs-12" style="padding-left: 25px; margin-bottom: 15px;">
                    <form action="{{ route('tecnico.soporte.listado') }}" method="POST">
                        @csrf
                        <label for="fecha" style="font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 8px; display: block;">
                            <i class="fa fa-laptop" style="color: #004182;"></i> Buscar directamente por IP:
                        </label>
                        <div style="display: flex; gap: 10px;">
                            <input class="form-control form-control-modern @error('ip') is-invalid @enderror" placeholder="Ej: 192.168.1.50" autocomplete="off" id="ip" type="text" name="ip" value="{{ old('ip') }}">
                            <button class="btn btn-solid-primary" type="submit" style="display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;">
                                <i class="fa fa-search"></i> Buscar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @php
        $allowedIds = ['1952', '1958', '1971', '1972','1990','2023','141','1981'];
        $totalIps = !empty($listado) ? count($listado) : 0;
    @endphp

    <!-- CARD: LISTADO DE IPS -->
    <div class="coordinador-card">
        <div class="coordinador-card-header">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fa fa-list" style="font-size: 18px;"></i>
                <h3>Listado de Direcciones IP Registradas</h3>
            </div>
            <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700; font-size: 12px; padding: 5px 12px;">
                TOTAL: {{ $totalIps }}
            </span>
        </div>
        <div class="coordinador-card-body" style="padding: 15px;">
            <div class="table-responsive">
                <table id="table9" class="table table-bordered table-striped table-hover table-modern" style="width: 100%; margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th>MUNICIPIO</th>
                            <th>SEDE</th>
                            <th>DESPACHO</th>
                            <th>OFICINA</th>
                            <th>TIPO EQUIPO</th>
                            <th>NOMBRE EQUIPO</th>	
                            <th>IP</th>
                            <th>REGISTRADO POR</th>
                            @if( auth()->user()->tipo_rol =="COORDINADOR"|| in_array( auth()->user()->id, $allowedIds))
                                <th style="width: 90px; text-align: center;">ACCIONES</th>
                            @endif 
                        </tr>
                    </thead>
                    @if(!empty($listado) && count($listado) > 0)
                        @foreach($listado as $listad)
                            <tbody data-id="{!!$listad->id!!}" class="buscar">
                                <tr>
                                    <td>{{$listad->municipio}}</td>
                                    <td>{{$listad->sede}}</td>
                                    <td><strong>{{$listad->despacho}}</strong></td>
                                    <td>{{$listad->oficina}}</td>
                                    <td><span class="badge-pill-solid badge-pill-secondary">{{$listad->tipo_equipo}}</span></td>
                                    <td>{{$listad->nombre_equipo}}</td>
                                    <td><code style="font-size: 13px; font-weight: 600; color: #004182;">{{$listad->ip}}</code></td>
                                    <td><small>{{$listad->usuario_creador}}</small></td>
                                    @if( auth()->user()->tipo_rol =="COORDINADOR" || in_array( auth()->user()->id, $allowedIds) )
                                        <td style="text-align: center;">
                                            <a href="{{ route('tecnico.soporte.editar.registro.ip', $listad->id) }}" class="btn btn-xs btn-solid-primary" title="Editar Registro" style="padding: 4px 8px;">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a class="btn btn-xs btn-danger eliminarRegistro" title="Eliminar Registro" style="padding: 4px 8px; cursor: pointer;">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    @endif
                                </tr>
                            </tbody>
                        @endforeach
                    @else
                        <tbody>
                            <tr>
                                <td colspan="{{ (auth()->user()->tipo_rol =='COORDINADOR' || in_array(auth()->user()->id, $allowedIds)) ? '9' : '8' }}" class="text-center" style="padding: 30px; color: #64748b;">
                                    <i class="fa fa-info-circle" style="font-size: 24px; color: #004182; display: block; margin-bottom: 8px;"></i>
                                    No hay registro de IPs disponibles para los criterios seleccionados.
                                </td>
                            </tr>
                        </tbody>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
			 

 <form id="form-eliminar-Ip" action="{{ route('tecnico.soporte.eliminar.ip',':IP_ID') }}" method="POST">
    @csrf
    @method('DELETE')
    </form>

<!-- Select2 -->
<script src="/bower_components/select2/dist/js/select2.full.min.js"></script>
  


<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/registroIp.js"></script> 

<script>
 $(function () {            
        
                
                /* setting time */
                $("#timepicker").datetimepicker({
                    format : "HH:mm"
                });
                /* setting time */
                $("#timepicker2").datetimepicker({
                    format : "HH:mm"
                });
                
                 //Initialize Select2 Elements
                $('.select2').select2()
            
                //Initialize Select2 Elements
                $('.select2bs4').select2({
                  theme: 'bootstrap4'
                })
                
              
                
            }); 
            

   $(document).ready(function() {
    $.ajaxSetup({
            headers: {'X-CSRF-Token': $('meta[name=_token]').attr('content')}
        });
        
       //BORRRAR DATOS DE PDF
        $('.eliminarRegistro').click(function(e) {       
               e.preventDefault();
        
               var row = $(this).parents('tbody')
               
               //alert(row)
               var id = row.data('id');
               var form = $('#form-eliminar-Ip');
               var url = form.attr('action').replace(':IP_ID', id);
               var data = form.serialize();
             
             //alert();
               row.fadeOut();
              $.post(url, data, function(result){
                  
                  $("#msj-eliminacion").html("<ul>" + result + "</ul>").fadeIn();
                
                
               });
        
             });
  });            

</script>

<script src="/js/exportTabla/jquery-1.12.4.min.j"></script>
<script src="/js/exportTabla/FileSaver.min.js"></script>
<script src="/js/exportTabla/Blob.min.js"></script>
<script src="/js/exportTabla/xls.core.min.js"></script>
<script src="/js/exportTabla/js/tableexport.js"></script>

<script>
$("table").tableExport({
	formats: ["xlsx"], //Tipo de archivos a exportar ("xlsx","txt", "csv", "xls")
	position: 'top',  // Posicion que se muestran los botones puedes ser: (top, bottom)
	bootstrap: true,//Usar lo estilos de css de bootstrap para los botones (true, false)
	fileName: "Inventario Digitalizacion",    //Nombre del archivo 
});

</script>
  
@endsection