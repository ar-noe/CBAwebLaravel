<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Persona;

class PersonaSeeder extends Seeder
{
    
    public function run()
    {
        $persona = [
            'ci'=>'12390370',
            'nombres'=>'Aracely Noelia',
            'ap_pat'=>'Gomez',
            'ap_mat'=>'Valdivia',
            'fecha_nac'=>'2025-11-06'
        ];

        Persona::insert($persona);
    }
}
