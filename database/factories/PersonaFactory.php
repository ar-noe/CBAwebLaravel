<?php

namespace Database\Factories;

use App\Models\Persona;

use Illuminate\Database\Eloquent\Factories\Factory;

class PersonaFactory extends Factory
{

    protected $model = Persona::class;

    public function definition()
    {



        return [
            'ci'=>$this->faker->unique()->numerify('1#######'),
            'nombres'=>$this->faker->firstName(),
            'ap_pat'=>$this->faker->lastName(),
            'ap_mat'=>$this->faker->lastName(),
            'fecha_nac'=>$this->faker->dateTimeBetween('-65 years', '-14 years')->format('Y-m-d')
        ];
    }
    /**
     * Configurar para que después de crear persona, cree usuario
     */
    public function withUsuario()
    {
        return $this->afterCreating(function (Persona $persona) {
            // Generar credenciales similares a PersonaController
            $ciLimpio = preg_replace('/[^0-9]/', '', $persona->ci);
            $fechaNac = \Carbon\Carbon::parse($persona->fecha_nac);
            $anio = $fechaNac->format('Y');
            $mes = $fechaNac->format('m');
            $dia = $fechaNac->format('d');
            
            $persona->usuario()->create([
                'correo' => strtolower($ciLimpio . $anio . $mes . $dia . '@cba.edu.bo'),
                'contrasenia' => \Illuminate\Support\Facades\Hash::make($ciLimpio . $anio),
                'rol_id' => \App\Models\Rol::inRandomOrder()->first()->id ?? 2, // Docente por defecto
            ]);
        });
    }
}
