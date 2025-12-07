<?php

namespace Database\Factories;

use App\Models\Bimestre;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class BimestreFactory extends Factory
{
    protected $model = Bimestre::class;

    public function definition()
    {
        // Generar número del bimestre (1-6) y año (2020-2025)
        $numeroBimestre = $this->faker->numberBetween(1, 6);
        $anio = $this->faker->numberBetween(2020, 2025);
        
        // Calcular el mes de inicio basado en el bimestre
        $mesInicio = ($numeroBimestre * 2) - 1; // 1→Enero, 2→Marzo, 3→Mayo, etc.
        
        // Fecha inicio: primeros 5 días del mes de inicio
        $fechaInicio = Carbon::create($anio, $mesInicio, 1)
            ->addDays($this->faker->numberBetween(0, 4));
        
        // Fecha fin: últimos 5 días del mes siguiente 
        $mesFin = $mesInicio + 1;
        $fechaFin = Carbon::create($anio, $mesFin)
            ->endOfMonth()
            ->subDays($this->faker->numberBetween(0, 4));
        
        return [
            'nombre' => $numeroBimestre . '/' . $anio,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
        ];
    }
}