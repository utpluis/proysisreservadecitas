@extends('layouts.admin')
@section('content')
    <div class="row-cols-lg-1">
        <h1>Usuario: {{$usuario->name}}</h1>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-6" style="margin-left: 2cm">
            <div class="card card-danger">
                <div class="card-header">
                    <h3 class="card-title">¿Estas seguro de eliminar el registro?</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="{{url('/admin/usuarios',$usuario->id)}}" method="POST"><!-- /.metodo POST para enviar los datos internamente-tambien el metodo de action va a tener la misma url de web.php-->
                        @csrf<!-- /.codigo token para asegurar la seguridad para que envien cualquier informacion-->
                        @method('DELETE')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Nombre del usuario</label><!-- /.se realizara una validacion para nuestro codigo fuente; es obligatorio que este llenado-->
                                    <input type="text" value="{{$usuario->name}}" name="name" class="form-control" disabled><!-- /.input es donde se enviara la informacion-->
                                    @error('name')
                                    <small style="color:red">{{$message}}</small><!-- /.con este codigo validamos la informacion del mensaje-->
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Email</label>
                                    <input type="email" value="{{$usuario->email}}" name='email' class="form-control" disabled><!-- /.required es para validar la informacion en el fron-end como en el back-end-->
                                    @error('email')
                                    <small style="color:red">{{$message}}</small><!-- /.con este codigo validamos la informacion del mensaje-->
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('admin/usuarios')}}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-danger">Eliminar usuario</button><!-- /.submit boton de envio a formulario -->
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
