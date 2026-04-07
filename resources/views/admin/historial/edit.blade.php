@extends('layouts.admin')
@section('content')
    <div class="row-cols-lg-1" style="margin-left: 2cm">
        <h1>Modificar historial clínico</h1>
    </div>
    <hr style="margin-left: 2cm">
    <div class="row">
        <div class="col-md-10" style="margin-left: 2cm">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Complete los datos</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="{{url('/admin/historial',$historial->id)}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Paciente</label>
                                            <select name="paciente_id" id="" class="form-control">
                                                <option value="">Seleccionar paciente</option>
                                                @foreach($pacientes as $paciente)
                                                    <option value="{{$paciente->id}}" {{$historial->paciente_id == $paciente->id ? 'selected':''}}
                                                                    >{{$paciente->apellidos." ".$paciente->nombres}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Fecha de la cita médica</label>
                                            <input type="date" value="{{$historial->fecha_visita}}" name="fecha_visita" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div>
                                            <label for="">Descripción de la cita</label>
                                            <textarea name="detalle" class="form-control" id="editor" cols="30" rows="100" style="width: 100%; height: 500px">{!!$historial->detalle!!}</textarea>
                                            <script type="importmap">
                                                {
                                                  "imports": {
                                                    "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.js",
                                                    "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/42.0.1/"
                                                  }
                                                }
                                            </script>

                                            <script type="module">
                                                import {
                                                    ClassicEditor,
                                                    Essentials,
                                                    Bold,
                                                    Italic,
                                                    Font,
                                                    Paragraph,
                                                } from 'ckeditor5';

                                                ClassicEditor
                                                    .create( document.querySelector('#editor'), {
                                                        plugins: [ Essentials, Bold, Italic, Font, Paragraph],
                                                        toolbar: {
                                                            items:[
                                                                'undo','redo','|','bold','italic','|',
                                                                'fontSize','fontFamily','fontColor','fontBackgroundColor'
                                                            ]
                                                        }
                                                    })
                                                    .then()
                                                    .catch();
                                            </script>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-10">
                                <div class="form-group">
                                    <a href="{{url('admin/historial')}}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-success">Actualizar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
