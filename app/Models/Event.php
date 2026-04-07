<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    public function user(){//para crear la funcion del evento user
        return $this->belongsTo(User::class);//un usuario puede tener un evento
    }

    public function doctor()//para crear la funcion del evento doctor
    {
        return $this->belongsTo(Doctor::class);//esta relacionado tambien con el modelo doctor
    }

    public function consultorio()//para crear la funcion del evento doctor
    {
        return $this->belongsTo(Consultorio::class);//esta relacionado tambien con el modelo doctor
    }
}
