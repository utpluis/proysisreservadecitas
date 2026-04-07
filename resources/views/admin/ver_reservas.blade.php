@extends('layouts.admin')
@section('content')

    <div class="row-cols-lg-1" style="margin-left: 2cm">
        <h1>Listado de Reservas</h1>
    </div>

    <hr style="margin-left: 2cm">
    <div class="row">
        <div class="col-md-11" style="margin-left: 2cm">
            <div class="card card-outline card-primary">
                <dv class="card-header">
                    <h3 class="card-title"><font dir="auto" style="vertical-align: inherit;"><font dir="auto" style="vertical-align: inherit;">Reservas registradas</font></font></h3>
                </dv>
                <!-- /.card-header -->
                <div class="card-body">

                    <table id="example1" class="table table-striped table-bordered table-hover table-sm" style="margin-left: 0cm">
                        <thead style="background-color: #c0c0c0">
                        <tr>
                            <td style="text-align: center"><b>Nro</b></td>
                            <td style="text-align: center"><b>Doctor</b></td>
                            <td style="text-align: center"><b>Especialidad</b></td>
                            <td style="text-align: center"><b>Fecha de reserva</b></td>
                            <td style="text-align: center"><b>Hora de reserva</b></td>
                            <td style="text-align: center"><b>Fecha y Hora del registro</b></td>
                            <td style="text-align: center"><b>Acciones</b></td>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $contador=1;?><!-- se creara una variable como contador-->
                        @foreach($eventos as $evento)
                            <tr>
                                <td style="text-align: center">{{ @$contador++}}</td>
                                <td>{{ $evento->doctor->nombres." ".$evento->doctor->apellidos}}</td>
                                <td style="text-align: center">{{ $evento->doctor->especialidad}}</td>
                                <td style="text-align: center">{{ \Carbon\Carbon::parse($evento->start)->format('Y-m-d') }}</td>
                                <td style="text-align: center">{{ \Carbon\Carbon::parse($evento->start)->format('H:i') }}</td>
                                <td style="text-align: center">{{$evento->created_at}}</td>
                                <td style="text-align: center">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <!-- se añadira un swealerts2 para mandar un mensaje donde por medio de esta ruta se enviara al controlador-->
                                        <form action="{{url('/admin/eventos/destroy',$evento->id)}}" id="formulario{{$evento->id}}"
                                                        onclick="preguntar{{$evento->id}} (event)" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                        <script>
                                            function preguntar{{$evento->id}} (event){
                                                event.preventDefault();
                                                Swal.fire({
                                                    title: "Esta seguro de eliminar este registro?",
                                                    text: "Si elimina este registro, otro usuario podra hacer su reserva en este mismo horario",
                                                    icon: "question",
                                                    showDenyButton: true,
                                                    showCancelButton: false,
                                                    confirmButtonText: "Eliminar",
                                                    denyButtonText: `Cancelar`
                                                }).then((result) => {
                                                    /* Read more about isConfirmed, isDenied below */
                                                    if (result.isConfirmed) {
                                                        var form = $('#formulario{{$evento->id}}');
                                                        form.submit();
                                                    }
                                                });
                                            }
                                        </script>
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
                                    info: "Mostrando _START_ a _END_ de _TOTAL_ Reserva",
                                    infoEmpty: "Mostrando 0 a 0 de 0 Reserva",
                                    infoFiltered: "(Filtrado de _MAX_ total Reserva)",
                                    lengthMenu: "Mostrar _MENU_ Reserva",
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
