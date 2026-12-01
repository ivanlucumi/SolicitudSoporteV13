<div class="modal fade bd-example-modal-lg modal-modern" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="form-almacenar-detenido" action="{{ route('expediente.registrar.prestamo') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="exampleModalLabel">
                        <i class="fa fa-share-square-o"></i> Registrar Préstamo de Expediente
                    </h4>
                </div>

                <div class="modal-body">
                    <!-- INFORMACIÓN DEL EXPEDIENTE A PRESTAR -->
                    <div class="modal-section-card">
                        <div class="modal-section-title">
                            <i class="fa fa-folder-open-o"></i> Datos del Expediente Físico a Prestar
                        </div>
                        <input autocomplete="off" id="id" type="hidden" name="id" value="{{ '' }}">
                        <div class="row">
                            <div class="col-xs-12 col-sm-8">
                                <div class="form-group-modern">
                                    <label for="radicado">Radicación (23 Dígitos)</label>
                                    <input class="form-control @error('radicado') is-invalid @enderror" 
                                           style="background-color: #f1f5f9; font-weight: 700; color: #003f75;" 
                                           autocomplete="off" 
                                           id="radicado" 
                                           type="text" 
                                           name="radicado" 
                                           value="{{ old('radicado') }}" 
                                           readonly>
                                    @error('radicado')
                                        <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="ni">NI</label>
                                    <input class="form-control @error('ni') is-invalid @enderror" 
                                           style="background-color: #f1f5f9; font-weight: 600;" 
                                           autocomplete="off" 
                                           id="ni" 
                                           type="text" 
                                           name="ni" 
                                           value="{{ old('ni') }}" 
                                           readonly>
                                    @error('ni')
                                        <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-8">
                                <div class="form-group-modern">
                                    <label for="nombre_procesado">Procesado</label>
                                    <input class="form-control @error('nombre_procesado') is-invalid @enderror" 
                                           style="background-color: #f1f5f9;" 
                                           autocomplete="off" 
                                           id="nombre_procesado" 
                                           type="text" 
                                           name="nombre_procesado" 
                                           value="{{ old('nombre_procesado') }}" 
                                           readonly>
                                    @error('nombre_procesado')
                                        <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="cedula_procesado">CC Procesado</label>
                                    <input class="form-control @error('cedula_procesado') is-invalid @enderror" 
                                           style="background-color: #f1f5f9;" 
                                           autocomplete="off" 
                                           id="cedula_procesado" 
                                           type="text" 
                                           name="cedula_procesado" 
                                           value="{{ old('cedula_procesado') }}" 
                                           readonly>
                                    @error('cedula_procesado')
                                        <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="sede">Sede Actual</label>
                                    <input class="form-control @error('sede') is-invalid @enderror" 
                                           style="background-color: #f1f5f9; font-weight: 600;" 
                                           autocomplete="off" 
                                           id="sede" 
                                           type="text" 
                                           name="sede" 
                                           value="{{ old('sede') }}" 
                                           readonly>
                                    @error('sede')
                                        <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="no_caja">No. Caja</label>
                                    <input class="form-control @error('no_caja') is-invalid @enderror" 
                                           style="background-color: #f1f5f9; font-weight: 600; color: #003f75;" 
                                           autocomplete="off" 
                                           id="no_caja" 
                                           type="text" 
                                           name="no_caja" 
                                           value="{{ old('no_caja') }}" 
                                           readonly>
                                    @error('no_caja')
                                        <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="almacenado_en">Ubicación / Empaque</label>
                                    <input class="form-control @error('almacenado_en') is-invalid @enderror" 
                                           style="background-color: #f1f5f9;" 
                                           autocomplete="off" 
                                           id="almacenado_en" 
                                           type="text" 
                                           name="almacenado_en" 
                                           value="{{ old('almacenado_en') }}" 
                                           readonly>
                                    @error('almacenado_en')
                                        <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-3">
                                <div class="form-group-modern" style="margin-bottom: 0;">
                                    <label for="cuadernos">Cuadernos</label>
                                    <input class="form-control @error('cuadernos') is-invalid @enderror" 
                                           style="background-color: #f1f5f9;" 
                                           autocomplete="off" 
                                           id="cuadernos" 
                                           type="text" 
                                           name="cuadernos" 
                                           value="{{ old('cuadernos') }}" 
                                           readonly>
                                    @error('cuadernos')
                                        <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-3">
                                <div class="form-group-modern" style="margin-bottom: 0;">
                                    <label for="folios">Folios</label>
                                    <input class="form-control @error('folios') is-invalid @enderror" 
                                           style="background-color: #f1f5f9;" 
                                           autocomplete="off" 
                                           id="folios" 
                                           type="text" 
                                           name="folios" 
                                           value="{{ old('folios') }}" 
                                           readonly>
                                    @error('folios')
                                        <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6">
                                <div class="form-group-modern" style="margin-bottom: 0;">
                                    <label for="delito">Delito / Asunto</label>
                                    <input class="form-control @error('delito') is-invalid @enderror" 
                                           style="background-color: #f1f5f9;" 
                                           autocomplete="off" 
                                           id="delito" 
                                           type="text" 
                                           name="delito" 
                                           value="{{ old('delito') }}" 
                                           readonly>
                                    @error('delito')
                                        <div class="text-danger" style="font-size: 11px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 10px; padding-top: 8px; border-top: 1px dashed var(--exp-border); font-size: 11.5px; color: #64748b;">
                            <div class="col-xs-12 col-sm-6">
                                <i class="fa fa-user-plus text-primary"></i> Creado por: <strong id="modal_creado_por" style="color: #1e293b;">-</strong>
                            </div>
                            <div class="col-xs-12 col-sm-6 text-right">
                                <i class="fa fa-pencil text-warning"></i> Última edición: <strong id="modal_editado_por" style="color: #1e293b;">-</strong>
                            </div>
                        </div>
                    </div>

                    <!-- DATOS DEL SOLICITANTE / FUNCIONARIO -->
                    <div class="modal-section-card">
                        <div class="modal-section-title">
                            <i class="fa fa-user"></i> Datos del Solicitante / Despacho
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-5">
                                <div class="form-group-modern">
                                    <label for="prestado_a_cedula">
                                        Cédula Funcionario <span class="req">*</span>
                                        @if(auth()->check() && auth()->user()->cedula)
                                            <a href="javascript:void(0)" id="btn-usar-mi-cedula" class="pull-right" style="font-size: 11px; font-weight: 700; color: #003f75; text-transform: none;">
                                                <i class="fa fa-user"></i> Cargar mis datos
                                            </a>
                                        @endif
                                    </label>
                                    <div class="input-group">
                                        <input class="form-control @error('prestado_a_cedula') is-invalid @enderror" 
                                               placeholder="Ingrese documento" 
                                               autocomplete="off" 
                                               type="number" 
                                               name="prestado_a_cedula" 
                                               id="prestado_a_cedula" 
                                               value="{{ old('prestado_a_cedula') }}" 
                                               required>
                                        <span class="input-group-btn">
                                            <button class="btn btn-modern btn-modern-primary" 
                                                    style="height: 38px; border-radius: 0 var(--exp-radius-sm) var(--exp-radius-sm) 0; padding: 0 14px;" 
                                                    type="button" 
                                                    id="btn-buscar-cedula" 
                                                    title="Buscar en base de datos de funcionarios">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                    @error('prestado_a_cedula')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-7">
                                <div class="form-group-modern">
                                    <label for="prestado_a_nombre">Nombre del Funcionario <span class="req">*</span></label>
                                    <input class="form-control @error('prestado_a_nombre') is-invalid @enderror" 
                                           placeholder="Nombre completo" 
                                           autocomplete="off" 
                                           type="text" 
                                           name="prestado_a_nombre" 
                                           id="prestado_a_nombre" 
                                           value="{{ old('prestado_a_nombre') }}" 
                                           required>
                                    @error('prestado_a_nombre')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-8">
                                <div class="form-group-modern">
                                    <label for="prestado_a_despacho">Despacho / Juzgado Solicitante <span class="req">*</span></label>
                                    <select class="form-control select2 @error('prestado_a_despacho') is-invalid @enderror" 
                                            style="width:100%" 
                                            name="prestado_a_despacho" 
                                            id="prestado_a_despacho" 
                                            required>
                                        <option value="">Seleccione Despacho</option>
                                        @foreach($despachos as $key => $value)
                                            <option value="{{ $key }}" @selected(old('prestado_a_despacho') == $key)>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('prestado_a_despacho')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-4">
                                <div class="form-group-modern">
                                    <label for="fecha_esperada_devolucion">Devolución Estimada</label>
                                    <input class="form-control @error('fecha_esperada_devolucion') is-invalid @enderror" 
                                           type="date" 
                                           name="fecha_esperada_devolucion" 
                                           id="fecha_esperada_devolucion" 
                                           value="{{ old('fecha_esperada_devolucion') }}">
                                    @error('fecha_esperada_devolucion')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12">
                                <div class="form-group-modern" style="margin-bottom: 0;">
                                    <label for="observaciones">Observaciones del Préstamo</label>
                                    <textarea class="form-control @error('observaciones') is-invalid @enderror" 
                                              rows="2" 
                                              placeholder="Motivo del préstamo, folios entregados, persona autorizada..." 
                                              id="observaciones" 
                                              name="observaciones">{{ old('observaciones') }}</textarea>
                                    @error('observaciones')
                                        <div class="text-danger" style="font-size: 11px; margin-top: 4px;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="font-weight: 600; border-radius: var(--exp-radius-sm); padding: 8px 18px;">
                        <i class="fa fa-times"></i> Cancelar
                    </button>
                    <button class="btn btn-modern btn-modern-success" type="submit" style="padding: 10px 22px;">
                        <i class="fa fa-check"></i> Confirmar Préstamo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Inicializar Select2 al abrir el modal de forma segura sin duplicar
    $('#exampleModal').on('shown.bs.modal', function () {
        if (typeof initSelect2Safely === 'function') {
            initSelect2Safely($('#prestado_a_despacho'), {
                dropdownParent: $('#exampleModal'),
                width: '100%',
                placeholder: 'Seleccione Despacho'
            });
        }
    });

    function buscarEmpleadoPrestamo(cedula) {
        if (!cedula || cedula.trim().length < 3) return;

        var $btn = $('#btn-buscar-cedula');
        var originalHtml = $btn.html();
        $btn.html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);

        var searchUrl = "{{ route('reporte.danos.buscar_empleado') }}";
        if (window.location.protocol === "https:" && searchUrl.startsWith("http:")) {
            searchUrl = searchUrl.replace(/^http:/, "https:");
        }

        $.ajax({
            url: searchUrl,
            type: 'GET',
            data: { cedula: cedula.trim() },
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(data) {
                $btn.html(originalHtml).prop('disabled', false);

                if (data.encontrado) {
                    $('#prestado_a_nombre').val(data.nombre_completo);

                    var juzgadoCodigo = data.codigo_juzgado || data.cod_despacho || data.cod_dependencia || '';
                    var juzgadoNombre = data.juzgado || data.dependencia_titular || '';
                    var $select = $('#prestado_a_despacho');
                    var matched = false;

                    // 1. Intentar por código exacto en las opciones existentes
                    if (juzgadoCodigo && $select.find("option[value='" + juzgadoCodigo + "']").length > 0) {
                        $select.val(juzgadoCodigo).trigger('change');
                        matched = true;
                    }

                    // 2. Intentar por cod_despacho si es diferente
                    if (!matched && data.cod_despacho && $select.find("option[value='" + data.cod_despacho + "']").length > 0) {
                        $select.val(data.cod_despacho).trigger('change');
                        matched = true;
                    }

                    // 3. Intentar por cod_dependencia si es diferente
                    if (!matched && data.cod_dependencia && $select.find("option[value='" + data.cod_dependencia + "']").length > 0) {
                        $select.val(data.cod_dependencia).trigger('change');
                        matched = true;
                    }

                    // 4. Intentar por coincidencia en el texto de las opciones
                    if (!matched && juzgadoNombre) {
                        var searchTxt = juzgadoNombre.trim().toLowerCase();
                        $select.find("option").each(function() {
                            var optTxt = $(this).text().trim().toLowerCase();
                            if (optTxt && (optTxt === searchTxt || optTxt.indexOf(searchTxt) !== -1 || searchTxt.indexOf(optTxt) !== -1)) {
                                $select.val($(this).val()).trigger('change');
                                matched = true;
                                return false; // break
                            }
                        });
                    }

                    // 5. Si el despacho del empleado no estaba en el select, agregarlo dinámicamente y seleccionarlo
                    if (!matched && juzgadoNombre) {
                        var valId = juzgadoCodigo || juzgadoNombre;
                        var newOption = new Option(juzgadoNombre, valId, true, true);
                        $select.append(newOption).trigger('change');
                        matched = true;
                    }
                } else {
                    alert("No se encontró ningún empleado con la cédula " + cedula + ". Puede ingresar el nombre y despacho manualmente.");
                }
            },
            error: function(err) {
                $btn.html(originalHtml).prop('disabled', false);
                console.error("Error al buscar empleado:", err);
            }
        });
    }

    // Botón de búsqueda por cédula
    $('#btn-buscar-cedula').on('click', function() {
        var ced = $('#prestado_a_cedula').val();
        buscarEmpleadoPrestamo(ced);
    });

    // Buscar al presionar Enter en el input de cédula
    $('#prestado_a_cedula').on('keydown', function(e) {
        if (e.which === 13 || e.keyCode === 13) {
            e.preventDefault();
            buscarEmpleadoPrestamo($(this).val());
        }
    });

    // Buscar automáticamente al salir del campo de cédula si tiene al menos 3 dígitos
    $('#prestado_a_cedula').on('blur', function() {
        var ced = $(this).val();
        if (ced && ced.trim().length >= 3 && !$('#prestado_a_nombre').val()) {
            buscarEmpleadoPrestamo(ced);
        }
    });

    // Botón directo "Cargar mis datos"
    $('#btn-usar-mi-cedula').on('click', function() {
        @if(auth()->check() && auth()->user()->cedula)
            var miCedula = "{{ auth()->user()->cedula }}";
            $('#prestado_a_cedula').val(miCedula);
            buscarEmpleadoPrestamo(miCedula);
        @endif
    });
});
</script>
