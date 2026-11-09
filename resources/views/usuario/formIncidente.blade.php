<!-- MODAL PARA EDITAR -->  
<div class="modal fade" id="modal_Revisar_reporte">
    <div class="modal-dialog modal-md">
      <div class="modal-content" style="border-radius: 8px; overflow: hidden; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
        <div class="modal-header text-center" style="background-color: #004182; border-bottom: none; padding: 16px 20px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.85; font-size: 24px; text-shadow: none;">                 
            <span aria-hidden="true">&times;</span>
          </button>                             
          <h4 class="modal-title text-center" style="color: #ffffff; font-weight: 700; font-size: 16px; margin: 0;">
            VER Y ASIGNAR REPORTE DE INCIDENTE
          </h4>                
        </div>
        <div id="msj-error" class="alert alert-danger alert-dismissible" role="alert" style="display:none; margin: 15px;">
            <strong id="msj"></strong>
        </div> 
        <div class="modal-body" style="padding: 20px;">
          <div class="container-fluid" style="padding: 0;">
            <div class="row">
              <input type="hidden" name="id" class="form-control" id="id" readonly>
              <div class="col-xs-12 col-sm-6" style="margin-bottom: 15px;">
                  <label style="font-size: 12px; font-weight: 600; color: #475569;">CATEGORÍA:</label>
                  <input type="text" name="categoria" class="form-control" id="idCategoria" readonly style="background-color: #f8fafc;">
              </div>
              <div class="col-xs-12 col-sm-6" style="margin-bottom: 15px;">
                  <label style="font-size: 12px; font-weight: 600; color: #475569;">REPORTE:</label>
                  <input type="text" name="reporte" class="form-control" id="IdItem" readonly style="background-color: #f8fafc;">
              </div>
              <div class="col-xs-12" style="margin-bottom: 15px;">
                  <label style="font-size: 12px; font-weight: 600; color: #475569;">DESCRIPCIÓN:</label>
                  <textarea name="descripcion_" style="height: 8em; width: 100%; border-radius: 6px; border: 1px solid #cbd5e1; background-color: #f8fafc; padding: 10px; font-size: 13px;" id="idDescripcion" readonly></textarea>
              </div>
              
              <div class="col-xs-12 col-sm-6" style="margin-bottom: 15px;">
                  <label style="font-size: 12px; font-weight: 600; color: #475569;">FECHA REPORTE:</label>
                  <input type="text" name="fecha_reporte" placeholder="Fecha del reporte" id="IdFecha" class="form-control" readonly style="background-color: #f8fafc;" required/>
              </div>
              <div class="col-xs-12 col-sm-6" style="margin-bottom: 15px;">
                  <label style="font-size: 12px; font-weight: 600; color: #475569;">ESTADO:</label>
                  <input type="text" class="form-control" name="radicado" id='IdEstado' readonly style="background-color: #f8fafc;" required/>
              </div>
              
              <div class="col-xs-12" style="margin-bottom: 15px;">
                  <label style="font-size: 12px; font-weight: 600; color: #475569;">OBSERVACIONES:</label>
                  <textarea placeholder="Descripción de la solución u observaciones" class="form-control @error('observaciones') is-invalid @enderror" id="Idobservaciones" style="height: 6em; width: 100%; border-radius: 6px; border: 1px solid #cbd5e1; padding: 10px; font-size: 13px;" name="observaciones">{{ old('observaciones') }}</textarea>
                  @error('observaciones')
                      <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                  @enderror
              </div>
              <div class="col-xs-12" style="margin-bottom: 15px;">
                  <label style="font-size: 12px; font-weight: 600; color: #475569;">RESPUESTA TÉCNICO:</label>
                  <textarea placeholder="Observación del técnico" class="form-control @error('respuesta_tecnico') is-invalid @enderror" id="IdRespTecnico" style="height: 6em; width: 100%; border-radius: 6px; border: 1px solid #cbd5e1; padding: 10px; font-size: 13px;" name="respuesta_tecnico">{{ old('respuesta_tecnico') }}</textarea>
                  @error('respuesta_tecnico')
                      <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                  @enderror
              </div>
            </div>
          </div>
        </div>
         
        <div class="modal-footer" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 12px 20px;">
          <div class="row" style="width: 100%; margin: 0;"> 
            <div class="col-xs-12 col-sm-6 col-sm-offset-6 text-right" style="padding-right: 0;">
              <button type="button" class="btn btn-solid-primary" data-dismiss="modal" style="padding: 8px 24px;">
                <i class="fa fa-times"></i> Cerrar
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
  </div>

  