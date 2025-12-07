<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstudianteInscrito extends Model
{
    use HasFactory;

    protected $table = 'estudiantes_inscritos';
    
    protected $fillable = [
      'fecha_inscripcion',
      'modulo_impartido_id',
      'persona_id'  
    ];

    public function moduloImpartido(){ 
        return $this->belongsTo(ModuloImpartido::class);
    }

    public function persona(){ 
        return $this->belongsTo(Persona::class);
    }


}
