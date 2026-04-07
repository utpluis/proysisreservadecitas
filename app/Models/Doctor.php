<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;
    protected $fillable =['nombres','apellidos','telefono','codigo_medico','especialidad','user_id'];

    public function consultorio()
    {
        return $this->belongsTo(Consultorio::class);
    }
    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }
    public function user()
   {
        return $this->belongsTo(User::class);
    }
    public function events()//se crea la funcion para que un doctor tenga la relacion de muchos eventos
    {
        return $this->hasMany(Event::class);
    }
    public function historial(){
        return $this->hasMany(Historial::class);
    }
}
