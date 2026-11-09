@extends('layouts.Almacen.Almacen')

@section('title', 'Atender Solicitud - Almacén')
@section('cabecera', 'TRAMITAR Y ATENDER SOLICITUD DE ALMACÉN')

@section('content') 

@if(!empty($Solicitudes) && count($Solicitudes) > 0)
    @php
        $primera = $Solicitudes[0];
        $nombreDespacho = $primera->NomDespacho?->nombreDespacho ?? ($primera->despacho ?: 'Despacho No Identificado');
    @endphp

    <!-- TARJETA CABECERA: DATOS DEL DESPACHO Y SEGUIMIENTO -->
    <div class="card-almacen-solid" style="margin-bottom: 25px;">
        <div class="row" style="align-items: center;">
            <div class="col-xs-12 col-md-7">
                <h3 style="margin-top: 0; margin-bottom: 8px; font-weight: 700; color: #004182; font-size: 20px;">
                    <i class="fa fa-university"></i> {{ $nombreDespacho }}
                </h3>
                <p style="margin-bottom: 4px; font-size: 14px; color: #475569;">
                    <strong>Código del Despacho:</strong> <span class="badge-solid badge-solid-blue">{{ $primera->id_despacho }}</span>
                    @if(!empty($primera->circuito))
                        &nbsp;|&nbsp; <strong>Circuito:</strong> <span class="badge-solid badge-solid-slate">{{ $primera->circuito }}</span>
                    @endif
                </p>
                <p style="margin-bottom: 0; font-size: 13.5px; color: #64748b;">
                    <i class="fa fa-calendar"></i> <strong>Fecha Solicitud:</strong> {{ $primera->fecha_solicitud }}
                </p>
            </div>

            <div class="col-xs-12 col-md-5" style="border-left: 2px solid #e2e8f0; padding-left: 20px;">
                <div style="background: #f8fafc; border-radius: 6px; padding: 12px 16px; border: 1px solid #cbd5e1;">
                    <p style="margin-bottom: 4px; font-size: 13px; color: #334155;">
                        <i class="fa fa-barcode text-primary"></i> <strong>N° SEGUIMIENTO:</strong> 
                        <span style="font-weight: 700; color: #004182; font-size: 15px;">{{ $primera->num_seguimiento }}</span>
                    </p>
                    <p style="margin-bottom: 4px; font-size: 13px; color: #334155;">
                        <i class="fa fa-user text-primary"></i> <strong>Titular:</strong> {{ $primera->nombre }} {{ $primera->apellido }}
                    </p>
                    <p style="margin-bottom: 4px; font-size: 13px; color: #334155;">
                        <i class="fa fa-id-card text-primary"></i> <strong>Cédula:</strong> {{ $primera->cedula }}
                    </p>
                    <p style="margin-bottom: 0; font-size: 13px; color: #334155;">
                        <i class="fa fa-user-circle text-primary"></i> <strong>Atendido por:</strong> 
                        <span class="badge-solid badge-solid-green">{{ $primera->quien_atendio ?: auth()->user()->name }}</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top: 15px; padding-top: 12px; border-top: 1px solid #f1f5f9;">
            <div class="col-xs-12 text-right">
                <a href="{{ route('generate.csv.solicitud', ['num_seguimiento' => $primera->num_seguimiento]) }}" class="btn-solid-blue btn-sm" style="text-decoration: none;" title="Descargar CSV del pedido">
                    <i class="fa fa-file-excel-o"></i> Generar CSV del Pedido
                </a>
            </div>
        </div>
    </div>

    <!-- FORMULARIO PRINCIPAL DE ENTREGA Y CIERRE -->
    <form method="POST" action="{{ route('almacen.Elementos.Notificacion') }}" id="form-entrega">
        @csrf
        <input type="hidden" name="id" value="{{ $primera->num_seguimiento }}">
        <input type="hidden" name="despacho_id" value="{{ $primera->id_despacho }}">
        <input type="hidden" name="despacho" id="despachoHidden" value="{{ $primera->id_despacho }}">

        <!-- TABLA DE ELEMENTOS SOLICITADOS -->
        <div class="card-almacen-solid" style="padding: 0; overflow: hidden; border-top-color: #0284c7;">
            <div style="padding: 14px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <h4 style="margin: 0; font-weight: 700; color: #004182; font-size: 15px;">
                    <i class="fa fa-list"></i> Elementos Solicitados por el Despacho
                </h4>
                <small class="text-muted"><i class="fa fa-info-circle"></i> Ingrese la cantidad entregada para cada ítem</small>
            </div>

            <div class="table-responsive">
                <table id="table9" class="table-modern-blue" style="margin-bottom: 0; border: none; border-radius: 0;">
                    <thead>
                        <tr>
                            <th style="width: 100px; text-align: center;">CÓDIGO</th>
                            <th>DESCRIPCIÓN DEL ELEMENTO</th>
                            <th style="width: 120px; text-align: center;">SOLICITADO</th>
                            <th style="width: 120px;">FECHA</th>
                            <th>OBSERVACIONES DESPACHO</th>
                            <th style="width: 180px; text-align: center;">CANTIDAD ENTREGADA</th>
                            @if(auth()->user()->circuito_almacen != "CALI")
                                <th style="width: 120px; text-align: center;">DISPONIBLE</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="buscar">
                        @foreach($Solicitudes as $solicitud)
                            <tr>
                                <td style="text-align: center; vertical-align: middle; font-weight: 700;">
                                    <span class="badge-solid badge-solid-slate">{{ $solicitud->id_elemento }}</span>
                                </td>
                                <td style="vertical-align: middle; font-weight: 600; color: #1e293b;">
                                    {{ $solicitud->elemento }}
                                </td>
                                <td style="text-align: center; vertical-align: middle; font-weight: 700; color: #004182;">
                                    {{ $solicitud->cantidad }}
                                </td>
                                <td style="vertical-align: middle; font-size: 12.5px; color: #64748b;">
                                    {{ $solicitud->fecha_solicitud }}
                                </td>
                                <td style="vertical-align: middle; font-size: 12.5px; color: #475569;">
                                    {{ $solicitud->observaciones ?: 'Sin observaciones' }}
                                </td>
                                <td style="text-align: center; vertical-align: middle;">
                                    <div class="input-group" style="max-width: 150px; margin: 0 auto;">
                                        <input type="number" 
                                               class="form-control cantidad-entregada" 
                                               data-id="{{ $solicitud->id }}" 
                                               data-solicitado="{{ $solicitud->cantidad }}"
                                               data-elemento="{{ $solicitud->elemento }}"
                                               min="0" 
                                               value="{{ $solicitud->cantidad_entregada ?? '' }}" 
                                               required 
                                               placeholder="0"
                                               style="text-align: center; font-weight: 700; font-size: 14px; border-color: #94a3b8;">
                                        <span class="input-group-addon" style="background: #f1f5f9; border-color: #cbd5e1; color: #004182;">
                                            <i class="fa fa-check"></i>
                                        </span>
                                    </div>
                                </td>
                                @if(auth()->user()->circuito_almacen != "CALI")
                                    <td style="text-align: center; vertical-align: middle;">
                                        <span class="badge-solid badge-solid-green">{{ $solicitud->disponible ?? 'N/A' }}</span>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- FORMULARIO DE CIERRE Y NOTIFICACIÓN -->
        <div class="card-almacen-solid" style="border-top-color: #059669; margin-top: 25px;">
            <h4 class="card-title-solid" style="color: #059669;">
                <i class="fa fa-truck"></i> Formalización de Entrega y Cierre de Solicitud
            </h4>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">
                Complete los datos de la remisión o acta de entrega para finalizar el trámite y notificar oficialmente por correo al despacho.
            </p>

            <div class="row">
                <div class="col-xs-12 col-md-5 form-group">
                    <label for="seguimiento">
                        <i class="fa fa-barcode text-primary"></i> # Salida o Acta de Entrega <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="form-control" 
                           id="seguimiento" 
                           name="seguimiento" 
                           required 
                           autocomplete="off" 
                           placeholder="Ejemplo: ACTA-2026-0045"
                           style="height: 42px; font-weight: 600;">
                </div>

                <div class="col-xs-12 col-md-7 form-group">
                    <label for="observaciones">
                        <i class="fa fa-comment-o text-primary"></i> Observaciones de Entrega <span class="text-danger">*</span>
                    </label>
                    <textarea class="form-control" 
                              id="observaciones" 
                              name="observaciones" 
                              rows="3" 
                              required 
                              placeholder="Indique funcionario que recibe, condiciones de los insumos o novedades..."></textarea>
                </div>
            </div>

            <hr style="border-color: #e2e8f0; margin: 15px 0 20px;">

            <div class="row">
                <div class="col-xs-12 text-right">
                    <button type="button" class="btn-solid-danger btn-sm" id="btnLiberarDesdeResolver" style="margin-right: 10px;">
                        <i class="fa fa-unlock"></i> Liberar Solicitud
                    </button>
                    <a class="btn-solid-slate btn-sm" href="{{ route('almacen.Solicitudes') }}" style="text-decoration: none; margin-right: 10px;">
                        <i class="fa fa-arrow-left"></i> Cancelar / Regresar
                    </a>
                    <button class="btn-solid-green" type="submit" id="btnCerrarSolicitudFinal" style="padding: 10px 24px; font-size: 14px;">
                        <i class="fa fa-check-circle"></i> Finalizar Entrega y Cerrar Solicitud
                    </button>
                </div>
            </div>
        </div>
    </form>
