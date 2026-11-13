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
   <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <title>@yield('title')</title>


<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap">
  <style>
    :root {
      font-family: 'Roboto', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      font-size: 14px;
      color: #1e293b;
      --primary-blue: #004182;
      --primary-dark: #003162;
    }

    body {
      background-color: #f1f5f9;
      color: #1e293b;
      font-size: 14px;
    }

    /* Sidebar Institucional */
    .main-sidebar, .sidebar-menu {
      background-color: #004182 !important;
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

    /* Badges Planos (Sin degradado) */
    .badge-pill-solid {
      display: inline-block;
      padding: 4px 10px;
      font-size: 11px;
      font-weight: 600;
      line-height: 1;
      text-align: center;
      white-space: nowrap;
      border-radius: 9999px;
      text-transform: uppercase;
    }
    .badge-pill-primary { background-color: #004182; color: #ffffff; }
    .badge-pill-success { background-color: #059669; color: #ffffff; }
    .badge-pill-warning { background-color: #d97706; color: #ffffff; }
    .badge-pill-danger  { background-color: #dc2626; color: #ffffff; }
    .badge-pill-secondary { background-color: #64748b; color: #ffffff; }

    .btn-solid-primary {
      background-color: #004182;
      border: 1px solid #004182;
      color: #ffffff !important;
      font-weight: 500;
      border-radius: 6px;
      padding: 8px 16px;
      transition: background-color 0.2s ease;
    }
    .btn-solid-primary:hover {
      background-color: #003162;
      border-color: #003162;
    }
  </style>

<link rel="shortcut icon" href="{{asset('img/icono.png')}}">

  

  <link rel="stylesheet" href="/adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="/adminlte/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="/adminlte/bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="/adminlte/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="/adminlte/dist/css/AdminLTE.css">
  <link rel="stylesheet" href="/adminlte/dist/css/skins/skin-black.css">
  <link rel="stylesheet" href="/adminlte/bower_components/select2/dist/css/select2.min.css">
  <link rel="stylesheet" href="/css/style.css">
  <script src="/js/sweetalert2.all.js"></script>
  <script>
    if (typeof Swal === 'undefined') {
      document.write('<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"><\/script>');
    }
  </script>
  

  

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<!--
BODY TAG OPTIONS:
=================
Apply one or more of the following classes to get the
desired effect
|---------------------------------------------------------|
| SKINS         | skin-blue                               |
|               | skin-black                              |
|               | skin-purple                             |
|               | skin-yellow                             |
|               | skin-red                                |
|               | skin-green                              |
|---------------------------------------------------------|
|LAYOUT OPTIONS | fixed                                   |
|               | layout-boxed                            |
|               | layout-top-nav                          |
|               | sidebar-collapse                        |
|               | sidebar-mini                            |
|---------------------------------------------------------|
-->
<body class="hold-transition skin-black  sidebar-mini ">
<div class="wrapper">

  <!-- Main Header -->
  <header class="main-header" >

    <!-- Logo -->
    <a href="{{ url()->previous() }}" class="logo" style="background-color: #004182; color: #ffffff;">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      
      <span class="logo-mini"><b><img src="{{asset('img/icono.png')}}"  width="50px" height="50px" alt=""></b></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg" style="color: #ffffff;"><b>SIRIS CALI</b></span>
    </a>

    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top" role="navigation" style="background-color: #004182;">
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
              <span class="hidden-xs">{!!"  ". auth()->user()->name."   ". auth()->user()->lastname!!}</span>
            </a>
            <ul class="dropdown-menu">
              <!-- The user image in the menu -->
              <li >
                <p >
                <a class="btn btn-danger btn-block " href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar Sesion
                </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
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
<!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar" style="background-color: #004182;">

     <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

      <!-- Sidebar user panel (optional) -->
      

      <!-- search form (Optional) -->
     
      <!-- /.search form -->

      <!-- Sidebar Menu -->
      <ul class="sidebar-menu" data-widget="tree" style="background-color: #004182;">
        <!--<li class="header">HEADER</li>
         Optionally, you can add icons to the links -->
        <li class="header" style="color: #fff; background-color: #003162 !important;"><strong>PANEL DE OPCIONES</strong> </li>
         @if( auth()->user()->email == "evento@disajcali.gov.co")
        <!--li><a href="{!!route('corte.evento.index')!!}"><i class="fa fa-book"></i> <span>Evento Corte Constitucional</span></a></li-->
        
        <li><a href="{!!route('index.asistencia.evento')!!}"><i class="fa fa-book"></i> <span>LISTADO ASISTENCIA EVENTO</span></a></li>
        @elseif( auth()->user()->email == "coordinador_av3@cendoj.ramajudicial.gov.co")
        <li><a href="{{ url('tecnico/soporte/asistencia/listado') }}" ><i class="fa fa-users"></i> <span >Listado Asistencia</span></a></li>
        @else
        <li><a href="{{route('tecnico.soporte.noticia')}}" ><i class="fa fa-newspaper-o"></i> <span >Noticias</span></a></li>
        
        <li><a href="{{ url('tecnico/soporte/asistencia') }}" ><i class="fa fa-calendar-check-o"></i> <span >Registro Asistencia</span></a></li>
        @if( auth()->user()->tipo_rol == "COORDINADOR" || (string)auth()->user()->rol === "1")
        <li><a href="{{ url('tecnico/soporte/asistencia/listado') }}" ><i class="fa fa-users"></i> <span >Listado Asistencia</span></a></li>
        @endif
        @if( auth()->user()->email == "tecnicosoporte@disajcali.gov.co" || auth()->user()->tipo_rol == "COORDINADOR" || (string)auth()->user()->rol === "1")
        <li><a href="{{ url('tecnico/soporte/asistencia/ips') }}" ><i class="fa fa-shield"></i> <span >IPs Permitidas Asistencia</span></a></li>
        @endif
        
        <li><a href="{{route('tecnico.soporte.listado')}}" ><i class="fa fa-desktop"></i> <span >Listado IP</span></a></li>
        <li><a href="{{route('tecnico.firma.comodato.impresora')}}" target="_blank" ><i class="fa fa-print" aria-hidden="true"></i> <span >Comodato Impresora</span></a></li>
        <li><a href="{{route('tecnico.firma.portatiles')}}" target="_blank" ><i class="fa fa-desktop" aria-hidden="true"></i> <span >Instalaci&oacute;n Port&aacute;til</span></a></li>
        
        <li><a href="{{route('tecnico.show.comodato.impresora')}}" ><i class="fa fa-print" aria-hidden="true"></i> <span >Listado Impresora</span></a></li>
        <li><a href="{{route('tecnico.show.listado.portatiles')}}" ><i class="fa fa-desktop" aria-hidden="true"></i> <span >Listado Port&aacute;tiles</span></a></li>
        
        
        
        <li><a href="{{route('tecnico.firma.todo_en_uno')}}" target="_blank" ><i class="fa fa-desktop" aria-hidden="true"></i> <span >Todo En Uno</span></a></li>
        
        
        <li><a href="{{route('tecnico.soporte.editar.segmento.ip')}}" ><i class="fa fa-info-circle"></i> <span >Segmento Red</span></a></li>
        
        <li><a href="{{route('diligenciar.soporte')}}" target="_blank" ><i class="fa fa-bug"></i> <span >Reporte Diagn&oacute;stico</span></a></li>
        <li><a href="{{route('listado.soportes.servicio')}}" ><i class="fa fa-pencil-square-o"></i> <span >Listado</span></a></li>
        <li><a href="{{route('pendiente.firma.servicio')}}" ><i class="fa fa-pencil-square"></i> <span >Pendiente de Firma</span></a></li>
        <li><a href="{{route('tecnico.siniestro')}}" ><i class="fa fa-tachometer"></i> <span >Siniestros</span></a></li>
        @endif
        
        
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
        <li><a href="javascript:void(0)" style="color: #696969"><i class="fa fa-dashboard" ></i> @yield('cabecera')</a></li>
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
         

          <div class="soporte-main-wrapper" style="background: transparent; border: none; box-shadow: none;">
            <div class="container-fluid" style="padding: 0;">
              @include('alerts.sweetalert')
              @include('alerts.flash-message')
              @include('../alerts.success')
              @include('../alerts.request')
              @yield('content')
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
    <strong>Copyright &copy; 2018 <a href="{!! url('/legal')!!}" target="_blank">SIRIS CALI</a>.</strong> All rights reserved.
  </footer>
  
 
<!-- ./wrapper -->

<!-- REQUIRED JS SCRIPTS -->

<!-- jQuery 3 -->
<script src="/adminlte/bower_components/jquery/dist/jquery.min.js"></script>
<script src="/adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="/adminlte/bower_components/datatables.net/js/jquery.dataTables.min.js"></script> 
<script src="/adminlte/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script> 
<script src="/adminlte/dist/js/adminlte.min.js"></script>
<script src="/js/adminlte-layout.js"></script>

<script src="/adminlte/bower_components/select2/dist/js/select2.full.min.js"></script>
<script src="/adminlte/plugins/iCheck/icheck.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>        

<!--        https://cdnjs.com/libraries/bootstrap-datetimepicker-->
<link type="text/css" rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" />
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>


<script src="/js/invenDinamico.js"></script>

<script>
       const input = document.getElementById('ip');
          
         input.addEventListener('change', updateValue);

        function updateValue(e) {
            
                 
                  // Using Regex expression for validating IPv4
                  var ipaddress =
                    /^(([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\.){3}([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])$/;
                  var content = $("#ip").val();
          
                  if (ipaddress.test(content)) {
                    $("#demo").html("Ipaddress is Valid");
                  } else {
                    alert('Verifique Ip, ésta no es válida!!')
                  }
                };
</script>

<!-- Optionally, you can add Slimscroll and FastClick plugins.
     Both of these plugins are recommended to enhance the
     user experience. -->
<script>
  $(function () {
    $('#searchtable').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
</script>

<script>
  $(function () {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Datemask dd/mm/yyyy
   // $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
    //Datemask2 mm/dd/yyyy
   // $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' });
    //Money Euro
   // $('[data-mask]').inputmask();

    //Date range picker
   // $('#reservation').daterangepicker()
    //Date range picker with time picker
  //  $('#reservationtime').daterangepicker({ timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A' })
    //Date range as a button
  /*  $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
        $('#daterange-btn span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Date picker
    $('#datepicker').datepicker({
      autoclose: true
    })

    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
      checkboxClass: 'icheckbox_minimal-blue',
      radioClass   : 'iradio_minimal-blue'
    })
    //Red color scheme for iCheck
    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
      checkboxClass: 'icheckbox_minimal-red',
      radioClass   : 'iradio_minimal-red'
    })
    //Flat red color scheme for iCheck
    $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
      checkboxClass: 'icheckbox_flat-green',
      radioClass   : 'iradio_flat-green'
    })

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    //Timepicker
    $('.timepicker').timepicker({
      showInputs: false
    })*/
  });
</script>

@include('partials.popup_global')

</body>
</html>