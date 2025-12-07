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
}
