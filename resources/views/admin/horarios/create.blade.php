@extends('layouts.admin')
@section('content')

    <div class="container-fluid" style="margin-left: 2cm;">
        <div class="row">
            <div class="col-12">
                <h1>Registro de un nuevo horario</h1>
                <hr>
            </div>
        </div>

        <!-- División horizontal -->
        <div class="row">
            <!-- Columna izquierda: Formulario -->
            <div class="col-md-3">
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Complete los datos</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{url('/admin/horarios/create')}}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="">Consultorio <b>*</b></label>
                                <select name="consultorio_id" id="consultorio_select" class="form-control">
                                    <option value="">Seleccionar consultorio</option>
                                    @foreach($consultorios as $consultorio)
                                        <option value="{{$consultorio->id}}">
                                            {{$consultorio->nombre." : ".$consultorio->ubicacion}}
                                        </option>
                                    @endforeach
                                </select>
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
                            </div>
                            <div class="form-group">
                                <label for="">Doctores <b>*</b></label>
                                <select name="doctor_id" class="form-control">
                                    @foreach($doctores as $doctor)
                                        <option value="{{$doctor->id}}">
                                            {{$doctor->nombres." ".$doctor->apellidos." : ".$doctor->especialidad}}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="">Día <b>*</b></label>
                                <select name="dia" class="form-control">
                                    <option value="LUNES">LUNES</option>
                                    <option value="MARTES">MARTES</option>
                                    <option value="MIÉRCOLES">MIÉRCOLES</option>
                                    <option value="JUEVES">JUEVES</option>
                                    <option value="VIERNES">VIERNES</option>
                                    <option value="SABADO">SÁBADO</option>
                                    <option value="DOMINGO">DOMINGO</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="">Hora Inicio <b>*</b></label>
                                <input type="time" value="{{old('hora_inicio')}}" name="hora_inicio" class="form-control" required>
                                @error('hora_inicio')
                                <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="">Hora Fin <b>*</b></label>
                                <input type="time" value="{{old('hora_fin')}}" name="hora_fin" class="form-control" required>
                                @error('hora_fin')
                                <small style="color:red">{{$message}}</small>
                                @enderror
                            </div>

                            <hr>
                            <div class="form-group text-right">
                                <a href="{{url('admin/horarios')}}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Registrar nuevo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Columna derecha: Tabla de horarios -->
            <div class="col-md-7">
                <div class="card card-outline card-secondary">
                    <div class="card-header">
                        <h3 class="card-title">Disponibilidad por horario</h3>
                    </div>
                    <div class="card-body p-2">
                        <div id="consultorio_info">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
