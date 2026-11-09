@extends('layouts.usuarios')

@section('title', 'Nueva Solicitud de Ingreso - Archivo / Britilana')

@section('content')
<div class="content-wrapper" style="min-height: 850px; background-color: #f8fafc; padding: 20px;">
    <section class="content-header" style="padding-bottom: 15px;">
        <div class="row">
            <div class="col-md-8">
                <h1 style="font-size: 24px; font-weight: 700; color: #1e293b; margin: 0;">
                    <i class="fa fa-file-text-o text-primary"></i> Solicitud de Ingreso y Retiro de Expedientes
                </h1>
                <p style="color: #64748b; margin-top: 5px; font-size: 14px;">
                    Formato oficial para visita, consulta o retiro de expedientes en <strong>Palacio de Justicia</strong> y <strong>Britilana (Bodega / Edificio)</strong>.
                </p>
            </div>
            <div class="col-md-4 text-right" style="padding-top: 10px;">
                <a href="{{ route('usuario.solicitudexpedientes.usuario.index') }}" class="btn btn-default" style="border-radius: 6px; font-weight: 600;">
                    <i class="fa fa-arrow-left"></i> Volver a mis solicitudes
                </a>
            </div>
        </div>
    </section>

    <section class="content" style="padding: 0;">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible" style="border-radius: 6px; border-left: 5px solid #dc2626;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-ban"></i> Por favor verifique los siguientes errores:</h4>
                <ul style="margin-bottom: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('usuario.solicitudexpedientes.usuario.store') }}" method="POST" id="formSolicitudIngreso" onsubmit="return validarFormulario();">
            @csrf

            <!-- TARJETA 1: UBICACIÓN Y FECHA -->
            <div class="box box-primary" style="border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px;">
                <div class="box-header with-border" style="background-color: #f1f5f9; padding: 12px 18px;">
                    <h3 class="box-title" style="font-size: 16px; font-weight: 700; color: #0f172a;">
                        <i class="fa fa-map-marker text-primary"></i> 1. Sede y Fecha de la Visita
                    </h3>
                </div>
                <div class="box-body" style="padding: 20px;">
                    <div class="row">
                        <div class="col-md-7">
                            <label style="font-weight: 700; color: #334155; font-size: 14px;">
                                Sede a la que Ingresará <span class="text-danger">*</span>:
                            </label>
                            <div style="display: flex; gap: 15px; margin-top: 8px; flex-wrap: wrap;">
                                @foreach($sedes as $s)
                                    <label class="sede-card" style="flex: 1; min-width: 200px; border: 2px solid {{ old('sede') == $s ? '#0284c7' : '#cbd5e1' }}; border-radius: 8px; padding: 12px 16px; cursor: pointer; transition: all 0.2s; background: {{ old('sede') == $s ? '#f0f9ff' : '#ffffff' }};">
                                        <input type="radio" name="sede" value="{{ $s }}" {{ old('sede') == $s ? 'checked' : '' }} style="margin-right: 8px;" onchange="actualizarEstiloSede();" required>
                                        <strong style="color: #0f172a; font-size: 13px;">{{ $s }}</strong>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #003f75; padding: 14px 16px; border-radius: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.04);">
                                <label style="font-weight: 700; color: #003f75; font-size: 14px; margin-bottom: 6px; display: block;">
                                    <i class="fa fa-calendar-check-o" style="color: #003f75;"></i> Asignación de Fecha de Asistencia:
                                </label>
                                <p style="margin: 0; font-size: 13px; color: #334155; line-height: 1.45;">
                                    La fecha de visita <strong>será programada y asignada por la Oficina Judicial / Archivo Central</strong> de acuerdo al alistamiento de los expedientes.
                                </p>
                                <div style="margin-top: 10px; padding-top: 8px; border-top: 1px dashed #cbd5e1; font-size: 12px; color: #003f75; font-weight: 600;">
                                    <i class="fa fa-envelope-o"></i> Recibirá la confirmación con la fecha oficial en el correo de su despacho: <strong style="color: #003f75;">{{ $emailUsuario }}</strong>.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TARJETA 2: DATOS DEL DESPACHO Y DEL EMPLEADO QUE ASISTE -->
            <div class="box box-info" style="border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px;">
                <div class="box-header with-border" style="background-color: #f1f5f9; padding: 12px 18px;">
                    <h3 class="box-title" style="font-size: 16px; font-weight: 700; color: #0f172a;">
                        <i class="fa fa-user-circle text-info"></i> 2. Datos del Despacho y Funcionario que Ingresa
                    </h3>
                </div>
                <div class="box-body" style="padding: 20px;">
                    <div class="row">
                        <!-- Despacho / Juzgado -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-weight: 600; color: #475569;">Juzgado / Despacho Solicitante:</label>
                                <input type="text" class="form-control" value="{{ $juzgado }}" readonly style="background-color: #f8fafc; font-weight: 700; color: #1e293b;">
                                <small class="text-muted">Tomado de su cuenta de usuario autenticada.</small>
                            </div>
                        </div>
                        <!-- Cédula Usuario Autenticado -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-weight: 600; color: #475569;">Cédula Usuario Autenticado:</label>
                                <input type="text" name="cedula_usuario" class="form-control" value="{{ old('cedula_usuario', $cedulaUsuario) }}" readonly style="background-color: #f8fafc; font-weight: 600;">
                            </div>
                        </div>
                        <!-- Correo Electrónico -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-weight: 600; color: #475569;">Correo Institucional:</label>
                                <input type="text" class="form-control" value="{{ $emailUsuario }}" readonly style="background-color: #f8fafc; color: #334155;">
                            </div>
                        </div>
                    </div>

                    <hr style="margin: 15px 0; border-color: #e2e8f0;">

                    <div class="row">
                        <!-- Cédula Empleado que Asiste -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label style="font-weight: 700; color: #1e293b;">Cédula del Empleado que Ingresará <span class="text-danger">*</span>:</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-id-card"></i></span>
                                    <input type="text" name="cedula_empleado" class="form-control" 
                                           placeholder="Ej: 1144123456" value="{{ old('cedula_empleado') }}" 
                                           maxlength="20" required style="font-weight: 600;">
                                </div>
                            </div>
                        </div>
                        <!-- Nombre Empleado que Asiste -->
                        <div class="col-md-5">
                            <div class="form-group">
                                <label style="font-weight: 700; color: #1e293b;">Nombre Completo del Empleado del Juzgado <span class="text-danger">*</span>:</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input type="text" name="nombre_empleado" class="form-control" 
                                           placeholder="Ej: JUAN PÉREZ GÓMEZ" value="{{ old('nombre_empleado') }}" 
                                           style="text-transform: uppercase; font-weight: 600;" required>
                                </div>
                            </div>
                        </div>
                        <!-- Personal Requerido / Acompañante opcional -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label style="font-weight: 600; color: #475569;">Personal Requerido (Opcional):</label>
                                <input type="text" name="personal_requerido" class="form-control" 
                                       placeholder="Ej: 1 Funcionario" value="{{ old('personal_requerido') }}" 
                                       style="text-transform: uppercase;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TARJETA 3: LISTADO DE EXPEDIENTES (MULTI-EXPEDIENTE) -->
            <div class="box box-success" style="border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 25px;">
                <div class="box-header with-border" style="background-color: #f1f5f9; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 class="box-title" style="font-size: 16px; font-weight: 700; color: #0f172a; margin: 0;">
                            <i class="fa fa-folder-open text-success"></i> 3. Relación de Expedientes a Solicitar en la Visita
                        </h3>
                        <p style="color: #64748b; font-size: 12px; margin: 3px 0 0 0;">
                            Puede solicitar varios expedientes en una misma visita. <strong>El número de radicación debe tener exactamente 23 dígitos numéricos obligatorios.</strong>
                        </p>
                    </div>
                    <button type="button" class="btn btn-sm btn-success" onclick="agregarFilaExpediente();" style="font-weight: 700; border-radius: 4px; box-shadow: 0 2px 4px rgba(22, 163, 74, 0.3);">
                        <i class="fa fa-plus-circle"></i> + Agregar Otro Expediente
                    </button>
                </div>
                <div class="box-body no-padding table-responsive">
                    <table class="table table-bordered table-striped" id="tablaExpedientes" style="margin-bottom: 0;">
                        <thead style="background-color: #1e293b; color: #ffffff;">
                            <tr>
                                <th style="width: 40px; text-align: center; vertical-align: middle;">#</th>
                                <th style="min-width: 250px; vertical-align: middle;">
                                    Radicación <span class="text-danger">* (23 Dígitos)</span>
                                </th>
                                <th style="min-width: 170px; vertical-align: middle;">Demandante(s)</th>
                                <th style="min-width: 170px; vertical-align: middle;">Demandado(s)</th>
                                <th style="width: 110px; vertical-align: middle;">Bodega</th>
                                <th style="width: 110px; vertical-align: middle;">Caja Número</th>
                                <th style="width: 140px; vertical-align: middle;">Fecha Archivo</th>
                                <th style="width: 50px; text-align: center; vertical-align: middle;">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyExpedientes">
                            <!-- Filas dinámicas -->
                        </tbody>
                    </table>
                </div>
                <div class="box-footer" style="background-color: #f8fafc; padding: 12px 18px;">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <button type="button" class="btn btn-default" onclick="agregarFilaExpediente();" style="border-radius: 4px; font-weight: 600;">
                                <i class="fa fa-plus"></i> Agregar otra fila de expediente
                            </button>
                        </div>
                        <div class="col-md-6 text-right">
                            <span style="font-size: 14px; font-weight: 600; color: #475569;">
                                Total expedientes en esta solicitud: <strong id="lblTotalExpedientes" style="color: #0284c7; font-size: 16px;">0</strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BOTONES DE ACCIÓN -->
            <div class="row" style="margin-bottom: 30px;">
                <div class="col-md-12 text-right">
                    <a href="{{ route('usuario.solicitudexpedientes.usuario.index') }}" class="btn btn-default btn-lg" style="margin-right: 10px; border-radius: 6px;">
                        Cancelar
                    </a>
                    <button type="submit" id="btnGuardarSolicitud" class="btn btn-primary btn-lg" style="border-radius: 6px; font-weight: 700; padding: 12px 30px; box-shadow: 0 4px 6px -1px rgba(2, 132, 199, 0.4);">
                        <i class="fa fa-send"></i> Enviar Solicitud de Ingreso
                    </button>
                </div>
            </div>
        </form>
    </section>
