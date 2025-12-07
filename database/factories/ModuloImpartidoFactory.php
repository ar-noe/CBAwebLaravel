<?php

namespace Database\Factories;

use App\Models\ModuloImpartido;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Modulo;
use App\Models\Aula;
use App\Models\Persona;
use App\Models\Horario;
use App\Models\Bimestre;
use App\Models\Usuario;

class ModuloImpartidoFactory extends Factory
{
    protected $model = ModuloImpartido::class;

    public function definition()
    {

        //obtener todos los registros para las fk para SEEDERS
        $modulos = Modulo::all();


        //obtener persona con rol_id = 2 (docente)
        $docente = Persona::whereHas('usuario', function($query) {
            $query->where('rol_id', 2);
        })->inRandomOrder()->first();

         if (!$docente) {
            // Si no hay docente, crea uno con su usuario
            $docente = Persona::factory()->create();
            Usuario::factory()->create([
                'persona_id' => $docente->id,
                'rol_id' => 2
            ]);
        }


        // Obtener un bimestre aleatorio
        $bimestre = Bimestre::inRandomOrder()->first();
        if (!$bimestre) {
            $bimestre = Bimestre::factory()->create();
        }


        // Obtener un horario que el docente no tenga asignado en este bimestre
        $horariosAsignados = ModuloImpartido::where('persona_id', $docente->id)
            ->where('bimestre_id', $bimestre->id)
            ->pluck('horario_id')
            ->toArray();

        $horarioDisponible = Horario::whereNotIn('id', $horariosAsignados)
            ->inRandomOrder()
            ->first();

        if (!$horarioDisponible) {
            throw new \Exception('No hay horarios disponibles');
        }


        // Buscar un aula disponible (estado_aula_id = 1) que no esté ocupada en el mismo horario y bimestre
        $aulaOcupadaEnHorario = ModuloImpartido::where('bimestre_id', $bimestre->id)
            ->where('horario_id', $horarioDisponible->id)
            ->pluck('aula_id')
            ->toArray();

        // Buscar un aula disponible (estado_aula_id = 1) que no esté ocupada en el mismo horario y bimestre
        $aulaOcupadaEnHorario = ModuloImpartido::where('bimestre_id', $bimestre->id)
            ->where('horario_id', $horarioDisponible->id)
            ->pluck('aula_id')
            ->toArray();

         $aulaDisponible = Aula::where('estado_aula_id', 1)
        ->whereNotIn('id', function($query) use ($horarioDisponible, $bimestre) {
            $query->select('aula_id')
                ->from('modulos_impartidos')
                ->where('horario_id', $horarioDisponible->id)
                ->where('bimestre_id', $bimestre->id);
        })
        ->inRandomOrder()
        ->first();

        if (!$aulaDisponible) {
            throw new \Exception('No hay aulas disponibles');   
        }
        


        return [
            'modulo_id'=>$this->faker->randomElement($modulos)->id,
            'aula_id'=>$aulaDisponible->id,
            'persona_id'=>$docente->id,
            'horario_id'=>$horarioDisponible->id,
            'bimestre_id'=>$bimestre->id
        ];
    }
    
}
