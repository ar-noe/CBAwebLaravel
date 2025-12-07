<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoAula extends Model
{
    
    protected $fillable = [
        'estado'
    ];

    public function aula(){
        return $this->hasMany(Aula::class);
    }
}
