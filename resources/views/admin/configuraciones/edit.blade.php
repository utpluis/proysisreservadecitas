@extends('layouts.admin')
@section('content')
    <div class="row-cols-lg-1" style="margin-left: 2cm">
        <h1>Modificar configuracion</h1>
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
                    <form action="{{url('/admin/configuraciones',$configuracion->id)}}" method="POST" enctype="multipart/form-data"><!-- /.esta linea de codigo es para que reconozca el guardado de la imagen -->
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Nombre de la Clínica/Hospital</label><b>*</b>
                                            <input type="text" value="{{$configuracion->nombre}}" name="nombre" class="form-control" required>
                                            @error('nombre')
                                            <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Dirección</label><b>*</b>
                                            <input type="address" value="{{$configuracion->direccion}}" name="direccion" class="form-control" required>
                                            @error('direccion')
                                            <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Teléfono</label><b>*</b>
                                            <input type="text" value="{{$configuracion->telefono}}" name="telefono" class="form-control" required>
                                            @error('telefono')
                                            <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Correo</label><b>*</b>
                                            <input type="email" value="{{$configuracion->correo}}" name="correo" class="form-control" required>
                                            @error('correo')
                                            <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Logotipo</label>
                                    <input type="file" id="file" name="logo" class="form-control">
                                    {{--Visualizar la Imagen--}}
                                    <br>
                                    <center>
                                        <output id="list">
                                            <img src="{{url('storage/'.$configuracion->logo)}}" alt="logo" width="100px">
                                        </output>
                                    </center>
                                    <script>
                                        function archivo(evt) {
                                            var files = evt.target.files; // FileList object
                                            //Obtenemos la imagen del campo "file".
                                            for (var i = 0, f; f = files[i]; i++) {
                                                //Solo admitimos imágenes.
                                                if (!f.type.match('image.*')) {
                                                    continue;
                                                }
                                                var reader = new FileReader();
                                                reader.onload = (function (theFile) {
                                                    return function (e) {
                                                        // Insertamos la imagen.
                                                        document.getElementById("list").innerHTML = ['<img class="thumb thumbnail" src="', e.target
                                                            .result, '"width="70%" title="', escape(theFile.name), '"/>'
                                                        ].join('');
                                                    };
                                                })(f);
                                                reader.readAsDataURL(f);
                                            }
                                        }
                                        document.getElementById('file').addEventListener('change', archivo, false);
                                    </script>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-10">
                                <div class="form-group">
                                    <a href="{{url('admin/configuraciones')}}" class="btn btn-secondary">Cancelar</a>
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
