@extends('layouts.Almacen.Almacen')

@section('title', 'Inventario de Elementos - Almacén')
@section('cabecera', 'GESTIÓN DE ELEMENTOS E INVENTARIO GENERAL')

@section('content') 

<link rel="stylesheet" href="/adminlte/bower_components/select2/dist/css/select2.min.css">

<!-- CARD CARGA EXCEL -->
<div class="row">
    <div class="col-xs-12 col-md-6 col-md-offset-3">
        <div class="card-almacen-solid">
            <h4 class="card-title-solid">
                <i class="fa fa-file-excel-o text-primary"></i> Cargar Inventario General desde Excel
            </h4>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 15px;">
                Seleccione la plantilla de Excel (.xlsx, .xls) con las columnas de código y descripción para actualizar masivamente el catálogo del almacén.
            </p>

            <form action="{{ route('almacen.inventario.importar') }}" method="POST" enctype="multipart/form-data" id="formImportarExcel">
                @csrf
                <div class="form-group">
                    <label for="archivo"><i class="fa fa-paperclip"></i> Archivo Excel:</label>
                    <input type="file" name="archivo" id="archivo" class="form-control" accept=".xlsx, .xls" required>
                    <small class="text-muted">Formatos admitidos: .xlsx, .xls</small>
                </div>
                <div class="text-right">
                    <button type="submit" class="btn-solid-blue" id="btnImportarInventario">
                        <i class="fa fa-upload"></i> Importar Inventario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- TABLA DE ELEMENTOS -->
<div class="card-almacen-solid" style="padding: 0; overflow: hidden; margin-top: 15px;">
    <div style="padding: 14px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
        <h4 style="margin: 0; font-weight: 700; color: #004182; font-size: 15px;">
            <i class="fa fa-cubes"></i> Catálogo de Elementos Registrados
        </h4>
        <small class="text-muted"><i class="fa fa-info-circle"></i> Haga clic en el estado para cambiar disponibilidad</small>
    </div>

    <div class="table-responsive">
        <table id="table9" class="table-modern-blue" style="margin-bottom: 0; border: none;">
            <thead>
                <tr>
                    <th style="width: 140px; text-align: center;">CÓDIGO INVENTARIO</th>
                    <th>DESCRIPCIÓN DEL ELEMENTO</th>
                    <th style="width: 160px; text-align: center;">DISPONIBILIDAD</th>
                </tr>
            </thead>
            @if(!empty($elementos) && count($elementos) > 0)
                <tbody class="buscar">
                    @foreach($elementos as $elemento)
                        <tr>
                            <td style="text-align: center; vertical-align: middle; font-weight: 700;">
                                <span class="badge-solid badge-solid-slate">{{ $elemento->inventario_id }}</span>
                            </td>
                            <td style="vertical-align: middle; font-weight: 600; color: #1e293b;">
                                {{ $elemento->descripcion }}
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                @if($elemento->status === 'Disponible')
                                    <button type="button" 
                                            class="btn-solid-green btn-sm btn-toggle-status" 
                                            data-id="{{ $elemento->id }}" 
                                            data-descripcion="{{ $elemento->descripcion }}"
                                            data-status="Disponible"
                                            title="Clic para marcar como No Disponible">
                                        <i class="fa fa-check-circle"></i> Disponible
                                    </button>
                                @else
                                    <button type="button" 
                                            class="btn-solid-danger btn-sm btn-toggle-status" 
                                            data-id="{{ $elemento->id }}" 
                                            data-descripcion="{{ $elemento->descripcion }}"
                                            data-status="No_Disponible"
                                            title="Clic para marcar como Disponible">
                                        <i class="fa fa-times-circle"></i> No Disponible
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            @else
                <tbody>
                    <tr>
                        <td colspan="3" class="text-center" style="padding: 30px; color: #64748b;">
                            <i class="fa fa-info-circle fa-2x" style="display: block; margin-bottom: 10px; color: #94a3b8;"></i>
                            No hay elementos cargados en el inventario general.
                        </td>
                    </tr>
                </tbody>
            @endif
        </table>
    </div>
</div>

<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/Almacen4.js"></script> 
<script src="/adminlte/bower_components/select2/dist/js/select2.full.min.js"></script>

<script>
$(document).ready(function() {
    const toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true
    });

    // 1. Validación SweetAlert al importar archivo Excel
    $('#formImportarExcel').on('submit', function(e) {
        var fileInput = $('#archivo')[0];
        if (!fileInput.files || fileInput.files.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Seleccione un Archivo',
                text: 'Debe seleccionar un archivo Excel (.xlsx o .xls) para importar.',
                confirmButtonColor: '#004182'
            });
            return false;
        }

        var fileName = fileInput.files[0].name;
        var ext = fileName.split('.').pop().toLowerCase();
        if (ext !== 'xlsx' && ext !== 'xls') {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Formato No Válido',
                text: 'El archivo seleccionado debe ser un archivo de Excel con extensión .xlsx o .xls',
                confirmButtonColor: '#004182'
            });
            return false;
        }

        Swal.fire({
            title: 'Importando Inventario...',
            text: 'Procesando el archivo Excel, por favor espere...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });

    // 2. Confirmación SweetAlert al cambiar disponibilidad de un elemento
    $(document).on('click', '.btn-toggle-status', function(e) {
        e.preventDefault();
        var button = $(this);
        var elementoId = button.data('id');
        var descripcion = button.data('descripcion') || 'este elemento';
        var currentStatus = button.data('status');
        var newStatus = (currentStatus === 'Disponible') ? 'No_Disponible' : 'Disponible';
        var actionText = (newStatus === 'Disponible') ? 'habilitar como DISPONIBLE' : 'marcar como NO DISPONIBLE';

        Swal.fire({
            title: '¿Cambiar estado?',
            html: '¿Desea ' + actionText + ' el elemento <strong>"' + descripcion + '"</strong>?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: (newStatus === 'Disponible') ? '#059669' : '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa fa-refresh"></i> Sí, cambiar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/almacen/cambiar-estado-elemento',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: elementoId,
                        estado: newStatus
                    },
                    success: function(response) {
                        if (response.success) {
                            button.data('status', newStatus);
                            if (newStatus === 'Disponible') {
                                button.removeClass('btn-solid-danger').addClass('btn-solid-green');
                                button.html('<i class="fa fa-check-circle"></i> Disponible');
                                button.attr('title', 'Clic para marcar como No Disponible');
                            } else {
                                button.removeClass('btn-solid-green').addClass('btn-solid-danger');
                                button.html('<i class="fa fa-times-circle"></i> No Disponible');
                                button.attr('title', 'Clic para marcar como Disponible');
                            }
                            toast.fire({
                                icon: 'success',
                                title: 'Estado actualizado a ' + (newStatus === 'Disponible' ? 'Disponible' : 'No Disponible')
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'No se pudo actualizar el estado',
                                confirmButtonColor: '#004182'
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de Red',
                            text: 'Ocurrió un error en la solicitud.',
                            confirmButtonColor: '#004182'
                        });
                    }
                });
            }
        });
    });
});
</script>

@endsection