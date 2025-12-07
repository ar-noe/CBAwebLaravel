<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Usuario;

class Persona extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'ci',
        'nombres',
        'ap_pat',
        'ap_mat',
        'fecha_nac'
    ];

    protected $casts = [
        'fecha_nac' => 'date'
    ];

    public function estudianteInscrito(){
        return $this->hasMany(EstudianteInscrito::class);
    }

    public function moduloImpartido(){
        return $this->hasMany(ModuloImpartido::class);
    }

    public function usuario(){
        return $this->hasOne(Usuario::class);
    }
}
