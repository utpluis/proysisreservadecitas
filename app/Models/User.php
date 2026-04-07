<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable
{
    use HasRoles,HasApiTokens, HasFactory, Notifiable;//aumentamos el hasroles de laravel apatie

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function secretarias()//se crea la funcion para que tenga relacion con la tabla usuarios
    {
        return $this->hasMany(Secretaria::class);
    }
    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }
    public function events()//se crea la funcion para que un usuario tenga la relacion de muchos eventos
    {
        return $this->hasMany(Event::class);
    }
}
