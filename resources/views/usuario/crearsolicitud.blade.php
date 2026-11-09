@extends('layouts.usuarios')
@section('title', 'Solicitudes de Soporte')
@section('cabecera', 'Registre su Requerimiento')

@section('content') 
@include('alerts.success')
@include('alerts.request')

<div class="usuario-card">
  <div class="usuario-card-header">
    <div style="display: flex; align-items: center; gap: 10px;">
      <i class="fa fa-wrench" style="font-size: 18px;"></i>
      <h3 style="margin: 0; font-size: 15px; font-weight: 600; color: #ffffff !important;">
        Registro de Soporte: {{ auth()->user()->name }} {{ auth()->user()->lastname }}
      </h3>
    </div>
    <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700;">
      NUEVA SOLICITUD
    </span>
  </div>

  <div class="usuario-card-body" style="padding: 25px;">
    <form action="{{ url('/UsuariosSolicitud') }}" method="POST">
      @csrf
      
      <input type="hidden" name="idUser" id="idUser" value="{{ old('idUser', auth()->user()->id) }}">

      <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-4 form-group">
          <label for="quiensolicita">Cédula de quien solicita:</label>
          <select class="form-control select2 @error('idEmpleado') is-invalid @enderror" id="quiensolicita" name="idEmpleado" style="width: 100%;">
            <option value="">Seleccione Cédula</option>
            @foreach($empleados as $key => $value)
              <option value="{{ $key }}" @selected(old('idEmpleado') == $key)>{{ $value }}</option>
            @endforeach
          </select>
          @error('idEmpleado')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror  
        </div>

        <div class="col-xs-12 col-sm-12 col-md-4 form-group">
          <label>Nombre de quien solicita:</label>
          <div style="background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 9px 12px; min-height: 40px; font-weight: 600; color: #004182;">
            <span id="presenta">Seleccione una cédula</span>
          </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-4 form-group">
          <label for="edificio">Edificio Sede:</label>
          <input class="form-control @error('edificio') is-invalid @enderror" type="text" name="edificio" id="edificio" value="{{ old('edificio') }}" placeholder="Nombre del edificio / sede">
          @error('edificio')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror 
        </div>
      </div>

      <div class="row">
        <div class="col-xs-12 col-md-6 form-group">
          <label for="requerimiento">Requerimiento:</label>
          <select class="form-control select2 @error('idrequerimiento') is-invalid @enderror" id="requerimiento" name="idrequerimiento" style="width: 100%;">
            <option value="">Seleccione Requerimiento</option>
            @foreach($requerimientos as $key => $value)
              <option value="{{ $key }}" @selected(old('idrequerimiento') == $key)>{{ $value }}</option>
            @endforeach
          </select>
          @error('idrequerimiento')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror  
        </div>

        <div class="col-xs-12 col-md-6 form-group" id="categ">
          <label for="idcategorias">Seleccione Categoría:</label>
          <select class="form-control select2 @error('idcategorias') is-invalid @enderror" name="idcategorias" id="idcategorias" style="width: 100%;">
            <option value="">Seleccione Categoría</option>
            @foreach($categorias as $key => $value)
              <option value="{{ $key }}" @selected(old('idcategorias') == $key)>{{ $value }}</option>
            @endforeach
          </select>
          @error('idcategorias')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="row">
        <div class="col-xs-12 form-group">
          <label for="elementos">Elementos:</label>
          <input class="form-control @error('elementos') is-invalid @enderror" type="text" name="elementos" id="elementos" value="{{ old('elementos') }}" placeholder="Placas o elementos requeridos">
          @error('elementos')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror 
        </div>

        <div class="col-xs-12" id="elementos1" style="display: none; margin-top: 10px; margin-bottom: 15px;">
          <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px;">
            <h5 style="color: #004182; font-weight: 700; margin-top: 0;"><i class="fa fa-desktop" style="margin-right: 5px;"></i> Elementos Disponibles</h5>
            <div class="table-responsive">
              <table id="miTabla" class="table table-bordered table-striped table-modern" style="margin-bottom: 0;">
                <thead>
                  <tr>
                    <th style="width: 90px; text-align: center;">SELECCIONE</th>
                    <th>ELEMENTO</th>
                    <th>MARCA</th>
                    <th>MODELO</th>
                    <th>SERIAL</th>	
                  </tr>
                </thead>
                <tbody id="contenido"></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-xs-12 form-group">
          <label for="descripcion">Descripción del Requerimiento:</label>
          <textarea class="form-control @error('descripcion') is-invalid @enderror" rows="4" name="descripcion" id="descripcion" placeholder="Describa con claridad la solicitud o falla técnica">{{ old('descripcion') }}</textarea>
          @error('descripcion')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror 
        </div>
      </div>

      <hr style="margin-top: 15px; margin-bottom: 20px;">

      <div class="row">
        <div class="col-xs-12 col-sm-6 form-group">
          <button class="btn btn-solid-primary btn-block" type="submit" style="padding: 10px; font-weight: 600;">
            <i class="fa fa-check" style="margin-right: 5px;"></i> Generar Solicitud
          </button>
        </div>
        <div class="col-xs-12 col-sm-6 form-group">
          <a href="{{ url()->previous() }}" class="btn btn-block" style="background-color: #64748b; color: #ffffff; padding: 10px; font-weight: 600; border-radius: 6px;">
            <i class="fa fa-times" style="margin-right: 5px;"></i> Cancelar
          </a>
        </div>
      </div>

    </form>
  </div>
</div>

@push('scripts')
<script>
  $(function () {
    $('.select2').select2();
  });
</script>
@endpush

@endsection



