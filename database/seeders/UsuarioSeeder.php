<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\Usuario;

class UsuarioSeeder extends Seeder
{
    
    public function run()
    {
        $usuario0 =[
            'correo'=>'cba12390370',
            'contrasenia'=>Hash::make('cb@051106'),
            'rol_id'=>1,
            'persona_id'=>1
        ];

        Usuario::insert($usuario0);
    }
}
