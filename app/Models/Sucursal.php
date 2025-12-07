<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    
    protected $fillable = [
        'alias',
        'ubicacion',
        'telefono_contacto'
    ];

    public function aula(){
        return $this->hasMany(Aula::class);
    }
}
