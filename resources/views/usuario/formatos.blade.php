@extends('layouts.usuarios')
@section('title', 'Formatos y Consultas de Inventario')
@section('cabecera', 'Formatos y Consulta de Inventario')

@section('content') 

<style>
  .format-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    margin-bottom: 24px;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .format-card:hover {
    box-shadow: 0 6px 12px rgba(0,0,0,0.08);
    transform: translateY(-2px);
  }
  .format-card-header {
    background-color: #004182;
    color: #ffffff;
    padding: 12px 18px;
    font-size: 14px;
    font-weight: 600;
  }
  .format-card-body {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-align: center;
  }
  .format-card-img {
    max-height: 140px;
    object-fit: contain;
    margin: 0 auto 15px auto;
    display: block;
  }
  .format-card-title {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 10px;
    min-height: 40px;
  }
  .format-card-desc {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 15px;
  }
</style>

<div class="container-fluid" style="padding-left: 0; padding-right: 0;">

  <!-- CONSULTA DE INVENTARIO PRINCIPAL -->
  <div class="usuario-card" style="margin-bottom: 25px;">
    <div class="usuario-card-header">
      <div style="display: flex; align-items: center; gap: 8px;">
        <i class="fa fa-cubes" style="font-size: 18px;"></i>
        <h3>Consulta Oficial de Inventario - Servidores Judiciales</h3>
      </div>
      <span class="badge-pill-solid" style="background-color: #ffffff; color: #004182; font-weight: 700;">PORTAL RAMA JUDICIAL</span>
    </div>
    <div class="usuario-card-body" style="padding: 24px;">
      <div class="row" style="display: flex; align-items: center; flex-wrap: wrap;">
        <div class="col-md-4 text-center" style="margin-bottom: 15px;">
          <img src="/img/1formatos/Inventario.PNG" alt="Inventario Servidores Judiciales" style="max-width: 100%; max-height: 160px; border-radius: 6px; border: 1px solid #e2e8f0; padding: 6px;">
        </div>
        <div class="col-md-8">
          <h4 style="color: #004182; font-weight: 700; margin-top: 0;">Consultar Inventario en el Portal CSJ</h4>
          <p style="color: #475569; font-size: 14px; line-height: 1.6;">
            A través del siguiente enlace oficial podrá consultar el cargue de inventario asignado a los Servidores Judiciales en el portal de la Rama Judicial.
          </p>
          <div style="background-color: #f8fafc; border-left: 4px solid #004182; padding: 10px 14px; margin-bottom: 18px; border-radius: 4px;">
            <i class="fa fa-info-circle" style="color: #004182;"></i>
            <span style="font-size: 13px; color: #334155;"><strong>Credenciales de Acceso:</strong> El usuario y la contraseña corresponden a su número de cédula.</span>
          </div>
          <a href="http://consulta_bienes.ramajudicial.gov.co:8080/portal_csj/jsp/login.app" target="_blank" class="btn btn-solid-primary" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 9px 20px;">
            <i class="fa fa-external-link"></i> Ingresar a Consulta de Inventario
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- DESCARGA DE FORMATOS -->
  <h3 style="font-size: 16px; font-weight: 700; color: #004182; margin-bottom: 18px; display: flex; align-items: center; gap: 8px;">
    <i class="fa fa-file-text-o"></i> Formatos Oficiales Descargables
  </h3>

  <div class="row">
    <!-- FORMATO 1: REINTEGRO -->
    <div class="col-xs-12 col-sm-6 col-md-3" style="margin-bottom: 20px;">
      <div class="format-card">
        <div class="format-card-header text-center">F-AGA-02</div>
        <div class="format-card-body">
          <div>
            <img class="format-card-img" src="/img/DocFormatos/REINTEGRO DE ELEMENTOS.PNG" alt="Reintegro de Elementos">
            <div class="format-card-title">Formato de Reintegro de Bienes</div>
            <div class="format-card-desc">Documento formal para registrar la devolución de elementos y bienes asignados.</div>
          </div>
          <a href="javascript:void(0)" onClick="window.open('/img/DocFormatos/F-AGA-02 - Formato reintegro bienes.docx','popup', 'width=800px,height=600px')" class="btn btn-solid-primary btn-block" style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
            <i class="fa fa-download"></i> Descargar Formato
          </a>
        </div>
      </div>
    </div>

    <!-- FORMATO 2: TRASPASO -->
    <div class="col-xs-12 col-sm-6 col-md-3" style="margin-bottom: 20px;">
      <div class="format-card">
        <div class="format-card-header text-center">F-AGA-01</div>
        <div class="format-card-body">
          <div>
            <img class="format-card-img" src="/img/DocFormatos/TRASPASO DE ELEMENTOS.PNG" alt="Traspaso de Elementos">
            <div class="format-card-title">Formato de Traspaso de Bienes</div>
            <div class="format-card-desc">Formato oficial para el traslado y traspaso de bienes entre dependencias.</div>
          </div>
          <a href="javascript:void(0)" onClick="window.open('/img/DocFormatos/F-AGA-01 - Formato traspaso bienes.docx','popup', 'width=800px,height=600px')" class="btn btn-solid-primary btn-block" style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
            <i class="fa fa-download"></i> Descargar Formato
          </a>
        </div>
      </div>
    </div>

    <!-- FORMATO 3: INFORME DE GESTION -->
    <div class="col-xs-12 col-sm-6 col-md-3" style="margin-bottom: 20px;">
      <div class="format-card">
        <div class="format-card-header text-center">ACUERDO PSAA 10</div>
        <div class="format-card-body">
          <div>
            <img class="format-card-img" src="/img/DocFormatos/ACUERDO PSAA 10-7024 DE 2010.PNG" alt="Acuerdo PSAA 10">
            <div class="format-card-title">Informe de Gestión y Entrega</div>
            <div class="format-card-desc">Metodología y acta de entrega y recibo de Despacho Judicial por cambio de servidor.</div>
          </div>
          <a href="javascript:void(0)" onClick="window.open('/img/DocFormatos/Formato ACUERDO PSAA 10.docx','popup', 'width=800px,height=600px')" class="btn btn-solid-primary btn-block" style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
            <i class="fa fa-download"></i> Descargar Formato
          </a>
        </div>
      </div>
    </div>

    <!-- FORMATO 4: PAZ Y SALVO -->
    <div class="col-xs-12 col-sm-6 col-md-3" style="margin-bottom: 20px;">
      <div class="format-card">
        <div class="format-card-header text-center">SOLICITUD</div>
        <div class="format-card-body">
          <div>
            <img class="format-card-img" src="/img/DocFormatos/SOLICITUD PAZ Y SALVO.PNG" alt="Paz y Salvo">
            <div class="format-card-title">Solicitud de Paz y Salvo</div>
            <div class="format-card-desc">Formato en hoja de cálculo para tramitar la expedición de paz y salvo de bienes.</div>
          </div>
          <a href="javascript:void(0)" onClick="window.open('/img/DocFormatos/FORMATO SOLICITUD  DE PAZ Y SALVO.xlsx','popup', 'width=800px,height=600px')" class="btn btn-solid-primary btn-block" style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
            <i class="fa fa-download"></i> Descargar Formato
          </a>
        </div>
      </div>
    </div>
  </div>

</div>

@endsection