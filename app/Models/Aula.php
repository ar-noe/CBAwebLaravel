<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'numero_aula',
        'capacidad',
        'sucursal_id',
        'estado_aula_id'
    ];

    public function sucursal(){ 
        return $this->belongsTo(Sucursal::class);
    }

    public function estadoAula(){ 
        return $this->belongsTo(EstadoAula::class);
    }

    public function moduloImpartido(){ 
        return $this->hasMany(ModuloImpartido::class);
    }
}
