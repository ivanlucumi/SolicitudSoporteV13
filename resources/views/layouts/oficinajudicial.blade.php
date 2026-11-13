<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Oficina Judicial - Archivo Central') | SIRIS CALI</title>

  <link rel="shortcut icon" href="{{ asset('img/icono.png') }}">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700|Roboto:400,500,700">

  <!-- AdminLTE & Bootstrap CSS -->
  <link rel="stylesheet" href="/adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/adminlte/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="/adminlte/bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="/adminlte/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="/adminlte/dist/css/AdminLTE.css">
  <link rel="stylesheet" href="/adminlte/dist/css/skins/skin-blue.css">
  <link rel="stylesheet" href="/adminlte/bower_components/select2/dist/css/select2.min.css">
  <link rel="stylesheet" href="/css/style.css">

  <style>
    body, .wrapper {
      font-family: 'Source Sans Pro', 'Roboto', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background-color: #f8fafc;
    }
    .main-header .navbar {
      background-color: #0f172a !important;
      border-bottom: 2px solid #0284c7;
    }
    .main-header .logo {
      background-color: #0f172a !important;
      color: #ffffff !important;
      border-bottom: 2px solid #0284c7;
      font-weight: 800;
      letter-spacing: 0.5px;
    }
    .main-header .logo:hover {
      background-color: #1e293b !important;
    }
    .main-sidebar {
      background-color: #0f172a !important;
    }
    .sidebar-menu > li.header {
      color: #94a3b8 !important;
      background: #090d16 !important;
      font-size: 11px !important;
      text-transform: uppercase !important;
      letter-spacing: 0.8px !important;
      padding: 12px 18px !important;
      font-weight: 700 !important;
    }
    .sidebar-menu > li > a {
      color: #cbd5e1 !important;
      font-size: 13px !important;
      font-weight: 600 !important;
      padding: 12px 16px !important;
      border-left: 3px solid transparent;
      transition: all 0.2s ease;
    }
    .sidebar-menu > li:hover > a,
    .sidebar-menu > li.active > a {
      color: #ffffff !important;
      background: #1e293b !important;
      border-left-color: #0284c7 !important;
    }
    .sidebar-menu > li > a > i {
      margin-right: 8px;
      width: 18px;
      text-align: center;
    }
    .content-wrapper {
      background-color: #f8fafc !important;
      min-height: 90vh !important;
    }
    .main-footer {
      background-color: #ffffff !important;
      border-top: 1px solid #e2e8f0 !important;
      color: #64748b !important;
      padding: 12px 20px !important;
      font-size: 12px !important;
    }
    .badge-oficina {
      background: rgba(14, 165, 233, 0.2);
      border: 1px solid #0284c7;
      color: #38bdf8;
      padding: 3px 8px;
      border-radius: 12px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      margin-left: 6px;
    }
    /* Neutralizar cualquier remanente de AdminLTE box-danger si existiera */
    .box.box-danger {
      border-top: none !important;
      box-shadow: none !important;
      background: transparent !important;
      padding: 0 !important;
      margin-bottom: 0 !important;
    }
    .box.box-danger > .box-header { display: none !important; }
  </style>

  @stack('style')
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <!-- Main Header -->
  <header class="main-header">
    <!-- Logo -->
    <a href="{{ route('oficinajudicial.index') }}" class="logo">
      <span class="logo-mini"><img src="{{ asset('img/icono.png') }}" width="36" height="36" alt="Icono"></span>
      <span class="logo-lg">
        <b>SIRIS</b> CALI <span class="badge-oficina">OFJ</span>
      </span>
    </a>

    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top" role="navigation">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button" style="color: #ffffff;">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!-- Identificador de Módulo -->
          <li class="hidden-xs" style="padding: 15px 12px; color: #93c5fd; font-size: 13px; font-weight: 600;">
            <i class="fa fa-archive"></i> Archivo Central • Oficina Judicial
          </li>

          <!-- Menú Usuario -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color: #ffffff; font-weight: 600;">
              <i class="fa fa-user-circle-o fa-lg" style="margin-right: 5px;"></i>
              <span class="hidden-xs">{{ auth()->user()->name }} {{ auth()->user()->lastname }}</span>
              <span class="caret"></span>
            </a>
            <ul class="dropdown-menu" style="border-radius: 8px; box-shadow: 0 10px 20px rgba(0,0,0,0.15); border: 1px solid #e2e8f0; width: 260px;">
              <li class="user-header" style="background: linear-gradient(135deg, #0f172a, #1e293b); color: #ffffff; padding: 20px; text-align: center;">
                <i class="fa fa-user-circle-o fa-4x" style="color: #38bdf8; margin-bottom: 8px;"></i>
                <p style="margin: 0; font-weight: 700; font-size: 14px;">
                  {{ auth()->user()->name }} {{ auth()->user()->lastname }}
                  <small style="color: #94a3b8; display: block; margin-top: 4px;">
                    Rol: <strong>Oficina Judicial (29)</strong>
                  </small>
                </p>
              </li>
              <li class="user-footer" style="padding: 12px; background: #f8fafc;">
                <div class="pull-left">
                  <a href="{{ route('oficinajudicial.index') }}" class="btn btn-default btn-sm" style="border-radius: 4px; font-weight: 600;">
                    <i class="fa fa-home"></i> Inicio
                  </a>
                </div>
                <div class="pull-right">
                  <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-ofj').submit();" class="btn btn-danger btn-sm" style="border-radius: 4px; font-weight: 600;">
                    <i class="fa fa-sign-out"></i> Salir
                  </a>
                  <form id="logout-form-ofj" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                  </form>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <!-- Left Sidebar -->
  <aside class="main-sidebar">
    <section class="sidebar">
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">OFICINA JUDICIAL / ARCHIVO</li>

        <li class="{{ request()->routeIs('oficinajudicial.index') ? 'active' : '' }}">
          <a href="{{ route('oficinajudicial.index') }}">
            <i class="fa fa-dashboard text-aqua"></i>
            <span>Panel Oficina Judicial</span>
          </a>
        </li>

        <li class="{{ request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha') || (request()->routeIs('oficinajudicial.solicitudexpedientes.oficina.control') && request('sin_fecha') == '1') ? 'active' : '' }}">
          <a href="{{ route('oficinajudicial.solicitudexpedientes.asignarFecha') }}">
            <i class="fa fa-shield text-green"></i>
            <span>Pendientes Por Fecha</span>
            @php
              $pendientesFechaCount = \App\Models\IngresoOficinaJudicialSolicitud::whereNull('fecha_ingreso')->where('estado', 'SOLICITADO')->count();
            @endphp
            @if($pendientesFechaCount > 0)
              <span class="pull-right-container">
                <small class="label pull-right" style="background-color: #003f75; color: #ffffff; font-weight: 700; border-radius: 10px; padding: 2px 7px;">{{ $pendientesFechaCount }}</small>
              </span>
            @endif
          </a>
        </li>

        <li class="{{ (request()->routeIs('oficinajudicial.solicitudexpedientes.oficina.control') && request('sin_fecha') != '1') || (request()->routeIs('oficinajudicial.solicitudexpedientes.oficina.*') && !request()->routeIs('oficinajudicial.solicitudexpedientes.asignarFecha') && request('sin_fecha') != '1') ? 'active' : '' }}">
          <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.control') }}">
            <i class="fa fa-calendar-check-o text-aqua"></i>
            <span>Control Entrada y Sala</span>
          </a>
        </li>

        <li class="{{ request()->routeIs('oficinajudicial.solicitudexpedientes.historico') ? 'active' : '' }}">
          <a href="{{ route('oficinajudicial.solicitudexpedientes.historico') }}">
            <i class="fa fa-history text-yellow"></i>
            <span>Histórico de Expedientes</span>
          </a>
        </li>

        <li class="header">GESTIÓN Y REPORTES</li>

        <li>
          <a href="{{ route('oficinajudicial.solicitudexpedientes.oficina.excel') }}">
            <i class="fa fa-file-excel-o text-green"></i>
            <span>Descargar Reporte Excel</span>
          </a>
        </li>

        <li class="{{ request()->routeIs('oficinajudicial.solicitudexpedientes.usuario.create') ? 'active' : '' }}">
          <a href="{{ route('oficinajudicial.solicitudexpedientes.usuario.create') }}">
            <i class="fa fa-plus-circle text-aqua"></i>
            <span>Nueva Solicitud Especial</span>
          </a>
        </li>

        <li class="{{ request()->routeIs('usuario.solicitudexpedientes.usuario.index') ? 'active' : '' }}">
          <a href="{{ route('usuario.solicitudexpedientes.usuario.index') }}">
            <i class="fa fa-list text-primary"></i>
            <span>Listado de Solicitudes</span>
          </a>
        </li>
      </ul>
    </section>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    @if(trim($__env->yieldContent('cabecera')))
    <section class="content-header" style="padding: 15px 20px 0 20px;">
      <h1 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0;">
        @yield('cabecera')
      </h1>
    </section>
    @endif

    <section class="content" style="padding: 15px 20px 30px 20px; width: 100%; box-sizing: border-box;">
      @include('alerts.flash-message')
      @include('../alerts.success')
      @include('../alerts.request')
      @yield('content')
    </section>
  </div>

  <!-- Main Footer -->
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <strong>Sistema Judicial</strong> • Versión 13
    </div>
    <strong>Copyright &copy; {{ date('Y') }} <a href="{{ url('/') }}" target="_blank" style="color: #0284c7;">SIRIS CALI</a>.</strong> Módulo Oficina Judicial / Archivo Central.
  </footer>
</div>

<!-- SCRIPTS -->
<script src="/adminlte/bower_components/jquery/dist/jquery.min.js"></script>
<script src="/adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="/adminlte/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="/adminlte/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script src="/adminlte/dist/js/adminlte.min.js"></script>
<script src="/adminlte/bower_components/select2/dist/js/select2.full.min.js"></script>

<script>
  $(function () {
    if ($.fn.select2) {
      $('.select2').select2();
    }
  });
</script>

@stack('scripts')
@include('partials.popup_global')
</body>
</html>
