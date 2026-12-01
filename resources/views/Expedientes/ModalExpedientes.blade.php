<div class="modal fade bd-example-modal-lg modal-modern" id="ModalExpediente" tabindex="-1" role="dialog" aria-labelledby="modalExpedienteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="form-almacenar-detenido" action="{{ route('expediente.save.expediente') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="modalExpedienteLabel">
                        <i class="fa fa-folder-open"></i> Registrar Nuevo Expediente
                    </h4>
                </div>

                <div class="modal-body">
                    <!-- SECCIÓN 1: IDENTIFICACIÓN DEL PROCESO -->
                    <div class="modal-section-card">
                        <div class="modal-section-title">
                            <i class="fa fa-balance-scale"></i> 1. Identificación del Proceso & Imputado
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group-modern">
                                    <label for="nProceso">
                                        Radicación (23 Dígitos) <span class="req">*</span>
                                        <span id="cantidad" class="pull-right" style="text-transform: none; font-weight: normal;"></span>
                                    </label>
                                    <input class="form-control @error('radicado') is-invalid @enderror" 
                                           placeholder="Ej: 76001600019320210001200" 
                                           autocomplete="off" 
                                           id="nProceso" 
                                           type="number" 
                                           name="radicado" 
                                           value="{{ old('radicado') }}" 
                                           required>
                                    @error('radicado')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group-modern">
                                    <label for="ni">NI (Número Interno)</label>
                                    <input class="form-control @error('ni') is-invalid @enderror" 
                                           placeholder="Ej: 10425" 
                                           autocomplete="off" 
                                           type="number" 
                                           name="ni" 
                                           id="ni" 
                                           value="{{ old('ni') }}">
                                    @error('ni')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group-modern">
                                    <label for="cedula_procesado">Cédula del Procesado</label>
                                    <input class="form-control @error('cedula_procesado') is-invalid @enderror" 
                                           placeholder="Identificación sin puntos" 
                                           autocomplete="off" 
                                           type="text" 
                                           name="cedula_procesado" 
                                           id="cedula_procesado" 
                                           value="{{ old('cedula_procesado') }}">
                                    @error('cedula_procesado')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group-modern">
                                    <label for="nombre_procesado">Nombre Completo Procesado</label>
                                    <input class="form-control @error('nombre_procesado') is-invalid @enderror" 
                                           placeholder="Nombres y Apellidos" 
                                           type="text" 
                                           name="nombre_procesado" 
                                           id="nombre_procesado" 
                                           value="{{ old('nombre_procesado') }}">
                                    @error('nombre_procesado')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group-modern">
                                    <label for="delito">Delito Principal</label>
                                    <select class="form-control select2-tags @error('delito') is-invalid @enderror" style="width:100%" name="delito" id="delito">
                                        <option value="">Seleccione o escriba Delito</option>
                                        @foreach($delitos as $key => $value)
                                            @if(is_scalar($value) && is_scalar($key))
                                                <option value="{{ (string)$key }}" @selected(old('delito') == $key)>{{ (string)$value }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('delito')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group-modern">
                                    <label for="tipo_expediente">Tipo de Proceso <span class="req">*</span></label>
                                    @php
                                        $normStr = function($str) {
                                            $str = mb_strtoupper(trim((string)$str), 'UTF-8');
                                            return strtr($str, [
                                                'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
                                                'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U'
                                            ]);
                                        };
                                        $valTipoOld = old('tipo_expediente', '');
                                        $normValTipoOld = $normStr($valTipoOld);
                                        $listaTipoProceso = !empty($tproceso) ? $tproceso : [
                                            'FÍSICO'  => 'FÍSICO',
                                            'DIGITAL' => 'DIGITAL',
                                            'HIBRIDO' => 'HIBRIDO',
                                        ];
                                    @endphp
                                    <select class="form-control select2 @error('tipo_expediente') is-invalid @enderror" style="width:100%" name="tipo_expediente" id="tipo_expediente" required>
                                        <option value="">Seleccione Tipo de Proceso</option>
                                        @foreach($listaTipoProceso as $key => $value)
                                            @if(is_scalar($value) && is_scalar($key))
                                                <option value="{{ (string)$key }}" @selected($normValTipoOld !== '' && ($valTipoOld == $key || $normValTipoOld === $normStr($key)))>{{ (string)$value }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('tipo_expediente')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 2: UBICACIÓN Y ALMACENAMIENTO -->
                    <div class="modal-section-card">
                        <div class="modal-section-title">
                            <i class="fa fa-archive"></i> 2. Ubicación Física y Almacenamiento
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group-modern">
                                    <label for="sede">Sede de Archivo <span class="req">*</span></label>
                                    <select class="form-control select2-tags @error('sede') is-invalid @enderror" style="width:100%" name="sede" id="sede" required>
                                        <option value="">Seleccione o escriba Sede</option>
                                        @foreach($sedes as $key => $value)
                                            @if(is_scalar($value) && is_scalar($key))
                                                <option value="{{ (string)$key }}" @selected(old('sede') == $key)>{{ (string)$value }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('sede')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group-modern">
                                    <label for="almacenado_en">Tipo de Empaque</label>
                                    <select class="form-control select2-tags @error('almacenado_en') is-invalid @enderror" style="width:100%" name="almacenado_en" id="almacenado_en">
                                        <option value="">Seleccione o escriba Tipo Empaque</option>
                                        @foreach($empaque as $key => $value)
                                            @if(is_scalar($value) && is_scalar($key))
                                                <option value="{{ (string)$key }}" @selected(old('almacenado_en') == $key)>{{ (string)$value }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('almacenado_en')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="no_caja">Número de Caja</label>
                                    <select class="form-control select2-tags @error('no_caja') is-invalid @enderror" style="width:100%" name="no_caja" id="no_caja">
                                        <option value="">Seleccione o escriba No. Caja</option>
                                        @foreach($cajas as $key => $value)
                                            @if(is_scalar($value) && is_scalar($key))
                                                <option value="{{ (string)$key }}" @selected(old('no_caja') == $key)>{{ (string)$value }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('no_caja')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="cuadernos">No. Cuaderno</label>
                                    <input class="form-control @error('cuadernos') is-invalid @enderror" 
                                           placeholder="Ej: 1, 2, C1, Copias" 
                                           autocomplete="off" 
                                           type="text" 
                                           name="cuadernos" 
                                           id="cuadernos" 
                                           value="{{ old('cuadernos') }}">
                                    @error('cuadernos')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="folios">Número de Folios</label>
                                    <input class="form-control @error('folios') is-invalid @enderror" 
                                           placeholder="Cantidad folios" 
                                           autocomplete="off" 
                                           type="number" 
                                           name="folios" 
                                           id="folios" 
                                           value="{{ old('folios') }}">
                                    @error('folios')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: CONTROL DOCUMENTAL Y OBSERVACIONES -->
                    <div class="modal-section-card">
                        <div class="modal-section-title">
                            <i class="fa fa-calendar-check-o"></i> 3. Control Documental y Fechas
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="asunto_archivo">Asunto Archivo</label>
                                    <select class="form-control select2-tags @error('asunto_archivo') is-invalid @enderror" style="width:100%" name="asunto_archivo" id="asunto_archivo">
                                        <option value="">Seleccione o escriba Asunto</option>
                                        @foreach($asuntarchivo as $key => $value)
                                            @if(is_scalar($value) && is_scalar($key))
                                                <option value="{{ (string)$key }}" @selected(old('asunto_archivo') == $key)>{{ (string)$value }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('asunto_archivo')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="fecha_digitalizado">Fecha Digitalización</label>
                                    <input class="form-control @error('fecha_digitalizado') is-invalid @enderror" 
                                           autocomplete="off" 
                                           type="date" 
                                           name="fecha_digitalizado" 
                                           id="fecha_digitalizado" 
                                           value="{{ old('fecha_digitalizado') }}">
                                    @error('fecha_digitalizado')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="fecha_archivo">Fecha Archivo</label>
                                    <input class="form-control @error('fecha_archivo') is-invalid @enderror" 
                                           autocomplete="off" 
                                           type="date" 
                                           name="fecha_archivo" 
                                           id="fecha_archivo" 
                                           value="{{ old('fecha_archivo') }}">
                                    @error('fecha_archivo')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12">
                                <div class="form-group-modern" style="margin-bottom: 0;">
                                    <label for="observaciones">Observaciones Generales</label>
                                    <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                              rows="2" 
                                              placeholder="Notas o detalles adicionales del expediente..." 
                                              autocomplete="off" 
                                              name="observaciones" 
                                              id="observaciones">{{ old('observaciones') }}</textarea>
                                    @error('observaciones')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 4: AUDITORÍA Y TRAZABILIDAD DE REGISTRO -->
                    <div class="modal-section-card" style="border-left: 3px solid #004182; background: #f8fafc; margin-top: 15px;">
                        <div class="modal-section-title" style="color: #004182;">
                            <i class="fa fa-shield"></i> 4. Control de Auditoría & Trazabilidad
                        </div>
                        <div class="row" style="font-size: 12px; color: #475569;">
                            <div class="col-xs-12 col-sm-6" style="margin-bottom: 6px;">
                                <span style="font-weight: 600; color: #1e293b;">
                                    <i class="fa fa-user" style="color: #004182;"></i> Registrado por:
                                </span>
                                <span class="badge" style="background: #004182; color: #ffffff; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 4px;">
                                    {{ auth()->user()->name ?? 'Usuario' }} {{ auth()->user()->lastname ?? '' }}
                                </span>
                                <small class="text-muted" style="display: block; margin-top: 3px;">
                                    Cédula: {{ auth()->user()->cedula ?? 'N/A' }} &bull; Correo: {{ auth()->user()->email ?? 'N/A' }}
                                </small>
                            </div>
                            <div class="col-xs-12 col-sm-6" style="margin-bottom: 6px;">
                                <span style="font-weight: 600; color: #1e293b;">
                                    <i class="fa fa-clock-o" style="color: #004182;"></i> Fecha de Creación:
                                </span>
                                <strong style="color: #0f172a;">
                                    {{ now()->format('d/m/Y H:i') }}
                                </strong>
                                <small class="text-muted" style="display: block; margin-top: 3px;">
                                    Se generará un registro inmutable en la tabla de auditoría del sistema.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="font-weight: 600; border-radius: var(--exp-radius-sm); padding: 8px 18px;">
                        <i class="fa fa-times"></i> Cancelar
                    </button>
                    <button class="btn btn-modern btn-modern-primary" type="submit" style="padding: 10px 22px;">
                        <i class="fa fa-check-circle"></i> Registrar Expediente
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
