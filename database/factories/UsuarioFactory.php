<?php

namespace Database\Factories;

use App\Models\Usuario;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

use App\Models\Persona;
use App\Models\Rol;

class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    public function definition()
    {
         $persona = Persona::factory()->create();
        
        //obtener ci para correo
        $ci = $persona->ci;

        //obtener fecha para contraseña
        $fechaNacimiento = $persona->fecha_nac;
        $anio = date('Y', strtotime($fechaNacimiento));
        $mes = date('m', strtotime($fechaNacimiento));
        $dia = date('d', strtotime($fechaNacimiento));

        return [
            'correo'=>'cba'.$ci,
            'contrasenia'=>/*Hash::make*/('Cb@'.$anio.$mes.$dia),
            'rol_id'=>$this->faker->numberBetween(1, 2),
            'persona_id'=>$persona->id
        ];
    }
}
