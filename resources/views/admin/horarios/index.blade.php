@extends('layouts.admin')
@section('content')

    <div class="row-cols-lg-1" style="margin-left: 2cm">
        <h1>Listado de horarios</h1>
    </div>

    <hr style="margin-left: 2cm">
    <div class="row">
        <div class="col-md-10" style="margin-left: 2cm">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Horario registrado</h3>
                    <div class="card-tools">
                        <a href="{{url('admin/horarios/create')}}" class="btn btn-primary">
                            Registrar nuevo
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="example1" class="table table-striped table-bordered table-hover table-sm">
                        <thead style="background-color: #c0c0c0">
                        <tr>
                            <td class="text-center"><b>Nro</b></td>
                            <td class="text-center"><b>Doctor</b></td>
                            <td class="text-center"><b>Especialidad</b></td>
                            <td class="text-center"><b>Consultorio</b></td>
                            <td class="text-center"><b>Día de atención</b></td>
                            <td class="text-center"><b>Hora Inicio</b></td>
                            <td class="text-center"><b>Hora Fin</b></td>
                            <td class="text-center"><b>Acciones</b></td>
                        </tr>
                        </thead>
                        <tbody>
                        @php $contador=1; @endphp
                        @foreach($horarios as $horario)
                            <tr>
                                <td class="text-center">{{ $contador++ }}</td>
                                <td>{{ $horario->doctor->nombres." ".$horario->doctor->apellidos}}</td>
                                <td>{{ $horario->doctor->especialidad}}</td>
                                <td>{{ $horario->consultorio->nombre." Ubicación: ".$horario->consultorio->ubicacion}}</td>
                                <td>{{ $horario->dia}}</td>
                                <td>{{ $horario->hora_inicio}}</td>
                                <td>{{ $horario->hora_fin}}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{url('admin/horarios/'.$horario->id)}}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                        <a href="{{url('admin/horarios/'.$horario->id.'/edit')}}" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i></a>
                                        <a href="{{url('admin/horarios/'.$horario->id.'/confirm-delete')}}" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <script>
                        $(document).ready(function () {
                            $('#example1').DataTable({
                                pageLength: 10,
                                responsive: true,
                                lengthChange: true,
                                autoWidth: false,
                                dom: 'Bfrtip',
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
                                    info: "Mostrando _START_ a _END_ de _TOTAL_ Horarios",
                                    infoEmpty: "Mostrando 0 a 0 de 0 Horarios",
                                    infoFiltered: "(Filtrado de _MAX_ total Horarios)",
                                    lengthMenu: "Mostrar _MENU_ Horarios",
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
                </div>
            </div>
        </div>
    </div>
    <br>

    <div class="row">
        <div class="col-md-10" style="margin-left: 2cm">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Calendario de Atención de Doctores</h3>
                </div>
                <div class="card-body">
                  <div class="row">
                      <div class="form-group">
                          <label for="">Consultorio</label>
                          <select name="consultorio_id" id="consultorio_select" class="form-control">
                              <option value="">Seleccionar consultorio</option>
                              @foreach($consultorios as $consultorio)
                                  <option value="{{$consultorio->id}}">
                                      {{$consultorio->nombre." : ".$consultorio->ubicacion}}
                                  </option>
                              @endforeach
                          </select>
                      </div>
                  </div>
                    <script>
                        $('#consultorio_select').on('change',function (){
                            var consultorio_id = $('#consultorio_select').val();
                            //alert(consultorio_id);

                            if(consultorio_id){
                                $.ajax({
                                    url:"{{url('/admin/horarios/consultorios/')}}" + '/' + consultorio_id,
                                    type: 'GET',
                                    success: function (data){
                                        $('#consultorio_info').html(data);
                                    },
                                    error:function (){
                                        alert('error al obtener los datos');
                                    }
                                });
                            }else {
                                $('#consultorio_info').html('');
                            }
                        })
                    </script>
                    <hr>
                    <div id="consultorio_info">

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
