@extends('layouts.usuarios')
@section('title', 'Noticias Siriscali')
@section('cabecera', 'Sección de Noticias')

@section('content')
<style>
    /* ==== ESTILO MODERNO INSTITUCIONAL - SIN DEGRADADOS ==== */
    .noticias-container {
        padding: 10px 0;
    }

    .noticias-header-banner {
        background-color: #004182;
        color: #ffffff;
        padding: 16px 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }

    .noticias-header-banner h2 {
        color: #ffffff;
        font-size: 18px;
        font-weight: 600;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .noticias-header-banner .badge-pill {
        background-color: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* ==== CARD BASE ==== */
    .noticia-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 24px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        display: flex;
        flex-direction: column;
        height: 420px;
    }

    .noticia-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0, 65, 130, 0.12);
        border-color: #004182;
    }

    /* ==== IMÁGENES ==== */
    .noticia-img-container {
        width: 100%;
        height: 190px;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 12px;
        overflow: hidden;
    }

    .noticia-img-container img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .noticia-card:hover .noticia-img-container img {
        transform: scale(1.02);
    }

    /* ==== CUERPO DE LA TARJETA ==== */
    .noticia-body {
        padding: 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex-grow: 1;
        text-align: center;
        background: #ffffff;
    }

    .noticia-body h4,
    .noticia-body h5 {
        color: #004182;
        font-weight: 700;
        font-size: 15px;
        margin-top: 0;
        margin-bottom: 8px;
        line-height: 1.4;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .noticia-body p {
        color: #475569;
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 14px;
    }

    .noticia-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: auto;
    }

    /* ==== BOTONES INSTITUCIONALES PLANOS (SIN DEGRADADOS) ==== */
    .btn-noticia-primary {
        background-color: #004182;
        border: 1px solid #004182;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 13px;
        padding: 9px 14px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        transition: background-color 0.2s ease, border-color 0.2s ease;
        text-decoration: none;
        display: block;
        width: 100%;
        text-align: center;
    }

    .btn-noticia-primary:hover {
        background-color: #003162;
        border-color: #003162;
        color: #ffffff !important;
        text-decoration: none;
    }

    .btn-noticia-secondary {
        background-color: #475569;
        border: 1px solid #475569;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 13px;
        padding: 9px 14px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        transition: background-color 0.2s ease;
        text-decoration: none;
        display: block;
        width: 100%;
        text-align: center;
    }

    .btn-noticia-secondary:hover {
        background-color: #334155;
        border-color: #334155;
        color: #ffffff !important;
        text-decoration: none;
    }

    .btn-noticia-accent {
        background-color: #0284c7;
        border: 1px solid #0284c7;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 13px;
        padding: 9px 14px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        transition: background-color 0.2s ease;
        text-decoration: none;
        display: block;
        width: 100%;
        text-align: center;
    }

    .btn-noticia-accent:hover {
        background-color: #0369a1;
        border-color: #0369a1;
        color: #ffffff !important;
        text-decoration: none;
    }

    @media (max-width: 768px) {
        .noticia-card {
            height: auto;
        }
        .noticia-img-container {
            height: 160px;
        }
    }
</style>

