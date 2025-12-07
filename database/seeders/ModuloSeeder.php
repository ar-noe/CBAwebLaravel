<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Modulo;

class ModuloSeeder extends Seeder
{
    public function run()
    {
        $modulos = [
            [
                'nombre'=>'Primer Módulo',
                'curso_id'=>1
            ],
            [
                'nombre'=>'Segundo Módulo',
                'curso_id'=>1
            ],
            [
                'nombre'=>'Tercer Módulo',
                'curso_id'=>1
            ],
            [
                'nombre'=>'Primer Módulo',
                'curso_id'=>2
            ],
            [
                'nombre'=>'Segundo Módulo',
                'curso_id'=>2
            ],
            [
                'nombre'=>'Tercer Módulo',
                'curso_id'=>2
            ],
            [
                'nombre'=>'Primer Módulo',
                'curso_id'=>3
            ],
            [
                'nombre'=>'Segundo Módulo',
                'curso_id'=>3
            ],
            [
                'nombre'=>'Tercer Módulo',
                'curso_id'=>3
            ],
            [
                'nombre'=>'Primer Módulo',
                'curso_id'=>4
            ],
            [
                'nombre'=>'Segundo Módulo',
                'curso_id'=>4
            ],
            [
                'nombre'=>'Tercer Módulo',
                'curso_id'=>4
            ],[
                'nombre'=>'Primer Módulo',
                'curso_id'=>5
            ],
            [
                'nombre'=>'Segundo Módulo',
                'curso_id'=>5
            ],
            [
                'nombre'=>'Tercer Módulo',
                'curso_id'=>5
            ],[
                'nombre'=>'Primer Módulo',
                'curso_id'=>6
            ],
            [
                'nombre'=>'Segundo Módulo',
                'curso_id'=>6
            ],
            [
                'nombre'=>'Tercer Módulo',
                'curso_id'=>6
            ],
        ];

        Modulo::insert($modulos);
    }
}
