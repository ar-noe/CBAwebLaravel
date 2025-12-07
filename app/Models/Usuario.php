<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Sanctum\HasApiTokens;

use App\Models\Persona;
use App\Models\Rol;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'usuarios';  // Nombre de la tabla
    
    protected $fillable = [
        'correo',
        'contrasenia',
        'rol_id',
        'persona_id'
    ];

    public function getAuthPassword()
    {
        return $this->contrasenia;
    }

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

     protected $hidden = [
        'contrasenia'
    ];

    public function rol(){ 
        return $this->belongsTo(Rol::class);
    }

    public function persona(){ 
        return $this->belongsTo(Persona::class);
    }
}
