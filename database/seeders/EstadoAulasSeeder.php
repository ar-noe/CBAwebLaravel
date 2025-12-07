<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\EstadoAula;

class EstadoAulasSeeder extends Seeder
{
    public function run()
    {
        $estados_aula =[
            [
                'estado'=>'Disponible'
            ],
            [
                'estado'=>'Ocupada'
            ],
            [
                'estado'=>'Mantenimiento'
            ],
        ];

        EstadoAula::insert($estados_aula);
    }
}
