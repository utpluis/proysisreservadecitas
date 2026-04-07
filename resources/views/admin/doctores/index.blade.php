@extends('layouts.admin')
@section('content')

    <div class="row-cols-lg-1" style="margin-left: 2cm">
        <h1>Listado de doctores</h1>
    </div>

    <hr style="margin-left: 2cm">
    <div class="row">
        <div class="col-md-11" style="margin-left: 2cm">
            <div class="card card-outline card-primary">
                <dv class="card-header">
                    <h3 class="card-title"><font dir="auto" style="vertical-align: inherit;"><font dir="auto" style="vertical-align: inherit;">Médicos registrados</font></font></h3>

                    <div class="card-tools">
                        <a href="{{url('admin/doctores/create')}}" class="btn btn-primary">
                            Registrar nuevo
                        </a>
                    </div>
                    <!-- /.card-tools -->
                </dv>
                <!-- /.card-header -->
                <div class="card-body">

                    <table id="example1" class="table table-striped table-bordered table-hover table-sm" style="margin-left: 0cm">
                        <thead style="background-color: #c0c0c0">
                        <tr>
                            <td style="text-align: center"><b>Nro</b></td>
                            <td style="text-align: center"><b>Nombres y apellidos</b></td>
                            <td style="text-align: center"><b>Teléfono</b></td>
                            <td style="text-align: center"><b>Código médico</b></td>
                            <td style="text-align: center"><b>Especialidad</b></td>
                            <td style="text-align: center"><b>Email</b></td>
                            <td style="text-align: center"><b>Acciones</b></td>

                        </tr>
                        </thead>
                        <tbody>
                        <?php $contador=1;?><!-- se creara una variable como contador-->
                        @foreach($doctores as $doctor)
                            <tr>
                                <td style="text-align: center">{{ @$contador++}}</td>
                                <td>{{ $doctor->nombres." ".$doctor->apellidos}}</td>
                                <td>{{ $doctor->telefono}}</td>
                                <td>{{ $doctor->codigo_medico}}</td>
                                <td>{{ $doctor->especialidad}}</td>
                                <td>{{ $doctor->user->email}}</td>
                                <td style="text-align: center">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{url('admin/doctores/'.$doctor->id)}}" type="button" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                        <a href="{{url('admin/doctores/'.$doctor->id.'/edit')}}" type="button" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i></a>
                                        <a href="{{url('admin/doctores/'.$doctor->id.'/confirm-delete')}}" type="button" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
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
                                        text: '📊 Reporte',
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
                                        text: '👁️ Vista de columnas',
                                        collectionLayout: 'fixed three-column'
                                    }
                                ],
                                language: {
                                    emptyTable: "No hay información",
                                    info: "Mostrando _START_ a _END_ de _TOTAL_ Doctores",
                                    infoEmpty: "Mostrando 0 a 0 de 0 Doctores",
                                    infoFiltered: "(Filtrado de _MAX_ total Doctores)",
                                    lengthMenu: "Mostrar _MENU_ Doctores",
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
