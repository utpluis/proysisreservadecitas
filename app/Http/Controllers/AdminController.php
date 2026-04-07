<?php

namespace App\Http\Controllers;


use App\Models\Configuracione;
use App\Models\Consultorio;
use App\Models\Doctor;
use App\Models\Event;
use App\Models\Horario;
use App\Models\Paciente;
use App\Models\Secretaria;
use App\Models\User;
use Illuminate\Http\Request;


class AdminController extends Controller //creacion del controlador
{
    public function index()
    {
        $total_usuarios = User::count();//Se declara una variable para visualizar la totalidad de usuarios
        $total_secretarias = Secretaria::count();
        $total_pacientes = Paciente::count();
        $total_consultorios = Consultorio::count();
        $total_doctores = Doctor::count();
        $total_horarios = Horario::count();
        $total_eventos = Event::count();
        $total_configuraciones = Configuracione::count();

        //se agregara la ruta para que se visualice el horario para el rol de usuario
        $consultorios = Consultorio::all();

        //se agregara la ruta para que se visualice el registro de cita
        $doctores = Doctor::all();

        //se agregara la ruta para que se visualice en el formulario de registro de cita
        $eventos = Event::all();

        return view('admin.index',compact('total_usuarios',
            'total_secretarias',
            'total_pacientes',
            'total_consultorios',
            'total_doctores',
            'total_horarios',
            'consultorios',
            'doctores',
            'eventos',
            'total_eventos',
            'total_configuraciones'

        )); //Nos permitira visualizar y retornar las vistas de las consultas de manera interna
    }
    //Se creara una ruta de la lista ver reserva traido de la Web.php
    public function ver_reservas($id){
        $eventos = Event::where('user_id',$id)->get();
        return view('admin.ver_reservas',compact('eventos'));
    }
}
