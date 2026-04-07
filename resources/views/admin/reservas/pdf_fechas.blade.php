
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
</head>
<body>
<table border ="0" style="font-size: 10pt">
    <tr>
        <td style="text-align: center">
            {{$configuracion->nombre}}<br>
            {{$configuracion->direccion}}<br>
            {{$configuracion->telefono}}<br>
            {{$configuracion->correo}}<br>
        </td>
        <td width="330px"></td>
        <td>
            <img src="{{public_path('storage/'.$configuracion->logo)}}" alt="logo" width="100px"><!-- la linea de codigo public_path trae la imagen no el url-->
        </td>
    </tr>
</table>
<br>
<h2 style="text-align: center"><u>Listado de todas las reservas médicas</u></h2>
<br>
<p>Reporte desde: {{$fecha_inicio}} hasta {{$fecha_fin}}</p>
<table class="table table-bordered table-sm table-striped">
    <thead>
    <tr style="background-color: #e7e7e7">
        <th style="width: 40px;">N°</th>
        <th>Doctor</th>
        <th style="width: 110px;">Especialidad</th>
        <th style="width: 130px;">Fecha de reserva</th>
        <th style="width: 180px;">Hora de reserva</th>
    </tr>
    </thead>
    <tbody>
    <?php $contador = 1;?>
    @foreach($eventos as $evento)
        <tr>
            <td style="text-align: center">{{$contador++}}</td>
            <td style="text-align: center">{{$evento->doctor->nombres." ".$evento->doctor->apellidos}}</td>
            <td style="text-align: center">{{$evento->doctor->especialidad}}</td>
            <td style="text-align: center">{{\Carbon\Carbon::parse($evento->start)->format('Y-m-d')}}</td>
            <td style="text-align: center">{{\Carbon\Carbon::parse($evento->start)->format('H:i')}}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>


