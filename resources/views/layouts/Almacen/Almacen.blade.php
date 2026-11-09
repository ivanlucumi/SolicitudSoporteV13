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
  
  <!-- Material Design Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
    
    
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Material+Icons">
    
    <link rel="shortcut icon" href="{{asset('img/icono.png')}}">

  

  <link rel="stylesheet" href="{{ asset('adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/bower_components/font-awesome/css/font-awesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/bower_components/Ionicons/css/ionicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/AdminLTE.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/skins/skin-blue.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/bower_components/select2/dist/css/select2.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    /* =================================================================
       ESTILOS MODERNOS SÓLIDOS - MÓDULO ALMACÉN (AZUL SIN DEGRADADO)
       ================================================================= */
    :root {
      --almacen-blue: #004182;
      --almacen-blue-hover: #002d5a;
      --almacen-blue-light: #f0f7ff;
      --almacen-blue-border: #cbd5e1;
      --almacen-accent: #0284c7;
      --almacen-text: #1e293b;
      --almacen-text-muted: #64748b;
      --almacen-bg: #f8fafc;
    }

    body.skin-blue {
      background-color: var(--almacen-bg) !important;
      color: var(--almacen-text);
      font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    /* Header & Navbar Sólido sin degradados */
    .skin-blue .main-header .navbar {
      background-color: var(--almacen-blue) !important;
      box-shadow: 0 2px 4px rgba(0,0,0,0.08);
      border: none;
    }
    .skin-blue .main-header .logo {
      background-color: var(--almacen-blue-hover) !important;
      color: #ffffff !important;
      font-weight: 700;
      letter-spacing: 0.5px;
      border: none;
    }
    .skin-blue .main-header .logo:hover {
      background-color: #002142 !important;
    }
    .skin-blue .main-header .navbar .sidebar-toggle {
      color: #ffffff !important;
    }
    .skin-blue .main-header .navbar .sidebar-toggle:hover {
      background-color: var(--almacen-blue-hover) !important;
    }

    /* Sidebar Navegación */
    .skin-blue .main-sidebar {
      background-color: #0b1a2d !important;
      box-shadow: 2px 0 6px rgba(0,0,0,0.05);
    }
    .skin-blue .sidebar-menu > li.header {
      background-color: #081321 !important;
      color: #94a3b8 !important;
      font-size: 11px;
      letter-spacing: 1px;
      font-weight: 700;
      padding: 12px 18px 8px;
    }
    .skin-blue .sidebar-menu > li > a {
      color: #cbd5e1 !important;
      border-left: 3px solid transparent;
      padding: 12px 18px;
      font-size: 13.5px;
      font-weight: 500;
      transition: all 0.2s ease;
    }
    .skin-blue .sidebar-menu > li > a:hover,
    .skin-blue .sidebar-menu > li.active > a {
      background-color: #132742 !important;
      color: #ffffff !important;
      border-left-color: var(--almacen-accent) !important;
    }
    .skin-blue .sidebar-menu > li > a i {
      margin-right: 10px;
      font-size: 15px;
      width: 20px;
      text-align: center;
      color: #38bdf8;
    }

    /* Breadcrumbs */
    .content-header {
      padding: 15px 15px 5px 15px;
    }
    .content-header > h1 {
      font-size: 20px;
      font-weight: 700;
      color: var(--almacen-blue);
      margin: 0;
    }
    .content-header .breadcrumb {
      background: transparent;
      padding: 0;
      font-weight: 600;
      color: var(--almacen-text-muted);
    }
    .content-header .breadcrumb > li > i {
      color: var(--almacen-blue);
    }

    /* Contenedor Principal (Box) */
    .box.box-primary {
      border-top: 3px solid var(--almacen-blue) !important;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.05);
      background: #ffffff;
      margin-bottom: 25px;
    }
    .box.box-warning {
      border-top: 3px solid var(--almacen-blue) !important;
      border-radius: 8px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.05);
    }

    /* Tarjetas Planas Modernas */
    .card-almacen-solid {
      background: #ffffff;
      border: 1px solid var(--almacen-blue-border);
      border-top: 4px solid var(--almacen-blue);
      border-radius: 8px;
      padding: 18px 20px;
      margin-bottom: 20px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .card-almacen-solid .card-title-solid {
      margin-top: 0;
      margin-bottom: 14px;
      font-size: 15px;
      font-weight: 700;
      color: var(--almacen-blue);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* Form Controls Mejorados */
    .form-control {
      border-radius: 6px !important;
      border: 1px solid #cbd5e1 !important;
      box-shadow: none !important;
      padding: 8px 12px;
      height: auto;
      font-size: 13.5px;
      color: #1e293b;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .form-control:focus {
      border-color: var(--almacen-blue) !important;
      box-shadow: 0 0 0 3px rgba(0, 65, 130, 0.12) !important;
      outline: none;
    }
    label {
      font-weight: 600;
      color: #334155;
      font-size: 13px;
      margin-bottom: 6px;
    }

    /* Botones Sólidos Planos (Sin Degradado) */
    .btn-solid-blue {
      background-color: var(--almacen-blue) !important;
      color: #ffffff !important;
      border: 1px solid var(--almacen-blue) !important;
      border-radius: 6px !important;
      font-weight: 600 !important;
      font-size: 13px !important;
      padding: 8px 16px !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
      transition: all 0.15s ease !important;
      cursor: pointer;
    }
    .btn-solid-blue:hover, .btn-solid-blue:focus {
      background-color: var(--almacen-blue-hover) !important;
      border-color: var(--almacen-blue-hover) !important;
      color: #ffffff !important;
      box-shadow: 0 2px 6px rgba(0,65,130,0.2) !important;
    }

    .btn-solid-green {
      background-color: #059669 !important;
      color: #ffffff !important;
      border: 1px solid #059669 !important;
      border-radius: 6px !important;
      font-weight: 600 !important;
      font-size: 13px !important;
      padding: 8px 16px !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
      transition: all 0.15s ease !important;
      cursor: pointer;
    }
    .btn-solid-green:hover, .btn-solid-green:focus {
      background-color: #047857 !important;
      border-color: #047857 !important;
      color: #ffffff !important;
      box-shadow: 0 2px 6px rgba(5,150,105,0.2) !important;
    }

    .btn-solid-danger {
      background-color: #dc2626 !important;
      color: #ffffff !important;
      border: 1px solid #dc2626 !important;
      border-radius: 6px !important;
      font-weight: 600 !important;
      font-size: 13px !important;
      padding: 8px 16px !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
      transition: all 0.15s ease !important;
      cursor: pointer;
    }
    .btn-solid-danger:hover, .btn-solid-danger:focus {
      background-color: #b91c1c !important;
      border-color: #b91c1c !important;
      color: #ffffff !important;
    }

    .btn-solid-slate {
      background-color: #475569 !important;
      color: #ffffff !important;
      border: 1px solid #475569 !important;
      border-radius: 6px !important;
      font-weight: 600 !important;
      font-size: 13px !important;
      padding: 8px 16px !important;
      display: inline-flex !important;
      align-items: center !important;
      gap: 6px !important;
      transition: all 0.15s ease !important;
      cursor: pointer;
    }
    .btn-solid-slate:hover, .btn-solid-slate:focus {
      background-color: #334155 !important;
      border-color: #334155 !important;
      color: #ffffff !important;
    }

    /* Tablas Modernas Planas */
    .table-modern-blue {
      width: 100%;
      border-collapse: separate !important;
      border-spacing: 0 !important;
      border: 1px solid #e2e8f0 !important;
      border-radius: 8px !important;
      overflow: hidden;
      background: #ffffff;
      margin-bottom: 20px;
    }
    .table-modern-blue thead th {
      background-color: var(--almacen-blue) !important;
      color: #ffffff !important;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      padding: 12px 14px !important;
      border: none !important;
      vertical-align: middle;
    }
    .table-modern-blue tbody tr {
      transition: background-color 0.12s ease;
    }
    .table-modern-blue tbody tr:nth-child(even) {
      background-color: #f8fafc;
    }
    .table-modern-blue tbody tr:hover {
      background-color: #f0f7ff !important;
    }
    .table-modern-blue tbody td, .table-modern-blue tbody th {
      padding: 12px 14px !important;
      border-top: 1px solid #f1f5f9 !important;
      border-bottom: none !important;
      border-left: none !important;
      border-right: none !important;
      vertical-align: middle !important;
      font-size: 13px;
      color: #334155;
    }

    /* Badges */
    .badge-solid {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 0.3px;
    }
    .badge-solid-blue { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
    .badge-solid-green { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-solid-amber { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
    .badge-solid-slate { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

    /* Estilo select2 */
    .select2-container--default .select2-selection--single {
      border: 1px solid #cbd5e1 !important;
      border-radius: 6px !important;
      height: 38px !important;
      padding: 4px 6px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 28px !important;
      color: #1e293b !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 36px !important;
    }
  </style>

  @stack('style')

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">



  <!-- Main Header -->
  <header class="main-header">

    <!-- Logo -->
    <a href="{{ url()->previous() }}" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      
      <span class="logo-mini"><b><img src="{{asset('img/icono.png')}}"  width="50px" height="50px" alt=""></b></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><b>SIRIS CALI</b></span>
    </a>

    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top" role="navigation">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
      <!-- Navbar Right Menu -->
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!-- Messages: style can be found in dropdown.less-->
          
          <!-- /.messages-menu -->

          <!-- Notifications Menu -->
         
          <!-- Tasks Menu -->
         
          <!-- User Account Menu -->
          <li class="dropdown user user-menu">
            <!-- Menu Toggle Button -->
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <!-- The user image in the navbar-->
              <img src="/img/cerrar.png" href class="user-image" alt="User Image">

              <!-- hidden-xs hides the username on small devices so only the image appears. -->
              <span class="hidden-xs">{{ auth()->user()->name }} {{ auth()->user()->lastname }}</span>
            </a>
            <ul class="dropdown-menu">
              <!-- The user image in the menu -->
              <li >
                <p >
                <a class="btn btn-danger btn-block " href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar Sesion
                </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: one;">
                        {{ csrf_field() }}
                    </form> 
                </p>
              </li>
              
            </ul>
          </li>
          <!-- Control Sidebar Toggle Button -->
          
        </ul>
      </div>
    </nav>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar" >

    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

      <!-- Sidebar user panel (optional) -->
      

      <!-- search form (Optional) -->
     
      <!-- /.search form -->

      <!-- Sidebar Menu -->
      <ul class="sidebar-menu" data-widget="treeview" >
        <!--<li class="header">HEADER</li>
         Optionally, you can add icons to the links -->
        <li class="header" style="color: #fff;"><strong>PANEL DE OPCIONES</strong> </li>
        <li class="{{ request()->routeIs('almacen.index') ? 'active' : '' }}">
          <a href="{{route('almacen.index')}}" ><i class="fa fa-newspaper-o"></i> <span >Noticias & Avisos</span></a>
        </li>
        <li class="{{ request()->routeIs('almacen.Solicitudes*') || request()->routeIs('almacen.solicitudelemento.despacho*') ? 'active' : '' }}">
          <a href="{{route('almacen.Solicitudes')}}" ><i class="fa fa-inbox"></i> <span >Solicitudes Pendientes</span></a>
        </li>
        <li class="{{ request()->routeIs('almacen.Historial*') ? 'active' : '' }}">
          <a href="{{route('almacen.Historial')}}" ><i class="fa fa-history"></i> <span >Historial de Solicitudes</span></a>
        </li>
        <li class="{{ request()->routeIs('almacen.gasto.index') || request()->routeIs('solicitudes.missolicitudes') ? 'active' : '' }}">
          <a href="{{route('almacen.gasto.index')}}" ><i class="fa fa-shopping-cart"></i> <span >Mis Pedidos & Gasto Interno</span></a>
        </li>
        <li class="{{ request()->routeIs('almacen.gasto.historico') ? 'active' : '' }}">
          <a href="{{route('almacen.gasto.historico')}}" ><i class="fa fa-archive"></i> <span >Historial de Mis Gastos</span></a>
        </li>
        
        @if(auth()->user()->email == "almacen@disajcali.gov.co")
         <li class="{{ request()->routeIs('almacen.Elementos*') ? 'active' : '' }}">
           <a href="{{route('almacen.Elementos')}}" ><i class="fa fa-cubes"></i> <span >Inventario General</span></a>
         </li>
        @endif
        @if(auth()->user()->circuito_almacen != "CALI")
         <li class="{{ request()->routeIs('inventarios_circuitos*') ? 'active' : '' }}">
           <a href="{{route('inventarios_circuitos.create')}}" ><i class="fa fa-archive"></i> <span >Mi Inventario Circuito</span></a>
         </li>
        @endif
        
        <li class="{{ request()->routeIs('almacen.prestamo.equipos.index') ? 'active' : '' }}">
          <a href="{{route('almacen.prestamo.equipos.index')}}" ><i class="fa fa-laptop"></i> <span >Pr&eacute;stamo Equipos</span></a>
        </li>
        <li class="{{ request()->routeIs('almacen.prestamo.equipos.creaciones') ? 'active' : '' }}">
          <a href="{{route('almacen.prestamo.equipos.creaciones')}}" ><i class="fa fa-tasks"></i> <span >Mis Creaciones Pendientes</span></a>
        </li>
        <li class="{{ request()->routeIs('admin.solicitud_ingreso.index') ? 'active' : '' }}">
          <a href="{{route('admin.solicitud_ingreso.index')}}" ><i class="fa fa-id-card-o"></i> <span >Solicitud Ingreso</span></a>
        </li>
      </ul>
      <!-- /.sidebar-menu -->
    </section>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <ol class="breadcrumb">
        <li><i class="fa fa-dashboard"></i> @yield('cabecera')</li>
        </ol>
      </h1>
      
    </section>

    <!-- Main content -->
    <section class="content container-fluid">

      <!--------------------------
        | Your Page Content Here |
        -------------------------->
        <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
         

          <div class="box box-primary">
            <div class="box-header">
              <h3 class="box-title"></h3>
            </div>
              <div class="container-fluid">
                @include('alerts.flash-message')
                @include('../alerts.success')
                @include('../alerts.request')
                 @yield('content')
                 <div id="msj-error" class="alert alert-danger alert-dismissible" role="alert" style="display:none">
                  <strong id="msj"></strong>
                </div> 
                 <br>
              </div>
               <br>
           </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="pull-right hidden-xs">
      FP-IL
    </div>
    <!-- Default to the left -->
    <strong>Copyright &copy; 2018 <a href="{{ url('/legal') }}" target="_blank">SIRIS CALI</a>.</strong> All rights reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
    <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
      <li class="active"><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
      <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content">
      <!-- Home tab content -->
      <div class="tab-pane active" id="control-sidebar-home-tab">
        <h3 class="control-sidebar-heading">Recent Activity</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:;">
              <i class="menu-icon fa fa-birthday-cake bg-red"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>

                <p>Will be 23 on April 24th</p>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

        <h3 class="control-sidebar-heading">Tasks Progress</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:;">
              <h4 class="control-sidebar-subheading">
                Custom Template Design
                <span class="pull-right-container">
                    <span class="label label-danger pull-right">70%</span>
                  </span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

      </div>
      <!-- /.tab-pane -->
      <!-- Stats tab content -->
      <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
      <!-- /.tab-pane -->
      <!-- Settings tab content -->
      <div class="tab-pane" id="control-sidebar-settings-tab">
        <form method="post">
          <h3 class="control-sidebar-heading">General Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Report panel usage
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Some information about this general settings option
            </p>
          </div>
          <!-- /.form-group -->
        </form>
      </div>
      <!-- /.tab-pane -->
    </div>
  </aside>
  <!-- /.control-sidebar -->
  <!-- Add the sidebars background. This div must be placed
  immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- REQUIRED JS SCRIPTS -->

<!-- jQuery 3 -->
<!-- jQuery 3 -->
<script src="{{ asset('adminlte/bower_components/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/bower_components/jquery/dist/jquery-3.2.1.min.js') }}"></script>
<script src="{{ asset('adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('adminlte/bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script> 
<script src="{{ asset('adminlte/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script> 
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

<script src="{{ asset('adminlte/bower_components/select2/dist/js/select2.full.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/iCheck/icheck.min.js') }}"></script>

@stack('scripts')

<script>
document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '¡Operación Exitosa!',
            text: {!! json_encode(session('success')) !!},
            confirmButtonColor: '#004182',
            timer: 3500
        });
    @endif

    @if(session('error') || session('message-error'))
        Swal.fire({
            icon: 'error',
            title: 'Atención',
            text: {!! json_encode(session('error') ?? session('message-error')) !!},
            confirmButtonColor: '#004182'
        });
    @endif

    @if(session('warning'))
        Swal.fire({
            icon: 'warning',
            title: 'Advertencia',
            text: {!! json_encode(session('warning')) !!},
            confirmButtonColor: '#004182'
        });
    @endif
});
</script>

</body>
</html>