@extends('layouts.admin')

@section('title', 'Importar Escalafón desde Excel - SIRIS')
@section('cabecera', 'Importación Masiva de Escalafón')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .import-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 14px rgba(0,0,0,0.05);
        padding: 30px;
        margin-bottom: 25px;
    }
    .dropzone-box {
        border: 2px dashed #0f2a44;
        border-radius: 12px;
        background: #f8fafc;
        padding: 40px 20px;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .dropzone-box:hover {
        background: #f1f5f9;
        border-color: #2563eb;
    }
    .columns-badge {
        display: inline-block;
        background: #f1f5f9;
        color: #334155;
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 4px;
        margin: 2px;
        border: 1px solid #e2e8f0;
    }
</style>

<div class="container-fluid" style="padding: 10px 15px;">

    {{-- ALERTAS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" style="border-radius: 8px;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" style="border-radius: 8px;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 style="margin: 0; font-weight: 800; color: #0f2a44;">
                        <i class="bi bi-file-earmark-spreadsheet me-2" style="color: #16a34a;"></i>
                        Importar Escalafón desde Archivo Excel
                    </h3>
                    <p style="color: #64748b; font-size: 13px; margin-top: 4px;">
                        Cargue el archivo consolidado de escalafón (56 columnas) para actualizar despachos, cargos, funcionarios y actos.
                    </p>
                </div>
                <div>
                    <a href="{{ route('despachos.index.escalafon') }}" class="btn btn-default" style="font-weight: 600; border-radius: 6px;">
                        <i class="bi bi-arrow-left me-1"></i> Volver a Gestión
                    </a>
                </div>
            </div>

            <div class="import-card">
                <form action="{{ route('despachos.import.escalafon') }}" method="POST" enctype="multipart/form-data" id="formImportar">
                    @csrf

                    <div class="dropzone-box" onclick="document.getElementById('inputArchivo').click()">
                        <i class="bi bi-cloud-arrow-up-fill" style="font-size: 48px; color: #0f2a44;"></i>
                        <h4 style="font-weight: 700; color: #0f2a44; margin-top: 10px;">
                            Haga clic aquí para seleccionar el archivo Excel (.xlsx / .xls)
                        </h4>
                        <p style="color: #64748b; font-size: 13px;">
                            O arrastre y suelte el archivo en este recuadro (tamaño máximo: 20 MB)
                        </p>
                        <input type="file" name="archivo" id="inputArchivo" class="hidden" accept=".xlsx,.xls" required onchange="mostrarNombreArchivo(this)" style="display: none;">
                        <div id="archivoSeleccionado" style="margin-top: 15px; font-weight: 700; color: #15803d; font-size: 15px; display: none;"></div>
                    </div>

                    @error('archivo')
                        <div class="text-danger mt-2"><strong>{{ $message }}</strong></div>
                    @enderror

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('despachos.escalafon.plantilla') }}" class="btn btn-default" style="font-weight: 600; border-radius: 6px; border-color: #cbd5e1;">
                            <i class="bi bi-download me-1" style="color: #15803d;"></i> Descargar Plantilla Excel Oficial (56 Columnas)
                        </a>

                        <button type="submit" class="btn btn-primary" id="btnProcesar" style="background: #0f2a44; border-color: #0f2a44; font-weight: 700; padding: 10px 28px; border-radius: 6px;">
                            <i class="bi bi-gear-fill me-1"></i> Cargar y Procesar Importación
                        </button>
                    </div>
                </form>
            </div>

            {{-- INSTRUCCIONES Y COLUMNAS --}}
            <div class="import-card" style="background: #f8fafc;">
                <h5 style="font-weight: 800; color: #0f2a44; margin-top: 0;">
                    <i class="bi bi-info-circle-fill me-1"></i> Estructura del Formato (56 Columnas Requeridas)
                </h5>
                <p style="font-size: 12px; color: #64748b;">
                    El archivo debe contener exactamente la fila de encabezados oficial del Consejo Seccional de la Judicatura:
                </p>

                <div style="line-height: 2;">
                    @php
                        $columnas = [
                            'ACT CSJVAC23-26', 'Observación pre', 'Observación pre 2', 'Estado Actual', 'Reporte Lista', 'Observación pre 3',
                            'Distrito', 'Circuito', 'Municipio', 'Código Despacho Judicial Nómina DJ', 'Código Despacho Judicial UDAE DJ',
                            'Despacho Judicial DJ', 'Orden DJ', 'Código Cargo CARGO', 'Código Cargo Nómina CARGO', 'Codigo Registro Elegibles CARGO',
                            'Cargo CARGO', 'Grado CARGO', 'Acog CARGO', 'ID_OCURRENCIA_TITULAR CARGO', 'Fecha inicial de vinculación a la Rama CARGO',
                            'Genero PROP', 'Cedula PROP', 'Apellidos PROP', 'Nombres PROP', 'Novedad del Escalafón ESC', 'Tipo de Acto ESC',
                            'No. ESC', 'Fecha ESC', 'Entidad ESC', 'No de Convocatoria', 'Tipo de Nombramiento propiedad / provisionalidad - POSESION',
                            'Tipo de Acto Adtivo- POSESION', 'No. De Acto Adtivo de Nombramiento - POSESION', 'Fecha Acto Administrativo',
                            'Fecha de posesión - POSESION', 'No Resolución - LIC', 'Fecha - LIC', 'Tiempo - LIC', 'Genero - PROV',
                            'Cedula - PROV', 'Apellidos - PROV', 'Nombres - PROV', 'Fecha de posesión - PROV', 'Nota_1', 'Nota_2',
                            'Nota_3', 'COMENTARIOS CIRCULAR CSJVAC23-26 - 23 JUNIO 2023', 'Nota_4', 'Nota_5', 'Jurisdicción',
                            'Tipo de despacho', 'Competencia', 'Especialidad', 'Subespecialidad', 'Despacho transformado'
                        ];
                    @endphp

                    @foreach($columnas as $i => $col)
                        <span class="columns-badge"><strong>{{ $i+1 }}.</strong> {{ $col }}</span>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

</div>

<script>
function mostrarNombreArchivo(input) {
    if (input.files && input.files[0]) {
        let box = document.getElementById('archivoSeleccionado');
        box.innerHTML = '<i class="bi bi-file-earmark-check-fill me-1"></i> Archivo seleccionado: <strong>' + input.files[0].name + '</strong> (' + (input.files[0].size / 1024 / 1024).toFixed(2) + ' MB)';
        box.style.display = 'block';
    }
}

document.getElementById('formImportar').addEventListener('submit', function() {
    let btn = document.getElementById('btnProcesar');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Procesando registros, por favor espere...';
});
</script>
@endsection
