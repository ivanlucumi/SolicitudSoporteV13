<!-- MODAL PARA CREAR SOLICITUD VIRTUAL -->  
<div class="modal fade" id="modal_crear_solicitud_virtual">
    <div class="modal-dialog modal-md">
      <div class="modal-content" style="border-radius: 8px; overflow: hidden; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
        <div class="modal-header text-center" style="background-color: #004182; border-bottom: none; padding: 16px 20px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.85; font-size: 24px; text-shadow: none;">                 
            <span aria-hidden="true">&times;</span>
          </button>                             
          <h4 class="modal-title text-center" style="color: #ffffff; font-weight: 700; font-size: 16px; margin: 0;">
            CONSULTAR DESPACHO PARA AUDIENCIA VIRTUAL
          </h4>                
        </div>
        <div id="msj-error" class="alert alert-danger alert-dismissible" role="alert" style="display:none; margin: 15px;">
            <strong id="msj"></strong>
        </div> 
        
        <div class="modal-body" style="padding: 20px;">
          <div class="container-fluid" style="padding: 0;">
            <form id="form-solicitar-audiencia-" action="{{ isset($url) ? route($url) : '' }}" method="POST">
              @csrf 
              <div class="row">
                  <div class="col-xs-12">
                      <div class="form-group" style="margin-bottom: 15px;">
                          <label for="email" style="font-size: 12px; font-weight: 600; color: #475569;">Correo Institucional del Despacho:</label>
                          <input class="form-control @error('email') is-invalid @enderror" placeholder="Ej: j01prmcali@cendoj.ramajudicial.gov.co" required="required" type="email" name="email" id="email" value="{{ old('email') }}">
                          @error('email')
                              <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                          @enderror	
                      </div>
                  </div>
              </div>                    
          </div>
        </div>

        <div class="modal-footer" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 20px;">
          <div class="row" style="width: 100%; margin: 0;"> 
            <div class="col-xs-12 text-right" style="display: flex; gap: 10px; justify-content: flex-end; padding-right: 0;">
              <button type="button" class="btn btn-default" data-dismiss="modal" style="padding: 8px 18px; border-radius: 6px;">
                <i class="fa fa-times"></i> Cancelar
              </button>
              <button class="btn btn-solid-primary" type="submit" style="padding: 8px 20px; border-radius: 6px;">
                <i class="fa fa-search"></i> Consultar Despacho
              </button>
            </div>
            </form>
          </div>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->