<!-- MODAL PARA REVISAR Y REGISTRAR SOLICITUD/DETENIDO -->  
<div class="modal fade" id="modal_revisar_solicitud">
    <div class="modal-dialog modal-lg">
      <div class="modal-content" style="border-radius: 8px; overflow: hidden; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
        <div class="modal-header text-center" style="background-color: #004182; border-bottom: none; padding: 16px 20px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.85; font-size: 24px; text-shadow: none;">                 
            <span aria-hidden="true">&times;</span>
          </button>                             
          <h4 class="modal-title text-center" style="color: #ffffff; font-weight: 700; font-size: 16px; margin: 0;">
            DATOS DE LA SOLICITUD DE AUDIENCIA
          </h4>                
        </div>
        <div id="msj-error" class="alert alert-danger alert-dismissible" role="alert" style="display:none; margin: 15px;">
            <strong id="msj"></strong>
        </div> 
        
        <div class="modal-body" style="padding: 20px;">
          <div class="container-fluid" style="padding: 0;">
            <form id="form-almacenar-detenido" action="{{ isset($url) ? route($url) : '' }}" method="POST">
              @csrf 
              <input class="form-control" id="idsoli" type="hidden" name="solicitud_audiencias_id" value="{{ '' }}">
              
              <div class="row">
                <div class="col-xs-12 col-sm-4 form-group">
                    <label for="fechaA" style="font-size: 12px; font-weight: 600; color: #475569;">Programar Fecha:</label>
                    <input class="form-control @error('fecha_prgramada') is-invalid @enderror" id="fecha_prgramada" type="text" name="fecha_prgramada" value="{{ old('fecha_prgramada') }}">
                    @error('fecha_prgramada')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-xs-6 col-sm-4 form-group">
                    <label for="horaI" style="font-size: 12px; font-weight: 600; color: #475569;">Hora Inicio:</label>
                    <input class="form-control @error('hora_inicio') is-invalid @enderror" id="hora_inicio" step="0000" type="time" name="hora_inicio" value="{{ old('hora_inicio') }}">
                    @error('hora_inicio')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-xs-6 col-sm-4 form-group">
                    <label for="horaF" style="font-size: 12px; font-weight: 600; color: #475569;">Hora Finalización:</label>
                    <input class="form-control @error('hora_fin') is-invalid @enderror" id="hora_fin" type="time" name="hora_fin" value="{{ old('hora_fin') }}">
                    @error('hora_fin')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
              </div>

              <div class="row">
                <div class="col-xs-12 col-sm-6 form-group">
                    <label for="email" style="font-size: 12px; font-weight: 600; color: #475569;">Correo del Despacho:</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Correo del despacho que solicita" type="email" name="email" value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-xs-12 col-sm-6 form-group">
                    <label for="nombre_entidad" style="font-size: 12px; font-weight: 600; color: #475569;">Nombre Entidad:</label>
                    <input class="form-control @error('nombre_entidad') is-invalid @enderror" id="nombre_entidad" placeholder="Nombre de la entidad" type="text" name="nombre_entidad" value="{{ old('nombre_entidad') }}">
                    @error('nombre_entidad')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
              </div>

              <div class="row">
                <div class="col-xs-12 col-sm-6 form-group">
                    <label for="ciudad" style="font-size: 12px; font-weight: 600; color: #475569;">Ciudad Destino de la Audiencia:</label>
                    <input class="form-control @error('ciudad_destino') is-invalid @enderror" id="ciudad_destino" placeholder="Ingresa ciudad de la audiencia" type="text" name="ciudad_destino" value="{{ old('ciudad_destino') }}">
                    @error('ciudad_destino')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-xs-12 col-sm-6 form-group">
                    <label for="entidadDest" style="font-size: 12px; font-weight: 600; color: #475569;">Entidad Destino de la Audiencia:</label>
                    <input class="form-control @error('entidad_destino') is-invalid @enderror" id="entidad_destino" placeholder="Ingresa entidad destino de la audiencia" type="text" name="entidad_destino" value="{{ old('entidad_destino') }}">
                    @error('entidad_destino')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
              </div>

              <div class="row">                
                <div class="col-xs-12 col-sm-6 form-group">
                    <label for="nRadicacion" style="font-size: 12px; font-weight: 600; color: #475569;">Número de Radicación del Proceso:</label>
                    <input class="form-control @error('numero_radicado_proceso') is-invalid @enderror" id="numero_radicado_proceso" onkeyup="validarcantidad(this)" min="1" placeholder="Ingresa número de radicado" type="number" name="numero_radicado_proceso" value="{{ old('numero_radicado_proceso') }}">
                    @error('numero_radicado_proceso')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                    <div id="cantidad"></div>
                </div>
                <div class="col-xs-12 col-sm-6 form-group">
                    <label for="decoindi" style="font-size: 12px; font-weight: 600; color: #475569;">Declarante o Indiciado:</label>
                    <input class="form-control @error('declarante_indiciado') is-invalid @enderror" id="declarante_indiciado" placeholder="Ingresa nombre del declarante o indiciado" type="text" name="declarante_indiciado" value="{{ old('declarante_indiciado') }}">
                    @error('declarante_indiciado')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
              </div>

              <div class="row">
                <div class="col-xs-12 col-sm-6 form-group">
                    <label for="direccion" style="font-size: 12px; font-weight: 600; color: #475569;">Dirección:</label>
                    <input class="form-control @error('direccion') is-invalid @enderror" id="direccion" placeholder="Ingresa la dirección" type="text" name="direccion" value="{{ old('direccion') }}">
                    @error('direccion')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-xs-12 col-sm-6 form-group">
                    <label for="telefono" style="font-size: 12px; font-weight: 600; color: #475569;">Teléfono del Solicitante:</label>
                    <input class="form-control @error('telefono') is-invalid @enderror" id="telefono" min="1" placeholder="Ingresa número de teléfono" type="number" name="telefono" value="{{ old('telefono') }}">
                    @error('telefono')
                        <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
              </div>

              <div class="row">
                <div class="col-xs-12 col-sm-6 form-group">
                    <label for="auprivada" style="font-size: 12px; font-weight: 600; color: #475569; display: block;">¿La Audiencia es Privada?</label>
                    <div style="display: flex; gap: 20px; align-items: center; margin-top: 6px;">
                        <label style="font-weight: 500; cursor: pointer;"><input type="radio" id="cbox1" value="1" name="audiencia_privada"> SI</label>
                        <label style="font-weight: 500; cursor: pointer;"><input type="radio" id="cbox2" value="0" name="audiencia_privada"> NO</label>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 form-group">
                    <label for="detenido" style="font-size: 12px; font-weight: 600; color: #475569; display: block;">¿Audiencia con Detenido(s) a cargo del INPEC?</label>
                    <div style="display: flex; gap: 20px; align-items: center; margin-top: 6px;">
                        <label style="font-weight: 500; cursor: pointer;"><input type="radio" id="cbox3" value="1" name="detenido"> SI</label>
                        <label style="font-weight: 500; cursor: pointer;"><input type="radio" id="cbox4" value="0" name="detenido"> NO</label>
                    </div>
                </div>
              </div>                   
            </form>
          </div>
        </div>

        <div class="modal-footer" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 20px;">
          <div class="row" style="width: 100%; margin: 0;"> 
            <div class="col-xs-12 col-sm-6 col-sm-offset-6" style="display: flex; gap: 10px; justify-content: flex-end; padding-right: 0;">
              <button type="button" class="btn btn-default" data-dismiss="modal" style="padding: 8px 18px; border-radius: 6px;">
                <i class="fa fa-times"></i> Cancelar
              </button>
              <button type="button" class="btn btn-solid-primary boton_guardar_detenido" id="boton_guardar_detenido" style="padding: 8px 20px; border-radius: 6px;">
                <i class="fa fa-save"></i> Registrar Detenido
              </button>                         
            </div>
          </div>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->