@extends('layouts.admin')
@section('content')
    <div class="row-cols-lg-1" style="margin-left: 2cm">
        <h1>Busqueda de pacientes: </h1>
    </div>
    <hr style="margin-left: 2cm">
    <div class="row">
        <div class="col-md-10" style="margin-left: 2cm">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Buscar al paciente</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="{{route('admin.historial.buscar_paciente')}}" method="get">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="">Documento de identidad</label>
                                    <input type="text" name="dni" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <div style="height: 32px;"></div>
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i>Buscar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <hr>
                    @if($paciente)
                        <h3>Informacion del doctor</h3>
                        <br>
                        <div class="row">
                            <table>
                                <tr>
                                    <td><b>Paciente: </b></td>
                                    <td>{{$paciente->apellidos." ".$paciente->nombres}}</td>
                                </tr>
                                <tr>
                                    <td><b>Documento de identidad: </b></td>
                                    <td>{{$paciente->dni}}</td>
                                </tr>
                                <tr>
                                    <td><b>Código del seguro: </b></td>
                                    <td>{{$paciente->nro_seguro}}</td>
                                </tr>
                                <tr>
                                    <td><b>Fecha de nacimiento: </b></td>
                                    <td>{{$paciente->fecha_nacimiento}}</td>
                                </tr>
                            </table>
                        </div>
                        <br>
                        <a href="{{url('/admin/historial/paciente',$paciente->id)}}" class="btn btn-warning">Imprimir historial médico del paciente</a>
                    @else
                        <p>Paciente no registrado</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
