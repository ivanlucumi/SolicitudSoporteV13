@extends('layouts.expedientes')
<!--ponerle titulo a la paginga-->
@section('title', 'Historico Expedientes En Prestamo')
@section('cabecera', 'Historico Expedientes en Prestamo')



@section('content')

<div class="container-fluid">

<div class="row">
    <div class="" style="text-align: center">
        <nav class="navbar navbar-light bg-light">
          <form action="{{ route('expediente.historial.prestamo') }}" method="GET" class="form-inline">
            <input class="form-control mr-sm-2 shadow @error('radicado') is-invalid @enderror" placeholder="Buscar por radicado/NI" autocomplete="off" aria-label="Search" type="text" name="radicado" id="radicado" value="{{ request('radicado') }}">
            <input class="form-control mr-sm-2 shadow" placeholder="Buscar demandante/demandado" autocomplete="off" aria-label="Search" type="text" name="nombre" id="nombre" value="{{ request('nombre') }}">
            <label class="mr-2 ml-2">Desde:</label>
            <input class="form-control mr-sm-2 shadow" type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}">
            <label class="mr-2">Hasta:</label>
            <input class="form-control mr-sm-2 shadow" type="date" name="fecha_fin" value="{{ request('fecha_fin') }}">
            
            <button class="btn btn-warning my-2 my-sm-0 shadow" type="submit">BUSCAR</button>
            <a href="{{ route('expediente.historial.prestamo.excel', ['radicado' => request('radicado'), 'nombre' => request('nombre'), 'fecha_inicio' => request('fecha_inicio'), 'fecha_fin' => request('fecha_fin')]) }}" class="btn btn-success my-2 my-sm-0 shadow ml-2" style="margin-left: 10px;">
                <i class="fa fa-file-excel"></i> EXCEL
            </a>
          </form>
        </nav>
        @error('radicado')
            <div class="alert alert-danger mx-auto mt-2" style="width: 50%;">{{ $message }}</div>
        @enderror
    </div>
</div>
<hr>

<div class="row">
  <div class="col-xs-1">

  </div>
  <div class="col-xs-10">
    <div class="card mb-3" >
        <div class="row no-gutters">

          <div class="col-md-12">
            <div class="card-body">
              <p class="card-text"><h2><strong><center>LISTADO DE EXPEDIENTES EN PR&Eacute;STAMO </center></strong></h2> </p>
              <br>

             </div>
          </div>
        </div>
      </div>
  </div>
  <div class="col-xs-1">

  </div>
</div>

<div class="row">
        <div class="box-body">
          <div class="row">
            <div class="table-responsive">
                <table id="table9" class="table table-bordered table-striped" >
                  <thead class="shadow" style="background-color: #004182; color: #fff;">
                    <tr>
                      <th>RADICACI&Oacute;N</th>
                        <th>NI</th>
                        <th>PROCESADO</th>
                        <th>DELITO</th>
                        <th>SEDE</th>
                        <th>PREST&Oacute;</th>
                        <th>FECHA</th>
                        <th>OBSERVACIONES</th>
                        <th>QUIEN PRESTA</th>
                        <th>FECHA DEVOLUCI&Oacute;N</th>
                        <th>REGISTRA DEVOLUCI&Oacute;N</th>
                    </tr>
                  </thead>


                  @if($prestamos != null)
                      @foreach($prestamos as $prestamo)
                              <tbody data-id="{!!$prestamo->id!!}"  class="buscar">
                                      <tr class="table-light">
                                        <th scope="row"> {{$prestamo->Expediente->radicado}} </th>
                                          <th scope="row"> {{$prestamo->Expediente->ni}} </th>
                                          <th scope="row">
                                            {{$prestamo->Expediente->cedula_procesado}}<br>
                                            {{$prestamo->Expediente->nombre_procesado}}
                                          </th>
                                          <th scope="row"> {{$prestamo->Expediente->delito}} </th>
                                          <th scope="row"> {{$prestamo->Expediente->sede}} </th>
                                          <th scope="row"> {{$prestamo->prestado_a_nombre}} </th>
                                          <th scope="row">
                                            {{$prestamo->prestado_a_fecha}}<br>
                                            {{$prestamo->prestado_a_despacho}}
                                          </th>
                                          <th scope="row"> {{$prestamo->observaciones}} </th>
                                          <th scope="row"> {{$prestamo->quien_presta}} </th>
                                          <th scope="row"> {{$prestamo->fecha_devolucion}} </th>
                                          <th scope="row"> {{$prestamo->quien_devuelve}} </th>

                                      </tr>
                              </tbody>

                      @endforeach
                    @else

                 @endif


                </table>
            </div>
            {{ $prestamos->links() }}
          </div>
        </div>
  </div>

</div>


<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/filterPrestamoHistorico.js"></script>


@endsection
