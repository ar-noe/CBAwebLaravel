<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Rol;

class RolsSeeder extends Seeder
{
   
    public function run()
    {
        $roles =[
            [
                'id'=>1,
                'nombre'=>'Administrador',
            ],
            [
                'id'=>2,
                'nombre'=>'Docente',
            ],
            [
                'id'=>3,
                'nombre'=>'Estudiante',
            ],
        ];

        Rol::insert($roles);
    }
}
