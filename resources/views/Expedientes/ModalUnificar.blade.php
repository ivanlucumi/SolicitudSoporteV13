<div class="modal fade modal-modern" id="ModalUnificar" tabindex="-1" role="dialog" aria-labelledby="ModalUnificarLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 980px;">
        <div class="modal-content">
            <form id="formUnificarExpedientes" action="{{ route('expediente.unificar') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="ModalUnificarLabel">
                        <i class="fa fa-object-group"></i> Unificar Expedientes en una Sola Ubicación
                    </h4>
                </div>

                <div class="modal-body">
                    <!-- ALERTA INFORMATIVA -->
                    <div style="background: #eef2ff; border: 1px solid #c7d2fe; border-radius: var(--exp-radius-md); padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px;">
                        <i class="fa fa-info-circle text-primary" style="font-size: 20px; color: #4f46e5; margin-top: 2px;"></i>
                        <div style="font-size: 13px; color: #3730a3; line-height: 1.5;">
                            Seleccione cuál de los expedientes actuará como <strong>EXPEDIENTE PRINCIPAL</strong>. Los demás expedientes se inactivarán como anexos <strong>conservando su historial de procedencia intacto (sede anterior, empaque, caja, cuadernos y folios)</strong>. Al expediente principal se le <strong>concatenará</strong> la información de cuadernos y folios anteponiendo la palabra <code>UNIFICADO</code> y se registrará toda la trazabilidad en las observaciones.
                        </div>
                    </div>

                    <!-- PASO 1: SELECCIÓN DEL EXPEDIENTE PRINCIPAL -->
                    <div class="modal-section-card">
                        <div class="modal-section-title">
                            <i class="fa fa-list-ol"></i> 1. Seleccione el Expediente Principal
                        </div>
                        <div class="exp-table-container" style="border: 1px solid var(--exp-border); border-radius: var(--exp-radius-sm);">
                            <table class="table table-striped table-hover" style="margin-bottom: 0;">
                                <thead style="background: #1e293b; color: #ffffff; font-size: 11px; text-transform: uppercase;">
                                    <tr>
                                        <th style="width: 130px; text-align: center; vertical-align: middle; padding: 10px 8px;">¿Es Principal?</th>
                                        <th style="vertical-align: middle; padding: 10px 10px;">Radicación</th>
                                        <th style="vertical-align: middle; padding: 10px 10px;">Procesado / Cédula</th>
                                        <th style="vertical-align: middle; padding: 10px 10px;">Sede Actual</th>
                                        <th style="vertical-align: middle; padding: 10px 10px;">Empaque</th>
                                        <th style="vertical-align: middle; padding: 10px 10px;">No. Caja</th>
                                        <th style="vertical-align: middle; padding: 10px 10px; text-align: center;">Cuadernos</th>
                                        <th style="vertical-align: middle; padding: 10px 10px; text-align: center;">Folios</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyUnificarSeleccionados" style="font-size: 12px;">
                                    <!-- Filas inyectadas dinámicamente con JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- PASO 2: UBICACIÓN DESTINO -->
                    <div class="modal-section-card">
                        <div class="modal-section-title">
                            <i class="fa fa-map-marker"></i> 2. Ubicación Física Unificada de Almacenamiento
                        </div>
                        <p class="text-muted" style="font-size: 12px; margin-bottom: 14px;">
                            Se toma automáticamente la ubicación del expediente principal seleccionado. Puede modificarla si requiere almacenar todos los expedientes en otra sede o caja:
                        </p>
                        <div class="row">
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="unif_sede">Sede <span class="req">*</span></label>
                                    <select name="sede" id="unif_sede" class="form-control select2-tags" style="width: 100%;" required>
                                        @foreach($sedes as $k => $v)
                                            @if(is_scalar($v) && is_scalar($k))
                                                <option value="{{ (string)$k }}">{{ (string)$v }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="unif_almacenado_en">Tipo Empaque <span class="req">*</span></label>
                                    <select name="almacenado_en" id="unif_almacenado_en" class="form-control select2-tags" style="width: 100%;" required>
                                        @foreach($empaque as $k => $v)
                                            @if(is_scalar($v) && is_scalar($k))
                                                <option value="{{ (string)$k }}">{{ (string)$v }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="unif_no_caja">No. Caja <span class="req">*</span></label>
                                    <select name="no_caja" id="unif_no_caja" class="form-control select2-tags" style="width: 100%;" required>
                                        @foreach($cajas as $k => $v)
                                            @if(is_scalar($v) && is_scalar($k))
                                                <option value="{{ (string)$k }}">{{ (string)$v }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PASO 3: OBSERVACIONES -->
                    <div class="modal-section-card" style="margin-bottom: 0;">
                        <div class="modal-section-title">
                            <i class="fa fa-commenting-o"></i> 3. Observación / Motivo a Adicionar
                        </div>
                        <div class="form-group-modern" style="margin-bottom: 0;">
                            <label for="unif_motivo">Nota complementaria al historial</label>
                            <textarea name="motivo_unificacion" id="unif_motivo" class="form-control" rows="2" 
                                      placeholder="Ej: Unificación de procesos conexos por orden judicial / trámite de archivo central..."></textarea>
                            <small class="text-muted" style="display: block; margin-top: 6px; font-size: 11px;">
                                <i class="fa fa-info-circle text-info"></i> <strong>Nota:</strong> Las observaciones existentes de cada expediente se conservan intactas; esta nota se adicionará y complementará automáticamente al historial.
                            </small>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="font-weight: 600; border-radius: var(--exp-radius-sm); padding: 8px 18px;">
                        <i class="fa fa-times"></i> Cancelar
                    </button>
                    <button type="submit" id="btnConfirmarUnificar" class="btn btn-modern btn-modern-primary" style="padding: 10px 22px;">
                        <i class="fa fa-check-circle"></i> Confirmar Unificación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
