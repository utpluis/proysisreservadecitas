@extends('layouts.admin')
@section('content')
    <div class="container-fluid" style="padding-left:2cm; padding-right:2cm;">
        {{-- Encabezado --}}
        <div class="row">
            <h3>
                <b>Bienvenido:</b> {{ Auth::user()->email }}
                / <b>Rol:</b> {{ Auth::user()->roles->pluck('name')->first() }}
            </h3>
        </div>
        <hr style="margin-left: 0cm">
        <div class="row">
            @can('admin.usuarios.index') <!--se coloca para restringir el acceso que cumple su rol-->
            <!-- small box usuarios -->
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info" style="width: 250px; height: 150px;">
                    <div class="inner">
                        <h3>{{ $total_usuarios }}</h3>
                        <p>Usuarios</p>
                    </div>
                    <div class="icon">
                        <i class="fas bi bi-people-fill"></i>
                    </div>
                    <a href="{{ url('admin/usuarios') }}" class="small-box-footer">
                        Más información <i class="fas bi bi-people-fill"></i>
                    </a>
                </div>
            </div>
            @endcan
            <!-- small box secretarias -->
            @can('admin.secretarias.index')
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary" style="width: 250px; height: 150px;">
                        <div class="inner">
                            <h3>{{ $total_secretarias }}</h3>
                            <p>Secretarias</p>
                        </div>
                        <div class="icon">
                            <i class="fas bi bi-person-circle"></i>
                        </div>
                        <a href="{{ url('admin/secretarias') }}" class="small-box-footer">
                            Más información <i class="fas bi bi-person-circle"></i>
                        </a>
                    </div>
                </div>
            @endcan
            <!-- small box pacientes-->
            @can('admin.pacientes.index')
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success" style="width: 250px; height: 150px;">
                        <div class="inner">
                            <h3>{{$total_pacientes}}</h3>
                            <p>Pacientes</p>
                        </div>
                        <div class="icon">
                            <i class="fas bi bi-person-check"></i>
                        </div>
                        <a href="{{ url('admin/pacientes') }}" class="small-box-footer">
                            Más información <i class="fas bi bi-person-check"></i>
                        </a>
                    </div>
                </div>
            @endcan
            <!-- small box consultorios-->
            @can('admin.consultorios.index')
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning" style="width: 250px; height: 150px;">
                        <div class="inner">
                            <h3>{{ $total_consultorios }}</h3>
                            <p>Consultorios</p>
                        </div>
                        <div class="icon">
                            <i class="fas bi bi-door-open"></i>
                        </div>
                        <a href="{{ url('admin/consultorios') }}" class="small-box-footer">
                            Más información <i class="fas bi bi-door-open"></i>
                        </a>
                    </div>
                </div>
            @endcan
            <!-- small box doctores-->
            @can('admin.doctores.index')
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger" style="width: 250px; height: 150px;">
                        <div class="inner">
                            <h3>{{ $total_doctores}}</h3>
                            <p>Doctores</p>
                        </div>
                        <div class="icon">
                            <i class="fas bi bi-person-lines-fill"></i>
                        </div>
                        <a href="{{ url('admin/doctores') }}" class="small-box-footer">
                            Más información <i class="fas bi bi-person-lines-fill"></i>
                        </a>
                    </div>
                </div>
            @endcan
            <!-- small box horarios-->
            @can('admin.horarios.index')
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-secondary" style="width: 250px; height: 150px;">
                        <div class="inner">
                            <h3>{{ $total_horarios}}</h3>
                            <p>Horarios</p>
                        </div>
                        <div class="icon">
                            <i class="fas bi bi-calendar2-week"></i>
                        </div>
                        <a href="{{ url('admin/horarios') }}" class="small-box-footer">
                            Más información <i class="fas bi bi-calendar2-week"></i>
                        </a>
                    </div>
                </div>
            @endcan
                <!-- small box reservas-->
                @can('admin.horarios.index')
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info" style="width: 250px; height: 150px;">
                            <div class="inner">
                                <h3>{{ $total_eventos}}</h3>
                                <p>Reservas</p>
                            </div>
                            <div class="icon">
                                <i class="fas bi bi-calendar2-check"></i>
                            </div>
                            <a href="{{ url('admin/horarios') }}" class="small-box-footer">
                                <i class="fas bi bi-calendar2-check"></i>
                            </a>
                        </div>
                    </div>
                @endcan
                <!-- small box configuraciones-->
                @can('admin.configuraciones.index')
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-primary" style="width: 250px; height: 150px;">
                            <div class="inner">
                                <h3>{{$total_configuraciones}}</h3>
                                <p>Configuraciones</p>
                            </div>
                            <div class="icon">
                                <i class="fas bi bi bi-gear"></i>
                            </div>
                            <a href="{{ url('admin/configuraciones') }}" class="small-box-footer">
                                Más información<i class="fas bi bi bi-gear"></i>
                            </a>
                        </div>
                    </div>
                @endcan
        </div>
        {{-- visualizacion solo para asignacion del rol --}}
        @can('cargar_datos_consultorios')
            {{-- Calendario de Atención de Doctores --}}
            <div class="row">
                <div class="col-md-11 mb-4">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><b>Calendario de Atención de Doctores</b></h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-12 col-md-6">
                                    <label>Consultorio</label>
                                    <select name="consultorio_id" id="consultorio_select_info" class="form-control">
                                        <option value="">Seleccionar consultorio</option>
                                        @foreach($consultorios as $consultorio)
                                            <option value="{{ $consultorio->id }}">
                                                {{ $consultorio->nombre.' : '.$consultorio->ubicacion }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <script>
                                $(document).on('change','#consultorio_select_info', function(){
                                    var consultorio_id = $(this).val();
                                    if (consultorio_id) {
                                        $.ajax({
                                            url: "{{ url('/consultorios') }}/" + consultorio_id,
                                            type: 'GET',
                                            success: function (data) {
                                                $('#consultorio_info').html(data);
                                            },
                                            error: function () {
                                                alert('Error al obtener los datos');
                                            }
                                        });
                                    } else {
                                        $('#consultorio_info').html('');
                                    }
                                });
                            </script>

                            <hr>
                            <div id="consultorio_info"></div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Calendario reserva de citas --}}
            <div class="row">
                <div class="col-md-11">
                    <div class="card card-outline card-warning">
                        <div class="card-header">
                            <h3 class="card-title"><b>Calendario reserva de citas</b></h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-12 col-md-6">
                                    <label>Doctores</label>
                                    <select name="doctor_id" id="doctor_select" class="form-control">
                                        <option value="">Seleccionar su doctor...</option>
                                        @foreach($doctores as $doctor)
                                            <option value="{{ $doctor->id }}">
                                                {{ $doctor->nombres." ".$doctor->apellidos."-".$doctor->especialidad }}
                                            </option>
                                        @endforeach
                                    </select>
                                    {{-- Inicio del ajax para dar mejor busqueda por doctores en el registro --}}
                                    <script>
                                        $('#doctor_select').on('change',function(){
                                            var doctor_id = $('#doctor_select').val();
                                            //alert(doctor_id);
                                            {{-- codigo para el calendario usando ajax --}}
                                            var calendarEl = document.getElementById('calendar');
                                            var calendar = new FullCalendar.Calendar(calendarEl, {
                                                initialView: 'dayGridMonth',
                                                locale:'es',{{-- ruta para el idioma --}}
                                                events:[],{{-- Declaramos los eventos --}}
                                            });

                                            if (doctor_id) {
                                                $.ajax({
                                                    url: "{{ url('/cargar_reserva_doctores/') }}/" + doctor_id,
                                                    type: 'GET',
                                                    dataType: 'json',//cadena de json
                                                    success: function (data) {
                                                        calendar.addEventSource(data);//este codigo va a trabajar desde la cadena del controlador
                                                    },
                                                    error: function () {
                                                        alert('Error al obtener los datos');
                                                    }
                                                });
                                            } else {
                                                $('#doctor_info').html('');
                                            }
                                            calendar.render();
                                        });
                                    </script>
                                    {{-- Fin del codigo ajax --}}
                                </div>
                            </div>

                            {{-- script separado por ID distinto (evita colisión con el de arriba) --}}
                            <script>
                                $(document).on('change','#consultorio_select_reserva', function(){
                                    var consultorio_id = $(this).val();
                                    if (consultorio_id) {
                                        $.ajax({
                                            url: "{{ url('/consultorios') }}/" + consultorio_id + "/reserva",
                                            type: 'GET',
                                            success: function (data) {
                                                $('#consultorio_reserva').html(data);
                                            },
                                            error: function () {
                                                alert('Error al obtener los datos de reserva');
                                            }
                                        });
                                    } else {
                                        $('#consultorio_reserva').html('');
                                    }
                                });
                            </script>

                            <hr>
                            <div id="consultorio_reserva"></div>
                        </div>
                        <div class="row">
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" style="margin-left:1cm">
                                Registrar cita médica
                            </button>
                            <!-- Button lista de doctores modal -->
                            <a href="{{url('/admin/ver_reservas',Auth::user()->id)}}" class="btn btn-success"><i class="bi bi-calendar2-check"></i>Ver reserva</a>
                            <!-- Modal para realizar el registro dentro de un formulario-->
                            <form action="{{url('/admin/eventos/create')}}" method="POST"><!-- metodo de envio POST y la ruta se trae de la Web.php -->
                                @csrf<!-- tokens de seguridad -->
                                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Reserva de cita</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="">Doctor</label>
                                                            <select name="doctor_id" id="" class="form-control">
                                                                <option value="">Seleccionar médico</option>
                                                                @foreach($doctores as $doctor)
                                                                    <option value="{{$doctor->id}}">
                                                                        {{$doctor->nombres." ".$doctor->apellidos."-".$doctor->especialidad}}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="">Fecha de reserva</label>
                                                            <input type="date" id="fecha_reserva" value="<?php echo date('Y-m-d');?>" name="fecha_reserva" class="form-control">
                                                            <!--Codigo para validar la fecha-->
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded',function (){
                                                                    const fechaReservaInput=document.getElementById('fecha_reserva');

                                                                    //Escuchar el evento de cambio en el campo de fecha reserva
                                                                    fechaReservaInput.addEventListener('change',function (){
                                                                        let selectedDate=this.value;//Obtener la Fecha seleccionada
                                                                        //Obtener la fecha actual en formato ISO (yyyy-mm-dd)
                                                                        let today=new Date().toISOString().slice(0,10);
                                                                        //Verificar si la fecha seleccionada es anterior a la fecha actual
                                                                        if (selectedDate < today){
                                                                            //Si es así, establecer la fecha seleccionada en null
                                                                            this.value=null;
                                                                            alert ('No se puede reservar en una fecha pasada.');
                                                                        }
                                                                    });
                                                                });
                                                            </script>
                                                            <!--Fin-->
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="">Hora de reserva</label>
                                                            <input type="time" id="hora_reserva" name="hora_reserva" class="form-control">
                                                            <!--Codigo traido del modelo create de usuario para validar la fecha reservada del controlador evento-->
                                                            @error('hora_reserva')
                                                            <small style="color:red">{{$message}}</small><!-- /.con este codigo validamos la informacion del mensaje-->
                                                            @enderror
                                                            <!--Linea de Codigo traido del admin.blade-->
                                                            @if( (($message =Session::get('hora_reserva'))))
                                                                <script>
                                                                    document.addEventListener('DOMContentLoaded', function (){
                                                                        $('#exampleModal').modal('show');<!--si es que existe un mensaje de nombre hora_reserva que habra el modal-->
                                                                    });
                                                                </script>
                                                                <small style="color:red">{{$message}}</small><!--linea de codigo para q se visualice el mensaje dentro del registro del modelo usuario-->
                                                            @endif
                                                            <!--Codigo para validar la hora-->
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function (){
                                                                    const horaReservaInput = document.getElementById('hora_reserva');
                                                                    horaReservaInput.addEventListener('change',function (){
                                                                        let seletedTime = this.value;
                                                                        /*if(seletedTime){
                                                                            seletedTime = seletedTime.split(':');
                                                                            seletedTime = seletedTime[0]+ ':00';
                                                                            this.value = seletedTime;
                                                                        }*/
                                                                        if(seletedTime<'07:00' || seletedTime>'18:00'){
                                                                            this.value = null;
                                                                            alert('Porfavor ingrese un horario entre las 07:00 de la mañana y 18:00 de la noche');
                                                                        }
                                                                    });
                                                                });
                                                            </script><!--Fin-->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-primary">Registrar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div><!-- Fin del Modal-->
                        <div id='calendar'></div>
                    </div>
                </div>
            </div>
        @endcan
        {{-- Linea de codigo para saber la valides del usuario --}}
        @if(Auth::check() && Auth::user()->doctor)
            <div class="row">
                <div class="col-md-11 mb-4">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><b>Calendario de reservas</b></h3>
                        </div>
                        <div class="card-body">
                            <!--Linea de codigo al extraer la authenticacion del usuario porque tiene relacion con el doctor-->

                            <table id="example1" class="table table-striped table-bordered table-hover table-sm" style="margin-left: 0cm">
                                <thead style="background-color: #c0c0c0">
                                <tr>
                                    <td style="text-align: center"><b>Nro</b></td>
                                    <td style="text-align: center"><b>Usuario</b></td>
                                    <td style="text-align: center"><b>Fecha de reserva</b></td>
                                    <td style="text-align: center"><b>Hora de reserva</b></td>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php $contador=1;?><!-- se creara una variable como contador-->
                                @foreach($eventos as $evento)
                                    <!--Se colocara la linea de codigo para la condicional que solo visualice el doctor su reserva-->
                                    @if(Auth::user()->doctor->id == $evento->doctor_id)<!-- se valida que solamente se imprima los eventos del mismo doctor-->
                                    <tr>
                                        <td style="text-align: center">{{ @$contador++}}</td>
                                        <td>{{ $evento->user->name}}</td>
                                        <td style="text-align: center">{{ \Carbon\Carbon::parse($evento->start)->format('Y-m-d') }}</td>
                                        <td style="text-align: center">{{ \Carbon\Carbon::parse($evento->start)->format('H:i') }}</td>
                                    </tr>
                                    @endif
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
                                            info: "Mostrando _START_ a _END_ de _TOTAL_ Reservas",
                                            infoEmpty: "Mostrando 0 a 0 de 0 Reservas",
                                            infoFiltered: "(Filtrado de _MAX_ total Reservas)",
                                            lengthMenu: "Mostrar _MENU_ Reservas",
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
                    </div>
                </div>
            </div>
        @endif
        {{-- Fin de la linea de codigo para saber la valides del usuario --}}
    </div> {{-- container-fluid --}}
@endsection
