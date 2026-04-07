@extends('layouts.admin')
@section('content')
    <div class="row-cols-lg-1" style="margin-left: 2cm">
        <h1>Reporte de reservas de citas médicas</h1>
    </div>
    <hr style="margin-left: 2cm">
    <div class="row">
        <div class="col-md-4" style="margin-left: 2cm">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Generar Reservas</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <a href="{{url('/admin/reservas/pdf')}}" class="btn btn-success">
                        <i class="bi bi-printer"></i>Listado de todas las reservas</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8" style="margin-left: 2cm">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Generar Reportes por fechas</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="{{route('admin.reservas.pdf_fechas')}}">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="">Fecha inicio:</label>
                                <input type="date" name="fecha_inicio" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label for="">Fecha fin:</label>
                                <input type="date" name="fecha_fin" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <div style="height: 32px;"></div>
                               <button class="btn btn-success"><i class="bi bi-printer"></i>Generar reporte</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

