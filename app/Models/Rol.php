<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Model\Usuario;

class Rol extends Model
{

    protected $fillable = [
        'nombre'
    ];

    public function usuario(){
        return $this->hasMany(Usuario::class);
    }
}
