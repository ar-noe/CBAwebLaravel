<?php

namespace Database\Factories;

use App\Models\Aula;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Sucursal;
use App\Models\EstadoAula;

class AulaFactory extends Factory
{
    protected $model = Aula::class;

    public function definition()
    {

        // Definir pisos disponibles 
        $floor = $this->faker->numberBetween(1, 5);
        // Generar número de aula según el piso
        $roomNumber = $this->generateRoomNumber($floor);


        //obtener todos los registros para las fk para SEEDERS
        $sucursales = Sucursal::all();
        $estadoAulas = EstadoAula::all();

        //verificar registros
        if($sucursales->isEmpty() || $estadoAulas->isEmpty()){//no es necesario porque estado aula es estatica
            throw new \Exception('Primero debes crear sucursales y estado de aula');
        }
        
        return [
            'numero_aula'=>$floor . '-' . $roomNumber,
            'capacidad'=>$this->faker->numberBetween(10, 30),
            'sucursal_id'=>$this->faker->randomElement($sucursales)->id,
            'estado_aula_id'=>1 //disponible por defecto
        ];
    }

    private function generateRoomNumber($floor)
    {
        // Generar un número de aula de 2 dígitos
        $room = $this->faker->numberBetween(1, 20);
        
        // Formatear a 2 dígitos 
        return str_pad($room, 2, '0', STR_PAD_LEFT);
    }
}
