<div class="modal fade modal-modern" id="modal-eliminar-radicado" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document" style="max-width: 480px;">
        <div class="modal-content">
            <form id="form-eliminar-radicado" action="{{ route('delete.registro.expediente') }}" method="POST">
                @csrf
                <div class="modal-header danger" style="background-color: #dc2626;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" style="color: #ffffff;">
                        <i class="fa fa-exclamation-triangle"></i> Confirmar Eliminación
                    </h4>
                </div>
                <div class="modal-body text-center" style="padding: 24px 20px;">
                    <input id="id_expediente" type="hidden" name="id" value="">
                    
                    <div style="width: 56px; height: 56px; border-radius: 50%; background: #fee2e2; color: #dc2626; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; margin-bottom: 16px;">
                        <i class="fa fa-trash-o"></i>
                    </div>

                    <h4 style="margin: 0 0 10px 0; font-weight: 700; color: #1e293b; font-size: 16px;">
                        ¿Desea eliminar este expediente?
                    </h4>
                    
                    <p class="text-muted" style="font-size: 13px; margin-bottom: 15px;">
                        Esta acción eliminará el registro del sistema:
                    </p>

                    <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: var(--exp-radius-sm); padding: 10px 14px; font-weight: 700; font-size: 14px; color: #003f75; word-break: break-all;">
                        <span id="expediente"></span>
                    </div>
                </div>
                <div class="modal-footer" style="justify-content: center; gap: 10px;">
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="font-weight: 600; border-radius: var(--exp-radius-sm); padding: 8px 18px;">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-danger" style="font-weight: 700; border-radius: var(--exp-radius-sm); padding: 8px 22px; background: #dc2626; border-color: #b91c1c;">
                        <i class="fa fa-trash"></i> Sí, Eliminar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>