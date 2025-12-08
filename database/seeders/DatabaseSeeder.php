<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Aula;
use App\Models\Bimestre;
use App\Models\Curso;
use App\Models\EstadoAula;
use App\Models\EstudianteInscrito;
use App\Models\Horario;
use App\Models\Modulo;
use App\Models\ModuloImpartido;
use App\Models\Persona;
use App\Models\Rol;
use App\Models\Sucursal;
use App\Models\Usuario;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        // $this->call(EstadoAulaSeeder::class);

        //seeders
        $this->call([
            EstadoAulasSeeder::class,
            RolsSeeder::class,
            HorarioSeeder::class
        ]);
        $this->call([
            SucursalSeeder::class,
            CursoSeeder::class,
            ModuloSeeder::class,
            PersonaSeeder::class,
            UsuarioSeeder::class,
        ]);


        //factory
        Bimestre::factory(10)->create();
        Aula::factory(15)->create();
        //Persona::factory(40)->create(); no se crea porque usuarios crea la persona
        Usuario::factory(50)->create();
        ModuloImpartido::factory(10)->create();
        EstudianteInscrito::factory(25)->create();

    }
}
