<?php

namespace App\Providers;

use App\Models\Aula;
use App\Models\Bimestre;
use App\Models\Curso;
use App\Models\EstadoAula;
use App\Models\EstudianteInscrito;
use App\Models\Horario;
use App\Models\Modulo;
use App\Models\ModuloImpartido;
use App\Models\Persona;
use App\Models\Sucursal;
use App\Models\Usuario;

use App\Policies\AulaPolicy;
use App\Policies\BimestrePolicy;
use App\Policies\CursoPolicy;
use App\Policies\EstadoAulaPolicy;
use App\Policies\EstudianteInscritoPolicy;
use App\Policies\HorarioPolicy;
use App\Policies\ModuloPolicy;
use App\Policies\ModuloImpartidoPolicy;
use App\Policies\PersonaPolicy;
use App\Policies\SucursalPolicy;
use App\Policies\UsuarioPolicy;


use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
   
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
        Aula::class => AulaPolicy::class,
        Bimestre::class => BimestrePolicy::class,
        Curso::class => CursoPolicy::class,
        EstadoAula::class => EstadoAulaPolicy::class,
        EstudianteInscrito::class => EstudianteInscritoPolicy::class,
        Horario::class => HorarioPolicy::class,
        Modulo::class => ModuloPolicy::class,
        ModuloImpartido::class => ModuloImpartidoPolicy::class,
        Persona::class => PersonaPolicy::class,
        Sucursal::class => SucursalPolicy::class,
        Usuario::class => UsuarioPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();

        //
    }
}
