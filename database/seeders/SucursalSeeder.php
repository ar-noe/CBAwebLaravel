<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Sucursal;

class SucursalSeeder extends Seeder
{
    public function run()
    {
        $sucursales = [
            [
                'alias'=>'Casa Central',
                'ubicacion'=>'Av Arce Parque Zenon Iturralde',
                'telefono_contacto'=>'69831720'
            ],
            [
                'alias'=>'Federico Zuazo',
                'ubicacion'=>'Calle Federico Zuazo',
                'telefono_contacto'=>'69831852'
            ],
            [
                'alias'=>'Ejecutivos',
                'ubicacion'=>'Calle Batallón Colorados',
                'telefono_contacto'=>'69831855'
            ],
            [
                'alias'=>'El Alto',
                'ubicacion'=>'Av. 6 de Marzo',
                'telefono_contacto'=>'78898040'
            ],
        ];

        Sucursal::insert($sucursales);
    }
}