@else
    <div class="card-almacen-solid text-center" style="padding: 40px 20px;">
        <i class="fa fa-exclamation-circle fa-3x" style="color: #cbd5e1; margin-bottom: 15px; display: block;"></i>
        <h4 style="color: #64748b; font-weight: 600;">No se encontró información para la solicitud especificada.</h4>
        <br>
        <a href="{{ route('almacen.Solicitudes') }}" class="btn-solid-blue">
            <i class="fa fa-arrow-left"></i> Volver al Listado de Solicitudes
        </a>
    </div>
@endif

<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/Almacen4.js"></script> 

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true
    });

    // 1. Actualización AJAX inmediata en cambio de cantidad entregada
    const inputs = document.querySelectorAll('.cantidad-entregada');
    inputs.forEach(input => {
        input.addEventListener('change', function () {
            const id = this.getAttribute('data-id');
            const elemento = this.getAttribute('data-elemento') || 'Elemento';
            const cantidad_entregada = this.value;

            if (cantidad_entregada === '' || cantidad_entregada < 0) {
                toast.fire({
                    icon: 'warning',
                    title: 'Ingrese una cantidad válida'
                });
                return;
            }

            fetch('{{ route('almacen.updateCantidad') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id: id,
                    cantidad_entregada: cantidad_entregada
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toast.fire({
                        icon: 'success',
                        title: elemento + ': ' + (data.message || 'Cantidad actualizada')
                    });
                } else {
                    toast.fire({
                        icon: 'error',
                        title: data.message || 'Error al actualizar cantidad'
                    });
                }
            })
            .catch(error => {
                toast.fire({
                    icon: 'error',
                    title: 'Error de conexión: ' + error.message
                });
            });
        });
    });

    // 2. Validación y confirmación SweetAlert2 para el cierre de la solicitud
    $('#form-entrega').on('submit', function(e) {
        e.preventDefault();
        const form = this;
        const seguimiento = $('#seguimiento').val().trim();
        const observaciones = $('#observaciones').val().trim();

        if (!seguimiento) {
            Swal.fire({
                icon: 'warning',
                title: 'Acta de Entrega Requerida',
                text: 'Por favor ingrese el número de salida o acta de entrega.',
                confirmButtonColor: '#004182'
            });
            $('#seguimiento').focus();
            return false;
        }

        if (!observaciones) {
            Swal.fire({
                icon: 'warning',
                title: 'Observaciones Requeridas',
                text: 'Por favor registre las observaciones de entrega del material.',
                confirmButtonColor: '#004182'
            });
            $('#observaciones').focus();
            return false;
        }

        // Validar si existen ítems con cantidad entregada vacía o en cero
        let itemsCero = 0;
        $('.cantidad-entregada').each(function() {
            const val = $(this).val();
            if (val === '' || parseInt(val) === 0) {
                itemsCero++;
            }
        });

        let advertenciaTexto = '';
        if (itemsCero > 0) {
            advertenciaTexto = '<br><div class="alert alert-warning" style="margin-top:10px; font-size:13px; text-align:left;">' +
                               '<i class="fa fa-exclamation-triangle"></i> Hay <strong>' + itemsCero + '</strong> elemento(s) con cantidad entregada en 0 o vacía.</div>';
        }

        Swal.fire({
            title: '¿Confirmar cierre de solicitud?',
            html: 'Se formalizará la entrega con el acta <strong>' + seguimiento + '</strong> y se notificará por correo electrónico al despacho solicitante.' + advertenciaTexto,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa fa-check"></i> Sí, cerrar y notificar',
            cancelButtonText: 'Revisar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Indicador de carga
                Swal.fire({
                    title: 'Procesando entrega...',
                    text: 'Guardando datos y enviando notificación por correo...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                form.submit();
            }
        });
    });

    // 3. Confirmación para liberar solicitud desde la pantalla de tramitar
    $('#btnLiberarDesdeResolver').on('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: '¿Liberar esta Solicitud?',
            html: '¿Desea devolver la solicitud <strong>N° {{ $primera->num_seguimiento }}</strong> al listado general para que otro compañero pueda atenderla?<br><br><span style="color: #dc2626; font-size: 13px;"><i class="fa fa-exclamation-triangle"></i> Los cambios de cantidades no guardados se descartarán.</span>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa fa-unlock"></i> Sí, Liberar y Salir',
            cancelButtonText: 'Permanecer Aquí',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Liberando solicitud...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                window.location.href = "{{ url('almacen/solicitud/liberar/' . $primera->num_seguimiento) }}";
            }
        });
    });
});
</script>

@endsection