</div>

@push('scripts')
<script>
    let contadorExpedientes = 0;

    function actualizarEstiloSede() {
        const radios = document.querySelectorAll('input[name="sede"]');
        radios.forEach(r => {
            const label = r.closest('label');
            if (r.checked) {
                label.style.borderColor = '#0284c7';
                label.style.backgroundColor = '#f0f9ff';
            } else {
                label.style.borderColor = '#cbd5e1';
                label.style.backgroundColor = '#ffffff';
            }
        });
    }

    function agregarFilaExpediente(datos = {}) {
        contadorExpedientes++;
        const tbody = document.getElementById('tbodyExpedientes');
        const fila = document.createElement('tr');
        fila.id = `fila-exp-${contadorExpedientes}`;
        fila.style.verticalAlign = 'middle';

        const radicacionVal = datos.radicacion || '';
        const demandanteVal = datos.demandante || '';
        const demandadoVal = datos.demandado || '';
        const bodegaVal = datos.bodega || '';
        const cajaVal = datos.caja_numero || '';
        const fechaArchivoVal = datos.fecha_archivo || '';

        fila.innerHTML = `
            <td style="text-align: center; vertical-align: middle; font-weight: 700; color: #475569;" class="num-item">
                ${contadorExpedientes}
            </td>
            <td>
                <div style="position: relative;">
                    <input type="text" name="expedientes[${contadorExpedientes}][radicacion]" 
                           id="rad-${contadorExpedientes}"
                           class="form-control input-radicacion" 
                           placeholder="23 dígitos numéricos" 
                           value="${radicacionVal}" 
                           maxlength="23"
                           style="font-family: monospace; font-size: 14px; letter-spacing: 1px; font-weight: 700;"
                           oninput="validarRadicacionInput(this, ${contadorExpedientes});" 
                           required>
                    <small id="rad-hint-${contadorExpedientes}" style="display: block; font-size: 11px; margin-top: 3px; font-weight: 600; color: #dc2626;">
                        <i class="fa fa-info-circle"></i> Debe tener exactamente 23 dígitos (<span id="rad-count-${contadorExpedientes}">0</span>/23)
                    </small>
                </div>
            </td>
            <td>
                <input type="text" name="expedientes[${contadorExpedientes}][demandante]" 
                       class="form-control" 
                       placeholder="Demandante(s)" 
                       value="${demandanteVal}" 
                       style="text-transform: uppercase;">
            </td>
            <td>
                <input type="text" name="expedientes[${contadorExpedientes}][demandado]" 
                       class="form-control" 
                       placeholder="Demandado(s)" 
                       value="${demandadoVal}" 
                       style="text-transform: uppercase;">
            </td>
            <td>
                <input type="text" name="expedientes[${contadorExpedientes}][bodega]" 
                       class="form-control" 
                       placeholder="Ej: B1" 
                       value="${bodegaVal}" 
                       style="text-transform: uppercase;">
            </td>
            <td>
                <input type="text" name="expedientes[${contadorExpedientes}][caja_numero]" 
                       class="form-control" 
                       placeholder="Ej: 145" 
                       value="${cajaVal}" 
                       style="text-transform: uppercase;">
            </td>
            <td>
                <input type="date" name="expedientes[${contadorExpedientes}][fecha_archivo]" 
                       class="form-control" 
                       value="${fechaArchivoVal}">
            </td>
            <td style="text-align: center; vertical-align: middle;">
                <button type="button" class="btn btn-sm btn-danger btn-eliminar-fila" onclick="eliminarFilaExpediente(${contadorExpedientes});" title="Eliminar fila" style="border-radius: 4px;">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        `;

        tbody.appendChild(fila);
        actualizarNumeracion();

        // Validar si traía datos previos
        const inputRad = document.getElementById(`rad-${contadorExpedientes}`);
        if (inputRad && inputRad.value) {
            validarRadicacionInput(inputRad, contadorExpedientes);
        }
    }

    function eliminarFilaExpediente(idx) {
        const filas = document.querySelectorAll('#tbodyExpedientes tr');
        if (filas.length <= 1) {
            alert('Debe incluir al menos un expediente en la solicitud.');
            return;
        }

        const fila = document.getElementById(`fila-exp-${idx}`);
        if (fila) {
            fila.remove();
            actualizarNumeracion();
        }
    }

    function actualizarNumeracion() {
        const items = document.querySelectorAll('#tbodyExpedientes tr .num-item');
        items.forEach((td, i) => {
            td.textContent = (i + 1);
        });
        document.getElementById('lblTotalExpedientes').textContent = items.length;
    }

    function validarRadicacionInput(input, idx) {
        // Solo permitir números
        let val = input.value.replace(/\D/g, '');
        if (val.length > 23) {
            val = val.substring(0, 23);
        }
        input.value = val;

        const countSpan = document.getElementById(`rad-count-${idx}`);
        const hint = document.getElementById(`rad-hint-${idx}`);
        if (countSpan) countSpan.textContent = val.length;

        if (val.length === 23) {
            input.style.borderColor = '#16a34a';
            input.style.backgroundColor = '#f0fdf4';
            if (hint) {
                hint.style.color = '#16a34a';
                hint.innerHTML = '<i class="fa fa-check-circle"></i> Radicación correcta (23 dígitos)';
            }
        } else {
            input.style.borderColor = '#dc2626';
            input.style.backgroundColor = '#fef2f2';
            if (hint) {
                hint.style.color = '#dc2626';
                hint.innerHTML = `<i class="fa fa-exclamation-triangle"></i> Falta(n) ${23 - val.length} dígito(s) para completar los 23 obligatorios (${val.length}/23)`;
            }
        }
    }

    function validarFormulario() {
        const radInputs = document.querySelectorAll('.input-radicacion');
        if (radInputs.length === 0) {
            alert('Debe agregar al menos un expediente a la solicitud.');
            return false;
        }

        let errores = [];
        radInputs.forEach((input, index) => {
            const val = input.value.trim();
            if (val.length !== 23 || !/^\d{23}$/.test(val)) {
                errores.push(`El expediente #${index + 1} tiene ${val.length} dígitos. Debe tener exactamente 23 dígitos numéricos.`);
                input.focus();
            }
        });

        if (errores.length > 0) {
            alert("No es posible enviar la solicitud:\n\n" + errores.join("\n"));
            return false;
        }

        const btn = document.getElementById('btnGuardarSolicitud');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Guardando Solicitud...';
        }

        return true;
    }

    // Inicializar con 1 fila o con datos de old()
    document.addEventListener('DOMContentLoaded', function() {
        @if(old('expedientes'))
            const expedientesOld = @json(old('expedientes'));
            Object.values(expedientesOld).forEach(exp => {
                agregarFilaExpediente(exp);
            });
        @else
            agregarFilaExpediente();
        @endif
    });
</script>
@endpush
@endsection
