<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="keywords" content="SIRIS CALI, DISAJCALI, Acta de Instalacion Portatiles, Rama Judicial"/>
  <meta name="author" content="Consejo Superior de la Judicatura - Seccional Cali">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>ACTA DE INSTALACIÓN - PORTÁTILES</title>

  <!-- Favicon -->
  <link rel="shortcut icon" href="{{ asset('img/icono.png') }}">

  <!-- Fonts & Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  <!-- jQuery & Select2 -->
  <script src="/js/jquery.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <!-- SweetAlert2 -->
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root {
      --primary-color: #004182;
      --primary-hover: #003162;
      --bg-body: #f1f5f9;
      --card-bg: #ffffff;
      --card-border: #e2e8f0;
      --text-main: #1e293b;
      --text-muted: #64748b;
      --border-focus: #004182;
      --border-color: #cbd5e1;
    }

    body {
      background-color: var(--bg-body);
      font-family: 'Roboto', sans-serif;
      color: var(--text-main);
      margin: 0;
      padding-bottom: 70px;
      font-size: 14px;
    }

    /* Encabezado Corporativo */
    .header-banner {
      background-color: #ffffff;
      border-bottom: 3px solid var(--primary-color);
      padding: 16px 0;
      margin-bottom: 28px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.04);
    }

    .header-banner .logo-img {
      max-height: 52px;
      object-fit: contain;
    }

    .header-banner .title-text {
      text-align: right;
      color: var(--primary-color);
      font-weight: 700;
      font-size: 15px;
      line-height: 1.3;
      margin: 0;
    }

    .header-banner .subtitle-text {
      font-size: 13px;
      color: var(--text-muted);
      font-weight: 500;
      margin: 0;
    }

    /* Tarjetas de Sección (Módulos con Efecto) */
    .section-card {
      background: var(--card-bg);
      border: 1px solid var(--card-border);
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
      margin-bottom: 24px;
      overflow: hidden;
      transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .section-card:hover {
      box-shadow: 0 8px 18px rgba(0, 65, 130, 0.08);
      border-color: #cbd5e1;
      transform: translateY(-2px);
    }

    .section-header {
      background-color: var(--primary-color);
      color: #ffffff;
      padding: 13px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .section-header h4 {
      margin: 0;
      font-size: 15px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
      color: #ffffff !important;
      letter-spacing: 0.3px;
    }

    .section-header .section-badge {
      background-color: #ffffff;
      color: var(--primary-color);
      font-size: 11px;
      font-weight: 700;
      padding: 4px 10px;
      border-radius: 9999px;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }

    .section-body {
      padding: 22px;
      background: #ffffff;
    }

    /* Subtítulos de Grupo Interno */
    .group-subtitle {
      font-size: 13px;
      font-weight: 700;
      color: var(--primary-color);
      border-bottom: 2px solid #e2e8f0;
      padding-bottom: 6px;
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }

    /* Form Controls */
    .form-label {
      font-size: 12px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 6px;
      text-transform: uppercase;
      letter-spacing: 0.3px;
    }

    .form-label span.req {
      color: #dc2626;
      font-weight: bold;
    }

    .form-control, .form-select {
      font-size: 13.5px;
      border: 1px solid var(--border-color);
      border-radius: 6px;
      padding: 8px 12px;
      color: #1e293b;
      background-color: #ffffff;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--border-focus);
      box-shadow: 0 0 0 3px rgba(0, 65, 130, 0.12);
      outline: none;
    }

    .form-control::placeholder {
      color: #94a3b8;
      font-size: 13px;
    }

    /* Estilo del Select2 adaptado */
    .select2-container--default .select2-selection--single {
      height: 38px !important;
      border: 1px solid var(--border-color) !important;
      border-radius: 6px !important;
      padding: 5px 8px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 26px !important;
      font-size: 13.5px;
      color: #1e293b;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 36px !important;
    }
    .select2-dropdown {
      border: 1px solid var(--border-color) !important;
      border-radius: 6px !important;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
    }

    /* Módulo de Firma */
    .signature-container {
      background-color: #ffffff;
      border: 2px dashed #cbd5e1;
      border-radius: 8px;
      padding: 15px;
      text-align: center;
      transition: border-color 0.2s ease, background-color 0.2s ease;
      position: relative;
    }

    .signature-container.signed {
      border-color: #059669;
      background-color: #f0fdf4;
    }

    .signature-canvas-wrapper {
      position: relative;
      background-color: #ffffff;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      display: inline-block;
      max-width: 100%;
      overflow: hidden;
      box-shadow: inset 0 1px 3px rgba(0,0,0,0.03);
    }

    #draw-canvas {
      display: block;
      cursor: crosshair;
      touch-action: none;
      max-width: 100%;
      height: auto;
    }

    .signature-guide-line {
      position: absolute;
      bottom: 45px;
      left: 15px;
      right: 15px;
      border-bottom: 1px dashed #94a3b8;
      pointer-events: none;
      display: flex;
      justify-content: space-between;
      color: #94a3b8;
      font-size: 11px;
      font-weight: 500;
      padding-bottom: 2px;
    }

    .signature-status-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      font-weight: 600;
      padding: 6px 14px;
      border-radius: 9999px;
      margin-top: 10px;
    }

    .status-pending {
      background-color: #fef3c7;
      color: #92400e;
      border: 1px solid #fde68a;
    }

    .status-signed {
      background-color: #d1fae5;
      color: #065f46;
      border: 1px solid #a7f3d0;
    }

    /* Botones Institucionales */
    .btn-solid-primary {
      background-color: var(--primary-color);
      border: 1px solid var(--primary-color);
      color: #ffffff !important;
      font-weight: 600;
      border-radius: 6px;
      padding: 9px 20px;
      font-size: 14px;
      transition: background-color 0.2s ease, transform 0.1s ease;
    }
    .btn-solid-primary:hover {
      background-color: var(--primary-hover);
      border-color: var(--primary-hover);
      transform: translateY(-1px);
    }

    .btn-solid-secondary {
      background-color: #f1f5f9;
      border: 1px solid #cbd5e1;
      color: #334155 !important;
      font-weight: 600;
      border-radius: 6px;
      padding: 9px 20px;
      font-size: 14px;
      transition: background-color 0.2s ease;
    }
    .btn-solid-secondary:hover {
      background-color: #e2e8f0;
    }

    .btn-submit-main {
      background-color: var(--primary-color);
      border: none;
      color: #ffffff;
      font-size: 15px;
      font-weight: 700;
      padding: 13px 28px;
      border-radius: 6px;
      letter-spacing: 0.5px;
      transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.1s ease;
      box-shadow: 0 4px 10px rgba(0, 65, 130, 0.2);
    }
    .btn-submit-main:hover {
      background-color: var(--primary-hover);
      box-shadow: 0 6px 14px rgba(0, 65, 130, 0.28);
      transform: translateY(-2px);
      color: #ffffff;
    }

    /* Footer Fijo Institucional */
    .footer-fixed {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background-color: var(--primary-color);
      color: #ffffff;
      font-size: 12px;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 1000;
      box-shadow: 0 -2px 6px rgba(0,0,0,0.08);
    }

    @media (max-width: 768px) {
      .header-banner .title-text {
        text-align: center;
        margin-top: 10px;
      }
      .footer-fixed {
        flex-direction: column;
        text-align: center;
        gap: 4px;
        font-size: 11px;
      }
    }
  </style>
