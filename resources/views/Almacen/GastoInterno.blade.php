@extends('layouts.Almacen.Almacen')

@section('title', 'Solicitud & Gasto Interno - Almacén')
@section('cabecera', 'SOLICITUD Y GASTO INTERNO DE ALMACÉN')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- CABECERA INFORMATIVA -->
<div class="card-almacen-solid" style="margin-bottom: 20px;">
    <div class="row" style="align-items: center;">
        <div class="col-xs-12 col-md-8">
            <h3 style="margin-top: 0; margin-bottom: 6px; font-weight: 700; color: #004182; font-size: 19px;">
                <i class="fa fa-shopping-cart"></i> Registro de Consumo y Pedido de Insumos - Almacén
            </h3>
            <p style="margin-bottom: 0; font-size: 13.5px; color: #475569;">
                Módulo para solicitar elementos de oficina o legalizar el gasto interno propio de la oficina de almacén para el circuito asignado.
            </p>
        </div>
        <div class="col-xs-12 col-md-4 text-right">
            <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 14px; display: inline-block; text-align: left;">
                <div style="font-size: 11.5px; color: #64748b; font-weight: 600;">CIRCUITO ASIGNADO:</div>
                <div style="font-size: 15px; font-weight: 700; color: #004182;">
                    <i class="fa fa-map-marker text-primary"></i> {{ $circuito }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- PANEL 1: SELECCIONAR Y AGREGAR ELEMENTO -->
    <div class="col-xs-12 col-md-5">
        <div class="card-almacen-solid" style="border-top-color: #0284c7;">
            <h4 class="card-title-solid" style="color: #0284c7;">
                <i class="fa fa-plus-circle"></i> Agregar Elemento al Pedido
            </h4>

            <form id="formAgregarElemento" onsubmit="return false;">
                <div class="form-group">
                    <label for="item-select"><i class="fa fa-cubes text-primary"></i> Elemento a Solicitar de su Inventario: <span class="text-danger">*</span></label>
                    <select id="item-select" class="form-control select2" style="width: 100%;">
                        <option value="">-- Seleccione Elemento de su Almacén --</option>
                        <option value="OTRO" data-stock="999999">OTRO (Especificar nombre)</option>
                        @foreach($inventario as $item)
                            <option value="{{ $item->descripcion }}" data-stock="{{ $item->stock }}">
                                {{ $item->descripcion }} (Disponible en almacén: {{ $item->stock }})
                            </option>
                        @endforeach
                    </select>
                    <div id="stock-info" style="display: none; margin-top: 6px;">
                        <span class="badge-solid badge-solid-green" style="font-size: 11.5px; padding: 4px 10px;">
                            <i class="fa fa-cubes"></i> Stock disponible en este almacén: <strong id="stock-val">0</strong> unidades
                        </span>
                    </div>
                </div>

                <div class="form-group" id="otro-input-container" style="display: none;">
                    <label for="otro-input"><i class="fa fa-pencil text-primary"></i> Nombre del Nuevo Elemento: <span class="text-danger">*</span></label>
                    <input type="text" id="otro-input" class="form-control" placeholder="Escriba la descripción del elemento...">
                </div>

                <div class="form-group">
                    <label for="item-cantidad"><i class="fa fa-sort-numeric-asc text-primary"></i> Cantidad a Retirar: <span class="text-danger">*</span></label>
                    <input type="number" id="item-cantidad" class="form-control" min="1" placeholder="Ej: 5" style="font-size: 15px; font-weight: 700;">
                </div>

                <div class="form-group">
                    <label for="item-observaciones"><i class="fa fa-comment-o text-primary"></i> Justificación / Observaciones:</label>
                    <textarea id="item-observaciones" class="form-control" rows="2" placeholder="Motivo del gasto o detalle del insumo..."></textarea>
                </div>

                <button type="button" id="btnAgregarItem" class="btn-solid-blue btn-block" style="height: 40px; justify-content: center;">
                    <i class="fa fa-plus"></i> Agregar al Borrador
                </button>
            </form>
        </div>
    </div>

    <!-- PANEL 2: TABLA DE ELEMENTOS EN BORRADOR -->
    <div class="col-xs-12 col-md-7">
        <div class="card-almacen-solid">
            <h4 class="card-title-solid">
                <i class="fa fa-list-alt text-primary"></i> Elementos en el Borrador Actual
            </h4>

            <div class="table-responsive">
                <table class="table-modern-blue" style="margin-bottom: 10px;">
                    <thead>
                        <tr>
                            <th>ELEMENTO</th>
                            <th style="width: 80px; text-align: center;">CANT. PEDIDA</th>
                            <th style="width: 105px; text-align: center;">CANT. A ENTREGAR</th>
                            <th>OBSERVACIONES</th>
                            <th style="width: 60px; text-align: center;">ACCIÓN</th>
                        </tr>
                    </thead>
                    <tbody id="items-borrador">
                        @if(!empty($solicitudes) && count($solicitudes) > 0)
                            @foreach($solicitudes as $sol)
                                <tr id="fila-item-{{ $sol->id }}">
                                    <td style="font-weight: 600; color: #1e293b;">{{ $sol->elemento }}</td>
                                    <td style="text-align: center; font-weight: 700; color: #004182;">{{ $sol->cantidad }}</td>
                                    <td style="text-align: center;">
                                        <input type="number" form="formFinalizarGasto" name="cantidad_entregada[{{ $sol->id }}]" 
                                               value="{{ $sol->cantidad_entregada ?? $sol->cantidad }}" min="1" max="{{ $sol->cantidad }}"
                                               class="form-control input-sm text-center input-cant-entregada" 
                                               style="height: 30px; font-weight: 700; color: #059669; border-color: #cbd5e1; padding: 2px 5px;" title="Cantidad efectiva entregada o a descontar">
                                    </td>
                                    <td style="font-size: 12.5px; color: #64748b;">{{ $sol->observaciones ?: 'Sin observaciones' }}</td>
                                    <td style="text-align: center;">
                                        <button type="button" class="btn-solid-danger btn-sm btn-eliminar-item" data-id="{{ $sol->id }}" title="Eliminar este ítem" style="padding: 4px 8px;">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr id="fila-vacia">
                                <td colspan="5" class="text-center" style="padding: 25px; color: #64748b;">
                                    <i class="fa fa-inbox fa-2x" style="display: block; margin-bottom: 6px; color: #cbd5e1;"></i>
                                    Aún no ha agregado elementos al borrador. Seleccione un elemento a la izquierda.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- FORMULARIO DE LEGALIZACIÓN / FINALIZACIÓN -->
            <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 16px; margin-top: 15px;">
                <h5 style="margin-top: 0; font-weight: 700; color: #004182; font-size: 14.5px; margin-bottom: 12px;">
                    <i class="fa fa-check-circle"></i> Datos del Responsable y Tipo de Registro
                </h5>

                <form action="{{ route('almacen.gasto.finalizar') }}" method="POST" id="formFinalizarGasto">
                    @csrf
                    <div class="row">
                        <div class="col-xs-12 col-sm-3 form-group">
                            <label for="cedula">Cédula: <span class="text-danger">*</span></label>
                            <input type="number" name="cedula" id="cedula" class="form-control" value="{{ old('cedula', auth()->user()->cedula) }}" required placeholder="Cédula">
                        </div>
                        <div class="col-xs-12 col-sm-3 form-group">
                            <label for="nombre">Nombre: <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', auth()->user()->name) }}" required placeholder="Nombre">
                        </div>
                        <div class="col-xs-12 col-sm-3 form-group">
                            <label for="apellido">Apellido: <span class="text-danger">*</span></label>
                            <input type="text" name="apellido" id="apellido" class="form-control" value="{{ old('apellido', auth()->user()->lastname ?? '') }}" required placeholder="Apellido">
                        </div>
                        <div class="col-xs-12 col-sm-3 form-group">
                            <label for="fecha_respuesta"><i class="fa fa-calendar text-primary"></i> Fecha Respuesta: <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="fecha_respuesta" id="fecha_respuesta" class="form-control" value="{{ date('Y-m-d\TH:i') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="observaciones_pedido"><i class="fa fa-comment-o text-primary"></i> Justificación / Observaciones Generales del Pedido:</label>
                        <textarea name="observaciones" id="observaciones_pedido" class="form-control" rows="2" placeholder="Motivo o justificación del pedido/gasto de insumos..."></textarea>
                    </div>

                    <div class="form-group" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 12px;">
                        <label style="margin-bottom: 6px;"><i class="fa fa-cogs text-primary"></i> Modalidad de Registro:</label>
                        <div class="radio" style="margin-top: 4px;">
                            <label style="font-weight: 600; color: #1e293b;">
                                <input type="radio" name="tipo_gasto" value="solicitud" checked>
                                <strong>Registrar Pedido de Insumos al Almacén</strong>
                                <br><small class="text-muted">Genera la solicitud interna en la bandeja de pendientes de su circuito para su posterior despacho formal.</small>
                            </label>
                        </div>
                        <div class="radio" style="margin-top: 6px; margin-bottom: 0;">
                            <label style="font-weight: 600; color: #1e293b;">
                                <input type="radio" name="tipo_gasto" value="inmediato">
                                <strong>Registrar Gasto Inmediato / Auto-consumo</strong>
                                <br><small class="text-muted">Descuenta inmediatamente del inventario y legaliza la salida registrando fecha de respuesta, cantidad entregada y responsable.</small>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-solid-green btn-block" id="btnFinalizar" style="height: 42px; font-size: 14px; font-weight: 700; justify-content: center;">
                        <i class="fa fa-send"></i> Registrar Pedido / Gasto de Almacén
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- HISTÓRICO RECIENTE DE GASTOS ESTE MES -->
@if(!empty($gastosMes) && count($gastosMes) > 0)
<div class="row" style="margin-top: 15px;">
    <div class="col-xs-12">
        <div class="card-almacen-solid">
            <h4 class="card-title-solid">
                <i class="fa fa-history text-primary"></i> Solicitudes y Gastos Registrados este Mes
            </h4>
            <div class="table-responsive">
                <table class="table-modern-blue">
                    <thead>
                        <tr>
                            <th style="width: 130px; text-align: center;">N° SEGUIMIENTO</th>
                            <th style="width: 105px;">FECHA SOLICITUD</th>
                            <th style="width: 105px;">FECHA RESPUESTA</th>
                            <th>ELEMENTO</th>
                            <th style="width: 85px; text-align: center;">SOLICITADO</th>
                            <th style="width: 85px; text-align: center;">ENTREGADO</th>
                            <th style="width: 105px; text-align: center;">ESTADO</th>
                            <th>OBSERVACIONES / CIERRE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($gastosMes as $gasto)
                            <tr>
                                <td style="text-align: center; vertical-align: middle;">
                                    <span class="badge-solid badge-solid-blue">{{ $gasto->num_seguimiento }}</span>
                                </td>
                                <td style="vertical-align: middle; font-size: 12px; color: #64748b;">
                                    {{ $gasto->fecha_solicitud }}
                                </td>
                                <td style="vertical-align: middle; font-size: 12px; color: #004182; font-weight: 600;">
                                    {{ $gasto->fecha_respuesta ?? 'Pendiente' }}
                                </td>
                                <td style="vertical-align: middle; font-weight: 600; color: #1e293b;">
                                    {{ $gasto->elemento }}
                                </td>
                                <td style="text-align: center; vertical-align: middle; font-weight: 700;">
                                    {{ $gasto->cantidad }}
                                </td>
                                <td style="text-align: center; vertical-align: middle; font-weight: 700; color: #059669;">
                                    {{ $gasto->cantidad_entregada ?? 'Pendiente' }}
                                </td>
                                <td style="text-align: center; vertical-align: middle;">
                                    @if(!empty($gasto->fecha_respuesta))
                                        <span class="badge-solid badge-solid-green"><i class="fa fa-check"></i> Legalizado</span>
                                    @else
                                        <span class="badge-solid badge-solid-amber"><i class="fa fa-clock-o"></i> En Trámite</span>
                                    @endif
                                </td>
                                <td style="vertical-align: middle; font-size: 12px; color: #64748b;">
                                    {{ $gasto->observacion_cierre ?: ($gasto->observaciones ?: 'Sin observaciones') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2').select2({ width: '100%' });
    }

    // Toggle input para "OTRO" y badge de stock disponible
    $('#item-select').on('change', function() {
        const val = $(this).val();
        const selectedOpt = $(this).find('option:selected');
        const stock = selectedOpt.data('stock');

        if (val === 'OTRO') {
            $('#otro-input-container').slideDown(150);
            $('#otro-input').focus();
            $('#stock-info').slideUp(150);
            $('#item-cantidad').removeAttr('max');
        } else if (val) {
            $('#otro-input-container').slideUp(150);
            $('#otro-input').val('');
            if (typeof stock !== 'undefined' && stock !== 999999) {
                $('#stock-val').text(stock);
                $('#stock-info').slideDown(150);
                $('#item-cantidad').attr('max', stock);
            } else {
                $('#stock-info').slideUp(150);
                $('#item-cantidad').removeAttr('max');
            }
        } else {
            $('#otro-input-container').slideUp(150);
            $('#otro-input').val('');
            $('#stock-info').slideUp(150);
            $('#item-cantidad').removeAttr('max');
        }
    });

    // 1. Agregar elemento vía AJAX
    $('#btnAgregarItem').on('click', function() {
        let elemento = $('#item-select').val();
        const selectedOpt = $('#item-select').find('option:selected');
        const maxStock = parseInt(selectedOpt.data('stock'), 10);

        if (elemento === 'OTRO') {
            elemento = $('#otro-input').val().trim();
            if (!elemento) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Elemento Requerido',
                    text: 'Debe especificar el nombre del elemento en el campo "OTRO".',
                    confirmButtonColor: '#004182'
                });
                $('#otro-input').focus();
                return;
            }
        }

        if (!elemento) {
            Swal.fire({
                icon: 'warning',
                title: 'Seleccione un Elemento',
                text: 'Por favor elija un elemento del catálogo de inventario de su almacén.',
                confirmButtonColor: '#004182'
            });
            return;
        }

        const cantidad = parseInt($('#item-cantidad').val(), 10);
        if (!cantidad || cantidad <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Cantidad Inválida',
                text: 'Ingrese una cantidad mayor a cero.',
                confirmButtonColor: '#004182'
            });
            $('#item-cantidad').focus();
            return;
        }

        // Validación de stock disponible
        if (elemento !== 'OTRO' && !isNaN(maxStock) && maxStock > 0 && cantidad > maxStock) {
            Swal.fire({
                icon: 'warning',
                title: 'Stock Insuficiente',
                text: 'La cantidad solicitada (' + cantidad + ') supera el stock disponible en su inventario (' + maxStock + ').',
                confirmButtonColor: '#004182'
            });
            $('#item-cantidad').focus();
            return;
        }

        const observaciones = $('#item-observaciones').val().trim();

        // Llamada AJAX
        $.ajax({
            url: "{{ route('almacen.gasto.save') }}",
            method: 'POST',
            data: {
                elemento: elemento,
                cantidad: cantidad,
                observaciones: observaciones,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('#btnAgregarItem').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Agregando...');
            },
            success: function(response) {
                $('#btnAgregarItem').prop('disabled', false).html('<i class="fa fa-plus"></i> Agregar al Borrador');

                if (response.error) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Atención',
                        text: response.error,
                        confirmButtonColor: '#004182'
                    });
                    return;
                }

                // Remover fila vacía si existe
                $('#fila-vacia').remove();

                // Agregar fila a la tabla
                const obsText = response.observaciones || 'Sin observaciones';
                $('#items-borrador').append(`
                    <tr id="fila-item-${response.id}">
                        <td style="font-weight: 600; color: #1e293b;">${response.elemento}</td>
                        <td style="text-align: center; font-weight: 700; color: #004182;">${response.cantidad}</td>
                        <td style="text-align: center;">
                            <input type="number" form="formFinalizarGasto" name="cantidad_entregada[${response.id}]" 
                                   value="${response.cantidad}" min="1" max="${response.cantidad}"
                                   class="form-control input-sm text-center input-cant-entregada" 
                                   style="height: 30px; font-weight: 700; color: #059669; border-color: #cbd5e1; padding: 2px 5px;" title="Cantidad efectiva entregada o a descontar">
                        </td>
                        <td style="font-size: 12.5px; color: #64748b;">${obsText}</td>
                        <td style="text-align: center;">
                            <button type="button" class="btn-solid-danger btn-sm btn-eliminar-item" data-id="${response.id}" title="Eliminar este ítem" style="padding: 4px 8px;">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);

                // Limpiar campos
                $('#item-select').val('').trigger('change');
                $('#otro-input').val('');
                $('#otro-input-container').hide();
                $('#item-cantidad').val('');
                $('#item-observaciones').val('');

                toast.fire({
                    icon: 'success',
                    title: 'Elemento agregado al borrador'
                });
            },
            error: function(xhr) {
                $('#btnAgregarItem').prop('disabled', false).html('<i class="fa fa-plus"></i> Agregar al Borrador');
                let errorMsg = 'No se pudo agregar el elemento.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg,
                    confirmButtonColor: '#004182'
                });
            }
        });
    });

    // 2. Eliminar ítem del borrador
    $(document).on('click', '.btn-eliminar-item', function() {
        const id = $(this).data('id');
        const fila = $(`#fila-item-${id}`);

        Swal.fire({
            title: '¿Eliminar elemento?',
            text: '¿Desea quitar este elemento del borrador actual?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Sí, quitar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('almacen/gasto-interno/eliminar') }}/" + id,
                    method: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        fila.fadeOut(200, function() {
                            $(this).remove();
                            if ($('#items-borrador tr').length === 0) {
                                $('#items-borrador').html(`
                                    <tr id="fila-vacia">
                                        <td colspan="5" class="text-center" style="padding: 25px; color: #64748b;">
                                            <i class="fa fa-inbox fa-2x" style="display: block; margin-bottom: 6px; color: #cbd5e1;"></i>
                                            Aún no ha agregado elementos al borrador. Seleccione un elemento a la izquierda.
                                        </td>
                                    </tr>
                                `);
                            }
                        });
                        toast.fire({
                            icon: 'info',
                            title: 'Elemento eliminado del borrador'
                        });
                    }
                });
            }
        });
    });

    // 3. Confirmación antes de formalizar el gasto
    $('#formFinalizarGasto').on('submit', function(e) {
        if ($('#items-borrador tr#fila-vacia').length > 0 || $('#items-borrador tr').length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Borrador Vacío',
                text: 'Debe agregar al menos un elemento a la lista antes de formalizar el gasto.',
                confirmButtonColor: '#004182'
            });
            return false;
        }

        e.preventDefault();
        const form = this;
        const tipoGasto = $('input[name="tipo_gasto"]:checked').val();
        const tipoTexto = (tipoGasto === 'inmediato') ? 'legalizado inmediatamente con descuento de inventario' : 'enviado como pedido formal a la bandeja de solicitudes de su circuito';
        const tituloModal = (tipoGasto === 'inmediato') ? '¿Confirmar Gasto Directo de Almacén?' : '¿Confirmar Pedido de Insumos al Almacén?';

        Swal.fire({
            title: tituloModal,
            html: `Se procesará el requerimiento de insumos de su almacén.<br><br><b>Modalidad:</b> El requerimiento será <u>${tipoTexto}</u>.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa fa-check"></i> Sí, confirmar y registrar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Sincronizar cantidades a entregar dentro del formulario antes del envío
                $('.input-cant-entregada').each(function() {
                    const name = $(this).attr('name');
                    const val = $(this).val();
                    if ($('#formFinalizarGasto input[name="' + name + '"]').length === 0) {
                        $('<input>').attr({
                            type: 'hidden',
                            name: name,
                            value: val
                        }).appendTo('#formFinalizarGasto');
                    } else {
                        $('#formFinalizarGasto input[name="' + name + '"]').val(val);
                    }
                });

                Swal.fire({
                    title: 'Procesando registro...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                form.submit();
            }
        });
    });
});
</script>

@endsection
