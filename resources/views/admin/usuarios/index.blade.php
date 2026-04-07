@extends('layouts.admin')
@section('content')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <div class="row-cols-lg-1" style="margin-left: 2cm">
        <h1>Listado de Usuarios</h1>
    </div>

    <hr style="margin-left: 2cm"> <!-- un salto de linea-->
    <!-- se creara un formulario conforme a los datos guardados de usuarios en su controlador-->
    <div class="row"> <!-- se copia codigo de widgest-->
        <div class="col-md-10" style="margin-left: 2cm">
            <div class="card card-outline card-primary">
                <dv class="card-header">
                    <h3 class="card-title"><font dir="auto" style="vertical-align: inherit;"><font dir="auto" style="vertical-align: inherit;">Usuarios registrados</font></font></h3>

                    <div class="card-tools"><!--se cambia el estilo para realizar una referencia-->
                        <a href="{{url('admin/usuarios/create')}}" class="btn btn-primary">
                            Registrar nuevo
                        </a>
                    </div>
                    <!-- /.card-tools -->
                </dv>
                <!-- /.card-header -->
                <div class="card-body"> <!-- colocamos dentro de esta linea el contenido de nuestra tabla-->

                            <table id="example1" class="table table-striped table-bordered table-hover table-sm" style="margin-left: 0cm">
                                <thead style="background-color: #c0c0c0">
                                <tr>
                                    <th style="text-align: center"><b>Nro</b></th>
                                    <th style="text-align: center"><b>Nombre</b></th>
                                    <th style="text-align: center"><b>Email</b></th>
                                    <th style="text-align: center"><b>Acciones</b></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $contador=1;?><!-- se creara una variable como contador-->
                                @foreach($usuarios as $usuario)
                                    <tr>
                                        <td style="text-align: center">{{ @$contador++}}</td>
                                        <td>{{ $usuario->name }}</td>
                                        <td>{{ $usuario->email }}</td>
                                    <td style="text-align: center">
                                        <div class="btn-group" role="group" aria-label="Basic example">
                                            <a href="{{url('admin/usuarios/'.$usuario->id)}}" type="button" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                            <a href="{{url('admin/usuarios/'.$usuario->id.'/edit')}}" type="button" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i></a>
                                            <a href="{{url('admin/usuarios/'.$usuario->id.'/confirm-delete')}}" type="button" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                                        </div>
                                    </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                    <!-- se copia el codigo para estilo en el datables-->
                    <script>
                        $(document).ready(function () {
                            $('#example1').DataTable({
                                pageLength: 10,
                                responsive: true,
                                lengthChange: true,
                                autoWidth: false,
                                dom: 'Bfrtip', // Necesario para que aparezcan los botones
                                buttons: [
                                    {
                                        extend: 'collection',
                                        text: '📊 Reportes',
                                        orientation: 'landscape',
                                        buttons: [
                                            { extend: 'copy', text: '📋 Copiar' },
                                            { extend: 'csv', text: '📄 CSV' },
                                            { extend: 'excel', text: '📊 Excel' },
                                            { extend: 'pdf', text: '📕 PDF' },
                                            { extend: 'print', text: '🖨️ Imprimir' }
                                        ]
                                    },
                                    {
                                        extend: 'colvis',
                                        text: '👁️ Visor de columnas',
                                        collectionLayout: 'fixed three-column'
                                    }
                                ],
                                language: {
                                    emptyTable: "No hay información",
                                    info: "Mostrando _START_ a _END_ de _TOTAL_ Usuarios",
                                    infoEmpty: "Mostrando 0 a 0 de 0 Usuarios",
                                    infoFiltered: "(Filtrado de _MAX_ total Usuarios)",
                                    lengthMenu: "Mostrar _MENU_ Usuarios",
                                    loadingRecords: "Cargando...",
                                    processing: "Procesando...",
                                    search: "🔎 Buscar:",
                                    zeroRecords: "Sin resultados encontrados",
                                    paginate: {
                                        first: "Primero",
                                        last: "Último",
                                        next: "Siguiente",
                                        previous: "Anterior"
                                    }
                                }
                            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                        });
                    </script>
                <!-- /.card-body -->
               </div>
            <!-- /.card -->
            </div><!--Hasta aqui-->

        </div>
    </div>
@endsection
