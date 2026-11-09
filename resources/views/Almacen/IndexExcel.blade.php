@extends('layouts.Almacen.Almacen')

@section('title', 'Cargar Inventario - Almacén')
@section('cabecera', 'CARGA MASIVA DE INVENTARIO DESDE EXCEL')

@section('content') 

<div class="row">
    <div class="col-xs-12 col-md-6 col-md-offset-3">
        <div class="card-almacen-solid">
            <h4 class="card-title-solid">
                <i class="fa fa-file-excel-o text-primary"></i> Importar Archivo de Inventario
            </h4>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 15px;">
                Cargue la hoja de cálculo con el listado oficial de elementos e insumos para sincronizar la base de datos de almacén.
            </p>

            <form action="{{ route('inventario.importar') }}" method="POST" enctype="multipart/form-data" id="formCargaInventarioExcel">
                @csrf
                <div class="form-group">
                    <label for="archivo"><i class="fa fa-paperclip text-primary"></i> Seleccione Archivo Excel (.xlsx, .xls):</label>
                    <input type="file" name="archivo" id="archivo" class="form-control" accept=".xlsx, .xls" required>
                </div>
                <div class="text-right">
                    <button type="submit" class="btn-solid-blue" id="btnSubirArchivo">
                        <i class="fa fa-upload"></i> Procesar e Importar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    $('#formCargaInventarioExcel').on('submit', function(e) {
        var fileInput = $('#archivo')[0];
        if (!fileInput.files || fileInput.files.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Seleccione un Archivo',
                text: 'Debe seleccionar un archivo Excel para continuar.',
                confirmButtonColor: '#004182'
            });
            return false;
        }

        var ext = fileInput.files[0].name.split('.').pop().toLowerCase();
        if (ext !== 'xlsx' && ext !== 'xls') {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Formato No Válido',
                text: 'Únicamente se permiten archivos con formato .xlsx o .xls',
                confirmButtonColor: '#004182'
            });
            return false;
        }

        Swal.fire({
            title: 'Cargando inventario...',
            text: 'Procesando el archivo Excel, por favor espere...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });
});
</script>

@endsection