<div class="container-fluid noticias-container">
  
  {{-- Banner de Encabezado Institucional (Sin Degradado) --}}
  <div class="noticias-header-banner">
    <h2><i class="fa fa-newspaper-o" style="margin-right: 8px;"></i> Comunicados y Recursos Institucionales</h2>
    <span class="badge-pill">SIRIS CALI</span>
  </div>

  <div class="row">

    <!-- CARD 1: CALENDARIO NÓMINA -->
    <div class="col-xs-12 col-sm-6 col-md-4">
      <div class="noticia-card">
        <div class="noticia-img-container">
          <img src="/img/nomina2026Calendario.jpg" alt="Calendario Nómina 2026">
        </div>
        <div class="noticia-body">
          <div>
            <h5>CALENDARIO NÓMINA VIGENCIA 2026</h5>
            <p>Consulte las fechas oficiales de pago y novedades de nómina para la presente vigencia.</p>
          </div>
          <div class="noticia-actions">
            <a href="/Circulares/DEAJC26-2 CALENDARIO NÓMINA VIGENCIA 2026 (1).pdf" target="_blank" rel="noopener" class="btn-noticia-primary">
              <i class="fa fa-calendar-check-o" style="margin-right: 5px;"></i> Ver Calendario
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- CARD 2: HERRAMIENTAS COLABORATIVAS -->
    <div class="col-xs-12 col-sm-6 col-md-4">
      <div class="noticia-card">
        <div class="noticia-img-container">
          <img src="/img/1formatos/HERRAMIENTASRAMA.jpg" alt="Herramientas Rama Judicial">
        </div>
        <div class="noticia-body">
          <div>
            <h5>HERRAMIENTAS COLABORATIVAS</h5>
            <p>Acceso directo a la plataforma SIUGJ - SGDE para la gestión de expedientes y trámites.</p>
          </div>
          <div class="noticia-actions">
            <a class="btn-noticia-primary" href="https://siugj-sgde.ramajudicial.gov.co/expedientes/login" target="_blank" rel="noopener">
              <i class="fa fa-external-link" style="margin-right: 5px;"></i> Abrir Herramientas
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- CARD 3: URL SGDE -->
    <div class="col-xs-12 col-sm-6 col-md-4">
      <div class="noticia-card">
        <div class="noticia-img-container">
          <img src="/img/1formatos/SgdeUrl.jpg" alt="SGDE URL">
        </div>
        <div class="noticia-body">
          <div>
            <h5>SISTEMA DE GESTIÓN SGDE</h5>
            <p>Ingreso seguro al módulo de expedientes y correspondencia oficial de la Rama Judicial.</p>
          </div>
          <div class="noticia-actions">
            <a href="https://siugj-sgde.ramajudicial.gov.co/expedientes/login" target="_blank" rel="noopener" class="btn-noticia-primary">
              <i class="fa fa-lock" style="margin-right: 5px;"></i> Abrir SGDE
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- CARD 4: ATENCIÓN AL CIUDADANO -->
    <div class="col-xs-12 col-sm-6 col-md-4">
      <div class="noticia-card">
        <div class="noticia-img-container">
          <img src="/img/logoLargo.png" alt="Solicitud Usuario Micrositio">
        </div>
        <div class="noticia-body">
          <div>
            <h5>MICROSITIO ATENCIÓN AL CIUDADANO</h5>
            <p>Configuración del banner de PowerPoint con los datos del despacho para guardar como PNG.</p>
          </div>
          <div class="noticia-actions">
            <a href="#" onclick="window.open('https://www.ramajudicial.gov.co/documents/3196516/72775766/video+-+configurar+pagina+atencion+virtual.mp4/15cfc5e8-27f2-4e72-8f20-4d1955bd86ba','popup','width=800,height=600'); return false;" class="btn-noticia-primary">
              <i class="fa fa-play-circle" style="margin-right: 5px;"></i> Ver Video Instrucción
            </a>
            <a href="#" onclick="window.open('/img/1formatos/BannerAtencionVirtual.pptx','popup','width=800,height=600'); return false;" class="btn-noticia-secondary">
              <i class="fa fa-file-powerpoint-o" style="margin-right: 5px;"></i> Descargar Banner
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- CARD 5: TABLAS DE RETENCIÓN DOCUMENTAL -->
    <div class="col-xs-12 col-sm-6 col-md-4">
      <div class="noticia-card">
        <div class="noticia-img-container">
          <img src="/img/logoLargo.png" alt="TRD Rama Judicial">
        </div>
        <div class="noticia-body">
          <div>
            <h5>TABLAS DE RETENCIÓN DOCUMENTAL</h5>
            <p>Instrumento oficial para la administración, clasificación y control documental de despachos.</p>
          </div>
          <div class="noticia-actions">
            <a href="https://www.ramajudicial.gov.co/web/centro-de-documentacion-judicial/tablas-de-retencion-documental" target="_blank" rel="noopener" class="btn-noticia-primary">
              <i class="fa fa-search" style="margin-right: 5px;"></i> Buscar TRD
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- CARD 6: PROTOCOLO DIGITALIZACIÓN -->
    <div class="col-xs-12 col-sm-6 col-md-4">
      <div class="noticia-card">
        <div class="noticia-img-container">
          <img src="/img/logoLargo.png" alt="Protocolo Digitalización">
        </div>
        <div class="noticia-body">
          <div>
            <h5>PROTOCOLO DIGITALIZACIÓN V2</h5>
            <p>Parámetros técnicos y funcionales para la gestión de documentos y expedientes electrónicos.</p>
          </div>
          <div class="noticia-actions">
            <a href="https://www.ramajudicial.gov.co/documents/3196516/46103054/Protocolo+para+la+gesti%C3%B3n+de+documentos+electronicos.pdf/cb0d98ef-2844-4570-b12a-5907d76bc1a3" target="_blank" rel="noopener" class="btn-noticia-primary">
              <i class="fa fa-file-pdf-o" style="margin-right: 5px;"></i> Visualizar Protocolo
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- CARD 7: FORMATO REFERENCIA CRUZADA -->
    <div class="col-xs-12 col-sm-6 col-md-4">
      <div class="noticia-card">
        <div class="noticia-img-container">
          <img src="/img/logoLargo.png" alt="Formato Referencia Cruzada">
        </div>
        <div class="noticia-body">
          <div>
            <h5>FORMATO DE REFERENCIA CRUZADA</h5>
            <p>Plantilla oficial en Excel publicada por la Rama Judicial para referencias cruzadas.</p>
          </div>
          <div class="noticia-actions">
            <a href="#" onclick="window.open('/formatoExcel/FormatoReferenciaCruzada.xlsx','popup','width=800,height=600'); return false;" class="btn-noticia-accent">
              <i class="fa fa-file-excel-o" style="margin-right: 5px;"></i> Descargar Formato Excel
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

 @php
    use Carbon\Carbon;
    $hoy = Carbon::now();
    $inicio = Carbon::create(2026, 06, 22); // yyyy, mm, dd
    $fin = Carbon::create(2026, 07, 07);
