<?php

namespace Database\Factories;

use App\Models\EstudianteInscrito;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Persona;
use App\Models\ModuloImpartido;
use App\Models\Bimestre;
use App\Models\Usuario;

use Carbon\Carbon;

class EstudianteInscritoFactory extends Factory
{
    protected $model = EstudianteInscrito::class;

    public function definition()
    {
        //obtener estudiante
         $estudiante = Persona::whereHas('usuario', function($query) {
            $query->where('rol_id', 3);
        })->inRandomOrder()->first();

        if (!$estudiante) {
            // Crear estudiante si no existe
            $estudiante = Persona::factory()->create();
            Usuario::factory()->create([
                'persona_id' => $estudiante->id,
                'rol_id' => 3
            ]);
        }


        //obtener modulo impartido disponible
        $moduloImpartido = ModuloImpartido::inRandomOrder()->first();

        if (!$moduloImpartido) {
            throw new \Exception('No hay módulos impartidos disponibles');
        }


        //obtener bimestre del modulo para fecha de inicio
        $bimestre = Bimestre::find($moduloImpartido->bimestre_id);

        //verificar el estudiante
        $yaInscrito = EstudianteInscrito::where('persona_id', $estudiante->id)
            ->where('modulo_impartido_id', $moduloImpartido->id)
            ->exists();

        if ($yaInscrito) {
            throw new \Exception('El estudiante ya está inscrito en este módulo');
        }


        //verificar la capacidad del aula
        $aula = $moduloImpartido->aula;
        $inscritosEnModulo = EstudianteInscrito::where('modulo_impartido_id', $moduloImpartido->id)->count();
        
        if ($inscritosEnModulo >= $aula->capacidad) {
            throw new \Exception('El aula ha alcanzado su capacidad máxima');
        }


        //generar una fecha de inscripcion
        $fechaInicioBimestre = Carbon::parse($bimestre->fecha_inicio);
        

        // Fecha de inscripción entre 30 días antes y 1 día antes del inicio
            $fechaMaxima = $fechaInicioBimestre->copy()->subDay(1);
            $fechaMinima = $fechaInicioBimestre->copy()->subDays(15);
    
        if ($fechaMinima > $fechaMaxima) {
            $fechaMinima = $fechaInicioBimestre->copy()->subDays(15);
        }

        $fechaInscripcion = $this->faker->dateTimeBetween(
            $fechaMinima,    // 30 días antes (mínimo)
            $fechaMaxima     // 1 día antes (máximo)
        );


        return [
            'fecha_inscripcion' => $fechaInscripcion,
            'modulo_impartido_id' => $moduloImpartido->id,
            'persona_id' => $estudiante->id
        ];
    }


}
