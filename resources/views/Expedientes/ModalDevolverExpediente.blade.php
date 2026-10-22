<!-- MODAL PARA DEVOLVER EL EXPEDIENTE -->
<div class="modal fade modal-modern" id="modal_devolver_expediente" tabindex="-1" role="dialog" aria-labelledby="modalDevolverLabel">
  <div class="modal-dialog" role="document" style="max-width: 650px;">
    <div class="modal-content">
      <form action="{{ route('soltar.prestamo') }}" method="POST" id="formDevolverExpediente">
        @csrf
        <div class="modal-header teal">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          <h4 class="modal-title" id="modalDevolverLabel">
            <i class="fa fa-undo"></i> Registrar Devolución de Expediente
          </h4>
        </div>

        <div class="modal-body">
          {{-- ID del préstamo a devolver --}}
          <input type="hidden" id="id_expediente" name="id" value="">
          <input type="hidden" id="id_prestamo" name="id_prestamo" value="">

          <div class="modal-section-card">
            <div class="modal-section-title teal">
              <i class="fa fa-info-circle"></i> Datos del Préstamo Activo
            </div>
            <div class="row">
              <div class="col-xs-12 col-sm-6">
                <div class="form-group-modern">
                  <label for="expediente">Radicación</label>
                  <input class="form-control" id="expediente" type="text" name="radicado" readonly style="background-color: #f1f5f9; font-weight: 700; color: #003f75;">
                </div>
              </div>

              <div class="col-xs-12 col-sm-6">
                <div class="form-group-modern">
                  <label for="procesado">Procesado</label>
                  <input class="form-control" id="procesado" type="text" name="procesado" readonly style="background-color: #f1f5f9;">
                </div>
              </div>

              <div class="col-xs-12 col-sm-6">
                <div class="form-group-modern">
                  <label for="prestado_a_cedula">Prestado A (Funcionario)</label>
                  <input class="form-control" id="prestado_a_cedula" type="text" name="prestado_a_cedula" readonly style="background-color: #f1f5f9;">
                </div>
              </div>

              <div class="col-xs-12 col-sm-6">
                <div class="form-group-modern">
                  <label for="prestado_a_despacho">Despacho / Juzgado</label>
                  <input class="form-control" id="prestado_a_despacho" type="text" name="prestado_a_despacho" readonly style="background-color: #f1f5f9;">
                </div>
              </div>

              {{-- Observaciones registradas en el préstamo (para consulta) --}}
              <div class="col-xs-12" id="box_obs_previas" style="display:none;">
                <div class="form-group-modern">
                  <label><i class="fa fa-commenting-o text-info"></i> Observaciones Registradas al Prestar:</label>
                  <div id="txt_obs_previas" style="background: #eef6ff; border: 1px solid #bfdbfe; border-radius: var(--exp-radius-sm); padding: 10px 14px; font-size: 12px; color: #1e40af; white-space: pre-line;"></div>
                </div>
              </div>
            </div>
          </div>

          {{-- Observaciones de la devolución (OPCIONALES) --}}
          <div class="modal-section-card" style="margin-bottom: 0;">
            <div class="modal-section-title teal">
              <i class="fa fa-pencil-square-o"></i> Observaciones de Devolución
            </div>
            <div class="form-group-modern" style="margin-bottom: 0;">
              <label for="observaciones">
                Notas / Estado al Recibir el Expediente <small class="text-muted" style="text-transform: none;">(Opcional)</small>
              </label>
              <textarea class="form-control" id="observaciones" name="observaciones" rows="2" placeholder="Ingrese notas sobre el estado de devolución, folios verificados, etc. (opcional)..."></textarea>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="font-weight: 600; border-radius: var(--exp-radius-sm); padding: 8px 18px;">
            <i class="fa fa-times"></i> Cancelar
          </button>
          <button type="submit" class="btn btn-modern btn-modern-success" id="btnConfirmarDevolucion" style="padding: 10px 22px;">
            <i class="fa fa-check-circle"></i> Confirmar Devolución
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
