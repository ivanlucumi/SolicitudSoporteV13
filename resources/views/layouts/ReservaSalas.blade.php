<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="keywords" content="Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyErricsson, Motorola web design, SIRIS CALI, DISAJCALI, siriscali, disajcali, mision, vision, consejo superior de la judicatura, directorio teléfonico disajcali"/>
  <meta name="author" content="">
  <title>@yield('title')</title>
  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">


<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Material+Icons">

<link rel="shortcut icon" href="{{asset('img/icono.png')}}">

  

  <link rel="stylesheet" href="/adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/adminlte/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="/adminlte/bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="/adminlte/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="/adminlte/dist/css/AdminLTE.css">
  <link rel="stylesheet" href="/adminlte/dist/css/skins/skin-black.css">
  <link rel="stylesheet" href="/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  @stack('style')
  
 
<script async src="https://www.googletagmanager.com/gtag/js?id=G-GQV5YWSC6Y"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-GQV5YWSC6Y');
</script> 

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesnt work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <style>
    :root {
      font-family: 'Roboto', -apple-system, BlinkMacSystemFont, sans-serif;
      line-height: 1.5;
      font-weight: 400;
      font-size: 16px;
      color: #333333;
    }

    h1 { font-size: 1.75rem; font-weight: 600; color: #003162; }
    h2 { font-size: 1.5rem; font-weight: 600; color: #003162; }
    h3 { font-size: 1.25rem; font-weight: 600; color: #003162; }
    body { margin: 0; padding: 0; background-color: #f1f5f9; }

    /* Header Institucional Azul Sólido (Sin degradado) */
    .main-header .navbar {
      background-color: #004182 !important;
      border-bottom: 2px solid #003162;
    }
    .main-header .logo {
      background-color: #003162 !important;
      color: #ffffff !important;
      border-bottom: 2px solid #002244;
      font-weight: 700;
      letter-spacing: 0.5px;
      transition: background-color 0.2s ease;
    }
    .main-header .logo:hover {
      background-color: #002d59 !important;
    }
    .main-header .sidebar-toggle {
      color: #ffffff !important;
    }
    .main-header .sidebar-toggle:hover {
      background-color: #003162 !important;
    }
    .main-header .navbar .nav > li > a {
      color: #ffffff !important;
    }
    .main-header .navbar .nav > li > a:hover {
      background-color: #003162 !important;
    }

    /* Sidebar Institucional Azul */
    .main-sidebar, .sidebar-menu {
      background-color: #004182 !important;
    }
    .sidebar-menu .header {
      background-color: #003162 !important;
      color: #dbeafe !important;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      padding: 12px 15px;
      border-bottom: 1px solid #002244;
    }
    .sidebar-menu > li > a {
      color: #e2e8f0 !important;
      font-weight: 500;
      padding: 12px 15px;
      border-left: 3px solid transparent;
      transition: all 0.2s ease;
    }
    .sidebar-menu > li:hover > a,
    .sidebar-menu > li.active > a {
      color: #ffffff !important;
      background: #003162 !important;
      border-left-color: #38bdf8 !important;
    }
    .sidebar-menu > li > a > i {
      width: 24px;
      font-size: 16px;
      margin-right: 6px;
      text-align: center;
    }

    /* Contenido y Paneles Modernos */
    .content-wrapper {
      background-color: #f1f5f9 !important;
    }
    .content-header h1 {
      color: #003162;
      font-size: 20px;
      font-weight: 700;
      margin-top: 5px;
      margin-bottom: 10px;
    }
    .breadcrumb {
      background-color: #ffffff !important;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 8px 15px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .box.box-danger, .box.box-primary, .box {
      border: 1px solid #cbd5e1 !important;
      border-top: 3px solid #004182 !important;
      border-radius: 8px !important;
      box-shadow: 0 4px 16px rgba(0, 65, 130, 0.08) !important;
      background: #ffffff !important;
    }
    .btn-primary {
      background-color: #004182 !important;
      border-color: #003162 !important;
      color: #ffffff !important;
      transition: all 0.2s ease;
    }
    .btn-primary:hover {
      background-color: #003162 !important;
      box-shadow: 0 4px 12px rgba(0, 65, 130, 0.25);
    }

    /* Formularios Legibles y Accesibles */
    .form-label, label {
      font-size: 13px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 5px;
    }
    .form-control {
      font-size: 14px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      box-shadow: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .form-control:focus {
      border-color: #004182;
      box-shadow: 0 0 0 3px rgba(0, 65, 130, 0.15);
      outline: none;
    }
  </style>
</head>
<body class="hold-transition skin-black sidebar-mini">
<div class="wrapper">

  <!-- Main Header -->
  <header class="main-header">

    <!-- Logo -->
    <a href="{{ url()->previous() }}" class="logo">
      <span class="logo-mini"><b><img src="{{asset('img/icono.png')}}" width="36px" height="36px" alt="CSJ"></b></span>
      <span class="logo-lg"><i class="fa fa-university" style="margin-right: 6px;"></i><b>SIRIS CALI</b></span>
    </a>

    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top" role="navigation">
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <!-- Navbar Right Menu -->
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="display: flex; align-items: center; gap: 8px;">
              <img src="/img/cerrar.png" class="user-image" alt="User Image">
              <span class="hidden-xs" style="font-weight: 600;">{!! auth()->user()->name . " " . auth()->user()->lastname !!}</span>
            </a>
            <ul class="dropdown-menu" style="border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 6px 18px rgba(0,0,0,0.15);">
              <li style="padding: 10px;">
                <a class="btn btn-danger btn-block" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <i class="fa fa-sign-out"></i> Cerrar Sesión
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                  @csrf
                </form> 
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <!-- Left side column: Sidebar -->
  <aside class="main-sidebar">
    <section class="sidebar">
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header"><strong>PANEL DE OPCIONES</strong></li>
        
        <li class="{{ request()->url() == route('reservas.reserva.index') ? 'active' : '' }}">
          <a href="{{ route('reservas.reserva.index') }}">
            <i class="fa fa-home"></i> <span>CALENDARIO / INICIO</span>
          </a>
        </li>
        
        <li class="{{ request()->url() == route('reservas.hoy.salas') ? 'active' : '' }}">
          <a href="{{ route('reservas.hoy.salas') }}">
            <i class="fa fa-calendar-check-o"></i> <span>RESERVAS DE HOY</span>
          </a>
        </li>

        @if(isset($Ubicaciones) && count($Ubicaciones) > 0)
          <li class="header"><strong>SALAS POR EDIFICIO</strong></li>
          @php $primerEdificio = $Ubicaciones[0]->ciudad->nombre_edificio ?? ''; @endphp
          @foreach($Ubicaciones as $ubicacion)
            @php 
              $edificioNombre = $ubicacion->ciudad->nombre_edificio ?? $primerEdificio;
              $isActive = request()->url() == route('reservas.reserva.salas', $ubicacion->id);
            @endphp
            <li class="{{ $isActive ? 'active' : '' }}">
              <a href="{{ route('reservas.reserva.salas', $ubicacion->id) }}" title="{{ $edificioNombre }}">
                <i class="fa fa-building-o"></i> 
                <span>{{ $ubicacion->ubicacion_nombre }}</span>
                @if($edificioNombre)
                  <span class="label pull-right" style="background-color: #003162; color: #fff; font-size: 10px; border-radius: 4px;">{{ $edificioNombre }}</span>
                @endif
              </a>
            </li>
          @endforeach
        @endif
      </ul>
    </section>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <section class="content-header">
      <h1>
        <ol class="breadcrumb">
          <li><i class="fa fa-dashboard" style="color: #004182;"></i> @yield('cabecera')</li>
        </ol>
      </h1>
    </section>

    <!-- Main content -->
    <section class="content container-fluid">
      <div class="row">
        <div class="col-xs-12">
          <div class="box box-primary" style="border: 1px solid #cbd5e1; border-top: 3px solid #004182 !important; border-radius: 8px; box-shadow: 0 4px 16px rgba(0, 65, 130, 0.08); background: #ffffff;">
            <div class="container-fluid" style="padding: 20px 15px;">
              @include('alerts.flash-message')
              @include('../alerts.success')
              @include('../alerts.request')
              @yield('content')
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <!-- /.content-wrapper -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="pull-right hidden-xs">
      FP-IL
    </div>
    <!-- Default to the left -->
    <strong>Copyright &copy; 2018 <a href="{!! url('/legal')!!}" target="_blank">SIRIS CALI</a>.</strong> All rights reserved.
  </footer>


  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
  immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- REQUIRED JS SCRIPTS -->

<!-- jQuery 3 -->

<script src="/adminlte/bower_components/jquery/dist/jquery.min.js"></script>
<script src="/adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="/adminlte/bower_components/datatables.net/js/jquery.dataTables.min.js"></script> 
<script src="/adminlte/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script> 
<script src="/adminlte/dist/js/adminlte.min.js"></script>
<script src="/js/adminlte-layout.js"></script>


<script src="/adminlte/plugins/iCheck/icheck.min.js"></script>

@stack('scripts')

  
<!-- Optionally, you can add Slimscroll and FastClick plugins.
     Both of these plugins are recommended to enhance the
     user experience. -->
@include('layouts.script')

</body>
</html>