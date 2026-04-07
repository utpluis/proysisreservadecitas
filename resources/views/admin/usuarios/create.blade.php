@extends('layouts.admin')
@section('content')
    <div class="row-cols-lg-1" style="margin-left: 2cm">
        <h1>Registro de un nuevo usuario</h1>
    </div>
        <hr style="margin-left: 2cm">
    <div class="row">
        <div class="col-md-6" style="margin-left: 2cm">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Complete los datos</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                  <form action="{{url('/admin/usuarios/create')}}" method="POST"><!-- /.metodo POST para enviar los datos internamente-tambien el metodo de action va a tener la misma url de web.php-->
                      @csrf<!-- /.codigo token para asegurar la seguridad para que envien cualquier informacion-->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Nombre del usuario</label><b>*</b><!-- /.se realizara una validacion para nuestro codigo fuente; es obligatorio que este llenado-->
                                <input type="text" value="{{old('name')}}" name="name" class="form-control" required><!-- /.input es donde se enviara la informacion-->
                                @error('name')
                                    <small style="color:red">{{$message}}</small><!-- /.con este codigo validamos la informacion del mensaje-->
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                 <label for="">Email</label><b>*</b>
                                 <input type="email" value="{{old('email')}}" name='email' class="form-control" required><!-- /.required es para validar la informacion en el fron-end como en el back-end-->
                                 @error('email')
                                    <small style="color:red">{{$message}}</small><!-- /.con este codigo validamos la informacion del mensaje-->
                                 @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Password</label><b>*</b>
                                <input type="password" value="{{old('password')}}" name='password' class="form-control" required>
                                @error('password')
                                <small style="color:red">{{$message}}</small><!-- /.con este codigo validamos la informacion del mensaje-->
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Password verificación</label><b>*</b>
                                <input type="password" name='password_confirmation' class="form-control" required>
                                @error('password_confirmation')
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
                                <button type="submit" class="btn btn-primary">Registrar usuario</button><!-- /.submit boton de envio a formulario -->
                            </div>
                        </div>
                    </div>
                  </form>
                </div>
            </div>
        </div>
    </div>
@endsection
