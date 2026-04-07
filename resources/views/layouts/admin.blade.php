<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>sistema de reserva de citas medicas</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{url('plugins/fontawesome-free/css/all.min.css')}}"><!--enlazar una ruta-->
    <!-- Theme style -->
    <link rel="stylesheet" href="{{url('dist/css/adminlte.min.css')}}"><!--enlazar una ruta-->

    <!-- Importamos la ruta de Iconos de Bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- jQuery -->
    <script src="{{url('plugins/jquery/jquery.min.js')}}"></script><!--enlazar una ruta url-->

    <!--Instalacion del Sweetalert2-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script><!--se coloca primero esta ruta por las dependencias-->

    <!--Instalamos los datatables-->
    <link rel="stylesheet" href="{{url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{url('plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">

    {{-- ruta para el Fullcalendar--}}
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.19/index.global.min.js'></script>
    <script src="{{url('fullcalendar/es.global.js')}}"></script><!--Idioma del calendario en español-->

    {{--CDKEditor--}}
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/47.1.0/ckeditor5.css" />

</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <!--<li class="nav-item d-none d-sm-inline-block">
                <a href="" class="nav-link">Home</a>
            </li>enlazar una ruta y se eliminara ya que se colocara otro encabezado-->
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{url('/admin')}}" class="nav-link">Sistema de reserva de citas médicas</a> <!--Se coloca un nuevo encabezado y tambien en href una nueva ruta-->
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">

            <li class="nav-item dropdown">
                <!--<a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-comments"></i>
                    <span class="badge badge-danger navbar-badge">3</span>
                </a> se pondra como comentario-->
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <a href="#" class="dropdown-item">
                        <!-- Message Start -->
                        <div class="media">
                            <img src="{{url('dist/img/user1-128x128.jpg')}}" alt="User Avatar" class="img-size-50 mr-3 img-circle"><!--enlazar una ruta-->
                            <div class="media-body">
                                <h3 class="dropdown-item-title">
                                    Brad Diesel
                                    <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                                </h3>
                                <p class="text-sm">Call me whenever you can...</p>
                                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                            </div>
                        </div>
                        <!-- Message End -->
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <!-- Message Start -->
                        <div class="media">
                            <img src="{{url('dist/img/user8-128x128.jpg')}}" alt="User Avatar" class="img-size-50 img-circle mr-3"> <!--enlazar una ruta url-->
                            <div class="media-body">
                                <h3 class="dropdown-item-title">
                                    John Pierce
                                    <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                                </h3>
                                <p class="text-sm">I got your message bro</p>
                                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                            </div>
                        </div>-->
                        <!-- Message End -->
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <!-- Message Start -->
                        <div class="media">
                            <img src="dist/img/user3-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
                            <div class="media-body">
                                <h3 class="dropdown-item-title">
                                    Nora Silvester
                                    <span class="float-right text-sm text-warning"><i class="fas fa-star"></i></span>
                                </h3>
                                <p class="text-sm">The subject goes here</p>
                                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                            </div>
                        </div>
                        <!-- Message End -->
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
                </div>
            </li>

            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-header">15 Notifications</span>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-envelope mr-2"></i> 4 new messages
                    <span class="float-right text-muted text-sm">3 mins</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-users mr-2"></i> 8 friend requests
                    <span class="float-right text-muted text-sm">12 hours</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-file mr-2"></i> 3 new reports
                    <span class="float-right text-muted text-sm">2 days</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
            </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
                    <i class="fas fa-th-large"></i>
                </a>
            </li>
        </ul>
    </nav>
    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="" class="brand-link">
            <img src="{{url('dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">Sistema Medico</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar user panel (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <!--<div class="image">
                    <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                </div> Momentaneamente se borrara la imagen de acuerdo al requerimiento del usuario-->
                <div class="info">
                    <a href="#" class="d-block">{{ Auth::user()->name }}</a><!-- Antes estaba con Alexander Pierce ahora se authentiaca con el nuevo codigo tomado de layoust-app.blade.php -->
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <!-- modulo reserva-->
                    @can('admin.usuarios.index')
                        <li class="nav-item"><!-- se eliminara el menu-open ya que, la funcionalidad es que se de click y no en forma automatica -->
                            <a href="{{url('/admin/configuraciones')}}" class="nav-link active">
                                <i class="nav-icon fas bi bi-gear"></i><!-- copiamos solo el codigo del Icons de usuario bi bi-people-fill para que no pierda su estilo -->
                                <p>
                                    Configuraciones <!-- Cambiamos el nombre anterior y colocamos de acuerdo la la necesidad del diseño -->
                                </p>
                            </a>
                        </li>
                    @endcan

                    <!-- modulo usuarios-->
                    @can('admin.usuarios.index')
                        <li class="nav-item"><!-- se eliminara el menu-open ya que, la funcionalidad es que se de click y no en forma automatica -->
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas bi bi-people-fill"></i><!-- copiamos solo el codigo del Icons de usuario bi bi-people-fill para que no pierda su estilo -->

                                <p>
                                    Usuarios  <!-- Cambiamos el nombre anterior y colocamos de acuerdo la la necesidad del diseño -->
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{url('/admin/usuarios/create')}}" class="nav-link active"><!--colocaremos la referencia url para direccionar la pagina-->
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Creacion de usuarios</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{url('/admin/usuarios')}}" class="nav-link active"><!-- copiamos el codigo active para que tenga el mismo estilo de fondo blanco-->
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Listado de usuarios</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    <!--Se crea otra opcion para secretarias-->
                    @can('admin.secretarias.index')
                        <li class="nav-item"><!-- se eliminara el menu-open ya que, la funcionalidad es que se de click y no en forma automatica -->
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas bi bi-person-circle"></i><!-- copiamos solo el codigo del Icons de usuario bi bi-people-fill para que no pierda su estilo -->
                                <p>
                                    Secretarias  <!-- Cambiamos el nombre anterior y colocamos de acuerdo la la necesidad del diseño -->
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{url('/admin/secretarias/create')}}" class="nav-link active"><!--colocaremos la referencia url para direccionar la pagina-->
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Creacion de secretarias</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{url('/admin/secretarias')}}" class="nav-link active"><!-- copiamos el codigo active para que tenga el mismo estilo de fondo blanco-->
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Listado de secretarias</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    <!--Fin secretarias-->
                    <!--Se crea otra opcion para pacientes-->
                    @can('admin.pacientes.index')
                        <li class="nav-item">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas bi bi-person-check"></i>
                                <p>
                                    Pacientes
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{url('/admin/pacientes/create')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Creacion de pacientes</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{url('/admin/pacientes')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Listado de pacientes</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    <!--Fin pacientes-->

                    <!--Modulo para consultorios-->
                    @can('admin.consultorios.index')
                        <li class="nav-item">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas bi bi-door-open"></i>
                                <p>
                                    Consultorios
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{url('/admin/consultorios/create')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Creacion de consultorios</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{url('/admin/consultorios')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Listado de consultorios</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    <!--Fin consultorio-->

                    <!--Modulo para doctores-->
                    @can('admin.doctores.index')
                        <li class="nav-item">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas bi bi-person-lines-fill"></i>
                                <p>
                                    Doctores
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{url('/admin/doctores/create')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Creacion de doctor</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{url('/admin/doctores')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Listado de doctores</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{url('/admin/doctores/reportes')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Reporte</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    <!--Fin doctores-->

                    <!--Modulo para Horario-->
                    @can('admin.horarios.index')
                        <li class="nav-item">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas bi bi-calendar2-week"></i>
                                <p>
                                    Horarios
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{url('/admin/horarios/create')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Creacion de horario</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{url('/admin/horarios')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Listado de horarios</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    <!--Fin horarios-->
                    <!--Modulo reservas-->
                    @can('admin.usuarios.index')
                        <li class="nav-item">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas bi bi-calendar2-check"></i>
                                <p>
                                    Reservas
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{url('/admin/reservas/reportes')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Reserva</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    <!--Modulo historial-->
                    @can('admin.historial.index')
                        <li class="nav-item">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas bi bi-file-earmark-medical"></i>
                                <p>
                                    Historial Clínico
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{url('/admin/historial')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Listado del historial</p>
                                    </a>
                                </li>
                                <!--Submodulo historial busqueda-->
                                <li class="nav-item">
                                    <a href="{{url('/admin/historial/buscar_paciente')}}" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Buscar Paciente</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    <!--Fin historial-->

                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link" style="background-color: #a9200e" id=""
                           onclick="event.preventDefault();
                             document.getElementById('logout-form').submit();"
                        ><!--Copiamos del app.blade el codigo de cerrar cesion-->
                            <i class="nav-icon fas bi bi-calendar2-week"></i>
                            <p>
                                Cerrar Sesión
                            </p>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form><!--fin de instruccion-->
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
    <!-- Para identificar el mensaje que se envio del controlador si se registro-->
    @if(($message =Session::get('mensaje')) && ($icono =Session::get('icono')))
        <script><!--Para adicionar un estilo colocaremos javascrip-->
            Swal.fire({
                position: "top-end",
                icon: "{{$icono}}",
                title: "{{$message}}",
                showConfirmButton: false,
                timer: 4500
            });
        </script>
    @endif
    <!-- Se creara un container nuevo -->
    <div class="content-wrapper">
          <br>
        <div class="container-fluid"><!-- Este codigo content-wrapper va a estar dentro de un contenedor-->
         @yield('content') <!-- Este codigo va hacer distinto a cada vista de usuario-->
        </div>
    </div>
    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
        <div class="p-3">
            <h5>Title</h5>
            <p>Sidebar content</p>
        </div>
    </aside>
    <!-- Main Footer -->
        <footer class="main-footer" style="margin-left: 0cm">
            <!-- To the right -->
           <div class="float-right d-none d-sm-inline">

            </div>
            <!-- Default to the left-->
            <strong></strong> All rights reserved.
        </footer>
</div>
<!-- Bootstrap 4 -->
<script src="{{url('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script><!--enlazar una ruta url-->

<!--Datatables-->
    <script src="{{url('plugins/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{url('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{url('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}}"></script>
    <script src="{{url('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
    <script src="{{url('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
    <script src="{{url('plugins/jszip/jszip.min.js')}}"></script>
    <script src="{{url('plugins/pdfmake/pdfmake.min.js')}}"></script>
    <script src="{{url('plugins/pdfmake/vfs_fonts.js')}}"></script>
    <script src="{{url('plugins/datatables-buttons/js/buttons.html5.min.js')}}}"></script>
    <script src="{{url('plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
    <script src="{{url('plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>

<!-- AdminLTE App -->
<script src="{{url('dist/js/adminlte.min.js')}}"></script><!--enlazar una ruta url-->
</body>
</html>