@endphp

@if($hoy->between($inicio, $fin))

    @auth
        @if ( auth()->user()->encuesta == 5)
        <!--@include('externo.Encuesta.ServicviosJudiciales')-->
        @endif
      @if ( auth()->user()->encuesta == 0 )
      <style>
            .encuesta-modal {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.9);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 9999;
            }
            .encuesta-content {
                background: white;
                padding: 2rem;
                border-radius: 8px;
                width: 90%;
                max-width: 1300px;
                max-height: 90vh;
                overflow-y: auto;
            }
            .blocked-page {
                pointer-events: none;
                opacity: 0.5;
                overflow: hidden;
            }
        </style>
    <style>
            .form-container {
                max-width: 500px;
                margin: 50px auto;
            }
        </style>
        
       
       
       @include('externo.Encuesta.FormEncuentas')
       
       <!-- Fondo oscuro para el modal -->
        <div class="modal-backdrop fade in" style="z-index: 1040;"></div>
    
        <style>
          /* Estilos adicionales */
          .modal {
            z-index: 1050 !important;
          }
          .modal-lg {
            width: 90%;
            max-width: 1000px;
          }
          .panel-title {
            font-size: 16px;
            font-weight: bold;
          }
          .radio {
            margin-top: 5px;
            margin-bottom: 5px;
          }
          .hidden {
            display: none;
          }
        </style>
    
        <script>
          // Bloquear el cierre del modal
          $(document).ready(function() {
            $('#encuestaModal').modal({
              backdrop: 'static',
              keyboard: false
            });
            
            // Mostrar el modal
            $('#encuestaModal').modal('show');
            
            // Prevenir el cierre con ESC
            $(document).keydown(function(e) {
              if (e.keyCode == 27) {
                return false;
              }
            });
          });
    
        </script>
      @endif
    @endauth
@endif
    
   
    

    <script>
        document.getElementById('registroForm').addEventListener('submit', function(event) {
            const correoInstitucional = document.getElementById('correo_institucional').value;
            const regex = /@cendoj\.ramajudicial\.gov\.co$/;
            if (!regex.test(correoInstitucional)) {
                event.preventDefault();
                alert('El correo institucional debe tener el dominio @cendoj.ramajudicial.gov.co');
            }
        });
    </script>

@endsection
