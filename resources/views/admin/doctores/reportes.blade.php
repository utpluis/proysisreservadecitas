@extends('layouts.admin')
@section('content')
    <div class="row-cols-lg-1" style="margin-left: 2cm">
        <h1>Reporte de doctores</h1>
    </div>
    <hr style="margin-left: 2cm">
    <div class="row">
        <div class="col-md-4" style="margin-left: 2cm">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Generar Reporte</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <a href="{{url('/admin/doctores/pdf')}}" class="btn btn-success"><i class="bi bi-printer"></i>Listado del personal médico</a>
                </div>
            </div>
        </div>
    </div>
@endsection

