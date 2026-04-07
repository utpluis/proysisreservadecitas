<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultorio extends Model
{
    use HasFactory;

    protected $fillable = ['nombre','ubicacion','capacidad','telefono','especialidad','estado'];

    public function doctores()
    {
       return $this->hasMany(Doctor::class);//relacion de uno a muchos
    }
    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }
    public function events()//se crea la funcion para que un consultorio tenga la relacion de muchos eventos
    {
        return $this->hasMany(Event::class);
    }
}