</head>

<body>

  <!-- BANNER PRINCIPAL DE ENCABEZADO -->
  <header class="header-banner">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-12 col-md-4 text-center text-md-start">
          <img src="/img/logoLargo.png" alt="Rama Judicial" class="logo-img img-fluid">
        </div>
        <div class="col-12 col-md-8 text-center text-md-end mt-2 mt-md-0">
          <h2 class="title-text">CONSEJO SUPERIOR DE LA JUDICATURA</h2>
          <p class="subtitle-text">Dirección Ejecutiva Seccional de Administración Judicial - Cali</p>
        </div>
      </div>
    </div>
  </header>

  <!-- CONTENEDOR PRINCIPAL -->
  <main class="container">

    <!-- ALERTAS -->
    <div class="row justify-content-center">
      <div class="col-12">
        @include('alerts.flash-message')
        @include('../alerts.success')
        @include('../alerts.request')
      </div>
    </div>

    <!-- TÍTULO DEL ACTA -->
    <div class="section-card text-center mb-4">
      <div class="section-header justify-content-center" style="padding: 16px;">
        <h4 style="font-size: 17px; font-weight: 700; text-transform: uppercase;">
          <i class="fa fa-laptop"></i> ACTA DE INSTALACIÓN PORTÁTIL - ORDEN DE COMPRA 116415 DE 2023
        </h4>
      </div>
    </div>

    <!-- FORMULARIO DE PORTÁTILES -->
    @if ($soporte->id)
      <form id="form-portatiles" action="{{ route('tecnico.firma.portatiles.store', $soporte->id) }}" method="POST">
      @csrf
      @method('PUT')
    @else
      <form id="form-portatiles" action="{{ route('tecnico.firma.portatiles.store') }}" method="POST">
      @csrf
    @endif

      <!-- MÓDULO 1: INFORMACIÓN DEL SERVICIO -->
      <div class="section-card">
        <div class="section-header">
          <h4><i class="fa fa-calendar-check-o"></i> 1. Información del Servicio</h4>
          <span class="section-badge">Módulo 1</span>
        </div>
        <div class="section-body">
          <div class="row">
            <div class="col-12 col-md-4">
              <label class="form-label" for="fecha_instalacion">
                Fecha de Instalación: <span class="req">*</span>
              </label>
              <input id="fecha_instalacion" class="form-control @error('fecha_instalacion') is-invalid @enderror" 
                     autocomplete="off" type="date" name="fecha_instalacion" 
                     value="{{ old('fecha_instalacion', $soporte->fecha_instalacion ?? date('Y-m-d')) }}" required>
              @error('fecha_instalacion')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- MÓDULO 2: DATOS DEL DESPACHO Y CONTACTO -->
      <div class="section-card">
        <div class="section-header">
          <h4><i class="fa fa-university"></i> 2. Datos del Despacho y Funcionario Receptor</h4>
          <span class="section-badge">Módulo 2</span>
        </div>
        <div class="section-body">
          <div class="row g-3">
            
            <div class="col-12 col-md-4">
              <label class="form-label" for="numero_cedula">
                No. Identificación (Cédula): <span class="req">*</span>
              </label>
              <input id="numero_cedula" class="form-control @error('numero_cedula') is-invalid @enderror" 
                     placeholder="Ingrese cédula para autocompletar" min="1" autocomplete="off" type="number" 
                     name="numero_cedula" value="{{ old('numero_cedula', $soporte->numero_cedula ?? '') }}" required>
              @error('numero_cedula')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label" for="nombre_contacto">
                Nombre del Contacto / Funcionario: <span class="req">*</span>
              </label>
              <input id="nombre_contacto" class="form-control input_nombre @error('nombre_contacto') is-invalid @enderror" 
                     pattern="[a-zA-Z\u00F1\u00D1\u00E0-\u00FC ]{2,254}" placeholder="Nombre completo" 
                     autocomplete="off" type="text" name="nombre_contacto" 
                     value="{{ old('nombre_contacto', $soporte->nombre_contacto ?? '') }}" required>
              @error('nombre_contacto')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <span id="message" class="text-danger small" style="display:none;">Solo letras (A-Z o a-z).</span>
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label" for="seccional">
                Seccional: <span class="req">*</span>
              </label>
              <input id="seccional" class="form-control input_apellido @error('seccional') is-invalid @enderror" 
                     placeholder="Ej: CALI" autocomplete="off" type="text" name="seccional" 
                     value="{{ old('seccional', $soporte->seccional ?? '') }}" required>
              @error('seccional')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label" for="ciudad">
                Ciudad: <span class="req">*</span>
              </label>
              <select id="ciudad" class="form-control select2 @error('ciudad') is-invalid @enderror" name="ciudad" required style="width: 100%;">
                <option value="">Seleccione Ciudad</option>
                @foreach($ciudades as $key => $value)
                  <option value="{{ $key }}" @selected(old('ciudad', $soporte->ciudad) == $key)>{{ $value }}</option>
                @endforeach
              </select>
              @error('ciudad')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label" for="direccion">
                Dirección del Despacho: <span class="req">*</span>
              </label>
              <input id="direccion" class="form-control @error('direccion') is-invalid @enderror" 
                     placeholder="Ej: Calle 8 No. 1-16 Piso 3" autocomplete="off" type="text" name="direccion" 
                     value="{{ old('direccion', $soporte->direccion ?? '') }}" required>
              @error('direccion')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label" for="telefono">
                Teléfono / Extensión: <span class="req">*</span>
              </label>
              <input id="telefono" class="form-control @error('telefono') is-invalid @enderror" 
                     placeholder="Ej: 8986868 EXT 1234" autocomplete="off" type="text" name="telefono" 
                     value="{{ old('telefono', $soporte->telefono ?? '') }}" required>
              @error('telefono')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label" for="email">
                Correo Electrónico: <span class="req">*</span>
              </label>
              <input id="email" class="form-control @error('email') is-invalid @enderror" 
                     placeholder="ejemplo@cendoj.ramajudicial.gov.co" autocomplete="off" type="email" name="email" 
                     value="{{ old('email', $soporte->email ?? '') }}" required>
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label" for="despacho">
                Despacho Judicial: <span class="req">*</span>
              </label>
              <select id="despacho" class="form-control select2 @error('despacho') is-invalid @enderror" name="despacho" required style="width: 100%;">
                <option value="">Seleccione Despacho</option>
                @foreach($despachos as $key => $value)
                  <option value="{{ $key }}" @selected(old('despacho', $soporte->despacho_id) == $key)>{{ $value }}</option>
                @endforeach
              </select>
              @error('despacho')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

          </div>
        </div>
      </div>

      <!-- MÓDULO 3: DATOS DEL EQUIPO Y PERIFÉRICOS -->
      <div class="section-card">
        <div class="section-header">
          <h4><i class="fa fa-laptop"></i> 3. Datos del Portátil y Periféricos Instalados</h4>
          <span class="section-badge">Módulo 3</span>
        </div>
        <div class="section-body">
          
          <!-- SUBGRUPO 1: PORTATIL -->
          <div class="group-subtitle">
            <i class="fa fa-hdd-o"></i> Especificaciones del Portátil
          </div>
          <div class="row g-3 mb-4">
            
            <div class="col-12 col-md-2">
              <label class="form-label" for="num_caja">
                No. Caja: <span class="req">*</span>
              </label>
              <input id="num_caja" class="form-control @error('num_caja') is-invalid @enderror" 
                     placeholder="Caja No." autocomplete="off" type="text" name="num_caja" 
                     value="{{ old('num_caja', $soporte->num_caja ?? '') }}" required>
              @error('num_caja')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-3">
              <label class="form-label" for="placa_equipo">
                Placa Inventario: <span class="req">*</span>
              </label>
              <input id="placa_equipo" class="form-control @error('placa_equipo') is-invalid @enderror" 
                     placeholder="Placa del equipo" autocomplete="off" type="text" name="placa_equipo" 
                     value="{{ old('placa_equipo', $soporte->placa_equipo ?? '') }}" required>
              @error('placa_equipo')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-3">
              <label class="form-label" for="serial_equipo">
                Serial Equipo: <span class="req">*</span>
              </label>
              <input id="serial_equipo" class="form-control @error('serial_equipo') is-invalid @enderror" 
                     placeholder="Serial automático por caja" autocomplete="off" type="text" name="serial_equipo" 
                     value="{{ old('serial_equipo', $soporte->serial_equipo ?? '') }}" required>
              @error('serial_equipo')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-2">
              <label class="form-label" for="marca">
                Marca: <span class="req">*</span>
              </label>
              <input id="marca" class="form-control @error('marca') is-invalid @enderror" 
                     placeholder="Marca" autocomplete="off" type="text" name="marca" 
                     value="{{ old('marca', $soporte->marca ?? '') }}" required>
              @error('marca')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-2">
              <label class="form-label" for="modelo">
                Modelo: <span class="req">*</span>
              </label>
              <input id="modelo" class="form-control @error('modelo') is-invalid @enderror" 
                     placeholder="Modelo" autocomplete="off" type="text" name="modelo" 
                     value="{{ old('modelo', $soporte->modelo ?? '') }}" required>
              @error('modelo')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label" for="ip">
                Dirección IP Portátil: <span class="req">*</span>
              </label>
              <input id="ip" class="form-control @error('ip') is-invalid @enderror" 
                     placeholder="Ej: 192.168.1.150" autocomplete="off" type="text" name="ip" 
                     value="{{ old('ip', $soporte->ip ?? '') }}" required>
              @error('ip')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div id="demo" class="small mt-1 text-muted"></div>
            </div>

          </div>

          <!-- SUBGRUPO 2: PERIFÉRICOS (TECLADO Y MOUSE) -->
          <div class="group-subtitle">
            <i class="fa fa-keyboard-o"></i> Periféricos Asignados
          </div>
          <div class="row g-3">
            
            <div class="col-12 col-md-3">
              <label class="form-label" for="placa_teclado">
                Placa Teclado: <span class="req">*</span>
              </label>
              <input id="placa_teclado" class="form-control @error('placa_teclado') is-invalid @enderror" 
                     placeholder="Placa del teclado" autocomplete="off" type="text" name="placa_teclado" 
                     value="{{ old('placa_teclado', $soporte->placa_teclado ?? '') }}" required>
              @error('placa_teclado')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-3">
              <label class="form-label" for="serial_teclado">
                Serial Teclado: <span class="req">*</span>
              </label>
              <input id="serial_teclado" class="form-control @error('serial_teclado') is-invalid @enderror" 
                     placeholder="Serial del teclado" autocomplete="off" type="text" name="serial_teclado" 
                     value="{{ old('serial_teclado', $soporte->serial_teclado ?? '') }}" required>
              @error('serial_teclado')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-3">
              <label class="form-label" for="placa_mouse">
                Placa Mouse: <span class="req">*</span>
              </label>
              <input id="placa_mouse" class="form-control @error('placa_mouse') is-invalid @enderror" 
                     placeholder="Placa del mouse" autocomplete="off" type="text" name="placa_mouse" 
                     value="{{ old('placa_mouse', $soporte->placa_mouse ?? '') }}" required>
              @error('placa_mouse')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-3">
              <label class="form-label" for="serial_mouse">
                Serial Mouse: <span class="req">*</span>
              </label>
              <input id="serial_mouse" class="form-control @error('serial_mouse') is-invalid @enderror" 
                     placeholder="Serial del mouse" autocomplete="off" type="text" name="serial_mouse" 
                     value="{{ old('serial_mouse', $soporte->serial_mouse ?? '') }}" required>
              @error('serial_mouse')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

          </div>

        </div>
      </div>

      <!-- MÓDULO 4: DESCRIPCIÓN DEL SERVICIO Y OBSERVACIONES -->
      <div class="section-card">
        <div class="section-header">
          <h4><i class="fa fa-align-left"></i> 4. Diagnóstico, Servicio y Observaciones</h4>
          <span class="section-badge">Módulo 4</span>
        </div>
        <div class="section-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label" for="descripcion_servicio">
                Descripción del Servicio Realizado: <span class="req">*</span>
              </label>
              <textarea id="descripcion_servicio" class="form-control @error('descripcion_servicio') is-invalid @enderror" 
                        style="height: 90px;" placeholder="Detalles de la instalación del servicio..." 
                        autocomplete="off" name="descripcion_servicio" required>{{ old('descripcion_servicio', $soporte->descripcion_servicio ?? 'La instalación del portatil en el despacho se lleva a cabo de acuerdo con la distribución establecida por el Supervisor del Contrato.') }}</textarea>
              @error('descripcion_servicio')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12">
              <label class="form-label" for="observaciones">
                Observaciones del Técnico: <span class="req">*</span>
              </label>
              <textarea id="observaciones" class="form-control @error('observaciones') is-invalid @enderror" 
                        style="height: 90px;" placeholder="Ingrese cualquier novedad u observación técnica..." 
                        autocomplete="off" name="observaciones" required>{{ old('observaciones', $soporte->observaciones ?? 'Se realiza entrega a satisfacción del equipo en funcionamiento.') }}</textarea>
              @error('observaciones')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- MÓDULO 5: FIRMA DIGITAL DE ACEPTACIÓN -->
      <div class="section-card">
        <div class="section-header">
          <h4><i class="fa fa-pencil-square-o"></i> 5. Firma Digital de Aceptación del Ingreso</h4>
          <span class="section-badge">Módulo 5</span>
        </div>
        <div class="section-body">
          <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
              
              <div class="text-center mb-3">
                <p class="mb-1 text-muted" style="font-size: 13px;">
                  Dibuje la firma dentro del recuadro usando el ratón o la pantalla táctil.
                </p>
                <div id="firma-indicator" class="signature-status-pill status-pending">
                  <i class="fa fa-pencil"></i> <span id="firma-text">Pendiente de Firma</span>
                </div>
              </div>

              <!-- CONTENEDOR DEL CANVAS DE FIRMA -->
              <div class="signature-container mb-3" id="signature-container">
                <div class="signature-canvas-wrapper">
                  <canvas id="draw-canvas" width="440" height="220">
                    Su navegador no soporta lienzo interactivo HTML5.
                  </canvas>
                  <div class="signature-guide-line">
                    <span>X</span>
                    <span>Línea de Firma del Funcionario</span>
                  </div>
                </div>
              </div>

              <!-- BOTONES DE ACCIÓN DE FIRMA -->
              <div class="d-flex justify-content-center gap-3">
                <div id="muestro-guardar" style="display: block;">
                  <button class="btn btn-solid-secondary btn-sm" id="draw-clearBtn" type="button" title="Borrar trazo actual">
                    <i class="fa fa-eraser"></i> Volver a Firmar
                  </button>
                </div>
                <div id="oculto-guardar" style="display: block;">
                  <button class="btn btn-solid-primary btn-sm btn-guardar" type="button" id="draw-submitBtn" title="Confirmar firma">
                    <i class="fa fa-check"></i> Confirmar Firma
                  </button>
                </div>
              </div>

              <!-- INPUT OCULTO DE FIRMA OBLIGATORIA -->
              <input type="hidden" name="firma" id="imagen" value="{{ old('firma', '') }}" required>

            </div>
          </div>
        </div>
      </div>

      <!-- BOTÓN DE ENVÍO FINAL -->
      <div class="row mt-4 mb-5">
        <div class="col-12 text-center">
          <button id="bt_envio" type="submit" class="btn btn-submit-main px-5">
            <i class="fa fa-save"></i> REGISTRAR INFORMACIÓN DEL ACTA
          </button>
        </div>
      </div>

    </form>

  </main>

  <!-- FOOTER INFORMATIVO -->
  <footer class="footer-fixed">
    <div>
      <i class="fa fa-shield"></i> Sistema de Gestión y Soporte TI - Rama Judicial Seccional Cali
    </div>
    <div>
      Acta de Portátiles Digitalizada &bull; {{ date('Y') }}
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

  <!-- SELECT2 INICIALIZACIÓN -->
  <script>
    $(document).ready(function() {
      $('.select2').select2({
        width: '100%',
        placeholder: 'Seleccione una opción'
      });
    });
  </script>

  <!-- SCRIPT DIGITAL CANVAS SIGNATURE ENGINE -->
  <script>
    (function() {
      window.requestAnimFrame = (function (callback) {
        return window.requestAnimationFrame ||
              window.webkitRequestAnimationFrame ||
              window.mozRequestAnimationFrame ||
              window.oRequestAnimationFrame ||
              window.msRequestAnimationFrame ||
              function (callback) {
                 window.setTimeout(callback, 1000 / 60);
              };
      })();

      var canvas = document.getElementById("draw-canvas");
      var ctx = canvas.getContext("2d");
      var hiddenInput = document.getElementById("imagen");
      var clearBtn = document.getElementById("draw-clearBtn");
      var submitBtn = document.getElementById("draw-submitBtn");
      var indicator = document.getElementById("firma-indicator");
      var indicatorText = document.getElementById("firma-text");
      var container = document.getElementById("signature-container");

      var drawing = false;
      var hasDrawn = false;
      var mousePos = { x: 0, y: 0 };
      var lastPos = mousePos;

      // Configuración de trazo fluido y elegante
      ctx.strokeStyle = "#002b49";
      ctx.lineWidth = 2.6;
      ctx.lineCap = "round";
      ctx.lineJoin = "round";

      // Restauración de firma previa en caso de redirección por error de validación
      var oldFirma = {!! json_encode(old('firma', '')) !!};
      if (oldFirma && oldFirma.indexOf('data:image') === 0) {
        var preImg = new Image();
        preImg.onload = function() {
          ctx.drawImage(preImg, 0, 0);
          hasDrawn = true;
          hiddenInput.value = oldFirma;
          indicator.className = "signature-status-pill status-signed";
          indicatorText.innerHTML = '<i class="fa fa-check-circle"></i> Firma Capturada';
          container.classList.add("signed");
        };
        preImg.src = oldFirma;
      }

      // Obtener coordenadas de mouse
      function getMousePos(canvasDom, mouseEvent) {
        var rect = canvasDom.getBoundingClientRect();
        var scaleX = canvasDom.width / rect.width;
        var scaleY = canvasDom.height / rect.height;
        return {
          x: (mouseEvent.clientX - rect.left) * scaleX,
          y: (mouseEvent.clientY - rect.top) * scaleY
        };
      }

      // Obtener coordenadas de touch
      function getTouchPos(canvasDom, touchEvent) {
        var rect = canvasDom.getBoundingClientRect();
        var scaleX = canvasDom.width / rect.width;
        var scaleY = canvasDom.height / rect.height;
        return {
          x: (touchEvent.touches[0].clientX - rect.left) * scaleX,
          y: (touchEvent.touches[0].clientY - rect.top) * scaleY
        };
      }

      // Renderizar trazo
      function renderCanvas() {
        if (drawing) {
          ctx.beginPath();
          ctx.moveTo(lastPos.x, lastPos.y);
          ctx.lineTo(mousePos.x, mousePos.y);
          ctx.stroke();
          lastPos = mousePos;
        }
      }

      // Limpiar lienzo
      function clearCanvas() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasDrawn = false;
        hiddenInput.value = '';
        indicator.className = "signature-status-pill status-pending";
        indicatorText.innerText = "Pendiente de Firma";
        container.classList.remove("signed");
      }

      // Eventos de ratón
      canvas.addEventListener("mousedown", function(e) {
        drawing = true;
        hasDrawn = true;
        lastPos = getMousePos(canvas, e);
      }, false);

      canvas.addEventListener("mouseup", function(e) {
        drawing = false;
        autoSyncFirma();
      }, false);

      canvas.addEventListener("mousemove", function(e) {
        mousePos = getMousePos(canvas, e);
      }, false);

      // Eventos táctiles (Móviles / Tablets)
      canvas.addEventListener("touchstart", function(e) {
        mousePos = getTouchPos(canvas, e);
        e.preventDefault();
        drawing = true;
        hasDrawn = true;
        lastPos = mousePos;
      }, false);

      canvas.addEventListener("touchend", function(e) {
        e.preventDefault();
        drawing = false;
        autoSyncFirma();
      }, false);

      canvas.addEventListener("touchmove", function(e) {
        e.preventDefault();
        mousePos = getTouchPos(canvas, e);
      }, false);

      // Sincronización automática de firma al soltar
      function autoSyncFirma() {
        if (hasDrawn) {
          var dataUrl = canvas.toDataURL("image/png");
          hiddenInput.value = dataUrl;
          indicator.className = "signature-status-pill status-signed";
          indicatorText.innerHTML = '<i class="fa fa-check-circle"></i> Firma Capturada';
          container.classList.add("signed");
        }
      }

      // Botón: Volver a firmar
      clearBtn.addEventListener("click", function(e) {
        e.preventDefault();
        clearCanvas();
      }, false);

      // Botón: Confirmar firma
      submitBtn.addEventListener("click", function(e) {
        e.preventDefault();
        if (!hasDrawn) {
          Swal.fire({
            icon: 'warning',
            title: 'Lienzo Vacío',
            text: 'Por favor, realice la firma en el recuadro antes de confirmarla.',
            confirmButtonColor: '#004182'
          });
          return;
        }
        autoSyncFirma();
        Swal.fire({
          icon: 'success',
          title: 'Firma Confirmada',
          text: 'La firma ha sido capturada y asociada al acta.',
          timer: 1800,
          showConfirmButton: false
        });
      }, false);

      // Loop de dibujo continuo
      (function drawLoop() {
        requestAnimFrame(drawLoop);
        renderCanvas();
      })();

      // Validación al enviar el formulario
      var form = document.getElementById('form-portatiles');
      if (form) {
        form.addEventListener('submit', function(e) {
          if (!hiddenInput.value || hiddenInput.value.trim() === '' || !hasDrawn) {
            e.preventDefault();
            Swal.fire({
              icon: 'error',
              title: 'Firma Requerida',
              text: 'Debe firmar el acta de instalación para poder continuar.',
              confirmButtonColor: '#004182'
            });
            // Hacer scroll hasta el contenedor de la firma
            container.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return false;
          }
        });
      }

    })();
  </script>

  <!-- AUTOCOMPLETADOS Y LOGICA DE CAMPOS -->
  <script>
    // AUTOCOMPLETADO POR CÉDULA
    var verifCedula = document.getElementById('numero_cedula');
    if (verifCedula) {
      verifCedula.addEventListener('input', function() {
        if (this.value.trim().length >= 4) {
          $.get("/tecnico/soporte/consulta/cedula/corte/" + this.value, function(response) {
            if (response && Object.keys(response).length > 0) {
              document.getElementById('nombre_contacto').value = (response[0].nameE || '') + " " + (response[0].lastnameE || '');
              document.getElementById('telefono').value = (response[0].telefono || '') + (response[0].extension ? " EXT " + response[0].extension : '');
              document.getElementById('direccion').value = response[0].direccion || '';
              document.getElementById('seccional').value = "CALI";
              document.getElementById('email').value = response[0].correoD || '';
              
              if (response[0].cod_despacho) {
                $("#despacho").val(response[0].cod_despacho).trigger('change');
              }
              if (response[0].nombreCiudad) {
                $("#ciudad").val(response[0].nombreCiudad).trigger('change');
              }
            }
          });
        }
      });
    }

    // AUTOCOMPLETADO POR NUMERO DE CAJA / SERIAL
    var verifSerie = document.getElementById('num_caja');
    if (verifSerie) {
      verifSerie.addEventListener('input', function() {
        document.getElementById('placa_equipo').value = "";
        document.getElementById('serial_equipo').value = "";
        document.getElementById('marca').value = "";
        document.getElementById('modelo').value = "";
        document.getElementById('placa_teclado').value = "";
        document.getElementById('serial_teclado').value = "";
        document.getElementById('placa_mouse').value = "";
        document.getElementById('serial_mouse').value = "";

        if (this.value.trim().length >= 1) {
          $.get("/tecnico/soporte/consulta/serie/portatil/" + this.value, function(response) {
            if (response && Object.keys(response).length > 0) {
              document.getElementById('placa_equipo').value = response.placa_equipo || '';
              document.getElementById('serial_equipo').value = response.serial_equipo || '';
              document.getElementById('marca').value = response.marca || '';
              document.getElementById('modelo').value = response.modelo || '';
              document.getElementById('placa_teclado').value = response.placa_teclado || '';
              document.getElementById('serial_teclado').value = response.serial_teclado || '';
              document.getElementById('placa_mouse').value = response.placa_mouse || '';
              document.getElementById('serial_mouse').value = response.serial_mouse || '';

              if (response.placa_equipo === "PORTATIL ASIGNADO") {
                Swal.fire({
                  icon: 'warning',
                  title: 'Equipo Ya Asignado',
                  text: 'Este portátil ya se encuentra registrado como asignado.',
                  confirmButtonColor: '#004182'
                });
              } else if (response.placa_equipo && response.placa_equipo.indexOf("NO EXISTE") !== -1) {
                Swal.fire({
                  icon: 'info',
                  title: 'Caja No Encontrada',
                  text: 'Verifique el número de caja ingresado.',
                  confirmButtonColor: '#004182'
                });
              }
            }
          });
        }
      });
    }

    // RESTRICCIÓN DE CARACTERES EN NOMBRE
    $(".input_nombre").on("keypress", function(event) {
      if ((event.which > 33 && event.which < 65) || (event.which > 91 && event.which < 95) || (event.which > 120 && event.which < 126) || (event.which == 168) || $(this).val().length >= 80) {
        return false;
      }
    });

    // VALIDACIÓN FORMATO IPV4
    var inputIp = document.getElementById('ip');
    if (inputIp) {
      inputIp.addEventListener('change', function() {
        var ipRegex = /^(([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\.){3}([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])$/;
        var content = $("#ip").val();
        var demo = $("#demo");

        if (ipRegex.test(content)) {
          demo.html('<span class="text-success"><i class="fa fa-check"></i> Dirección IP válida</span>');
        } else {
          demo.html('<span class="text-danger"><i class="fa fa-warning"></i> Formato de IP no válido</span>');
          Swal.fire({
            icon: 'warning',
            title: 'IP Inválida',
            text: 'Verifique la dirección IP ingresada (Ej: 192.168.1.150)',
            confirmButtonColor: '#004182'
          });
        }
      });
    }
  </script>

</body>
</html>
