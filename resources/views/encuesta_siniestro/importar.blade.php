@extends('layouts.SinSidebar')

@section('title', 'Carga Masiva de Siniestros')
@section('cabecera', 'Importación Masiva de Siniestros y Elementos')

@push('style')
<style>
:root {
  --sin-primary: #0a2a4a;
  --sin-accent:  #c0392b;
  --sin-blue:    #1565c0;
  --sin-green:   #27ae60;
  --sin-gold:    #f39c12;
  --sin-surface: #ffffff;
  --sin-border:  #e2e8f0;
  --sin-radius:  12px;
  --sin-shadow:  0 4px 20px rgba(10, 42, 74, 0.08);
}

.import-header {
  background: linear-gradient(135deg, var(--sin-primary) 0%, #1565c0 60%, #00897b 100%);
  color: #fff;
  padding: 24px 30px;
  border-radius: var(--sin-radius);
  margin-bottom: 25px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: var(--sin-shadow);
  flex-wrap: wrap;
  gap: 15px;
}
.import-header h2 {
  margin: 0;
  font-size: 1.5rem;
  font-weight: 800;
  letter-spacing: -0.3px;
}
.import-header p {
  margin: 4px 0 0;
  opacity: 0.88;
  font-size: 0.9rem;
}
.btn-header-back {
  background: rgba(255, 255, 255, 0.15);
  color: #fff;
  padding: 9px 18px;
  border-radius: 30px;
  font-weight: 600;
  border: 1px solid rgba(255, 255, 255, 0.3);
  text-decoration: none;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.btn-header-back:hover {
  background: rgba(255, 255, 255, 0.28);
  color: #fff;
  text-decoration: none;
  transform: translateY(-2px);
}

.card-step {
  background: var(--sin-surface);
  border: 1px solid var(--sin-border);
  border-radius: var(--sin-radius);
  box-shadow: var(--sin-shadow);
  padding: 24px;
  margin-bottom: 24px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card-step:hover {
  box-shadow: 0 8px 30px rgba(10, 42, 74, 0.12);
}

.step-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 32px;
  background: var(--sin-primary);
  color: #fff;
  border-radius: 50%;
  font-weight: 800;
  font-size: 14px;
  margin-right: 10px;
}

.card-step-title {
  font-size: 1.15rem;
  font-weight: 700;
  color: var(--sin-primary);
  margin-bottom: 12px;
  display: flex;
  align-items: center;
}

.dropzone-box {
  border: 2px dashed #3498db;
  border-radius: 12px;
  padding: 35px 20px;
  text-align: center;
  background: #f8fbff;
  cursor: pointer;
  transition: all 0.25s ease;
  position: relative;
}
.dropzone-box:hover, .dropzone-box.dragover {
  border-color: #27ae60;
  background: #f0fff4;
  transform: scale(1.01);
}
.dropzone-box i.upload-icon {
  font-size: 44px;
  color: #3498db;
  margin-bottom: 12px;
  transition: color 0.2s ease;
}
.dropzone-box:hover i.upload-icon {
  color: #27ae60;
}

.btn-descargar-plantilla {
  background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
  color: #fff;
  font-weight: 700;
  padding: 12px 24px;
  border-radius: 30px;
  border: none;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  font-size: 0.95rem;
  box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
  transition: all 0.2s ease;
}
.btn-descargar-plantilla:hover {
  background: linear-gradient(135deg, #2e7d32 0%, #388e3c 100%);
  color: #fff;
  text-decoration: none;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(46, 125, 50, 0.4);
}

.btn-procesar {
  background: linear-gradient(135deg, #0a2a4a 0%, #1565c0 100%);
  color: #fff;
  font-weight: 700;
  padding: 13px 30px;
  border-radius: 30px;
  border: none;
  font-size: 1rem;
  box-shadow: 0 4px 15px rgba(21, 101, 192, 0.3);
  transition: all 0.2s ease;
  cursor: pointer;
}
.btn-procesar:hover {
  background: linear-gradient(135deg, #1565c0 0%, #1976d2 100%);
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 6px 22px rgba(21, 101, 192, 0.45);
}

.kpi-resumen-box {
  background: #f8fafc;
  border-radius: 10px;
  padding: 16px 20px;
  text-align: center;
  border: 1px solid #e2e8f0;
}
.kpi-resumen-box h3 {
  margin: 0;
  font-size: 1.8rem;
  font-weight: 800;
  color: var(--sin-primary);
}
.kpi-resumen-box p {
  margin: 4px 0 0;
  font-size: 0.85rem;
  color: #64748b;
  font-weight: 600;
  text-transform: uppercase;
}

.table-guia th {
  background: #f1f5f9;
  color: #1e293b;
  font-size: 0.82rem;
  font-weight: 700;
  text-transform: uppercase;
  padding: 10px 12px;
}
.table-guia td {
  font-size: 0.84rem;
  padding: 8px 12px;
  vertical-align: middle;
}
.badge-req {
  background: #fee2e2;
  color: #b91c1c;
  font-weight: 700;
  font-size: 0.72rem;
  padding: 3px 7px;
  border-radius: 4px;
}
.badge-opt {
  background: #f1f5f9;
  color: #475569;
  font-weight: 600;
  font-size: 0.72rem;
  padding: 3px 7px;
  border-radius: 4px;
}
</style>
@endpush

@section('content')

{{-- ENCABEZADO --}}
<div class="import-header">
  <div>
    <h2><i class="fa fa-file-excel-o"></i> Carga Masiva de Siniestros y Elementos</h2>
    <p>Importe encuestas de siniestros masivamente vinculando múltiples elementos dañados por caso</p>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a href="{{ route('encuesta.siniestro.index') }}" class="btn-header-back">
      <i class="fa fa-arrow-left"></i> Volver al Listado
    </a>
    <a href="{{ route('encuesta.siniestro.admin.dashboard') }}" class="btn-header-back">
      <i class="fa fa-dashboard"></i> Dashboard Estadístico
    </a>
  </div>
</div>

{{-- ALERTAS DE SESIÓN --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible" style="border-radius:10px; margin-bottom:20px; font-size:0.95rem;">
  <button type="button" class="close" data-dismiss="alert">&times;</button>
  <i class="fa fa-check-circle" style="font-size:1.2rem; margin-right:8px;"></i>
  <strong>¡Importación Exitosa!</strong> {!! session('success') !!}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible" style="border-radius:10px; margin-bottom:20px; font-size:0.95rem;">
  <button type="button" class="close" data-dismiss="alert">&times;</button>
  <i class="fa fa-exclamation-triangle" style="font-size:1.2rem; margin-right:8px;"></i>
  <strong>Error en la importación:</strong> {!! session('error') !!}
</div>
@endif

{{-- RESUMEN DE IMPORTACIÓN SI SE COMPLETÓ RECIENTEMENTE --}}
@if(session('siniestros_creados') && count(session('siniestros_creados')) > 0)
<div class="card-step" style="border-left: 5px solid #27ae60;">
  <div class="card-step-title">
    <i class="fa fa-check-square-o text-success" style="font-size:1.4rem; margin-right:10px;"></i>
    Resultados de la Última Importación
  </div>

  <div class="row" style="margin-bottom: 20px;">
    <div class="col-sm-3">
      <div class="kpi-resumen-box">
        <h3>{{ session('total_siniestros') }}</h3>
        <p>Siniestros Creados</p>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="kpi-resumen-box">
        <h3 style="color:#27ae60;">{{ session('total_elementos') }}</h3>
        <p>Elementos Vinculados</p>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="kpi-resumen-box">
        <h3 style="color:#1565c0;">{{ session('total_filas') }}</h3>
        <p>Filas Procesadas</p>
      </div>
    </div>
    <div class="col-sm-3">
      <div class="kpi-resumen-box">
        <h3 style="color:#f39c12;">{{ session('total_omitidas') }}</h3>
        <p>Filas Vacías Omitidas</p>
      </div>
    </div>
  </div>

  <h5 style="font-weight:700; color:#0a2a4a; margin-bottom:12px;">
    <i class="fa fa-list"></i> Consecutivos y Siniestros Generados:
  </h5>
  <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
    <table class="table table-bordered table-striped table-hover" style="font-size:0.85rem; margin-bottom:0;">
      <thead style="background:#0a2a4a; color:#fff;">
        <tr>
          <th>Consecutivo</th>
          <th>Despacho</th>
          <th>Fecha Siniestro</th>
          <th style="text-align:center;">Elementos Asociados</th>
          <th style="text-align:center;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @foreach(session('siniestros_creados') as $s)
        <tr>
          <td><strong style="color:#0a2a4a;">{{ $s['consecutivo'] }}</strong></td>
          <td>{{ $s['despacho'] }}</td>
          <td>{{ $s['fecha'] ?? '–' }}</td>
          <td style="text-align:center;">
            <span class="badge badge-success">{{ $s['elementos'] }} elemento(s)</span>
          </td>
          <td style="text-align:center; white-space:nowrap;">
            <a href="{{ route('encuesta.siniestro.show', $s['id']) }}" class="btn btn-xs btn-info" target="_blank" title="Ver detalle del siniestro">
              <i class="fa fa-eye"></i> Ver
            </a>
            <a href="{{ route('encuesta.siniestro.pdf', $s['id']) }}" class="btn btn-xs btn-danger" target="_blank" title="Descargar PDF">
              <i class="fa fa-file-pdf-o"></i> PDF
            </a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endif

<div class="row">
  {{-- PASO 1: DESCARGAR PLANTILLA --}}
  <div class="col-md-5">
    <div class="card-step" style="height: calc(100% - 24px);">
      <div class="card-step-title">
        <span class="step-badge">1</span>
        Descargar Plantilla Oficial
      </div>
      <p style="color:#555; font-size:0.9rem; line-height:1.5;">
        Descargue la plantilla oficial en Excel (<code>.xlsx</code>). Viene preconfigurada con las columnas exactas, estilos y <strong>filas de ejemplo reales</strong> que demuestran cómo agrupar múltiples elementos bajo el mismo siniestro.
      </p>

      <div style="background:#f8fafc; border-radius:10px; padding:15px; border:1px solid #e2e8f0; margin-bottom:20px;">
        <h6 style="font-weight:700; color:#0a2a4a; margin-top:0;">
          <i class="fa fa-info-circle text-primary"></i> Reglas Clave para Diligenciar:
        </h6>
        <ul style="font-size:0.85rem; color:#475569; padding-left:20px; margin-bottom:0; line-height:1.6;">
          <li><strong>GRUPO_SINIESTRO:</strong> Si un siniestro tiene 3 elementos dañados, use el mismo número (ej: <code>1</code>) en las 3 filas con los datos del despacho. El sistema creará <strong>1 siniestro</strong> con los <strong>3 elementos vinculados</strong>.</li>
          <li><strong>CODIGO_DESPACHO:</strong> Ingrese el código (ej: <code>760013105001</code>). El sistema autocompleta el nombre, ciudad, dirección y correo si los deja en blanco.</li>
          <li><strong>PLACA:</strong> Si la placa coincide con el inventario judicial, se vinculará automáticamente.</li>
          <li><strong>FECHA_SINIESTRO:</strong> Formato <code>YYYY-MM-DD</code> (ej: <code>2026-10-15</code>) o fecha nativa de Excel.</li>
        </ul>
      </div>

      <div style="text-align:center; padding:10px 0;">
        <a href="{{ route('encuesta.siniestro.plantilla.descargar') }}" class="btn-descargar-plantilla">
          <i class="fa fa-file-excel-o"></i> DESCARGAR PLANTILLA EXCEL (.XLSX)
        </a>
      </div>
    </div>
  </div>

  {{-- PASO 2: SUBIR ARCHIVO EXCEL --}}
  <div class="col-md-7">
    <div class="card-step" style="height: calc(100% - 24px);">
      <div class="card-step-title">
        <span class="step-badge">2</span>
        Subir Archivo y Procesar Importación
      </div>
      <p style="color:#555; font-size:0.9rem;">
        Seleccione o arrastre el archivo Excel completado con los siniestros y elementos a registrar:
      </p>

      <form action="{{ route('encuesta.siniestro.importar.procesar') }}" method="POST" enctype="multipart/form-data" id="formImportarExcel">
        @csrf
        
        <div class="dropzone-box" id="dropzoneBox" onclick="document.getElementById('inputExcelFile').click();">
          <i class="fa fa-cloud-upload upload-icon"></i>
          <h4 style="margin:0 0 6px; font-weight:700; color:#0a2a4a;" id="labelTituloDrop">
            Haga clic aquí o arrastre su archivo Excel
          </h4>
          <p style="margin:0; font-size:0.85rem; color:#64748b;" id="labelSubDrop">
            Formatos permitidos: <code>.xlsx</code>, <code>.xls</code> o <code>.csv</code> (Máximo 30 MB)
          </p>
          <div id="fileInfoBox" style="display:none; margin-top:12px; font-weight:700; color:#27ae60;">
            <i class="fa fa-file-excel-o"></i> <span id="fileNameSpan"></span>
          </div>
          <input type="file" name="archivo_excel" id="inputExcelFile" accept=".xlsx,.xls,.csv" style="display:none;" required>
        </div>

        <div style="margin-top:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
          <div style="font-size:0.85rem; color:#64748b;">
            <i class="fa fa-shield text-success"></i> La importación se ejecuta dentro de una transacción segura.
          </div>
          <button type="submit" class="btn-procesar" id="btnSubmitImportar">
            <i class="fa fa-cogs"></i> PROCESAR E IMPORTAR AHORA
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- GUÍA Y DICCIONARIO DE COLUMNAS --}}
<div class="card-step" style="margin-top:10px;">
  <div class="card-step-title">
    <i class="fa fa-book text-primary" style="margin-right:10px;"></i>
    Estructura y Diccionario de Columnas de la Plantilla
  </div>
  <p style="color:#64748b; font-size:0.9rem; margin-bottom:15px;">
    A continuación se detallan las 24 columnas disponibles en la plantilla Excel para las tablas <code>encuesta_siniestros</code> y <code>encuesta_siniestro_elementos</code>:
  </p>

  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover table-guia" style="margin-bottom:0;">
      <thead>
        <tr>
          <th style="width:5%;">#</th>
          <th style="width:20%;">Columna en Excel</th>
          <th style="width:12%;">Tabla Destino</th>
          <th style="width:10%;">Tipo</th>
          <th style="width:38%;">Descripción / Comportamiento</th>
          <th style="width:15%;">Ejemplo</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><strong>1</strong></td>
          <td><code>GRUPO_SINIESTRO</code></td>
          <td><span class="badge badge-primary">Agrupación</span></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Permite relacionar múltiples filas (elementos) a un solo siniestro. Use el mismo identificador (ej: <code>1</code>) para todos los elementos del mismo despacho.</td>
          <td><code>1</code></td>
        </tr>
        <tr>
          <td><strong>2</strong></td>
          <td><code>CODIGO_DESPACHO</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-req">Recomendado</span></td>
          <td>Código del juzgado/dependencia. Si existe en el sistema, autocompleta nombre, ciudad, dirección y correo si están vacíos.</td>
          <td><code>760013105001</code></td>
        </tr>
        <tr>
          <td><strong>3</strong></td>
          <td><code>NOMBRE_DESPACHO</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Nombre del juzgado o despacho judicial. Si se deja en blanco, se toma de la base de datos de despachos.</td>
          <td><code>JUZGADO 01 CIVIL MUNICIPAL</code></td>
        </tr>
        <tr>
          <td><strong>4</strong></td>
          <td><code>CIUDAD</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Ciudad de ubicación del despacho. Por defecto toma la del despacho o <code>CALI</code>.</td>
          <td><code>CALI</code></td>
        </tr>
        <tr>
          <td><strong>5</strong></td>
          <td><code>DIRECCION</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Dirección física de la sede o juzgado.</td>
          <td><code>CALLE 12 # 4-20 PISO 3</code></td>
        </tr>
        <tr>
          <td><strong>6</strong></td>
          <td><code>CORREO_DESPACHO</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Correo electrónico institucional del despacho.</td>
          <td><code>j01cmpalcali@cendoj...</code></td>
        </tr>
        <tr>
          <td><strong>7</strong></td>
          <td><code>TITULAR_NOMBRE</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Nombre del juez, secretario o titular responsable. Se autocompleta con empleados del despacho si se omite.</td>
          <td><code>CARLOS ANDRÉS PÉREZ</code></td>
        </tr>
        <tr>
          <td><strong>8</strong></td>
          <td><code>TITULAR_CEDULA</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Número de documento del titular.</td>
          <td><code>16789456</code></td>
        </tr>
        <tr>
          <td><strong>9</strong></td>
          <td><code>TITULAR_CARGO</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Cargo del titular.</td>
          <td><code>JUEZ MUNICIPAL</code></td>
        </tr>
        <tr>
          <td><strong>10</strong></td>
          <td><code>TITULAR_CORREO</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Correo electrónico del titular.</td>
          <td><code>cperez@cendoj...</code></td>
        </tr>
        <tr>
          <td><strong>11</strong></td>
          <td><code>TITULAR_TELEFONO</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Teléfono o extensión de contacto.</td>
          <td><code>3101234567</code></td>
        </tr>
        <tr>
          <td><strong>12</strong></td>
          <td><code>FECHA_SINIESTRO</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Fecha en que ocurrió el siniestro (<code>YYYY-MM-DD</code>). Si se deja vacía, toma la fecha de hoy.</td>
          <td><code>2026-10-15</code></td>
        </tr>
        <tr>
          <td><strong>13</strong></td>
          <td><code>ESTADO</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Estado inicial: <code>registrado</code>, <code>borrador</code>, <code>en_revision</code>, <code>enviado</code>, <code>cerrado</code>. Por defecto: <code>registrado</code>.</td>
          <td><code>registrado</code></td>
        </tr>
        <tr>
          <td><strong>14</strong></td>
          <td><code>OBSERVACIONES_GENERALES</code></td>
          <td><code>encuesta_siniestros</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Descripción de las causas o circunstancias del siniestro (descargas eléctricas, lluvias, hurto, etc.).</td>
          <td><code>DESCARGA ELÉCTRICA TRAS TORMENTA</code></td>
        </tr>
        <tr>
          <td><strong>15</strong></td>
          <td><code>TIPO_ELEMENTO</code></td>
          <td><code>encuesta_siniestro_elementos</code></td>
          <td><span class="badge-req">Requerido</span></td>
          <td>Tipo de equipo afectado (COMPUTADOR DE ESCRITORIO, PORTATIL, IMPRESORA, SCANNER, UPS, SERVIDOR, PANTALLA, ACCESORIO, SIN AFECTACION, OTRO).</td>
          <td><code>COMPUTADOR DE ESCRITORIO</code></td>
        </tr>
        <tr>
          <td><strong>16</strong></td>
          <td><code>NOMBRE_ELEMENTO</code></td>
          <td><code>encuesta_siniestro_elementos</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Descripción o modelo comercial del elemento afectado.</td>
          <td><code>COMPUTADOR HP ALL IN ONE</code></td>
        </tr>
        <tr>
          <td><strong>17</strong></td>
          <td><code>PLACA</code></td>
          <td><code>encuesta_siniestro_elementos</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Placa de inventario. Si existe en la tabla de inventarios, se enlaza automáticamente el <code>inventario_id</code>.</td>
          <td><code>PLA-102938</code></td>
        </tr>
        <tr>
          <td><strong>18</strong></td>
          <td><code>SERIAL</code></td>
          <td><code>encuesta_siniestro_elementos</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Serial del fabricante del equipo.</td>
          <td><code>MXL82910AA</code></td>
        </tr>
        <tr>
          <td><strong>19</strong></td>
          <td><code>MARCA</code></td>
          <td><code>encuesta_siniestro_elementos</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Marca del elemento (HP, DELL, LENOVO, EPSON, APC...).</td>
          <td><code>HP</code></td>
        </tr>
        <tr>
          <td><strong>20</strong></td>
          <td><code>MODELO</code></td>
          <td><code>encuesta_siniestro_elementos</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Modelo del elemento.</td>
          <td><code>PRODESK 400 G6</code></td>
        </tr>
        <tr>
          <td><strong>21</strong></td>
          <td><code>ESTADO_ANTERIOR</code></td>
          <td><code>encuesta_siniestro_elementos</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Condición del equipo previa al evento (BUENO, REGULAR, MALO). Por defecto <code>BUENO</code>.</td>
          <td><code>BUENO</code></td>
        </tr>
        <tr>
          <td><strong>22</strong></td>
          <td><code>ESTADO_POSTERIOR</code></td>
          <td><code>encuesta_siniestro_elementos</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Condición posterior (DAÑADO, QUEMADO, INOPERATIVO, HURTADO, SIN AFECTACION). Por defecto <code>DAÑADO</code>.</td>
          <td><code>DAÑADO</code></td>
        </tr>
        <tr>
          <td><strong>23</strong></td>
          <td><code>DESCRIPCION_DANO</code></td>
          <td><code>encuesta_siniestro_elementos</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Detalle técnico de los daños encontrados en el elemento.</td>
          <td><code>FUENTE Y BOARD QUEMADAS</code></td>
        </tr>
        <tr>
          <td><strong>24</strong></td>
          <td><code>OBSERVACIONES_ELEMENTO</code></td>
          <td><code>encuesta_siniestro_elementos</code></td>
          <td><span class="badge-opt">Opcional</span></td>
          <td>Observaciones específicas sobre el elemento o su custodia.</td>
          <td><code>PUESTO SECRETARÍA</code></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropzone = document.getElementById('dropzoneBox');
    const input = document.getElementById('inputExcelFile');
    const fileInfoBox = document.getElementById('fileInfoBox');
    const fileNameSpan = document.getElementById('fileNameSpan');
    const labelTituloDrop = document.getElementById('labelTituloDrop');
    const form = document.getElementById('formImportarExcel');
    const btnSubmit = document.getElementById('btnSubmitImportar');

    // Drag and drop events
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('dragover');
        });
    });

    dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length) {
            input.files = files;
            mostrarArchivo(files[0]);
        }
    });

    input.addEventListener('change', function () {
        if (this.files.length) {
            mostrarArchivo(this.files[0]);
        }
    });

    function mostrarArchivo(file) {
        fileNameSpan.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
        fileInfoBox.style.display = 'block';
        labelTituloDrop.textContent = 'Archivo seleccionado:';
    }

    form.addEventListener('submit', function (e) {
        if (!input.files.length) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Atención',
                text: 'Por favor seleccione o arrastre un archivo Excel antes de continuar.',
                confirmButtonColor: '#0a2a4a'
            });
            return;
        }

        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<i class="fa fa-spinner fa-spin"></i> PROCESANDO IMPORTACIÓN...';

        Swal.fire({
            title: 'Procesando archivo...',
            html: 'Estamos leyendo el archivo, generando los consecutivos e insertando los siniestros y elementos. Por favor espere.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });
});
</script>
@endpush
