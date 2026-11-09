@extends('layouts.Almacen.Almacen')

@section('title', 'Elementos Circuitos - Almacén')
@section('cabecera', 'ELEMENTOS DISPONIBLES EN EL CIRCUITO')

@section('content')

@if(auth()->user()->email == "root10@gmail.com")
<div class="row">
    <!-- PANEL REGISTRO MANUAL -->
    <div class="col-xs-12 col-md-7">
        <div class="card-almacen-solid">
            <h4 class="card-title-solid">
                <i class="fa fa-plus-circle text-primary"></i> Registrar Inventario en Circuito
            </h4>
            <form method="POST" action="{{ route('inventarios_circuitos.save') }}" id="formRegistroCircuito">
                @csrf

                <div class="form-group">
                    <label for="inventario_general_id"><i class="fa fa-cubes text-primary"></i> Seleccione Elemento del Almacén:</label>
                    <select name="inventario_general_id" id="inventario_general_id" class="form-control select2" required style="width: 100%;">
                        <option value="">-- Seleccione un Elemento --</option>
                        @foreach($inventarios as $inv)
                            <option value="{{ $inv->inventario_id }}"> {{ $inv->descripcion }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="nuevoElemento" style="display: none; background: #f8fafc; padding: 12px; border-radius: 6px; border: 1px dashed #cbd5e1; margin-bottom: 15px;">
                    <div class="form-group">
                        <label for="nuevo_codigo">Código Interno:</label>
                        <input type="text" class="form-control" name="nuevo_codigo" id="nuevo_codigo" placeholder="Código interno personalizado">
                    </div>
                    <div class="form-group">
                        <label for="nueva_descripcion">Descripción:</label>
                        <input type="text" class="form-control" name="nueva_descripcion" id="nueva_descripcion" placeholder="Descripción detallada del nuevo ítem">
                    </div>
                </div>

                <div class="form-group">
                    <label for="cantidad_disponible"><i class="fa fa-calculator text-primary"></i> Cantidad Disponible:</label>
                    <input type="number" class="form-control" name="cantidad_disponible" id="cantidad_disponible" min="1" required placeholder="Ingrese la cantidad inicial">
                </div>

                <div class="text-right">
                    <button type="submit" class="btn-solid-blue" id="btnGuardarElementoCircuito">
                        <i class="fa fa-save"></i> Registrar en Circuito
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- PANEL CARGA EXCEL CIRCUITO -->
    <div class="col-xs-12 col-md-5">
        <div class="card-almacen-solid" style="border-top-color: #0284c7;">
            <h4 class="card-title-solid" style="color: #0284c7;">
                <i class="fa fa-file-excel-o"></i> Importación Masiva Excel
            </h4>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 15px;">
                Cargue la planilla Excel con los elementos asignados al circuito correspondiente.
            </p>

            <form action="{{ route('inventario.importarExcel.Circuito') }}" method="POST" enctype="multipart/form-data" id="formImportarCircuitoExcel">
                @csrf
                <div class="form-group">
                    <label for="archivo_excel"><i class="fa fa-paperclip"></i> Archivo Excel (.xlsx, .xls):</label>
                    <input type="file" name="archivo_excel" id="archivo_excel" class="form-control" accept=".xlsx, .xls" required>
                </div>
                <div class="text-right">
                    <button type="submit" class="btn-solid-blue" style="background-color: #0284c7 !important; border-color: #0284c7 !important;">
                        <i class="fa fa-upload"></i> Importar Elementos Circuito
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- TABLA DE ELEMENTOS EN CIRCUITO -->
<div class="card-almacen-solid" style="padding: 0; overflow: hidden; margin-top: 10px;">
    <div style="padding: 14px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
        <h4 style="margin: 0; font-weight: 700; color: #004182; font-size: 15px;">
            <i class="fa fa-archive"></i> Inventario de Elementos del Circuito
        </h4>
        <span class="badge-solid badge-solid-blue">Total Ítems: {{ !empty($elementos) ? count($elementos) : 0 }}</span>
    </div>

    <div class="table-responsive">
        <table id="table9" class="table-modern-blue" style="margin-bottom: 0; border: none;">
            <thead>
                <tr>
                    <th style="width: 120px; text-align: center;">CÓDIGO</th>
                    <th>ELEMENTO / INSUMO</th>
                    <th style="width: 130px; text-align: center;">REGISTRADO</th>
                    <th style="width: 130px; text-align: center;">DISPONIBLE</th>
                    <th style="width: 140px; text-align: center;">ESTADO</th>
                </tr>
            </thead>
            @if(!empty($elementos) && count($elementos) > 0)
                <tbody class="buscar">
                    @foreach($elementos as $elemento)
                        <tr>
                            <td style="text-align: center; vertical-align: middle; font-weight: 700;">
                                <span class="badge-solid badge-solid-slate">{{ $elemento->inventario->inventario_id ?? 'N/A' }}</span>
                            </td>
                            <td style="vertical-align: middle; font-weight: 600; color: #1e293b;">
                                {{ $elemento->inventario->descripcion ?? 'Sin descripción' }}
                            </td>
                            <td style="text-align: center; vertical-align: middle; font-weight: 700; color: #004182;">
                                {{ $elemento->cantidad_disponible }}
                            </td>
                            <td style="text-align: center; vertical-align: middle; font-weight: 700; color: #059669;">
                                {{ $elemento->disponible }}
                            </td>
                            <td style="text-align: center; vertical-align: middle;">
                                @if($elemento->cantidad_disponible > 0)
                                    <span class="badge-solid badge-solid-green">
                                        <i class="fa fa-check-circle"></i> Disponible
                                    </span>
                                @else
                                    <span class="badge-solid badge-solid-amber">
                                        <i class="fa fa-times-circle"></i> Agotado
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            @else
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 30px; color: #64748b;">
                            <i class="fa fa-info-circle fa-2x" style="display: block; margin-bottom: 10px; color: #94a3b8;"></i>
                            No hay elementos registrados en este circuito.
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
$(document).ready(function () {
    if (typeof $.fn.select2 !== 'undefined') {
        $('.select2').select2({ width: '100%' });
    }

    $('#inventario_general_id').on('select2:select', function (e) {
        const nuevo = document.getElementById('nuevoElemento');
        const valorSeleccionado = e.params.data.id;
        
        if (valorSeleccionado === '1000000') {
            nuevo.style.display = 'block';
        } else {
            nuevo.style.display = 'none';
        }
    });

    // Validación SweetAlert2 registro circuito
    $('#formRegistroCircuito').on('submit', function(e) {
        const elemento = $('#inventario_general_id').val();
        const cantidad = $('#cantidad_disponible').val();

        if (!elemento) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Seleccione un Elemento',
                text: 'Debe seleccionar un elemento del almacén para registrar.',
                confirmButtonColor: '#004182'
            });
            return false;
        }

        if (!cantidad || cantidad <= 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Cantidad No Válida',
                text: 'La cantidad disponible debe ser un número entero mayor a cero.',
                confirmButtonColor: '#004182'
            });
            return false;
        }
    });

    // Validación SweetAlert2 importación Excel
    $('#formImportarCircuitoExcel').on('submit', function(e) {
        const fileInput = $('#archivo_excel')[0];
        if (!fileInput.files || fileInput.files.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Seleccione un Archivo',
                text: 'Debe adjuntar un archivo de Excel.',
                confirmButtonColor: '#004182'
            });
            return false;
        }

        const fileName = fileInput.files[0].name;
        const ext = fileName.split('.').pop().toLowerCase();
        if (ext !== 'xlsx' && ext !== 'xls') {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Formato Incorrecto',
                text: 'Solo se permiten archivos con extensión .xlsx o .xls',
                confirmButtonColor: '#004182'
            });
            return false;
        }

        Swal.fire({
            title: 'Importando Elementos...',
            text: 'Procesando el archivo Excel para el circuito...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });
});
</script>

@endsection