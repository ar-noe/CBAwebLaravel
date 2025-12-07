<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Horario;

class HorarioSeeder extends Seeder
{
    public function run()
    {
        $horarios = [
            [
                'hora_inicio'=>'07:30:00',
                'hora_fin'=>'08:30:00'
            ],
            [
                'hora_inicio'=>'08:30:00',
                'hora_fin'=>'10:00:00'
            ],
            [
                'hora_inicio'=>'10:00:00',
                'hora_fin'=>'11:30:00'
            ],
            [
                'hora_inicio'=>'11:30:00',
                'hora_fin'=>'13:00:00'
            ],
            [
                'hora_inicio'=>'13:00:00',
                'hora_fin'=>'14:30:00'
            ],
            [
                'hora_inicio'=>'14:30:00',
                'hora_fin'=>'16:00:00'
            ],
            [
                'hora_inicio'=>'16:00:00',
                'hora_fin'=>'17:30:00'
            ],
            [
                'hora_inicio'=>'17:30:00',
                'hora_fin'=>'19:00:00'
            ],
            [
                'hora_inicio'=>'19:00:00',
                'hora_fin'=>'20:30:00'
            ],
        ];

        Horario::insert($horarios);
    }
}
