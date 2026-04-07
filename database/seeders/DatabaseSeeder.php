<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Consultorio;
use App\Models\Doctor;
use App\Models\Horario;
use App\Models\Secretaria;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([RoleSeeder::class,]);
        //Se va a crear usuarios ficticios como prueba factory(para crear la cantidad de datos de lo que se necesita)
        User::create([
           'name'=>'Administrador',
            'email'=>'admin@admin.com',
            'password'=>Hash::make('123')//se haschea para encriptar la contraseña
        ])->assignRole('admin');

        User::create([
            'name'=>'Secretaria',
            'email'=>'secretaria@admin.com',
            'password'=>Hash::make('123')//se haschea para encriptar la contraseña
        ])->assignRole('secretaria');

        Secretaria::create([
            'nombres' => 'Secretaria',
            'apellidos' => '1',
            'dni' => '45876988',
            'celular' => '985742657',
            'fecha_nacimiento' => 'required',
            'direccion' => 'LOs faisanes 350 miraflores',
            'user_id' =>'2'
        ]);
        //Para crear doctores en la bd
        User::create([
            'name'=>'Doctor1',
            'email'=>'doctor1@admin.com',
            'password'=>Hash::make('123')//se haschea para encriptar la contraseña
        ])->assignRole('doctor');
        Doctor::create([
            'nombres' => 'Doctor1',
            'apellidos' => 'Rodriguez Cano',
            'telefono' => '958674128',
            'codigo_medico' => '25478',
            'especialidad' => 'Dermatologo',
            'user_id' =>'3'
        ]);

        User::create([
            'name'=>'Doctor2',
            'email'=>'doctor2@admin.com',
            'password'=>Hash::make('123')//se haschea para encriptar la contraseña
        ])->assignRole('doctor');
        Doctor::create([
            'nombres' => 'Doctor2',
            'apellidos' => 'Rosero Bisbal',
            'telefono' => '987257489',
            'codigo_medico' => '887744',
            'especialidad' => 'Neurologo',
            'user_id' =>'4'
        ]);

        User::create([
            'name'=>'Doctor3',
            'email'=>'doctor3@admin.com',
            'password'=>Hash::make('123')//se haschea para encriptar la contraseña
        ])->assignRole('doctor');
        Doctor::create([
            'nombres' => 'Doctor3',
            'apellidos' => 'Velasquez Floreano',
            'telefono' => '951236587',
            'codigo_medico' => '012578',
            'especialidad' => 'Traumatola',
            'user_id' =>'5'
        ]);
        //Fin doctores
        //Creacion para consultorios en la bd
        Consultorio::create([
            'nombre' => 'Dermatología',
            'ubicacion' => 'Sala2: 2A',
            'capacidad' => '15',
            'telefono' => '4587698',
            'especialidad' => 'Dermatología',
            'estado' => 'ACTIVO',
        ]);
        Consultorio::create([
            'nombre' => 'Neurología',
            'ubicacion' => 'Sala5: 5B',
            'capacidad' => '10',
            'telefono' => '2458796',
            'especialidad' => 'Neurología',
            'estado' => 'ACTIVO',
        ]);
        Consultorio::create([
            'nombre' => 'Traumatología',
            'ubicacion' => 'Sala1: 1C',
            'capacidad' => '7',
            'telefono' => '95784268',
            'especialidad' => 'Traumatología',
            'estado' => 'ACTIVO',
        ]);

        User::create([
            'name'=>'Paciente1',
            'email'=>'paciente1@admin.com',
            'password'=>Hash::make('123')//se haschea para encriptar la contraseña
        ])->assignRole('paciente');

        User::create([
            'name'=>'Usuario1',
            'email'=>'usuario1@admin.com',
            'password'=>Hash::make('123')//se haschea para encriptar la contraseña
        ])->assignRole('usuario');

        $this->call([PacienteSeeder::class,]);

        //--Creacion de Horarios--//
        Horario::create([
            'dia'=>'LUNES',
            'hora_inicio'=>'07:30:00',
            'hora_fin'=>'15:40:00',
            'doctor_id'=>'1',
            'consultorio_id'=>'1',
        ]);

    }
}
