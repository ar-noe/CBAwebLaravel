<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Curso;

class CursoSeeder extends Seeder
{
    public function run()
    {
        $cursos =[
            [
                'nombre'=>'Fundamentals'
            ],
            [
                'nombre'=>'Top Notch 1'
            ],
            [
                'nombre'=>'Top Notch 2'
            ],
            [
                'nombre'=>'Top Notch 3'
            ],
            [
                'nombre'=>'Summit 1'
            ],
            [
                'nombre'=>'Summit 2'
            ],
        ];

        Curso::insert($cursos);
    }
}
